import L from 'leaflet';

export function tripPlanner(config) {
    let map, originMarker, targetMarker, routeLine, controller, debounceTimer;
    return {
        activeTab: 'planner',
        plannerStep: 1,
        form: { trip_days: 1, vessel_readiness: 'OPTIMAL', ...config.initialTarget },
        plan: { ...config.initialPlan },
        calcUrl: config.calcUrl,
        recommendUrl: config.recommendUrl,
        gpxBaseUrl: config.gpxBaseUrl,
        gridCellCount: Number(config.gridCellCount || 0),
        predictionRange: config.predictionRange || {},
        csrf: config.csrf,
        isLoading: false,
        errorMessage: '',
        operationError: '',
        saveLoading: false,
        downloadLoading: '',
        lastFailedOperation: null,
        requestSequence: 0,
        recommendations: [],
        recDate: null,
        recLoading: false,
        recLoaded: false,
        recError: '',

        init() {
            this.$nextTick(() => {
                map = L.map(this.$refs.routeMap, { scrollWheelZoom: false }).setView([-8.5, 111.7], 7);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 18, attribution: '&copy; OpenStreetMap contributors' }).addTo(map);
                originMarker = L.circleMarker([0, 0], { radius: 7, color: '#075985', fillColor: '#22d3ee', fillOpacity: 1 }).addTo(map).bindTooltip('Pelabuhan asal');
                targetMarker = L.marker([0, 0], { draggable: true }).addTo(map).bindTooltip('Titik target');
                routeLine = L.polyline([], { dashArray: '8 6', weight: 3 }).addTo(map);
                const setTarget = (point) => {
                    this.form.target_lat = Number(point.lat.toFixed(4));
                    this.form.target_lon = Number(point.lng.toFixed(4));
                    this.targetChanged();
                };
                targetMarker.on('dragend', () => setTarget(targetMarker.getLatLng()));
                map.on('click', event => setTarget(event.latlng));
                this.updateRouteMap(true);
                this.$watch('form.port_code', () => this.updateRouteMap(true));
                this.$watch('form.target_lat', () => this.updateRouteMap(true));
                this.$watch('form.target_lon', () => this.updateRouteMap(true));
                this.$watch('plan', () => this.updateRouteMap(false));
                this.$watch('isLoading', () => this.updateRouteMap(false));
            });
        },

        updateRouteMap(fit = false) {
            if (!map || this.form.target_lat === '' || this.form.target_lon === '') return;
            const lat = Number(this.form.target_lat), lon = Number(this.form.target_lon);
            const port = config.ports[this.form.port_code];
            if (!port || !Number.isFinite(lat) || !Number.isFinite(lon) || Math.abs(lat) > 90 || Math.abs(lon) > 180) return;
            const zone = String(this.plan.zone_screening?.zone ?? '').toUpperCase();
            const wave = String(this.plan.wave_safety?.status ?? '').toUpperCase();
            const bycatch = String(this.plan.zone_screening?.bycatch_traffic_light ?? '').toUpperCase();
            const color = this.isLoading || this.errorMessage ? '#64748b' : zone.startsWith('Z4') || /DANGER|BAHAYA/.test(wave) ? '#e11d48' : zone.startsWith('Z5') || bycatch === 'RED' || /CAUTION|WASPADA/.test(wave) ? '#d97706' : this.plan.zone_screening?.status === 'available' ? '#0891b2' : '#64748b';
            originMarker.setLatLng([port.lat, port.lon]);
            targetMarker.setLatLng([lat, lon]);
            targetMarker.setIcon(L.divIcon({ className: '', html: `<span style="display:block;width:20px;height:20px;border:3px solid white;border-radius:50%;background:${color};box-shadow:0 1px 5px #000"></span>`, iconSize: [20, 20], iconAnchor: [10, 10] }));
            routeLine.setLatLngs([[port.lat, port.lon], [lat, lon]]).setStyle({ color });
            if (fit) this.resetRoute();
        },

        resetRoute() {
            if (map && routeLine && routeLine.getLatLngs().length) { map.invalidateSize(); map.fitBounds(routeLine.getBounds(), { padding: [30, 30], maxZoom: 12 }); }
        },

        radarUrl() {
            return config.radarUrl + '?' + new URLSearchParams({ lat: this.form.target_lat, lon: this.form.target_lon, species: this.form.target_commodity, date: this.form.departure_date });
        },

        safetyWarnings() {
            const warnings = [];
            const waveStatus = String(this.plan.wave_safety?.status || '').toUpperCase();
            if (['CAUTION', 'WASPADA'].includes(waveStatus)) warnings.push('Waspada: kondisi gelombang perlu diperiksa kembali sebelum keberangkatan.');
            if (['DANGER', 'BAHAYA', 'BAHAYA GELOMBANG EKSTREM'].includes(waveStatus)) warnings.push('Bahaya gelombang: keberangkatan tidak disarankan. Ikuti peringatan resmi BMKG.');
            const zone = String(this.plan.zone_screening?.zone ?? '').toUpperCase();
            const bycatch = String(this.plan.zone_screening?.bycatch_traffic_light ?? '').toUpperCase();
            if (zone.startsWith('Z4')) warnings.push('Titik berada di zona asuhan Z4 (Nursery). Hindari area ini.');
            if (zone.startsWith('Z5') || bycatch === 'RED') warnings.push('Titik berada pada zona/risiko Z5 (Bycatch). Hindari area ini.');
            if (this.plan.permen_kp?.status === 'VIOLATION_RESTRICTED_INSHORE') warnings.push('Rute berpotensi melanggar batas zona pesisir dan tidak disarankan.');
            return warnings;
        },

        async goToPreview() {
            const success = await this.recalculate();
            if (success && !this.errorMessage) {
                this.plannerStep = 2;
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        },

        async fetchRecommendations() {
            if (this.recLoading) return;
            this.recLoading = true;
            this.recError = '';
            try {
                const controller = new AbortController();
                const timeout = setTimeout(() => controller.abort(), 30000);
                const response = await fetch(this.recommendUrl, {
                    method: 'POST',
                    signal: controller.signal,
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': this.csrf,
                        Accept: 'application/json',
                    },
                    body: JSON.stringify({
                        port_code: this.form.port_code,
                        gt_class: this.form.gt_class,
                        target_commodity: this.form.target_commodity,
                        departure_date: this.form.departure_date,
                        trip_days: this.form.trip_days,
                        vessel_readiness: this.form.vessel_readiness,
                        fuel_type: this.form.fuel_type,
                    }),
                });
                clearTimeout(timeout);
                const data = await response.json();
                if (!response.ok) throw new Error(Object.values(data.errors ?? {}).flat().join(' ') || 'Rekomendasi gagal dimuat. Periksa parameter dan coba lagi.');
                this.recommendations = data.recommendations || [];
                this.recDate = data.prediction_date || null;
                this.recLoaded = true;
            } catch (err) {
                console.error('Gagal mengambil rekomendasi Top-5:', err);
                this.recError = err.name === 'AbortError' ? 'Permintaan rekomendasi melewati batas waktu. Periksa koneksi lalu coba lagi.' : (err.message || 'Rekomendasi tidak dapat dimuat. Coba lagi.');
            } finally {
                this.recLoading = false;
            }
        },

        async saveTrip(event) {
            event?.preventDefault();
            if (this.saveLoading) return;
            this.saveLoading = true;
            this.operationError = '';
            try {
                const controller = new AbortController();
                const timeout = setTimeout(() => controller.abort(), 30000);
                const response = await fetch(event.target.action, {
                    method: 'POST',
                    body: new FormData(event.target),
                    signal: controller.signal,
                    headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                });
                clearTimeout(timeout);
                if (response.redirected) {
                    window.location.assign(response.url);
                    return;
                }
                const data = await response.json().catch(() => ({}));
                if (!response.ok) throw new Error(Object.values(data.errors ?? {}).flat().join(' ') || data.message || 'Rencana gagal disimpan. Periksa data dan coba lagi.');
                window.location.assign(data.redirect || window.location.href);
            } catch (err) {
                this.lastFailedOperation = { type: 'save' };
                this.operationError = err.name === 'AbortError' ? 'Simpan rencana melewati batas waktu. Periksa koneksi lalu coba lagi.' : (err.message || 'Rencana gagal disimpan. Coba lagi.');
            } finally {
                this.saveLoading = false;
            }
        },

        async downloadFile(url, kind) {
            if (this.downloadLoading) return;
            this.downloadLoading = kind;
            this.operationError = '';
            try {
                const controller = new AbortController();
                const timeout = setTimeout(() => controller.abort(), 30000);
                const response = await fetch(url, { signal: controller.signal, headers: { Accept: kind === 'pdf' ? 'application/pdf' : 'application/gpx+xml' } });
                clearTimeout(timeout);
                if (!response.ok) throw new Error('Dokumen gagal diunduh. Coba lagi.');
                const blob = await response.blob();
                const disposition = response.headers.get('Content-Disposition') || '';
                const filename = disposition.match(/filename="?([^";]+)"?/i)?.[1] || `seacast-${kind}.${kind}`;
                const link = document.createElement('a');
                link.href = URL.createObjectURL(blob);
                link.download = filename;
                link.click();
                URL.revokeObjectURL(link.href);
            } catch (err) {
                this.lastFailedOperation = { type: 'download', url, kind };
                this.operationError = err.name === 'AbortError' ? 'Unduhan melewati batas waktu. Periksa koneksi lalu coba lagi.' : (err.message || 'Dokumen gagal diunduh. Coba lagi.');
            } finally {
                this.downloadLoading = '';
            }
        },

        retryLastOperation() {
            const failed = this.lastFailedOperation;
            this.operationError = '';
            if (failed?.type === 'download') return this.downloadFile(failed.url, failed.kind);
            if (failed?.type === 'save') return document.getElementById('tripPlannerForm')?.requestSubmit();
        },

        applyRecommendation(rec) {
            this.form.target_lat = rec.lat;
            this.form.target_lon = rec.lon;
            this.form.cell_id = rec.cell_id;
            this.form.hsi_score = rec.hsi_score;
            this.form.dom_zone = rec.dom_zone || null;
            this.form.bycatch_traffic_light = rec.bycatch_traffic_light || null;
            this.recalculate();
        },

        gpxExportUrl() {
            const params = new URLSearchParams({
                port_code: this.form.port_code || 'PPN_PRIGI',
                gt_class: this.form.gt_class || '< 10 GT',
                target_commodity: this.form.target_commodity || 'Cakalang',
                departure_date: this.form.departure_date || '',
                trip_days: String(this.form.trip_days || 1),
                vessel_readiness: this.form.vessel_readiness || 'OPTIMAL',
                fuel_type: this.form.fuel_type || 'SUBSIDIZED',
            });
            return this.gpxBaseUrl + '?' + params.toString();
        },

        targetChanged() {
            this.form.cell_id = null;
            this.form.hsi_score = null;
            this.form.dom_zone = null;
            this.form.bycatch_traffic_light = null;
            ++this.requestSequence;
            controller?.abort();
            clearTimeout(debounceTimer);
            this.isLoading = true;
            debounceTimer = setTimeout(() => this.recalculate(), 300);
        },

        async recalculate() {
            clearTimeout(debounceTimer);
            controller?.abort();
            const sequence = ++this.requestSequence;
            this.isLoading = true;
            this.errorMessage = '';
            controller = new AbortController();
            const currentController = controller;
            let timedOut = false;
            const timeout = setTimeout(() => { timedOut = true; currentController.abort(); }, 30000);
            try {
                const response = await fetch(this.calcUrl, {
                    method: 'POST',
                    signal: currentController.signal,
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': this.csrf,
                        Accept: 'application/json',
                    },
                    body: JSON.stringify(this.form),
                });

                const data = await response.json();
                if (sequence !== this.requestSequence) return;
                if (!response.ok) {
                    this.errorMessage =
                        Object.values(data.errors ?? {}).flat().join(' ') ||
                        'Perhitungan gagal. Periksa parameter lalu coba lagi.';
                    return;
                }
                this.plan = data;
                return true;
            } catch (err) {
                if (sequence === this.requestSequence) {
                    this.errorMessage = timedOut ? 'Perhitungan melewati batas waktu. Periksa koneksi lalu coba lagi.' : 'Layanan perhitungan belum tersedia. Coba lagi sebelum menyimpan.';
                }
            } finally {
                clearTimeout(timeout);
                if (controller === currentController) controller = null;
                if (sequence === this.requestSequence) this.isLoading = false;
            }
        },

        formatForecastTime(value) {
            if (!value) return '-';
            const date = new Date(value);
            return Number.isNaN(date.getTime())
                ? '-'
                : date.toLocaleString('id-ID', {
                      timeZone: 'Asia/Jakarta',
                      day: '2-digit',
                      month: 'short',
                      year: 'numeric',
                      hour: '2-digit',
                      minute: '2-digit',
                      hour12: false,
                  });
        },

        formatInteger(value) {
            return new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(Number(value || 0));
        },

        formatDecimal(value, precision = 2) {
            return new Intl.NumberFormat('id-ID', {
                minimumFractionDigits: precision,
                maximumFractionDigits: precision,
            }).format(Number(value || 0));
        },

        formatRupiah(num) {
            return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
        },
    };
}
