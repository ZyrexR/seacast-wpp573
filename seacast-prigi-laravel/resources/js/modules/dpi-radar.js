import L from 'leaflet';

export function dpiRadarApp(config = {}) {
    const initialDate = config.latestDate || '';
    let resizeObserver, resizeTimer, fullscreenHandler;
    let initialFitPending = false;
    let userMoved = false;
    let fitting = false;
    const fallbackBounds = [[-9.5, 108.5], [-7.5, 112.8]];

    return {
        latestDate: initialDate,
        map: null,
        geojsonLayer: null,
        canvasRenderer: null,
        darkBasemap: null,
        imageryBasemap: null,
        imageryLabels: null,
        oceanBasemap: null,
        topoBasemap: null,
        osmBasemap: null,
        currentBasemap: 'dark',
        layerOpacity: 0.75,
        homeportMarker: null,
        rangeRingsGroup: null,

        // Dual-Hub Corridor State
        activeHub: 'prigi',
        hubCoords: {
            prigi: { lat: -8.2833, lon: 111.7275, name: 'PPN Prigi (Jatim)' },
            cilacap: { lat: -7.7472, lon: 109.0069, name: 'PPS Cilacap (Jateng)' },
        },

        // Ocean Current Streamlines State (Default OFF)
        oceanCurrentsActive: false,
        currentCanvas: null,
        currentCtx: null,
        particles: [],
        numParticles: 90,
        animFrameId: null,

        activeLayer: 'hsi',
        allOceanFeatures: [],
        oceanFeatures: [],
        lastSubsetKey: null,
        selectedSpecies: 'all',
        minHsi: '0.0',
        selectedDom: 'ALL',
        selectedBycatch: 'ALL',
        selectedSector: 'ALL',
        hotspotsOnly: false,

        loading: false,
        dataLoaded: false,
        predictionAbortController: null,
        predictionRequestTimeout: null,
        filterTimer: null,
        fetchError: null,
        filteredCount: 0,
        hotspotCount: 0,
        meanHsi: 0.0,
        safePct: 0.0,
        bycatchCounts: { GREEN: 0, YELLOW: 0, RED: 0 },
        domCounts: { Z1: 0, Z2: 0, Z3: 0, Z4: 0, Z5: 0 },
        provenance: {
            evidence_level: 'PROXY_HSI',
            source_mode: 'DATABASE_SNAPSHOT_SOURCE_UNVERIFIED',
            validation_status: 'UNVERIFIED_NO_OCCURRENCE_AUDIT',
        },

        selectedCell: null,
        mobileFiltersOpen: false,
        desktopFiltersOpen: true,
        mobileLegendOpen: false,
        mobileInspectorOpen: false,
        isMobileViewport: window.innerWidth < 1024,
        isFullscreen: false,
        mapBearing: 0,
        isZooming: false,
        debounceTimer: null,

        get legendTitle() {
            switch (this.activeLayer) {
                case 'hsi':
                    return 'Legenda HSI (' + this.selectedSpecies.toUpperCase() + ')';
                case 'dom':
                    return 'Legenda Zonasi DOM WPP 573';
                case 'bycatch':
                    return 'Skrining Bycatch IOTC';
                case 'bathymetry':
                    return 'Batimetri GEBCO 2024';
                default:
                    return 'Legenda Spasial';
            }
        },

        get provenanceBadgeLabel() {
            const level = this.provenance?.evidence_level || 'PROXY_HSI';
            if (level === 'PROXY_HSI' || level === 'LOW_PROXY_NO_COORDINATED_CATCH') {
                return 'Model Proxy HSI';
            }
            return level;
        },

        initRadar() {
            if (typeof L === 'undefined') {
                setTimeout(() => this.initRadar(), 150);
                return;
            }

            const container = this.$refs.mapContainer;
            if (!container) return;

            const params = new URLSearchParams(window.location.search);
            const urlLayer = params.get('layer');
            if (['hsi', 'dom', 'bycatch', 'bathymetry'].includes(urlLayer)) {
                this.activeLayer = urlLayer;
            }

            // 1. Initialize Leaflet Map with Canvas renderer and compact attribution
            const lat = Number(params.get('lat'));
            const lon = Number(params.get('lon'));
            const hasTarget = params.has('lat') && params.has('lon') && Number.isFinite(lat) && Number.isFinite(lon) && Math.abs(lat) <= 90 && Math.abs(lon) <= 180;
            const species = (params.get('species') || '').toLowerCase().replaceAll(' ', '_');
            if (['cakalang', 'tuna_sirip_kuning', 'madidihang', 'tongkol_krai', 'tongkol'].includes(species)) this.selectedSpecies = species;
            if (/^\d{4}-\d{2}-\d{2}$/.test(params.get('date') || '')) this.latestDate = params.get('date');
            this.map = L.map(container, {
                center: hasTarget ? [lat, lon] : [-8.8, 112.5],
                zoom: hasTarget ? 10 : 8,
                attributionControl: true,
                zoomControl: false,
                preferCanvas: true,
            });
            initialFitPending = !hasTarget;
            if (!hasTarget) this.fitOperationalBounds();
            this.map.on('dragstart zoomstart', () => { if (!fitting) userMoved = true; });
            if (typeof ResizeObserver !== 'undefined') {
                resizeObserver = new ResizeObserver(() => {
                    this.isMobileViewport = window.innerWidth < 1024;
                    clearTimeout(resizeTimer);
                    resizeTimer = setTimeout(() => {
                        if (this.map) this.map.invalidateSize({ animate: false });
                    }, 100);
                });
                resizeObserver.observe(container);
            }
            if (this.map.attributionControl) {
                this.map.attributionControl.setPrefix(false);
            }

            // 2. Multi-basemap Tile Layers (ESRI default, OSM optional)
            this.darkBasemap = L.tileLayer(
                'https://server.arcgisonline.com/ArcGIS/rest/services/Canvas/World_Dark_Gray_Base/MapServer/tile/{z}/{y}/{x}',
                {
                    maxZoom: 16,
                    attribution: '&copy; Esri',
                }
            );

            this.imageryBasemap = L.tileLayer(
                'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',
                {
                    maxZoom: 18,
                    attribution: '&copy; Esri World Imagery',
                }
            );

            this.imageryLabels = L.tileLayer(
                'https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}',
                {
                    maxZoom: 18,
                }
            );

            this.oceanBasemap = L.tileLayer(
                'https://server.arcgisonline.com/ArcGIS/rest/services/Ocean/World_Ocean_Base/MapServer/tile/{z}/{y}/{x}',
                {
                    maxZoom: 13,
                    attribution: '&copy; Esri Ocean',
                }
            );

            this.topoBasemap = L.tileLayer(
                'https://server.arcgisonline.com/ArcGIS/rest/services/World_Topo_Map/MapServer/tile/{z}/{y}/{x}',
                {
                    maxZoom: 18,
                    attribution: '&copy; Esri Topo',
                }
            );

            this.osmBasemap = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors',
            });

            this.darkBasemap.addTo(this.map);

            // 3. Nautical Scale Control
            L.control.scale({ imperial: true, metric: true, position: 'bottomleft' }).addTo(this.map);

            // 4. Add Homeport Marker & Range Rings
            this.addHomeportMarker();
            this.addRangeRings();

            // 5. Initialize Ocean Current Particle Layer
            this.initCurrentParticleLayer();

            // 6. Track fullscreen changes
            fullscreenHandler = () => {
                this.isFullscreen = !!document.fullscreenElement;
                if (this.map) setTimeout(() => this.map.invalidateSize(), 150);
            };
            document.addEventListener('fullscreenchange', fullscreenHandler);

            // 7. Load initial daily snapshot once (subsequent filters run client-side)
            this.loadPredictionsSource();
        },

        setBasemap(type) {
            this.currentBasemap = type;
            if (!this.map) return;

            const allBasemaps = [
                this.darkBasemap,
                this.imageryBasemap,
                this.imageryLabels,
                this.oceanBasemap,
                this.topoBasemap,
                this.osmBasemap,
            ];

            allBasemaps.forEach((layer) => {
                if (layer && this.map.hasLayer(layer)) {
                    this.map.removeLayer(layer);
                }
            });

            if (type === 'imagery') {
                this.imageryBasemap.addTo(this.map);
                if (this.imageryLabels) this.imageryLabels.addTo(this.map);
            } else if (type === 'ocean') {
                this.oceanBasemap.addTo(this.map);
            } else if (type === 'topo') {
                this.topoBasemap.addTo(this.map);
            } else if (type === 'osm') {
                this.osmBasemap.addTo(this.map);
            } else {
                this.darkBasemap.addTo(this.map);
            }

            if (this.geojsonLayer) {
                this.geojsonLayer.bringToFront();
            }
            if (this.homeportMarker && typeof this.homeportMarker.setZIndexOffset === 'function') {
                this.homeportMarker.setZIndexOffset(1000);
            }
        },

        zoomIn() {
            if (this.map) this.map.zoomIn();
        },

        zoomOut() {
            if (this.map) this.map.zoomOut();
        },

        resetNorth() {
            this.fitOperationalBounds();
        },

        toggleFilterPanel() {
            if (!this.isMobileViewport) this.desktopFiltersOpen = !this.desktopFiltersOpen;
            else this.mobileFiltersOpen = !this.mobileFiltersOpen;
        },

        fitOperationalBounds(bounds = fallbackBounds) {
            if (!this.map) return;
            fitting = true;
            this.map.fitBounds(bounds, { padding: [24, 24], maxZoom: 9, animate: false });
            fitting = false;
        },

        destroy() {
            resizeObserver?.disconnect();
            clearTimeout(resizeTimer);
            clearTimeout(this.predictionRequestTimeout);
            const pending = this.predictionAbortController;
            this.predictionAbortController = null;
            pending?.abort();
            if (this.animFrameId) cancelAnimationFrame(this.animFrameId);
            if (fullscreenHandler) document.removeEventListener('fullscreenchange', fullscreenHandler);
            this.map?.remove();
        },

        recenterHomeport() {
            const target = this.hubCoords[this.activeHub] || this.hubCoords.prigi;
            if (this.map) {
                this.map.flyTo([target.lat, target.lon], 9, {
                    duration: 1.0,
                    easeLinearity: 0.25,
                });
            }
        },

        toggleFullscreen() {
            const el = this.$refs.radarRoot || this.$refs.mapWrapper;
            if (!document.fullscreenElement) {
                if (el && el.requestFullscreen) {
                    el.requestFullscreen()
                        .then(() => {
                            this.isFullscreen = true;
                            setTimeout(() => {
                                if (this.map) this.map.invalidateSize();
                                this.resizeCurrentCanvas();
                            }, 150);
                        })
                        .catch((err) => console.error(err));
                }
            } else if (document.exitFullscreen) {
                document
                    .exitFullscreen()
                    .then(() => {
                        this.isFullscreen = false;
                        setTimeout(() => {
                            if (this.map) this.map.invalidateSize();
                            this.resizeCurrentCanvas();
                        }, 150);
                    })
                    .catch((err) => console.error(err));
            }
        },

        addHomeportMarker() {
            const hub = this.hubCoords[this.activeHub];
            const homeportIcon = L.divIcon({
                className: 'custom-homeport-beacon',
                html: `
                    <div class="relative flex items-center justify-center w-8 h-8 cursor-pointer select-none">
                        <span class="absolute inline-flex w-full h-full rounded-full bg-cyan-400/40 animate-ping opacity-75"></span>
                        <span class="relative inline-flex w-4 h-4 rounded-full bg-cyan-400 border-2 border-white shadow-[0_0_14px_rgba(34,211,238,0.9)]"></span>
                    </div>
                `,
                iconSize: [32, 32],
                iconAnchor: [16, 16],
            });

            this.homeportMarker = L.marker([hub.lat, hub.lon], { icon: homeportIcon })
                .addTo(this.map)
                .bindPopup(`
                    <div class="p-3 min-w-[220px] bg-slate-950 text-slate-200 rounded-xl border border-slate-800 shadow-2xl font-sans">
                        <div class="flex items-center justify-between gap-2 border-b border-slate-800 pb-1.5 mb-2">
                            <div class="font-bold text-xs text-white uppercase tracking-wider">${hub.name}</div>
                            <span class="px-1.5 py-0.5 rounded text-[10px] font-mono bg-cyan-500/10 text-cyan-300 border border-cyan-500/30">WPP 573</span>
                        </div>
                        <div class="text-xs text-slate-300 font-mono space-y-0.5">
                            <div>Lat: <span class="text-slate-100">${hub.lat.toFixed(4)}°S</span> | Lon: <span class="text-slate-100">${hub.lon.toFixed(4)}°E</span></div>
                            <div class="text-[11px] text-slate-400 mt-1">Pangkalan Utama Armada Tuna & Pelagis WPPNRI 573</div>
                        </div>
                    </div>
                `);
        },

        addRangeRings() {
            this.rangeRingsGroup = L.layerGroup();
            const hub = this.hubCoords[this.activeHub];
            this.redrawRangeRings(hub.lat, hub.lon);
            this.rangeRingsGroup.addTo(this.map);
        },

        redrawRangeRings(lat, lon) {
            if (!this.rangeRingsGroup) return;
            this.rangeRingsGroup.clearLayers();

            L.circle([lat, lon], {
                radius: 22224,
                color: '#22d3ee',
                weight: 1.5,
                dashArray: '5, 8',
                fill: false,
                opacity: 0.75,
            })
                .bindTooltip('Batas Zona Inshore 12 NM (< 10 GT)', { permanent: false, direction: 'top' })
                .addTo(this.rangeRingsGroup);

            L.circle([lat, lon], {
                radius: 55560,
                color: '#06b6d4',
                weight: 1.2,
                dashArray: '5, 8',
                fill: false,
                opacity: 0.6,
            })
                .bindTooltip('Batas Koridor 30 NM (10-20 GT)', { permanent: false, direction: 'top' })
                .addTo(this.rangeRingsGroup);

            L.circle([lat, lon], {
                radius: 111120,
                color: '#0284c7',
                weight: 1.2,
                dashArray: '6, 10',
                fill: false,
                opacity: 0.5,
            })
                .bindTooltip('Batas Zona Offshore 60 NM (20-30 GT)', { permanent: false, direction: 'top' })
                .addTo(this.rangeRingsGroup);
        },

        setHub(hubKey) {
            if (this.activeHub === hubKey) return;
            this.activeHub = hubKey;
            const target = this.hubCoords[hubKey];

            if (this.map) {
                this.map.flyTo([target.lat, target.lon], 9, {
                    duration: 1.2,
                    easeLinearity: 0.25,
                });
            }

            if (this.homeportMarker) {
                this.homeportMarker.setLatLng([target.lat, target.lon]);
                this.homeportMarker.bindPopup(`
                    <div class="p-3 min-w-[220px] bg-slate-950 text-slate-200 rounded-xl border border-slate-800 shadow-2xl font-sans">
                        <div class="flex items-center justify-between gap-2 border-b border-slate-800 pb-1.5 mb-2">
                            <div class="font-bold text-xs text-white uppercase tracking-wider">${target.name}</div>
                            <span class="px-1.5 py-0.5 rounded text-[10px] font-mono bg-cyan-500/10 text-cyan-300 border border-cyan-500/30">WPP 573</span>
                        </div>
                        <div class="text-xs text-slate-300 font-mono space-y-0.5">
                            <div>Lat: <span class="text-slate-100">${target.lat.toFixed(4)}°S</span> | Lon: <span class="text-slate-100">${target.lon.toFixed(4)}°E</span></div>
                            <div class="text-[11px] text-slate-400 mt-1">Pangkalan Utama Armada Tuna & Pelagis WPPNRI 573</div>
                        </div>
                    </div>
                `);
            }

            this.redrawRangeRings(target.lat, target.lon);
        },

        calculateDistanceToActivePort(cellLat, cellLon) {
            const hub = this.hubCoords[this.activeHub];
            const R_NM = 3440.0695;
            const dLat = ((cellLat - hub.lat) * Math.PI) / 180;
            const dLon = ((cellLon - hub.lon) * Math.PI) / 180;
            const a =
                Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                Math.cos((hub.lat * Math.PI) / 180) *
                    Math.cos((cellLat * Math.PI) / 180) *
                    Math.sin(dLon / 2) *
                    Math.sin(dLon / 2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
            const distNm = R_NM * c;
            const distKm = distNm * 1.852;
            return {
                distNm: distNm.toFixed(1),
                distKm: distKm.toFixed(1),
                hubName: this.activeHub === 'prigi' ? 'PPN Prigi' : 'PPS Cilacap',
            };
        },

        getActiveHubDistance(cell) {
            if (!cell) return '-';
            const lat = cell.center_lat ?? cell.lat_center ?? -8.28;
            const lon = cell.center_lon ?? cell.lon_center ?? 111.72;
            const res = this.calculateDistanceToActivePort(lat, lon);
            return `${res.distNm} NM (${res.distKm} km)`;
        },

        getSouthCoastLat(lon) {
            if (lon < 105.2) return -5.3 - Math.max(0, lon - 102.0) * 0.45;
            if (lon < 106.5) return -6.75 - (lon - 105.2) * 0.18;
            if (lon < 109.0) return -7.05 - (lon - 106.5) * 0.3;
            if (lon < 111.7) return -7.8 - (lon - 109.0) * 0.2;
            if (lon < 114.5) return -8.34 - (lon - 111.7) * 0.14;
            if (lon < 118.0) return -8.78;
            return -9.1;
        },

        isOceanPoint(lat, lon) {
            return lat < this.getSouthCoastLat(lon) - 0.1;
        },

        initCurrentParticleLayer() {
            if (!this.map) return;

            let currentsPane = this.map.getPane('currentsPane');
            if (!currentsPane) {
                currentsPane = this.map.createPane('currentsPane');
                currentsPane.style.zIndex = 450;
                currentsPane.style.pointerEvents = 'none';
            }

            this.currentCanvas = document.createElement('canvas');
            this.currentCanvas.style.position = 'absolute';
            this.currentCanvas.style.top = '0';
            this.currentCanvas.style.left = '0';
            this.currentCanvas.style.pointerEvents = 'none';
            currentsPane.appendChild(this.currentCanvas);

            this.currentCtx = this.currentCanvas.getContext('2d');
            this.resizeCurrentCanvas();

            this.map.on('resize', () => this.resizeCurrentCanvas());
            this.map.on('zoomstart', () => {
                this.isZooming = true;
                if (this.currentCtx && this.currentCanvas) {
                    this.currentCtx.clearRect(0, 0, this.currentCanvas.width, this.currentCanvas.height);
                }
            });
            this.map.on('zoomend moveend', () => {
                this.isZooming = false;
                this.resizeCurrentCanvas();
                this.particles.forEach((p) => {
                    p.trail = [];
                });
            });

            this.initParticles();
            if (this.oceanCurrentsActive) {
                this.animateParticles();
            }
        },

        resizeCurrentCanvas() {
            if (!this.currentCanvas || !this.map) return;
            const size = this.map.getSize();
            const topLeft = this.map.containerPointToLayerPoint([0, 0]);
            L.DomUtil.setPosition(this.currentCanvas, topLeft);
            if (this.currentCanvas.width !== size.x || this.currentCanvas.height !== size.y) {
                this.currentCanvas.width = size.x;
                this.currentCanvas.height = size.y;
            }
        },

        initParticles() {
            this.particles = [];
            for (let i = 0; i < this.numParticles; i++) {
                this.particles.push(this.createRandomParticle());
            }
        },

        createRandomParticle() {
            const bounds = this.map ? this.map.getBounds() : L.latLngBounds([-12.0, 104.0], [-6.5, 118.0]);
            const minLon = Math.max(101.5, bounds.getWest() - 0.5);
            const maxLon = Math.min(121.0, bounds.getEast() + 0.5);
            const minLat = Math.max(-14.0, bounds.getSouth() - 0.5);
            const maxLat = Math.min(-6.0, bounds.getNorth());

            let lat = -9.5;
            let lon = 111.7;
            for (let attempt = 0; attempt < 15; attempt++) {
                const tryLon = minLon + Math.random() * Math.max(0.5, maxLon - minLon);
                const coastMax = Math.min(maxLat, this.getSouthCoastLat(tryLon) - 0.12);
                if (coastMax > minLat) {
                    const tryLat = minLat + Math.random() * (coastMax - minLat);
                    if (this.isOceanPoint(tryLat, tryLon)) {
                        lat = tryLat;
                        lon = tryLon;
                        break;
                    }
                }
            }

            return {
                lat,
                lon,
                trail: [],
                age: Math.floor(Math.random() * 50),
                maxAge: 65 + Math.floor(Math.random() * 55),
                speed: 0.75 + Math.random() * 1.1,
            };
        },

        animateParticles() {
            if (!this.oceanCurrentsActive) {
                if (this.currentCtx && this.currentCanvas) {
                    this.currentCtx.clearRect(0, 0, this.currentCanvas.width, this.currentCanvas.height);
                }
                return;
            }

            if (!this.currentCtx || !this.currentCanvas || !this.map) return;

            const topLeft = this.map.containerPointToLayerPoint([0, 0]);
            L.DomUtil.setPosition(this.currentCanvas, topLeft);

            const ctx = this.currentCtx;
            const w = this.currentCanvas.width;
            const h = this.currentCanvas.height;

            ctx.clearRect(0, 0, w, h);

            if (!this.isZooming) {
                ctx.lineCap = 'round';
                ctx.lineJoin = 'round';
                ctx.lineWidth = 1.6;

                const bounds = this.map.getBounds().pad(0.1);
                for (let i = 0; i < this.particles.length; i++) {
                    const p = this.particles[i];
                    const meander = Math.sin(p.lon * 1.6 + p.lat * 2.2);
                    const dLon = -0.011 * p.speed * (1.15 + 0.35 * meander);
                    const dLat = 0.0028 * Math.cos(p.lon * 2.1) - 0.0012;

                    p.trail.push([p.lat, p.lon]);
                    if (p.trail.length > 12) p.trail.shift();

                    p.lon += dLon;
                    p.lat += dLat;
                    p.age++;

                    if (p.trail.length >= 2) {
                        for (let t = 1; t < p.trail.length; t++) {
                            const pt0 = this.map.latLngToContainerPoint(p.trail[t - 1]);
                            const pt1 = this.map.latLngToContainerPoint(p.trail[t]);
                            const alpha = (t / p.trail.length) * 0.42;
                            ctx.strokeStyle = `rgba(34, 211, 238, ${alpha.toFixed(2)})`;
                            ctx.beginPath();
                            ctx.moveTo(pt0.x, pt0.y);
                            ctx.lineTo(pt1.x, pt1.y);
                            ctx.stroke();
                        }
                    }

                    if (p.age >= p.maxAge || !this.isOceanPoint(p.lat, p.lon) || !bounds.contains([p.lat, p.lon])) {
                        this.particles[i] = this.createRandomParticle();
                    }
                }
            }

            this.animFrameId = requestAnimationFrame(() => this.animateParticles());
        },

        toggleOceanCurrents() {
            this.oceanCurrentsActive = !this.oceanCurrentsActive;
            if (this.oceanCurrentsActive) {
                this.particles.forEach((p) => {
                    p.trail = [];
                });
                this.animateParticles();
            } else {
                if (this.animFrameId) cancelAnimationFrame(this.animFrameId);
                if (this.currentCtx && this.currentCanvas) {
                    this.currentCtx.clearRect(0, 0, this.currentCanvas.width, this.currentCanvas.height);
                }
            }
        },

        buildApiUrl() {
            const params = new URLSearchParams({
                format: 'geojson',
                date: this.latestDate,
            });
            return '/api/predictions?' + params.toString();
        },

        isValidOceanFeature(f) {
            const p = f?.properties || {};
            const depth = Number(p.depth_m ?? 0);
            return Number.isFinite(depth) && depth > 0;
        },

        computeSubsetSignature() {
            const sectorPart = this.selectedSector || 'ALL';
            if (this.activeLayer === 'hsi') {
                const minVal = parseFloat(this.minHsi) || 0;
                if (!this.hotspotsOnly && minVal <= 0) {
                    return `sector=${sectorPart}|unfiltered`;
                }
                const hsiFilter = minVal > 0 ? `${this.selectedSpecies}:${minVal}` : 'all:0';
                return `sector=${sectorPart}|hotspot=${this.hotspotsOnly ? 1 : 0}|hsi=${hsiFilter}`;
            }
            if (this.activeLayer === 'dom' || this.activeLayer === 'bycatch') {
                if (this.selectedDom === 'ALL' && this.selectedBycatch === 'ALL') {
                    return `sector=${sectorPart}|unfiltered`;
                }
                return `sector=${sectorPart}|dom=${this.selectedDom}|bycatch=${this.selectedBycatch}`;
            }
            return `sector=${sectorPart}|unfiltered`;
        },

        loadPredictionsSource() {
            if (this.allOceanFeatures.length > 0) {
                this.applyClientFilters();
                return;
            }

            if (this.predictionAbortController) {
                clearTimeout(this.predictionRequestTimeout);
                this.predictionAbortController.abort();
            }

            const controller = new AbortController();
            this.predictionAbortController = controller;
            this.loading = true;
            this.fetchError = null;
            const url = this.buildApiUrl();
            this.predictionRequestTimeout = setTimeout(() => controller.abort(), 18000);

            fetch(url, { signal: controller.signal })
                .then((res) => {
                    if (this.predictionAbortController !== controller) return null;
                    if (!res.ok) {
                        throw new Error(`HTTP ${res.status}`);
                    }
                    return res.json();
                })
                .then((geojson) => {
                    if (!geojson || this.predictionAbortController !== controller) return;
                    this.loading = false;
                    if (geojson.metadata && geojson.metadata.provenance) {
                        this.provenance = geojson.metadata.provenance;
                    }
                    const features = geojson.features || [];
                    this.allOceanFeatures = features.filter((f) => this.isValidOceanFeature(f));
                    this.dataLoaded = true;
                    this.lastSubsetKey = null;
                    this.applyClientFilters();
                    if (initialFitPending) {
                        initialFitPending = false;
                        if (!userMoved) {
                            const bounds = this.geojsonLayer?.getBounds();
                            this.fitOperationalBounds(bounds?.isValid() ? bounds : fallbackBounds);
                        }
                    }
                })
                .catch((err) => {
                    if (this.predictionAbortController !== controller) return;
                    this.loading = false;
                    this.fetchError = err.name === 'AbortError'
                        ? 'Koneksi lambat atau server terlalu lama merespons. Silakan coba muat ulang.'
                        : 'Gagal memuat data prediksi spasial. Periksa sinyal seluler Anda lalu coba kembali.';
                    this.dataLoaded = true;
                    console.error('Failed to load predictions:', err);
                })
                .finally(() => {
                    if (this.predictionAbortController === controller) {
                        clearTimeout(this.predictionRequestTimeout);
                        this.predictionRequestTimeout = null;
                        this.predictionAbortController = null;
                    }
                });
        },

        retryLoad() {
            if (this.predictionAbortController) {
                clearTimeout(this.predictionRequestTimeout);
                this.predictionAbortController.abort();
                this.predictionAbortController = null;
                this.predictionRequestTimeout = null;
            }
            this.fetchError = null;
            this.dataLoaded = false;
            this.loading = false;
            this.allOceanFeatures = [];
            this.lastSubsetKey = null;
            this.loadPredictionsSource();
        },

        applyClientFilters() {
            if (!this.allOceanFeatures.length) {
                this.oceanFeatures = [];
                this.filteredCount = 0;
                this.calculateHudStats([]);
                return;
            }

            const sig = this.computeSubsetSignature();
            if (sig === this.lastSubsetKey && this.geojsonLayer) {
                // Identical cell subset (e.g. changing species with minHsi=0, or switching HSI/DOM/Bycatch/Bathymetry)
                this.calculateHudStats(this.oceanFeatures);
                this.updateLayerStyle();
                return;
            }

            this.lastSubsetKey = sig;
            const sector = this.selectedSector;
            const minHsiVal = parseFloat(this.minHsi) || 0;

            this.oceanFeatures = this.allOceanFeatures.filter((f) => {
                const p = f.properties || {};
                if (sector !== 'ALL' && p.sector !== sector) {
                    return false;
                }
                if (this.activeLayer === 'hsi') {
                    if (this.hotspotsOnly && !p.is_hotspot) return false;
                    if (minHsiVal > 0 && this.getSpeciesHsiValue(p) < minHsiVal) return false;
                } else if (this.activeLayer === 'dom' || this.activeLayer === 'bycatch') {
                    if (this.selectedDom !== 'ALL' && p.dom_zone !== this.selectedDom) return false;
                    if (this.selectedBycatch !== 'ALL' && p.bycatch_traffic_light !== this.selectedBycatch) return false;
                }
                return true;
            });

            this.filteredCount = this.oceanFeatures.length;
            this.calculateHudStats(this.oceanFeatures);
            this.rebuildGeoJsonLayer();
        },

        rebuildGeoJsonLayer() {
            if (!this.map) return;

            if (this.geojsonLayer) {
                this.map.removeLayer(this.geojsonLayer);
                this.geojsonLayer = null;
            }

            this.geojsonLayer = L.geoJSON(
                { type: 'FeatureCollection', features: this.oceanFeatures },
                {
                    renderer: this.canvasRenderer || (this.canvasRenderer = L.canvas({ padding: 0.5 })),
                    style: (feature) => this.styleFeature(feature),
                    onEachFeature: (feature, layer) => this.onEachFeature(feature, layer),
                }
            ).addTo(this.map);

            if (this.homeportMarker && typeof this.homeportMarker.setZIndexOffset === 'function') {
                this.homeportMarker.setZIndexOffset(1000);
            }
        },

        getSpeciesHsiValue(p) {
            const cakalang = parseFloat(p.hsi_cakalang) || 0;
            const madidihang = parseFloat(p.hsi_tuna_sirip_kuning ?? p.hsi_madidihang) || 0;
            const tongkol = parseFloat(p.hsi_tongkol_krai ?? p.hsi_tongkol) || 0;

            if (this.selectedSpecies === 'cakalang') return cakalang;
            if (this.selectedSpecies === 'tuna_sirip_kuning' || this.selectedSpecies === 'madidihang') return madidihang;
            if (this.selectedSpecies === 'tongkol_krai' || this.selectedSpecies === 'tongkol') return tongkol;
            return (cakalang + madidihang + tongkol) / 3;
        },

        getHsiPotentialInfo(val) {
            const v = Number(val ?? 0);
            if (v >= 0.7) {
                return {
                    label: 'Hotspot Tinggi',
                    desc: 'Sangat direkomendasikan untuk penangkapan target TCT.',
                    textClass: 'text-rose-400',
                    badgeClass: 'bg-rose-500/15 text-rose-300 border-rose-500/40',
                };
            }
            if (v >= 0.55) {
                return {
                    label: 'Potensial',
                    desc: 'Kondisi habitat baik dan layak untuk operasi penangkapan.',
                    textClass: 'text-amber-400',
                    badgeClass: 'bg-amber-500/15 text-amber-300 border-amber-500/40',
                };
            }
            if (v >= 0.4) {
                return {
                    label: 'Potensi Sedang',
                    desc: 'Kesesuaian habitat cukup; perlu cek pergerakan arus & suhu.',
                    textClass: 'text-cyan-400',
                    badgeClass: 'bg-cyan-500/15 text-cyan-300 border-cyan-500/40',
                };
            }
            if (v >= 0.25) {
                return {
                    label: 'Potensi Rendah',
                    desc: 'Agregasi ikan cenderung jarang di grid ini.',
                    textClass: 'text-teal-400',
                    badgeClass: 'bg-teal-500/15 text-teal-300 border-teal-500/40',
                };
            }
            return {
                label: 'Non-Habitat',
                desc: 'Kurang sesuai untuk target tuna, cakalang, dan tongkol.',
                textClass: 'text-slate-400',
                badgeClass: 'bg-slate-800 text-slate-300 border-slate-700',
            };
        },

        getDomZoneInfo(zoneKey) {
            switch (zoneKey) {
                case 'Z1_PFG_INSHORE':
                    return {
                        label: 'Zona 1 — Perairan Pesisir',
                        potential: 'Potensi tangkap dekat pantai (≤12 NM), cocok untuk armada kecil & sedang.',
                        badgeClass: 'bg-cyan-500/15 text-cyan-300 border-cyan-500/40',
                    };
                case 'Z2_PFG_OFFSHORE':
                    return {
                        label: 'Zona 2 — Lepas Pantai',
                        potential: 'Potensi tuna & cakalang di jalur lepas pantai (12–60 NM).',
                        badgeClass: 'bg-blue-500/15 text-blue-300 border-blue-500/40',
                    };
                case 'Z3_FEEDING_CORE':
                    return {
                        label: 'Zona 3 — Inti Daerah Makan Ikan',
                        potential: 'Potensi sangat tinggi: kaya klorofil-a dan menjadi pusat berkumpulnya ikan.',
                        badgeClass: 'bg-emerald-500/15 text-emerald-300 border-emerald-500/40',
                    };
                case 'Z4_NURSERY_GROUND':
                    return {
                        label: 'Zona 4 — Daerah Asuhan Ikan',
                        potential: 'Perairan dangkal (≤150 m) tempat tumbuh ikan muda; gunakan alat tangkap selektif.',
                        badgeClass: 'bg-teal-500/15 text-teal-300 border-teal-500/40',
                    };
                case 'Z5_BYCATCH_SCREENING':
                    return {
                        label: 'Zona 5 — Rawan Tangkapan Sampingan',
                        potential: 'Area lereng benua yang rawan tangkapan sampingan (bycatch); perlu kehati-hatian ekstra.',
                        badgeClass: 'bg-amber-500/15 text-amber-300 border-amber-500/40',
                    };
                default:
                    return {
                        label: 'Zona Umum — Samudera Terbuka',
                        potential: 'Perairan laut dalam di luar zona prioritas utama.',
                        badgeClass: 'bg-slate-800 text-slate-300 border-slate-700',
                    };
            }
        },

        getBycatchInfo(light) {
            switch (light) {
                case 'GREEN':
                    return {
                        label: 'Aman (Hijau)',
                        desc: 'Risiko tangkapan sampingan rendah; aman untuk operasi penangkapan.',
                        badgeClass: 'bg-emerald-500/15 text-emerald-300 border-emerald-500/40',
                    };
                case 'YELLOW':
                    return {
                        label: 'Waspada (Kuning)',
                        desc: 'Risiko sedang di area lereng benua; pantau alat tangkap.',
                        badgeClass: 'bg-amber-500/15 text-amber-300 border-amber-500/40',
                    };
                case 'RED':
                    return {
                        label: 'Rawan / Risiko Tinggi (Merah)',
                        desc: 'Risiko tangkapan sampingan tinggi; hindari atau gunakan alat tangkap selektif.',
                        badgeClass: 'bg-rose-500/15 text-rose-300 border-rose-500/40',
                    };
                default:
                    return {
                        label: 'Belum Terklasifikasi',
                        desc: 'Status risiko bycatch belum tersedia.',
                        badgeClass: 'bg-slate-800 text-slate-300 border-slate-700',
                    };
            }
        },

        getFeatureColor(p) {
            if (this.activeLayer === 'dom') {
                switch (p.dom_zone) {
                    case 'Z4_NURSERY_GROUND':
                        return '#14b8a6';
                    case 'Z5_BYCATCH_SCREENING':
                        return '#f59e0b';
                    case 'Z3_FEEDING_CORE':
                        return '#10b981';
                    case 'Z1_PFG_INSHORE':
                        return '#22d3ee';
                    case 'Z2_PFG_OFFSHORE':
                        return '#3b82f6';
                    default:
                        return '#334155';
                }
            } else if (this.activeLayer === 'bycatch') {
                switch (p.bycatch_traffic_light) {
                    case 'GREEN':
                        return '#34d399';
                    case 'YELLOW':
                        return '#fbbf24';
                    case 'RED':
                        return '#f43f5e';
                    default:
                        return '#475569';
                }
            } else if (this.activeLayer === 'bathymetry') {
                const d = p.depth_m || 1000;
                if (d <= 150) return '#67e8f9';
                if (d <= 1200) return '#0284c7';
                return '#1e3a8a';
            } else {
                let v = this.getSpeciesHsiValue(p);
                v = Math.max(0.0, Math.min(1.0, v));

                if (v >= 0.7) return '#ef4444';
                if (v >= 0.55) return '#eab308';
                if (v >= 0.4) return '#06b6d4';
                if (v >= 0.25) return '#134e4a';
                return '#0f172a';
            }
        },

        styleFeature(feature) {
            const p = feature.properties;
            const color = this.getFeatureColor(p);
            const op = typeof this.layerOpacity === 'number' ? this.layerOpacity : 0.75;
            let fillOp = op;

            if (this.activeLayer === 'hsi') {
                const v = Math.max(0.0, Math.min(1.0, this.getSpeciesHsiValue(p)));
                if (v < 0.25) fillOp = Math.min(op, op * 0.28);
            }

            return {
                fillColor: color,
                stroke: false,
                weight: 0,
                opacity: 0,
                color: 'transparent',
                fillOpacity: fillOp,
            };
        },

        onEachFeature(feature, layer) {
            const p = feature.properties;

            layer.on('mouseover', (e) => {
                e.target.setStyle({
                    stroke: true,
                    weight: 2,
                    color: '#22d3ee',
                    fillOpacity: 0.95,
                });
            });

            layer.on('mouseout', (e) => {
                if (this.geojsonLayer) {
                    this.geojsonLayer.resetStyle(e.target);
                }
            });

            layer.on('click', () => {
                this.selectedCell = p;
                this.mobileInspectorOpen = true;
                this.mobileLegendOpen = false;

                const hsiNum = this.getSpeciesHsiValue(p);
                const hsiVal = hsiNum.toFixed(3);
                const hsiInfo = this.getHsiPotentialInfo(hsiNum);
                const domInfo = this.getDomZoneInfo(p.dom_zone);
                const bycatchInfo = this.getBycatchInfo(p.bycatch_traffic_light);
                const isDomMode = this.activeLayer === 'dom' || this.activeLayer === 'bycatch';

                const waypointStr =
                    p.waypoint_dms || `${Math.abs(p.center_lat).toFixed(4)}°S, ${p.center_lon.toFixed(4)}°E`;
                const distActive = this.calculateDistanceToActivePort(p.center_lat, p.center_lon);
                const distNmVal = parseFloat(distActive.distNm);
                const jalurStr =
                    p.jalur_penangkapan ||
                    (distNmVal <= 4
                        ? 'Jalur I (0-4 NM)'
                        : distNmVal <= 12
                          ? 'Jalur II (4-12 NM)'
                          : 'Jalur III (>12 NM / ZEE)');

                const speciesTitleMap = {
                    all: 'Rata-rata TCT',
                    cakalang: 'Cakalang',
                    tuna_sirip_kuning: 'Tuna Sirip Kuning',
                    madidihang: 'Tuna Sirip Kuning',
                    tongkol_krai: 'Tongkol Krai',
                    tongkol: 'Tongkol Krai',
                };
                const speciesTitle = speciesTitleMap[this.selectedSpecies] || this.selectedSpecies.toUpperCase();

                const layerSectionHtml = isDomMode
                    ? `
                        <div class="mt-1.5 pt-1.5 border-t border-slate-800 space-y-1.5 text-[11px]">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[10px] text-slate-400 uppercase font-semibold shrink-0">Bycatch</span>
                                <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold border ${bycatchInfo.badgeClass}">${bycatchInfo.label}</span>
                            </div>
                            <div class="space-y-0.5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[10px] text-slate-400 uppercase font-semibold shrink-0">Zona DOM</span>
                                    <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold border truncate ${domInfo.badgeClass}">${domInfo.label}</span>
                                </div>
                                <p class="text-[10px] text-slate-400 leading-tight line-clamp-2">${domInfo.potential}</p>
                            </div>
                        </div>
                    `
                    : `
                        <div class="mt-1.5 pt-1.5 border-t border-slate-800 space-y-1">
                            <div class="flex items-center justify-between text-[11px] font-semibold">
                                <span class="text-slate-400">HSI ${speciesTitle}:</span>
                                <div class="flex items-center gap-1.5">
                                    <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold border ${hsiInfo.badgeClass}">${hsiInfo.label}</span>
                                    <span class="text-cyan-400 font-mono font-bold text-xs">${hsiVal}</span>
                                </div>
                            </div>
                            <p class="text-[10px] text-slate-400 leading-tight">${hsiInfo.desc}</p>
                        </div>
                    `;

                const popupHtml = `
                    <div class="p-2.5 w-[min(248px,calc(100vw-2rem))] max-w-[calc(100vw-2rem)] bg-slate-950 text-slate-200 rounded-xl border border-cyan-500/40 shadow-2xl font-sans">
                        <div class="flex items-start justify-between gap-1.5 border-b border-slate-800 pb-1.5 mb-1.5">
                            <div class="min-w-0">
                                <span class="font-bold text-[11px] font-mono text-cyan-400 block truncate">${p.cell_id}</span>
                                <span class="text-[10px] text-slate-400 font-mono block">${waypointStr}</span>
                            </div>
                            <span title="Proxy jarak pelabuhan asal aktif (1 NM = 1.852 km)" class="px-1.5 py-0.5 rounded text-[9px] font-mono font-semibold bg-cyan-950 border border-cyan-700/50 text-cyan-300 shrink-0 whitespace-nowrap">${jalurStr}</span>
                        </div>
                        <div class="grid grid-cols-2 gap-x-2 gap-y-0.5 text-[10px] font-mono text-slate-300">
                            <div>Dalam: <span class="text-white">${p.depth_m != null ? Number(p.depth_m).toFixed(0) : '-'} m</span></div>
                            <div>${distActive.hubName}: <span class="text-cyan-300 font-bold">${distActive.distNm} NM</span></div>
                            <div>SST: <span class="text-white">${p.sst_c} °C</span></div>
                            <div>Chl-a: <span class="text-white">${p.chla_mg_m3} mg/m³</span></div>
                        </div>
                        ${layerSectionHtml}
                        <div class="bmkg-grid-forecast mt-1.5 pt-1.5 border-t border-slate-800 text-[10px] leading-tight text-slate-400" aria-live="polite">Memuat prakiraan model BMKG untuk grid...</div>
                        <a href="/dashboard/trip-planner?lat=${p.center_lat}&lon=${p.center_lon}&hsi=${hsiVal}&species=${encodeURIComponent(this.selectedSpecies)}&date=${encodeURIComponent(this.latestDate)}&cell_id=${encodeURIComponent(p.cell_id || '')}&dom_zone=${encodeURIComponent(p.dom_zone || '')}&bycatch_traffic_light=${encodeURIComponent(p.bycatch_traffic_light || '')}"
                           class="seacast-popup-cta mt-2 w-full min-h-9 py-1.5 px-2.5 bg-cyan-500 hover:bg-cyan-400 text-slate-950 font-bold text-[11px] rounded-lg flex items-center justify-center gap-1 transition active:scale-95 shadow">
                            <span>Rencanakan Melaut</span>
                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>
                `;
                layer
                    .bindPopup(popupHtml, {
                        className: 'mapcn-dark-popup custom-leaflet-popup',
                        maxWidth: 265,
                        autoPanPaddingTopLeft: L.point(16, 76),
                        autoPanPaddingBottomRight: L.point(16, 24),
                    })
                    .openPopup();
                const weatherBox = layer.getPopup()?.getElement()?.querySelector('.bmkg-grid-forecast');
                if (weatherBox) {
                    const weatherUrl = `/api/bmkg/grid-forecast?lat=${encodeURIComponent(p.center_lat)}&lon=${encodeURIComponent(p.center_lon)}`;
                    const weatherController = new AbortController();
                    const weatherTimeout = setTimeout(() => weatherController.abort(), 18000);
                    fetch(weatherUrl, { signal: weatherController.signal })
                        .then((response) => response.json())
                        .then((payload) => {
                            if (!weatherBox.isConnected) return;
                            if (payload.status !== 'AVAILABLE') {
                                weatherBox.textContent = 'Prakiraan model BMKG untuk grid ini belum tersedia.';
                                return;
                            }
                            const date = new Date(payload.forecast_at);
                            const forecastTime = Number.isNaN(date.getTime())
                                ? '-'
                                : date.toLocaleString('id-ID', {
                                      timeZone: 'Asia/Jakarta',
                                      dateStyle: 'medium',
                                      timeStyle: 'short',
                                  }) + ' WIB';
                            weatherBox.textContent = `BMKG InaWaves · Titik model terdekat ${payload.model_lat}°, ${payload.model_lon}° · ${forecastTime} · Gelombang ${payload.wave_height_m} m · Angin ${payload.wind_speed_knots} knot dari ${payload.wind_from_degrees}°`;
                        })
                        .catch(() => {
                            if (weatherBox.isConnected) {
                                weatherBox.textContent = 'Koneksi lambat atau prakiraan BMKG belum tersedia. Coba pilih sel lagi.';
                            }
                        })
                        .finally(() => {
                            clearTimeout(weatherTimeout);
                        });
                }
            });
        },

        updateLayerStyle() {
            if (this.geojsonLayer) {
                this.geojsonLayer.eachLayer((layer) => {
                    if (layer.feature) {
                        layer.setStyle(this.styleFeature(layer.feature));
                    }
                });
            }
        },

        calculateHudStats(features) {
            if (!features.length) {
                this.hotspotCount = 0;
                this.meanHsi = 0;
                this.safePct = 0;
                this.bycatchCounts = { GREEN: 0, YELLOW: 0, RED: 0 };
                this.domCounts = { Z1: 0, Z2: 0, Z3: 0, Z4: 0, Z5: 0 };
                return;
            }

            let hotspots = 0;
            let sumHsi = 0;
            let safeCount = 0;
            const bc = { GREEN: 0, YELLOW: 0, RED: 0 };
            const dc = { Z1: 0, Z2: 0, Z3: 0, Z4: 0, Z5: 0 };

            features.forEach((f) => {
                const p = f.properties;
                if (p.is_hotspot) hotspots++;
                if (p.safety_advisory === 'AMAN_MELAUT') safeCount++;
                sumHsi += this.getSpeciesHsiValue(p);
                const b = p.bycatch_traffic_light;
                if (b && bc[b] !== undefined) bc[b]++;
                const z = (p.dom_zone || '').split('_')[0];
                if (dc[z] !== undefined) dc[z]++;
            });

            this.hotspotCount = hotspots;
            this.meanHsi = (sumHsi / features.length).toFixed(3);
            this.safePct = ((safeCount / features.length) * 100).toFixed(1);
            this.bycatchCounts = bc;
            this.domCounts = dc;
        },

        setLayerMode(mode) {
            this.activeLayer = mode;
            this.map?.closePopup();
            this.applyFilters();
        },

        setBycatch(val) {
            this.selectedBycatch = val;
            this.applyFilters();
        },

        applyFilters() {
            clearTimeout(this.filterTimer);
            this.loading = true;
            this.fetchError = null;
            this.filterTimer = setTimeout(() => {
                try {
                    if (this.allOceanFeatures.length > 0 || this.dataLoaded) {
                        this.applyClientFilters();
                        this.loading = false;
                    } else {
                        this.loadPredictionsSource();
                    }
                } catch (err) {
                    this.loading = false;
                    this.fetchError = 'Filter data gagal diterapkan. Muat ulang data untuk mencoba kembali.';
                    console.error('Gagal menerapkan filter radar:', err);
                }
            }, 100);
        },

        debounceApplyFilters() {
            clearTimeout(this.debounceTimer);
            this.debounceTimer = setTimeout(() => {
                this.applyFilters();
            }, 120);
        },

        resetFilters() {
            this.activeLayer = 'hsi';
            this.selectedSpecies = 'all';
            this.minHsi = 0.0;
            this.selectedDom = 'ALL';
            this.selectedBycatch = 'ALL';
            this.selectedSector = 'ALL';
            this.hotspotsOnly = false;
            this.layerOpacity = 0.75;
            this.selectedCell = null;
            this.applyFilters();
        },
    };
}
