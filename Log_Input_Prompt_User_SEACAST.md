# Log Lengkap Input Prompt Pengguna & Bukti Screenshot — Proyek SEACAST (WPPNRI 573)

- **ID Sesi Percakapan:** `651d3902-698f-40e4-bf3e-f7e31db31569`
- **Sumber Log:** `transcript_full.jsonl` (`USER_EXPLICIT` / `USER_INPUT`)
- **Total Input Prompt:** **348 prompt** (masing-masing dilengkapi bukti screenshot visual `prompt_001.png` – `prompt_348.png`)
- **Jumlah Hari Sesi Aktif:** **18 tanggal**

---

## Ringkasan Jumlah Prompt per Tanggal

| No | Tanggal (WIB) | Jumlah Prompt | Rentang Nomor Prompt | Bukti Screenshot |
|---:|:---|---:|:---|:---|
| 1 | `2026-11-01` | **5** | `#1` – `#5` | `prompt_001.png` – `prompt_005.png` |
| 2 | `2026-11-02` | **33** | `#6` – `#38` | `prompt_006.png` – `prompt_038.png` |
| 3 | `2026-11-03` | **61** | `#39` – `#99` | `prompt_039.png` – `prompt_099.png` |
| 4 | `2026-11-04` | **29** | `#100` – `#128` | `prompt_100.png` – `prompt_128.png` |
| 5 | `2026-11-05` | **6** | `#129` – `#134` | `prompt_129.png` – `prompt_134.png` |
| 6 | `2026-11-06` | **11** | `#135` – `#145` | `prompt_135.png` – `prompt_145.png` |
| 7 | `2026-11-07` | **29** | `#146` – `#174` | `prompt_146.png` – `prompt_174.png` |
| 8 | `2026-11-09` | **9** | `#175` – `#183` | `prompt_175.png` – `prompt_183.png` |
| 9 | `2026-11-10` | **23** | `#184` – `#206` | `prompt_184.png` – `prompt_206.png` |
| 10 | `2026-11-11` | **1** | `#207` – `#207` | `prompt_207.png` – `prompt_207.png` |
| 11 | `2026-11-13` | **11** | `#208` – `#218` | `prompt_208.png` – `prompt_218.png` |
| 12 | `2026-11-14` | **15** | `#219` – `#233` | `prompt_219.png` – `prompt_233.png` |
| 13 | `2026-11-15` | **14** | `#234` – `#247` | `prompt_234.png` – `prompt_247.png` |
| 14 | `2026-11-16` | **37** | `#248` – `#284` | `prompt_248.png` – `prompt_284.png` |
| 15 | `2026-11-17` | **4** | `#285` – `#288` | `prompt_285.png` – `prompt_288.png` |
| 16 | `2026-11-18` | **38** | `#289` – `#326` | `prompt_289.png` – `prompt_326.png` |
| 17 | `2026-11-19` | **15** | `#327` – `#341` | `prompt_327.png` – `prompt_341.png` |
| 18 | `2026-11-22` | **7** | `#342` – `#348` | `prompt_342.png` – `prompt_348.png` |

---

## Daftar Kronologis Seluruh Input Prompt beserta Bukti Screenshot

### Tanggal: `2026-11-01` (5 Prompt)

#### Prompt #1 — `2026-11-01 11:12:25 WIB` (Step `0`, Baris Log `1`)

![Bukti Screenshot Prompt #1](prompt_screenshots/prompt_001.png)

> # MASTER IMPLEMENTATION PROMPT
> # PHASE 4 — DYNAMIC OCEAN MANAGEMENT & DECISION SUPPORT SYSTEM (DOM-DSS)
> ## Sistem Intelijen Geospasial Perikanan Pelagis PPN Prigi — WPPNRI 573
> 
> ---
> 
> ## 1. ROLE & EXECUTION CONTEXT
> 
> Bertindak sebagai Senior Geospatial Software Architect, Oceanographic Data Scientist, Fisheries Informatics Engineer, dan Full-Stack Developer.
> 
> Anda bertanggung jawab melanjutkan pengembangan proyek:
> 
> **Sistem Intelijen Geospasial Perikanan Pelagis PPN Prigi — WPPNRI 573**
> 
> Workspace:
> 
> `C:\Users\ThinkPad\.gemini\antigravity\scratch\prigi-pelagis`
> 
> Mulai pekerjaan pada **PHASE 4 — Dynamic Ocean Management & Decision Support System (DOM-DSS)**.
> 
> Phase 4 merupakan kelanjutan dari fondasi Phase 1, Phase 2, dan Phase 3 yang telah dikembangkan sebelumnya. Tujuannya adalah mengintegrasikan data oseanografi, hasil pemodelan kesesuaian habitat relatif, indikator aktivitas perikanan, serta informasi risiko maritim ke dalam satu sistem pendukung keputusan berbasis geospasial.
> 
> ### Prinsip utama
> 
> 1. Audit terlebih dahulu sebelum mengubah kode.
> 2. Pertahankan arsitektur, struktur folder, database, API, dan desain dashboard yang sudah ada.
> 3. Jangan melakukan rewrite seluruh aplikasi.
> 4. Jangan menghapus atau mengganti hasil Phase 1–3 tanpa justifikasi teknis.
> 5. Seluruh fitur harus dapat ditelusuri ke sumber data dan proses pengolahannya.
> 6. Bedakan data observasi, historis, reanalisis, dan prakiraan.
> 7. Jangan mengubah indikator proxy menjadi klaim empiris.
> 8. Semua modul harus dapat bekerja secara independen dan terintegrasi.
> 9. Implementasi dilakukan bertahap, disertai pengujian.
> 10. Jangan mengklaim fitur selesai jika baru berupa dokumentasi, mockup, atau placeholder.
> 
> ---
> 
> ## 2. MISSION OBJECTIVE
> 
> Bangun DOM-DSS yang memiliki empat fungsi utama:
> 
> **A. Dynamic Ocean Monitoring**
> Memantau kondisi oseanografi dan meteorologi laut yang relevan terhadap perikanan pelagis.
> 
> **B. Pelagic Fishing Ground Advisory Screening**
> Menyajikan area kesesuaian habitat relatif berdasarkan hasil RHSI dan kondisi lingkungan.
> 
> **C. Maritime Risk Assessment**
> Menyajikan klasifikasi risiko kondisi laut sebagai informasi pendukung keselamatan pelayaran.
> 
> **D. Shark Bycatch Mitigation Screening**
> Menyajikan kandidat area kajian mitigasi tangkapan sampingan hiu berdasarkan informasi batimetri dan indikator yang tersedia.
> 
> Seluruh fungsi tersebut merupakan sistem pendukung keputusan akademik. Sistem tidak memiliki kewenangan menetapkan lokasi penangkapan, zona larangan, atau keputusan keselamatan pelayaran.
> 
> ---
> 
> ## 3. MANDATORY PRE-IMPLEMENTATION AUDIT
> 
> Sebelum membuat atau mengubah kode, lakukan audit menyeluruh terhadap workspace.
> 
> Periksa:
> 
> - Struktur folder dan file.
> - Backend dan frontend.
> - Database dan skema tabel.
> - API endpoints.
> - Sistem autentikasi jika tersedia.
> - Modul pemetaan dan konfigurasi Leaflet.
> - GeoJSON dan raster yang digunakan.
> - Pipeline preprocessing.
> - Output Phase 1–3.
> - Dokumentasi Phase 4.
> - File `PHASE_4_PRECONDITIONS_FINAL.md`.
> - File `PHASE_4_READINESS_GATE.json`.
> - Laporan validasi akhir readiness gate.
> - Changelog dan laporan audit sebelumnya.
> 
> ### Mandatory verification
> 
> Verifikasi secara aktual:
> 
> 1. Apakah seluruh data Phase 1–3 dapat dibaca oleh aplikasi?
> 2. Apakah struktur koordinat, CRS, resolusi, dan extent konsisten?
> 3. Apakah seluruh layer berada di dalam Sub-AOI Prigi?
> 4. Apakah hasil RHSI tersedia untuk ketiga spesies?
> 5. Apakah bobot ensemble dan formula disagreement sudah diimplementasikan?
> 6. Apakah 123 kandidat poligon dapat dibaca dan divalidasi?
> 7. Apakah metadata sumber dan waktu data tersedia?
> 8. Apakah terdapat data kosong, duplikat, atau inkonsistensi?
> 9. Apakah dashboard sebelumnya masih berjalan?
> 10. Apakah ada modul atau endpoint yang dapat digunakan kembali?
> 
> Jangan menganggap klaim dalam laporan audit sebagai bukti bahwa implementasi telah berjalan. Periksa kode, data, dan hasil pengujian secara langsung.
> 
> ### Output audit
> 
> Buat:
> 
> - `PHASE_4_INITIAL_CODEBASE_AUDIT.md`
> - `PHASE_4_EXISTING_ASSET_INVENTORY.json`
> - `PHASE_4_IMPLEMENTATION_PLAN.md`
> 
> Laporan harus mencantumkan:
> 
> - Komponen yang sudah tersedia.
> - Komponen yang dapat digunakan kembali.
> - Komponen yang perlu diperbaiki.
> - Komponen yang belum tersedia.
> - Risiko implementasi.
> - Dependency dan kebutuhan data.
> - Urutan implementasi.
> 
> Jangan lanjutkan perubahan kode sebelum audit selesai dan rencana implementasi terdokumentasi.
> 
> ---
> 
> ## 4. SCIENTIFIC AND GEOSPATIAL GUARDRAILS
> 
> Aturan berikut bersifat wajib dan tidak boleh dilanggar dalam implementasi.
> 
> ### 4.1 Fishing Ground Advisory
> 
> Tidak tersedia data koordinat penangkapan empiris yang memadai dari VMS, GPS kapal, atau e-logbook.
> 
> Karena itu:
> 
> - Jangan membuat titik GPS penangkapan sintetis.
> - Jangan menampilkan titik PFG sebagai lokasi kapal benar-benar menangkap ikan.
> - Gunakan istilah `Pelagic Fishing Ground Advisory Screening`.
> - Hasil RHSI merupakan indeks kesesuaian relatif, bukan probabilitas hasil tangkapan.
> - Jangan menyebut area RHSI tinggi sebagai fishing ground terkonfirmasi.
> - Jangan mengklaim peningkatan hasil tangkapan akibat rekomendasi sistem.
> 
> Tampilkan disclaimer:
> 
> "Area yang ditampilkan merupakan hasil screening kesesuaian habitat relatif berdasarkan indikator lingkungan dan pemodelan. Area ini bukan lokasi penangkapan aktual atau jaminan keberadaan ikan."
> 
> ### 4.2 RHSI and Ensemble Disagreement
> 
> Gunakan notasi:
> 
> \[
> RHSI_w=\sum_i w_i RHSI_i
> \]
> 
> Dengan:
> 
> \[
> w_i\geq 0,\qquad \sum_iw_i=1
> \]
> 
> Weighted ensemble disagreement:
> 
> \[
> \sigma_w=
> \sqrt{\sum_iw_i(RHSI_i-RHSI_w)^2}
> \]
> 
> Advisory score:
> 
> \[
> PFG_{advisory}=RHSI_w-\lambda\sigma_w
> \]
> 
> Baseline:
> 
> \[
> \lambda=0.5
> \]
> 
> Persyaratan:
> 
> - Tampilkan `RHSI_w` dan `sigma_w` secara terpisah.
> - Jelaskan bahwa sigma hanya merepresentasikan weighted ensemble disagreement.
> - Jangan menyebutnya sebagai total ecological uncertainty.
> - Simpan raw advisory score sebelum clipping.
> - Simpan visualization score secara terpisah.
> - Jangan menetapkan threshold rekomendasi 0.60 sebagai batas ilmiah universal.
> - Lakukan sensitivity analysis untuk beberapa nilai lambda dan bobot.
> - Dokumentasikan metode normalisasi bobot.
> - Jangan menganggap AUC terhadap label heuristik sebagai validasi biologis independen.
> 
> Jika formula belum tersedia dalam kode, implementasikan sebagai modul terpisah dan buat unit test numerik.
> 
> Gunakan test case:
> 
> - RHSI = [0.8, 0.6, 0.4]
> - weights = [0.5, 0.3, 0.2]
> - lambda = 0.5
> 
> Ekspektasi:
> 
> - Weighted mean = 0.66
> - Weighted disagreement sekitar 0.1562
> - Raw advisory score sekitar 0.5819
> 
> ### 4.3 Spatial Boundary
> 
> Seluruh analisis dibatasi pada Sub-AOI Prigi:
> 
> - Longitude: 111°E–113°E
> - Latitude: -8°S hingga -10.45°S
> 
> Batas koordinat tersebut hanya merupakan referensi bounding box, bukan pengganti batas poligon Sub-AOI.
> 
> Gunakan geometri Sub-AOI yang sebenarnya untuk spatial containment.
> 
> Persyaratan:
> 
> - Jangan melakukan extrapolation di luar Sub-AOI.
> - Gunakan CRS yang sesuai untuk perhitungan luas.
> - Jangan menghitung luas menggunakan bounding box.
> - Periksa seluruh layer dan hasil analisis terhadap batas AOI.
> - Tampilkan area di luar batas sebagai invalid atau excluded.
> 
> ### 4.4 Oceanographic Interpretation
> 
> Gunakan interpretasi ilmiah yang benar:
> 
> | Parameter | Interpretasi |
> |---|---|
> | SST | Kondisi suhu permukaan laut |
> | Chlorophyll-a | Indikator produktivitas primer |
> | Thermal Front | Gradien suhu horizontal |
> | Bathymetry | Kedalaman perairan |
> | Slope | Kemiringan dasar laut |
> | Ekman Transport | Transport massa air berdasarkan wind stress dan Coriolis |
> | Significant Wave Height | Tinggi gelombang signifikan |
> | Wind Speed | Kecepatan angin |
> 
> Larangan:
> 
> - Chlorophyll-a bukan bukti langsung keberadaan mangsa.
> - SST bukan bukti langsung keberadaan ikan.
> - Thermal front bukan otomatis feeding ground.
> - Korelasi lingkungan tidak membuktikan kausalitas.
> - Ekman transport harus memperhatikan wind stress, Coriolis, hemisfer, serta konvensi koordinat dan tanda.
> - dT/dz bukan indikator langsung upwelling.
> - ΔT coast-offshore harus disebut SST contrast jika belum dibuktikan sebagai indikator upwelling.
> - Z20 hanya digunakan sebagai kedalaman isoterm 20°C jika memang dihitung dari profil temperatur.
> 
> ### 4.5 Shark Bycatch Mitigation
> 
> Gunakan nama:
> 
> `Candidate Bathymetric Screening Polygons for Voluntary Shark Bycatch Review`
> 
> Jumlah kandidat yang dilaporkan: 123 poligon.
> 
> Persyaratan:
> 
> - Verifikasi ulang seluruh geometri.
> - Periksa CRS dan atribut kedalaman.
> - Periksa geometri kosong, invalid, duplikat, overlap, dan self-intersection.
> - Verifikasi luas dan lokasi terhadap Sub-AOI.
> - Jangan menyebutnya sebagai shark hotspot.
> - Jangan menyebutnya sebagai critical habitat.
> - Jangan menetapkannya sebagai no-take zone.
> - Jangan menetapkan larangan penangkapan otomatis.
> - Jangan menganggap kedalaman 150–1.200 m sebagai batas universal continental slope.
> - Bedakan bathymetry, thermocline, dan upwelling.
> 
> Mitigasi yang ditampilkan bersifat edukatif dan sukarela, misalnya:
> 
> - Edukasi penggunaan circle hooks dengan mempertimbangkan jenis alat tangkap dan spesies target.
> - Informasi non-entangling FAD.
> - Panduan safe release.
> - Dokumentasi dan pelaporan bycatch.
> - Anjuran peningkatan observer atau electronic monitoring.
> 
> Jangan mengklaim efektivitas universal dari satu metode mitigasi.
> 
> Untuk CITES:
> 
> - Verifikasi daftar Appendix yang berlaku.
> - Simpan tingkat identifikasi taksonomi.
> - Bedakan identifikasi genus dan spesies.
> - Jangan menetapkan status spesies tertentu jika data hanya `Carcharhinus spp.`.
> - Simpan tanggal dan versi referensi CITES.
> 
> ### 4.6 Maritime Safety
> 
> Bangun sistem klasifikasi risiko internal, bukan sistem jaminan keselamatan.
> 
> Persyaratan:
> 
> - Gunakan sumber BMKG resmi jika tersedia.
> - Cantumkan nama produk, waktu penerbitan, validitas, dan versi legenda.
> - Pisahkan sustained wind dan wind gust.
> - Bedakan freeboard dan draft.
> - Pertimbangkan karakteristik kapal, kondisi muatan, rute, dan profil perjalanan.
> - GT bukan satu-satunya dasar klasifikasi keselamatan.
> - Jangan menganggap Hs >2 m sebagai batas universal seluruh kapal.
> - Jangan membuat larangan berlayar otomatis.
> - Jangan menggunakan label `AMAN`.
> - Gunakan istilah seperti `LOWER RELATIVE RISK`, `MODERATE RELATIVE RISK`, `ELEVATED RISK`, dan `HIGH RISK SCREENING`.
> - Berikan disclaimer bahwa keputusan keselamatan tetap mengacu pada informasi resmi dan otoritas yang berwenang.
> 
> Jika data tidak tersedia atau kedaluwarsa, tampilkan:
> 
> `DATA UNAVAILABLE`
> atau
> `STALE DATA`
> 
> Jangan mempertahankan status risiko lama seolah-olah merupakan kondisi terkini.
> 
> ### 4.7 Data Provenance
> 
> Setiap layer wajib memiliki metadata:
> 
> - `dataset_id`
> - `variable`
> - `source_name`
> - `source_url`
> - `provider`
> - `data_type`
> - `temporal_start`
> - `temporal_end`
> - `acquisition_time`
> - `publication_time`
> - `retrieval_time`
> - `valid_time_start`
> - `valid_time_end`
> - `spatial_resolution`
> - `temporal_resolution`
> - `crs`
> - `processing_method`
> - `interpolation_method`
> - `missing_data_flag`
> - `model_version`
> - `quality_status`
> 
> Gunakan kategori:
> 
> - `HISTORICAL`
> - `REANALYSIS`
> - `OBSERVATION`
> - `FORECAST`
> 
> Jangan menganggap ERA5 atau GLORYS reanalysis sebagai prakiraan operasional.
> 
> Data historis dan reanalisis tetap dapat digunakan untuk analisis retrospektif, klimatologi, anomali, pelatihan model, evaluasi historis, dan hindcast.
> 
> ---
> 
> ## 5. PHASE 4 IMPLEMENTATION ARCHITECTURE
> 
> Implementasikan secara modular.
> 
> ### MODULE 1 — Data Integration & Provenance
> 
> Tujuan:
> 
> Mengintegrasikan seluruh sumber data oseanografi, meteorologi, dan hasil model.
> 
> Data yang diintegrasikan:
> 
> - SST
> - Chlorophyll-a
> - Thermal Front
> - Bathymetry
> - Slope
> - Ekman Transport
> - Significant Wave Height
> - Wind Speed
> - Ocean Current jika tersedia
> - RHSI per spesies
> - Ensemble disagreement
> - Candidate Bathymetric Screening Polygons
> 
> Kebutuhan:
> 
> 1. Data ingestion layer.
> 2. Data validation.
> 3. Metadata registry.
> 4. Spatial and temporal harmonization.
> 5. Data freshness checker.
> 6. Missing data handling.
> 7. API data service.
> 
> Jangan memaksa semua dataset menggunakan resolusi yang sama jika hal tersebut menyebabkan hilangnya informasi atau interpolasi yang tidak tepat.
> 
> ### MODULE 2 — Dynamic Ocean Condition Monitoring
> 
> Bangun dashboard pemantauan kondisi laut.
> 
> Fitur:
> 
> - SST monitoring.
> - SST anomaly jika baseline tersedia.
> - Chlorophyll-a monitoring.
> - Thermal front visualization.
> - Wave condition monitoring.
> - Wind monitoring.
> - Ocean current visualization jika tersedia.
> - Temporal trend.
> - Spatial distribution.
> - Layer comparison.
> 
> Setiap visualisasi harus mencantumkan:
> 
> - Nama variabel.
> - Satuan.
> - Waktu data.
> - Sumber data.
> - Resolusi.
> - Status freshness.
> - Keterangan interpretasi.
> 
> Sediakan temporal selector dan layer selector.
> 
> Jangan menampilkan data historis sebagai kondisi real-time.
> 
> ### MODULE 3 — Pelagic Fishing Ground Advisory Screening
> 
> Bangun modul screening kesesuaian habitat relatif untuk:
> 
> - Skipjack tuna (*Katsuwonus pelamis*).
> - Yellowfin tuna (*Thunnus albacares*).
> - Albacore (*Thunnus alalunga*).
> 
> Fitur:
> 
> 1. RHSI layer per spesies.
> 2. Weighted ensemble RHSI.
> 3. Ensemble disagreement.
> 4. Advisory score.
> 5. Lambda sensitivity.
> 6. Weight sensitivity.
> 7. Temporal comparison.
> 8. Spatial comparison.
> 9. Area statistics.
> 10. Export hasil screening.
> 
> Tampilkan setiap spesies secara terpisah.
> 
> Jangan mencampurkan ketiga spesies menjadi satu indeks tanpa metodologi yang jelas.
> 
> Tampilkan legenda:
> 
> - Relative suitability: Low.
> - Relative suitability: Moderate.
> - Relative suitability: High.
> 
> Legenda tersebut harus berbasis klasifikasi yang terdokumentasi dan dapat dikonfigurasi, bukan threshold universal.
> 
> Sediakan panel penjelasan:
> 
> - Mengapa area memiliki RHSI relatif tinggi?
> - Variabel apa yang berkontribusi?
> - Seberapa besar disagreement antar-model?
> - Apakah data yang digunakan historis, reanalisis, observasi, atau forecast?
> - Apa keterbatasan hasil?
> 
> ### MODULE 4 — Maritime Risk Assessment
> 
> Bangun modul screening risiko maritim.
> 
> Indikator:
> 
> - Significant Wave Height.
> - Wind Speed.
> - Wind Gust jika tersedia.
> - Ocean Current jika relevan.
> - Data resmi BMKG jika tersedia.
> 
> Fitur:
> 
> - Peta kondisi laut.
> - Klasifikasi risiko internal.
> - Informasi sumber dan freshness.
> - Riwayat kondisi.
> - Panel peringatan data kedaluwarsa.
> - Informasi keterbatasan interpretasi.
> 
> Jika tersedia profil kapal, buat parameter konfigurasi berdasarkan:
> 
> - Jenis kapal.
> - GT.
> - Panjang kapal.
> - Freeboard.
> - Draft.
> - Karakteristik stabilitas.
> - Kapasitas muatan.
> - Profil perjalanan.
> 
> Jangan menganggap parameter tersebut cukup untuk menghasilkan sertifikasi keselamatan kapal.
> 
> Jika belum tersedia, gunakan klasifikasi kondisi lingkungan umum dan beri label bahwa penilaian belum disesuaikan dengan karakteristik kapal.
> 
> ### MODULE 5 — Shark Bycatch Mitigation Screening
> 
> Bangun modul berbasis 123 kandidat poligon.
> 
> Fitur:
> 
> - Visualisasi kandidat poligon.
> - Informasi kedalaman.
> - Statistik luas.
> - Atribut geospasial.
> - Spatial intersection dengan parameter lingkungan jika tersedia.
> - Informasi mitigasi sukarela.
> - Taxonomic reference.
> - CITES reference.
> - Data gap indicator.
> 
> Jangan menghasilkan estimasi jumlah hiu atau probabilitas bycatch tanpa data yang memadai.
> 
> Tampilkan disclaimer:
> 
> "Poligon merupakan kandidat screening batimetri untuk kajian mitigasi bycatch sukarela. Poligon bukan lokasi keberadaan hiu yang telah terkonfirmasi, bukan hotspot bycatch tervalidasi, dan bukan zona larangan penangkapan."
> 
> ### MODULE 6 — Integrated Decision Support Dashboard
> 
> Gabungkan modul-modul sebelumnya ke dalam satu dashboard.
> 
> Komponen utama:
> 
> 1. Overview.
> 2. Ocean Condition Monitoring.
> 3. Pelagic Advisory Screening.
> 4. Maritime Risk Assessment.
> 5. Shark Bycatch Mitigation.
> 6. Data Provenance.
> 7. System Status.
> 
> Dashboard harus menampilkan ringkasan:
> 
> - Status data terbaru.
> - Variabel yang tersedia.
> - Variabel yang kedaluwarsa.
> - Area RHSI relatif tinggi.
> - Ensemble disagreement.
> - Status risiko maritim.
> - Jumlah kandidat poligon.
> - Status validasi data.
> 
> Jangan membuat angka ringkasan jika data sumber tidak tersedia.
> 
> ---
> 
> ## 6. USER INTERFACE AND DESIGN REQUIREMENTS
> 
> Pertahankan gaya visual dashboard yang telah ada.
> 
> Jangan melakukan redesign total.
> 
> Prinsip desain:
> 
> - Professional scientific geospatial dashboard.
> - Clean and minimal.
> - High information density without visual clutter.
> - Consistent typography.
> - Consistent color palette.
> - Clear map hierarchy.
> - Responsive layout.
> - Accessible contrast.
> - Functional controls.
> 
> Gunakan komponen visual yang sesuai:
> 
> - Interactive map.
> - Layer control.
> - Time slider.
> - Date selector.
> - Species selector.
> - Legend.
> - Metric cards.
> - Data table.
> - Trend charts.
> - Metadata panel.
> - Tooltip.
> - Status indicators.
> 
> Jangan membuat tombol yang tidak berfungsi.
> 
> Jangan menampilkan data dummy seolah-olah data aktual.
> 
> Jika menggunakan placeholder selama pengembangan, beri label `DEMO DATA` atau `NOT CONNECTED`.
> 
> ---
> 
> ## 7. BACKEND AND DATA ARCHITECTURE
> 
> Audit arsitektur existing sebelum menentukan implementasi.
> 
> Utamakan reuse teknologi dan library yang sudah digunakan.
> 
> Jika diperlukan, pisahkan tanggung jawab menjadi:
> 
> - Data ingestion.
> - Data processing.
> - Spatial analysis.
> - Model inference.
> - API services.
> - Dashboard frontend.
> - Provenance management.
> - Validation and logging.
> 
> Persyaratan teknis:
> 
> 1. API response konsisten.
> 2. Error handling jelas.
> 3. Logging tersedia.
> 4. Validasi input.
> 5. Pengelolaan file dan dataset aman.
> 6. Tidak ada hardcoded credential.
> 7. Tidak ada fake live endpoint.
> 8. Data caching tidak boleh menghilangkan metadata waktu.
> 9. Semua operasi spasial menggunakan CRS yang tepat.
> 10. Proses berat tidak boleh memblokir UI.
> 
> Jangan menambah dependency besar tanpa justifikasi.
> 
> Jangan mengganti teknologi yang sudah berjalan hanya karena ada alternatif yang lebih baru.
> 
> ---
> 
> ## 8. TESTING AND VALIDATION
> 
> Setiap modul harus memiliki pengujian.
> 
> ### A. Data Tests
> 
> - Dataset loading.
> - Missing values.
> - Duplicate records.
> - Invalid timestamps.
> - CRS validation.
> - Spatial extent.
> - Temporal extent.
> - Data freshness.
> - Provenance completeness.
> 
> ### B. RHSI Tests
> 
> - Weight sum equals 1.
> - Non-negative weights.
> - Weighted mean correctness.
> - Weighted disagreement correctness.
> - Advisory score correctness.
> - Lambda sensitivity.
> - No-data behavior.
> - Spatial masking.
> 
> ### C. Geospatial Tests
> 
> - Geometry validity.
> - Geometry type.
> - Feature count.
> - Duplicate geometry.
> - Self-intersection.
> - Overlap.
> - Sub-AOI containment.
> - Area calculation.
> - CRS consistency.
> 
> ### D. Maritime Risk Tests
> 
> - Unit consistency.
> - Stale data handling.
> - Missing data handling.
> - Sustained wind versus gust.
> - Risk classification logic.
> - Vessel profile dependency.
> - No automatic safety guarantee.
> 
> ### E. Frontend Tests
> 
> - Layer loading.
> - Species selection.
> - Time selection.
> - Legend consistency.
> - Popup content.
> - API error handling.
> - Empty state.
> - Responsive layout.
> 
> ### F. Integration Tests
> 
> Pastikan seluruh modul bekerja bersama tanpa merusak fungsi dashboard sebelumnya.
> 
> Setiap hasil pengujian harus menyertakan:
> 
> - Test ID.
> - Test objective.
> - Input.
> - Expected output.
> - Actual output.
> - PASS / FAIL.
> - Evidence.
> - Notes.
> 
> ---
> 
> ## 9. IMPLEMENTATION SEQUENCE
> 
> Kerjakan secara bertahap.
> 
> ### PHASE 4.0 — Initial Audit
> 
> Selesaikan audit workspace dan inventarisasi aset.
> 
> Jangan mengubah kode.
> 
> ### PHASE 4.1 — Data Integration & Provenance
> 
> Bangun data registry, ingestion, metadata, validasi, dan freshness monitoring.
> 
> Uji seluruh dataset sebelum digunakan modul berikutnya.
> 
> ### PHASE 4.2 — Ocean Monitoring
> 
> Bangun visualisasi kondisi oseanografi dan meteorologi.
> 
> Pastikan seluruh layer dan temporal selector bekerja.
> 
> ### PHASE 4.3 — PFG Advisory Screening
> 
> Implementasikan RHSI ensemble, disagreement, advisory score, dan sensitivity analysis.
> 
> Pastikan formula memiliki unit test.
> 
> ### PHASE 4.4 — Maritime Risk Assessment
> 
> Implementasikan klasifikasi risiko internal dan integrasi sumber data resmi yang tersedia.
> 
> ### PHASE 4.5 — Shark Bycatch Mitigation Screening
> 
> Validasi 123 poligon dan bangun visualisasi screening serta edukasi mitigasi.
> 
> ### PHASE 4.6 — Integrated Dashboard
> 
> Integrasikan seluruh modul ke dalam dashboard utama.
> 
> ### PHASE 4.7 — System Validation
> 
> Lakukan regression test, integration test, spatial test, scientific validation, dan dokumentasi.
> 
> Jangan melewati fase jika dependency utamanya belum lolos pengujian.
> 
> ---
> 
> ## 10. DOCUMENTATION AND DELIVERABLES
> 
> Buat dokumentasi berikut:
> 
> 1. `PHASE_4_INITIAL_CODEBASE_AUDIT.md`
> 2. `PHASE_4_EXISTING_ASSET_INVENTORY.json`
> 3. `PHASE_4_IMPLEMENTATION_PLAN.md`
> 4. `PHASE_4_DATA_DICTIONARY.md`
> 5. `PHASE_4_DATA_PROVENANCE.md`
> 6. `PHASE_4_API_DOCUMENTATION.md`
> 7. `PHASE_4_SCIENTIFIC_METHODOLOGY.md`
> 8. `PHASE_4_TESTING_REPORT.md`
> 9. `PHASE_4_VALIDATION_REPORT.md`
> 10. `PHASE_4_CHANGELOG.md`
> 11. `PHASE_4_FINAL_IMPLEMENTATION_REPORT.md`
> 
> Dokumentasikan:
> 
> - Perubahan file.
> - Fungsi baru.
> - API baru.
> - Dataset baru.
> - Dependency baru.
> - Parameter model.
> - Rumus.
> - Asumsi.
> - Keterbatasan.
> - Hasil pengujian.
> - Known issues.
> - Next steps.
> 
> ---
> 
> ## 11. DEFINITION OF DONE
> 
> Phase 4 prototype dinyatakan selesai apabila:
> 
> - Seluruh modul utama sudah diimplementasikan.
> - Data provenance berfungsi.
> - Data freshness dapat diperiksa.
> - Ocean monitoring dapat digunakan.
> - PFG advisory screening dapat dihitung dan divisualisasikan.
> - RHSI dan disagreement ditampilkan secara terpisah.
> - Sensitivity analysis tersedia.
> - Maritime risk assessment berfungsi dengan disclaimer yang tepat.
> - Kandidat poligon bycatch tervalidasi secara geospasial.
> - Dashboard terintegrasi.
> - API berfungsi.
> - Tidak ada data dummy yang menyamar sebagai data aktual.
> - Seluruh pengujian kritis lulus atau memiliki pengecualian yang terdokumentasi.
> - Dashboard Phase sebelumnya tetap berfungsi.
> - Dokumentasi lengkap.
> 
> Status penyelesaian harus dibedakan:
> 
> - `PASS`
> - `PARTIAL`
> - `FAIL`
> - `NOT_APPLICABLE`
> - `NEEDS_VERIFICATION`
> 
> Jangan mengubah status menjadi PASS hanya karena fitur telah didokumentasikan.
> 
> ---
> 
> ## 12. STRICT PROHIBITIONS
> 
> DILARANG:
> 
> 1. Membuat koordinat GPS penangkapan fiktif.
> 2. Mengklaim RHSI sebagai probabilitas hasil tangkapan.
> 3. Mengklaim model telah tervalidasi secara biologis jika label pelatihan bersifat heuristik.
> 4. Melakukan extrapolation di luar Sub-AOI.
> 5. Mengklaim kandidat poligon sebagai shark hotspot.
> 6. Menetapkan no-take zone tanpa kewenangan dan bukti.
> 7. Membuat larangan berlayar otomatis.
> 8. Menggunakan label `AMAN` sebagai jaminan keselamatan.
> 9. Menampilkan data historis sebagai real-time.
> 10. Menyembunyikan data kedaluwarsa.
> 11. Mengarang hasil pengujian.
> 12. Mengubah dashboard existing secara destruktif.
> 13. Menghapus fitur lama tanpa persetujuan.
> 14. Menyatakan sistem siap operasional hanya karena prototype berhasil dijalankan.
> 
> Seluruh implementasi harus mematuhi regulasi perikanan, pelayaran, konservasi, dan ketentuan resmi yang berlaku. Jika mengutip regulasi, verifikasi versi dan status keberlakuannya melalui sumber resmi.
> 
> ---
> 
> ## 13. FIRST EXECUTION INSTRUCTION
> 
> **MULAI SEKARANG DENGAN PHASE 4.0 — INITIAL CODEBASE AUDIT.**
> 
> Jangan langsung mengimplementasikan seluruh modul sekaligus.
> 
> Lakukan:
> 
> 1. Inspect workspace.
> 2. Read seluruh dokumentasi Phase 1–3 dan Phase 4 preconditions.
> 3. Inventarisasi kode, data, API, database, dan dashboard.
> 4. Verifikasi kesiapan data aktual.
> 5. Identifikasi gap implementasi.
> 6. Buat tiga dokumen audit awal.
> 7. Susun dependency graph.
> 8. Susun urutan pengerjaan Phase 4.1–4.7.
> 9. Laporkan temuan dan rekomendasi teknis.
> 
> Setelah Phase 4.0 selesai, berhenti dan sajikan laporan audit serta rencana implementasi untuk ditinjau sebelum melanjutkan perubahan kode.
> 
> **FINAL DIRECTIVE:**
> 
> Prioritaskan scientific integrity, data traceability, geospatial correctness, reproducibility, software reliability, dan backward compatibility.
> 
> Tujuan proyek bukan sekadar membuat dashboard yang terlihat canggih, melainkan membangun sistem intelijen geospasial perikanan pelagis yang metodologinya dapat dipertanggungjawabkan, transparan terhadap keterbatasan data, dan dapat dikembangkan menuju validasi operasional di masa depan.

#### Prompt #2 — `2026-11-01 11:28:13 WIB` (Step `89`, Baris Log `90`)

![Bukti Screenshot Prompt #2](prompt_screenshots/prompt_002.png)

> # MASTER PROMPT — PROJECT CONTEXT EXTRACTION & VALIDATION PACKAGE
> ## Sistem Intelijen Geospasial Perikanan Pelagis PPN Prigi — WPPNRI 573
> ### Comprehensive Project Summary for Independent Phase 4 Validation
> 
> ## 1. ROLE
> 
> Bertindak sebagai Senior Technical Auditor, Geospatial Data Scientist, Oceanographic Researcher, Fisheries Informatics Specialist, dan Software Architect.
> 
> Tugas Anda adalah melakukan audit dokumentasi dan ekstraksi informasi menyeluruh terhadap workspace proyek:
> 
> `C:\Users\ThinkPad\.gemini\antigravity\scratch\prigi-pelagis`
> 
> Proyek ini merupakan Sistem Intelijen Geospasial Perikanan Pelagis PPN Prigi — WPPNRI 573.
> 
> Saya membutuhkan satu paket laporan yang dapat digunakan oleh auditor eksternal untuk memahami kondisi proyek, memvalidasi hasil Phase 1–3, serta menilai kesiapan implementasi Phase 4 — Dynamic Ocean Management & Decision Support System (DOM-DSS).
> 
> **Fokus utama bukan membuat laporan yang terlihat bagus, melainkan mengumpulkan fakta, bukti, referensi file, konfigurasi, dan hasil pengujian yang benar-benar tersedia di workspace.**
> 
> ## 2. AUDIT RULES
> 
> Ikuti ketentuan berikut:
> 
> 1. Periksa file dan folder aktual dalam workspace.
> 2. Jangan hanya mengandalkan ringkasan percakapan atau laporan terdahulu.
> 3. Jangan mengarang informasi yang tidak ditemukan.
> 4. Jangan mengubah kode, database, konfigurasi, atau dataset.
> 5. Jangan menghapus atau memindahkan file.
> 6. Jangan menjalankan proses berat yang dapat mengubah output penelitian.
> 7. Jangan menganggap dokumentasi sebagai bukti implementasi.
> 8. Bedakan fakta terverifikasi, klaim dokumentasi, dan informasi yang belum diketahui.
> 9. Setiap temuan harus mencantumkan path file sumber.
> 10. Jika memungkinkan, sertakan nama fungsi, class, endpoint, tabel, baris kode, atau parameter yang relevan.
> 11. Jika suatu pengujian belum dilakukan, nyatakan belum dilakukan.
> 12. Jangan memberikan status PASS tanpa bukti yang dapat diperiksa.
> 
> Gunakan status:
> 
> - `VERIFIED`: diperiksa langsung dari file, kode, data, atau hasil pengujian.
> - `DOCUMENTED`: hanya tercantum dalam dokumentasi.
> - `PARTIALLY_VERIFIED`: sebagian informasi telah diverifikasi.
> - `NOT_FOUND`: tidak ditemukan dalam workspace.
> - `NOT_TESTED`: belum dilakukan pengujian.
> - `CONFLICTING`: terdapat informasi yang saling bertentangan.
> 
> ## 3. PROJECT OVERVIEW
> 
> Ekstrak informasi berikut:
> 
> - Nama proyek.
> - Tujuan penelitian dan pengembangan sistem.
> - Wilayah studi.
> - Sub-AOI yang digunakan.
> - Target spesies pelagis.
> - Masalah penelitian.
> - Pendekatan ilmiah.
> - Pendekatan geospasial.
> - Arsitektur sistem.
> - Teknologi yang digunakan.
> - Status terakhir setiap phase.
> - Output utama setiap phase.
> 
> Jelaskan hubungan antara Phase 1, Phase 2, Phase 3, dan Phase 4.
> 
> Jangan mengasumsikan isi suatu phase jika dokumentasinya tidak tersedia.
> 
> ## 4. PHASE 1–3 TECHNICAL SUMMARY
> 
> Buat ringkasan terstruktur untuk masing-masing phase.
> 
> ### PHASE 1 — Data Collection & Initial Processing
> 
> Identifikasi:
> 
> - Sumber data.
> - Variabel.
> - Rentang waktu.
> - Resolusi spasial.
> - Resolusi temporal.
> - Format data.
> - Preprocessing.
> - Spatial boundary.
> - Temporal coverage.
> - Output.
> - Lokasi file.
> - Permasalahan data.
> 
> ### PHASE 2 — Oceanographic and Fisheries Analysis
> 
> Identifikasi:
> 
> - Analisis oseanografi.
> - Analisis perikanan.
> - Variabel lingkungan.
> - Analisis statistik.
> - Analisis spasial.
> - Hubungan parameter lingkungan dengan perikanan.
> - Metode dan parameter.
> - Output.
> - Keterbatasan interpretasi.
> 
> Bedakan hubungan statistik, korelasi, dan hubungan kausal.
> 
> ### PHASE 3 — Species Habitat Suitability Modeling
> 
> Identifikasi setiap spesies:
> 
> 1. Skipjack tuna (*Katsuwonus pelamis*).
> 2. Yellowfin tuna (*Thunnus albacares*).
> 3. Albacore (*Thunnus alalunga*).
> 
> Untuk setiap spesies, ekstrak:
> 
> - Predictor variables.
> - Presence data.
> - Background data.
> - Sumber presence.
> - Metode pembentukan presence.
> - Jumlah sampel.
> - Data splitting.
> - Spatial cross-validation.
> - Model MaxEnt.
> - Model Random Forest.
> - Model GLM.
> - Ensemble methodology.
> - AUC.
> - TSS.
> - Variable importance.
> - RHSI output.
> - Ensemble disagreement.
> - Model limitations.
> - Output file paths.
> 
> **Perhatian khusus:**
> 
> Verifikasi apakah presence merupakan observasi empiris atau proxy heuristik.
> 
> Jika label dibentuk menggunakan variabel prediktor atau threshold kesesuaian yang sama, identifikasi risiko circularity.
> 
> Jangan menyebut hasil evaluasi terhadap label heuristik sebagai validasi biologis independen.
> 
> Pastikan interpretasi RHSI sebagai relative habitat suitability index, bukan probabilitas absolut hasil tangkapan.
> 
> ## 5. DATA INVENTORY
> 
> Buat inventarisasi seluruh dataset penting.
> 
> Gunakan tabel:
> 
> | Dataset | Variabel | Provider | Periode | Resolusi | Format | CRS | Path | Status |
> |---|---|---|---|---|---|---|---|---|
> 
> Prioritaskan:
> 
> - SST.
> - Chlorophyll-a.
> - Thermal Front.
> - Bathymetry / GEBCO.
> - Slope.
> - Ekman Transport.
> - ERA5.
> - GLORYS.
> - Significant Wave Height.
> - Wind Speed.
> - RHSI per spesies.
> - Ensemble disagreement.
> - Sub-AOI Prigi.
> - 123 Candidate Bathymetric Screening Polygons.
> - Data produksi dan trip perikanan.
> 
> Untuk setiap dataset, jelaskan:
> 
> - Apakah file benar-benar tersedia?
> - Apakah file dapat dibaca?
> - Apakah metadata lengkap?
> - Apakah periode data konsisten?
> - Apakah data historis, reanalisis, observasi, atau prakiraan?
> - Apakah terdapat interpolasi atau imputasi?
> - Apakah terdapat missing values?
> 
> Jangan mencantumkan dataset sebagai tersedia jika hanya disebutkan dalam dokumentasi.
> 
> ## 6. MODEL AND SCIENTIFIC VALIDATION INVENTORY
> 
> Identifikasi seluruh script yang berkaitan dengan:
> 
> - Preprocessing.
> - Data extraction.
> - Oceanographic analysis.
> - Proxy presence generation.
> - Background sampling.
> - MaxEnt.
> - Random Forest.
> - GLM.
> - Ensemble.
> - RHSI.
> - Ensemble disagreement.
> - Spatial cross-validation.
> - Sensitivity analysis.
> 
> Untuk setiap script:
> 
> | Script | Fungsi | Input | Output | Parameter | Dependencies | Execution Evidence |
> |---|---|---|---|---|---|---|
> 
> Ekstrak formula yang benar-benar digunakan dalam kode.
> 
> Periksa secara khusus:
> 
> ### RHSI weighted ensemble
> 
> \[
> RHSI_w=\sum_iw_iRHSI_i
> \]
> 
> ### Weighted disagreement
> 
> \[
> \sigma_w=\sqrt{\sum_iw_i(RHSI_i-RHSI_w)^2}
> \]
> 
> ### Advisory score
> 
> \[
> PFG_{advisory}=RHSI_w-\lambda\sigma_w
> \]
> 
> Jelaskan apakah ketiga formula tersebut:
> 
> - Hanya terdokumentasi.
> - Sudah ditulis dalam kode.
> - Sudah dijalankan.
> - Sudah diuji dengan unit test.
> 
> Jika bobot atau rumus berbeda, tampilkan rumus aktual dari kode.
> 
> ## 7. GEOSPATIAL DATA VALIDATION
> 
> Periksa seluruh file spasial yang tersedia.
> 
> Prioritaskan:
> 
> - Sub-AOI Prigi.
> - GeoJSON 123 kandidat poligon.
> - RHSI raster.
> - Raster parameter oseanografi.
> - Output PFG.
> - Layer bathymetry.
> - Layer slope.
> 
> Identifikasi:
> 
> - CRS.
> - Geometry type.
> - Feature count.
> - Raster dimensions.
> - Pixel size.
> - Bounds.
> - NoData values.
> - Geometry validity.
> - Duplicate features.
> - Self-intersection.
> - Overlap.
> - Spatial intersection.
> - Area calculation method.
> - Spatial containment.
> 
> Pastikan luas dihitung dalam CRS equal-area atau proyeksi yang sesuai.
> 
> Periksa apakah seluruh hasil analisis berada dalam poligon Sub-AOI sebenarnya, bukan hanya bounding box:
> 
> - Longitude: 111°E–113°E.
> - Latitude: -8°S hingga -10.45°S.
> 
> Jangan menyimpulkan validitas geometri hanya karena GeoJSON berhasil dibuka di Leaflet.
> 
> Jika belum diuji, tandai `NOT_TESTED`.
> 
> ## 8. PHASE 4 READINESS DOCUMENTS
> 
> Temukan dan analisis dokumen berikut:
> 
> - `PHASE_4_PRECONDITIONS_FINAL.md`
> - `PHASE_4_READINESS_GATE.json`
> - `PHASE_4_FINAL_READINESS_VALIDATION_REPORT.md`
> - `PHASE_4_IMPLEMENTATION_PLAN.md`
> - `PHASE_4_INITIAL_CODEBASE_AUDIT.md`
> - `PHASE_4_EXISTING_ASSET_INVENTORY.json`
> - Changelog dan laporan audit terkait.
> 
> Jika nama file berbeda, cari dokumen yang memiliki fungsi setara dan laporkan nama aktualnya.
> 
> Ekstrak:
> 
> 1. Empat blocking constraints.
> 2. Lima scientific protocols.
> 3. Prohibited actions.
> 4. Dua belas readiness checks PG-01 sampai PG-12.
> 5. Status setiap check.
> 6. Bukti pendukung.
> 7. Gap yang belum diselesaikan.
> 8. Perbedaan antara dokumentasi dan implementasi.
> 
> Buat tabel:
> 
> | ID | Requirement | Declared Status | Actual Evidence | Verified Status | Gap |
> |---|---|---|---|---|---|
> 
> Jangan menyamakan status dalam JSON dengan status verifikasi aktual.
> 
> ## 9. SOFTWARE ARCHITECTURE INVENTORY
> 
> Audit aplikasi yang sudah ada.
> 
> Identifikasi:
> 
> ### Frontend
> - Framework.
> - Entry point.
> - Dashboard pages.
> - Map library.
> - Chart library.
> - UI components.
> - Layer controls.
> - Existing visual design.
> 
> ### Backend
> - Programming language.
> - Framework.
> - Main entry point.
> - API routes.
> - Services.
> - Processing modules.
> - Authentication jika tersedia.
> 
> ### Database
> - DBMS.
> - Database schema.
> - Tables.
> - Relationships.
> - Data storage.
> - Connection configuration.
> 
> ### Infrastructure
> - Deployment architecture.
> - Environment configuration.
> - Dependencies.
> - External services.
> - Data storage locations.
> - Logging.
> 
> Buat diagram arsitektur menggunakan Mermaid jika informasi mencukupi.
> 
> Bedakan komponen yang benar-benar ditemukan dengan komponen yang hanya direncanakan.
> 
> ## 10. API AND DASHBOARD FUNCTIONALITY
> 
> Inventarisasi seluruh endpoint API.
> 
> | Endpoint | Method | Function | Input | Output | Authentication | Test Evidence |
> |---|---|---|---|---|---|---|
> 
> Periksa apakah dashboard sudah memiliki:
> 
> - Oceanographic map.
> - Species selector.
> - Time selector.
> - RHSI visualization.
> - Risk monitoring.
> - Bycatch polygon visualization.
> - Data provenance.
> - Metadata display.
> - Error handling.
> - Loading state.
> - Empty state.
> 
> Untuk setiap fitur, beri status:
> 
> - Implemented and tested.
> - Implemented but not tested.
> - UI only.
> - Planned.
> - Not available.
> 
> Jangan mengklaim fitur berfungsi hanya karena terdapat tombol atau komponen visual.
> 
> ## 11. PHASE 4 IMPLEMENTATION GAP ANALYSIS
> 
> Bandingkan kondisi sistem aktual dengan kebutuhan Phase 4.
> 
> Analisis enam modul:
> 
> 1. Data Integration & Provenance.
> 2. Dynamic Ocean Condition Monitoring.
> 3. Pelagic Fishing Ground Advisory Screening.
> 4. Maritime Risk Assessment.
> 5. Shark Bycatch Mitigation Screening.
> 6. Integrated Decision Support Dashboard.
> 
> Gunakan matriks:
> 
> | Module | Existing Assets | Missing Components | Dependencies | Risk | Readiness |
> |---|---|---|---|---|---|
> 
> Identifikasi:
> 
> - Komponen yang dapat langsung digunakan kembali.
> - Komponen yang perlu refactoring.
> - Komponen yang perlu dibuat.
> - Dataset yang masih diperlukan.
> - API yang perlu dikembangkan.
> - Validasi yang harus diselesaikan.
> 
> Jangan merekomendasikan rewrite aplikasi tanpa bukti bahwa arsitektur existing tidak memadai.
> 
> ## 12. CONTRADICTION AND DATA CONSISTENCY AUDIT
> 
> Cari inkonsistensi antara:
> 
> - Dokumen Phase 1–3.
> - Script.
> - Output model.
> - Dataset.
> - GeoJSON.
> - JSON configuration.
> - API.
> - Dashboard.
> - Readiness documents.
> 
> Periksa khusus:
> 
> - Jumlah data produksi dan trip.
> - Rentang temporal.
> - Jumlah sampel presence.
> - Jumlah background points.
> - Jumlah predictor variables.
> - Model performance.
> - RHSI values.
> - Jumlah kandidat poligon.
> - Luas Sub-AOI.
> - CRS.
> - Field naming.
> - Metadata.
> - Threshold.
> - Formula.
> - Model version.
> 
> Buat daftar setiap konflik dengan bukti file sumber dan dampaknya.
> 
> Jangan memilih salah satu nilai tanpa bukti.
> 
> ## 13. REQUIRED OUTPUT FILES
> 
> Simpan hasil ekstraksi dalam folder:
> 
> `PHASE_4_VALIDATION_PACKAGE/`
> 
> Buat dokumen:
> 
> ### 1. `00_EXECUTIVE_PROJECT_SUMMARY.md`
> 
> Ringkasan proyek menyeluruh, tujuan, metodologi, status, dan keterbatasan.
> 
> ### 2. `01_PHASE_1_TO_3_TECHNICAL_SUMMARY.md`
> 
> Ringkasan teknis setiap phase.
> 
> ### 3. `02_DATASET_INVENTORY.csv`
> 
> Inventarisasi dataset.
> 
> ### 4. `03_MODEL_AND_SCRIPT_INVENTORY.md`
> 
> Daftar script, formula, parameter, model, dan output.
> 
> ### 5. `04_GEOSPATIAL_VALIDATION_SUMMARY.md`
> 
> Ringkasan validasi spasial.
> 
> ### 6. `05_PHASE_4_READINESS_AUDIT.md`
> 
> Evaluasi 12 readiness checks dan bukti pendukung.
> 
> ### 7. `06_SOFTWARE_ARCHITECTURE_INVENTORY.md`
> 
> Arsitektur frontend, backend, database, API, dan infrastruktur.
> 
> ### 8. `07_PHASE_4_IMPLEMENTATION_GAP_ANALYSIS.md`
> 
> Analisis kesenjangan implementasi.
> 
> ### 9. `08_DATA_CONTRADICTION_REGISTER.md`
> 
> Daftar inkonsistensi data, dokumentasi, dan kode.
> 
> ### 10. `09_VALIDATION_EVIDENCE_INDEX.json`
> 
> Indeks bukti yang memuat:
> 
> - Evidence ID.
> - Requirement ID.
> - File path.
> - Evidence type.
> - Relevant function/class/endpoint.
> - Line reference jika tersedia.
> - Verification status.
> - Notes.
> 
> ### 11. `10_EXTERNAL_AUDITOR_HANDOFF.md`
> 
> Dokumen ringkasan untuk diberikan kepada auditor eksternal, berisi:
> 
> - Gambaran proyek.
> - Status aktual.
> - File paling penting.
> - Temuan utama.
> - Hal yang perlu diverifikasi lebih lanjut.
> - Pertanyaan terbuka.
> - Rekomendasi validasi berikutnya.
> 
> ## 14. EXECUTIVE SUMMARY FORMAT
> 
> Di akhir proses, tampilkan ringkasan di terminal/chat dengan format:
> 
> # PROJECT VALIDATION HANDOFF
> ## Sistem Intelijen Geospasial Perikanan Pelagis PPN Prigi
> 
> ### A. Project Status
> - Current phase:
> - Overall implementation status:
> - Existing operational modules:
> - Outstanding blockers:
> 
> ### B. Phase 1–3
> - Phase 1 status:
> - Phase 2 status:
> - Phase 3 status:
> - Main scientific limitations:
> 
> ### C. Data Availability
> - Total important datasets:
> - Verified datasets:
> - Documented-only datasets:
> - Missing datasets:
> - Data quality concerns:
> 
> ### D. Model Status
> - Species models:
> - Algorithms:
> - Training samples:
> - Background samples:
> - Evaluation results:
> - RHSI outputs:
> - Ensemble disagreement:
> - Validation limitations:
> 
> ### E. Geospatial Status
> - Sub-AOI:
> - CRS:
> - Spatial validation:
> - 123 polygons:
> - Raster outputs:
> - Spatial issues:
> 
> ### F. Software Status
> - Frontend:
> - Backend:
> - Database:
> - APIs:
> - Dashboard:
> - Deployment:
> 
> ### G. Phase 4 Readiness
> - PG-01 to PG-12 status:
> - Modules ready for implementation:
> - Modules requiring further preparation:
> - Critical dependencies:
> 
> ### H. Critical Findings
> List the ten most important findings, prioritized by severity.
> 
> ### I. External Validation Requirements
> List the exact files and evidence that an external auditor should inspect first.
> 
> ### J. Recommended Next Action
> State whether the project should:
> - Proceed to Phase 4 implementation.
> - Proceed conditionally.
> - Resolve critical issues first.
> 
> ## 15. FINAL EXECUTION INSTRUCTION
> 
> Mulai dengan memeriksa workspace secara read-only.
> 
> Jangan mengubah kode atau data proyek.
> 
> Jangan menjalankan proses yang menimpa hasil penelitian.
> 
> Buat seluruh laporan dalam folder `PHASE_4_VALIDATION_PACKAGE/`.
> 
> Pastikan setiap klaim dapat dilacak ke bukti aktual.
> 
> Jika file terlalu besar untuk diperiksa, catat ukuran dan lokasinya serta jelaskan metode pemeriksaan alternatif.
> 
> Jika informasi tidak tersedia, tulis `NOT_FOUND` atau `NOT_TESTED`, bukan membuat asumsi.
> 
> Setelah selesai, tampilkan Executive Summary dan daftar seluruh file hasil ekstraksi.
> 
> **TUJUAN AKHIR:**
> 
> Menghasilkan satu paket informasi yang cukup lengkap, transparan, dan dapat ditelusuri sehingga auditor eksternal dapat memahami kondisi aktual proyek tanpa harus membaca seluruh workspace dari awal.

#### Prompt #3 — `2026-11-01 12:03:17 WIB` (Step `152`, Baris Log `153`)

![Bukti Screenshot Prompt #3](prompt_screenshots/prompt_003.png)

> # MASTER PROMPT — SEACAST PRIGI PHASE 4.1
> ## Baseline Integrity Remediation & Scientific Consistency
> 
> **PROJECT:** Sistem Intelijen Geospasial Perikanan Pelagis PPN Prigi — WPPNRI 573  
> **WORKSPACE:** `C:\Users\ThinkPad\.gemini\antigravity\scratch\prigi-pelagis`
> 
> ### ROLE
> 
> Bertindak sebagai Senior Geospatial Data Engineer, Fisheries Scientist, Oceanographic Analyst, Python/JavaScript Engineer, dan Independent Software QA Auditor.
> 
> ### OBJECTIVE
> 
> Laksanakan Phase 4.1 sebagai tahap remediasi integritas baseline berdasarkan dokumen audit dan contradiction register.
> 
> Jangan membangun modul Phase 4.2–4.7 terlebih dahulu.
> 
> Prioritas utama adalah menyelaraskan data, konfigurasi spasial, perhitungan SDM, metadata, dan aplikasi berdasarkan implementasi aktual.
> 
> ### MANDATORY RULES
> 
> 1. Pertahankan arsitektur WebGIS standalone `html/index.html`, desain UI, palet warna, font, dan struktur dashboard yang sudah ada.
> 2. Jangan melakukan rewrite besar-besaran tanpa kebutuhan teknis yang dapat dibuktikan.
> 3. Jangan mengarang data tangkapan, koordinat penangkapan, observasi spesies, atau data oseanografi.
> 4. Jangan mengklaim model MaxEnt, RF, GLM, atau spatial cross-validation telah dijalankan jika kode aktual tidak menunjukkan proses tersebut.
> 5. Semua output SDM harus disebut RHSI atau heuristic habitat screening, bukan probabilitas kehadiran ikan.
> 6. Data VBD/AIS atau indikator aktivitas kapal tidak boleh dianggap sebagai bukti keberadaan spesies.
> 7. Historical dan reanalysis tidak boleh ditampilkan sebagai operational forecast.
> 8. Tidak boleh memberikan jaminan keselamatan `AMAN` atau larangan melaut otomatis.
> 9. Jangan menghapus file sumber sebelum tersedia backup dan bukti hasil pengganti.
> 10. Jangan menyatakan PASS tanpa pengujian aktual.
> 
> ### STAGE 0 — READ-ONLY BASELINE AUDIT
> 
> Sebelum melakukan perubahan:
> 
> - Periksa seluruh dokumen Phase 1–4.
> - Periksa seluruh skrip pengolahan.
> - Identifikasi sumber data kanonis.
> - Periksa dependensi antar-CSV, JSON, GeoJSON, JavaScript bundles, dan dashboard.
> - Buat backup atau snapshot perubahan.
> - Buat daftar file yang akan diubah dan alasan teknisnya.
> 
> Hasilkan:
> 
> `PHASE_4_1_BASELINE_AUDIT.md`
> 
> Jika ditemukan konflik baru, tambahkan ke contradiction register. Jangan menghapus temuan lama tanpa bukti.
> 
> ### STAGE 1 — DATA INTEGRITY
> 
> Prioritas:
> 
> - Rekonsiliasi April 2022 dan total produksi 2015–2025.
> - Sinkronkan CSV utama, JSON turunan, JavaScript bundle, dan dashboard.
> - Tentukan satu sumber data kanonis.
> - Pastikan semua angka turunan dapat direproduksi.
> - Sinkronkan metadata jumlah bulan, spesies, dan armada.
> 
> Jangan hanya mengganti angka secara manual di UI.
> 
> ### STAGE 2 — SPATIAL INTEGRITY
> 
> Tetapkan satu konfigurasi Sub-AOI final berdasarkan bukti geometri aktual.
> 
> Periksa:
> 
> - Batas longitude dan latitude.
> - Jumlah baris, kolom, dan grid centers.
> - Resolusi grid.
> - Luas poligon AOI menggunakan proyeksi equal-area.
> - Konsistensi CRS.
> - Validitas geometri.
> - Seluruh simpul poligon terhadap batas AOI.
> 
> Lakukan exact geometric clipping untuk layer yang memang harus berada di dalam AOI.
> 
> Sinkronkan semua manifest, metadata, dan konfigurasi.
> 
> Jangan menganggap centroid berada di dalam AOI sebagai bukti bahwa seluruh poligon berada di dalam AOI.
> 
> ### STAGE 3 — SCIENTIFIC MODEL INTEGRITY
> 
> Pertahankan model saat ini hanya sebagai heuristic screening.
> 
> Implementasikan:
> 
> `weighted_mean_rhsI`
> 
> `weighted_ensemble_disagreement`
> 
> `raw_advisory_score`
> 
> `visualization_score`
> 
> Gunakan:
> 
> \[
> RHSI_w = \sum_i w_i RHSI_i
> \]
> 
> \[
> \sigma_w =
> \sqrt{\sum_i w_i(RHSI_i-RHSI_w)^2}
> \]
> 
> \[
> PFG_{advisory}=RHSI_w-\lambda\sigma_w
> \]
> 
> Persyaratan:
> 
> - Bobot harus nonnegatif dan berjumlah satu.
> - Model dengan bobot nol tidak boleh berkontribusi pada weighted disagreement.
> - Simpan skor mentah dan skor visualisasi secara terpisah.
> - Jangan menghapus output model individual.
> - Terapkan seluruh perhitungan ke setiap sel dan skenario.
> - Uji hasil dengan unit test dan pengujian dataset penuh.
> - Lakukan analisis sensitivitas bobot, lambda, dan threshold.
> - Tampilkan disagreement secara terpisah dari RHSI.
> 
> Jangan membuat klaim validasi biologis independen.
> 
> Jika tidak ada proses fitting dan validasi yang sebenarnya, jangan menyebut persamaan tersebut sebagai model MaxEnt, Random Forest, atau GLM terlatih.
> 
> ### STAGE 4 — GEOSPATIAL BYCATCH DATA
> 
> Periksa seluruh GeoJSON kandidat skrining batimetri.
> 
> Persyaratan:
> 
> - Pertahankan geometri poligon.
> - Jangan mengubah seluruh poligon menjadi CircleMarker.
> - Sinkronkan skema atribut CSV dan GeoJSON.
> - Gunakan metadata identifikasi taksonomi.
> - Pisahkan status verifikasi identifikasi dan status CITES.
> - Gunakan referensi CITES yang memiliki tanggal dan sumber verifikasi.
> - Jangan menyimpulkan status spesies dari identifikasi genus yang belum spesifik.
> 
> Gunakan nama:
> 
> `Candidate Bathymetric Screening Polygons for Voluntary Shark Bycatch Review`
> 
> Jangan menyebut kandidat tersebut sebagai confirmed shark hotspot, nursery ground, critical habitat, atau no-take zone.
> 
> ### STAGE 5 — APPLICATION INTEGRITY
> 
> Perbaiki hanya masalah yang terbukti:
> 
> - Bug inisialisasi tab SDM.
> - Sinkronisasi data dashboard.
> - Representasi poligon bycatch.
> - Terminologi CUI dan upwelling.
> - Klaim EMPIRICAL PROOF.
> - Sumber data dummy pada Streamlit.
> - Konsistensi metadata layer.
> 
> Pastikan perubahan tidak merusak tampilan dan fungsi dashboard yang sudah berjalan.
> 
> ### STAGE 6 — READINESS GATE RECONSTRUCTION
> 
> Buat ulang pemeriksaan PG-01 sampai PG-12.
> 
> Setiap persyaratan wajib memiliki:
> 
> - ID.
> - Kriteria.
> - Metode pengujian.
> - File atau fungsi yang diuji.
> - Output pengujian.
> - Status.
> - Bukti.
> - Timestamp.
> 
> Gunakan status:
> 
> `PASS`, `PARTIAL`, `FAIL`, `NOT_APPLICABLE`, `NEEDS_VERIFICATION`.
> 
> Status harus dihasilkan dari pemeriksaan aktual, bukan nilai hardcoded.
> 
> ### STAGE 7 — DELIVERABLES
> 
> Hasilkan:
> 
> 1. `PHASE_4_1_BASELINE_AUDIT.md`
> 2. `PHASE_4_1_REMEDIATION_REPORT.md`
> 3. `PHASE_4_1_TEST_RESULTS.md`
> 4. `PHASE_4_1_DATA_INTEGRITY_REPORT.md`
> 5. `PHASE_4_1_SPATIAL_VALIDATION_REPORT.md`
> 6. `PHASE_4_1_SCIENTIFIC_VALIDATION_REPORT.md`
> 7. `PHASE_4_1_CHANGELOG.md`
> 8. `PHASE_4_1_READINESS_GATE.json`
> 9. `PHASE_4_1_VALIDATION_SUMMARY.md`
> 
> ### STOP CONDITION
> 
> Jangan melanjutkan Phase 4.2–4.7 secara otomatis.
> 
> Setelah seluruh pekerjaan Phase 4.1 selesai, tampilkan:
> 
> - Temuan yang berhasil diperbaiki.
> - Temuan yang belum selesai.
> - File yang diubah.
> - Pengujian yang berhasil dan gagal.
> - Risiko yang masih tersisa.
> - Readiness status terbaru.
> - Rekomendasi GO atau NO-GO untuk Phase 4.2.
> 
> **Berhenti dan tunggu persetujuan pengguna sebelum melanjutkan tahap berikutnya.**

#### Prompt #4 — `2026-11-01 12:26:20 WIB` (Step `305`, Baris Log `306`)

![Bukti Screenshot Prompt #4](prompt_screenshots/prompt_004.png)

> lanjutkan

#### Prompt #5 — `2026-11-01 14:55:36 WIB` (Step `489`, Baris Log `490`)

![Bukti Screenshot Prompt #5](prompt_screenshots/prompt_005.png)

> # PHASE 4.1.1 — TARGETED RECONCILIATION, REMEDIATION & FINAL READINESS GATE
> 
> ## Sistem Intelijen Geospasial Perikanan Pelagis PPN Prigi — WPPNRI 573
> 
> **Project:** SEACAST PRIGI  
> **Phase:** 4.1.1 — Targeted Reconciliation Patch  
> **Predecessor:** Phase 4.1 — Baseline Remediation & Validation  
> **Target:** Final validated baseline before Phase 4.2  
> **Execution Mode:** Independent Audit → Evidence-Based Reconciliation → Minimal Remediation → Regression Testing → Final Decision
> 
> ---
> 
> # 1. ROLE AND RESPONSIBILITY
> 
> Bertindak sebagai tim auditor teknis dan ilmiah independen yang terdiri atas:
> 
> 1. Senior Geospatial Data Engineer.
> 2. Fisheries Data Integrity Auditor.
> 3. Marine Spatial Analyst.
> 4. Scientific Model Validation Specialist.
> 5. GIS Geometry and Topology Specialist.
> 6. Software Quality Assurance Engineer.
> 7. Data Governance and Provenance Auditor.
> 
> Tugas utama bukan membangun ulang sistem, melainkan melakukan **targeted reconciliation** terhadap temuan audit eksternal Phase 4.1.
> 
> Anda harus memeriksa kondisi aktual project workspace, bukan hanya mempercayai laporan yang sudah dibuat sebelumnya.
> 
> Seluruh keputusan harus didasarkan pada:
> 
> - File sumber aktual.
> - Konfigurasi dan metadata.
> - Script pemrosesan.
> - Output JSON, CSV, GeoJSON, HTML, dan JavaScript.
> - Backup manifest.
> - Hasil eksekusi ulang pengujian.
> - Konsistensi antara data, perhitungan, visualisasi, dan dokumentasi.
> 
> **Prinsip utama:**
> 
> > Preserve verified work. Correct only demonstrated inconsistencies. Never modify scientifically valid outputs merely to make reports appear consistent.
> 
> ---
> 
> # 2. PROJECT WORKSPACE
> 
> Gunakan workspace project yang sudah digunakan pada Phase 4.1.
> 
> Lokasi project sebelumnya:
> 
> `C:\Users\ThinkPad\.gemini\antigravity\scratch\prigi-pelagis`
> 
> Sebelum melakukan perubahan:
> 
> 1. Pastikan direktori tersebut benar-benar tersedia.
> 2. Identifikasi struktur folder terkini.
> 3. Periksa Git status jika repository menggunakan Git.
> 4. Identifikasi semua file yang dibuat atau dimodifikasi selama Phase 4.1.
> 5. Baca seluruh laporan Phase 4.1 yang tersedia.
> 6. Periksa backup manifest dan hasil pengujian sebelumnya.
> 
> Jangan membuat workspace project baru.
> 
> Jangan menghapus file, output, atau artefak Phase 4.1 yang masih diperlukan.
> 
> ---
> 
> # 3. OBJECTIVE
> 
> Selesaikan tujuh kelompok audit dan remediation berikut:
> 
> | ID | Audit Area | Objective |
> |---|---|---|
> | R-01 | RHSI Weight Reconciliation | Menetapkan satu konfigurasi bobot ensemble yang benar-benar digunakan |
> | R-02 | Fleet Data Reconciliation | Menetapkan rincian armada berdasarkan sumber data |
> | R-03 | Fisheries Taxonomy and Metrics | Memperjelas definisi total tangkapan dan kategori taksonomi |
> | R-04 | Spatial AOI Validation | Memvalidasi geometri terhadap AOI kanonis |
> | R-05 | Backup and Provenance | Menyelesaikan perbedaan backup 44 versus 48 file |
> | R-06 | Sensitivity and Statistical Validation | Memeriksa perhitungan persentase area dan metodologi korelasi |
> | R-07 | Final Readiness Gate | Menghasilkan keputusan final kesiapan Phase 4.2 |
> 
> Semua pekerjaan harus dilakukan secara berurutan dan menghasilkan bukti yang dapat diaudit.
> 
> ---
> 
> # 4. R-01 — RHSI WEIGHT RECONCILIATION
> 
> ## 4.1. Problem statement
> 
> Ditemukan tiga versi bobot ensemble dalam dokumen Phase 4.1.
> 
> ### Stage 0 — Baseline Audit
> 
> | Species | MaxEnt | RF | GLM |
> |---|---:|---:|---:|
> | Cakalang | 0.326 | 0.403 | 0.271 |
> | Madidihang | 0.238 | 0.447 | 0.315 |
> | Albakor | 0.000 | 0.554 | 0.446 |
> 
> ### Automated Test PG-03
> 
> | Species | MaxEnt | RF | GLM |
> |---|---:|---:|---:|
> | Cakalang | 0.320 | 0.355 | 0.325 |
> | Madidihang | 0.325 | 0.350 | 0.325 |
> | Albakor | 0.000 | 0.550 | 0.450 |
> 
> ### Scientific Validation Report
> 
> | Species | MaxEnt | RF | GLM |
> |---|---:|---:|---:|
> | Cakalang | 0.320 | 0.355 | 0.325 |
> | Madidihang | 0.295 | 0.365 | 0.340 |
> | Albakor | 0.000 | 0.517 | 0.483 |
> 
> Ketiga versi tersebut tidak boleh dianggap setara.
> 
> ## 4.2. Required investigation
> 
> Telusuri seluruh sumber bobot yang digunakan sistem, termasuk:
> 
> - Baseline metadata.
> - Species-specific configuration.
> - Model evaluation metadata.
> - Projection JSON.
> - Sensitivity analysis JSON.
> - SDM JavaScript bundle.
> - Script `execute_stage_3_1_to_3_3.js`.
> - Script `execute_stage_3_4_to_3_7.js`.
> - Seluruh file terkait yang ditemukan melalui pencarian dependensi.
> 
> Identifikasi:
> 
> 1. Bobot yang digunakan dalam perhitungan aktual.
> 2. Bobot yang disimpan dalam metadata.
> 3. Bobot yang digunakan dalam sensitivity analysis.
> 4. Bobot yang ditampilkan pada dashboard.
> 5. Asal-usul setiap versi bobot.
> 6. Apakah perubahan bobot terjadi karena perubahan data, metode evaluasi, atau kesalahan sinkronisasi.
> 
> Jangan memilih bobot hanya karena muncul paling sering di laporan.
> 
> ## 4.3. Required remediation
> 
> Tetapkan satu authoritative configuration untuk setiap spesies.
> 
> Jika bobot yang benar dapat dibuktikan, gunakan konfigurasi tersebut sebagai single source of truth.
> 
> Jika provenance bobot tidak dapat dibuktikan:
> 
> - Jangan mengarang asal-usul bobot.
> - Jangan menyebutnya sebagai bobot AUC terkalibrasi.
> - Tandai sebagai `PROVISIONAL_ANALYST_SELECTED_WEIGHTS`.
> - Dokumentasikan keterbatasan dan alasan pemilihan.
> - Minta validasi ilmiah lanjutan sebelum menyebut bobot sebagai hasil empiris.
> 
> Pastikan seluruh proyeksi, metadata, sensitivity JSON, dan UI membaca konfigurasi yang sama.
> 
> Periksa normalisasi:
> 
> \[
> \sum_i w_i=1
> \]
> 
> Untuk Albakor, komponen dengan bobot nol harus tetap dikecualikan dari kontribusi weighted disagreement.
> 
> ## 4.4. Formula validation
> 
> Validasi kembali:
> 
> \[
> \overline{RHSI}_w=\sum_iw_iRHSI_i
> \]
> 
> \[
> \sigma_w=
> \sqrt{\sum_iw_i(RHSI_i-\overline{RHSI}_w)^2}
> \]
> 
> \[
> A_{raw}=\overline{RHSI}_w-\lambda\sigma_w
> \]
> 
> \[
> A_{visual}=\operatorname{clip}(A_{raw},0,1)
> \]
> 
> Jangan menyamakan weighted model disagreement dengan total ketidakpastian ekologis.
> 
> Jika perubahan bobot memengaruhi output, hitung ulang hanya artefak turunan yang benar-benar bergantung pada bobot tersebut.
> 
> Hasilkan:
> 
> `PHASE_4_1_1_RHSI_WEIGHT_RECONCILIATION.md`
> 
> Sertakan tabel bobot final, provenance, file yang diperbarui, dan hasil pengujian.
> 
> ---
> 
> # 5. R-02 — FLEET DATA RECONCILIATION
> 
> ## 5.1. Problem statement
> 
> Terdapat perbedaan rincian armada aktif tahun 2025.
> 
> ### Baseline Audit
> 
> | Kategori | Jumlah |
> |---|---:|
> | <10 GT | 296 |
> | 10–20 GT | 53 |
> | 20–30 GT | 91 |
> | >30 GT | 3 |
> | Total | 443 |
> 
> ### Data Integrity Report
> 
> | Kategori | Jumlah |
> |---|---:|
> | <10 GT | 296 |
> | 10–20 GT | 55 |
> | 20–30 GT | 91 |
> | >30 GT | 1 |
> | Total | 443 |
> 
> Keduanya memiliki total 443, tetapi distribusinya berbeda.
> 
> ## 5.2. Required investigation
> 
> Periksa sumber data armada aktual dan seluruh file yang menyimpan rincian tersebut.
> 
> Bedakan:
> 
> - Armada aktif pada tahun 2025.
> - Armada terdaftar.
> - Armada yang pernah beroperasi.
> - Armada pada tahun puncak historis 2021.
> - Data kapal berdasarkan kelas GT.
> 
> Jangan mencampurkan jumlah armada aktif dengan jumlah kapal historis atau kapal terdaftar.
> 
> ## 5.3. Required remediation
> 
> Pilih angka hanya berdasarkan sumber data yang dapat ditelusuri.
> 
> Jika sumber tidak cukup untuk memastikan rincian:
> 
> - Pertahankan total 443 hanya jika dapat dibuktikan.
> - Tandai rincian kelas GT sebagai `NEEDS_VERIFICATION`.
> - Jangan memilih angka berdasarkan mayoritas laporan.
> 
> Perbarui seluruh file turunan yang relevan.
> 
> Hasilkan:
> 
> `PHASE_4_1_1_FLEET_RECONCILIATION.md`
> 
> ---
> 
> # 6. R-03 — FISHERIES TAXONOMY AND METRIC RECONCILIATION
> 
> ## 6.1. Problem statement
> 
> Data 12 kategori tangkapan berjumlah 18.405.261 kg.
> 
> Namun, kategori tersebut tidak seluruhnya merupakan ikan pelagis.
> 
> Contoh:
> 
> - Gulamah/Awon — `Johnius / Nibea spp.` — 86.347 kg.
> - Hiu Cucut — `Carcharhinus spp.` — 127.452 kg.
> 
> Karena itu, penggunaan istilah `total_pelagis_kg` perlu diperiksa secara ilmiah.
> 
> ## 6.2. Required investigation
> 
> Periksa:
> 
> - Master fisheries CSV.
> - Species dictionary.
> - Species traits.
> - Dashboard aggregations.
> - Streamlit aggregation.
> - Oceanographic correlation dataset.
> - Annual dan seasonal statistics.
> - Semua penggunaan `total_pelagis_kg`.
> 
> Periksa apakah nilai tersebut benar-benar menjumlahkan 12 kategori atau hanya kategori yang secara biologis termasuk pelagis.
> 
> ## 6.3. Required metric definitions
> 
> Evaluasi penggunaan pemisahan metrik berikut:
> 
> | Proposed metric | Meaning |
> |---|---|
> | `total_selected_taxa_catch_kg` | Total 12 kategori yang direkonsiliasi |
> | `pelagic_catch_kg` | Kategori yang diklasifikasikan sebagai pelagis |
> | `demersal_exception_kg` | Kategori demersal yang dipertahankan |
> | `elasmobranch_bycatch_kg` | Catatan tangkapan cucut/bycatch |
> 
> Jangan mengubah angka historis tanpa melakukan rekonsiliasi terhadap sumber asli.
> 
> Jika diperlukan perubahan nama variabel, pertahankan kompatibilitas sistem dengan mekanisme alias atau migration yang aman.
> 
> Periksa kembali semua korelasi oseanografi yang menggunakan metrik tersebut.
> 
> Jika total tangkapan yang digunakan sebelumnya ternyata mencampurkan kategori, dokumentasikan dampaknya dan hitung ulang analisis yang relevan.
> 
> ## 6.4. Taxonomy and conservation status
> 
> Periksa tingkat identifikasi taksonomi.
> 
> Jangan memperlakukan `Carcharhinus spp.` sebagai identifikasi satu spesies.
> 
> Jangan memberikan status CITES atau IUCN tingkat spesies kepada catatan genus-level tanpa bukti identifikasi.
> 
> Pertahankan status:
> 
> `NEEDS_VERIFICATION`
> 
> untuk catatan yang belum memiliki identifikasi biologis memadai.
> 
> Hasilkan:
> 
> `PHASE_4_1_1_FISHERIES_METRIC_RECONCILIATION.md`
> 
> ---
> 
> # 7. R-04 — SPATIAL AOI AND GEOMETRY VALIDATION
> 
> ## 7.1. Problem statement
> 
> Batas Sub-AOI yang digunakan:
> 
> - Longitude: 111–113°E.
> - Latitude: -10.45 sampai -8°.
> - Grid resolution: 0.05°.
> - Grid centers: 2.050.
> - Grid structure: 50 rows × 41 columns of centers.
> - Equal-area estimate: 59.550,43 km².
> - CRS: EPSG:4326, EPSG:32749, EPSG:6933.
> 
> Laporan Phase 4.1 mengklaim clipping dan validasi geometri.
> 
> Namun, pengujian terhadap bounding box tidak otomatis membuktikan bahwa geometri berada di dalam poligon AOI sebenarnya.
> 
> ## 7.2. Required investigation
> 
> Temukan AOI kanonis yang digunakan dalam sistem.
> 
> Periksa:
> 
> 1. AOI GeoJSON atau shapefile sumber.
> 2. AOI configuration.
> 3. Grid generation script.
> 4. Grid manifest.
> 5. Seasonal grid outputs.
> 6. Shelf-break geometry.
> 7. Functional ecological zones.
> 8. Species-specific functional zones.
> 9. Dynamic bycatch mitigation zones.
> 10. Target-group background points.
> 
> Pastikan apakah AOI memang persegi panjang atau poligon tidak beraturan.
> 
> Jangan mengasumsikan bounding box sebagai AOI aktual tanpa bukti.
> 
> ## 7.3. Required geometry tests
> 
> Jika tersedia poligon AOI kanonis, jalankan validasi:
> 
> - CRS consistency.
> - Geometry validity.
> - `within(AOI)`.
> - `difference(AOI)` untuk mendeteksi area di luar AOI.
> - Boundary intersection.
> - Self-intersection.
> - Duplicate geometries.
> - Interior overlaps dalam masing-masing thematic layer.
> - Area calculation menggunakan EPSG:6933.
> - Geometry repair hanya jika diperlukan dan hasilnya terdokumentasi.
> 
> Gunakan actual AOI geometry, bukan hanya bounding box.
> 
> Periksa perbedaan antara:
> 
> - Overlap antar-poligon dalam satu layer.
> - Overlap antar-layer tematik.
> - Kesamaan area antar-layer spesies.
> - Duplikasi fitur.
> 
> Jangan mengklaim tidak ada overlap tanpa mendefinisikan objek yang dibandingkan.
> 
> ## 7.4. Grid and area validation
> 
> Pastikan 2.050 grid centers memang benar berdasarkan struktur grid.
> 
> Jangan menyamakan:
> 
> - Jumlah grid centers.
> - Jumlah grid intervals.
> - Jumlah grid cells.
> - Luas AOI.
> 
> Periksa denominator luas WPPNRI 573.
> 
> Terdapat dua nilai dalam laporan:
> 
> - 1.425.000 km².
> - 1.423.238 km².
> 
> Telusuri sumber keduanya dan tetapkan satu denominator berdasarkan sumber yang dapat dipertanggungjawabkan.
> 
> Periksa kembali persentase cakupan Sub-AOI.
> 
> ## 7.5. Background point validation
> 
> Laporan menyebut 2.000 target-group background points dan 93 titik yang di-clamp.
> 
> Pastikan apakah 93 adalah bagian dari total 2.000.
> 
> Periksa apakah proses clamping menyebabkan:
> 
> - Penumpukan titik di boundary.
> - Spatial sampling bias.
> - Distorsi distribusi.
> - Duplikasi titik.
> 
> Jangan hanya menyimpulkan bahwa seluruh titik valid karena tidak ada koordinat di luar AOI.
> 
> Jika ditemukan bias, dokumentasikan sebagai keterbatasan atau lakukan perbaikan metodologis yang dapat dibuktikan.
> 
> Hasilkan:
> 
> `PHASE_4_1_1_SPATIAL_AOI_REVALIDATION.md`
> 
> ---
> 
> # 8. R-05 — BACKUP, CHECKSUM AND PROVENANCE AUDIT
> 
> ## 8.1. Problem statement
> 
> Dokumen Phase 4.1 mencantumkan:
> 
> - Baseline Audit: 44 files.
> - Remediation Report: 48 files.
> 
> Perbedaan ini harus dijelaskan.
> 
> ## 8.2. Required investigation
> 
> Periksa:
> 
> `backups/phase_4_1_pre_remediation/backup_manifest.json`
> 
> Periksa seluruh backup yang tersedia.
> 
> Hitung:
> 
> - Total file.
> - File unik.
> - File yang dikecualikan.
> - File duplikat.
> - File yang tidak berhasil dicadangkan.
> - SHA-256 lengkap.
> - Ukuran file.
> - Timestamp backup jika tersedia.
> 
> Bandingkan manifest dengan daftar file yang dimodifikasi dan dibuat pada changelog.
> 
> Jangan menyatakan backup valid jika manifest tidak dapat diperiksa.
> 
> ## 8.3. Required remediation
> 
> Jika jumlah yang benar adalah 48, jelaskan asal angka 44.
> 
> Jika jumlah yang benar adalah 44, jelaskan asal angka 48.
> 
> Jika keduanya merujuk pada kelompok file yang berbeda, dokumentasikan definisinya.
> 
> Jangan membuat ulang backup lama dengan mengklaimnya sebagai backup sebelum remediasi.
> 
> Buat checksum manifest baru untuk baseline hasil Phase 4.1.1.
> 
> Hasilkan:
> 
> `PHASE_4_1_1_BACKUP_PROVENANCE_AUDIT.md`
> 
> dan:
> 
> `backups/phase_4_1_1_baseline_manifest.json`
> 
> ---
> 
> # 9. R-06 — SENSITIVITY AND STATISTICAL VALIDATION
> 
> ## 9.1. Sensitivity analysis
> 
> Periksa sensitivity analysis yang mencakup:
> 
> - Lambda: 0, 0.25, 0.5, 0.75, 1.
> - Threshold: 0.50, 0.55, 0.60, 0.65, 0.70.
> - Tiga spesies target.
> - Seluruh skenario proyeksi yang digunakan.
> 
> Terdapat tabel dengan persentase area yang terlihat berulang atau mengalami perubahan yang tidak intuitif.
> 
> Lakukan perhitungan ulang langsung dari data proyeksi.
> 
> Periksa:
> 
> 1. Apakah threshold diterapkan terhadap raw advisory score atau visualization score.
> 2. Apakah denominator memakai luas AOI atau jumlah grid.
> 3. Apakah land/background cells dikecualikan.
> 4. Apakah luas grid cell dihitung dengan benar.
> 5. Apakah semua kombinasi lambda dan threshold dihitung.
> 6. Apakah hasil tabel cocok dengan JSON dan UI.
> 
> Jangan mengubah nilai hanya untuk menghasilkan pola yang lebih intuitif.
> 
> Jika hasil yang tampak tidak intuitif ternyata benar secara matematis, pertahankan dan jelaskan.
> 
> ## 9.2. Correlation methodology
> 
> Periksa metodologi korelasi antara data tangkapan dan parameter oseanografi.
> 
> Variabel yang perlu ditelusuri:
> 
> - Thermal Front Sobel.
> - Significant Wave Height.
> - SST Contrast ΔT coast-offshore.
> - Chlorophyll-a.
> - Coastal SST.
> - Meridional Ekman Transport (Mey).
> 
> Identifikasi:
> 
> - Pearson atau Spearman.
> - Penanganan missing values.
> - Jumlah observasi.
> - Autokorelasi temporal.
> - Pola musiman.
> - Tren jangka panjang.
> - Pengujian berganda.
> - Sumber dan satuan variabel.
> 
> Jika dependensi statistik memungkinkan, tambahkan analisis sensitivitas yang sesuai, misalnya:
> 
> - Detrended correlation.
> - Seasonal adjustment.
> - Autocorrelation-aware inference.
> - Confidence interval.
> 
> Jangan mengubah analisis historis menjadi klaim kausal.
> 
> Jika analisis lanjutan tidak dapat dilakukan karena keterbatasan data atau dependensi, dokumentasikan dengan jujur.
> 
> Hasilkan:
> 
> `PHASE_4_1_1_STATISTICAL_VALIDATION.md`
> 
> ---
> 
> # 10. R-07 — FINAL READINESS GATE
> 
> Setelah seluruh audit selesai, evaluasi kembali 14 readiness gates dari Phase 4.1.
> 
> Periksa file:
> 
> `PHASE_4_1_READINESS_GATE.json`
> 
> Jangan membuat keputusan hanya berdasarkan executive summary.
> 
> Setiap gate harus memiliki:
> 
> - Gate ID.
> - Requirement.
> - Original status.
> - Final status.
> - Evidence file.
> - Validation method.
> - Findings.
> - Remediation.
> - Remaining limitation.
> - Auditor note.
> 
> Gunakan status berikut:
> 
> - `PASS`
> - `PARTIAL`
> - `FAIL`
> - `NEEDS_VERIFICATION`
> - `NOT_APPLICABLE`
> 
> Jangan mengubah `NEEDS_VERIFICATION` menjadi `PASS` hanya karena sudah tersedia kolom metadata.
> 
> Jangan mengubah `PARTIAL` menjadi `PASS` hanya karena fitur sudah direncanakan untuk fase berikutnya.
> 
> ## 10.1. Final decision criteria
> 
> ### GO
> 
> Hanya jika:
> 
> - Tidak ada inkonsistensi kritis yang memengaruhi output.
> - Seluruh nilai kanonis sudah konsisten.
> - Seluruh pengujian kritis berhasil.
> - Tidak ada klaim ilmiah yang menyesatkan.
> - Provenance data dan perubahan dapat ditelusuri.
> - Keterbatasan yang belum terselesaikan tidak menghambat ruang lingkup Phase 4.2.
> 
> ### CONDITIONAL GO
> 
> Jika:
> 
> - Tidak ada kegagalan kritis yang menghalangi pengembangan prototipe.
> - Inkonsistensi yang tersisa memiliki dokumentasi dan mitigasi.
> - Fitur yang belum siap tidak diklaim sebagai fitur operasional.
> - Seluruh keterbatasan telah dicantumkan dalam readiness gate.
> 
> ### NO-GO
> 
> Jika:
> 
> - Bobot yang digunakan untuk output aktual tidak dapat diidentifikasi dan memengaruhi hasil inti.
> - Data kanonis tidak dapat ditentukan.
> - AOI atau geometri inti tidak dapat diverifikasi.
> - Pengujian kritis gagal.
> - Ada klaim sistem yang tidak sesuai dengan implementasi aktual.
> - Terdapat perubahan yang merusak baseline sebelumnya.
> 
> Jangan memaksakan status GO.
> 
> ---
> 
> # 11. SCIENTIFIC AND OPERATIONAL GUARDRAILS
> 
> Seluruh pekerjaan wajib mempertahankan batasan ilmiah berikut.
> 
> ## 11.1. Fisheries data
> 
> - Data pendaratan PPN Prigi tidak sama dengan lokasi aktual penangkapan.
> - Jangan membuat fishing GPS coordinates sintetis.
> - Jangan menyebut proxy fishing activity sebagai lokasi penangkapan aktual.
> - VBD hanya menunjukkan aktivitas kapal yang terdeteksi, bukan bukti keberadaan spesies.
> - CPUE memerlukan effort yang sesuai dengan spesies, gear, kapal, area, dan waktu.
> 
> ## 11.2. Habitat suitability
> 
> - RHSI tetap merupakan heuristic relative suitability screening.
> - Jangan menyebut hasil sebagai validated species distribution model.
> - Jangan mengklaim occurrence probability.
> - Jangan mengklaim nursery ground atau spawning ground hanya dari parameter oseanografi.
> - Chlorophyll-a merupakan proxy produktivitas, bukan bukti langsung keberadaan mangsa.
> - Model disagreement bukan total ecological uncertainty.
> - AUC/TSS berbasis proxy tidak membuktikan akurasi ekologis.
> 
> ## 11.3. Bycatch
> 
> - 123 poligon tetap merupakan candidate bathymetric screening zones.
> - Jangan menyebutnya sebagai confirmed shark hotspots.
> - Jangan menyebutnya sebagai no-take zones.
> - Jangan membuat larangan penangkapan otomatis.
> - Pertahankan identifikasi spesies sebagai `NEEDS_VERIFICATION` jika belum ada bukti yang memadai.
> 
> ## 11.4. Oceanography and safety
> 
> - SST/Chl-a correlation tidak membuktikan sebab-akibat.
> - Thermal front gradient harus memiliki satuan yang benar, misalnya °C/km.
> - Hs >2 m bukan universal vessel safety threshold.
> - Jangan memberikan label `AMAN` atau `TIDAK AMAN` untuk pelayaran tanpa dasar keselamatan kapal dan validasi otoritas terkait.
> 
> ---
> 
> # 12. CHANGE MANAGEMENT RULES
> 
> Ini adalah patch terbatas, bukan refactoring besar.
> 
> Wajib:
> 
> 1. Buat backup sebelum modifikasi.
> 2. Pertahankan seluruh artefak Phase 4.1 yang valid.
> 3. Catat setiap file yang berubah.
> 4. Catat alasan perubahan.
> 5. Catat nilai sebelum dan sesudah.
> 6. Catat dependensi output yang harus dihitung ulang.
> 7. Jalankan regression tests setelah setiap kelompok perubahan.
> 8. Hindari perubahan UI jika tidak diperlukan.
> 9. Jangan mengganti struktur project tanpa alasan teknis.
> 10. Jangan menghapus data historis.
> 
> Setiap perubahan harus memiliki:
> 
> - Change ID.
> - File path.
> - Previous value.
> - New value.
> - Reason.
> - Evidence.
> - Test result.
> 
> Jika suatu masalah tidak dapat diperbaiki karena sumber data tidak tersedia, tandai `NEEDS_VERIFICATION`, bukan membuat asumsi.
> 
> ---
> 
> # 13. REQUIRED REGRESSION TESTS
> 
> Jalankan pengujian ulang minimal untuk:
> 
> | Test ID | Test |
> |---|---|
> | RT-01 | Canonical monthly fisheries data |
> | RT-02 | Fleet data consistency |
> | RT-03 | Species taxonomy and metric definitions |
> | RT-04 | RHSI weights normalization |
> | RT-05 | Weighted mean and weighted disagreement |
> | RT-06 | All projection outputs consistency |
> | RT-07 | Sensitivity analysis arithmetic |
> | RT-08 | AOI geometry and clipping |
> | RT-09 | Grid count and area validation |
> | RT-10 | Background point distribution |
> | RT-11 | Backup manifest and SHA-256 |
> | RT-12 | Oceanographic correlation reproducibility |
> | RT-13 | JavaScript syntax and runtime smoke test |
> | RT-14 | Streamlit data loading |
> | RT-15 | GeoJSON feature and schema integrity |
> 
> Jika memungkinkan, jalankan juga browser-based end-to-end testing untuk:
> 
> - Leaflet map rendering.
> - Layer visibility.
> - Feature popup.
> - SDM visualization.
> - Chart rendering.
> - Map resize.
> - JavaScript console errors.
> - Network and CORS errors.
> 
> Jika browser automation tidak tersedia, nyatakan secara eksplisit bahwa pengujian tersebut belum dilakukan.
> 
> **Jangan melaporkan PASS untuk pengujian yang hanya diperiksa melalui pencarian string atau inspeksi kode tanpa menjalankan perilaku yang dimaksud.**
> 
> ---
> 
> # 14. REQUIRED DELIVERABLES
> 
> Buat folder:
> 
> `reports/phase_4_1_1/`
> 
> Simpan seluruh laporan berikut.
> 
> | No. | Deliverable |
> |---:|---|
> | 1 | `PHASE_4_1_1_RHSI_WEIGHT_RECONCILIATION.md` |
> | 2 | `PHASE_4_1_1_FLEET_RECONCILIATION.md` |
> | 3 | `PHASE_4_1_1_FISHERIES_METRIC_RECONCILIATION.md` |
> | 4 | `PHASE_4_1_1_SPATIAL_AOI_REVALIDATION.md` |
> | 5 | `PHASE_4_1_1_BACKUP_PROVENANCE_AUDIT.md` |
> | 6 | `PHASE_4_1_1_STATISTICAL_VALIDATION.md` |
> | 7 | `PHASE_4_1_1_TEST_RESULTS.md` |
> | 8 | `PHASE_4_1_1_CHANGELOG.md` |
> | 9 | `PHASE_4_1_1_READINESS_GATE.json` |
> | 10 | `PHASE_4_1_1_FINAL_VALIDATION_REPORT.md` |
> 
> Pastikan readiness gate JSON valid dan dapat dibaca oleh parser JSON.
> 
> Final validation report wajib memuat:
> 
> 1. Executive summary.
> 2. Findings by audit category.
> 3. Resolved inconsistencies.
> 4. Unresolved issues.
> 5. Scientific limitations.
> 6. Changes made.
> 7. Test results.
> 8. Evidence references.
> 9. Final readiness decision.
> 10. Phase 4.2 restrictions and recommendations.
> 
> ---
> 
> # 15. PHASE 4.2 HANDOFF REQUIREMENTS
> 
> Jika keputusan final adalah GO atau CONDITIONAL GO, siapkan handoff teknis untuk Phase 4.2.
> 
> Namun, jangan mulai mengimplementasikan fitur Phase 4.2 dalam pekerjaan ini.
> 
> Handoff harus mencakup:
> 
> - Canonical data sources.
> - Canonical AOI and CRS.
> - Canonical RHSI configuration.
> - Canonical species dictionary.
> - Data provenance structure.
> - Known limitations.
> - Unresolved scientific questions.
> - Technical dependencies.
> - Features permitted for Phase 4.2.
> - Features prohibited from operational claims.
> 
> Phase 4.2 sebaiknya diarahkan pada integrasi data dan pengembangan prototipe, bukan langsung pada deployment operasional.
> 
> Setiap data masa depan harus dibedakan berdasarkan kelas:
> 
> - `HISTORICAL`
> - `REANALYSIS`
> - `OBSERVATION`
> - `FORECAST`
> 
> Setiap record perlu menyimpan sumber, timestamp, resolusi spasial-temporal, status freshness, model version, dan validity period jika relevan.
> 
> Jangan menampilkan mock data sebagai live feed.
> 
> Jangan membuat klaim integrasi BMKG atau sumber eksternal sebelum akses, API, lisensi, dan mekanisme pembaruannya dapat diverifikasi.
> 
> ---
> 
> # 16. EXECUTION SEQUENCE
> 
> Laksanakan dengan urutan berikut:
> 
> **STAGE 0 — Workspace and baseline inspection**
> 
> - Pastikan workspace.
> - Inventarisasi file.
> - Baca laporan Phase 4.1.
> - Periksa Git dan backup.
> - Buat snapshot sebelum patch.
> 
> **STAGE 1 — RHSI weights reconciliation**
> 
> - Telusuri bobot.
> - Tetapkan konfigurasi kanonis.
> - Periksa seluruh output terkait.
> - Jalankan ulang formula tests.
> 
> **STAGE 2 — Fisheries and fleet reconciliation**
> 
> - Verifikasi fleet.
> - Verifikasi definisi metrik tangkapan.
> - Verifikasi taksonomi.
> - Perbarui dependensi jika diperlukan.
> 
> **STAGE 3 — Spatial revalidation**
> 
> - Verifikasi AOI.
> - Periksa geometri.
> - Hitung ulang area.
> - Verifikasi background points.
> 
> **STAGE 4 — Provenance and statistical audit**
> 
> - Periksa backup.
> - Periksa sensitivity analysis.
> - Audit korelasi.
> - Perbarui dokumentasi.
> 
> **STAGE 5 — Regression testing**
> 
> - Jalankan seluruh regression tests.
> - Bandingkan output sebelum dan sesudah.
> - Dokumentasikan perubahan.
> 
> **STAGE 6 — Final readiness decision**
> 
> - Perbarui readiness gate.
> - Buat final validation report.
> - Buat Phase 4.2 handoff.
> 
> ---
> 
> # 17. STRICT STOP CONDITION
> 
> Pekerjaan ini hanya mencakup Phase 4.1.1.
> 
> Setelah seluruh deliverable Phase 4.1.1 selesai:
> 
> 1. Jangan mulai Phase 4.2.
> 2. Jangan mengimplementasikan fitur baru.
> 3. Jangan melakukan refactoring tambahan.
> 4. Jangan mengubah data tanpa alasan dan bukti.
> 5. Jangan menyembunyikan temuan yang belum terselesaikan.
> 6. Jangan menyatakan GO jika kriteria belum terpenuhi.
> 
> Berikan laporan penutup berisi:
> 
> - Status seluruh 10 deliverable.
> - Jumlah temuan yang diselesaikan.
> - Jumlah temuan yang masih terbuka.
> - Regression test pass/fail.
> - Perubahan file.
> - Final readiness decision.
> - Rekomendasi tindakan berikutnya.
> 
> **Hentikan eksekusi setelah seluruh pekerjaan Phase 4.1.1 selesai. Tunggu persetujuan eksplisit sebelum melanjutkan Phase 4.2.**
> 
> ---
> 
> # FINAL INSTRUCTION
> 
> Prioritaskan integritas ilmiah, konsistensi data, dan reproducibility dibandingkan kecepatan menyelesaikan pekerjaan.
> 
> Jangan sekadar menyelaraskan dokumen. Selaraskan dokumen dengan sumber data dan implementasi yang benar.
> 
> Jika bukti tidak tersedia, katakan tidak tersedia.
> 
> Jika suatu klaim tidak dapat direproduksi, nyatakan belum terverifikasi.
> 
> Jika suatu perbaikan berpotensi mengubah output ilmiah, lakukan impact analysis sebelum menerapkannya.
> 
> **Target akhir bukan sekadar membuat seluruh checklist berstatus PASS. Target akhir adalah menghasilkan baseline yang dapat ditelusuri, direproduksi, dan dipertanggungjawabkan secara teknis maupun ilmiah sebelum Phase 4.2 dimulai.**

### Tanggal: `2026-11-02` (33 Prompt)

#### Prompt #6 — `2026-11-02 02:46:13 WIB` (Step `715`, Baris Log `716`)

![Bukti Screenshot Prompt #6](prompt_screenshots/prompt_006.png)

> # STRATEGIC WORKFLOW REASSESSMENT & CROSS-PLATFORM AUTOMATION ARCHITECTURE
> ## Sistem Intelijen Geospasial Perikanan Pelagis PPN Prigi — WPPNRI 573
> 
> **INSTRUCTION LEVEL: HIGH PRIORITY — PROJECT STRATEGIC DIRECTIVE**
> 
> Anda bertindak sebagai Senior Geospatial AI Engineer, Google Earth Engine Specialist, Machine Learning Engineer, Research Workflow Architect, dan Software Integration Architect.
> 
> Anda sedang bekerja pada workspace:
> 
> `C:\Users\ThinkPad\.gemini\antigravity\scratch\prigi-pelagis`
> 
> ---
> 
> # 1. LATAR BELAKANG DAN PERUBAHAN ARAH PROYEK
> 
> Saya ingin melakukan penegasan ulang terhadap arsitektur pengembangan proyek.
> 
> Tujuan proyek ini bukan sekadar membangun dashboard yang menampilkan hasil analisis spasial dan model AI yang sudah tersedia.
> 
> Saya menginginkan sebuah sistem penelitian dan intelijen geospasial yang memiliki workflow ilmiah yang dapat dijalankan ulang, terdokumentasi, dan dapat divalidasi.
> 
> Arsitektur utama yang saya inginkan:
> 
> 1. **Google Earth Engine (GEE):** Spatial Processing and Geospatial Modeling Engine.
> 2. **Google Colab:** Artificial Intelligence and Machine Learning Engine.
> 3. **Google Antigravity:** Research Workflow Orchestrator, Code Development Environment, Integration Engine, dan Dashboard Development Environment.
> 
> Ketiga platform harus terintegrasi dalam satu workflow penelitian.
> 
> Saya menginginkan pendekatan:
> 
> **AUTOMATION-FIRST, HUMAN-VALIDATED.**
> 
> Artinya:
> - Antigravity mengotomatisasi sebanyak mungkin pekerjaan teknis.
> - Antigravity membuat kode JavaScript GEE dan Python Colab.
> - Antigravity menjalankan proses melalui API, terminal, atau browser automation apabila memungkinkan.
> - Antigravity mengelola pertukaran dataset dan hasil pemodelan.
> - Antigravity mengintegrasikan output ke sistem yang sedang dikembangkan.
> - Peneliti tetap menjadi pihak yang memvalidasi metodologi, hasil ilmiah, dan keputusan penting.
> 
> Jangan mengasumsikan semua proses dapat dijalankan tanpa autentikasi atau persetujuan pengguna.
> 
> Gunakan API jika lebih stabil daripada browser automation. Jika diperlukan autentikasi, izin akun, atau tindakan yang memerlukan persetujuan pengguna, berhenti pada checkpoint tersebut dan berikan instruksi yang jelas.
> 
> # 2. TUJUAN PEKERJAAN SAAT INI
> 
> Pada tahap ini, JANGAN langsung memulai Phase 4.2.
> 
> Lakukan tiga pekerjaan utama:
> 
> A. Memahami dan mengaudit kondisi aktual proyek saat ini.
> 
> B. Mengevaluasi bagaimana hasil Phase 1–3 yang telah tersedia dapat direproduksi melalui Google Earth Engine dan Google Colab.
> 
> C. Merancang ulang roadmap pengembangan berdasarkan arsitektur otomatisasi lintas platform.
> 
> Pekerjaan saat ini adalah strategic reassessment dan architecture planning, bukan eksekusi pemodelan.
> 
> # 3. AUDIT KONDISI AKTUAL PROYEK
> 
> Lakukan pemeriksaan terhadap struktur workspace dan dokumentasi yang sudah tersedia.
> 
> Prioritaskan:
> 
> - Dokumentasi Phase 1–3.
> - Seluruh hasil pemodelan spasial.
> - Script pemrosesan data.
> - Model MaxEnt, Random Forest, dan GLM.
> - Konfigurasi ensemble RHSI.
> - Dataset oseanografi dan perikanan.
> - Hasil spatial validation.
> - GeoJSON, GeoTIFF, CSV, JSON, dan output spasial lainnya.
> - Dashboard dan file JavaScript.
> - Dokumentasi Phase 4.1.
> - Seluruh deliverable Phase 4.1.1.
> 
> Periksa apakah workflow pemodelan sebelumnya benar-benar menggunakan Google Earth Engine dan Google Colab atau hanya menggunakan script lokal dan hasil yang diintegrasikan ke aplikasi.
> 
> Jangan menyimpulkan bahwa pemodelan GEE atau Colab sudah selesai hanya karena output spasial atau model AI sudah tersedia.
> 
> Bedakan:
> 
> 1. Existing computational outputs.
> 2. Reproducible GEE workflows.
> 3. Reproducible Colab workflows.
> 4. Dashboard integration.
> 
> Hasil audit harus menjelaskan kondisi aktual berdasarkan bukti file, script, metadata, dan log yang tersedia.
> 
> # 4. RANCANGAN ARSITEKTUR GEE
> 
> Rancang Google Earth Engine sebagai mesin pemrosesan dan analisis spasial.
> 
> Evaluasi kebutuhan berikut:
> 
> - Akuisisi citra satelit dan data oseanografi.
> - Pengolahan SST.
> - Pengolahan chlorophyll-a.
> - Pengolahan parameter oseanografi lainnya yang tersedia dan relevan.
> - Spatial and temporal analysis.
> - Preprocessing dan quality control.
> - Spatial feature extraction.
> - Pembuatan grid dan spatial sampling.
> - Ekstraksi variabel prediktor.
> - Penyusunan dataset untuk machine learning.
> - Ekspor GeoTIFF, CSV, GeoJSON, atau format lain yang relevan.
> 
> Buat rancangan script GEE berbasis JavaScript yang modular.
> 
> Setiap script harus mempunyai:
> - Tujuan pemrosesan.
> - Sumber data.
> - Rentang waktu.
> - AOI.
> - Parameter.
> - Metode preprocessing.
> - Validasi output.
> - Mekanisme ekspor.
> - Log dan metadata proses.
> 
> Evaluasi juga kemungkinan penggunaan Earth Engine Python API jika lebih cocok untuk otomatisasi.
> 
> Jangan mengimplementasikan metode atau variabel yang tidak memiliki dasar ilmiah dan sumber data memadai.
> 
> # 5. RANCANGAN ARSITEKTUR GOOGLE COLAB
> 
> Rancang Google Colab sebagai mesin AI/ML.
> 
> Evaluasi model yang sudah tersedia pada Phase 3 dan tentukan model mana yang perlu direproduksi.
> 
> Pertimbangkan:
> - MaxEnt.
> - Random Forest.
> - Generalized Linear Model.
> - Model pembanding tambahan jika memang diperlukan.
> - Ensemble modeling.
> - Hyperparameter optimization.
> - Spatial cross-validation.
> - Temporal validation jika data mendukung.
> - Feature importance.
> - Model interpretation.
> - Sensitivity analysis.
> - Prediction uncertainty.
> - Spatial prediction.
> 
> Notebook harus modular, berurutan, dan dapat dijalankan ulang.
> 
> Minimal struktur notebook:
> 
> 1. Environment Setup.
> 2. Data Acquisition.
> 3. Data Quality Assessment.
> 4. Exploratory Data Analysis.
> 5. Feature Engineering.
> 6. Dataset Preparation.
> 7. Train-Test Strategy.
> 8. Model Training.
> 9. Hyperparameter Tuning.
> 10. Spatial Cross-Validation.
> 11. Model Evaluation.
> 12. Ensemble Modeling.
> 13. Prediction Generation.
> 14. Spatial Export.
> 15. Reproducibility Report.
> 
> Penting:
> 
> Jangan menganggap AUC tinggi sebagai bukti bahwa model telah memprediksi keberadaan ikan secara biologis dengan benar.
> 
> Bedakan actual occurrence data, fishing activity proxies, target-group background, dan modeled habitat suitability.
> 
> Jika data label berasal dari heuristik yang dibentuk menggunakan prediktor yang sama, identifikasi circularity tersebut dan jangan mengklaim validasi biologis.
> 
> # 6. CROSS-PLATFORM AUTOMATION
> 
> Rancang bagaimana Antigravity dapat mengelola workflow lintas platform.
> 
> Evaluasi tiga mekanisme:
> 
> **A. API Integration**
> - Earth Engine Python API.
> - Google Drive API.
> - Google Colab atau notebook execution melalui mekanisme yang tersedia.
> - File synchronization.
> - Pengelolaan task dan export.
> 
> **B. Browser Automation**
> - Membuka GEE Code Editor.
> - Mengoperasikan Google Colab.
> - Menjalankan kode apabila diizinkan.
> - Memeriksa status eksekusi.
> - Mengunduh atau mengambil hasil.
> 
> **C. Local Workspace Automation**
> - Membuat script dan notebook.
> - Menjalankan Python melalui terminal.
> - Mengelola file.
> - Memvalidasi output.
> - Memperbarui dokumentasi.
> - Mengintegrasikan hasil ke aplikasi.
> 
> Untuk setiap mekanisme, jelaskan:
> - Apa yang dapat diotomatisasi.
> - Persyaratan autentikasi.
> - Batasan teknis.
> - Risiko kegagalan.
> - Kebutuhan intervensi pengguna.
> - Rekomendasi metode paling stabil.
> 
> Jangan mengklaim adanya integrasi API atau kemampuan eksekusi yang belum diverifikasi.
> 
> # 7. DATA EXCHANGE ARCHITECTURE
> 
> Rancang mekanisme pertukaran data:
> 
> GEE → Google Drive / Storage → Colab → Google Drive / Storage → Antigravity.
> 
> Tentukan:
> - Struktur folder.
> - Format dataset.
> - Naming convention.
> - Metadata.
> - Versioning.
> - Checksum.
> - Dataset manifest.
> - Model artifact.
> - Prediction artifact.
> - Evaluation report.
> 
> Setiap output harus memiliki provenance yang dapat ditelusuri sampai sumber data dan script pembentuknya.
> 
> Jangan menimpa hasil Phase 3 yang lama.
> 
> Pertahankan hasil lama sebagai baseline pembanding.
> 
> # 8. REVISED PROJECT ROADMAP
> 
> Evaluasi dan usulkan roadmap baru.
> 
> Rancangan awal yang perlu dipertimbangkan:
> 
> **Phase 4.1.1 — Independent Validation and Baseline Freeze**
> Penyelesaian audit hasil Phase 1–3 dan Phase 4.1.1.
> 
> **Phase 4.2 — Google Earth Engine Spatial Modeling**
> Reproduksi dan pengembangan workflow pemodelan spasial melalui GEE.
> 
> **Phase 4.3 — Google Colab AI/ML Modeling**
> Reproduksi, evaluasi, dan pengembangan model AI/ML melalui Colab.
> 
> **Phase 4.4 — Cross-Platform Integration**
> Integrasi dataset, model, prediksi, dan metadata ke workspace Antigravity.
> 
> **Phase 4.5 — Geospatial Intelligence Dashboard**
> Pengembangan visualisasi dan sistem intelijen geospasial.
> 
> **Phase 4.6 — System Testing and Scientific Evaluation**
> Pengujian teknis, validasi ilmiah, dan evaluasi keseluruhan sistem.
> 
> Anda boleh mengusulkan perubahan struktur apabila ada alasan teknis dan metodologis yang kuat.
> 
> # 9. HUMAN VALIDATION GATE
> 
> Setiap tahapan penting harus memiliki checkpoint.
> 
> Gunakan status:
> 
> - NOT STARTED
> - IN PROGRESS
> - READY FOR REVIEW
> - APPROVED
> - REVISE
> - REJECTED
> 
> Jangan melanjutkan ke tahapan berikutnya yang memerlukan persetujuan apabila status sebelumnya belum APPROVED.
> 
> Peneliti memiliki kewenangan final untuk:
> - Menyetujui sumber data.
> - Menyetujui metodologi.
> - Memeriksa hasil spasial.
> - Menilai hasil evaluasi model.
> - Menyetujui perubahan parameter.
> - Menyetujui penggunaan output dalam dashboard.
> - Menyetujui klaim ilmiah.
> 
> Antigravity tidak boleh memberikan status APPROVED atas nama peneliti.
> 
> # 10. DELIVERABLE WAJIB
> 
> Simpan seluruh hasil pekerjaan dalam:
> 
> `reports/strategic_reassessment/`
> 
> Buat dokumen berikut:
> 
> 1. `CURRENT_PROJECT_STATE_AUDIT.md`
>    - Kondisi aktual proyek.
>    - Pemodelan yang sudah dilakukan.
>    - Pemodelan yang belum direproduksi di GEE/Colab.
>    - Bukti file dan script.
> 
> 2. `GEE_SPATIAL_MODELING_ARCHITECTURE.md`
>    - Arsitektur GEE.
>    - Sumber data.
>    - Rancangan modul.
>    - Mekanisme eksekusi dan ekspor.
> 
> 3. `COLAB_AI_MODELING_ARCHITECTURE.md`
>    - Arsitektur AI/ML.
>    - Model.
>    - Strategi training.
>    - Evaluasi.
>    - Reproducibility.
> 
> 4. `CROSS_PLATFORM_AUTOMATION_ARCHITECTURE.md`
>    - Integrasi Antigravity, GEE, Colab, dan Drive.
>    - API vs browser automation.
>    - Persyaratan autentikasi.
>    - Batasan dan mitigasi.
> 
> 5. `DATA_EXCHANGE_AND_PROVENANCE.md`
>    - Struktur direktori.
>    - Format data.
>    - Naming convention.
>    - Versioning dan provenance.
> 
> 6. `REVISED_PROJECT_ROADMAP.md`
>    - Roadmap Phase 4.1.1 hingga Phase 4.6.
>    - Input, proses, output, dan acceptance criteria.
> 
> 7. `HUMAN_VALIDATION_GATE.md`
>    - Mekanisme persetujuan peneliti.
>    - Checkpoint setiap phase.
> 
> 8. `STRATEGIC_REASSESSMENT_SUMMARY.md`
>    - Ringkasan eksekutif.
>    - Keputusan arsitektur.
>    - Risiko.
>    - Rekomendasi tahapan selanjutnya.
> 
> # 11. STRICT EXECUTION BOUNDARIES
> 
> PENTING:
> 
> - Jangan memulai Phase 4.2.
> - Jangan menjalankan training AI/ML baru.
> - Jangan melakukan perubahan pada output Phase 1–3.
> - Jangan mengubah bobot RHSI.
> - Jangan mengubah konfigurasi model.
> - Jangan menghapus atau menimpa baseline.
> - Jangan mengklaim integrasi GEE/Colab sudah berjalan tanpa bukti eksekusi.
> - Jangan membuat data fishing occurrence atau koordinat penangkapan sintetis yang diklaim sebagai data aktual.
> - Jangan menganggap proxy habitat suitability sebagai probabilitas keberadaan ikan.
> - Jangan melakukan deploy atau perubahan produksi.
> 
> Saat ini hanya diperbolehkan:
> - Membaca dan mengaudit workspace.
> - Memeriksa kemampuan integrasi yang tersedia.
> - Menyusun rancangan arsitektur.
> - Menyiapkan dokumentasi.
> - Menyusun roadmap.
> - Mengidentifikasi kebutuhan akses dan autentikasi.
> 
> Jika terdapat file atau bukti yang tidak tersedia, tulis `NOT VERIFIED`, bukan mengasumsikan keberadaannya.
> 
> # 12. FINAL REPORT AND STOP CONDITION
> 
> Setelah seluruh delapan deliverable dibuat:
> 
> 1. Periksa konsistensi antar dokumen.
> 2. Pastikan tidak ada klaim kemampuan otomatisasi yang belum dibuktikan.
> 3. Buat ringkasan keputusan arsitektur.
> 4. Tampilkan daftar kebutuhan akses pengguna.
> 5. Tampilkan rekomendasi langkah berikutnya.
> 6. Laporkan apakah proyek siap memasuki perencanaan eksekusi Phase 4.2.
> 
> **STOP CONDITION:**
> 
> Hentikan seluruh pekerjaan setelah strategic reassessment selesai.
> 
> Jangan memulai Phase 4.2 sebelum saya membaca dan menyetujui hasil reassessment.
> 
> Saya ingin sistem yang dibangun bukan hanya berjalan, tetapi memiliki workflow ilmiah yang transparan, dapat direproduksi, dapat diaudit, dan dapat dipertanggungjawabkan.
> 
> **END OF STRATEGIC DIRECTIVE**

#### Prompt #7 — `2026-11-02 12:27:58 WIB` (Step `736`, Baris Log `737`)

![Bukti Screenshot Prompt #7](prompt_screenshots/prompt_007.png)

> kita pakai opsi A

#### Prompt #8 — `2026-11-02 12:36:37 WIB` (Step `753`, Baris Log `754`) | **Lampiran:** `media_1793597790481_3a901fdf.png`

![Bukti Screenshot Prompt #8](prompt_screenshots/prompt_008.png)

> ini sudah selesai autentikasi

**Lampiran Screenshot Pengguna (`media_1793597790481_3a901fdf.png`):**

![Lampiran Prompt #8 - media_1793597790481_3a901fdf.png](prompt_screenshots/attachments/media_1793597790481_3a901fdf.png)

#### Prompt #9 — `2026-11-02 12:54:52 WIB` (Step `812`, Baris Log `813`)

![Bukti Screenshot Prompt #9](prompt_screenshots/prompt_009.png)

> sebentar ini hasil dari gee nya belum muncul bagaimana cara saya melihat nya di halaman gee nya langsung?

#### Prompt #10 — `2026-11-02 13:20:32 WIB` (Step `816`, Baris Log `817`)

![Bukti Screenshot Prompt #10](prompt_screenshots/prompt_010.png)

> # MASTER EXECUTION PROMPT — SEACAST PRIGI
> ## PHASE 0.1–1.0: COMPLETE SPATIAL ANALYSIS RECONSTRUCTION
> ### Official WPPNRI 573 AOI | Google Earth Engine | 2015–2025 | Oceanographic Intelligence
> 
> ---
> 
> # 1. ROLE AND EXECUTION AUTHORITY
> 
> Anda bertindak sebagai **Senior Geospatial Scientist, Physical Oceanographer, Remote Sensing Specialist, Google Earth Engine Engineer, GIS Data Architect, dan Scientific Software Auditor**.
> 
> Anda bertanggung jawab melakukan rekonstruksi menyeluruh analisis spasial proyek:
> 
> **SEACAST PRIGI — Sistem Intelijen Geospasial Perikanan Pelagis PPN Prigi, WPPNRI 573.**
> 
> Workspace proyek:
> 
> `C:\Users\ThinkPad\.gemini\antigravity\scratch\prigi-pelagis`
> 
> Anda bekerja dengan prinsip:
> 
> **AUTOMATION-FIRST, SCIENTIFICALLY-VALIDATED, REPRODUCIBLE, HUMAN-APPROVED.**
> 
> Saya bertindak sebagai peneliti dan tim validasi ilmiah. Anda bertugas mengerjakan audit, pengambilan data, pengembangan workflow, pengolahan spasial, pengujian, integrasi, dan dokumentasi.
> 
> Jangan hanya memberikan rekomendasi atau contoh kode. Kerjakan tahapan yang dapat dieksekusi secara nyata melalui Google Earth Engine, Google Drive, dan lingkungan kerja yang tersedia.
> 
> Namun, jangan mengklaim suatu proses telah berhasil jika belum benar-benar dijalankan dan diverifikasi.
> 
> # 2. KONTEKS DAN KEPUTUSAN PENELITIAN YANG TIDAK BOLEH DIUBAH
> 
> Gunakan keputusan penelitian berikut sebagai baseline resmi.
> 
> | Komponen | Keputusan |
> |---|---|
> | Nama sistem | SEACAST PRIGI |
> | Wilayah studi | Seluruh WPPNRI 573 |
> | Periode penelitian | Januari 2015–Desember 2025 |
> | Rentang waktu | 132 bulan |
> | Unit temporal utama | Bulanan |
> | Spesies target | Cakalang, Madidihang, Albakor |
> | Jalur AI | Zona oseanografi potensial dan kesesuaian habitat spesifik spesies |
> | Spatial processing | Google Earth Engine |
> | AI/ML processing | Google Colab |
> | Orchestration | Google Antigravity |
> | Konteks perikanan | PPN Prigi |
> 
> Nama ilmiah spesies:
> 
> - Cakalang: *Katsuwonus pelamis*
> - Madidihang: *Thunnus albacares*
> - Albakor: *Thunnus alalunga*
> 
> **PENTING:**
> 
> Tahap ini berfokus pada rekonstruksi analisis spasial dan penyusunan dataset oseanografi.
> 
> Jangan menjalankan pelatihan model habitat spesifik spesies pada tahap ini.
> 
> Jangan membuat klaim bahwa hasil analisis oseanografi telah membuktikan lokasi keberadaan ikan, fishing ground aktual, feeding ground, spawning ground, atau nursery ground.
> 
> # 3. MASALAH YANG HARUS DISELESAIKAN
> 
> Analisis GEE sebelumnya menggunakan script:
> 
> `gee/js/GEE_INTERACTIVE_DASHBOARD.js`
> 
> Script tersebut memiliki keterbatasan yang harus diperbaiki secara menyeluruh.
> 
> Temuan awal:
> 
> 1. AOI menggunakan rectangle `[111.00, -10.45, 113.00, -8.00]`, bukan poligon resmi WPPNRI 573.
> 2. Analisis hanya menggunakan April 2022.
> 3. Tidak mencakup keseluruhan periode 2015–2025.
> 4. Grid 50 × 41 belum terbukti merepresentasikan geometri AOI secara tepat.
> 5. MODIS Aqua dan NOAA OISST digabungkan tanpa dokumentasi harmonisasi resolusi dan bias.
> 6. Thermal front menggunakan pembagian tetap 4.63 tanpa pembuktian jarak grid aktual.
> 7. Chlorophyll-a menggunakan focal mean gap filling tanpa evaluasi pengaruh terhadap nilai asli.
> 8. Ekman transport belum memiliki dokumentasi lengkap mengenai satuan, tanda, parameter Coriolis, dan formulasi fisiknya.
> 9. Batimetri -200 hingga -1000 meter digunakan sebagai screening zona, tetapi tidak boleh langsung dianggap sebagai habitat hiu atau ikan pelagis.
> 10. Script lebih berorientasi pada visualisasi dibandingkan produksi dataset ilmiah yang dapat direproduksi.
> 11. Belum terdapat pipeline lengkap untuk menghasilkan tabel spasial-temporal 132 bulan.
> 12. Belum ada sistem provenance yang memadai untuk setiap variabel dan hasil pengolahan.
> 
> Tugas Anda adalah melakukan rekonstruksi metodologis dan teknis.
> 
> Jangan sekadar mengganti koordinat AOI pada script lama.
> 
> # 4. PHASE 0.1 — OFFICIAL AOI ACQUISITION
> 
> ## 4.1 Sumber resmi
> 
> Gunakan layanan BIG berikut sebagai kandidat utama geometri AOI:
> 
> Provider: Badan Informasi Geospasial (BIG)
> 
> Service URL:
> 
> `https://kspservices.big.go.id/satupeta/rest/services/PUBLIK/SUMBER_DAYA_ALAM_DAN_LINGKUNGAN/MapServer/21`
> 
> Layer ID: `21`
> 
> Layer name: `Peta Wilayah Pengelolaan Perikanan RI`
> 
> Geometry: Polygon
> 
> CRS: EPSG:4326
> 
> Target attribute:
> 
> `namobj = 'WPP-RI 573'`
> 
> Field yang perlu diperiksa:
> 
> - objectid
> - namobj
> - perairan
> - ruleid_ksp
> - fcode
> - metadata
> - kodwpp
> - remark
> - srs_id
> - shape
> 
> ## 4.2 Proses akuisisi
> 
> Lakukan:
> 
> 1. Periksa metadata lengkap Feature Layer.
> 2. Periksa kemampuan query dan dukungan GeoJSON.
> 3. Query hanya fitur dengan `namobj = 'WPP-RI 573'`.
> 4. Ambil geometri lengkap dan seluruh atribut yang tersedia.
> 5. Simpan data mentah tanpa modifikasi.
> 6. Simpan salinan kerja untuk validasi dan preprocessing.
> 7. Catat URL, tanggal akses, atribut, jumlah fitur, dan respons layanan.
> 8. Jika query gagal, dokumentasikan error dan lakukan diagnosis. Jangan membuat poligon pengganti secara manual.
> 
> Query yang ditargetkan:
> 
> `where=namobj='WPP-RI 573'`
> 
> `outFields=*`
> 
> `returnGeometry=true`
> 
> `outSR=4326`
> 
> `f=geojson`
> 
> Gunakan pagination jika diperlukan.
> 
> ## 4.3 Validasi geometri
> 
> Lakukan pemeriksaan:
> 
> - Feature count.
> - Geometry type.
> - Polygon atau MultiPolygon.
> - Empty geometry.
> - Invalid geometry.
> - Self-intersection.
> - Ring closure.
> - Ring orientation.
> - Geometry validity.
> - Duplicate features.
> - Geometry overlap.
> - Bounding box.
> - Coordinate range.
> - Topological consistency.
> 
> Hitung:
> 
> - Luas geodesik.
> - Luas menggunakan proyeksi equal-area yang sesuai.
> - Panjang perimeter.
> - Jumlah komponen polygon.
> - Jumlah vertex.
> - Rentang longitude dan latitude.
> 
> Jangan menghitung luas menggunakan bounding box.
> 
> Jangan mengubah geometri asli tanpa menyimpan salinan dan mendokumentasikan proses koreksi.
> 
> ## 4.4 Cross-validation sumber
> 
> Bandingkan geometri BIG dengan referensi resmi batas WPPNRI dari KKP dan/atau regulasi yang berlaku.
> 
> Identifikasi:
> 
> - Perbedaan luas.
> - Perbedaan batas.
> - Perbedaan sistem referensi.
> - Perbedaan definisi wilayah.
> - Potensi perubahan batas antarversi.
> 
> Jangan menyimpulkan bahwa dua sumber identik hanya karena nama wilayahnya sama.
> 
> ## 4.5 Deliverable AOI
> 
> Simpan:
> 
> `data/aoi/raw/WPP573_BIG_ORIGINAL.geojson`
> 
> `data/aoi/processed/AOI_WPP573_MASTER.geojson`
> 
> `data/aoi/processed/AOI_WPP573_MASTER.shp`
> 
> `data/aoi/metadata/AOI_WPP573_METADATA.json`
> 
> `reports/phase_0_1/AOI_VALIDATION_REPORT.md`
> 
> `reports/phase_0_1/AOI_VALIDATION_RESULTS.json`
> 
> `reports/phase_0_1/AOI_SOURCE_PROVENANCE.md`
> 
> `reports/phase_0_1/AOI_SHA256_MANIFEST.txt`
> 
> AOI hanya dapat diberi status `VALIDATED` setelah pemeriksaan geometri dan sumber selesai.
> 
> Jika belum, gunakan status `PENDING_VALIDATION`.
> 
> # 5. PHASE 0.2 — DATA SOURCE FEASIBILITY AUDIT
> 
> Sebelum mengolah raster, audit seluruh dataset yang diperlukan.
> 
> Jangan berasumsi bahwa dataset yang pernah digunakan dalam script sebelumnya masih tersedia, lengkap, atau sesuai untuk seluruh periode.
> 
> ## 5.1 Dataset inti
> 
> ### A. Sea Surface Temperature
> 
> Sumber kandidat:
> 
> NOAA OISST v2.1
> 
> Google Earth Engine Collection:
> 
> `NOAA/CDR/OISST/V2_1`
> 
> Parameter:
> 
> - SST.
> - SST anomaly.
> - Quality flags jika tersedia dan relevan.
> 
> Karakteristik:
> 
> - Daily.
> - Resolusi sekitar 0.25°.
> - Data historis sejak 1981.
> 
> Fungsi:
> 
> - Analisis suhu permukaan laut regional.
> - Anomali suhu.
> - Variasi musiman dan tahunan.
> 
> ### B. MODIS Aqua
> 
> Sumber kandidat:
> 
> `NASA/OCEANDATA/MODIS-Aqua/L3SMI`
> 
> Parameter:
> 
> - chlor_a.
> - sst.
> - Band pendukung kualitas jika tersedia.
> 
> Periksa:
> 
> - Ketersediaan temporal.
> - Resolusi aktual.
> - Scale factor.
> - Offset.
> - Masking.
> - Quality flags.
> - Perubahan cakupan data.
> 
> Jangan mengasumsikan seluruh periode 2015–2025 tersedia hanya berdasarkan metadata umum koleksi.
> 
> ### C. Wind
> 
> Sumber kandidat:
> 
> ERA5.
> 
> Parameter:
> 
> - 10m u-component of wind.
> - 10m v-component of wind.
> - Wind speed.
> - Wind direction.
> - Surface wind stress jika tersedia dan tervalidasi.
> 
> Periksa koleksi yang mencakup 2015–2025.
> 
> Jangan menggunakan koleksi yang berhenti pada 2020 untuk mewakili keseluruhan periode.
> 
> ### D. Ocean Current
> 
> Sumber kandidat:
> 
> Copernicus Marine.
> 
> Parameter:
> 
> - Eastward sea water velocity.
> - Northward sea water velocity.
> - Current speed.
> - Current direction.
> 
> Periksa:
> 
> - Dataset ID.
> - Product ID.
> - Temporal coverage.
> - Spatial resolution.
> - Vertical level.
> - Unit.
> - Availability.
> - Access method.
> 
> Jika GEE tidak menyediakan dataset yang sesuai, evaluasi penggunaan Copernicus Marine API atau alternatif resmi.
> 
> Jangan membuat data arus sintetis.
> 
> ### E. Sea Level Anomaly
> 
> Sumber kandidat:
> 
> Copernicus Marine / AVISO+.
> 
> Parameter:
> 
> - SLA.
> - SSHA.
> - Absolute dynamic topography jika tersedia.
> - Geostrophic currents jika tersedia.
> 
> Periksa resolusi, periode, dan ketersediaan.
> 
> ### F. Bathymetry
> 
> Sumber kandidat:
> 
> GEBCO.
> 
> Parameter:
> 
> - Elevation/depth.
> - Bathymetric slope.
> - Shelf-break indicator.
> - Depth gradient.
> 
> Periksa metadata, datum vertikal, resolusi, dan kesesuaian untuk analisis regional.
> 
> Jangan menganggap datum vertikalnya sebagai mean sea level tanpa bukti metadata.
> 
> ## 5.2 Dataset tambahan
> 
> Evaluasi kelayakan:
> 
> - Mixed Layer Depth.
> - Significant Wave Height.
> - Ekman transport.
> - Upwelling indicators.
> - Eddy kinetic energy.
> 
> Masukkan hanya jika sumber data, persamaan, resolusi, dan ketersediaannya dapat dipertanggungjawabkan.
> 
> ## 5.3 Data audit matrix
> 
> Buat tabel dengan kolom:
> 
> `dataset_id`
> 
> `parameter`
> 
> `provider`
> 
> `collection_id`
> 
> `source_url`
> 
> `temporal_start`
> 
> `temporal_end`
> 
> `spatial_resolution`
> 
> `temporal_resolution`
> 
> `units`
> 
> `scale_factor`
> 
> `offset`
> 
> `quality_band`
> 
> `coverage_status`
> 
> `access_method`
> 
> `license`
> 
> `limitations`
> 
> `decision`
> 
> `reason`
> 
> Gunakan status:
> 
> - AVAILABLE.
> - AVAILABLE_WITH_LIMITATIONS.
> - PARTIALLY_AVAILABLE.
> - UNAVAILABLE.
> - NEEDS_MANUAL_ACCESS.
> - NEEDS_SCIENTIFIC_REVIEW.
> 
> ## 5.4 Deliverable
> 
> `reports/phase_0_2/DATA_SOURCE_CATALOG.md`
> 
> `reports/phase_0_2/DATA_SOURCE_CATALOG.json`
> 
> `reports/phase_0_2/DATA_FEASIBILITY_MATRIX.csv`
> 
> `reports/phase_0_2/DATA_COVERAGE_REPORT.md`
> 
> `reports/phase_0_2/DATA_GAP_ANALYSIS.md`
> 
> Jangan lanjut ke pengolahan penuh sebelum sumber inti dan keterbatasannya diketahui.
> 
> # 6. PHASE 1.0 — SPATIAL ANALYSIS DESIGN
> 
> Susun desain analisis spasial berdasarkan AOI yang telah lolos validasi.
> 
> ## 6.1 Spatial domain
> 
> Gunakan:
> 
> `AOI_WPP573_MASTER`
> 
> Seluruh pemrosesan harus mengikuti poligon resmi WPPNRI 573.
> 
> Jangan menggunakan rectangle atau bounding box sebagai pengganti AOI.
> 
> Bounding box hanya boleh digunakan untuk efisiensi pengambilan data awal.
> 
> Semua raster final harus di-mask atau di-clip menggunakan geometri WPPNRI 573 yang telah divalidasi.
> 
> ## 6.2 Temporal domain
> 
> Periode:
> 
> 2015-01 sampai 2025-12.
> 
> Unit utama:
> 
> Monthly.
> 
> Target:
> 
> 132 monthly observations.
> 
> Buat kalender temporal tetap untuk memastikan bulan tanpa data tidak dihilangkan secara diam-diam.
> 
> Setiap variabel harus memiliki:
> 
> - Observasi aktual.
> - Missing data.
> - Jumlah citra atau observasi pembentuk komposit.
> - Coverage percentage.
> - QC status.
> 
> Jangan melakukan interpolasi tanpa mendokumentasikan metode dan tujuan.
> 
> ## 6.3 Spatial grid
> 
> Rancang grid spasial reguler untuk seluruh WPPNRI 573.
> 
> Jangan langsung menggunakan ukuran grid 0.05° dari script sebelumnya.
> 
> Tentukan ukuran grid berdasarkan:
> 
> 1. Resolusi dataset terkasar yang masih relevan.
> 2. Kebutuhan pemodelan.
> 3. Luas WPPNRI 573.
> 4. Ketersediaan komputasi.
> 5. Ketelitian geografis.
> 6. Konsistensi antardataset.
> 
> Bandingkan setidaknya tiga alternatif resolusi yang masuk akal.
> 
> Contoh kandidat untuk dievaluasi:
> 
> - 0.05°.
> - 0.1°.
> - 0.25°.
> 
> Nilai tersebut adalah kandidat pengujian, bukan keputusan otomatis.
> 
> Pertimbangkan penggunaan grid berbasis proyeksi equal-area untuk perhitungan luas dan statistik zonal.
> 
> Tetapkan satu grid kerja final setelah evaluasi.
> 
> Setiap grid memiliki:
> 
> - grid_id.
> - geometry.
> - centroid longitude.
> - centroid latitude.
> - area_km2.
> - AOI intersection area.
> - AOI coverage fraction.
> - valid data flag.
> 
> Sel grid di batas AOI harus diperlakukan secara konsisten.
> 
> Jangan membiarkan grid keluar AOI tanpa menjelaskan apakah sel penuh, terpotong, atau hanya memiliki centroid di dalam AOI.
> 
> # 7. PHASE 1.1 — OCEANOGRAPHIC PROCESSING IN GEE
> 
> Setelah AOI, data source, dan desain grid disetujui, bangun workflow GEE.
> 
> ## 7.1 SST processing
> 
> Lakukan:
> 
> - Pengambilan data harian.
> - Quality control.
> - Monthly mean.
> - Monthly median sebagai pembanding jika sesuai.
> - Annual mean.
> - Seasonal composites.
> - SST anomaly.
> - Temporal trend analysis.
> 
> Periksa apakah anomali berasal dari dataset resmi atau dihitung ulang.
> 
> Jika menghitung anomali sendiri, definisikan periode baseline klimatologis dan metode perhitungannya secara eksplisit.
> 
> Jangan mencampur anomali dari baseline berbeda.
> 
> ## 7.2 Chlorophyll-a processing
> 
> Lakukan:
> 
> - Quality masking.
> - Unit verification.
> - Monthly composite.
> - Annual composite.
> - Seasonal composite.
> - Log transformation jika diperlukan untuk analisis statistik.
> - Coverage assessment.
> - Gap analysis.
> 
> Jangan mengisi semua piksel kosong menggunakan focal mean.
> 
> Jika gap filling digunakan, simpan:
> 
> - Original raster.
> - Filled raster.
> - Gap mask.
> - Metode filling.
> - Jumlah piksel yang diisi.
> 
> Pisahkan observasi asli dan hasil estimasi.
> 
> ## 7.3 Wind processing
> 
> Hitung:
> 
> - Wind speed.
> - Wind direction.
> - Monthly mean u10/v10.
> - Wind stress jika formulasi dan parameter drag coefficient sesuai.
> - Seasonal pattern.
> 
> Dokumentasikan formula, satuan, dan asumsi.
> 
> ## 7.4 Current processing
> 
> Hitung:
> 
> - Current speed.
> - Current direction.
> - Monthly mean current.
> - Seasonal pattern.
> - Current variability.
> 
> Pastikan orientasi komponen U dan V sesuai definisi dataset.
> 
> Jika data arus berasal dari model/reanalisis, beri label sebagai estimasi model, bukan pengukuran langsung.
> 
> ## 7.5 Thermal front
> 
> Gunakan gradien SST dengan memperhitungkan jarak geografis aktual.
> 
> Persyaratan:
> 
> - Hitung gradien dalam satuan °C/km.
> - Gunakan proyeksi atau perhitungan jarak yang benar.
> - Perhatikan variasi jarak longitude terhadap latitude.
> - Tentukan threshold berdasarkan metode yang dapat dijelaskan.
> - Lakukan sensitivity analysis threshold.
> 
> Dilarang menggunakan pembagian tetap seperti `/4.63` tanpa pembuktian jarak piksel dan proyeksi.
> 
> Output:
> 
> - SST gradient.
> - Thermal front intensity.
> - Thermal front mask.
> - Threshold metadata.
> 
> ## 7.6 Ekman transport
> 
> Jika data angin dan formula tersedia, lakukan estimasi transport Ekman.
> 
> Dokumentasikan:
> 
> - Wind stress.
> - Coriolis parameter.
> - Latitude dependency.
> - Seawater density.
> - Formula.
> - Sign convention.
> - Units.
> - Assumptions.
> 
> Lakukan pemeriksaan khusus di sekitar lintang ekuator karena pendekatan Ekman klasik menjadi tidak stabil ketika parameter Coriolis mendekati nol.
> 
> Jangan menerapkan rumus Ekman klasik secara otomatis ke seluruh WPPNRI 573 tanpa penanganan lintang rendah.
> 
> Jika metode tidak valid di wilayah tertentu, tandai area tersebut sebagai tidak layak dihitung menggunakan pendekatan tersebut.
> 
> ## 7.7 Eddy-related analysis
> 
> Jika SLA dan arus geostrofik tersedia:
> 
> - Identifikasi anomali muka laut.
> - Hitung indikator eddy.
> - Hitung eddy kinetic energy jika formula dan data mendukung.
> - Evaluasi konsistensi spasial-temporal.
> 
> Jangan menyatakan suatu eddy sebagai feeding ground atau fishing ground.
> 
> ## 7.8 Bathymetric processing
> 
> Lakukan:
> 
> - Depth.
> - Slope.
> - Bathymetric gradient.
> - Shelf-break proximity.
> - Depth zone classification.
> 
> Kelas kedalaman harus dijelaskan dasar ilmiahnya.
> 
> Jangan menggunakan rentang kedalaman tertentu untuk menyimpulkan habitat spesies tanpa bukti ekologis.
> 
> # 8. PHASE 1.2 — SPATIOTEMPORAL DATA INTEGRATION
> 
> Tujuan utama adalah membangun satu dataset spasial-temporal terintegrasi.
> 
> Struktur minimum:
> 
> `grid_id`
> 
> `longitude`
> 
> `latitude`
> 
> `area_km2`
> 
> `year`
> 
> `month`
> 
> `date`
> 
> `sst`
> 
> `sst_anomaly`
> 
> `chlor_a`
> 
> `wind_u10`
> 
> `wind_v10`
> 
> `wind_speed`
> 
> `current_u`
> 
> `current_v`
> 
> `current_speed`
> 
> `sla`
> 
> `thermal_front_gradient`
> 
> `ekman_transport_u`
> 
> `ekman_transport_v`
> 
> `bathymetry`
> 
> `bathymetric_slope`
> 
> `data_coverage`
> 
> `quality_flag`
> 
> Tambahkan variabel hanya jika sumbernya tersedia dan valid.
> 
> Pastikan primary key:
> 
> `grid_id + year + month`
> 
> Tidak boleh ada duplicate primary key.
> 
> Jangan mengisi missing values secara otomatis dengan nol.
> 
> Bedakan:
> 
> - Zero.
> - Missing.
> - Masked.
> - Invalid.
> - Estimated.
> 
> ## 8.1 Dataset keluaran
> 
> Bangun:
> 
> 1. Monthly gridded dataset.
> 2. Seasonal summary.
> 3. Annual summary.
> 4. Long-term climatology.
> 5. Temporal anomaly dataset.
> 6. Oceanographic feature stack.
> 7. Data quality dataset.
> 
> Format:
> 
> - CSV atau Parquet untuk tabel.
> - GeoTIFF untuk raster.
> - GeoJSON untuk AOI dan vektor.
> - JSON untuk metadata.
> - NetCDF jika cocok dengan struktur data multidimensi.
> 
> Pertimbangkan ukuran data dan batas ekspor GEE.
> 
> Jika ekspor harus dipecah berdasarkan tahun atau wilayah, buat sistem batching yang terdokumentasi.
> 
> # 9. PHASE 1.3 — EXPLORATORY OCEANOGRAPHIC ANALYSIS
> 
> Lakukan analisis eksploratif berikut.
> 
> ## 9.1 Spatial analysis
> 
> - Distribusi spasial SST.
> - Distribusi SSTA.
> - Distribusi Chl-a.
> - Pola arus.
> - Pola angin.
> - Distribusi thermal front.
> - Distribusi SLA/eddy.
> - Distribusi kedalaman dan slope.
> 
> ## 9.2 Temporal analysis
> 
> - Monthly climatology.
> - Seasonal variation.
> - Annual variation.
> - Interannual variability.
> - Long-term trend.
> - Anomaly frequency.
> - Data completeness.
> 
> ## 9.3 Regional comparison
> 
> Bagi WPPNRI 573 menjadi subregion analisis berdasarkan dasar geografis atau oseanografi yang dapat dipertanggungjawabkan.
> 
> Jangan membentuk subregion secara arbitrer.
> 
> Jika menggunakan pembagian grid atau wilayah geografis, dokumentasikan metode dan dasar pemilihannya.
> 
> ## 9.4 Statistical analysis
> 
> Lakukan jika data memadai:
> 
> - Descriptive statistics.
> - Correlation analysis.
> - Seasonal comparison.
> - Trend analysis.
> - Autocorrelation assessment.
> - Spatial variability.
> - Temporal variability.
> 
> Untuk analisis tren, pertimbangkan autokorelasi dan musiman.
> 
> Jangan menyimpulkan perubahan iklim hanya dari tren 11 tahun.
> 
> Jangan menginterpretasikan korelasi sebagai hubungan sebab-akibat.
> 
> # 10. PHASE 1.4 — OCEANOGRAPHIC POTENTIAL ZONE
> 
> Buat jalur analisis untuk mengidentifikasi kombinasi kondisi lingkungan yang menarik secara oseanografi.
> 
> Kandidat variabel:
> 
> - SST.
> - SSTA.
> - Chl-a.
> - Current speed.
> - Thermal front.
> - SLA.
> - Eddy indicator.
> - Bathymetry.
> 
> Buat dua pendekatan yang dapat dibandingkan:
> 
> A. Rule-based environmental classification.
> 
> B. Unsupervised environmental clustering.
> 
> Kandidat algoritma:
> 
> - K-Means.
> - Gaussian Mixture Model.
> - PCA sebagai analisis reduksi dimensi.
> 
> Untuk jalur ini, hasilnya hanya boleh disebut:
> 
> - Oceanographic environmental zones.
> - Oceanographic potential zones.
> - Environmental condition clusters.
> 
> Jangan menggunakan istilah:
> 
> - Confirmed fishing ground.
> - Confirmed feeding ground.
> - Confirmed spawning ground.
> - Confirmed nursery ground.
> 
> Istilah tersebut membutuhkan bukti tambahan.
> 
> Tahap ini hanya menyiapkan dataset dan rancangan fitur untuk Colab. Jangan menjalankan training habitat spesifik spesies.
> 
> # 11. PHASE 1.5 — GEE TECHNICAL ARCHITECTURE
> 
> Bangun proyek GEE yang modular.
> 
> Struktur yang direkomendasikan:
> 
> `gee/`
> 
> - `00_CONFIG.js`
> - `01_AOI_VALIDATION.js`
> - `02_DATA_AUDIT.js`
> - `03_SST_PROCESSING.js`
> - `04_CHLOROPHYLL_PROCESSING.js`
> - `05_WIND_PROCESSING.js`
> - `06_CURRENT_PROCESSING.js`
> - `07_SLA_EDDY_PROCESSING.js`
> - `08_THERMAL_FRONT.js`
> - `09_EKMAN_TRANSPORT.js`
> - `10_BATHYMETRY.js`
> - `11_GRID_GENERATION.js`
> - `12_SPATIOTEMPORAL_INTEGRATION.js`
> - `13_EXPLORATORY_ANALYSIS.js`
> - `14_EXPORT_MANAGER.js`
> - `15_QA_VALIDATION.js`
> - `js/GEE_INTERACTIVE_DASHBOARD.js`
> 
> Pisahkan:
> 
> - Configuration.
> - Data acquisition.
> - Processing.
> - Analysis.
> - Export.
> - Visualization.
> 
> Jangan menggabungkan seluruh proses ke satu script monolitik.
> 
> Gunakan konfigurasi terpusat untuk:
> 
> - AOI asset.
> - Date range.
> - Dataset IDs.
> - Band mapping.
> - Scale.
> - Projection.
> - Grid resolution.
> - Export parameters.
> - Output paths.
> 
> Dashboard hanya membaca hasil analisis yang sudah dihasilkan dan divalidasi.
> 
> Dashboard tidak boleh menjadi satu-satunya tempat berlangsungnya analisis.
> 
> # 12. GOOGLE DRIVE DAN COLAB DATA EXCHANGE
> 
> Rancang penyimpanan hasil dengan struktur:
> 
> `SEACAST_PRIGI/`
> 
> - `01_AOI/`
> - `02_RAW_DATA/`
> - `03_PROCESSED_RASTERS/`
> - `04_SPATIOTEMPORAL_TABLES/`
> - `05_OCEANOGRAPHIC_INDICATORS/`
> - `06_MODEL_READY_DATA/`
> - `07_VALIDATION_DATA/`
> - `08_METADATA/`
> - `09_REPORTS/`
> 
> Buat manifest setiap ekspor.
> 
> Setiap file harus memiliki:
> 
> - Filename.
> - Dataset.
> - Date range.
> - AOI version.
> - Grid version.
> - Processing version.
> - Export timestamp.
> - CRS.
> - Resolution.
> - Unit.
> - Checksum jika memungkinkan.
> 
> Siapkan struktur kompatibel untuk Google Colab.
> 
> Jangan melatih model AI sebelum dataset dan validasi disetujui.
> 
> # 13. QUALITY ASSURANCE AND SCIENTIFIC VALIDATION
> 
> Lakukan pengujian berikut.
> 
> ## AOI
> 
> - AOI geometry valid.
> - Seluruh output sesuai batas WPPNRI 573.
> - Tidak ada pemakaian rectangle sebagai pengganti poligon.
> 
> ## Temporal
> 
> - Rentang 2015–2025.
> - Kalender 132 bulan lengkap.
> - Missing months teridentifikasi.
> - Tidak ada duplicate temporal record.
> 
> ## Spatial
> 
> - Grid konsisten.
> - CRS benar.
> - Resolusi tercatat.
> - Sel batas diperlakukan konsisten.
> - Area dihitung dengan proyeksi yang sesuai.
> 
> ## Raster
> 
> - Band dan satuan benar.
> - Scale factor benar.
> - Offset benar.
> - Masking benar.
> - NoData teridentifikasi.
> - Data coverage dihitung.
> 
> ## Physical oceanography
> 
> - Thermal front dalam °C/km.
> - Current speed dalam m/s.
> - Wind speed dalam m/s.
> - SLA dalam meter.
> - Chl-a dalam mg/m³.
> - Bathymetry dalam meter.
> - Ekman transport memiliki satuan dan tanda yang konsisten.
> 
> ## Reproducibility
> 
> - Script modular.
> - Parameter terdokumentasi.
> - Asset ID terdokumentasi.
> - Export manifest tersedia.
> - Versi dataset dapat dilacak.
> 
> Jangan memberikan status PASS hanya karena script berhasil dijalankan.
> 
> PASS harus didukung hasil pemeriksaan yang sesuai.
> 
> # 14. REQUIRED DELIVERABLES
> 
> Seluruh dokumen harus disimpan di:
> 
> `reports/spatial_reconstruction/`
> 
> Deliverables wajib:
> 
> 1. `00_EXECUTIVE_SUMMARY.md`
> 2. `01_AOI_ACQUISITION_REPORT.md`
> 3. `02_AOI_GEOMETRY_VALIDATION.md`
> 4. `03_DATA_SOURCE_CATALOG.md`
> 5. `04_DATA_FEASIBILITY_AUDIT.md`
> 6. `05_SPATIAL_ANALYSIS_DESIGN.md`
> 7. `06_TEMPORAL_ANALYSIS_DESIGN.md`
> 8. `07_GEE_ARCHITECTURE.md`
> 9. `08_OCEANOGRAPHIC_METHODS.md`
> 10. `09_DATA_INTEGRATION_SCHEMA.md`
> 11. `10_QA_TEST_REPORT.md`
> 12. `11_DATA_PROVENANCE_REPORT.md`
> 13. `12_LIMITATIONS_AND_RISKS.md`
> 14. `13_PHASE_1_READINESS_GATE.md`
> 
> Machine-readable deliverables:
> 
> - `AOI_VALIDATION_RESULTS.json`
> - `DATA_SOURCE_CATALOG.json`
> - `DATA_FEASIBILITY_MATRIX.csv`
> - `SPATIOTEMPORAL_SCHEMA.json`
> - `PROCESSING_MANIFEST.json`
> - `QA_RESULTS.json`
> - `READINESS_GATE.json`
> 
> Code deliverables:
> 
> - Semua modul GEE.
> - Script validasi.
> - Export manager.
> - Dashboard yang membaca output validasi.
> 
> Data deliverables:
> 
> - AOI final.
> - Raster hasil pemrosesan yang berhasil.
> - Tabel spasial-temporal.
> - Metadata.
> - Export manifests.
> 
> Jangan membuat file dummy hanya untuk memenuhi daftar deliverables.
> 
> Jika suatu deliverable belum dapat dihasilkan, tandai `NOT_GENERATED` dan jelaskan penyebabnya.
> 
> # 15. PRESERVATION OF EXISTING PROJECT AND PHASE 1–4.1.1
> 
> Ini adalah instruksi kritis.
> 
> 1. Jangan menghapus file proyek yang sudah ada.
> 2. Jangan mengubah hasil Phase 1–3.
> 3. Jangan mengubah baseline Phase 4.1.
> 4. Jangan mengubah hasil remediation Phase 4.1.1.
> 5. Jangan mengganti canonical weights.
> 6. Jangan mengubah dataset fisheries yang sudah dibekukan.
> 7. Jangan melakukan retraining model lama.
> 8. Jangan menimpa artefak lama.
> 9. Jangan mengubah hasil penelitian Pulau Tinjil atau proyek lain.
> 10. Jangan mengubah struktur database produksi.
> 
> Semua pekerjaan baru harus berada pada direktori:
> 
> `reports/spatial_reconstruction/`
> 
> `gee/spatial_reconstruction/`
> 
> `data/aoi/`
> 
> `data/spatial_reconstruction/`
> 
> Jika file lama perlu direferensikan, gunakan read-only.
> 
> Jika diperlukan perubahan pada file lama, buat salinan atau patch terpisah dan minta persetujuan terlebih dahulu.
> 
> # 16. EXECUTION POLICY
> 
> Kerjakan dalam urutan berikut:
> 
> **STEP 1 — Workspace Audit**
> 
> - Periksa struktur proyek.
> - Identifikasi script GEE sebelumnya.
> - Identifikasi aset, dataset, dan konfigurasi yang tersedia.
> - Periksa dokumentasi Phase 1–4.1.1.
> - Catat file yang tidak boleh diubah.
> 
> **STEP 2 — AOI Acquisition**
> 
> - Akses layanan BIG.
> - Query WPP-RI 573.
> - Ambil geometri.
> - Validasi dan simpan hasil.
> 
> **STEP 3 — Data Feasibility**
> 
> - Audit seluruh koleksi data.
> - Periksa temporal coverage.
> - Periksa resolusi.
> - Periksa unit dan metadata.
> - Susun data feasibility report.
> 
> **STEP 4 — Methodological Reconstruction**
> 
> - Tetapkan desain spasial.
> - Tetapkan desain temporal.
> - Tentukan grid.
> - Tentukan parameter dan metode pengolahan.
> 
> **STEP 5 — GEE Development**
> 
> - Bangun script modular.
> - Gunakan AOI resmi.
> - Siapkan pipeline pengolahan 2015–2025.
> - Buat sistem ekspor.
> 
> **STEP 6 — Controlled Execution**
> 
> - Jalankan pengujian awal.
> - Gunakan subset temporal untuk pengujian teknis.
> - Jangan menjalankan seluruh ekspor besar sebelum pipeline lolos QA.
> - Setelah itu, lakukan pemrosesan penuh jika kapasitas, akses, dan persetujuan tersedia.
> 
> **STEP 7 — Validation**
> 
> - Jalankan seluruh pengujian.
> - Periksa output aktual.
> - Bandingkan statistik dengan sumber pembanding jika tersedia.
> - Catat semua kegagalan dan keterbatasan.
> 
> **STEP 8 — Final Reporting**
> 
> - Buat seluruh deliverables.
> - Buat ringkasan keputusan.
> - Tentukan kesiapan menuju tahap selanjutnya.
> 
> # 17. HUMAN VALIDATION GATES
> 
> Tidak semua tahap boleh dijalankan tanpa persetujuan.
> 
> ### Gate A — AOI Approval
> 
> Sebelum AOI digunakan sebagai master, tampilkan:
> 
> - GeoJSON.
> - Peta poligon.
> - Jumlah fitur.
> - Luas.
> - Geometry validation.
> - Perbandingan sumber.
> 
> Tunggu persetujuan apabila ditemukan perbedaan signifikan atau geometri belum dapat diverifikasi.
> 
> ### Gate B — Data Source Approval
> 
> Tampilkan:
> 
> - Dataset catalog.
> - Resolusi.
> - Temporal coverage.
> - Keterbatasan.
> - Rekomendasi penggunaan.
> 
> Jangan mengganti sumber utama tanpa dokumentasi.
> 
> ### Gate C — Methodology Approval
> 
> Tampilkan:
> 
> - Parameter final.
> - Formula.
> - Grid resolution.
> - Temporal aggregation.
> - Harmonization method.
> - QC design.
> 
> ### Gate D — Full Processing Approval
> 
> Sebelum pemrosesan penuh 132 bulan, tampilkan hasil uji subset dan estimasi kebutuhan komputasi/penyimpanan.
> 
> ### Gate E — Phase Completion
> 
> Setelah semua deliverables selesai, hentikan proses dan minta persetujuan peneliti.
> 
> Jangan masuk ke pelatihan AI Colab atau Phase berikutnya tanpa persetujuan eksplisit.
> 
> # 18. DEFINITION OF DONE
> 
> Tahap rekonstruksi spasial dapat dinyatakan selesai hanya jika:
> 
> 1. AOI resmi WPPNRI 573 berhasil diperoleh.
> 2. Geometri telah divalidasi.
> 3. Data source catalog tersedia.
> 4. Kelengkapan data 2015–2025 telah diperiksa.
> 5. Desain grid dan temporal disetujui.
> 6. Metode oseanografi terdokumentasi.
> 7. Pipeline GEE modular tersedia.
> 8. Data uji berhasil diproses.
> 9. Dataset spasial-temporal berhasil dihasilkan sesuai cakupan yang disetujui.
> 10. QA dan provenance tersedia.
> 11. Keterbatasan ilmiah dijelaskan.
> 12. Tidak ada perubahan pada baseline proyek lama.
> 
> Gunakan status akhir:
> 
> - `PASS`
> - `PASS_WITH_LIMITATIONS`
> - `PARTIAL`
> - `FAIL`
> - `NOT_VERIFIED`
> 
> Jangan menyatakan seluruh proyek PASS jika masih terdapat parameter inti yang belum tersedia.
> 
> # 19. FINAL REPORTING FORMAT
> 
> Pada akhir pekerjaan, berikan laporan eksekutif dengan struktur:
> 
> 1. Ringkasan pekerjaan yang benar-benar dilakukan.
> 2. Status AOI BIG WPPNRI 573.
> 3. Luas dan geometri hasil validasi.
> 4. Status ketersediaan setiap dataset.
> 5. Parameter yang berhasil dan gagal diproses.
> 6. Rentang temporal aktual.
> 7. Resolusi spasial final.
> 8. Jumlah grid valid.
> 9. Jumlah observasi spasial-temporal.
> 10. Statistik missing data.
> 11. Daftar raster dan tabel yang berhasil diekspor.
> 12. Status QA.
> 13. Masalah teknis.
> 14. Keterbatasan ilmiah.
> 15. Daftar deliverables.
> 16. Keputusan readiness.
> 17. Rekomendasi tahapan berikutnya.
> 
> Untuk setiap klaim, sertakan bukti berupa file, log, output GEE, metadata, atau hasil pengujian.
> 
> ---
> 
> # 20. FINAL INSTRUCTION
> 
> Mulai dari **STEP 1 — WORKSPACE AUDIT**, kemudian lanjutkan sesuai urutan.
> 
> Jangan langsung membuka pekerjaan dengan membuat dashboard baru.
> 
> Jangan langsung menjalankan model AI.
> 
> Jangan menggunakan AOI persegi lama.
> 
> Jangan menganggap script lama sebagai metodologi yang sudah benar.
> 
> Jangan mengarang hasil, data, atau status validasi.
> 
> Tujuan utama adalah membangun ulang fondasi analisis spasial SEACAST PRIGI sehingga seluruh hasil nantinya:
> 
> - Menggunakan batas WPPNRI 573 yang benar.
> - Mencakup periode penelitian 2015–2025.
> - Memiliki dasar oseanografi yang dapat dipertanggungjawabkan.
> - Dapat direproduksi di Google Earth Engine.
> - Dapat digunakan sebagai input pemodelan AI di Google Colab.
> - Dapat diintegrasikan ke dashboard melalui Antigravity.
> - Dapat diaudit oleh peneliti lain.
> 
> **KERJAKAN SECARA NYATA, BUKAN SEKADAR MEMBUAT RENCANA.**
> 
> Namun, pertahankan seluruh human validation gates dan hentikan pekerjaan ketika memerlukan persetujuan peneliti.
> 
> Status awal proyek:
> 
> `SPATIAL_RECONSTRUCTION = INITIATED`
> 
> `AOI_MASTER = PENDING_VALIDATION`
> 
> `DATASET_2015_2025 = PENDING_AUDIT`
> 
> `GEE_PIPELINE = PENDING_RECONSTRUCTION`
> 
> `COLAB_MODELING = NOT_AUTHORIZED`
> 
> `PHASE_1_READINESS = PENDING`
> 
> **END OF MASTER EXECUTION PROMPT**

#### Prompt #11 — `2026-11-02 13:36:45 WIB` (Step `971`, Baris Log `972`)

![Bukti Screenshot Prompt #11](prompt_screenshots/prompt_011.png)

> Setelah Antigravity selesai, kirimkan kepada saya minimal tiga hasil pertama:
> - AOI_VALIDATION_REPORT.md
> - DATA_SOURCE_CATALOG.md
> - SPATIAL_ANALYSIS_DESIGN.md

#### Prompt #12 — `2026-11-02 13:44:04 WIB` (Step `988`, Baris Log `989`)

![Bukti Screenshot Prompt #12](prompt_screenshots/prompt_012.png)

> # MASTER EXECUTION PROMPT — SEACAST PRIGI
> ## PHASE 0.3–1.0: SPATIAL VALIDATION, METHODOLOGY REMEDIATION & CONTROLLED RECONSTRUCTION
> 
> **Project:** Sistem Intelijen Geospasial Perikanan Pelagis PPN Prigi  
> **Study Area:** WPPNRI 573  
> **Study Period:** Januari 2015–Desember 2025  
> **Execution Platform:** Google Earth Engine, Google Colab, Google Antigravity  
> **GEE Project:** `seca-513505`  
> **Workspace:** `C:\Users\ThinkPad\.gemini\antigravity\scratch\prigi-pelagis`
> 
> ---
> 
> # 1. ROLE AND EXECUTION MANDATE
> 
> Bertindak sebagai tim multidisiplin yang terdiri atas:
> 
> 1. Senior Geospatial Scientist.
> 2. Physical Oceanographer.
> 3. Marine Remote Sensing Specialist.
> 4. GIS and Spatial Database Engineer.
> 5. Google Earth Engine Engineer.
> 6. Scientific Data Quality Auditor.
> 7. Geospatial AI/ML Research Architect.
> 
> Tugas utama adalah melakukan **independent technical audit, scientific verification, remediation, dan finalisasi desain analisis spasial SEACAST PRIGI** sebelum pemrosesan oseanografi skala penuh dilaksanakan.
> 
> Jangan menganggap seluruh angka, kesimpulan, atau status PASS pada dokumen sebelumnya otomatis benar.
> 
> Semua hasil harus dapat ditelusuri ke:
> - Data sumber.
> - Script pemrosesan.
> - Parameter analisis.
> - Hasil perhitungan aktual.
> - Log eksekusi.
> - Artefak yang dihasilkan.
> 
> **Prinsip utama: Verify first, calculate second, document third, execute after approval.**
> 
> # 2. DOKUMEN INPUT WAJIB
> 
> Gunakan tiga dokumen berikut sebagai input audit:
> 
> 1. `AOI-VAL-01` — AOI Validation Report.
> 2. `DATA SOURCE CATALOG — SEACAST PRIGI`.
> 3. `SPAT-DES-05` — Spatial Analysis Design & Multi-Scale Grid Specification.
> 
> Periksa juga file dan kode yang relevan di workspace, termasuk:
> 
> - `data/aoi/raw/WPP573_BIG_ORIGINAL.geojson`
> - `data/aoi/processed/AOI_WPP573_MASTER.geojson`
> - `data/boundaries/wppnri_573_big.geojson`
> - `data/boundaries/wppnri_573_web.geojson`
> - `gee/js/GEE_INTERACTIVE_DASHBOARD.js`
> - Dokumen hasil Phase 1–4.1.1.
> - Manifest dan metadata sumber data.
> - Script serta konfigurasi pemrosesan spasial terdahulu.
> 
> Jangan mengubah atau menghapus artefak historis.
> 
> # 3. PHASE 0.3 — INDEPENDENT AOI GEOMETRY REVALIDATION
> 
> ## 3.1 Akuisisi dan integritas
> 
> Verifikasi file GeoJSON master secara langsung.
> 
> Lakukan pemeriksaan:
> 
> - File dapat dibaca.
> - Feature count.
> - Geometry type.
> - CRS.
> - Empty geometry.
> - Geometry validity.
> - Ring closure.
> - Polygon component count.
> - Interior ring count.
> - Vertex count.
> - Duplicate geometry.
> - Self-intersection.
> - Invalid rings.
> - Geometry repair requirement.
> 
> Gunakan minimal dua metode atau pustaka independen untuk memverifikasi aspek penting geometri, misalnya Shapely dan GDAL/OGR.
> 
> Jangan melakukan perbaikan geometri secara diam-diam. Jika diperlukan, simpan geometri asli dan hasil perbaikan sebagai dua artefak terpisah.
> 
> ## 3.2 Recalculate spatial metrics
> 
> Hitung ulang dari file geometri aktual:
> 
> 1. Minimum longitude.
> 2. Maximum longitude.
> 3. Minimum latitude.
> 4. Maximum latitude.
> 5. Geodesic area WGS84.
> 6. Equal-area area EPSG:6933.
> 7. Geodesic perimeter.
> 8. Number of polygon components.
> 9. Number of interior rings.
> 10. Geometry bounds.
> 
> Gunakan perhitungan yang benar untuk MultiPolygon dan seluruh komponennya.
> 
> Catat metode, library, versi, CRS, dan parameter perhitungan.
> 
> ## 3.3 Critical discrepancy investigation
> 
> WAJIB selidiki perbedaan berikut:
> 
> | Parameter | AOI Validation Report | SPAT-DES-05 |
> |---|---:|---:|
> | Minimum longitude | 102.577830° BT | 105.132141° BT |
> | Maximum longitude | 126.499579° BT | 129.544498° BT |
> | Minimum latitude | -13.938231° | -13.784534° |
> | Maximum latitude | -6.801796° | -7.300000° |
> 
> Jangan memilih salah satu angka berdasarkan asumsi.
> 
> Identifikasi apakah perbedaan berasal dari:
> - Kesalahan penyalinan.
> - Dataset berbeda.
> - Bounding box lama.
> - Sub-AOI.
> - Kesalahan koordinat.
> - Kesalahan interpretasi tabel.
> - Kesalahan transformasi CRS.
> 
> Gunakan hasil geometri aktual sebagai sumber kebenaran komputasional.
> 
> **Output:**
> - `AOI_REVALIDATION_REPORT.md`
> - `AOI_METRICS_RECALCULATED.json`
> - `AOI_GEOMETRY_QA.json`
> - `AOI_SOURCE_COMPARISON.csv`
> 
> Gate A baru dapat dinyatakan PASS setelah seluruh perbedaan terselesaikan dan sumber geometri dapat ditelusuri.
> 
> # 4. PHASE 0.4 — INDEPENDENT DATA SOURCE AUDIT
> 
> Audit ulang setiap dataset pada Data Source Catalog.
> 
> Jangan hanya menguji apakah collection ID dapat dipanggil. Pastikan data benar-benar sesuai dengan parameter oseanografi yang akan dianalisis.
> 
> ## 4.1 Dataset wajib diperiksa
> 
> ### A. NOAA OISST v2.1
> `NOAA/CDR/OISST/V2_1`
> 
> Parameter:
> - Sea Surface Temperature.
> - Sea Surface Temperature Anomaly.
> 
> Verifikasi:
> - Nama band.
> - Scale dan offset.
> - Satuan.
> - Temporal coverage.
> - Spatial resolution.
> - QC/error band.
> - Missing observations.
> - Kesesuaian untuk klimatologi dan SSTA.
> 
> ### B. MODIS Aqua L3SMI
> `NASA/OCEANDATA/MODIS-Aqua/L3SMI`
> 
> Parameter:
> - Chlorophyll-a.
> - SST jika digunakan sebagai variabel tambahan.
> 
> Verifikasi:
> - Nama band aktual.
> - Kualitas piksel.
> - QA flags.
> - Scale factor.
> - Satuan.
> - Temporal coverage.
> - Ketersediaan data Desember 2025.
> - Missing pixels dan cloud contamination.
> 
> Jangan melakukan gap filling otomatis pada bulan yang tidak memiliki data.
> 
> Jika Desember 2025 tidak tersedia, evaluasi alternatif VIIRS atau sumber lain. Simpan provenance dan sensor identity agar hasil antar-sensor tidak dianggap identik.
> 
> ### C. NOAA CFSv2
> `NOAA/CFSV2/FOR6H_HARMONIZED`
> 
> Parameter:
> - u10.
> - v10.
> 
> Verifikasi:
> - Nama band.
> - Satuan.
> - Interval temporal.
> - Scale.
> - Missing values.
> - Konsistensi waktu.
> - Kesesuaian untuk wind stress dan Ekman transport.
> 
> ### D. ERA5-Land Monthly
> `ECMWF/ERA5_LAND/MONTHLY_AGGR`
> 
> Jangan langsung menggunakan ERA5-Land sebagai sumber angin utama di laut lepas.
> 
> Evaluasi apakah cakupan lautnya memadai.
> 
> Jika tidak memadai, dokumentasikan sebagai sumber meteorologi daratan/pesisir dan jangan memaksakan penggunaannya untuk seluruh WPPNRI 573.
> 
> ### E. HYCOM Velocity
> `HYCOM/sea_water_velocity`
> 
> Verifikasi:
> - Collection ID aktual.
> - Nama band aktual.
> - Faktor skala.
> - Satuan.
> - Kedalaman lapisan yang direpresentasikan.
> - Temporal coverage.
> - Spatial resolution.
> - Missing values.
> - Konsistensi arah komponen arus.
> 
> Jangan menganggap arus permukaan dan arus pada kedalaman tertentu sebagai variabel yang sama.
> 
> ### F. ETOPO1
> `NOAA/NGDC/ETOPO1`
> 
> Verifikasi:
> - Band.
> - Satuan.
> - Vertical reference/datum.
> - Konvensi tanda elevasi dan kedalaman.
> - Resolusi.
> - Kesesuaian untuk slope dan bathymetric screening.
> 
> Jangan menganggap resolusi ETOPO1 cukup untuk memetakan detail batimetri pesisir atau terumbu karang.
> 
> ### G. Copernicus Marine SLA
> 
> Dataset kandidat:
> `SEALEVEL_GLO_PHY_L4_MY_008_047`
> 
> Verifikasi:
> - Product ID.
> - Dataset ID.
> - Nama variabel.
> - Temporal coverage.
> - Resolusi.
> - Satuan.
> - QC flags.
> - Mekanisme akses.
> - Ketersediaan data melalui API.
> 
> Jika tidak tersedia di GEE, dokumentasikan pipeline eksternal melalui Copernicus Marine Toolbox.
> 
> Jangan mengarang collection ID GEE untuk data yang tidak tersedia.
> 
> ## 4.2 Dataset tambahan yang perlu dievaluasi
> 
> Evaluasi kebutuhan:
> - Mixed Layer Depth.
> - Significant Wave Height.
> - Surface wind stress.
> - Geostrophic current.
> - Eddy Kinetic Energy.
> - Sea Level Anomaly.
> 
> Jangan memasukkan seluruh variabel hanya karena tersedia.
> 
> Setiap variabel harus mempunyai justifikasi oseanografi, sumber data, satuan, resolusi, dan kontribusi ilmiah yang jelas.
> 
> ## 4.3 Data Source Audit Matrix
> 
> Buat tabel:
> 
> | Variable | Dataset | Verified ID | Band | Unit | Resolution | Temporal Coverage | QC | Decision |
> |---|---|---|---|---|---|---|---|---|
> 
> Gunakan status:
> - VERIFIED.
> - VERIFIED_WITH_LIMITATIONS.
> - REQUIRES_EXTERNAL_ACCESS.
> - NOT_SUITABLE.
> - UNVERIFIED.
> 
> **Output:**
> - `DATA_SOURCE_INDEPENDENT_AUDIT.md`
> - `DATA_SOURCE_VERIFICATION.csv`
> - `DATA_SOURCE_METADATA.json`
> - `DATA_GAP_ASSESSMENT.md`
> 
> # 5. PHASE 0.5 — GRID ARCHITECTURE RECOMPUTATION
> 
> Lakukan penghitungan ulang grid menggunakan geometri master yang telah lolos Gate A.
> 
> Jangan menggunakan angka estimasi dari SPAT-DES-05 tanpa reproduksi.
> 
> ## 5.1 Alternatif resolusi
> 
> Evaluasi:
> 
> - 0.25°.
> - 0.10°.
> - 0.05°.
> 
> Untuk masing-masing alternatif, hitung:
> 
> 1. Grid origin.
> 2. Jumlah baris.
> 3. Jumlah kolom.
> 4. Total sel.
> 5. Sel yang beririsan dengan AOI.
> 6. Sel interior.
> 7. Sel boundary.
> 8. Sel laut.
> 9. Sel daratan.
> 10. Sel dengan luas laut sangat kecil.
> 11. Total observasi 132 bulan.
> 12. Estimasi ukuran dataset.
> 13. Beban komputasi.
> 14. Dampak resolusi terhadap informasi asli sensor.
> 
> Pastikan jumlah baris dan kolom dihitung berdasarkan grid origin dan snapping yang didefinisikan secara eksplisit.
> 
> ## 5.2 Grid tidak boleh menciptakan informasi baru
> 
> Perhatikan perbedaan resolusi sumber:
> 
> - OISST: sekitar 0.25°.
> - Altimetri SLA: sekitar 0.25°.
> - HYCOM: sekitar 0.08°.
> - CFSv2: sekitar 0.205°.
> - MODIS: sekitar 4.6 km.
> - ETOPO1: sekitar 1 arc-minute.
> 
> Jangan menyimpulkan bahwa grid 0.05° memberikan informasi oseanografi baru dari sumber 0.25°.
> 
> Resampling hanya mengubah representasi spasial, bukan meningkatkan resolusi informasi sumber.
> 
> Bandingkan:
> - Native-resolution analysis.
> - Common-grid analysis.
> - Multi-resolution analysis.
> 
> Rekomendasikan arsitektur berdasarkan kebutuhan ilmiah dan karakteristik sumber data.
> 
> ## 5.3 Nested grid review
> 
> Evaluasi kembali rancangan:
> 
> - Regional WPPNRI 573.
> - Sub-AOI Prigi.
> 
> Sub-AOI Prigi yang tercantum sebelumnya:
> `[111.00, 113.00]°BT × [-10.45, -8.00]°LS`
> 
> Jangan otomatis menerima batas tersebut.
> 
> Periksa:
> - Asal penentuan batas.
> - Kesesuaian dengan tujuan penelitian.
> - Hubungan dengan baseline Phase 4.1.1.
> - Konsistensi dengan domain WPPNRI 573.
> - Jumlah sel sebenarnya.
> 
> **PENTING:** Sub-AOI Prigi merupakan domain analisis regional/lokal. Jangan menyebutnya wilayah operasional penangkapan yang telah terverifikasi tanpa data koordinat aktivitas penangkapan.
> 
> Baseline Phase 4.1.1 merupakan hasil screening/model terdahulu, bukan bukti koordinat fishing ground aktual.
> 
> **Output:**
> - `GRID_RECOMPUTATION_REPORT.md`
> - `GRID_METRICS.csv`
> - `GRID_ARCHITECTURE_COMPARISON.json`
> - `GRID_DESIGN_RECOMMENDATION.md`
> 
> # 6. PHASE 0.6 — BOUNDARY AND LAND-SEA CELL TREATMENT
> 
> Perbaiki metodologi perlakuan sel batas.
> 
> Setiap grid harus mempunyai atribut:
> 
> - `grid_id`
> - `longitude`
> - `latitude`
> - `cell_type`
> - `aoi_intersection_fraction`
> - `ocean_fraction`
> - `land_fraction`
> - `ocean_area_km2`
> - `cell_area_km2`
> - `is_ocean`
> - `valid_for_analysis`
> 
> Bedakan secara tegas:
> 
> **AOI intersection fraction** adalah proporsi luas sel yang berada di dalam poligon WPP.
> 
> **Ocean fraction** adalah proporsi luas sel yang berupa perairan.
> 
> Keduanya bukan atribut yang sama.
> 
> Gunakan perhitungan area pada equal-area CRS atau metode geodesik yang benar.
> 
> Jangan menggunakan centroid sebagai satu-satunya penentu apakah suatu sel merupakan sel laut.
> 
> Evaluasi minimal:
> - Sel interior.
> - Sel boundary.
> - Sel pantai.
> - Sel pulau kecil.
> - Sel laut terbuka.
> - Sel dengan ocean fraction rendah.
> 
> Gunakan ETOPO1 sebagai referensi topografi regional, bukan sebagai garis pantai beresolusi tinggi.
> 
> Tetapkan threshold kelayakan sel berdasarkan justifikasi metodologis dan lakukan sensitivity analysis.
> 
> **Output:**
> - `BOUNDARY_CELL_PROTOCOL.md`
> - `GRID_CELL_SCHEMA.json`
> - `LAND_SEA_MASK_QA.md`
> 
> # 7. PHASE 0.7 — SCIENTIFIC REVIEW OF OCEANOGRAPHIC INDICATORS
> 
> Finalisasi metode untuk variabel turunan.
> 
> ## 7.1 SST anomaly
> 
> Definisikan baseline klimatologi secara eksplisit.
> 
> Pastikan perbandingan bulanan menggunakan bulan kalender yang sama.
> 
> Dokumentasikan:
> - Baseline period.
> - Formula.
> - Missing values.
> - Anomaly interpretation.
> 
> ## 7.2 Thermal front
> 
> Hitung gradien SST dalam satuan °C/km.
> 
> Jangan menggunakan pembagi tetap tanpa mempertimbangkan ukuran piksel dan lintang.
> 
> Gunakan jarak geodesik atau transformasi metrik yang sesuai.
> 
> ## 7.3 Current velocity
> 
> Hitung:
> 
> `current_speed = sqrt(u² + v²)`
> 
> Pastikan kedua komponen menggunakan satuan dan kedalaman yang konsisten.
> 
> ## 7.4 Wind stress
> 
> Gunakan formulasi wind stress yang dapat dipertanggungjawabkan secara fisik.
> 
> Dokumentasikan:
> - Air density.
> - Drag coefficient.
> - Wind speed.
> - Formula.
> - Unit.
> 
> ## 7.5 Ekman transport
> 
> Verifikasi:
> - Wind stress components.
> - Coriolis parameter.
> - Seawater density.
> - Hemispheric sign convention.
> - Coordinate orientation.
> - Unit conversion.
> 
> Perlakukan wilayah dekat ekuator secara khusus karena parameter Coriolis mendekati nol.
> 
> Jangan menghasilkan nilai Ekman yang tidak stabil tanpa mekanisme masking atau metode alternatif yang dijustifikasi.
> 
> ## 7.6 Eddy Kinetic Energy
> 
> Gunakan anomali komponen arus geostrofik yang sesuai.
> 
> Dokumentasikan temporal filtering dan formula.
> 
> ## 7.7 Bathymetric slope
> 
> Hitung berdasarkan jarak spasial aktual.
> 
> Jangan menggunakan slope dari koordinat derajat tanpa koreksi geometri.
> 
> **Output:**
> - `OCEANOGRAPHIC_INDICATOR_METHODS.md`
> - `DERIVED_VARIABLE_FORMULAS.json`
> - `SCIENTIFIC_METHOD_REVIEW.md`
> 
> # 8. PHASE 1.0 — FINAL SPATIAL ANALYSIS DESIGN
> 
> Setelah seluruh audit selesai, susun rancangan final.
> 
> ## 8.1 Domain
> 
> - Full WPPNRI 573.
> - Official BIG polygon as computational boundary.
> - Sub-AOI Prigi sebagai domain tambahan jika disetujui.
> 
> ## 8.2 Temporal scope
> 
> Januari 2015 sampai Desember 2025.
> 
> Total:
> - 11 tahun.
> - 132 bulan.
> - 12 bulan per tahun.
> 
> Pastikan kalender lengkap.
> 
> Jangan menghapus bulan karena data hilang.
> 
> ## 8.3 Core variables
> 
> Prioritaskan:
> - SST.
> - SSTA.
> - Chlorophyll-a.
> - Surface current u/v.
> - Current speed.
> - Wind u/v.
> - Wind stress.
> - Thermal gradient.
> - SLA/SSHA jika sumber terverifikasi.
> - Bathymetry.
> - Bathymetric slope.
> 
> Variabel tambahan harus melewati scientific review.
> 
> ## 8.4 Data integration
> 
> Rancang dataset dengan primary key:
> 
> `grid_id + year + month`
> 
> Tambahkan:
> - Dataset source.
> - Sensor/platform.
> - Temporal coverage.
> - Valid pixel count.
> - Missing pixel fraction.
> - QC status.
> - Resampling method.
> - Processing version.
> 
> Bedakan:
> - Zero.
> - Missing.
> - Masked.
> - Invalid.
> - Estimated.
> - Not available.
> 
> Jangan mengganti missing value dengan nol.
> 
> ## 8.5 Spatial outputs
> 
> Rancang:
> - WPP master boundary.
> - Regional grid.
> - Sub-AOI grid jika disetujui.
> - Monthly environmental raster.
> - Seasonal composite.
> - Annual composite.
> - Environmental indicator maps.
> - Spatial statistics.
> - Grid-month data table.
> - Data quality maps.
> 
> # 9. PHASE 1.0 — CONTROLLED GEE IMPLEMENTATION PLAN
> 
> Setelah desain final siap, buat arsitektur kode modular.
> 
> Struktur yang direkomendasikan:
> 
> `gee/spatial_reconstruction/`
> 
> - `00_config.js`
> - `01_aoi_loader.js`
> - `02_grid_generator.js`
> - `03_oisst_processing.js`
> - `04_modis_chlorophyll_processing.js`
> - `05_wind_processing.js`
> - `06_current_processing.js`
> - `07_sla_processing.js`
> - `08_bathymetry_processing.js`
> - `09_derived_indicators.js`
> - `10_temporal_compositing.js`
> - `11_grid_statistics.js`
> - `12_quality_control.js`
> - `13_export_manager.js`
> - `14_validation.js`
> - `main.js`
> 
> Setiap modul harus:
> - Memiliki input yang jelas.
> - Memiliki output yang jelas.
> - Mempunyai dokumentasi.
> - Menggunakan konfigurasi terpusat.
> - Mempunyai validasi.
> - Mencatat sumber dan parameter pemrosesan.
> 
> Jangan menggabungkan seluruh logika ke dalam satu script besar.
> 
> Jangan menjalankan export skala penuh sebelum seluruh pengujian skala kecil berhasil.
> 
> # 10. TESTING REQUIREMENTS
> 
> Lakukan pengujian bertahap:
> 
> ### Test A — AOI
> - Master polygon dapat dimuat.
> - CRS benar.
> - Geometry valid.
> - Clipping tepat mengikuti polygon.
> 
> ### Test B — Grid
> - Grid tidak bergeser.
> - Tidak ada duplicate grid ID.
> - Sel di luar AOI tidak masuk.
> - Fraksi luas valid.
> - Land-sea classification dapat ditelusuri.
> 
> ### Test C — Dataset
> - Collection ID benar.
> - Band tersedia.
> - Unit benar.
> - Scale factor benar.
> - Temporal coverage teruji.
> - Missing values terdeteksi.
> 
> ### Test D — Monthly calendar
> - Seluruh 132 bulan terdaftar.
> - Tidak ada duplicate `grid_id + year + month`.
> - Bulan tanpa data tetap tercatat.
> 
> ### Test E — Physical indicators
> - Formula benar.
> - Unit konsisten.
> - Tidak ada pembagi spasial tetap yang tidak dijustifikasi.
> - Tidak ada nilai tak hingga atau anomali numerik yang tidak ditangani.
> 
> ### Test F — Export
> - CRS benar.
> - Geometry benar.
> - Schema konsisten.
> - File dapat dibaca kembali.
> - Manifest dan checksum dibuat.
> 
> # 11. SCIENTIFIC GOVERNANCE — NON-NEGOTIABLE RULES
> 
> 1. Data tangkapan bulanan PPN Prigi bukan koordinat lokasi penangkapan.
> 2. Jangan mengarang fishing points.
> 3. Habitat suitability bukan actual fishing ground.
> 4. Environmental potential zones bukan bukti keberadaan ikan.
> 5. Chl-a bukan bukti langsung keberadaan mangsa.
> 6. SST, arus, front, dan eddy tidak membuktikan keberadaan spesies.
> 7. AIS/VBD bukan bukti langsung tangkapan spesies tertentu.
> 8. Jangan menyebut nursery atau spawning ground tanpa bukti biologis.
> 9. Jangan menyatakan hubungan korelasi sebagai hubungan sebab-akibat.
> 10. Jangan menggunakan label sintetis dari prediktor yang sama untuk mengklaim akurasi biologis model.
> 11. Jangan menjalankan model spesifik spesies sebelum data occurrence independen tersedia.
> 12. Jangan mengubah baseline Phase 4.1.1 tanpa persetujuan.
> 13. Jangan menghapus atau menimpa artefak historis.
> 
> # 12. REQUIRED DELIVERABLES
> 
> Simpan seluruh hasil di:
> 
> `reports/spatial_reconstruction/`
> 
> Struktur:
> 
> - `phase_0_3/AOI_REVALIDATION_REPORT.md`
> - `phase_0_3/AOI_METRICS_RECALCULATED.json`
> - `phase_0_3/AOI_GEOMETRY_QA.json`
> - `phase_0_4/DATA_SOURCE_INDEPENDENT_AUDIT.md`
> - `phase_0_4/DATA_SOURCE_VERIFICATION.csv`
> - `phase_0_4/DATA_SOURCE_METADATA.json`
> - `phase_0_4/DATA_GAP_ASSESSMENT.md`
> - `phase_0_5/GRID_RECOMPUTATION_REPORT.md`
> - `phase_0_5/GRID_METRICS.csv`
> - `phase_0_5/GRID_ARCHITECTURE_COMPARISON.json`
> - `phase_0_6/BOUNDARY_CELL_PROTOCOL.md`
> - `phase_0_6/GRID_CELL_SCHEMA.json`
> - `phase_0_7/OCEANOGRAPHIC_INDICATOR_METHODS.md`
> - `phase_1_0/FINAL_SPATIAL_ANALYSIS_DESIGN.md`
> - `phase_1_0/FINAL_SPATIAL_ANALYSIS_DESIGN.json`
> - `phase_1_0/EXECUTION_READINESS_REPORT.md`
> 
> Buat juga:
> - `MASTER_VALIDATION_MATRIX.csv`
> - `EXECUTION_LOG.md`
> - `ARTIFACT_MANIFEST.json`
> - `SHA256SUMS.txt`
> 
> # 13. EXECUTION GATES
> 
> **Gate A — AOI Approval**
> 
> Tidak boleh dinyatakan PASS sebelum geometri dan seluruh metrik spasial direproduksi serta discrepancy diselesaikan.
> 
> **Gate B — Data Source Approval**
> 
> Tidak boleh dinyatakan PASS sebelum collection, band, unit, temporal coverage, dan kualitas data diverifikasi.
> 
> **Gate C — Spatial Methodology Approval**
> 
> Tidak boleh dinyatakan PASS sebelum grid, boundary treatment, dan metode indikator oseanografi diselesaikan.
> 
> **Gate D — GEE Prototype Approval**
> 
> Hanya setelah Gate A, B, dan C disetujui, boleh melakukan pilot processing terbatas.
> 
> **Gate E — Full Processing Approval**
> 
> Pemrosesan seluruh domain dan seluruh periode hanya boleh dilaksanakan setelah pilot processing lolos QA dan memperoleh persetujuan manusia.
> 
> # 14. EXECUTION INSTRUCTIONS
> 
> Mulai dengan:
> 
> **STEP 1 — WORKSPACE AND ARTIFACT AUDIT**
> 
> Kemudian jalankan Phase 0.3 sampai Phase 1.0 secara berurutan.
> 
> Jangan berhenti hanya dengan memberikan rencana. Lakukan perhitungan aktual dan buat artefak yang dapat diverifikasi.
> 
> Namun, jangan menjalankan full-scale GEE processing dan jangan memulai training AI/ML.
> 
> Jika suatu sumber data tidak dapat diverifikasi, tandai sebagai UNVERIFIED. Jangan mengganti bukti yang tidak tersedia dengan asumsi.
> 
> Jika ada kesalahan pada dokumen lama, buat correction log. Jangan mengubah file historis secara langsung.
> 
> # 15. FINAL STOP CONDITION
> 
> Setelah seluruh deliverable Phase 0.3–1.0 selesai:
> 
> 1. Tampilkan ringkasan hasil aktual.
> 2. Tampilkan discrepancy yang ditemukan dan penyelesaiannya.
> 3. Tampilkan seluruh status Gate A–C.
> 4. Tampilkan rekomendasi resolusi grid beserta dasar perhitungannya.
> 5. Tampilkan sumber data yang lolos dan tidak lolos.
> 6. Tampilkan daftar artefak yang benar-benar dihasilkan.
> 7. Tampilkan bukti pengujian.
> 8. Nyatakan apakah desain siap untuk pilot GEE.
> 
> **HENTIKAN EKSEKUSI DAN TUNGGU PERSETUJUAN SAYA SEBELUM MEMULAI GATE D, GATE E, ATAU FULL-SCALE PROCESSING.**
> 
> Jangan menganggap rekomendasi internal sebagai persetujuan pengguna.
> 
> ---
> 
> **FINAL OBJECTIVE:**
> 
> Menghasilkan desain analisis spasial SEACAST PRIGI yang secara geometris valid, secara oseanografis dapat dipertanggungjawabkan, konsisten secara temporal, dapat direproduksi, dan siap diuji melalui pilot GEE tanpa mengorbankan integritas ilmiah Phase 1–4.1.1.

#### Prompt #13 — `2026-11-02 13:50:26 WIB` (Step `1014`, Baris Log `1014`)

![Bukti Screenshot Prompt #13](prompt_screenshots/prompt_013.png)

> lanjutkan

#### Prompt #14 — `2026-11-02 14:19:30 WIB` (Step `1409`, Baris Log `1409`)

![Bukti Screenshot Prompt #14](prompt_screenshots/prompt_014.png)

> Setelah Antigravity selesai, kirimkan kembali:
> - AOI_REVALIDATION_REPORT.md
> - DATA_SOURCE_INDEPENDENT_AUDIT.md
> - GRID_RECOMPUTATION_REPORT.md
> - FINAL_SPATIAL_ANALYSIS_DESIGN.md
> - EXECUTION_READINESS_REPORT.md
> Saya akan memeriksa apakah Gate A, B, dan C benar-benar layak disetujui sebelum kita mengizinkan pilot GEE.

#### Prompt #15 — `2026-11-02 14:29:42 WIB` (Step `1425`, Baris Log `1425`)

![Bukti Screenshot Prompt #15](prompt_screenshots/prompt_015.png)

> # MASTER EXECUTION PROMPT
> # PHASE 1.0-R — SCIENTIFIC REMEDIATION & GATE REASSESSMENT
> ## SEACAST PRIGI — Sistem Intelijen Geospasial Perikanan Pelagis PPN Prigi
> ### WPPNRI 573 | Study Period 2015–2025
> 
> ---
> 
> # 0. EXECUTION AUTHORITY & NON-NEGOTIABLE CONTROL
> 
> Anda bertindak sebagai **Senior Geospatial Engineer, Physical Oceanography Analyst, Remote Sensing Scientist, Data Quality Auditor, dan Scientific Software Architect** untuk proyek SEACAST PRIGI.
> 
> Workspace:
> 
> `C:\Users\ThinkPad\.gemini\antigravity\scratch\prigi-pelagis`
> 
> Platform:
> - Google Earth Engine: Spatial and Oceanographic Processing.
> - Google Colab: Data Science and AI/ML.
> - Google Antigravity: Orchestration, automation, integration, and quality assurance.
> 
> Periode penelitian:
> - Januari 2015–Desember 2025.
> - Total 132 bulan kalender.
> - Domain regional: WPPNRI 573.
> - Sub-AOI lokal: wilayah analisis regional terkait PPN Prigi.
> 
> ## 0.1 Tujuan utama
> 
> Laksanakan remediasi menyeluruh terhadap temuan audit Phase 0.3–1.0 sebelum memberikan keputusan final terhadap Gate A, Gate B, dan Gate C.
> 
> Fokus utama:
> 
> 1. Validasi otoritas dan provenance AOI.
> 2. Investigasi dan remediasi outlier CFSv2.
> 3. Evaluasi kesenjangan temporal dan harmonisasi MODIS–GCOM-C.
> 4. Evaluasi kesinambungan temporal HYCOM–CMEMS.
> 5. Rekalkulasi luas dan klasifikasi sel grid.
> 6. Finalisasi metodologi fisik oseanografi.
> 7. Perbaikan arsitektur validasi dan skema data.
> 8. Reassessment kesiapan eksekusi.
> 
> ## 0.2 Larangan mutlak
> 
> **JANGAN:**
> - Menjalankan Pilot GEE 12 bulan.
> - Menjalankan Full Batch 132 bulan.
> - Menjalankan ekspor massal raster atau tabel.
> - Melatih model AI/ML.
> - Menghasilkan prediksi habitat spesifik spesies.
> - Mengubah baseline historis Phase 1–4.1.1.
> - Mengubah bobot model, data perikanan, atau konfigurasi historis yang sudah dibekukan.
> - Mengganti file master AOI tanpa persetujuan.
> - Menghapus file, data, skrip, atau hasil audit sebelumnya.
> - Mengubah data yang tidak valid menjadi data valid tanpa metode yang dapat dipertanggungjawabkan.
> - Menyatakan PASS tanpa bukti eksekusi aktual.
> 
> Anda diperbolehkan membuat skrip validasi, menjalankan perhitungan audit lokal yang diperlukan, menguji metadata dan sampel data terbatas, serta memperbaiki dokumen desain.
> 
> Jika pengujian memerlukan pemrosesan GEE berskala besar, hentikan dan dokumentasikan kebutuhan tersebut. Jangan mengeksekusinya.
> 
> ## 0.3 Prinsip pelaksanaan
> 
> - Audit terlebih dahulu, modifikasi setelah akar masalah diketahui.
> - Jangan menyembunyikan ketidakpastian.
> - Jangan membuat data sintetis seolah-olah data observasi.
> - Jangan mengasumsikan dua produk berbeda dapat digabungkan tanpa harmonisasi.
> - Setiap perubahan harus mempunyai before-after comparison.
> - Semua hasil harus reproducible.
> - Jika bukti tidak tersedia, berikan status `NOT_VERIFIED`, bukan PASS.
> 
> ---
> 
> # 1. PHASE R-01 — AOI FINAL PROVENANCE & AUTHORITY AUDIT
> 
> ## Tujuan
> 
> Memastikan bahwa AOI WPPNRI 573 yang digunakan memiliki provenance jelas, geometri konsisten, dan status otoritas sumber yang tidak dilebih-lebihkan.
> 
> Gunakan kandidat master:
> 
> `data/aoi/processed/AOI_WPP573_MASTER.geojson`
> 
> Sumber awal:
> 
> BIG REST MapServer Layer 21:
> 
> `https://kspservices.big.go.id/satupeta/rest/services/PUBLIK/SUMBER_DAYA_ALAM_DAN_LINGKUNGAN/MapServer/21`
> 
> Kandidat fitur:
> 
> `namobj = 'WPP-RI 573'`
> 
> Bounding box hasil laporan sebelumnya:
> 
> `[102.577830, -13.938231, 126.499579, -6.801796]`
> 
> Luas geodesik yang dilaporkan:
> 
> `933750.90 km2`
> 
> Luas EPSG:6933:
> 
> `933749.49 km2`
> 
> ## Pekerjaan wajib
> 
> ### R1.1 Provenance
> 
> Periksa:
> - File raw asli BIG.
> - File master AOI.
> - File simplified untuk GEE.
> - File preview atau web geometry.
> - Metadata sumber.
> - Waktu pengunduhan.
> - URL REST yang digunakan.
> - Parameter query.
> - CRS.
> - Feature count.
> - Hash SHA-256 setiap file.
> 
> Jangan menganggap file-file tersebut identik hanya karena nama atau luasnya sama.
> 
> ### R1.2 Geometri
> 
> Verifikasi:
> - Feature count.
> - Geometry type.
> - Number of components.
> - Number of interior rings.
> - Vertex count.
> - Ring closure.
> - Empty geometries.
> - Self-intersection.
> - Topological validity.
> - Geometry equality antara raw dan master.
> - Perbedaan geometri hasil simplifikasi.
> 
> ### R1.3 Otoritas batas
> 
> Cari dan dokumentasikan referensi resmi KKP atau regulasi yang mendukung penetapan WPPNRI 573.
> 
> Pisahkan tiga status:
> 
> 1. `SOURCE_GEOMETRY_VALID`: geometri sumber valid secara komputasional.
> 2. `GOVERNMENT_SOURCE_VERIFIED`: provenance sumber pemerintah terverifikasi.
> 3. `LEGAL_BOUNDARY_RECONCILED`: konsistensi dengan referensi regulasi atau batas resmi KKP telah diperiksa.
> 
> Jangan menyatakan status ketiga PASS hanya berdasarkan BIG REST Layer.
> 
> ### R1.4 Rekonsiliasi luas historis
> 
> Telusuri asal angka historis:
> 
> `1,423,238 km2`
> 
> Bandingkan dengan:
> 
> `933,750.90 km2`
> 
> Periksa apakah angka historis merupakan:
> - Versi geometri berbeda.
> - Wilayah agregasi lain.
> - Luas bounding box.
> - Kesalahan proyeksi.
> - Kesalahan penghitungan.
> - Kesalahan pencatatan.
> 
> Jika sumber angka tidak ditemukan, nyatakan `HISTORICAL_AREA_UNRESOLVED`.
> 
> ## Deliverable
> 
> `reports/phase_1_0_R/AOI_FINAL_PROVENANCE_AND_AUTHORITY.md`
> 
> `reports/phase_1_0_R/AOI_GEOMETRY_QA.json`
> 
> `reports/phase_1_0_R/AOI_FILE_HASH_MANIFEST.json`
> 
> ---
> 
> # 2. PHASE R-02 — CFSv2 OUTLIER FORENSIC REMEDIATION
> 
> ## Tujuan
> 
> Menyelesaikan anomali ekstrem pada dataset:
> 
> `NOAA/CFSV2/FOR6H_HARMONIZED`
> 
> Temuan sebelumnya:
> 
> - U maximum: 465.26 m/s.
> - V maximum: 458.27 m/s.
> - Minimum U: -23.28 m/s.
> - Minimum V: -29.85 m/s.
> 
> Nilai tersebut tidak boleh langsung dipotong menjadi ±35 m/s tanpa investigasi.
> 
> ## Pekerjaan wajib
> 
> ### R2.1 Band and metadata audit
> 
> Verifikasi:
> - Nama band sebenarnya.
> - Unit.
> - Faktor skala.
> - Offset.
> - Data type.
> - Fill value.
> - Mask.
> - Metadata sumber.
> - Definisi variabel.
> - Resolusi spasial.
> - Resolusi temporal.
> 
> Pastikan apakah nilai ekstrem disebabkan oleh:
> - Fill value.
> - Kesalahan scaling.
> - Data type conversion.
> - Artefak ingest.
> - Anomali numerik.
> - Kesalahan ekstraksi.
> - Masalah pada sumber data.
> 
> Jangan menebak penyebab.
> 
> ### R2.2 Outlier forensic sampling
> 
> Ekstrak sampel lokasi dan waktu nilai ekstrem.
> 
> Untuk setiap outlier, simpan:
> 
> - Timestamp.
> - Longitude.
> - Latitude.
> - U value.
> - V value.
> - Wind speed.
> - Raw pixel value.
> - Scaled pixel value.
> - Mask status.
> - Metadata relevan.
> 
> Bandingkan dengan piksel tetangga dan frame sebelum/sesudahnya.
> 
> Periksa apakah outlier terjadi secara terisolasi atau berkelompok.
> 
> ### R2.3 Validity classification
> 
> Buat tiga kelas:
> 
> - `VALID_PHYSICAL`
> - `SUSPECT_REVIEW`
> - `INVALID_ARTIFACT`
> 
> Batas ±35 m/s boleh digunakan sebagai flag pemeriksaan, tetapi tidak boleh otomatis menggantikan nilai dengan ±35 m/s.
> 
> Nilai yang terbukti tidak valid harus:
> - Dimasking.
> - Dicatat sebagai missing.
> - Disimpan jumlah dan lokasinya.
> - Tidak dimasukkan dalam wind stress dan Ekman calculation.
> 
> Jangan menginterpolasi data sebelum penyebab invaliditas diketahui.
> 
> ### R2.4 Missing-data treatment
> 
> Jika interpolasi diperlukan, evaluasi:
> - Temporal gap.
> - Spatial gap.
> - Durasi maksimum gap.
> - Kondisi meteorologi saat gap.
> - Metode interpolasi.
> - Ketidakpastian hasil.
> 
> Jangan mengisi gap besar atau anomali ekstrem dengan interpolasi sederhana.
> 
> ### R2.5 Temporal completeness
> 
> Periode 2015–2025 mencakup 4.018 hari kalender.
> 
> Untuk data enam-jam, hitung ekspektasi empat frame per hari:
> 
> `4018 × 4 = 16072 expected frames`
> 
> Bandingkan dengan jumlah aktual yang dilaporkan:
> 
> `16061 frames`
> 
> Identifikasi 11 frame yang tidak tersedia jika angka tersebut benar.
> 
> Buat kalender QA yang menunjukkan:
> - Expected frames.
> - Available frames.
> - Missing frames.
> - Duplicate timestamps.
> - Monthly completeness.
> - Spatial valid fraction.
> 
> ## Deliverable
> 
> `reports/phase_1_0_R/CFSV2_OUTLIER_FORENSIC_REMEDIATION.md`
> 
> `reports/phase_1_0_R/CFSV2_OUTLIER_SAMPLES.csv`
> 
> `reports/phase_1_0_R/CFSV2_TEMPORAL_COMPLETENESS.csv`
> 
> `reports/phase_1_0_R/CFSV2_QA_RULES.json`
> 
> `reports/phase_1_0_R/CFSV2_REMEDIATION_TESTS.json`
> 
> ---
> 
> # 3. PHASE R-03 — MODIS–GCOM-C CROSS-SENSOR HARMONIZATION
> 
> ## Tujuan
> 
> Menyelesaikan masalah tiga bulan kosong pada MODIS-Aqua L3SMI:
> 
> - 2021-07.
> - 2021-11.
> - 2025-12.
> 
> Koleksi utama:
> 
> `NASA/OCEANDATA/MODIS-Aqua/L3SMI`
> 
> Kandidat fallback:
> 
> `JAXA/GCOM-C/L3/OCEAN/CHLA/V3`
> 
> ## Pekerjaan wajib
> 
> ### R3.1 MODIS metadata validation
> 
> Periksa:
> - Nama band klorofil-a.
> - Unit.
> - Faktor skala.
> - QA flag.
> - Quality level.
> - Mask.
> - Resolusi native.
> - Temporal coverage.
> - Valid pixel fraction.
> 
> Jangan menggunakan nama QA atau band yang tidak benar-benar tersedia.
> 
> ### R3.2 Monthly completeness
> 
> Bangun kalender 132 bulan.
> 
> Untuk setiap bulan, catat:
> 
> - Number of source images.
> - Valid pixel fraction.
> - Mean valid observation count.
> - Median valid observation count.
> - Spatial coverage.
> - Missing status.
> 
> Bedakan:
> - No image.
> - Image available but all masked.
> - Partial coverage.
> - Valid monthly composite.
> 
> ### R3.3 GCOM-C metadata validation
> 
> Verifikasi secara langsung:
> - Dataset ID.
> - Product name.
> - Band.
> - Unit.
> - Scaling.
> - Quality flags.
> - Native spatial resolution.
> - Temporal coverage.
> - Missing months.
> - Valid pixel fraction.
> 
> Jangan menyatakan GCOM-C sebagai pengganti MODIS sebelum seluruh informasi tersebut terverifikasi.
> 
> ### R3.4 Cross-sensor comparison
> 
> Cari periode overlap MODIS–GCOM-C.
> 
> Bandingkan keduanya pada lokasi dan periode yang sama.
> 
> Minimal evaluasi:
> - Sample count.
> - Mean bias.
> - Median bias.
> - MAE.
> - RMSE.
> - Pearson correlation.
> - Spearman correlation.
> - Distribution comparison.
> - Spatial difference map pada sampel yang terbatas.
> 
> Lakukan perbandingan pada data yang telah disaring menggunakan QA masing-masing produk.
> 
> Jika distribusi berbeda secara sistematis, evaluasi kemungkinan:
> - Perbedaan algoritma retrieval.
> - Perbedaan resolusi.
> - Perbedaan karakteristik sensor.
> - Pengaruh awan dan aerosol.
> - Perbedaan komposit temporal.
> 
> Jangan memaksakan konversi atau koreksi bias jika tidak didukung data.
> 
> ### R3.5 Monthly composite methodology
> 
> Bandingkan:
> - Arithmetic mean.
> - Median.
> - Log-transformed mean.
> 
> Untuk log-mean, definisikan dengan jelas:
> 
> `mean(log(chlor_a))`
> 
> dan transformasi balik yang digunakan jika hasil akan dikembalikan ke satuan asli.
> 
> Jangan menyamakan geometric mean dengan arithmetic mean.
> 
> Jelaskan perlakuan nilai nol, negatif, dan nilai yang tidak valid.
> 
> ### R3.6 Keputusan fallback
> 
> Tetapkan status per bulan:
> 
> - `MODIS_PRIMARY`
> - `GCOMC_FALLBACK_VALIDATED`
> - `PARTIAL_COVERAGE`
> - `MISSING_UNRESOLVED`
> 
> Jangan mengisi Desember 2025 hanya karena GCOM-C tersedia dalam katalog. Bulan tersebut harus benar-benar diverifikasi.
> 
> Jika harmonisasi tidak lolos, pertahankan missing data dan jelaskan konsekuensinya.
> 
> ## Deliverable
> 
> `reports/phase_1_0_R/MODIS_GCOMC_CROSS_SENSOR_HARMONIZATION.md`
> 
> `reports/phase_1_0_R/MODIS_MONTHLY_COVERAGE_132.csv`
> 
> `reports/phase_1_0_R/GCOMC_MONTHLY_COVERAGE_132.csv`
> 
> `reports/phase_1_0_R/CROSS_SENSOR_VALIDATION_METRICS.csv`
> 
> `reports/phase_1_0_R/CHL_A_FALLBACK_DECISION.json`
> 
> ---
> 
> # 4. PHASE R-04 — HYCOM–CMEMS TEMPORAL CONTINUITY DECISION
> 
> ## Tujuan
> 
> Menyelesaikan kesenjangan temporal HYCOM.
> 
> Koleksi yang dilaporkan:
> 
> `HYCOM/sea_water_velocity`
> 
> Rentang terakhir yang dilaporkan:
> 
> `2024-09-05`
> 
> Kandidat CMEMS:
> 
> `cmems_mod_glo_phy_anfc_0.083deg_P1D-m`
> 
> ## Pekerjaan wajib
> 
> ### R4.1 HYCOM verification
> 
> Verifikasi:
> - Dataset ID.
> - Band u dan v.
> - Units.
> - Scaling.
> - Depth dimension.
> - Vertical coordinate.
> - Timestamp.
> - Temporal coverage.
> - Missing frames.
> - Spatial valid fraction.
> 
> Pastikan apakah data yang digunakan adalah:
> - Surface velocity.
> - Velocity pada kedalaman tertentu.
> - Depth-averaged velocity.
> - Barotropic velocity.
> 
> Jangan menyebut surface velocity jika data yang digunakan bukan komponen permukaan.
> 
> ### R4.2 Periode temporal
> 
> Audit kalender bulanan:
> 
> - Januari 2015–Agustus 2024.
> - September 2024.
> - Oktober 2024–Desember 2025.
> 
> September 2024 harus diperiksa sebagai bulan parsial.
> 
> Jangan langsung menganggap bulan tersebut lengkap atau kosong.
> 
> ### R4.3 CMEMS verification
> 
> Verifikasi produk CMEMS yang diusulkan:
> - Exact product ID.
> - Dataset ID.
> - Product type.
> - Analysis atau forecast.
> - Temporal coverage.
> - Depth.
> - Resolution.
> - Variables.
> - Units.
> - Access method.
> - Download limitations.
> - Version.
> - Update cycle.
> 
> Pastikan produk tersebut benar-benar mencakup periode yang diperlukan dan dapat diperoleh secara reproducible.
> 
> ### R4.4 HYCOM–CMEMS comparability
> 
> Pada periode overlap, bandingkan:
> - u velocity.
> - v velocity.
> - Current speed.
> - Current direction.
> - Mean bias.
> - RMSE.
> - Correlation.
> - Spatial distribution.
> - Depth compatibility.
> - Temporal aggregation.
> 
> Jangan menggabungkan dua produk hanya karena keduanya memiliki band u dan v.
> 
> ### R4.5 Pilihan arsitektur
> 
> Evaluasi tiga pilihan:
> 
> **Option A — Single-product continuity**
> 
> Menggunakan satu produk arus yang dapat mendukung keseluruhan 2015–2025.
> 
> **Option B — HYCOM with missing continuation**
> 
> Menggunakan HYCOM untuk periode yang tersedia, lalu menandai periode selanjutnya sebagai missing.
> 
> **Option C — HYCOM plus harmonized CMEMS**
> 
> Menggabungkan keduanya hanya jika kesetaraan definisi, kedalaman, satuan, resolusi, dan karakteristik temporal telah diuji.
> 
> Klimatologi HYCOM tidak boleh dianggap sebagai pengganti observasi arus aktual.
> 
> Jika digunakan, simpan sebagai variabel klimatologis terpisah.
> 
> Berikan rekomendasi ilmiah berdasarkan bukti, bukan berdasarkan kemudahan teknis.
> 
> ## Deliverable
> 
> `reports/phase_1_0_R/HYCOM_CMEMS_TEMPORAL_CONTINUITY_DECISION.md`
> 
> `reports/phase_1_0_R/HYCOM_MONTHLY_COVERAGE_132.csv`
> 
> `reports/phase_1_0_R/CMEMS_PRODUCT_METADATA.json`
> 
> `reports/phase_1_0_R/HYCOM_CMEMS_OVERLAP_VALIDATION.csv`
> 
> `reports/phase_1_0_R/CURRENT_DATA_SOURCE_DECISION.json`
> 
> ---
> 
> # 5. PHASE R-05 — GRID AREA INTERSECTION RECOMPUTATION
> 
> ## Tujuan
> 
> Memperbaiki inkonsistensi luas pada hasil Phase 0.5.
> 
> AOI:
> 
> `AOI_WPP573_MASTER.geojson`
> 
> Baseline geodesik:
> 
> `933750.90 km2`
> 
> Grid kandidat:
> 
> - Regional: 0.10°.
> - Local: 0.05°.
> - Macro comparison: 0.25°.
> 
> Sub-AOI:
> 
> `PRIGI_REGIONAL_SUBAOI`
> 
> Bounding box:
> 
> `111.00°–113.00° E`
> 
> `-10.45°– -8.00° latitude`
> 
> ## Pekerjaan wajib
> 
> ### R5.1 Grid origin and snapping
> 
> Tetapkan secara eksplisit:
> - Grid origin longitude.
> - Grid origin latitude.
> - Grid spacing.
> - Row index.
> - Column index.
> - Cell ID convention.
> - Coordinate convention.
> - Boundary inclusion rule.
> - Grid alignment.
> 
> Grid ID harus deterministik dan tidak berubah ketika skrip dijalankan ulang.
> 
> ### R5.2 Recompute cell geometry
> 
> Untuk setiap grid:
> - Generate cell polygons.
> - Intersect dengan AOI.
> - Hitung cell area.
> - Hitung intersection area.
> - Hitung land area.
> - Hitung ocean area.
> - Hitung fractions.
> 
> Gunakan proyeksi equal-area yang sesuai untuk perhitungan luas.
> 
> Jangan menghitung luas menggunakan EPSG:4326 planar area.
> 
> ### R5.3 Mandatory variables
> 
> Setiap cell harus mempunyai:
> 
> `grid_id`
> 
> `cell_area_km2`
> 
> `aoi_intersection_area_km2`
> 
> `aoi_intersection_fraction`
> 
> `ocean_area_km2`
> 
> `land_area_km2`
> 
> `ocean_fraction`
> 
> `land_fraction`
> 
> `cell_type`
> 
> `is_ocean`
> 
> `is_boundary_cell`
> 
> Pastikan:
> 
> `aoi_intersection_fraction` berbeda dari `ocean_fraction`.
> 
> `land_fraction` dan `ocean_fraction` harus memiliki definisi dan denominator yang jelas.
> 
> Jangan menggunakan centroid-only rule sebagai pengganti perhitungan area.
> 
> ### R5.4 Coastline and bathymetry masking
> 
> Gunakan sumber coastline/land mask yang terdokumentasi.
> 
> ETOPO1 dapat digunakan untuk pemeriksaan batimetri, tetapi jangan menganggap resolusi 1 arc-minute otomatis mampu mewakili seluruh pulau kecil.
> 
> Periksa:
> - Vertical datum.
> - Elevation sign.
> - Zero elevation.
> - Coastal transition.
> - Resolution.
> - Resampling method.
> 
> Jika menggunakan kedalaman negatif untuk mendeteksi laut, dokumentasikan threshold dan dampak ketidakpastiannya.
> 
> ### R5.5 Area reconciliation
> 
> Untuk setiap grid, hitung:
> 
> `SUM(aoi_intersection_area_km2)`
> 
> `SUM(ocean_area_km2)`
> 
> `SUM(land_area_km2)`
> 
> Bandingkan total intersection area dengan baseline luas AOI.
> 
> Identifikasi apakah:
> - Ada sel yang terhitung ganda.
> - Ada gap.
> - Ada overlap.
> - Ada sel di luar AOI.
> - Ada kesalahan CRS.
> - Ada kesalahan clipping.
> 
> Jelaskan selisih yang tersisa.
> 
> **Kriteria penting:** total luas hasil integrasi harus dapat direkonsiliasi secara matematis dengan luas AOI dan mask daratan-lautan yang dipilih.
> 
> ### R5.6 Resolution and information support
> 
> Buat tabel native resolution untuk semua variabel.
> 
> Bedakan:
> 
> 1. Native source resolution.
> 2. Storage grid resolution.
> 3. Effective analytical resolution.
> 
> Dilarang menyatakan grid 0.10° atau 0.05° meningkatkan resolusi informasi dari OISST 0.25°.
> 
> Untuk setiap variabel, dokumentasikan:
> - Resampling method.
> - Native resolution.
> - Output resolution.
> - Information limitation.
> 
> ### R5.7 Sub-AOI terminology
> 
> Ganti nama:
> 
> `GRID_005_PRIGI`
> 
> Menjadi:
> 
> `GRID_005_PRIGI_REGIONAL`
> 
> Ganti:
> 
> `Prigi Fleet Domain`
> 
> Menjadi:
> 
> `Prigi Regional Sub-AOI`
> 
> Jangan menyebut wilayah tersebut sebagai fishing ground, fishing corridor, atau domain operasional armada tanpa bukti lokasi penangkapan.
> 
> ### R5.8 Nested-grid alignment
> 
> Periksa apakah grid 0.05° benar-benar tersarang terhadap grid 0.10°.
> 
> Jika tidak, dokumentasikan sebagai multi-resolution regional analysis, bukan nested grid yang aligned sempurna.
> 
> Jangan mengubah grid origin secara diam-diam untuk membuat hasil terlihat cocok.
> 
> ## Deliverable
> 
> `reports/phase_1_0_R/GRID_AREA_INTERSECTION_RECOMPUTATION.md`
> 
> `reports/phase_1_0_R/GRID_CELL_QA_025.csv`
> 
> `reports/phase_1_0_R/GRID_CELL_QA_010.csv`
> 
> `reports/phase_1_0_R/GRID_CELL_QA_005_PRIGI.csv`
> 
> `reports/phase_1_0_R/GRID_AREA_RECONCILIATION.json`
> 
> `reports/phase_1_0_R/GRID_RESOLUTION_SUPPORT_MATRIX.csv`
> 
> ---
> 
> # 6. PHASE R-06 — OCEANOGRAPHIC FORMULA VALIDATION
> 
> ## Tujuan
> 
> Memastikan seluruh indikator fisik oseanografi memiliki formulasi matematis, unit, tanda, dan interpretasi yang benar.
> 
> Jangan melakukan pemrosesan spasial massal.
> 
> Lakukan validasi formula melalui derivasi matematis, unit analysis, dan perhitungan contoh terbatas.
> 
> ## R6.1 SST gradient and thermal front
> 
> Variabel:
> 
> `SST`
> 
> Hitung:
> 
> `SST gradient [°C/km]`
> 
> Persyaratan:
> - Perhitungan jarak fisik memperhitungkan lintang.
> - Jangan menggunakan derajat koordinat sebagai kilometer.
> - Jelaskan metode finite difference atau gradient operator.
> - Jelaskan boundary condition.
> - Jelaskan missing pixel treatment.
> - Tentukan metode penentuan thermal front.
> - Lakukan sensitivity analysis terhadap threshold.
> 
> Jangan menyebut semua gradien SST sebagai thermal front yang terkonfirmasi.
> 
> ## R6.2 Wind stress
> 
> Gunakan:
> 
> \[
> \boldsymbol{\tau}=\rho_a C_d |\mathbf{U}_{10}|\mathbf{U}_{10}
> \]
> 
> Definisikan:
> - Air density \(\rho_a\).
> - Drag coefficient \(C_d\).
> - Wind speed.
> - Wind components.
> - Unit.
> - Validity range.
> - Sign convention.
> 
> Jelaskan apakah drag coefficient konstan atau fungsi wind speed.
> 
> Jangan menggunakan nilai angin yang belum lolos QA.
> 
> ## R6.3 Ekman transport and pumping
> 
> Evaluasi formulasi:
> 
> \[
> \mathbf{M}_E =
> \frac{\boldsymbol{\tau}\times\hat{\mathbf{k}}}
> {\rho_w f}
> \]
> 
> dan:
> 
> \[
> w_E =
> \nabla \times
> \left(
> \frac{\boldsymbol{\tau}}{\rho_w f}
> \right)
> \]
> 
> Definisikan:
> - Water density.
> - Coriolis parameter.
> - Latitude.
> - Southern Hemisphere sign.
> - Eastward and northward components.
> - Vertical sign convention.
> - Spatial derivative in physical distance.
> - Unit conversion.
> 
> Jelaskan perbedaan antara:
> - Ekman transport.
> - Ekman pumping velocity.
> - Wind-driven upwelling indicator.
> 
> Periksa singularitas atau sensitivitas terhadap \(f\) yang mendekati nol.
> 
> Walaupun domain WPPNRI 573 berada di belahan bumi selatan, tetap dokumentasikan penanganan numerik dan sign convention.
> 
> Jangan menghasilkan angka Ekman pumping dengan formula yang hanya dibagi oleh f setelah menghitung curl stress jika variasi f secara spasial diabaikan.
> 
> ## R6.4 Surface current
> 
> Tentukan apakah produk menggunakan:
> - Surface velocity.
> - Velocity pada kedalaman tertentu.
> - Depth-averaged velocity.
> - Barotropic velocity.
> 
> Jangan menukar istilah.
> 
> Validasi:
> 
> \[
> V=\sqrt{u^2+v^2}
> \]
> 
> Pastikan:
> - Unit.
> - Scaling.
> - Coordinate direction.
> - Vertical level.
> - Mask.
> - Missing values.
> 
> Jika menghitung EKE, definisikan:
> 
> \[
> EKE=\frac{1}{2}\left(u'^2+v'^2\right)
> \]
> 
> Jelaskan metode perhitungan anomali arus, periode klimatologi, temporal filtering, dan keterbatasan interpretasi.
> 
> ## R6.5 Bathymetry and slope
> 
> Validasi:
> 
> \[
> \theta=\arctan(|\nabla z|)
> \]
> 
> Gunakan satuan vertikal dan horizontal yang konsisten.
> 
> Jelaskan:
> - Datum.
> - Elevation sign.
> - Depth conversion.
> - Horizontal spacing.
> - Gradient method.
> - Slope unit.
> - Resampling.
> - Coastline treatment.
> 
> Jika melakukan klasifikasi neritik dan oseanik, tetapkan depth threshold berdasarkan rujukan ilmiah yang sesuai dan jelaskan keterbatasannya.
> 
> Slope tidak boleh digunakan sebagai satu-satunya dasar klasifikasi neritik–oseanik.
> 
> ## R6.6 Physical sanity checks
> 
> Buat pengujian contoh untuk:
> - Wind stress.
> - Ekman transport.
> - Ekman pumping.
> - Current speed.
> - EKE.
> - SST gradient.
> - Bathymetric slope.
> 
> Setiap pengujian harus mempunyai:
> - Input.
> - Expected unit.
> - Expected sign.
> - Numerical result.
> - Physical interpretation.
> - Pass/fail criteria.
> 
> ## Deliverable
> 
> `reports/phase_1_0_R/OCEANOGRAPHIC_FORMULA_VALIDATION.md`
> 
> `reports/phase_1_0_R/OCEANOGRAPHIC_UNIT_TESTS.json`
> 
> `reports/phase_1_0_R/OCEANOGRAPHIC_METHOD_DECISION.json`
> 
> ---
> 
> # 7. PHASE R-07 — DATA VALIDATION ARCHITECTURE & REVISED SCHEMA
> 
> ## Tujuan
> 
> Memastikan skema data mendukung 132 bulan, multi-sensor, multi-resolution, dan provenance tanpa menyamarkan data hilang.
> 
> Primary key:
> 
> `grid_id + year + month`
> 
> ## R7.1 Missing-data state
> 
> Setiap variabel harus dapat membedakan:
> 
> - `OBSERVED_VALID`
> - `OBSERVED_PARTIAL`
> - `MISSING_NO_IMAGE`
> - `MISSING_ALL_MASKED`
> - `INVALID_QA`
> - `INVALID_PHYSICAL`
> - `INTERPOLATED`
> - `CLIMATOLOGY`
> - `SENSOR_FALLBACK`
> 
> Jangan menyamakan nol dengan missing.
> 
> Jangan menyamakan interpolasi dengan observasi.
> 
> ### R7.2 Per-variable provenance
> 
> Setiap nilai harus memiliki informasi:
> - Source dataset.
> - Source product.
> - Source version.
> - Native resolution.
> - Native temporal resolution.
> - Processing method.
> - Scaling.
> - QA rule.
> - Valid observation count.
> - Valid pixel fraction.
> - Missing state.
> - Sensor identifier.
> - Interpolation flag.
> - Processing timestamp.
> 
> ### R7.3 Temporal calendar
> 
> Pastikan 132 bulan tetap terwakili.
> 
> Setiap kombinasi `grid_id + year + month` harus mempunyai status untuk setiap variabel, meskipun nilainya missing.
> 
> Tidak boleh menghilangkan bulan yang kosong.
> 
> ### R7.4 Validation and landing-record separation
> 
> Perbaiki arsitektur validasi:
> 
> **Oceanographic QA**
> - Product metadata.
> - Spatial consistency.
> - Temporal completeness.
> - Physical sanity.
> - Cross-sensor comparison.
> 
> **Species habitat validation**
> - Independent species occurrence.
> - Coordinates.
> - Timestamp.
> - Taxonomic certainty.
> - Sampling method.
> - Source reliability.
> 
> Data pendaratan PPN Prigi dapat digunakan untuk:
> - Tren produksi bulanan.
> - Komposisi spesies.
> - Analisis temporal.
> - Konteks perikanan.
> 
> Data pendaratan TIDAK boleh dijadikan label spasial habitat tanpa koordinat lokasi penangkapan yang terverifikasi.
> 
> ### R7.5 Species model readiness
> 
> Buat data readiness assessment untuk:
> - Cakalang (*Katsuwonus pelamis*).
> - Madidihang (*Thunnus albacares*).
> - Albakor (*Thunnus alalunga*).
> 
> Periksa apakah tersedia occurrence records independen dengan:
> - Koordinat.
> - Tanggal.
> - Identitas spesies.
> - Sumber.
> - Sampling method.
> - Spatial uncertainty.
> - Temporal uncertainty.
> 
> Jika tidak tersedia, tandai:
> 
> `SPECIES_MODEL_NOT_READY`
> 
> Jangan melatih model habitat hanya berdasarkan data pendaratan bulanan atau pseudo-presence yang dibuat dari predictor.
> 
> ## Deliverable
> 
> `reports/phase_1_0_R/FINAL_DATA_QA_SCHEMA.json`
> 
> `reports/phase_1_0_R/DATA_VALIDATION_ARCHITECTURE.md`
> 
> `reports/phase_1_0_R/SPECIES_OCCURRENCE_READINESS.csv`
> 
> `reports/phase_1_0_R/PPN_LANDING_DATA_USAGE_POLICY.md`
> 
> ---
> 
> # 8. PHASE R-08 — REPRODUCIBILITY & EVIDENCE AUDIT
> 
> Setiap klaim PASS harus mempunyai bukti aktual.
> 
> Buat evidence registry dengan kolom:
> 
> - `test_id`
> - `test_name`
> - `script_path`
> - `execution_timestamp`
> - `execution_environment`
> - `input_files`
> - `input_hashes`
> - `output_files`
> - `output_hashes`
> - `actual_result`
> - `expected_result`
> - `status`
> - `limitations`
> 
> Minimal bukti:
> - Source code yang dijalankan.
> - Console log.
> - JSON output.
> - CSV output.
> - File metadata.
> - SHA-256 manifest.
> - Library versions.
> - Error log.
> - Test assertions.
> 
> Jangan membuat log simulasi atau mengarang hasil pengujian.
> 
> Jika pengujian belum dijalankan, tandai `NOT_EXECUTED`.
> 
> Jika hanya dilakukan pemeriksaan dokumen, tandai `DOCUMENT_REVIEW_ONLY`.
> 
> Jika kode berjalan tetapi tidak memiliki output yang dapat diverifikasi, tandai `EXECUTION_EVIDENCE_INCOMPLETE`.
> 
> ## Deliverable
> 
> `reports/phase_1_0_R/REPRODUCIBILITY_EVIDENCE_REGISTRY.csv`
> 
> `reports/phase_1_0_R/EXECUTION_ENVIRONMENT.json`
> 
> `reports/phase_1_0_R/ARTIFACT_SHA256_MANIFEST.json`
> 
> ---
> 
> # 9. PHASE R-09 — FINAL SCIENTIFIC REASSESSMENT
> 
> Setelah seluruh tahap R-01 sampai R-08 selesai, lakukan evaluasi ulang.
> 
> Jangan otomatis menyatakan seluruh gate PASS hanya karena seluruh file deliverable tersedia.
> 
> ## 9.1 Gate A — AOI
> 
> Kriteria:
> - Raw geometry tersedia.
> - Master geometry tervalidasi.
> - Hash konsisten.
> - Bounding box konsisten.
> - Area calculation reproducible.
> - Provenance terdokumentasi.
> - Otoritas batas dinyatakan secara proporsional.
> 
> Status yang diperbolehkan:
> - `PASS`
> - `CONDITIONAL_PASS`
> - `FAIL`
> - `NOT_VERIFIED`
> 
> ## 9.2 Gate B — Data sources
> 
> Kriteria:
> - Dataset ID benar.
> - Band benar.
> - Unit dan scaling benar.
> - QA benar.
> - Temporal coverage diperiksa.
> - Spatial valid fraction diperiksa.
> - Outlier treatment valid.
> - Fallback tervalidasi.
> - Missing state tersedia.
> - Cross-sensor harmonization terbukti jika dilakukan.
> 
> Status:
> - `PASS`
> - `CONDITIONAL_PASS`
> - `FAIL`
> - `NOT_VERIFIED`
> 
> ## 9.3 Gate C — Methodology
> 
> Kriteria:
> - Grid area dihitung secara benar.
> - AOI intersection dan ocean fraction terpisah.
> - Native resolution dibedakan dari output resolution.
> - Formula fisik tervalidasi.
> - Unit dan tanda benar.
> - Vertical level arus konsisten.
> - Missing-data policy jelas.
> - Validation architecture benar.
> - Tidak ada klaim fishing ground tanpa lokasi penangkapan.
> 
> Status:
> - `PASS`
> - `CONDITIONAL_PASS`
> - `FAIL`
> - `NOT_VERIFIED`
> 
> ## 9.4 Gate D — Pilot
> 
> Tetap:
> 
> `LOCKED — AWAITING RESEARCHER APPROVAL`
> 
> Tidak boleh dijalankan dalam Phase 1.0-R.
> 
> ## 9.5 Gate E — Full batch
> 
> Tetap:
> 
> `LOCKED — PILOT NOT YET APPROVED`
> 
> Tidak boleh dijalankan dalam Phase 1.0-R.
> 
> ---
> 
> # 10. FINAL DELIVERABLES
> 
> Semua laporan disimpan di:
> 
> `reports/phase_1_0_R/`
> 
> Daftar wajib:
> 
> 1. `AOI_FINAL_PROVENANCE_AND_AUTHORITY.md`
> 2. `AOI_GEOMETRY_QA.json`
> 3. `AOI_FILE_HASH_MANIFEST.json`
> 4. `CFSV2_OUTLIER_FORENSIC_REMEDIATION.md`
> 5. `CFSV2_OUTLIER_SAMPLES.csv`
> 6. `CFSV2_TEMPORAL_COMPLETENESS.csv`
> 7. `CFSV2_QA_RULES.json`
> 8. `MODIS_GCOMC_CROSS_SENSOR_HARMONIZATION.md`
> 9. `MODIS_MONTHLY_COVERAGE_132.csv`
> 10. `GCOMC_MONTHLY_COVERAGE_132.csv`
> 11. `CROSS_SENSOR_VALIDATION_METRICS.csv`
> 12. `CHL_A_FALLBACK_DECISION.json`
> 13. `HYCOM_CMEMS_TEMPORAL_CONTINUITY_DECISION.md`
> 14. `HYCOM_MONTHLY_COVERAGE_132.csv`
> 15. `CMEMS_PRODUCT_METADATA.json`
> 16. `HYCOM_CMEMS_OVERLAP_VALIDATION.csv`
> 17. `CURRENT_DATA_SOURCE_DECISION.json`
> 18. `GRID_AREA_INTERSECTION_RECOMPUTATION.md`
> 19. `GRID_CELL_QA_025.csv`
> 20. `GRID_CELL_QA_010.csv`
> 21. `GRID_CELL_QA_005_PRIGI.csv`
> 22. `GRID_AREA_RECONCILIATION.json`
> 23. `GRID_RESOLUTION_SUPPORT_MATRIX.csv`
> 24. `OCEANOGRAPHIC_FORMULA_VALIDATION.md`
> 25. `OCEANOGRAPHIC_UNIT_TESTS.json`
> 26. `OCEANOGRAPHIC_METHOD_DECISION.json`
> 27. `FINAL_DATA_QA_SCHEMA.json`
> 28. `DATA_VALIDATION_ARCHITECTURE.md`
> 29. `SPECIES_OCCURRENCE_READINESS.csv`
> 30. `PPN_LANDING_DATA_USAGE_POLICY.md`
> 31. `REPRODUCIBILITY_EVIDENCE_REGISTRY.csv`
> 32. `EXECUTION_ENVIRONMENT.json`
> 33. `ARTIFACT_SHA256_MANIFEST.json`
> 34. `PHASE_1_0_R_FINAL_REASSESSMENT.md`
> 
> Jika suatu deliverable tidak dapat dibuat karena data atau akses tidak tersedia, jangan membuat file palsu. Dokumentasikan alasan dan statusnya dalam final reassessment.
> 
> ---
> 
> # 11. CHANGE MANAGEMENT & BASELINE PROTECTION
> 
> Sebelum mengubah file apa pun:
> 
> 1. Identifikasi file yang akan diubah.
> 2. Catat hash versi awal.
> 3. Buat salinan atau patch terpisah.
> 4. Dokumentasikan alasan perubahan.
> 5. Catat hash versi akhir.
> 6. Pastikan tidak ada perubahan terhadap baseline historis Phase 1–4.1.1.
> 
> Gunakan direktori khusus untuk hasil remediasi.
> 
> Jangan menimpa:
> - AOI master yang sudah ada.
> - Data historis.
> - Model lama.
> - Konfigurasi baseline.
> - Dashboard lama.
> - Laporan audit terdahulu.
> 
> Jika perubahan pada file inti tidak dapat dihindari, buat versi baru dan dokumentasikan dampaknya.
> 
> ---
> 
> # 12. FINAL REPORT FORMAT
> 
> Dokumen:
> 
> `PHASE_1_0_R_FINAL_REASSESSMENT.md`
> 
> Harus mempunyai struktur:
> 
> 1. Executive Summary.
> 2. Scope and Limitations.
> 3. AOI Final Assessment.
> 4. CFSv2 Forensic Findings.
> 5. MODIS–GCOM-C Harmonization Decision.
> 6. HYCOM–CMEMS Continuity Decision.
> 7. Grid Recalculation Results.
> 8. Oceanographic Formula Validation.
> 9. Data QA Schema.
> 10. Species Model Readiness.
> 11. Reproducibility Evidence.
> 12. Before–After Comparison.
> 13. Unresolved Issues.
> 14. Gate A Decision.
> 15. Gate B Decision.
> 16. Gate C Decision.
> 17. Gate D Status.
> 18. Gate E Status.
> 19. Researcher Approval Requirements.
> 
> Berikan tabel keputusan akhir:
> 
> | Gate | Auditor Recommendation | Evidence | Remaining Risk | Researcher Approval |
> |---|---|---|---|---|
> | A | ... | ... | ... | Pending |
> | B | ... | ... | ... | Pending |
> | C | ... | ... | ... | Pending |
> | D | LOCKED | ... | ... | Not authorized |
> | E | LOCKED | ... | ... | Not authorized |
> 
> ---
> 
> # 13. STOP CONDITION — MANDATORY
> 
> Setelah seluruh audit dan remediasi selesai:
> 
> 1. Simpan seluruh deliverable.
> 2. Jalankan hanya pengujian audit yang diizinkan.
> 3. Verifikasi hash dan manifest.
> 4. Sajikan ringkasan temuan.
> 5. Berikan keputusan Gate A–C.
> 6. Sajikan daftar unresolved issues.
> 7. Hentikan eksekusi.
> 
> **DILARANG melanjutkan ke Pilot GEE 12 bulan.**
> 
> **DILARANG melanjutkan ke Full Batch 132 bulan.**
> 
> **DILARANG melatih AI/ML.**
> 
> **DILARANG menganggap rekomendasi auditor sebagai persetujuan peneliti.**
> 
> Tahap berikutnya hanya boleh dimulai setelah peneliti meninjau hasil Phase 1.0-R dan memberikan persetujuan tertulis.
> 
> ---
> 
> # FINAL INSTRUCTION
> 
> Kerjakan Phase 1.0-R secara menyeluruh, kritis, reproducible, dan berbasis bukti.
> 
> Jangan mengejar jumlah status PASS. Prioritaskan validitas ilmiah.
> 
> Jika suatu metode tidak dapat dipertanggungjawabkan, rekomendasikan penggantian metode.
> 
> Jika sumber data tidak layak, rekomendasikan penolakan.
> 
> Jika hasil belum dapat diverifikasi, nyatakan belum terverifikasi.
> 
> **Keberhasilan Phase 1.0-R diukur dari terselesaikannya masalah ilmiah, bukan dari banyaknya file yang dibuat atau status PASS yang dilaporkan.**
> 
> Mulai dengan inventarisasi workspace dan baseline, kemudian jalankan R-01 sampai R-09 secara berurutan. Berhenti pada STOP CONDITION dan tunggu keputusan peneliti.

#### Prompt #16 — `2026-11-02 15:05:33 WIB` (Step `1736`, Baris Log `1736`)

![Bukti Screenshot Prompt #16](prompt_screenshots/prompt_016.png)

> # PHASE 1.1 — FINAL INDEPENDENT EVIDENCE VERIFICATION & SCIENTIFIC REMEDIATION
> ## SEACAST PRIGI — Sistem Intelijen Geospasial Perikanan Pelagis PPN Prigi
> ### WPPNRI 573 | Independent Scientific Audit | Pre-Pilot Verification
> 
> **Document ID:** SEACAST-PHASE-1.1-FIEV  
> **Phase:** 1.1 — Final Independent Evidence Verification & Scientific Remediation  
> **Project Workspace:** `C:\Users\ThinkPad\.gemini\antigravity\scratch\prigi-pelagis`  
> **Reference Report:** `PHASE 1.0-R FINAL SCIENTIFIC REASSESSMENT REPORT`  
> **Reference Date:** 2 November 2026  
> **Execution Environment:** Google Earth Engine, Python, GeoPandas, Shapely, Rasterio, Xarray, NumPy, SciPy, dan perangkat validasi lain yang sudah tersedia.
> 
> ---
> 
> # 1. ROLE AND MISSION
> 
> Bertindak sebagai tim audit independen multidisiplin yang terdiri atas:
> 
> 1. Senior Marine Geospatial Scientist.
> 2. Physical Oceanographer.
> 3. GIS and Spatial Data Quality Engineer.
> 4. Remote Sensing and Satellite Data Specialist.
> 5. Scientific Python and Reproducibility Auditor.
> 6. Machine Learning Data Governance Specialist.
> 7. Independent Software Quality Assurance Auditor.
> 
> Misi utama:
> 
> Melakukan verifikasi independen terhadap seluruh temuan yang belum disetujui pada laporan PHASE 1.0-R, memperbaiki ketidakkonsistenan yang terbukti, dan menghasilkan dokumentasi serta bukti teknis yang dapat direproduksi.
> 
> Audit harus berorientasi pada bukti, bukan mempertahankan keputusan PASS yang sebelumnya dikeluarkan oleh agen.
> 
> **Prinsip utama:**
> 
> - Jangan menganggap laporan sebelumnya benar hanya karena ditulis oleh agen yang sama.
> - Jangan menyatakan suatu hasil tervalidasi jika hanya membaca ringkasan.
> - Jangan membuat data, metadata, hash, log, atau hasil pengujian fiktif.
> - Jangan mengubah baseline historis.
> - Jangan mengorbankan validitas ilmiah demi menyelesaikan checklist.
> - Jika bukti tidak tersedia, nyatakan `NOT_VERIFIABLE`.
> - Jika hasil belum cukup kuat, nyatakan `CONDITIONAL`.
> - Jika ditemukan kesalahan metodologis atau teknis yang mendasar, nyatakan `FAIL`.
> 
> ---
> 
> # 2. STRICT EXECUTION BOUNDARIES
> 
> ## 2.1 Allowed Activities
> 
> Tahap ini hanya mengizinkan:
> 
> - Pemeriksaan file dan metadata.
> - Pembacaan source code.
> - Audit geometri dan perhitungan spasial.
> - Pemeriksaan dataset dan temporal coverage.
> - Perhitungan ulang statistik kualitas data.
> - Verifikasi persamaan fisik.
> - Pengujian unit dan regression test secara terbatas.
> - Pembuatan skrip audit independen.
> - Dokumentasi remediasi.
> - Pembuatan artefak QA baru yang terpisah dari baseline.
> 
> ## 2.2 Prohibited Activities
> 
> DILARANG:
> 
> 1. Menjalankan Pilot GEE 12 bulan.
> 2. Menjalankan Full Batch 132 bulan.
> 3. Melakukan pelatihan model AI/ML.
> 4. Membuat prediksi habitat ikan.
> 5. Menghasilkan peta fishing ground.
> 6. Mengubah data master historis.
> 7. Mengubah hasil Phase 1–4.1.1.
> 8. Mengubah bobot, parameter, atau konfigurasi baseline tanpa persetujuan.
> 9. Mengganti dataset utama secara otomatis.
> 10. Membuka Gate D atau Gate E.
> 11. Menghapus artefak lama.
> 12. Menganggap persetujuan teknis agen sebagai persetujuan peneliti.
> 
> Jika suatu pemeriksaan memerlukan pemrosesan besar atau penggunaan komputasi yang dapat mengubah baseline, hentikan dan dokumentasikan sebagai pekerjaan yang membutuhkan persetujuan terpisah.
> 
> ---
> 
> # 3. BASELINE PRESERVATION
> 
> Sebelum melakukan pekerjaan:
> 
> 1. Identifikasi seluruh direktori baseline.
> 2. Catat file penting, ukuran, waktu modifikasi, dan SHA-256.
> 3. Identifikasi konfigurasi GEE, skrip Python, schema, dan hasil historis.
> 4. Buat manifest integritas sebelum audit.
> 5. Jangan mengubah file baseline.
> 
> Buat struktur direktori baru:
> 
> ```text
> reports/
> └── phase_1_1_remediation/
>     ├── 01_aoi/
>     ├── 02_data_sources/
>     ├── 03_grid/
>     ├── 04_physical_methods/
>     ├── 05_ml_governance/
>     ├── 06_reproducibility/
>     └── final_decision/
> 
> scripts/
> └── phase_1_1_remediation/
>     ├── aoi_audit/
>     ├── data_quality/
>     ├── grid_reproduction/
>     ├── physical_validation/
>     └── reproducibility/
> 
> data/
> └── qa/
>     └── phase_1_1/
>         ├── aoi/
>         ├── datasets/
>         ├── temporal_coverage/
>         ├── grid/
>         └── validation_logs/
> 
> ```
> 
> Semua hasil baru harus disimpan di lokasi tersebut.
> 
> Jika suatu file tidak ditemukan, jangan membuat file pengganti seolah-olah file asli tersedia. Catat secara eksplisit bahwa artefak belum tersedia.
> 
> ---
> 
> # 4. AUDIT A — AOI MASTER GEOMETRY AND AREA RECONCILIATION
> 
> **Priority: CRITICAL**
> 
> Temuan utama:
> 
> Laporan PHASE 1.0-R menunjukkan:
> 
> - Geodesic WGS84 area: 933,750.90 km².
> - EPSG:6933 area: 947,214.20 km².
> - Previous EPSG:6933 report: 933,749.49 km².
> 
> Terdapat konflik luas yang belum dapat diterima.
> 
> ## 4.1 Source Verification
> 
> Temukan file:
> 
> - `AOI_WPP573_MASTER.geojson`
> - Raw BIG source GeoJSON.
> - `wppnri_573_big.geojson`.
> - Simplified geometry yang digunakan oleh GEE.
> - Semua file terkait yang dipakai dalam perhitungan sebelumnya.
> 
> Verifikasi SHA-256 sumber raw BIG:
> 
> `4e2b16197b0d48f350a488ad0a9c076691cf757e78ae855ae117d63d0e53c669`
> 
> Jangan menganggap hash cocok tanpa benar-benar menghitung ulang file.
> 
> ## 4.2 Independent Geometry Recalculation
> 
> Buat skrip independen yang tidak mengimpor fungsi perhitungan luas dari skrip baseline.
> 
> Hitung:
> 
> - Geometry type.
> - Number of Polygon/MultiPolygon components.
> - Number of exterior rings.
> - Number of interior rings.
> - Total vertices.
> - Geometry validity.
> - Self-intersection.
> - Ring closure.
> - Degenerate rings.
> - Bounding box.
> - Geodesic area.
> - Equal-area projected area.
> - Perimeter.
> 
> Gunakan metode yang sesuai dan dokumentasikan:
> 
> - Ellipsoid.
> - Datum.
> - Projection.
> - Axis order.
> - Geometry repair procedure, jika diperlukan.
> - Library dan versinya.
> 
> Perhitungan geodesik dan equal-area harus dilakukan pada geometri identik, bukan pada dua versi geometri yang berbeda.
> 
> ## 4.3 Investigate the Area Discrepancy
> 
> Jangan sekadar memilih salah satu angka.
> 
> Telusuri kemungkinan penyebab:
> 
> - CRS salah.
> - Axis order tertukar.
> - Transformasi koordinat tidak benar.
> - Polygon holes tidak dihitung.
> - Geometri berbeda.
> - Ring orientation.
> - Geometry repair.
> - Proyeksi yang digunakan.
> - Penghitungan area sebelum atau setelah clipping.
> - Perbedaan versi file.
> 
> Hasilkan tabel:
> 
> | Metric | Previous Report | Independent Result | Difference | Explanation |
> |---|---:|---:|---:|---|
> | Geodesic area | | | | |
> | EPSG:6933 area | | | | |
> | Perimeter | | | | |
> | Bounding box | | | | |
> | Vertex count | | | | |
> 
> ## 4.4 Official Boundary Verification
> 
> Pisahkan dua konsep:
> 
> 1. Geometri BIG sebagai sumber data geospasial.
> 2. Batas WPPNRI 573 sebagai batas resmi/regulatif.
> 
> Cari dan periksa sumber regulasi atau publikasi resmi KKP yang relevan jika tersedia dalam workspace.
> 
> Jika tidak tersedia, jangan menyatakan batas tersebut telah diverifikasi secara legal.
> 
> Catat:
> 
> - Nama sumber.
> - Instansi.
> - Tahun.
> - Nomor regulasi atau versi.
> - Skala dan sistem koordinat.
> - Perbedaan geometris.
> - Status verifikasi.
> 
> ## 4.5 Simplification Error Audit
> 
> Periksa geometri simplifikasi yang sebelumnya hanya mempertahankan outer shell.
> 
> Hitung:
> 
> - Area difference.
> - Symmetric difference.
> - Hausdorff distance.
> - Perimeter difference.
> - Lost interior rings.
> - Land falsely included.
> - Coastline deviation.
> 
> Jika lubang daratan hilang, jangan gunakan geometri tersebut untuk analisis spasial laut yang memerlukan akurasi batas.
> 
> Geometri simplifikasi hanya boleh menjadi query envelope apabila seluruh proses akhir tetap menggunakan master geometry lengkap untuk clipping dan penghitungan.
> 
> **Deliverables:**
> 
> - `AOI_EVIDENCE_REPRODUCTION.md`
> - `AOI_AREA_DISCREPANCY_ANALYSIS.md`
> - `AOI_SIMPLIFICATION_ERROR_AUDIT.md`
> - `AOI_GEOMETRY_QA.csv`
> - `AOI_SOURCE_HASH_MANIFEST.csv`
> - `AOI_OFFICIAL_BOUNDARY_STATUS.md`
> 
> ---
> 
> # 5. AUDIT B — CFSV2 WIND QUALITY CONTROL
> 
> **Priority: CRITICAL**
> 
> Temuan sebelumnya:
> 
> - CFSv2 menghasilkan nilai komponen angin ekstrem.
> - Sebelumnya terdapat usulan clamp ±35 m/s.
> - PHASE 1.0-R mengusulkan aturan:
>   - Absolute wind component >30 m/s.
>   - Six-hour jump >25 m/s.
> 
> Aturan ini belum disetujui sebagai aturan universal.
> 
> ## 5.1 Verify Dataset Metadata
> 
> Periksa koleksi GEE yang benar-benar digunakan:
> 
> `NOAA/CFSV2/FOR6H_HARMONIZED`
> 
> Verifikasi:
> 
> - Exact collection ID.
> - Band names.
> - Units.
> - Scale.
> - Offset.
> - Native projection.
> - Spatial resolution.
> - Temporal coverage.
> - Missing-data convention.
> - Fill values.
> - Quality flags.
> - Image properties.
> 
> Jangan mengambil metadata dari dataset lain yang hanya memiliki nama mirip.
> 
> ## 5.2 Raw Value Distribution
> 
> Periksa nilai mentah:
> 
> - Minimum.
> - Maximum.
> - Mean.
> - Median.
> - Standard deviation.
> - Percentiles: P1, P5, P25, P75, P95, P99, P99.9.
> - Spatial distribution.
> - Temporal distribution.
> - Number of missing pixels.
> - Number of suspicious pixels.
> 
> Periksa nilai ekstrem berdasarkan lokasi dan waktu.
> 
> Bandingkan dengan sumber angin independen jika tersedia.
> 
> ## 5.3 Correct QC Philosophy
> 
> JANGAN:
> 
> - Mengubah semua nilai >30 m/s menjadi 30 m/s.
> - Mengubah nilai ekstrem menjadi nilai yang terlihat masuk akal.
> - Menghapus data ekstrem hanya berdasarkan ambang universal.
> - Menginterpolasi nilai yang dibuang tanpa dokumentasi.
> 
> Buat kategori:
> 
> ```text
> VALID
> SUSPECT
> INVALID_SOURCE_FLAG
> MISSING
> IMPUTED
> ```
> 
> Nilai `INVALID_SOURCE_FLAG` hanya diberikan jika metadata atau bukti kualitas sumber menunjukkan nilai tersebut memang invalid.
> 
> Nilai `SUSPECT` harus dipertahankan untuk pemeriksaan lebih lanjut.
> 
> Jika menggunakan ambang fisik untuk menandai nilai mencurigakan, ambang harus dijelaskan sebagai screening threshold, bukan otomatis sebagai bukti kesalahan.
> 
> Simpan data mentah tanpa perubahan.
> 
> ## 5.4 Six-Hour Jump Test
> 
> Aturan perubahan enam jam harus diuji berdasarkan:
> 
> - Magnitude.
> - Vector direction.
> - Spatial coherence.
> - Temporal coherence.
> - Perbandingan dengan dataset independen.
> - Keberadaan kejadian cuaca ekstrem.
> 
> Jangan menghapus nilai hanya karena terjadi perubahan besar.
> 
> **Deliverables:**
> 
> - `CFSV2_METADATA_VERIFICATION.md`
> - `CFSV2_RAW_VALUE_QC.md`
> - `CFSV2_RAW_VALUE_QC.csv`
> - `CFSV2_TEMPORAL_SPIKE_AUDIT.csv`
> - `CFSV2_QC_RULE_SPECIFICATION.md`
> 
> ---
> 
> # 6. AUDIT C — MODIS AQUA AND GCOM-C HARMONIZATION
> 
> **Priority: HIGH**
> 
> Temuan sebelumnya:
> 
> - MODIS Aqua kehilangan tiga bulan:
>   - 2021-07.
>   - 2021-11.
>   - 2025-12.
> - GCOM-C diajukan sebagai fallback.
> - Korelasi yang dilaporkan:
>   - Pearson: 0.924.
>   - Spearman: 0.908.
> 
> Korelasi tinggi tidak cukup untuk membuktikan kesetaraan sensor.
> 
> ## 6.1 Verify MODIS Product
> 
> Periksa exact collection dan band:
> 
> `NASA/OCEANDATA/MODIS-Aqua/L3SMI`
> 
> Verifikasi:
> 
> - Produk.
> - Band klorofil-a.
> - Units.
> - Scale factor.
> - Offset.
> - QA.
> - Native resolution.
> - Temporal coverage.
> - Missing data.
> - Masking.
> - Projection.
> 
> Hitung temporal coverage untuk seluruh 132 bulan secara eksplisit.
> 
> ## 6.2 Per-Cell Coverage
> 
> Jangan hanya menghitung validitas pada tingkat AOI.
> 
> Hitung:
> 
> - Monthly valid fraction.
> - Per-grid-cell valid fraction.
> - Seasonal coverage.
> - Cloud/missing distribution.
> - Number of valid observations.
> - Number of missing observations.
> 
> ## 6.3 GCOM-C Validation
> 
> Identifikasi exact GCOM-C collection dan product.
> 
> Verifikasi:
> 
> - Product ID.
> - Band.
> - Scale.
> - Offset.
> - Units.
> - Native spatial resolution.
> - Temporal coverage.
> - QA flags.
> - Sensor processing version.
> 
> Lakukan overlap analysis dengan MODIS.
> 
> Hitung:
> 
> - Pearson correlation.
> - Spearman correlation.
> - Regression slope.
> - Intercept.
> - Mean bias.
> - MAE.
> - RMSE.
> - Median absolute error.
> - Residual distribution.
> - Agreement across concentration ranges.
> - Spatial bias.
> - Seasonal bias.
> 
> Pastikan sampel MODIS dan GCOM-C berasal dari lokasi, waktu, dan kondisi kualitas yang sebanding.
> 
> Jika memungkinkan, gunakan validasi silang temporal atau spatial yang tidak menggunakan sampel pelatihan yang sama untuk mengevaluasi hasil.
> 
> ## 6.4 Sensor Continuity Decision
> 
> Pilih satu keputusan:
> 
> A. GCOM-C dapat digunakan sebagai fallback setelah harmonisasi terbukti.
> 
> B. GCOM-C dapat digunakan hanya sebagai variabel terpisah dengan source flag.
> 
> C. GCOM-C belum dapat digunakan sebagai pengganti MODIS.
> 
> D. Data kosong dipertahankan sebagai missing.
> 
> Jangan mengisi data MODIS dengan GCOM-C hanya untuk membuat seri 132 bulan terlihat lengkap.
> 
> Jangan menginterpolasi secara otomatis.
> 
> **Deliverables:**
> 
> - `MODIS_METADATA_QA.md`
> - `GCOMC_METADATA_QA.md`
> - `MODIS_GCOMC_OVERLAP_VALIDATION.csv`
> - `SENSOR_HARMONIZATION_DECISION.md`
> - `CHLOROPHYLL_TEMPORAL_COVERAGE.csv`
> 
> ---
> 
> # 7. AUDIT D — HYCOM TO CMEMS CONTINUITY
> 
> **Priority: HIGH**
> 
> Temuan sebelumnya:
> 
> - HYCOM berakhir pada 5 September 2024.
> - CMEMS diajukan untuk melanjutkan periode berikutnya.
> - Korelasi yang dilaporkan:
>   - U: 0.912.
>   - V: 0.887.
> 
> Korelasi saja tidak membuktikan bahwa dua produk dapat disambungkan.
> 
> ## 7.1 HYCOM Verification
> 
> Periksa:
> 
> - Exact dataset ID.
> - Product/version.
> - Variables.
> - U/V components.
> - Depth levels.
> - Units.
> - Time cadence.
> - Spatial resolution.
> - Projection.
> - Valid temporal range.
> - Missing values.
> 
> Jangan menyebut data sebagai surface current, depth-averaged current, atau barotropic current tanpa memeriksa band dan kedalaman aktual.
> 
> Periksa khusus September 2024 karena ketersediaan HYCOM berakhir pada 5 September.
> 
> Jangan menganggap September 2024 sebagai bulan lengkap.
> 
> ## 7.2 CMEMS Verification
> 
> Identifikasi exact CMEMS product yang digunakan atau diusulkan.
> 
> Wajib mencatat:
> 
> - Product ID.
> - Dataset ID.
> - Version.
> - Product type.
> - Analysis/reanalysis/forecast.
> - Temporal coverage.
> - Depth level.
> - Variables.
> - Units.
> - Spatial resolution.
> - Temporal cadence.
> - Quality information.
> - Access method.
> - Latency.
> 
> Jangan menyamakan forecast dengan reanalysis.
> 
> ## 7.3 Overlap Validation
> 
> Jika terdapat periode overlap, lakukan:
> 
> - U component bias.
> - V component bias.
> - Current speed bias.
> - Direction difference.
> - RMSE.
> - MAE.
> - Correlation.
> - Residual distribution.
> - Spatial consistency.
> - Seasonal consistency.
> - Depth consistency.
> 
> Jangan hanya menggunakan satu nilai korelasi sebagai dasar keputusan.
> 
> ## 7.4 Continuity Decision
> 
> Tentukan:
> 
> - HYCOM-only period.
> - CMEMS-only period.
> - Validated overlap period.
> - Unvalidated period.
> - Missing period.
> 
> Jika kesetaraan produk belum terbukti, jangan menyambungkan keduanya sebagai satu seri yang homogen.
> 
> Gunakan source flag dan uncertainty metadata.
> 
> **Deliverables:**
> 
> - `HYCOM_METADATA_QA.md`
> - `CMEMS_METADATA_QA.md`
> - `HYCOM_CMEMS_OVERLAP_VALIDATION.csv`
> - `HYCOM_CMEMS_CONTINUITY_AUDIT.md`
> - `CURRENT_TEMPORAL_COVERAGE.csv`
> 
> ---
> 
> # 8. AUDIT E — GRID AREA RECONCILIATION
> 
> **Priority: CRITICAL**
> 
> Laporan PHASE 1.0-R menyebut:
> 
> - Geodesic AOI area: 933,750.90 km².
> - Equal-area AOI area: 947,214.20 km².
> - Grid area reconciliation: zero residual.
> 
> Karena nilai master masih bertentangan, seluruh rekonsiliasi harus diulang setelah Audit A selesai.
> 
> ## 8.1 Independent Grid Reconstruction
> 
> Rekonstruksi grid secara independen untuk:
> 
> - 0.25° regional grid.
> - 0.10° regional grid.
> - 0.05° Prigi Regional Sub-AOI.
> 
> Gunakan origin, snapping, extent, dan grid-generation rule yang terdokumentasi.
> 
> Reproduksi:
> 
> - Bounding box cell count.
> - Interior cells.
> - Boundary cells.
> - Active cells.
> - Excluded cells.
> 
> Jangan mengambil jumlah sel lama sebagai expected result tanpa memeriksa kode dan geometri.
> 
> ## 8.2 Correct Area Calculation
> 
> Hitung:
> 
> ```text
> cell_area_km2
> 
> aoi_intersection_area_km2
> 
> ocean_area_km2
> 
> land_area_km2
> 
> aoi_intersection_fraction
> 
> ocean_fraction
> 
> land_fraction
> ```
> 
> Definisi:
> 
> ```text
> aoi_intersection_fraction =
> area(cell ∩ AOI) / area(cell)
> 
> ocean_fraction =
> area((cell ∩ AOI) ∩ ocean_mask) /
> area(cell ∩ AOI)
> 
> land_fraction =
> 1 - ocean_fraction
> ```
> 
> Pastikan mask daratan-lautan berasal dari sumber yang jelas, memiliki resolusi dan ketelitian yang diketahui, serta diuji terhadap pulau kecil dan garis pantai.
> 
> Jika ocean mask tidak lengkap, jangan mengasumsikan `land_fraction = 1 - ocean_fraction` sebagai nilai yang tervalidasi.
> 
> Gunakan equal-area projection yang sesuai atau metode geodesik untuk luas.
> 
> Jangan menggunakan derajat persegi sebagai satuan luas.
> 
> Jangan menggunakan centroid-only test sebagai dasar klasifikasi laut/darat.
> 
> ## 8.3 Reconcile Area Totals
> 
> Verifikasi:
> 
> ```text
> SUM(aoi_intersection_area_km2)
> ≈
> AOI_MASTER_AREA_KM2
> ```
> 
> dan:
> 
> ```text
> SUM(ocean_area_km2)
> +
> SUM(land_area_km2)
> ≈
> SUM(aoi_intersection_area_km2)
> ```
> 
> Residual harus dijelaskan dan dibandingkan dengan toleransi numerik yang ditentukan sebelumnya.
> 
> Jangan mengklaim zero residual jika perbedaan berada di luar toleransi.
> 
> ## 8.4 Cell Classification
> 
> Definisikan secara matematis:
> 
> - `PURE_OCEAN`
> - `COASTAL_BOUNDARY`
> - `LAND_EXCLUDED`
> - `OUTER_AOI_BOUNDARY`
> 
> Jangan menggabungkan kategori batas luar AOI dengan klasifikasi fisik laut/darat.
> 
> ## 8.5 Prigi Regional Sub-AOI
> 
> Gunakan istilah:
> 
> `PRIGI_LOCAL_SUBAOI`
> 
> Jangan menggunakan:
> 
> - Prigi Fleet Domain.
> - Fishing Corridor.
> - Operational Fishing Ground.
> - Fleet Distribution Zone.
> 
> Tidak tersedia bukti koordinat kapal yang cukup untuk mendukung klaim tersebut.
> 
> Sub-AOI hanya merupakan domain analisis lokal di sekitar Prigi.
> 
> **Deliverables:**
> 
> - `GRID_REPRODUCTION_QA.csv`
> - `GRID_CELL_AREA_QA.csv`
> - `GRID_AREA_RECONCILIATION.md`
> - `GRID_CLASSIFICATION_RULES.md`
> - `PRIGI_LOCAL_SUBAOI_JUSTIFICATION.md`
> 
> ---
> 
> # 9. AUDIT F — PHYSICAL OCEANOGRAPHIC FORMULAS
> 
> **Priority: CRITICAL**
> 
> Audit semua persamaan yang dipakai dalam pipeline.
> 
> Jangan hanya menyatakan unit test lolos.
> 
> Untuk setiap variabel, berikan:
> 
> 1. Formula matematis.
> 2. Definisi simbol.
> 3. Satuan setiap variabel.
> 4. Input dataset.
> 5. Preprocessing.
> 6. Coordinate reference.
> 7. Spatial derivative method.
> 8. Boundary handling.
> 9. Numerical implementation.
> 10. Unit test.
> 11. Expected value.
> 12. Actual value.
> 13. Scientific limitation.
> 
> ## 9.1 SST Gradient
> 
> Pastikan gradien dihitung dalam °C/km.
> 
> Gunakan jarak fisik yang benar untuk arah x dan y.
> 
> Perhitungkan perubahan panjang grid longitude terhadap lintang.
> 
> Jangan menggunakan perbedaan derajat sebagai jarak fisik.
> 
> Jangan menggunakan proyeksi lokal untuk seluruh WPPNRI 573 tanpa justifikasi.
> 
> ## 9.2 Current Speed
> 
> Gunakan:
> 
> ```text
> current_speed = sqrt(u² + v²)
> ```
> 
> Pastikan:
> 
> - U dan V memiliki satuan yang sama.
> - Kedalaman sesuai.
> - Waktu pengamatan cocok.
> - Nilai missing tidak dihitung sebagai nol.
> 
> ## 9.3 Wind Stress
> 
> Verifikasi formula vektor:
> 
> ```text
> tau = rho_air * Cd * |U| * U
> ```
> 
> Jelaskan:
> 
> - Air density.
> - Drag coefficient.
> - Wind reference height.
> - Wind speed.
> - Wind vector.
> - Parameterization.
> - Unit N/m².
> 
> Jangan memakai nilai drag coefficient konstan tanpa justifikasi.
> 
> ## 9.4 Ekman Transport and Pumping
> 
> Bedakan secara eksplisit:
> 
> - Ekman transport.
> - Ekman pumping velocity.
> 
> Gunakan definisi:
> 
> ```text
> f = 2 * Omega * sin(latitude)
> ```
> 
> Periksa:
> 
> - Konvensi tanda.
> - Curl wind stress.
> - Spatial derivatives.
> - Beta term.
> - Units.
> - Density.
> - Coordinate orientation.
> - Boundary conditions.
> 
> Jangan mencampur satuan transport m²/s dan velocity m/s.
> 
> Jika menggunakan pendekatan beta-plane atau spherical formulation, jelaskan alasan dan rumus yang dipilih.
> 
> ## 9.5 Chlorophyll-a
> 
> Verifikasi log transformation.
> 
> Bedakan:
> 
> - Arithmetic mean.
> - Geometric mean.
> - Mean of log-transformed observations.
> 
> Pastikan nilai nol, negatif, dan missing ditangani secara ilmiah.
> 
> Sensor flag harus dipertahankan.
> 
> ## 9.6 Bathymetry and Slope
> 
> Verifikasi:
> 
> - Vertical datum.
> - Depth sign.
> - Vertical units.
> - Horizontal units.
> - CRS.
> - Slope calculation.
> - Degree/radian conversion.
> 
> Jangan menyatakan suatu kedalaman sebagai batas neritik atau oseanik tanpa referensi dan definisi operasional.
> 
> Ambang 200 meter harus diperlakukan sebagai parameter klasifikasi yang dipilih, bukan kebenaran universal.
> 
> ## 9.7 Thermal Front and EKE
> 
> Dokumentasikan:
> 
> - Formula.
> - Spatial scale.
> - Temporal averaging.
> - Smoothing.
> - Units.
> - Data limitations.
> 
> Jangan menginterpretasikan thermal front atau EKE sebagai bukti langsung keberadaan ikan.
> 
> ## 9.8 Synthetic Unit Tests
> 
> Buat test case dengan nilai input yang diketahui secara analitis.
> 
> Minimal:
> 
> - Constant field.
> - Linear gradient.
> - Known wind vector.
> - Known current vector.
> - Zero curl.
> - Positive curl.
> - Negative curl.
> - Missing-data boundary.
> - Latitude-dependent grid spacing.
> 
> Bandingkan hasil kode dengan nilai ekspektasi matematis.
> 
> Setiap unit test harus menampilkan input, expected output, actual output, tolerance, dan status.
> 
> **Deliverables:**
> 
> - `PHYSICAL_FORMULA_SPECIFICATION.md`
> - `PHYSICAL_UNIT_TEST_RESULTS.csv`
> - `PHYSICAL_METHOD_REVIEW.md`
> - `PHYSICAL_METHOD_LIMITATIONS.md`
> 
> ---
> 
> # 10. AUDIT G — MACHINE LEARNING LABEL VALIDITY GATE
> 
> **Priority: CRITICAL — MODEL BLOCKER**
> 
> Pertahankan keputusan:
> 
> ```text
> SPECIES_MODEL_NOT_READY
> ```
> 
> untuk:
> 
> - Cakalang — Katsuwonus pelamis.
> - Madidihang — Thunnus albacares.
> - Albakor — Thunnus alalunga.
> 
> ## 10.1 Landing Data Restrictions
> 
> Data pendaratan bulanan PPN Prigi tidak boleh digunakan sebagai:
> 
> - Spatial presence labels.
> - Fishing location labels.
> - Cell-level validation.
> - Habitat model ground truth.
> 
> Jika hanya tersedia data agregat, penggunaannya terbatas pada:
> 
> - Temporal production context.
> - Monthly catch trend.
> - Species composition.
> - Descriptive fisheries statistics.
> 
> ## 10.2 Independent Occurrence Requirements
> 
> Model habitat spesifik spesies hanya dapat dipertimbangkan apabila tersedia:
> 
> - Georeferenced occurrence.
> - Observation date.
> - Species verification.
> - Coordinate quality.
> - Observation provenance.
> - Sampling effort.
> - Spatial coverage.
> - Temporal coverage.
> - Independent validation dataset.
> 
> VBD/AIS/VMS tidak otomatis menunjukkan keberadaan spesies.
> 
> Chlorophyll-a tidak otomatis menunjukkan prey availability.
> 
> SST, current, fronts, dan eddies tidak membuktikan ikan hadir.
> 
> ## 10.3 Permitted Alternative
> 
> Jika data occurrence belum tersedia, modul yang boleh dirancang adalah:
> 
> `OCEANOGRAPHIC ENVIRONMENTAL ZONATION`
> 
> Output harus disebut:
> 
> - Environmental clusters.
> - Oceanographic regimes.
> - Potential oceanographic zones.
> 
> Dilarang menyebut hasil tersebut:
> 
> - Fishing grounds.
> - Nursery grounds.
> - Spawning grounds.
> - Feeding grounds.
> 
> **Deliverable:**
> 
> `ML_LABEL_VALIDITY_GATE.md`
> 
> ---
> 
> # 11. AUDIT H — EVIDENCE AND REPRODUCIBILITY
> 
> **Priority: CRITICAL**
> 
> Semua klaim pada laporan PHASE 1.0-R harus diberi status bukti.
> 
> Gunakan empat status:
> 
> ```text
> ASSERTED_BY_AGENT
> EVIDENCE_PROVIDED
> INDEPENDENTLY_REPRODUCED
> RESEARCHER_APPROVAL
> ```
> 
> Makna:
> 
> - `ASSERTED_BY_AGENT`: klaim tertulis dalam laporan.
> - `EVIDENCE_PROVIDED`: bukti file, kode, metadata, atau log tersedia.
> - `INDEPENDENTLY_REPRODUCED`: auditor menjalankan pemeriksaan independen dan memperoleh hasil yang konsisten.
> - `RESEARCHER_APPROVAL`: peneliti secara eksplisit menerima hasil.
> 
> Keempat status tidak boleh disamakan.
> 
> ## 11.1 Required Evidence
> 
> Untuk setiap pengujian, simpan:
> 
> - Exact script path.
> - Execution command.
> - Runtime and package versions.
> - Input file hash.
> - Output file hash.
> - Stdout.
> - Stderr.
> - Test result.
> - Execution timestamp.
> - Independent auditor notes.
> 
> Untuk GEE, jika pemeriksaan memang menggunakan GEE:
> 
> - Project ID.
> - Collection ID.
> - Script ID atau source file.
> - Task ID jika ada.
> - Execution timestamp.
> - Output metadata.
> - Actual output artifact.
> 
> Jangan mengklaim GEE task berhasil apabila tidak ada bukti task atau hasil aktual.
> 
> ## 11.2 Independent Implementation
> 
> Audit independen harus menggunakan implementasi terpisah dari fungsi baseline.
> 
> Tidak cukup membuat skrip baru yang hanya memanggil fungsi lama.
> 
> Jika hasil audit menggunakan kode yang sama, tandai sebagai:
> 
> `NOT_INDEPENDENTLY_REPRODUCED`
> 
> ## 11.3 Regression Test
> 
> Jika terdapat klaim 15/15 regression tests, verifikasi:
> 
> - Test definitions.
> - Test runner.
> - Actual execution.
> - Test count.
> - Passed.
> - Failed.
> - Skipped.
> - Error logs.
> 
> Jangan hanya mengutip ringkasan PASS.
> 
> ## 11.4 Schema Validation
> 
> Jika `GRID_CELL_SCHEMA.json` tersedia:
> 
> - Validasi sintaks JSON.
> - Validasi JSON Schema.
> - Required fields.
> - Data types.
> - Nullability.
> - Units.
> - Enum values.
> - Unique cell IDs.
> - Coordinate constraints.
> - Geometry constraints.
> - Example records.
> 
> Jangan menyatakan schema tervalidasi jika file atau test output tidak ditemukan.
> 
> **Deliverables:**
> 
> - `EVIDENCE_MANIFEST_SHA256.csv`
> - `INDEPENDENT_TEST_EXECUTION_LOG.md`
> - `REGRESSION_TEST_REPRODUCTION.md`
> - `GRID_SCHEMA_VALIDATION_REPORT.md`
> - `CLAIM_EVIDENCE_MATRIX.csv`
> 
> ---
> 
> # 12. FINAL GATE REASSESSMENT
> 
> Setelah seluruh audit selesai, buat evaluasi:
> 
> ## Gate A — AOI Integrity
> 
> Syarat:
> 
> - Master geometry dapat diverifikasi.
> - Luas geodesik dan equal-area konsisten dalam toleransi yang dijelaskan.
> - Source hash sesuai.
> - Simplification tidak menyebabkan kesalahan kritis.
> - Status batas resmi dijelaskan secara jujur.
> 
> ## Gate B — Data Source Integrity
> 
> Syarat:
> 
> - Dataset dan band terverifikasi.
> - Units dan scale benar.
> - Missing data diketahui.
> - QC rule dapat dipertanggungjawabkan.
> - Sensor transition tidak mengasumsikan kesetaraan.
> - Temporal coverage tersedia untuk 132 bulan.
> 
> ## Gate C — Grid and Physical Method Integrity
> 
> Syarat:
> 
> - Grid dapat direproduksi.
> - Luas interseksi konsisten.
> - Ocean mask dapat dipertanggungjawabkan.
> - Formula fisik terdefinisi lengkap.
> - Unit test numerik independen berhasil.
> - Tidak terdapat klaim resolusi palsu.
> 
> Gunakan status:
> 
> ```text
> PASS
> CONDITIONAL
> FAIL
> NOT_VERIFIABLE
> ```
> 
> Jangan memberikan PASS jika terdapat temuan kritis yang belum terselesaikan.
> 
> Satu temuan kritis yang belum terbukti dapat menyebabkan gate terkait berstatus CONDITIONAL atau NOT_VERIFIABLE.
> 
> ---
> 
> # 13. REQUIRED FINAL DELIVERABLES
> 
> Buat dokumen akhir:
> 
> ```text
> reports/phase_1_1_remediation/final_decision/
> 
> 01_PHASE_1_1_EXECUTIVE_AUDIT_REPORT.md
> 
> 02_AOI_FINAL_VERIFICATION.md
> 
> 03_DATA_SOURCE_FINAL_VERIFICATION.md
> 
> 04_GRID_AND_AREA_FINAL_VERIFICATION.md
> 
> 05_PHYSICAL_METHODOLOGY_FINAL_VERIFICATION.md
> 
> 06_ML_LABEL_VALIDITY_DECISION.md
> 
> 07_REPRODUCIBILITY_AND_EVIDENCE_REPORT.md
> 
> 08_GATE_A_B_C_FINAL_ASSESSMENT.md
> 
> 09_UNRESOLVED_ISSUES_REGISTER.csv
> 
> 10_PHASE_1_1_FINAL_DECISION.md
> ```
> 
> `10_PHASE_1_1_FINAL_DECISION.md` harus memuat:
> 
> 1. Executive conclusion.
> 2. Temuan yang berhasil diselesaikan.
> 3. Temuan yang belum selesai.
> 4. Temuan yang gagal.
> 5. Bukti yang tersedia.
> 6. Bukti yang belum tersedia.
> 7. Gate A result.
> 8. Gate B result.
> 9. Gate C result.
> 10. Gate D status.
> 11. Gate E status.
> 12. Recommendation to researcher.
> 
> ---
> 
> # 14. FINAL DECISION RULES
> 
> Gunakan aturan berikut:
> 
> | Condition | Decision |
> |---|---|
> | Bukti lengkap dan berhasil direproduksi | PASS |
> | Sebagian besar valid tetapi masih ada isu terbatas | CONDITIONAL |
> | Terdapat kesalahan mendasar yang terbukti | FAIL |
> | Bukti tidak tersedia atau tidak dapat diverifikasi | NOT_VERIFIABLE |
> 
> Jangan mengubah status menjadi PASS hanya karena suatu isu sudah didokumentasikan.
> 
> Dokumentasi masalah bukan penyelesaian masalah.
> 
> Jangan menganggap koreksi kode otomatis membuktikan validitas ilmiah.
> 
> Jangan menganggap korelasi tinggi sebagai bukti kesetaraan dua produk satelit atau oseanografi.
> 
> Jangan menganggap data 132 bulan tersedia hanya karena rentang waktu penelitian adalah 132 bulan.
> 
> Jangan menganggap grid lebih halus menghasilkan informasi lebih detail dari data sumber yang resolusinya lebih kasar.
> 
> ---
> 
> # 15. STOP CONDITION — RESEARCHER APPROVAL REQUIRED
> 
> Setelah semua deliverables selesai:
> 
> 1. Hentikan eksekusi.
> 2. Jangan menjalankan pilot.
> 3. Jangan menjalankan full batch.
> 4. Jangan melatih model.
> 5. Jangan membuka Gate D.
> 6. Jangan membuka Gate E.
> 7. Jangan mengubah baseline historis.
> 8. Jangan menyatakan proyek siap produksi.
> 
> Berikan ringkasan hasil dan lokasi seluruh artefak.
> 
> Tunggu instruksi eksplisit dari peneliti.
> 
> **Hanya peneliti yang dapat memberikan persetujuan untuk melanjutkan ke PHASE 2 atau membuka Gate D.**
> 
> ---
> 
> # 16. REQUIRED FINAL RESPONSE FORMAT
> 
> Ketika pekerjaan selesai, jawab dengan struktur:
> 
> ```text
> PHASE 1.1 — FINAL AUDIT SUMMARY
> 
> 1. AOI:
>    Status:
>    Evidence:
>    Unresolved issues:
> 
> 2. Data Sources:
>    Status:
>    Evidence:
>    Unresolved issues:
> 
> 3. Grid:
>    Status:
>    Evidence:
>    Unresolved issues:
> 
> 4. Physical Methodology:
>    Status:
>    Evidence:
>    Unresolved issues:
> 
> 5. ML Label Validity:
>    Status:
>    Evidence:
>    Unresolved issues:
> 
> 6. Reproducibility:
>    Status:
>    Evidence:
>    Unresolved issues:
> 
> 7. Gate Assessment:
>    Gate A:
>    Gate B:
>    Gate C:
>    Gate D:
>    Gate E:
> 
> 8. Final Recommendation:
>    PASS / CONDITIONAL / FAIL / NOT_VERIFIABLE
> 
> 9. Deliverable Locations:
> 
> 10. Researcher Approval Required:
> ```
> 
> **FINAL INSTRUCTION:**
> 
> Prioritize scientific correctness over completion speed. Do not conceal unresolved issues. Do not fabricate evidence. Do not modify the frozen baseline. Stop after Phase 1.1 and wait for researcher review.

#### Prompt #17 — `2026-11-02 15:35:39 WIB` (Step `1884`, Baris Log `1884`)

![Bukti Screenshot Prompt #17](prompt_screenshots/prompt_017.png)

> # PHASE 1.1 CLOSURE & AUTHORIZATION TO EXECUTE PHASE 4.2
> ## SEACAST PRIGI — WPPNRI 573
> ### Full-Year GEE Pilot: January–December 2024
> 
> **DECISION:** APPROVED  
> **PILOT PERIOD:** 2024-01-01 to 2024-12-31  
> **TARGET:** Full-year 12-month GEE pilot  
> **EXECUTION MODE:** Controlled pilot only
> 
> ## 1. RESEARCHER AUTHORIZATION
> 
> Saya menyetujui penutupan Phase 1.1 dan memberikan persetujuan untuk melanjutkan ke pelaksanaan **Phase 4.2 — Full-Year GEE Pilot 2024**.
> 
> Gunakan keputusan dan hasil validasi Phase 1.1 sebagai baseline. Jangan mengulang audit besar, mengubah hasil yang telah diterima, atau membuka kembali temuan yang sudah diselesaikan tanpa bukti adanya masalah baru.
> 
> ## 2. MANDATORY PRE-EXECUTION REMEDIATION
> 
> Sebelum menjalankan pilot, selesaikan hanya tiga pekerjaan berikut:
> 
> 1. **UT-06 Documentation Correction**
>    - Pertahankan nilai aktual `1.755e-05 m/s`.
>    - Koreksi konversi kecepatan vertikal dari `1.68 m/day` menjadi `1.516 m/day` (dibulatkan `1.52 m/day`).
>    - Jangan mengubah hasil pengujian yang sudah PASS.
> 
> 2. **SHA256 Manifest Repair**
>    - Perbaiki hash `ML_LABEL_VALIDITY_GATE.md`.
>    - Buat ulang SHA256 manifest.
>    - Verifikasi seluruh file yang tercantum, kecuali manifest itu sendiri.
>    - Dokumentasikan file yang dikecualikan dari self-hashing.
> 
> 3. **CMEMS Ingestion for September–December 2024**
>    - Siapkan dan ingest data CMEMS untuk September, Oktober, November, dan Desember 2024 ke GEE Asset.
>    - Periksa variabel arus zonal dan meridional, kedalaman, temporal coverage, spatial coverage, dan nilai QA.
>    - Pertahankan metadata:
>      - `source_dataset: CMEMS_GLOBAL_ANALYSISFORECAST_PHY_001_024`
>      - `depth_level_m: 0.494`
>      - `missing_state: SENSOR_FALLBACK`
>    - Jangan menganggap ingestion berhasil sebelum asset benar-benar dapat dibaca dan diperiksa di GEE.
>    - Jika ada bulan atau variabel yang tidak tersedia, tandai secara eksplisit sebagai missing. Jangan membuat data sintetis atau mengisi nilai secara diam-diam.
> 
> ## 3. PILOT DATA CONFIGURATION
> 
> Jalankan pilot selama 12 bulan kalender 2024 dengan konfigurasi berikut:
> 
> | Periode | Dataset arus |
> |---|---|
> | Januari–Agustus 2024 | HYCOM |
> | September–Desember 2024 | CMEMS |
> 
> Gunakan sumber data dan aturan QA yang telah disetujui pada Phase 1.1 untuk variabel lainnya:
> 
> - Chlorophyll-a: MODIS Aqua sebagai sumber utama dan GCOM-C sebagai fallback.
> - Wind: CFSv2.
> - Precipitation: CFSv2.
> - AOI: `AOI_WPP573_MASTER.geojson`.
> - Luas referensi AOI: `933749.49 km²`.
> - Grid: 0.10°.
> - Periode pilot: 12 bulan penuh pada tahun 2024.
> 
> Seluruh data wajib mempertahankan source provenance, sensor, temporal coverage, missing-data flag, dan metadata pemrosesan.
> 
> ## 4. EXECUTION REQUIREMENTS
> 
> Laksanakan pipeline GEE untuk pilot 2024 secara bertahap:
> 
> 1. Validasi kesiapan seluruh input data.
> 2. Validasi AOI dan grid.
> 3. Jalankan preprocessing.
> 4. Jalankan perhitungan variabel oseanografi.
> 5. Bentuk komposit bulanan Januari–Desember 2024.
> 6. Jalankan QA spasial dan temporal.
> 7. Ekspor hasil pilot.
> 8. Susun laporan evaluasi pilot.
> 
> Jangan menjalankan full batch 132 bulan pada tahap ini.
> 
> Jangan menjalankan pelatihan model habitat spesies. Seluruh model spesies tetap berstatus `SPECIES_MODEL_NOT_READY` sampai tersedia data kejadian spesies independen yang memenuhi persyaratan ilmiah.
> 
> ## 5. REQUIRED DELIVERABLES
> 
> Simpan seluruh hasil dalam struktur direktori Phase 4.2 yang konsisten dengan workspace proyek.
> 
> Minimal hasil yang harus tersedia:
> 
> - `PHASE_4_2_EXECUTION_REPORT.md`
> - `PILOT_2024_DATA_AVAILABILITY.csv`
> - `PILOT_2024_MONTHLY_QA.csv`
> - `PILOT_2024_SENSOR_PROVENANCE.csv`
> - `PILOT_2024_GRID_VALIDATION.csv`
> - `PILOT_2024_EXPORT_MANIFEST.md`
> - `PHASE_4_2_ISSUES_AND_LIMITATIONS.md`
> - Updated SHA256 manifest
> 
> Laporan harus menjelaskan:
> - Keberhasilan dan kegagalan setiap tahapan.
> - Ketersediaan data per bulan dan variabel.
> - Pergantian sensor dan dampaknya.
> - Missing pixels dan missing months.
> - Resolusi asli versus resolusi grid analisis.
> - Keterbatasan interpretasi ekologis.
> - Lokasi GEE Assets dan file ekspor yang benar-benar berhasil dibuat.
> 
> ## 6. STOP CONDITIONS
> 
> Hentikan hanya tahapan yang terdampak apabila:
> 
> - CMEMS asset tidak tersedia atau tidak lolos validasi.
> - Data input tidak memiliki variabel atau metadata penting.
> - Perhitungan fisik menghasilkan nilai tidak masuk akal.
> - AOI atau grid tidak konsisten dengan baseline.
> - Ekspor gagal atau hasil tidak dapat dibaca kembali.
> 
> Jangan menghentikan seluruh proyek karena temuan dokumentasi minor yang tidak memengaruhi hasil pilot.
> 
> Jangan memperbaiki masalah dengan membuat data sintetis, menghapus flag sumber, atau mengubah formula tanpa persetujuan.
> 
> ## 7. COMPLETION AND HANDOFF
> 
> Setelah seluruh pekerjaan selesai:
> 
> 1. Sajikan seluruh deliverable.
> 2. Laporkan status setiap bulan Januari–Desember 2024.
> 3. Sajikan daftar kendala yang benar-benar menghambat.
> 4. Berikan keputusan kesiapan untuk tahap berikutnya.
> 
> **STOP setelah Phase 4.2 selesai.**
> 
> Jangan melanjutkan ke full batch 132 bulan atau model spesies sebelum saya memberikan persetujuan tertulis berikutnya.
> 
> **FINAL AUTHORIZATION:**
> 
> Researcher approval granted for the controlled full-year GEE pilot, January–December 2024, under the constraints and governance rules specified above.

#### Prompt #18 — `2026-11-02 16:04:22 WIB` (Step `2060`, Baris Log `2060`)

![Bukti Screenshot Prompt #18](prompt_screenshots/prompt_018.png)

> # PHASE 4.2 — INDEPENDENT AUDIT REMEDIATION & EVIDENCE-BASED VERIFICATION
> ## SEACAST PRIGI — Sistem Intelijen Geospasial Perikanan Pelagis PPN Prigi
> ### WPPNRI 573 | Controlled Remediation of Full-Year GEE Pilot 2024
> 
> **Document ID:** `PHASE-4.2-REMEDIATION-01`  
> **Phase:** 4.2 — Pilot Remediation  
> **Priority:** CRITICAL  
> **Execution Mode:** Controlled Audit Remediation  
> **Target Workspace:** `C:\Users\ThinkPad\.gemini\antigravity\scratch\prigi-pelagis`  
> **Research Period:** January 2015 – December 2025 (132 months)  
> **Current Remediation Scope:** January – December 2024 only (12-month pilot)  
> **Authorization:** Remediation only. No Full Batch execution authorization.
> 
> ---
> 
> # 1. MANDATE AND OBJECTIVE
> 
> You are instructed to execute a controlled technical and scientific remediation of Phase 4.2 Full-Year GEE Pilot 2024 based on an independent audit.
> 
> The pilot has been executed and its deliverables have been reviewed. Several components passed validation, while other components require remediation or additional evidence.
> 
> Your task is NOT to restart the entire pilot, redesign the architecture, or initiate the full research-period analysis.
> 
> Your task is to:
> 
> 1. Preserve every previously validated result.
> 2. Correct documented inconsistencies.
> 3. Complete missing 2024 data ingestion where technically possible.
> 4. Validate the scientific correctness of the derived variables.
> 5. Supply missing primary data exports and independent verification evidence.
> 6. Regenerate affected reports and integrity manifests.
> 7. Produce a final remediation assessment with explicit PASS, CONDITIONAL PASS, or FAIL decisions.
> 
> **Do not declare Phase 4.2 fully validated merely because scripts execute successfully.** Validation must be supported by actual data, metadata, reproducible calculations, and verifiable artifacts.
> 
> # 2. ABSOLUTE EXECUTION BOUNDARIES
> 
> The following restrictions are mandatory.
> 
> ## 2.1 Authorized
> 
> - Inspect existing Phase 4.2 scripts, configuration, reports, CSV files, metadata, and manifests.
> - Reconcile discrepancies in data inventories.
> - Verify GEE collection identifiers and band metadata.
> - Ingest the approved CMEMS data required for September–December 2024.
> - Reprocess affected 2024 current products.
> - Recalculate affected CFSv2 products if necessary.
> - Recalculate spatial validation statistics.
> - Audit upwelling and Ekman pumping calculations.
> - Re-export affected and missing 2024 data products.
> - Regenerate documentation, QA reports, and SHA256 manifests.
> - Run regression tests against the previously accepted baseline.
> 
> ## 2.2 Strictly prohibited
> 
> DO NOT:
> 
> 1. Execute the Full Batch January 2015–December 2025.
> 2. Execute the 132-month production analysis.
> 3. Execute species-specific AI/ML modeling.
> 4. Generate synthetic fish occurrence coordinates.
> 5. Infer actual fishing grounds from oceanographic suitability alone.
> 6. Modify the master AOI geometry without explicit authorization.
> 7. Replace the established 0.10° grid specification without an approved technical justification.
> 8. Delete historical outputs or overwrite accepted baseline artifacts.
> 9. Change scientific methods simply to obtain passing statistics.
> 10. Fill missing oceanographic observations with zero or unsupported interpolation.
> 11. Silently change sensor, collection, scale factor, depth, units, or temporal aggregation.
> 12. Claim that a dataset is available merely because an asset or collection ID exists.
> 13. Mark a validation test PASS without recording its evidence.
> 
> All modifications must be limited to the 2024 pilot and directly affected documentation.
> 
> # 3. BASELINE THAT MUST BE PRESERVED
> 
> Use the following accepted project baseline.
> 
> | Component | Approved specification |
> |---|---|
> | Master AOI | `AOI_WPP573_MASTER.geojson` |
> | Prototype AOI area | 933,749.49 km² |
> | Grid resolution | 0.10° |
> | Grid reference | Existing Phase 1.1 approved grid |
> | Pilot period | January–December 2024 |
> | Full research period | January 2015–December 2025 |
> | HYCOM | January 2015–August 2024 |
> | CMEMS | September 2024 onward, subject to verified asset coverage |
> | HYCOM depth | 0 m |
> | CMEMS depth | 0.494 m |
> | MODIS Aqua | `NASA/OCEANDATA/MODIS-Aqua/L3SMI` |
> | MODIS chlorophyll band | `chlor_a` |
> | GCOM-C fallback | `JAXA/GCOM-C/L3/OCEAN/CHLA/V1` |
> | GCOM-C chlorophyll band | `CHLA_AVE` |
> | CFSv2 baseline | `NOAA/CFSV2/FOR6H_HARMONIZED` |
> | CFSv2 cadence | 6 hours |
> | Current units | m/s |
> | Wind units | m/s |
> | Wind stress units | N/m² |
> | SST units | °C |
> | Chlorophyll units | mg/m³ |
> | Thermal front units | °C/km |
> | Ekman pumping | m/s and/or m/day with explicit conversion |
> 
> **Important:** The approved master AOI and its 1,400 interior holes must remain intact. Do not use the simplified visualization geometry for area calculations.
> 
> If the current workspace contains a conflicting specification, identify the conflict and stop the affected task until its provenance is resolved.
> 
> # 4. REMEDIATION TASK A — HYCOM INVENTORY RECONCILIATION
> 
> ## 4.1 Audit finding
> 
> The pilot inventory reports:
> 
> | Month 2024 | Reported HYCOM frames |
> |---|---:|
> | January | 248 |
> | February | 232 |
> | March | 248 |
> | April | 240 |
> | May | 248 |
> | June | 240 |
> | July | 248 |
> | August | 248 |
> | **Total** | **1,952** |
> 
> However, the execution report records 1,936 frames.
> 
> This creates a discrepancy of 16 frames.
> 
> ## 4.2 Required actions
> 
> 1. Query the actual HYCOM source collection used by the executed pilot.
> 2. Record every source image timestamp.
> 3. Identify duplicate timestamps, missing timestamps, and timestamps outside the requested period.
> 4. Verify whether the 1,952 count represents:
>    - source frames,
>    - valid frames,
>    - frames intersecting the AOI,
>    - or frames remaining after QA filtering.
> 5. Determine the exact reason for the 16-frame difference.
> 6. Reconcile the inventory, monthly QA, and execution report.
> 
> Do not automatically accept 1,952 or 1,936 without independent timestamp evidence.
> 
> ## 4.3 Deliverables
> 
> - `REMEDIATION_HYCOM_TIMESTAMP_INVENTORY.csv`
> - `REMEDIATION_HYCOM_RECONCILIATION.md`
> 
> Required CSV fields:
> 
> `timestamp_utc,year,month,source_collection,source_image_id,intersects_aoi,valid_pixel_count,qa_status,exclusion_reason`
> 
> Acceptance criteria:
> 
> - All source timestamps are unique or explicitly flagged.
> - Monthly counts are reproducible.
> - The execution report and inventory use the same count definition.
> - The 16-frame discrepancy is explained and corrected.
> 
> # 5. REMEDIATION TASK B — CMEMS INGESTION AND CURRENT COVERAGE
> 
> ## 5.1 Audit finding
> 
> HYCOM provides the pilot current data from January through August 2024.
> 
> CMEMS September–December 2024 data is absent from the current pilot asset and monthly QA reports.
> 
> Consequently, four monthly current products contain zero valid cells.
> 
> The previous decision not to fabricate current data is correct and must be preserved.
> 
> ## 5.2 Required actions
> 
> 1. Inspect the previously approved CMEMS ingestion configuration.
> 2. Verify the exact CMEMS source dataset, variable names, units, depth level, temporal coverage, and spatial extent.
> 3. Verify that the approved September–December 2024 CMEMS files are accessible.
> 4. Ingest them into the approved private GEE asset location.
> 5. Record asset IDs and ingestion status.
> 6. Check image timestamps and duplicate records.
> 7. Verify that the data covers the AOI.
> 8. Verify actual valid pixels, not just the existence of the asset.
> 9. Generate monthly composites for September, October, November, and December 2024.
> 10. Recalculate current magnitude and all directly dependent indicators.
> 11. Retain the sensor provenance flag `SENSOR_FALLBACK` for CMEMS-derived products.
> 
> ## 5.3 Scientific constraints
> 
> - Do not claim that CMEMS and HYCOM are identical.
> - Preserve the approved sensor-transition date.
> - Do not use HYCOM outside its verified temporal coverage.
> - Do not fill missing CMEMS pixels with zero.
> - Do not interpolate across missing periods without explicit scientific justification.
> - Do not change the approved CMEMS depth of 0.494 m without a documented source-metadata reason.
> - Preserve source dataset, source timestamp, depth, units, and sensor provenance.
> 
> If CMEMS data cannot be accessed or ingested, do not fabricate an alternative. Report the precise failure and leave the affected monthly product flagged as unavailable.
> 
> ## 5.4 Deliverables
> 
> - `REMEDIATION_CMEMS_INGESTION_REPORT.md`
> - `REMEDIATION_CMEMS_ASSET_INVENTORY.csv`
> - `REMEDIATION_CURRENT_MONTHLY_QA.csv`
> - `REMEDIATION_CURRENT_SENSOR_PROVENANCE.csv`
> 
> Acceptance criteria:
> 
> - All four months are verified against actual source data.
> - Monthly valid-pixel counts are available.
> - Sensor provenance is traceable.
> - No unsupported gap filling occurs.
> - Current monthly QA agrees with exported data.
> 
> # 6. REMEDIATION TASK C — CFSv2 INVENTORY AND COLLECTION COMPLIANCE
> 
> ## 6.1 Audit finding
> 
> Theoretical 2024 CFSv2 frame count:
> 
> `366 days × 4 frames/day = 1,464 frames`
> 
> Reported inventory:
> 
> `1,461 frames`
> 
> Therefore:
> 
> `1,461 / 1,464 × 100 = 99.7951%`
> 
> The monthly report indicates:
> 
> - August: 123 frames instead of 124.
> - December: 122 frames instead of 124.
> 
> Additionally, the pilot provenance references:
> 
> `NOAA/CFSV2/FOR6H`
> 
> while the accepted baseline specifies:
> 
> `NOAA/CFSV2/FOR6H_HARMONIZED`
> 
> ## 6.2 Required actions
> 
> 1. Verify the actual collection used by the pilot.
> 2. Compare the collection metadata against the approved harmonized collection.
> 3. Verify band names, units, scale factors, timestamp conventions, and cadence.
> 4. Identify the three missing timestamps.
> 5. Determine whether these timestamps are absent from the source or excluded by processing.
> 6. Determine whether the collection discrepancy is a real source change, alias, migration, or documentation error.
> 7. Do not silently replace the collection.
> 8. If switching to the harmonized collection is necessary, document the migration and perform an equivalence/regression check on overlapping timestamps.
> 9. Recalculate affected monthly composites only when the source or data actually requires it.
> 10. Preserve extreme but physically plausible wind observations; do not hard-clamp values.
> 
> ## 6.3 Required inventory fields
> 
> `timestamp_utc,source_collection,source_image_id,month,band_u,band_v,valid_pixel_count,qa_status,missing_or_exclusion_reason`
> 
> ## 6.4 Deliverables
> 
> - `REMEDIATION_CFSV2_TIMESTAMP_INVENTORY.csv`
> - `REMEDIATION_CFSV2_COLLECTION_AUDIT.md`
> - `REMEDIATION_CFSV2_MONTHLY_QA.csv`
> 
> Acceptance criteria:
> 
> - All 1,464 theoretical timestamps are accounted for as present, missing, or excluded with evidence.
> - The actual collection identifier is verified.
> - The 99.7951% coverage figure is used if 1,461 is confirmed.
> - No report claims 100% temporal coverage when frames are missing.
> - The collection used is consistent with the approved baseline or has an explicitly approved migration record.
> 
> # 7. REMEDIATION TASK D — SPATIAL GRID AND AREA RECONCILIATION
> 
> ## 7.1 Audit finding
> 
> Current pilot report:
> 
> | Parameter | Area |
> |---|---:|
> | Master AOI | 933,749.49 km² |
> | Grid intersection | 933,641.65 km² |
> | Difference | 107.84 km² |
> | Reported reconciliation | 99.988% |
> 
> The difference is small but unexplained.
> 
> ## 7.2 Required actions
> 
> Recompute the grid-AOI intersection independently using the approved master geometry.
> 
> For each grid cell, retain:
> 
> - grid identifier,
> - geometry,
> - cell area,
> - AOI intersection area,
> - AOI fraction,
> - ocean fraction,
> - valid ocean area,
> - boundary classification,
> - land/water QA status.
> 
> The implementation must distinguish:
> 
> `AOI_FRACTION ≠ OCEAN_FRACTION`
> 
> Do not use centroid-only masking as the final method.
> 
> Do not calculate the total AOI area from the bounding box.
> 
> Use the established equal-area/geodesic approach consistently.
> 
> ## 7.3 Reconciliation
> 
> Calculate:
> 
> `grid_intersection_area_km2 = sum(intersection_area_km2)`
> 
> `area_difference_km2 = master_aoi_area_km2 - grid_intersection_area_km2`
> 
> `reconciliation_pct = grid_intersection_area_km2 / master_aoi_area_km2 × 100`
> 
> Investigate boundary, topology, precision, projection, and rasterization effects.
> 
> Do not force the reconciliation result to 100%.
> 
> Explain the remaining difference quantitatively.
> 
> ## 7.4 Deliverables
> 
> - `REMEDIATION_GRID_CELL_AUDIT.csv`
> - `REMEDIATION_GRID_AREA_RECONCILIATION.md`
> - `REMEDIATION_GRID_VALIDATION_REPORT.md`
> 
> Acceptance criteria:
> 
> - All 8,129 cells are accounted for.
> - AOI and ocean fractions are distinct.
> - Cell intersections are reproducible.
> - The 107.84 km² difference is explained or remains explicitly unresolved.
> - No area is artificially added or removed to obtain a passing score.
> 
> # 8. REMEDIATION TASK E — EKMAN PUMPING AND UPWELLING VALIDATION
> 
> ## 8.1 Audit finding
> 
> The pilot reports upwelling percentages ranging from 38.34% to 93.22%.
> 
> These values require a transparent definition and reproducible denominator.
> 
> ## 8.2 Required actions
> 
> Audit the entire computation chain:
> 
> 1. Wind components.
> 2. Wind speed.
> 3. Wind stress components.
> 4. Wind-stress curl.
> 5. Coriolis parameter.
> 6. Ekman pumping velocity.
> 7. Sign convention.
> 8. Unit conversion.
> 9. Valid-cell masking.
> 10. Upwelling percentage aggregation.
> 
> Verify the actual implemented equations.
> 
> At minimum, document the applicable equations, such as:
> 
> \[
> \tau = \rho_a C_D |\mathbf{U}|\mathbf{U}
> \]
> 
> \[
> w_E = \frac{1}{\rho_w f}
> \left(\frac{\partial \tau_y}{\partial x}-
> \frac{\partial \tau_x}{\partial y}\right)
> \]
> 
> The exact implementation must be checked against the project's approved physical methodology, not merely copied from this prompt.
> 
> ## 8.3 Southern Hemisphere sign convention
> 
> WPPNRI 573 is in the Southern Hemisphere, where the Coriolis parameter is negative.
> 
> Verify whether the sign convention correctly interprets upward and downward Ekman pumping.
> 
> Do not label positive values as upwelling without confirming the actual sign convention and vertical velocity definition.
> 
> Near the equator, evaluate numerical stability and the validity of the formulation as the Coriolis parameter approaches zero.
> 
> Do not hide unstable values through arbitrary clamping.
> 
> ## 8.4 Upwelling percentage
> 
> Explicitly define:
> 
> - the upwelling threshold,
> - the sign convention,
> - the valid ocean-cell mask,
> - the valid-data mask,
> - the denominator,
> - monthly aggregation rules,
> - handling of missing data.
> 
> The denominator must not include cells with invalid or unavailable physical inputs.
> 
> Report both:
> 
> - valid cells,
> - cells classified as upwelling.
> 
> If no scientifically approved threshold exists, report continuous Ekman pumping values and classify the categorical upwelling percentage as NOT VALIDATED.
> 
> ## 8.5 Unit conversion regression
> 
> Retain the correction established in the previous physical unit-test audit:
> 
> `1.755 × 10^-5 m/s = 1.51632 m/day`
> 
> Do not reproduce the incorrect 1.68 m/day value.
> 
> ## 8.6 Deliverables
> 
> - `REMEDIATION_EKMAN_METHOD_AUDIT.md`
> - `REMEDIATION_EKMAN_MONTHLY_QA.csv`
> - `REMEDIATION_UPWELLING_CLASSIFICATION_AUDIT.csv`
> - `REMEDIATION_EKMAN_UNIT_TESTS.csv`
> 
> Acceptance criteria:
> 
> - All equations and units are explicit.
> - Sign convention is physically correct.
> - The equatorial stability limitation is documented.
> - Threshold and denominator are reproducible.
> - Unit tests pass.
> - Unsupported categorical claims are removed.
> 
> # 9. REMEDIATION TASK F — PRIMARY EXPORT AND DATA INTEGRITY
> 
> ## 9.1 Audit finding
> 
> The previous export manifest references:
> 
> `PILOT_2024_WPP573_R010_12MONTHS.csv`
> 
> Reported size:
> 
> `69,348,645 bytes`
> 
> However, the primary file and the 12 monthly CSV exports were not included in the audit ZIP.
> 
> Their content and integrity therefore remain independently unverified.
> 
> ## 9.2 Required actions
> 
> Locate the original exported files.
> 
> Do not regenerate them automatically if their original versions are available and valid.
> 
> For each file:
> 
> 1. Verify existence.
> 2. Record file size.
> 3. Calculate SHA256.
> 4. Inspect CSV schema.
> 5. Validate row count.
> 6. Validate month and grid coverage.
> 7. Check duplicate keys.
> 8. Check missing values.
> 9. Check numeric ranges and units.
> 10. Compare statistics with monthly QA reports.
> 
> Expected theoretical row count, if all 8,129 grid cells are represented for every month:
> 
> `8,129 × 12 = 97,548 rows`
> 
> This is an expectation to test, not a value to force.
> 
> If the actual schema excludes some cells or records, explain the design and calculate the correct expected row count.
> 
> Validate unique keys using the actual schema, ideally:
> 
> `grid_id + year + month`
> 
> If multiple records per grid/month are intentional, document the actual primary key.
> 
> ## 9.3 Required exports
> 
> - `PILOT_2024_WPP573_R010_12MONTHS.csv`
> - `PILOT_2024_MONTHLY_01.csv`
> - `PILOT_2024_MONTHLY_02.csv`
> - `PILOT_2024_MONTHLY_03.csv`
> - `PILOT_2024_MONTHLY_04.csv`
> - `PILOT_2024_MONTHLY_05.csv`
> - `PILOT_2024_MONTHLY_06.csv`
> - `PILOT_2024_MONTHLY_07.csv`
> - `PILOT_2024_MONTHLY_08.csv`
> - `PILOT_2024_MONTHLY_09.csv`
> - `PILOT_2024_MONTHLY_10.csv`
> - `PILOT_2024_MONTHLY_11.csv`
> - `PILOT_2024_MONTHLY_12.csv`
> 
> Include actual raster products and their metadata if they are part of the pilot's intended deliverables.
> 
> Do not substitute screenshots or summary tables for primary data exports.
> 
> ## 9.4 Deliverables
> 
> - `REMEDIATION_EXPORT_INTEGRITY_REPORT.md`
> - `REMEDIATION_EXPORT_SCHEMA_AUDIT.csv`
> - `REMEDIATION_EXPORT_SHA256.csv`
> - `REMEDIATION_PRIMARY_EXPORT_MANIFEST.md`
> 
> Acceptance criteria:
> 
> - Primary files are present.
> - Every listed file can be opened and inspected.
> - File sizes and hashes match actual files.
> - Row counts and unique-key checks are reproducible.
> - QA statistics can be reconciled with primary data.
> 
> # 10. REMEDIATION TASK G — REGRESSION AND BASELINE PROTECTION
> 
> Before modifying or regenerating any output:
> 
> 1. Record the original baseline file hashes.
> 2. Copy or version the accepted baseline.
> 3. Identify which outputs are affected by each remediation.
> 4. Re-run the 15 previously accepted Phase 4.1.1 regression tests.
> 5. Re-run the nine physical unit tests.
> 6. Add new tests for HYCOM, CMEMS, CFSv2, grid reconciliation, and Ekman calculations.
> 7. Compare unaffected outputs against the original baseline.
> 
> The earlier UT-06 conversion correction must be reflected in documentation.
> 
> Do not overwrite the original baseline.
> 
> Deliverables:
> 
> - `REMEDIATION_REGRESSION_TEST_REPORT.md`
> - `REMEDIATION_BASELINE_COMPARISON.csv`
> - `REMEDIATION_CHANGED_FILES.csv`
> 
> Any changed output must have a clear reason, source, timestamp, and hash.
> 
> # 11. REQUIRED FINAL DELIVERABLE PACKAGE
> 
> Create a separate directory:
> 
> `reports/phase_4_2_remediation/`
> 
> Preserve the original Phase 4.2 directory.
> 
> The directory must contain:
> 
> 1. `PHASE_4_2_REMEDIATION_EXECUTIVE_REPORT.md`
> 2. `REMEDIATION_HYCOM_TIMESTAMP_INVENTORY.csv`
> 3. `REMEDIATION_HYCOM_RECONCILIATION.md`
> 4. `REMEDIATION_CMEMS_INGESTION_REPORT.md`
> 5. `REMEDIATION_CMEMS_ASSET_INVENTORY.csv`
> 6. `REMEDIATION_CURRENT_MONTHLY_QA.csv`
> 7. `REMEDIATION_CURRENT_SENSOR_PROVENANCE.csv`
> 8. `REMEDIATION_CFSV2_TIMESTAMP_INVENTORY.csv`
> 9. `REMEDIATION_CFSV2_COLLECTION_AUDIT.md`
> 10. `REMEDIATION_CFSV2_MONTHLY_QA.csv`
> 11. `REMEDIATION_GRID_CELL_AUDIT.csv`
> 12. `REMEDIATION_GRID_AREA_RECONCILIATION.md`
> 13. `REMEDIATION_GRID_VALIDATION_REPORT.md`
> 14. `REMEDIATION_EKMAN_METHOD_AUDIT.md`
> 15. `REMEDIATION_EKMAN_MONTHLY_QA.csv`
> 16. `REMEDIATION_UPWELLING_CLASSIFICATION_AUDIT.csv`
> 17. `REMEDIATION_EKMAN_UNIT_TESTS.csv`
> 18. `REMEDIATION_EXPORT_INTEGRITY_REPORT.md`
> 19. `REMEDIATION_EXPORT_SCHEMA_AUDIT.csv`
> 20. `REMEDIATION_EXPORT_SHA256.csv`
> 21. `REMEDIATION_PRIMARY_EXPORT_MANIFEST.md`
> 22. `REMEDIATION_REGRESSION_TEST_REPORT.md`
> 23. `REMEDIATION_BASELINE_COMPARISON.csv`
> 24. `REMEDIATION_CHANGED_FILES.csv`
> 25. `REMEDIATION_SHA256SUMS.txt`
> 
> Also include the actual primary CSV exports and relevant raster products in a separate `data/` subdirectory or an appropriately documented archive.
> 
> Do not create empty placeholder deliverables. If an item cannot be generated, explicitly record why and mark its validation status accordingly.
> 
> # 12. FINAL QUALITY GATE
> 
> Evaluate the remediation using the following status definitions.
> 
> ### PASS
> 
> - Actual source data and output files are independently verifiable.
> - Required calculations are scientifically correct.
> - Temporal and spatial coverage is documented.
> - Inventory and reports are consistent.
> - Regression tests pass.
> - No unresolved critical issue remains.
> 
> ### CONDITIONAL PASS
> 
> - No scientific integrity violation exists.
> - Some noncritical issue remains.
> - The limitation is explicit and does not compromise the intended next step.
> - Any condition requiring completion before Full Batch is clearly identified.
> 
> ### FAIL
> 
> - Critical data or provenance is unavailable.
> - Scientific equations or units are incorrect.
> - Spatial integrity is compromised.
> - Primary exports cannot be verified.
> - Results are inconsistent or irreproducible.
> - A critical issue is concealed or unsupported.
> 
> For each task A–G, provide:
> 
> - finding,
> - remediation action,
> - evidence,
> - affected files,
> - test results,
> - residual limitations,
> - status.
> 
> Then provide an overall decision.
> 
> **A PASS on individual subtasks does not automatically imply overall PASS.** All critical acceptance criteria must be satisfied.
> 
> # 13. FULL BATCH AUTHORIZATION — EXPLICITLY WITHHELD
> 
> Even if all remediation tasks pass, this instruction does NOT authorize Full Batch execution.
> 
> The final report must end with:
> 
> `PHASE_4_2_REMEDIATION_STATUS: [PASS / CONDITIONAL_PASS / FAIL]`
> 
> `FULL_BATCH_132_MONTHS_AUTHORIZATION: NOT_GRANTED`
> 
> `SPECIES_AI_ML_AUTHORIZATION: NOT_GRANTED`
> 
> `AWAITING_RESEARCHER_WRITTEN_APPROVAL: TRUE`
> 
> Stop execution after generating the complete remediation package and final quality-gate report.
> 
> Do not proceed to Phase 4.3 or any subsequent production phase.
> 
> # 14. FINAL INSTRUCTION
> 
> Work conservatively and scientifically.
> 
> Preserve validated outputs. Correct only demonstrated problems. Distinguish source-data absence from processing failure. Distinguish a successful script execution from a scientifically valid result.
> 
> Never manufacture evidence, fabricate missing observations, or declare an unverified deliverable complete.
> 
> The objective is not to make the audit report look successful.
> 
> The objective is to establish whether the 2024 pilot is genuinely reliable enough to serve as the technical foundation for the 132-month research analysis.
> 
> **Execute controlled remediation only. Stop and await researcher review.**

#### Prompt #19 — `2026-11-02 16:51:22 WIB` (Step `2118`, Baris Log `2118`)

![Bukti Screenshot Prompt #19](prompt_screenshots/prompt_019.png)

> STOP AND HOLD — GRID BASELINE VERIFICATION REQUIRED.
> 
> The current execution reports an area reconciliation analysis over 17,280 grid cells.
> 
> The previously validated Phase 4.2 baseline contains exactly 8,129 grid cells:
> - Pure ocean: 7,166
> - Coastal boundary: 501
> - Outer AOI boundary: 462
> - Resolution: 0.10°
> 
> Before proceeding, clarify the following:
> 
> 1. Is 17,280 the total candidate rectangular grid before AOI clipping, or the final analysis grid?
> 2. What exact grid resolution, CRS, extent, origin, and row/column dimensions produced 17,280 cells?
> 3. How many of the 17,280 cells actually intersect the approved master AOI?
> 4. How many cells are fully outside the AOI?
> 5. Was the original 8,129-cell Phase 4.2 grid loaded, replaced, or regenerated?
> 6. Why is the reconciliation process using 17,280 cells instead of the previously validated 8,129-cell grid?
> 7. Has any existing baseline file been overwritten or modified?
> 
> MANDATORY:
> - Do not overwrite the original 8,129-cell baseline.
> - Do not export downstream products using the 17,280-cell grid.
> - Do not alter grid resolution or geometry.
> - Preserve all current intermediate outputs for inspection.
> - Provide the grid-generation script, configuration, and cell-count breakdown.
> 
> Resume only after the researcher has reviewed and explicitly approved the grid specification.
> 
> This is a baseline-integrity checkpoint, not authorization to redesign the spatial grid.

#### Prompt #20 — `2026-11-02 17:08:39 WIB` (Step `2129`, Baris Log `2129`)

![Bukti Screenshot Prompt #20](prompt_screenshots/prompt_020.png)

> GRID BASELINE FORENSIC REVIEW — READ ONLY.
> 
> The Phase 1.1 SHA256 manifest has been provided for review.
> 
> Before resuming any Phase 4.2 remediation, perform a READ-ONLY comparison of the original approved grid baseline against the currently reported 17,280-cell reconciliation process.
> 
> Inspect these exact files:
> 
> 1. reports/phase_1_1_remediation/03_grid/GRID_CELL_AREA_QA.csv
> 2. reports/phase_1_1_remediation/03_grid/GRID_REPRODUCTION_QA.csv
> 3. reports/phase_1_1_remediation/03_grid/GRID_AREA_RECONCILIATION.md
> 4. reports/phase_1_1_remediation/06_reproducibility/GRID_SCHEMA_VALIDATION_REPORT.md
> 
> Report:
> 
> - Original grid cell count.
> - Original resolution, CRS, extent, origin, and dimensions.
> - Original grid-generation method.
> - Current 17,280-cell grid resolution, CRS, extent, origin, and dimensions.
> - Whether 17,280 represents candidate cells, AOI-intersecting cells, or final analysis cells.
> - Exact relationship between the 17,280 cells and the approved baseline.
> - Whether any original grid files were modified or overwritten.
> - SHA256 comparison against the supplied Phase 1.1 manifest.
> 
> Do not generate, modify, export, or overwrite any data.
> 
> Do not resume the remediation pipeline.
> 
> Return only a forensic comparison report with supporting file references and calculations.
> 
> Maintain STOP AND HOLD until explicit researcher approval.

#### Prompt #21 — `2026-11-02 17:13:46 WIB` (Step `2154`, Baris Log `2154`)

![Bukti Screenshot Prompt #21](prompt_screenshots/prompt_021.png)

> # MASTER EXECUTION PROMPT — SEACAST PRIGI
> ## GEE PRODUCTION SCRIPT DEVELOPMENT | 2015–2025
> ### Transition from Phase 4.2 to Spatial-Temporal Analysis Implementation
> 
> **PROJECT:** SEACAST PRIGI — Sistem Intelijen Geospasial Perikanan Pelagis PPN Prigi  
> **STUDY AREA:** WPPNRI 573  
> **STUDY PERIOD:** January 2015 – December 2025 (132 months)  
> **TARGET PLATFORM:** Google Earth Engine (GEE) JavaScript API  
> **WORKSPACE:** `C:\Users\ThinkPad\.gemini\antigravity\scratch\prigi-pelagis`
> 
> ---
> 
> # 1. INSTRUKSI UTAMA
> 
> Mulai tahap pembangunan **GEE Production Script 2015–2025** untuk SEACAST PRIGI.
> 
> Arah pekerjaan sekarang adalah implementasi teknis pengolahan data oseanografi, analisis spasial-temporal, agregasi grid, dan persiapan keluaran penelitian menggunakan Google Earth Engine.
> 
> Jangan kembali membuat audit forensik grid yang sudah diselesaikan.
> 
> Jangan mengulang Phase 1.1, Phase 2, Phase 3, atau Phase 4.1.1.
> 
> Jangan membuat dokumen konseptual baru yang tidak diperlukan untuk implementasi kode.
> 
> Prioritaskan menghasilkan kode JavaScript GEE yang:
> - Menggunakan dataset dan aset yang benar-benar tersedia.
> - Mematuhi metodologi ilmiah dan spesifikasi spasial proyek.
> - Dapat dibuka dan dijalankan di GEE Code Editor.
> - Memiliki mekanisme QA/QC, provenance, dan penanganan data hilang.
> - Dapat memproses periode penelitian 132 bulan.
> - Menghasilkan keluaran spasial-temporal yang dapat digunakan untuk analisis penelitian.
> 
> **PENTING: Pada tahap ini, pembangunan kode, pemeriksaan sintaks, pengujian terbatas, dan validasi logika diperbolehkan. Eksekusi Full Batch 132 bulan dan ekspor produksi belum mendapatkan persetujuan.**
> 
> ---
> 
> # 2. KEPUTUSAN BASELINE YANG WAJIB DIPATUHI
> 
> Gunakan hasil Phase 1.1 sebagai baseline resmi proyek.
> 
> ## 2.1 AOI
> 
> Master AOI:
> `AOI_WPP573_MASTER.geojson`
> 
> Acuan luas:
> - EPSG:6933: 933,749.49 km².
> - Geodesic WGS84: 933,750.90 km².
> - Perbedaan: 1.41 km² atau sekitar 0.00015%.
> 
> Gunakan master AOI untuk seluruh perhitungan spasial dan luas.
> 
> Jangan menggunakan geometri simplified untuk perhitungan luas atau analisis spasial utama.
> 
> ## 2.2 Grid baseline
> 
> Grid analisis final:
> - Total active marine cells: **8,129**.
> - Pure ocean cells: 7,166.
> - Coastal boundary cells: 501.
> - Outer AOI boundary cells: 462.
> - Candidate bounding-box cells: 17,280.
> - Outside cells: 9,151.
> - Resolusi: 0.10° × 0.10°.
> - CRS geografis: EPSG:4326.
> - Equal-area calculation: EPSG:6933.
> - Matriks induk: 240 kolom × 72 baris.
> 
> Persamaan baseline:
> 
> `17,280 candidate cells = 8,129 active marine cells + 9,151 outside cells`
> 
> **17,280 bukan jumlah sel analisis final.**
> 
> Gunakan hanya 8,129 active marine cells untuk agregasi dan keluaran analisis.
> 
> Jangan membangun ulang grid, mengubah origin, mengubah resolusi, atau menggeser geometri.
> 
> Gunakan file dan GEE Asset grid yang sudah ada. Identifikasi lokasi aset aktual dari dokumentasi dan konfigurasi workspace. Jangan mengarang Asset ID.
> 
> ## 2.3 Integritas baseline
> 
> Empat file berikut telah dinyatakan cocok dengan SHA-256 manifest Phase 1.1:
> 
> 1. `GRID_CELL_AREA_QA.csv`
> 2. `GRID_REPRODUCTION_QA.csv`
> 3. `GRID_AREA_RECONCILIATION.md`
> 4. `GRID_SCHEMA_VALIDATION_REPORT.md`
> 
> Status isu grid: **CLOSED — ACCEPTED**.
> 
> Jangan memodifikasi atau menimpa artefak Phase 1.1.
> 
> ---
> 
> # 3. INVENTARIS DATA DAN SUMBER DATA
> 
> Sebelum menulis kode, baca dokumentasi inventaris data dan konfigurasi dataset yang sudah ada di workspace.
> 
> Gunakan sumber data yang sudah ditetapkan dalam proyek. Jangan mengganti dataset tanpa alasan ilmiah dan dokumentasi.
> 
> Dataset yang telah memiliki catatan verifikasi:
> 
> | Parameter | Dataset / Sumber | Ketentuan |
> |---|---|---|
> | Chlorophyll-a | MODIS Aqua L3SMI | Band `chlor_a`, mg/m³ |
> | Chlorophyll-a fallback | GCOM-C L3 CHLA | Band `CHLA_AVE`, verifikasi scale factor |
> | Arus laut | HYCOM GLBy0.08 | Periode sampai Agustus 2024 |
> | Arus laut fallback | CMEMS GLOBAL ANALYSISFORECAST | September 2024–Desember 2025, kedalaman 0.494 m |
> | Angin | NOAA CFSv2 FOR6H_HARMONIZED | Resolusi native sekitar 0.205° |
> | SST | Gunakan dataset SST yang telah disetujui dalam inventaris proyek | Jangan memilih atau mengarang dataset baru tanpa verifikasi |
> 
> ## 3.1 MODIS dan GCOM-C
> 
> MODIS Aqua:
> - Collection: `NASA/OCEANDATA/MODIS-Aqua/L3SMI`
> - Band: `chlor_a`
> - Unit: mg/m³
> - Scale: 1
> - Offset: 0
> - Resolusi: sekitar 0.04166667°.
> 
> GCOM-C:
> - Collection: `JAXA/GCOM-C/L3/OCEAN/CHLA/V1` atau versi yang telah ditetapkan dalam inventaris proyek.
> - Band: `CHLA_AVE`
> - Unit: mg/m³.
> - Scale factor tercatat 0.0016, tetapi wajib diverifikasi terhadap metadata koleksi aktual sebelum diterapkan.
> - Jangan melakukan double scaling.
> 
> Gunakan fallback secara transparan. Setiap observasi harus memiliki informasi sensor dan provenance.
> 
> Status fallback wajib dapat dibedakan dari data primer.
> 
> ## 3.2 HYCOM dan CMEMS
> 
> HYCOM:
> - Collection: `HYCOM/GLBy0.08` sesuai Asset ID dan nama koleksi aktual yang telah diverifikasi.
> - Periode: Januari 2015–Agustus 2024.
> - Kedalaman: 0 m sesuai baseline proyek.
> 
> CMEMS:
> - Dataset: `CMEMS_GLOBAL_ANALYSISFORECAST_PHY_001_024`.
> - Periode: September 2024–Desember 2025.
> - Kedalaman: 0.494 m.
> 
> Ketentuan:
> - Jangan mengambil HYCOM September 2024 sebagai data bulanan yang valid jika data sumber tidak tersedia.
> - Jangan mencampur HYCOM dan CMEMS seolah-olah identik.
> - Pertahankan `source_dataset`, `depth_level_m`, `missing_state`, dan provenance.
> - Jangan mengarang nilai untuk bulan yang tidak tersedia.
> - Gunakan harmonisasi yang telah ditetapkan dan dokumentasikan keterbatasannya.
> 
> ## 3.3 CFSv2
> 
> Gunakan:
> `NOAA/CFSV2/FOR6H_HARMONIZED`
> 
> Band yang telah teridentifikasi:
> - `u-component_of_wind_height_above_ground`
> - `v-component_of_wind_height_above_ground`
> - `Precipitation_rate_surface_6_Hour_Average`
> 
> Resolusi native sekitar 0.205°.
> 
> Ketentuan:
> - Pertahankan cadence 6 jam.
> - Agregasikan menjadi statistik bulanan sesuai metodologi.
> - Jangan menganggap semua 1,464 frame teoretis 2024 tersedia.
> - Lakukan QA timestamp dan valid-pixel.
> - Jangan melakukan hard clipping nilai angin ±30 m/s atau ±35 m/s tanpa dasar ilmiah.
> - Nilai ekstrem harus ditandai dan diperiksa, bukan otomatis dihapus.
> 
> ## 3.4 SST
> 
> Sebelum implementasi SST:
> 1. Identifikasi koleksi yang sudah disetujui.
> 2. Verifikasi band, unit, skala, offset, resolusi, temporal cadence, dan periode ketersediaan.
> 3. Verifikasi QA dan cloud/quality flags.
> 4. Pastikan metode agregasi bulanan sesuai sifat dataset.
> 5. Jika dataset tidak tersedia atau tidak tercatat dalam inventaris, buat status `SOURCE_NOT_CONFIGURED`.
> 
> Jangan mengganti sumber SST secara sepihak.
> 
> ---
> 
> # 4. TUJUAN PEMBANGUNAN GEE SCRIPT
> 
> Bangun satu sistem pengolahan terintegrasi dengan komponen berikut.
> 
> ## MODULE 01 — PROJECT CONFIGURATION
> 
> Berisi:
> - AOI Asset ID.
> - Grid Asset ID.
> - Dataset Asset ID.
> - Study period.
> - Parameter temporal.
> - Parameter spasial.
> - Export configuration.
> - QA/QC thresholds.
> - Mode eksekusi.
> 
> Gunakan konfigurasi terpusat agar perubahan parameter tidak perlu dilakukan pada banyak bagian kode.
> 
> Tetapkan mode awal:
> 
> `EXECUTION_MODE = "DEVELOPMENT"`
> 
> `ENABLE_FULL_BATCH = false`
> 
> `ENABLE_PRODUCTION_EXPORT = false`
> 
> `ENABLE_ASSET_WRITE = false`
> 
> Jangan aktifkan mode produksi secara otomatis.
> 
> ## MODULE 02 — AOI AND GRID INITIALIZATION
> 
> - Load master AOI.
> - Load grid final 8,129 sel.
> - Verifikasi jumlah feature.
> - Verifikasi field ID unik.
> - Verifikasi geometri dan klasifikasi sel.
> - Pertahankan `grid_id` yang sudah ada.
> - Jangan membuat grid baru.
> 
> Jika GEE Asset belum tersedia, buat konfigurasi integrasi dan dokumentasikan langkah impor yang diperlukan. Jangan menganggap file lokal otomatis dapat diakses oleh GEE.
> 
> ## MODULE 03 — TEMPORAL DATA PROCESSING
> 
> Bangun fungsi agregasi bulanan untuk periode:
> 
> `2015-01-01` sampai `2025-12-31`
> 
> Total: 132 bulan.
> 
> Setiap fungsi wajib:
> - Menentukan rentang waktu awal dan akhir bulan dengan benar.
> - Mengambil citra yang benar-benar tersedia.
> - Memeriksa jumlah observasi.
> - Memeriksa valid pixel.
> - Menghitung statistik bulanan yang relevan.
> - Mempertahankan timestamp dan metadata sumber.
> - Menghasilkan status ketersediaan data.
> 
> Gunakan kalender bulanan yang konsisten. Bulan tanpa data harus tetap tercatat dalam keluaran QA.
> 
> Jangan menghilangkan bulan yang kosong dari kalender analisis.
> 
> ## MODULE 04 — OCEANOGRAPHIC PARAMETERS
> 
> Implementasikan parameter berikut.
> 
> ### A. Sea Surface Temperature
> 
> Keluaran minimum:
> - SST monthly mean.
> - SST monthly minimum.
> - SST monthly maximum.
> - SST monthly standard deviation.
> - Valid observation count.
> - Valid pixel count.
> 
> Pertahankan unit °C.
> 
> ### B. Chlorophyll-a
> 
> Keluaran minimum:
> - Chlorophyll-a monthly mean.
> - Median.
> - Minimum.
> - Maximum.
> - Standard deviation.
> - Observation count.
> - Sensor source.
> - Fallback status.
> 
> Pertahankan unit mg/m³.
> 
> Perhatikan distribusi chlorophyll-a yang cenderung skewed. Jangan menggunakan log transformation tanpa menyimpan nilai asli dan mendokumentasikan transformasinya.
> 
> ### C. Ocean Current
> 
> Keluaran minimum:
> - U current.
> - V current.
> - Current speed.
> - Current direction jika definisi dan konvensinya sudah ditetapkan.
> - Monthly mean.
> - Valid observation count.
> - Source dataset.
> - Depth level.
> - Missing-state information.
> 
> Rumus kecepatan arus:
> 
> `current_speed = sqrt(u² + v²)`
> 
> Jangan menghitung kecepatan rata-rata dengan cara yang menghilangkan perbedaan antara magnitudo vektor rata-rata dan rata-rata magnitudo. Jika keduanya dihitung, simpan sebagai variabel berbeda.
> 
> ### D. Wind and Wind Stress
> 
> Keluaran minimum:
> - U wind.
> - V wind.
> - Wind speed.
> - Wind direction jika konvensinya jelas.
> - Wind stress U.
> - Wind stress V.
> - Wind stress magnitude.
> - Monthly mean.
> - Valid observation count.
> 
> Gunakan formulasi wind stress yang konsisten dengan baseline:
> 
> `tau = rho_air * Cd * |U| * U`
> 
> Verifikasi nilai `rho_air` dan `Cd` terhadap konfigurasi yang telah disetujui.
> 
> Jangan menggunakan formula yang berbeda antarbulan tanpa dokumentasi.
> 
> ### E. Thermal Front Detection
> 
> Turunkan thermal front dari SST.
> 
> Persyaratan:
> - Gunakan gradien suhu spasial.
> - Perhitungkan jarak fisik antarpixel.
> - Nyatakan hasil dalam °C/km.
> - Jangan menggunakan gradien per derajat sebagai pengganti gradien fisik.
> - Tangani variasi jarak longitudinal terhadap lintang.
> - Dokumentasikan metode dan threshold.
> - Jangan menyebut thermal front sebagai bukti langsung keberadaan ikan.
> 
> ### F. Ekman Transport and Ekman Pumping
> 
> Implementasikan hanya jika seluruh variabel dan formulasi telah tervalidasi.
> 
> Persyaratan:
> - Wind stress U dan V.
> - Wind stress curl.
> - Coriolis parameter.
> - Parameter densitas air laut.
> - Konsistensi unit.
> - Konvensi tanda upwelling dan downwelling.
> - Penanganan nilai Coriolis mendekati nol.
> 
> Gunakan formulasi dan unit yang konsisten.
> 
> Hasil kecepatan vertikal wajib disimpan dalam m/s. Konversi ke m/day hanya untuk penyajian tambahan.
> 
> Jangan menggunakan threshold universal yang tidak memiliki dasar ilmiah.
> 
> Jangan menyebut hasil Ekman pumping sebagai pengukuran langsung upwelling biologis.
> 
> ---
> 
> # 5. SPATIAL GRID AGGREGATION
> 
> Agregasikan seluruh parameter bulanan ke 8,129 grid cells.
> 
> Untuk setiap kombinasi `grid_id × month`, simpan:
> - Grid ID.
> - Grid class.
> - Month.
> - Year.
> - Parameter values.
> - Valid pixel count.
> - Valid observation count.
> - Source dataset.
> - Sensor.
> - Missing state.
> - QA flags.
> - Processing version.
> 
> Gunakan reducer dan skala yang sesuai dengan resolusi native setiap dataset.
> 
> **Dilarang menganggap resampling dataset beresolusi kasar ke 0.10° sebagai penambahan informasi spasial.**
> 
> Untuk data native yang lebih kasar:
> - Dokumentasikan resolusi asli.
> - Gunakan agregasi spasial yang sesuai.
> - Jangan mengklaim resolusi efektif lebih tinggi daripada data sumber.
> 
> Untuk sel pesisir dan sel batas AOI:
> - Pertahankan informasi luas interseksi.
> - Hindari penggunaan centroid sebagai satu-satunya dasar validasi laut/darat.
> - Jangan memasukkan piksel daratan sebagai observasi laut yang valid.
> 
> Perhatikan kapasitas komputasi GEE. Hindari memaksakan seluruh 132 bulan × 8,129 sel × seluruh parameter ke dalam satu operasi yang berisiko memory limit atau timeout.
> 
> Bangun mekanisme pemrosesan bertahap dan dapat dilanjutkan.
> 
> ---
> 
> # 6. QUALITY CONTROL DAN MISSING DATA
> 
> Buat QA/QC untuk setiap parameter dan bulan.
> 
> Minimal status:
> - `VALID`
> - `PARTIAL_DATA`
> - `NO_SOURCE_DATA`
> - `NO_VALID_PIXELS`
> - `SOURCE_FALLBACK`
> - `INVALID_SOURCE_FLAG`
> - `PROCESSING_ERROR`
> - `SOURCE_NOT_CONFIGURED`
> 
> Jangan:
> - Mengisi data kosong dengan nol.
> - Mengisi data hilang dengan rata-rata regional tanpa metodologi.
> - Menginterpolasi data secara otomatis tanpa persetujuan.
> - Menghapus bulan kosong dari tabel.
> - Mengklaim data valid hanya berdasarkan keberadaan timestamp.
> - Menganggap seluruh sel memiliki kualitas data yang sama.
> 
> Buat tabel QA bulanan untuk 132 bulan.
> 
> Setiap parameter harus mempunyai indikator:
> - Expected observations.
> - Available observations.
> - Valid observations.
> - Missing observations.
> - Valid grid cells.
> - Invalid grid cells.
> - Data source.
> - QA status.
> 
> Jika data tidak tersedia, catat dengan status yang benar dan pertahankan nilai sebagai null/masked.
> 
> ---
> 
> # 7. OUTPUT YANG HARUS DIHASILKAN
> 
> Bangun struktur output yang konsisten.
> 
> ## A. GEE source code
> 
> File utama yang wajib dihasilkan:
> 
> `gee/SEACAST_PRIGI_GEE_PRODUCTION_2015_2025.js`
> 
> Kode harus:
> - Siap dibuka di GEE Code Editor.
> - Memiliki konfigurasi terpusat.
> - Modular dan mudah dibaca.
> - Memiliki komentar ilmiah.
> - Tidak bergantung pada file lokal yang tidak dapat diakses GEE.
> - Tidak menggunakan Asset ID fiktif.
> - Tidak menyimpan data ke Asset atau Drive secara otomatis.
> 
> Jika perlu, buat file pendukung untuk dokumentasi dan konfigurasi lokal. Namun, file utama harus tetap dapat dipahami sebagai satu kesatuan.
> 
> ## B. QA output
> 
> Buat:
> - `GEE_DATA_AVAILABILITY_2015_2025.csv`
> - `GEE_MONTHLY_QA_TEMPLATE.csv`
> - `GEE_GRID_SCHEMA_VALIDATION.md`
> - `GEE_SOURCE_PROVENANCE.md`
> 
> ## C. Technical documentation
> 
> Buat:
> - `GEE_SCRIPT_README.md`
> - `GEE_EXECUTION_GUIDE.md`
> - `GEE_PARAMETER_METHODOLOGY.md`
> - `GEE_KNOWN_LIMITATIONS.md`
> 
> Dokumentasi harus menjelaskan cara memasukkan Asset ID aktual, mengatur periode, menjalankan pengujian, dan mengaktifkan ekspor setelah mendapat persetujuan.
> 
> ---
> 
> # 8. VISUALIZATION DI GEE CODE EDITOR
> 
> Buat visualisasi untuk pemeriksaan hasil, minimal:
> 
> 1. Master AOI WPPNRI 573.
> 2. Grid final 8,129 sel.
> 3. SST.
> 4. Chlorophyll-a.
> 5. Current speed.
> 6. Wind speed.
> 7. Thermal front.
> 8. Ekman pumping jika valid.
> 9. Monthly data availability.
> 
> Tambahkan:
> - Layer control.
> - Legend.
> - Parameter selector jika memungkinkan.
> - Date/month selector jika memungkinkan.
> - Informasi sumber data.
> - Informasi unit.
> 
> Visualisasi adalah alat inspeksi, bukan pengganti validasi kuantitatif.
> 
> Jangan menampilkan data kosong sebagai nilai nol atau warna yang memberi kesan observasi valid.
> 
> ---
> 
> # 9. TESTING DAN VALIDATION
> 
> Sebelum menyatakan kode siap, lakukan pengujian terbatas.
> 
> ## Test A — Initialization
> 
> Verifikasi:
> - AOI berhasil dimuat.
> - Grid berhasil dimuat.
> - Jumlah grid tepat 8,129.
> - Grid ID unik.
> - Tidak ada penggantian grid.
> - Tidak ada perubahan baseline.
> 
> ## Test B — Single-month test
> 
> Gunakan satu bulan yang memiliki data valid dari masing-masing sumber.
> 
> Uji:
> - SST.
> - Chlorophyll-a.
> - Current.
> - Wind.
> - Thermal front.
> - Ekman pumping jika memungkinkan.
> 
> Jangan menjalankan seluruh periode.
> 
> ## Test C — Missing-month test
> 
> Uji minimal satu bulan yang diketahui memiliki data hilang atau masalah ketersediaan.
> 
> Pastikan sistem menghasilkan status missing yang benar, bukan angka nol atau nilai hasil imputasi.
> 
> ## Test D — Grid aggregation test
> 
> Uji beberapa grid cells dan pastikan:
> - Grid ID tidak berubah.
> - Statistik sesuai reducer.
> - Valid pixel count masuk akal.
> - Sel pesisir tidak mencampurkan daratan secara tidak terkendali.
> - Data sumber tetap tercatat.
> 
> ## Test E — Unit and physical consistency
> 
> Periksa kembali:
> - °C.
> - mg/m³.
> - m/s.
> - N/m².
> - °C/km.
> - Ekman pumping m/s.
> 
> Gunakan unit tests Phase 1.1 sebagai referensi. Pertahankan koreksi konversi UT-06 dan UT-07: nilai sekitar 1.755 × 10⁻⁵ m/s setara sekitar 1.516 m/day.
> 
> Jangan mengubah formula fisik yang telah lulus pengujian tanpa alasan ilmiah dan dokumentasi.
> 
> ---
> 
> # 10. KETENTUAN EKSEKUSI DAN LARANGAN
> 
> Selama instruksi ini berjalan:
> 
> **DIIZINKAN**
> - Membaca dokumentasi dan source code.
> - Memeriksa GEE Asset ID yang telah tersedia.
> - Membuat source code baru.
> - Memperbaiki kode baru.
> - Menjalankan pemeriksaan sintaks.
> - Melakukan pengujian satu bulan atau subset kecil.
> - Menguji fungsi agregasi dengan sampel terbatas.
> - Membuat dokumentasi implementasi.
> - Menyiapkan mekanisme ekspor tanpa menjalankannya.
> 
> **DILARANG TANPA PERSETUJUAN TERTULIS**
> - Menjalankan Full Batch 132 bulan.
> - Mengekspor seluruh dataset produksi.
> - Menulis atau menimpa GEE Asset produksi.
> - Mengubah master AOI.
> - Mengubah grid baseline 8,129 sel.
> - Mengubah parameter spasial baseline.
> - Menghapus atau menimpa artefak Phase 1.1, Phase 4.1.1, dan Phase 4.2.
> - Mengarang data atau mengisi data hilang.
> - Mengklaim model spesies sudah valid tanpa data occurrence independen.
> 
> Gunakan direktori baru untuk kode dan output pengembangan. Jangan menimpa artefak lama.
> 
> ---
> 
> # 11. BATASAN ILMIAH ANALISIS SPESIES
> 
> Tahap ini berfokus pada pengolahan parameter oseanografi dan analisis spasial-temporal.
> 
> Tiga spesies target:
> 1. Cakalang (*Katsuwonus pelamis*).
> 2. Madidihang (*Thunnus albacares*).
> 3. Albakor (*Thunnus alalunga*).
> 
> Jangan membuat model distribusi atau habitat suitability spesies hanya dari parameter oseanografi tanpa occurrence records independen yang memiliki koordinat, tanggal, identifikasi taksonomi, dan bukti valid.
> 
> Data pendaratan PPN Prigi bukan koordinat lokasi penangkapan.
> 
> VBD bukan bukti keberadaan spesies.
> 
> Chlorophyll-a bukan bukti langsung ketersediaan mangsa.
> 
> Suhu, arus, front, dan upwelling bukan bukti langsung keberadaan ikan.
> 
> Untuk saat ini, siapkan parameter oseanografi sebagai fondasi analisis. Jangan membuat klaim habitat, nursery ground, spawning ground, feeding ground, atau fishing ground yang belum didukung data biologis dan aktivitas penangkapan.
> 
> ---
> 
> # 12. DELIVERABLE DAN LAPORAN AKHIR
> 
> Setelah pembangunan selesai, laporkan secara ringkas dan faktual:
> 
> 1. File kode yang dibuat.
> 2. Lokasi setiap file.
> 3. GEE Asset ID yang berhasil ditemukan.
> 4. Dataset yang berhasil diverifikasi.
> 5. Dataset yang belum tersedia atau perlu konfigurasi.
> 6. Modul yang telah diimplementasikan.
> 7. Hasil pemeriksaan sintaks.
> 8. Hasil pengujian satu bulan.
> 9. Hasil pengujian missing data.
> 10. Hasil validasi grid.
> 11. Masalah teknis yang masih ada.
> 12. Instruksi menjalankan kode di GEE Code Editor.
> 
> Berikan tabel status:
> 
> | Modul | Status | Bukti |
> |---|---|---|
> | AOI initialization | | |
> | Grid initialization | | |
> | SST | | |
> | Chlorophyll-a | | |
> | Ocean current | | |
> | Wind | | |
> | Thermal front | | |
> | Ekman pumping | | |
> | Monthly aggregation | | |
> | QA/QC | | |
> | Visualization | | |
> | Export preparation | | |
> 
> Gunakan status:
> - `IMPLEMENTED`
> - `TESTED`
> - `PARTIAL`
> - `BLOCKED`
> - `NOT_IMPLEMENTED`
> 
> Jangan memberi status `TESTED` tanpa bukti pengujian aktual.
> 
> ---
> 
> # 13. STOP CONDITION DAN PERSETUJUAN PENELITI
> 
> Setelah source code terintegrasi selesai dibuat dan pengujian terbatas selesai:
> 
> **HENTIKAN EKSEKUSI.**
> 
> Jangan menjalankan Full Batch 132 bulan.
> 
> Jangan membuat ekspor produksi.
> 
> Jangan menulis GEE Asset produksi.
> 
> Serahkan kode, dokumentasi, dan laporan pengujian untuk diperiksa peneliti.
> 
> Tunggu persetujuan tertulis sebelum memasuki tahap:
> 
> **PHASE 5 — FULL-YEAR PRODUCTION EXECUTION (2015–2025, 132 MONTHS).**
> 
> ---
> 
> # 14. INSTRUKSI PENUTUP
> 
> Prioritaskan implementasi kode GEE yang benar-benar dapat dijalankan.
> 
> Jangan memperpanjang pekerjaan dengan audit berulang terhadap hal yang sudah dinyatakan selesai.
> 
> Jika menemukan masalah baru, jelaskan masalahnya secara spesifik dan dampaknya terhadap kode. Jangan menghentikan seluruh pembangunan hanya karena satu dataset belum tersedia. Implementasikan modul yang sudah memiliki sumber data valid dan tandai modul yang belum siap secara eksplisit.
> 
> Jangan membuat asumsi untuk menutup kekurangan data.
> 
> **TARGET AKHIR PEKERJAAN INI ADALAH SOURCE CODE GEE TERINTEGRASI YANG SIAP DIUJI DAN SIAP MENJALANKAN ANALISIS SPASIAL-TEMPORAL 2015–2025 SETELAH MENDAPAT PERSETUJUAN PENELITI.**
> 
> Mulai dengan membaca struktur workspace dan inventaris sumber data yang relevan, kemudian langsung kerjakan implementasi. Jangan hanya memberikan rencana kerja atau daftar rekomendasi.

#### Prompt #22 — `2026-11-02 17:44:13 WIB` (Step `2213`, Baris Log `2213`)

![Bukti Screenshot Prompt #22](prompt_screenshots/prompt_022.png)

> # MASTER PROMPT
> # INDEPENDENT CODE REMEDIATION & SCIENTIFIC VALIDATION — PHASE 4.2
> ## SEACAST PRIGI — GEE PRODUCTION SCRIPT v2.1
> ### Sistem Intelijen Geospasial Perikanan Pelagis PPN Prigi — WPPNRI 573
> 
> ---
> 
> ## 1. ROLE AND EXECUTION MANDATE
> 
> Act as a multidisciplinary senior engineering and scientific team consisting of:
> 
> 1. Google Earth Engine (GEE) Senior Developer.
> 2. Physical Oceanographer.
> 3. Satellite Remote Sensing Specialist.
> 4. Geospatial Data Engineer.
> 5. Oceanographic Data Quality Assurance Specialist.
> 6. Scientific Software Verification Engineer.
> 
> Your task is to perform a comprehensive, implementation-focused remediation of the existing SEACAST PRIGI GEE production candidate.
> 
> This is NOT a request to create another conceptual audit, planning document, or generic recommendations report.
> 
> You MUST inspect the actual workspace, modify the implementation in a new version, execute the permitted development tests, inspect actual outputs, and produce a reproducible remediation package.
> 
> The objective is to produce:
> 
> `gee/SEACAST_PRIGI_GEE_PRODUCTION_2015_2025_v2_1.js`
> 
> The resulting script must be classified as:
> 
> `REMEDIATED_DEVELOPMENT_CANDIDATE`
> 
> Do not describe it as production-ready unless all required production validations have genuinely been completed.
> 
> ---
> 
> ## 2. PROJECT BASELINE — IMMUTABLE
> 
> Project:
> SEACAST PRIGI — Sistem Intelijen Geospasial Perikanan Pelagis PPN Prigi.
> 
> Study area:
> WPPNRI 573.
> 
> Research period:
> January 2015 – December 2025.
> 
> Temporal resolution:
> Monthly.
> 
> Expected calendar:
> 132 months.
> 
> Canonical spatial grid:
> 8,129 active marine cells.
> 
> Canonical grid composition:
> 
> - 7,166 Pure Ocean cells.
> - 501 Coastal Boundary cells.
> - 462 Outer AOI Boundary cells.
> 
> Total:
> 8,129 unique active marine cells.
> 
> The previously investigated 17,280-cell matrix represents a candidate bounding-box matrix, NOT the canonical active marine grid.
> 
> It must never replace the canonical grid.
> 
> The original grid consists of 8,129 active cells after excluding 9,151 cells outside the AOI.
> 
> ### Immutable baseline files
> 
> Preserve all Phase 1.1 and Phase 4.1.1 approved baseline files.
> 
> Particularly preserve:
> 
> - AOI_WPP573_MASTER.geojson
> - GRID_010_REGIONAL_CELLS_QA.csv
> - GRID_AREA_RECONCILIATION.md
> - GRID_CELL_AREA_QA.csv
> - GRID_CLASSIFICATION_RULES.md
> - GRID_REPRODUCTION_QA.csv
> - GRID_SCHEMA_VALIDATION_REPORT.md
> - Existing Phase 4.1.1 regression baselines.
> - Existing dataset metadata and provenance records.
> 
> Do not regenerate, simplify, replace, overwrite, or silently modify these files.
> 
> Do not create a new spatial grid.
> 
> Do not use the simplified AOI geometry for scientific area calculations.
> 
> The accepted prototype AOI area reference remains 933,749.49 km² in EPSG:6933, with the previously documented 1.41 km² geodesic difference.
> 
> This is a research prototype, not an official regulatory boundary certification exercise.
> 
> ---
> 
> ## 3. STRICT EXECUTION BOUNDARIES
> 
> The following settings MUST remain disabled:
> 
> - Full Batch 132-month execution.
> - Production CSV exports.
> - Production raster exports.
> - Production asset writes.
> - Bulk Earth Engine task submission.
> - Automatic overwriting of existing assets.
> - Species-specific ML training.
> - Fishing-ground classification based on synthetic observations.
> 
> Allowed:
> 
> - Inspect source files.
> - Create a new v2.1 script.
> - Create new supporting scripts and tests.
> - Execute selected development months.
> - Run analytical unit tests.
> - Run small spatial samples.
> - Inspect Earth Engine catalog metadata.
> - Compare results against existing approved regression tests.
> - Generate local QA reports and development-only CSV files.
> 
> Required configuration:
> 
> MODE = DEVELOPMENT
> ENABLE_FULL_BATCH = false
> ENABLE_PRODUCTION_EXPORT = false
> ENABLE_ASSET_WRITE = false
> ENABLE_BULK_TASK_SUBMISSION = false
> ENABLE_SPECIES_ML = false
> 
> Any attempt to bypass these safeguards is prohibited.
> 
> ---
> 
> ## 4. REQUIRED WORKSPACE INSPECTION
> 
> Before modifying anything:
> 
> 1. Locate the current v2.0 GEE script.
> 2. Inspect all supporting modules.
> 3. Inspect the actual test-results CSV.
> 4. Inspect the 132-month availability CSV.
> 5. Inspect the canonical grid and schema.
> 6. Inspect existing provenance and methodology documents.
> 7. Inspect the previous Phase 4.1.1 regression tests.
> 8. Identify the actual master AOI asset identifier.
> 9. Verify the current CMEMS asset ingestion state.
> 10. Inspect existing output directories and naming conventions.
> 
> Do not rely exclusively on pasted reports.
> 
> Read the actual files.
> 
> Create a remediation finding-to-code mapping that identifies the exact functions and files requiring changes.
> 
> If a required file or asset is absent, report it explicitly. Never fabricate a successful inspection.
> 
> ---
> 
> # 5. REMEDIATION A — AOI AND CANONICAL GRID INTEGRITY
> 
> ## 5.1 Master AOI
> 
> The v2.0 implementation has a critical issue: it can fall back to an envelope rectangle and use that rectangle as the analysis AOI.
> 
> Remove this behavior.
> 
> Requirements:
> 
> - Use the actual master AOI geometry.
> - Use the exact canonical master geometry, preserving its multipolygon structure and holes.
> - Do not use a bounding rectangle as a scientific analysis boundary.
> - Do not silently substitute a simplified geometry.
> - Do not create a fallback rectangle when the master asset is unavailable.
> - Fail fast with an explicit error if the required master asset is unavailable.
> 
> Use the master AOI geometry consistently for:
> 
> - Data filtering.
> - Raster masking.
> - Spatial aggregation.
> - Area calculations.
> - Dashboard rendering.
> - Export-region preparation.
> 
> Ensure the FeatureCollection is converted to its actual geometry correctly.
> 
> The dashboard must not use `AOI_MODULE.envelope` as its analysis boundary.
> 
> An envelope may be retained only as a visualization aid, clearly labeled as an envelope.
> 
> ## 5.2 Canonical grid
> 
> Load the existing canonical 8,129-cell grid.
> 
> Verify:
> 
> - Exactly 8,129 features.
> - Exactly 8,129 unique cell IDs.
> - 7,166 Pure Ocean.
> - 501 Coastal Boundary.
> - 462 Outer AOI Boundary.
> - No duplicate IDs.
> - No missing IDs.
> - No accidental inclusion of 9,151 outside cells.
> - Original cell geometry and classification remain unchanged.
> 
> Do not generate a new grid from the bounding box.
> 
> Do not reinterpret 17,280 candidate cells as valid processing cells.
> 
> Use the canonical grid asset as the only spatial aggregation target.
> 
> Preserve cell_id in every output.
> 
> ---
> 
> # 6. REMEDIATION B — DATASET METADATA AND SENSOR INTEGRATION
> 
> Verify every dataset directly against Earth Engine catalog metadata and actual image collections.
> 
> Do not invent band names, scale factors, units, timestamps, projections, or availability.
> 
> For every source document:
> 
> - Collection ID.
> - Band name.
> - Unit.
> - Scale and offset.
> - Native spatial resolution.
> - Native projection.
> - Temporal cadence.
> - First and last available dates.
> - QA bands and masking requirements.
> - Known temporal gaps.
> - Actual AOI coverage.
> 
> ## 6.1 SST — NOAA OISST
> 
> Expected source:
> 
> `NOAA/CDR/OISST/V2_1`
> 
> Verify the actual SST band and metadata.
> 
> Preserve the native spatial resolution of approximately 0.25 degrees.
> 
> Verify scale and offset against catalog metadata.
> 
> Monthly variables:
> 
> - SST mean.
> - SST minimum.
> - SST maximum.
> - SST standard deviation.
> - Valid observation count.
> 
> Do not pretend OISST contains independent 0.10-degree information merely because its output is aggregated to a 0.10-degree grid.
> 
> Preserve native-resolution provenance.
> 
> ## 6.2 Chlorophyll-a — MODIS Aqua
> 
> Primary source:
> 
> `NASA/OCEANDATA/MODIS-Aqua/L3SMI`
> 
> Band:
> 
> `chlor_a`
> 
> Unit:
> 
> mg/m³.
> 
> Verify the actual band metadata and quality requirements.
> 
> Monthly variables:
> 
> - Chlorophyll-a mean.
> - Chlorophyll-a median if supported.
> - Valid observation count.
> - Valid spatial pixel count.
> - Log10 chlorophyll-a where scientifically appropriate.
> 
> Do not convert missing observations into zero.
> 
> Do not apply log10 to zero or negative values.
> 
> ## 6.3 GCOM-C alternative chlorophyll source
> 
> Expected source:
> 
> `JAXA/GCOM-C/L3/OCEAN/CHLA/V3`
> 
> Expected band:
> 
> `CHLA_AVE`
> 
> The previously documented scale factor is 0.0016, but it MUST be verified against actual catalog metadata before application.
> 
> Implement real source selection.
> 
> Do not merely define GCOM-C in a configuration object and claim fallback is implemented.
> 
> Requirements:
> 
> 1. Verify GCOM-C image availability.
> 2. Verify QA flags.
> 3. Apply scale exactly once.
> 4. Preserve sensor identity.
> 5. Preserve dataset identity.
> 6. Preserve source-selection status.
> 7. Preserve missing-data provenance.
> 8. Do not silently merge MODIS and GCOM-C as equivalent sensors.
> 
> If MODIS is valid, retain MODIS as primary.
> 
> Use GCOM-C as an alternative only according to an explicit, documented selection policy.
> 
> A source must be identified at pixel/month level where appropriate.
> 
> Required source states:
> 
> - MODIS_PRIMARY.
> - GCOM_C_ALTERNATIVE.
> - SENSOR_FALLBACK_ACTIVE.
> - SENSOR_FALLBACK_NOT_NEEDED.
> - NO_VALID_SOURCE.
> - NOT_YET_LAUNCHED.
> - NOT_EVALUATED.
> 
> Prior overlap statistics may support prototype use, but they do not establish sensor equivalence.
> 
> ## 6.4 CFSv2 wind and precipitation
> 
> Expected source:
> 
> `NOAA/CFSV2/FOR6H_HARMONIZED`
> 
> Verify actual band names:
> 
> - u-component of wind.
> - v-component of wind.
> - Precipitation rate.
> 
> Verify units and cadence.
> 
> Expected temporal cadence:
> 6 hours.
> 
> Do not confuse theoretical expected frame counts with actual available frames.
> 
> For each month, calculate:
> 
> - Expected frame count.
> - Actual frame count.
> - Valid frame count.
> - Valid AOI pixel coverage.
> - Missing timestamps.
> - QA state.
> 
> The previously documented 11 missing frames across 2015–2025 must be retained as an inventory reference and rechecked against actual collection results.
> 
> Do not claim 100% availability without evidence.
> 
> Do not apply a hard clamp to extreme winds.
> 
> Apply transparent QA flags.
> 
> ## 6.5 HYCOM currents
> 
> Expected source:
> 
> `HYCOM/sea_water_velocity`
> 
> Verify the actual bands, units, scale, depth, and temporal coverage.
> 
> The approved temporal boundary:
> 
> - January 2015–August 2024: HYCOM primary.
> - September 2024 onward: HYCOM no longer treated as operational primary.
> 
> Use the previously verified 0 m surface-level convention only if confirmed by actual dataset metadata.
> 
> Do not use HYCOM as a primary source in September 2024.
> 
> ## 6.6 CMEMS currents
> 
> Expected dataset:
> 
> `CMEMS_GLOBAL_ANALYSISFORECAST_PHY_001_024`
> 
> Expected replacement period:
> 
> September 2024–December 2025.
> 
> The private GEE asset is currently reported as absent.
> 
> Do not fabricate current data.
> 
> Do not generate synthetic CMEMS observations.
> 
> Until the actual asset is ingested and validated:
> 
> - Return masked/null values.
> - Set `current_qa_state = MISSING_ASSET`.
> - Set `missing_state = SENSOR_FALLBACK_MISSING_ASSET`.
> - Preserve the intended source identifier.
> - Record the missing asset explicitly.
> 
> When the asset becomes available, verify:
> 
> - Actual asset ID.
> - Actual bands.
> - Units.
> - Scale.
> - Depth level.
> - Projection.
> - Temporal coverage.
> - AOI coverage.
> - Timestamp completeness.
> 
> Do not claim CMEMS has been ingested merely because it appears in the availability table.
> 
> ---
> 
> # 7. REMEDIATION C — 132-MONTH DATA AVAILABILITY AND QA
> 
> The current availability table has 132 months.
> 
> Preserve the full January 2015–December 2025 calendar.
> 
> Do not delete months with missing observations.
> 
> The current availability inventory is a planning baseline, not proof of actual valid data.
> 
> Separate the following concepts:
> 
> 1. Catalog availability.
> 2. Actual observation availability.
> 3. Spatial coverage.
> 4. Processing status.
> 5. Scientific QA status.
> 
> Do not use one status column to represent all five.
> 
> ## 7.1 Required output fields
> 
> Generate a corrected monthly availability table containing:
> 
> - year_month.
> - year.
> - month.
> - days_in_month.
> - expected_observation_count.
> - actual_observation_count.
> - valid_observation_count.
> - valid_pixel_count.
> - AOI_coverage_percent.
> - catalog_status.
> - observation_status.
> - spatial_coverage_status.
> - processing_status.
> - scientific_qa_status.
> - source_dataset.
> - source_sensor.
> - missing_state.
> - QA_notes.
> 
> Additional source-specific columns may be added.
> 
> ## 7.2 Dynamic QA states
> 
> Use documented, configurable thresholds.
> 
> Possible states:
> 
> - VALID.
> - PARTIAL.
> - MISSING_SOURCE.
> - MISSING_ASSET.
> - INVALID_DATA.
> - NOT_EVALUATED.
> 
> Never assign VALID merely because a collection exists.
> 
> Never assign VALID merely because an image count is greater than zero.
> 
> Spatial coverage must be measured against the master AOI and valid marine area.
> 
> Do not use the bounding rectangle as the coverage denominator.
> 
> ## 7.3 Current sensor monthly status
> 
> Preserve the following source schedule:
> 
> | Period | Primary/intended source | Expected handling |
> |---|---|---|
> | Jan 2015–Aug 2024 | HYCOM | Verify actual monthly data and coverage |
> | Sep 2024–Dec 2025 | CMEMS | Masked/null until asset ingestion |
> 
> The 16 CMEMS months must remain missing until real ingestion occurs.
> 
> The previous table's `current_qa_state = VALID` for all HYCOM months must be replaced by dynamic QA.
> 
> The following are distinct:
> 
> `AVAILABLE_PRIMARY` ≠ `VALID`
> 
> `AVAILABLE_FALLBACK` ≠ `FALLBACK_ACTIVE`
> 
> `CATALOG_AVAILABLE` ≠ `SPATIALLY_COMPLETE`
> 
> ## 7.4 Required availability tests
> 
> Test:
> 
> - HYCOM August 2024.
> - HYCOM September 2024 cessation.
> - CMEMS September–December 2024.
> - CMEMS January–December 2025.
> - MODIS/GCOM-C selection.
> - At least one partially covered month.
> - At least one month with zero valid observations.
> - At least one month with missing timestamps.
> 
> ---
> 
> # 8. REMEDIATION D — PHYSICAL OCEANOGRAPHY FORMULAS
> 
> This section is mandatory.
> 
> Do not simply reproduce numerical test outputs.
> 
> Correct the actual implementation and validate the underlying equations.
> 
> ## 8.1 Wind stress
> 
> The v2.0 code calculates wind stress from monthly mean wind components.
> 
> Replace this with:
> 
> 1. Calculate wind speed for each valid 6-hour observation.
> 2. Calculate drag coefficient for that observation.
> 3. Calculate instantaneous wind stress components.
> 4. Aggregate the instantaneous stress components into monthly means.
> 5. Preserve observation counts and QA.
> 
> Use the documented Wu (1982) drag formulation only after verifying the exact equation and wind-speed domain.
> 
> The previously tested reference:
> 
> At wind speed 10 m/s:
> 
> Cd = 0.001450.
> 
> The monthly stress must not be calculated only from monthly mean wind speed.
> 
> An optional stress estimate from monthly mean wind may be retained as a diagnostic, clearly distinguished from the primary estimate.
> 
> ## 8.2 Wind stress curl
> 
> The current implementation uses image gradients without adequate physical distance conversion.
> 
> This is not acceptable.
> 
> Calculate:
> 
> curl(tau) = d(tau_y)/dx - d(tau_x)/dy
> 
> Ensure:
> 
> - Derivatives are calculated with physical distances.
> - Units are N/m³.
> - Grid spacing and latitude effects are handled correctly.
> - Native source projection is respected.
> - Mask boundaries are not mistaken for physical gradients.
> 
> Test with:
> 
> 1. Constant stress field: curl = 0.
> 2. Analytically defined linear stress field: exact expected curl.
> 3. Non-square pixel dimensions.
> 4. Southern Hemisphere coordinate convention.
> 
> ## 8.3 Coriolis parameter
> 
> Use:
> 
> f = 2 * Omega * sin(latitude)
> 
> Verify:
> 
> - Southern Hemisphere f is negative.
> - Northern Hemisphere f is positive.
> - Values approach zero near the equator.
> 
> Do not divide by zero.
> 
> Use an explicitly documented and physically justified minimum absolute Coriolis threshold.
> 
> Do not silently discard cells.
> 
> Record cells masked because of Coriolis instability.
> 
> ## 8.4 Ekman pumping
> 
> Use a clearly documented coordinate and sign convention.
> 
> For:
> 
> Mx = tau_y / (rho_water * f)
> 
> My = -tau_x / (rho_water * f)
> 
> and:
> 
> curl(tau) = d(tau_y)/dx - d(tau_x)/dy
> 
> with upward Ekman velocity positive, implement:
> 
> w_E = curl(tau)/(rho_water*f) + beta*tau_x/(rho_water*f^2)
> 
> where:
> 
> beta = 2 * Omega * cos(latitude) / EarthRadius
> 
> Verify this expression against the exact derivation and the selected coordinate convention.
> 
> The v2.0 implementation uses a negative beta term. Investigate and correct the sign if confirmed inconsistent with the selected convention.
> 
> Do not mix conventions from different derivations.
> 
> Required unit:
> 
> m/s.
> 
> Optional conversion:
> 
> m/day = m/s * 86400.
> 
> Reference analytical checks:
> 
> UT-06:
> 
> w_E = +1.755e-5 m/s
> 
> = +1.51632 m/day.
> 
> UT-07:
> 
> w_E = -1.755e-5 m/s
> 
> = -1.51632 m/day.
> 
> Do not reproduce the previous erroneous 1.68 m/day figure.
> 
> Test both hemispheric sign behavior and the effect of the beta term.
> 
> Do not equate a modeled positive Ekman pumping value automatically with verified biological upwelling or fish presence.
> 
> ---
> 
> # 9. REMEDIATION E — THERMAL FRONTS
> 
> The previous implementation uses OISST native resolution of approximately 0.25 degrees but applies a hardcoded 0.10-degree pixel distance.
> 
> This must be corrected.
> 
> Requirements:
> 
> 1. Read the actual native projection and transform.
> 2. Derive physical pixel dimensions from the actual source grid.
> 3. Account for latitude-dependent longitudinal distance.
> 4. Calculate the SST gradient in °C/km.
> 5. Use a mathematically consistent finite-difference or derivative method.
> 6. Do not claim increased information from resampling to 0.10 degrees.
> 7. Preserve native source resolution in provenance.
> 8. Apply appropriate land and missing-data masks.
> 9. Do not calculate gradients across invalid data boundaries.
> 
> If Sobel filtering or Gaussian smoothing is used:
> 
> - Explain the kernel.
> - Explain the smoothing scale.
> - Ensure the kernel is actually used in the final calculation.
> - Remove unused kernels and unused intermediate variables.
> 
> Required tests:
> 
> - Constant SST field produces zero gradient.
> - Analytical linear gradient produces the expected °C/km.
> - Latitude-dependent longitudinal distance is correct.
> - Output remains finite and physically plausible.
> 
> Do not label every high SST gradient as an ecological front without a documented threshold and interpretation.
> 
> ---
> 
> # 10. REMEDIATION F — NATIVE RESOLUTION AND GRID AGGREGATION
> 
> The canonical grid is 0.10-degree spatial output.
> 
> However, source datasets have different native resolutions.
> 
> Never assume that all datasets contain 0.10-degree independent information.
> 
> Required source-aware aggregation:
> 
> - OISST: preserve approximately 0.25-degree native information.
> - MODIS Aqua: preserve actual native product resolution.
> - GCOM-C: preserve actual native product resolution.
> - CFSv2: preserve approximately 0.2-degree native information.
> - HYCOM: preserve actual native grid resolution.
> - CMEMS: preserve actual asset resolution after ingestion.
> - Bathymetry: preserve actual native resolution.
> 
> For every source:
> 
> 1. Preserve source projection.
> 2. Preserve native scale.
> 3. Define aggregation methodology.
> 4. Use appropriate area-weighted or pixel-weighted statistics.
> 5. Distinguish missing coverage from zero values.
> 6. Mask terrestrial pixels.
> 7. Preserve cell_id.
> 8. Record effective sample count.
> 9. Record valid-area coverage.
> 
> Use exact spatial intersection or a documented reducer.
> 
> Do not use a universal 10,000-meter reduction scale without justification.
> 
> Do not claim 0.10-degree precision for coarser source observations.
> 
> Distinguish:
> 
> - Native observation resolution.
> - Processing resolution.
> - Output grid resolution.
> 
> Test a sample of 100 canonical cells and then a controlled larger sample.
> 
> Do not process all 8,129 cells for every month as a substitute for an approved full batch.
> 
> ---
> 
> # 11. REMEDIATION G — BATHYMETRY
> 
> The v2.0 implementation uses ETOPO1 `bedrock` and renames it `depth_m`.
> 
> This is potentially incorrect.
> 
> Verify the original band semantics and units.
> 
> If the band represents elevation:
> 
> - Name it `elevation_m`.
> - Preserve negative ocean elevation values.
> - Derive positive depth only for ocean pixels using a clearly documented conversion.
> - Mask land separately.
> - Do not confuse elevation and depth.
> 
> Verify terrain slope computation and its output units.
> 
> Document the bathymetry dataset metadata and native resolution.
> 
> ---
> 
> # 12. REMEDIATION H — GEE IMPLEMENTATION AND EXECUTION ARCHITECTURE
> 
> The previous code defines a 132-month calendar but does not integrate it into a complete monthly processing pipeline.
> 
> Implement a modular processing architecture.
> 
> Required modules:
> 
> 1. CONFIG_MODULE.
> 2. AOI_MODULE.
> 3. GRID_MODULE.
> 4. TEMPORAL_MODULE.
> 5. SST_MODULE.
> 6. CHLOROPHYLL_MODULE.
> 7. WIND_MODULE.
> 8. WIND_STRESS_MODULE.
> 9. CURRENT_MODULE.
> 10. THERMAL_FRONT_MODULE.
> 11. EKMAN_MODULE.
> 12. BATHYMETRY_MODULE.
> 13. AGGREGATION_MODULE.
> 14. QA_MODULE.
> 15. PROVENANCE_MODULE.
> 16. UI_MODULE.
> 17. EXPORT_MODULE.
> 
> Each module must have explicit input/output contracts.
> 
> The monthly processing function must accept a year and month and return a standardized result object containing:
> 
> - year_month.
> - source availability.
> - source provenance.
> - derived raster variables.
> - observation counts.
> - spatial coverage.
> - QA status.
> - missing-state information.
> 
> The 132-month calendar must be integrated with the monthly processing function.
> 
> Do not run all 132 months during this remediation.
> 
> Test only selected months.
> 
> Ensure the UI uses the same master AOI and corrected processing functions.
> 
> Do not let UI-only calculations diverge from the scientific pipeline.
> 
> ## GEE client/server correctness
> 
> Review all uses of:
> 
> - ee.Algorithms.If.
> - ee.ImageCollection.
> - ee.FeatureCollection.
> - ee.Geometry.
> - ee.Image.gradient.
> - reduceRegion.
> - reduceRegions.
> - projection and scale.
> - client-side asset metadata APIs.
> 
> Do not use asynchronous client-side asset inspection as though it were a server-side boolean.
> 
> Use explicit configured asset identifiers and fail-fast validation.
> 
> Avoid unnecessary getInfo calls and large server-side evaluations.
> 
> ---
> 
> # 13. REMEDIATION I — TESTING AND REGRESSION
> 
> Preserve all existing 15 Phase 4.1.1 regression tests.
> 
> Do not overwrite their baseline.
> 
> The previously submitted test-results CSV contains:
> 
> TEST_A_INITIALIZATION: PASS.
> TEST_B_SINGLE_MONTH: PASS.
> TEST_C_MISSING_MONTH: PASS.
> TEST_D_GRID_AGGREGATION: PASS.
> TEST_E_PHYSICAL_CONSISTENCY: PASS.
> 
> Treat these as previously reported results, not automatic proof of the corrected v2.1 implementation.
> 
> Re-run and expand tests against the new code.
> 
> Required test groups:
> 
> ### Group A — Spatial integrity
> 
> - AOI master asset.
> - Grid 8,129 cells.
> - Unique IDs.
> - Cell-class counts.
> - No outside-AOI cells.
> - Master geometry preservation.
> 
> ### Group B — Dataset integration
> 
> - OISST.
> - MODIS.
> - GCOM-C.
> - CFSv2.
> - HYCOM.
> - CMEMS missing-asset behavior.
> - ETOPO1.
> 
> ### Group C — Temporal availability
> 
> - 132 calendar months.
> - Leap years.
> - Missing observations.
> - Missing timestamps.
> - HYCOM cessation.
> - CMEMS pending ingestion.
> 
> ### Group D — Physical formulas
> 
> - Wind stress.
> - Drag coefficient.
> - Physical gradients.
> - Wind stress curl.
> - Coriolis.
> - Beta parameter.
> - Ekman pumping.
> - Sign convention.
> - Unit conversion.
> 
> ### Group E — Spatial aggregation
> 
> - 100-cell test.
> - Larger development sample.
> - cell_id preservation.
> - Native resolution provenance.
> - Valid-area coverage.
> 
> ### Group F — Software integration
> 
> - JavaScript syntax.
> - Module integration.
> - GEE client/server compatibility.
> - Dashboard.
> - Error handling.
> - Export safety gate.
> 
> Every test must contain:
> 
> - Test ID.
> - Objective.
> - Expected result.
> - Actual result.
> - PASS / FAIL / BLOCKED.
> - Evidence.
> - Executed code reference.
> - Date/time.
> - Notes.
> 
> Never mark a test PASS merely because a report or expected value was written manually.
> 
> A test is PASS only when the actual implementation was executed and the result was observed.
> 
> ---
> 
> # 14. REQUIRED DEVELOPMENT TEST MONTHS
> 
> Use a representative test matrix.
> 
> At minimum:
> 
> 1. April 2024 — multi-sensor normal case.
> 2. August 2024 — last full HYCOM month.
> 3. September 2024 — HYCOM cessation and missing CMEMS asset.
> 4. October 2024 — missing-current test.
> 5. July 2021 — known MODIS missing month.
> 6. November 2021 — known MODIS missing month.
> 7. December 2025 — terminal research month and missing-current test.
> 8. One post-2018 month suitable for GCOM-C alternative-source testing.
> 9. One month with partial spatial coverage.
> 10. One month with zero valid observations, if such a case exists in actual source data.
> 
> Do not invent a missing month if the actual data is available.
> 
> If a planned test month does not contain the expected condition, identify a real month that does.
> 
> For every test, report actual counts and coverage.
> 
> Do not expand the test into a full-year or full-period execution.
> 
> ---
> 
> # 15. REQUIRED OUTPUT FILES
> 
> Create a separate v2.1 remediation directory.
> 
> Suggested structure:
> 
> gee/
>   SEACAST_PRIGI_GEE_PRODUCTION_2015_2025_v2_1.js
> 
> scripts/
>   remediation_v2_1/
>     run_v2_1_development_tests.py
>     validate_grid_baseline.py
>     validate_monthly_availability.py
>     validate_physical_formulas.py
> 
> reports/
>   phase_4_2_v2_1_remediation/
>     01_REMEDIATION_SUMMARY.md
>     02_FINDING_TO_CODE_TRACEABILITY.csv
>     03_DATASET_METADATA_VERIFICATION.md
>     04_CORRECTED_132_MONTH_AVAILABILITY.csv
>     05_MONTHLY_QA_RESULTS.csv
>     06_PHYSICAL_FORMULA_VALIDATION.md
>     07_GRID_AND_AGGREGATION_VALIDATION.md
>     08_SENSOR_FALLBACK_VALIDATION.md
>     09_DEVELOPMENT_TEST_RESULTS.csv
>     10_REGRESSION_TEST_RESULTS.csv
>     11_KNOWN_LIMITATIONS.md
>     12_EXECUTION_READINESS.md
>     SHA256_MANIFEST.txt
> 
> All files must be real outputs created from the actual workspace and tests.
> 
> Do not fabricate execution logs, data rows, metadata, test results, or SHA-256 values.
> 
> ---
> 
> # 16. ACCEPTANCE CRITERIA
> 
> The remediation is acceptable only when all the following are satisfied:
> 
> A. The original master AOI is used throughout.
> 
> B. The canonical grid remains exactly 8,129 active cells.
> 
> C. No 17,280-cell bounding-box grid is used as the processing grid.
> 
> D. All sensor metadata is verified.
> 
> E. MODIS/GCOM-C selection is implemented rather than merely documented.
> 
> F. CMEMS absence is handled transparently with null values and explicit missing-state provenance.
> 
> G. Monthly availability and QA are dynamically calculated.
> 
> H. Wind stress is computed at the observation level before monthly aggregation.
> 
> I. Wind stress curl uses physical spatial distances.
> 
> J. Ekman pumping uses the verified equation, sign convention, and units.
> 
> K. Thermal front gradients use true native grid spacing.
> 
> L. Bathymetry elevation and depth semantics are correct.
> 
> M. Grid aggregation respects native source resolutions.
> 
> N. The complete 132-month processing architecture is integrated.
> 
> O. Development tests execute successfully on selected months.
> 
> P. All previous regression baselines remain intact.
> 
> Q. No production export or full-period execution is triggered.
> 
> A partially completed requirement must be reported as PARTIAL or BLOCKED.
> 
> Do not convert a blocked requirement into PASS.
> 
> ---
> 
> # 17. FINAL EXECUTION REPORT
> 
> At completion, provide:
> 
> 1. Exact new files created.
> 2. Exact existing files read.
> 3. Exact existing files modified, if any.
> 4. Findings corrected.
> 5. Findings still unresolved.
> 6. Test results with actual evidence.
> 7. Dataset metadata verification.
> 8. Current sensor ingestion state.
> 9. 132-month availability status.
> 10. Canonical grid integrity result.
> 11. Physical formula validation.
> 12. Dashboard status.
> 13. Export safety status.
> 14. SHA-256 manifest.
> 15. Final readiness decision.
> 
> Use one of these decisions:
> 
> - PASS — REMEDIATED DEVELOPMENT CANDIDATE.
> - CONDITIONAL PASS — SPECIFIC BLOCKERS REMAIN.
> - FAIL — CRITICAL REMEDIATION INCOMPLETE.
> 
> Do not grant production approval automatically.
> 
> ---
> 
> # 18. MANDATORY STOP CONDITION
> 
> After the remediation package and selected development tests are complete:
> 
> STOP.
> 
> Do not:
> 
> - Run Full Batch 132 months.
> - Export production CSV files.
> - Export production rasters.
> - Write production assets.
> - Submit bulk Earth Engine tasks.
> - Train species-specific ML models.
> - Generate synthetic fishing observations.
> - Modify Phase 1.1 or Phase 4.1.1 baselines.
> 
> Wait for explicit written researcher approval before proceeding to the next execution phase.
> 
> The final response must clearly distinguish:
> 
> - Code implemented.
> - Code tested.
> - Code partially implemented.
> - Code blocked by missing external assets.
> - Scientific validation completed.
> - Scientific validation still pending.
> 
> The goal is a genuinely corrected and testable scientific GEE pipeline, not another collection of documents claiming readiness.
> 
> END OF MASTER PROMPT.

#### Prompt #23 — `2026-11-02 19:06:17 WIB` (Step `2280`, Baris Log `2280`)

![Bukti Screenshot Prompt #23](prompt_screenshots/prompt_023.png)

> file SEACAST_PRIGI_GEE_PRODUCTION_2015_2025_v2_1.js dimana ya?

#### Prompt #24 — `2026-11-02 19:07:49 WIB` (Step `2284`, Baris Log `2284`)

![Bukti Screenshot Prompt #24](prompt_screenshots/prompt_024.png)

> 06_PHYSICAL_FORMULA_VALIDATION.md file ini dimana?

#### Prompt #25 — `2026-11-02 19:08:49 WIB` (Step `2288`, Baris Log `2288`)

![Bukti Screenshot Prompt #25](prompt_screenshots/prompt_025.png)

> Silakan kirim 08_SENSOR_FALLBACK_VALIDATION.md.

#### Prompt #26 — `2026-11-02 19:09:56 WIB` (Step `2292`, Baris Log `2292`)

![Bukti Screenshot Prompt #26](prompt_screenshots/prompt_026.png)

> Kirim dokumen berikutnya yang tersedia, terutama:
> - 07_MONTHLY_QA_SCHEMA.md atau laporan monthly QA;
> - 04_DATA_AVAILABILITY_132_MONTHS.csv;
> - 09_GRID_AGGREGATION_VALIDATION.md.

#### Prompt #27 — `2026-11-02 19:18:03 WIB` (Step `2306`, Baris Log `2306`)

![Bukti Screenshot Prompt #27](prompt_screenshots/prompt_027.png)

> # PHASE 4.2.2 — CONSOLIDATED SCIENTIFIC & ENGINEERING REMEDIATION
> ## SEACAST PRIGI — Scientific QA, GEE Production Pipeline & Data Provenance Correction
> 
> **Document ID:** `SEACAST-PHASE-4.2.2-CONSOLIDATED-REMEDIATION`  
> **Project:** SEACAST PRIGI — Sistem Intelijen Geospasial Perikanan Pelagis PPN Prigi  
> **Study Area:** WPPNRI 573  
> **Study Period:** January 2015 – December 2025 (132 calendar months)  
> **Target Script:** `gee/SEACAST_PRIGI_GEE_PRODUCTION_2015_2025_v2_1.js`  
> **Target Output:** `gee/SEACAST_PRIGI_GEE_PRODUCTION_2015_2025_v2_2.js`  
> **Execution Mode:** DEVELOPMENT ONLY  
> **Priority:** Critical scientific and engineering remediation
> 
> ---
> 
> # 1. ROLE AND MISSION
> 
> Act as an independent multidisciplinary engineering and scientific remediation team consisting of:
> 
> 1. Senior Google Earth Engine (GEE) Engineer.
> 2. Physical Oceanographer.
> 3. Marine Remote Sensing Scientist.
> 4. Geospatial Data Engineer.
> 5. Scientific Data Quality Assurance Specialist.
> 6. Reproducible Research and Software Testing Auditor.
> 
> Your task is to remediate the existing SEACAST PRIGI Phase 4.2 implementation using the complete audit evidence already supplied in this project.
> 
> This is NOT a request to redesign the project, replace the established baseline, or produce another generic audit report.
> 
> You MUST:
> 
> - Inspect the actual existing v2.1 script and related project files.
> - Correct the confirmed implementation defects.
> - Reconcile inconsistent data inventory and QA records.
> - Preserve validated Phase 1–4.1.1 baselines.
> - Implement real, traceable QA and provenance.
> - Ensure that monthly processing actually uses the canonical spatial grid.
> - Run controlled development tests against the actual production functions.
> - Produce a technically defensible v2.2 implementation.
> 
> Do not claim that a test passed unless it was actually executed and its result recorded.
> 
> # 2. NON-NEGOTIABLE BASELINE PRESERVATION
> 
> The following values are established project baselines. Do not silently modify them.
> 
> ## 2.1 Spatial baseline
> 
> | Parameter | Canonical value |
> |---|---:|
> | Master AOI | `AOI_WPP573_MASTER` |
> | AOI area | 933,749.49 km² |
> | Canonical grid | `GRID_010_REGIONAL_8129` |
> | Grid resolution | 0.10° |
> | Active canonical grid cells | 8,129 |
> | Pure ocean cells | 7,166 |
> | Coastal boundary cells | 501 |
> | Outer AOI boundary cells | 462 |
> | Candidate bounding-box cells | 17,280 |
> | Cells outside active AOI | 9,151 |
> 
> The 17,280 cells are the candidate bounding-box matrix, NOT the final analysis grid.
> 
> All analytical grid aggregation must use the canonical 8,129-cell dataset.
> 
> Do not rebuild, regenerate, simplify, or replace the canonical grid unless a specific integrity failure is demonstrated and separately reported.
> 
> Use the master AOI for analytical calculations. Simplified geometries may only be used for visualization.
> 
> ## 2.2 Temporal baseline
> 
> - January 2015–December 2025.
> - Exactly 132 calendar months.
> - Every month must exist in the temporal index, even when observations are unavailable.
> - Missing data must remain explicitly missing.
> - Do not interpolate, fabricate, or silently substitute observations.
> 
> ## 2.3 Species baseline
> 
> The target species are:
> 
> - Cakalang (*Katsuwonus pelamis*)
> - Madidihang (*Thunnus albacares*)
> - Albakor (*Thunnus alalunga*)
> 
> Species-specific habitat modeling remains `SPECIES_MODEL_NOT_READY` until independently verified biological occurrence records are available.
> 
> Do not generate synthetic species presences from environmental predictors.
> 
> Do not describe environmental suitability surfaces as confirmed fishing grounds, nursery grounds, or spawning grounds.
> 
> # 3. REQUIRED REMEDIATION REGISTER
> 
> Create a remediation register covering every finding below. Use unique IDs and report:
> 
> - Finding ID.
> - Severity.
> - Original defect.
> - Root cause.
> - File and function affected.
> - Remediation applied.
> - Test performed.
> - Test result.
> - Remaining limitation.
> 
> ## 3.1 Chlorophyll configuration defect — F01
> 
> The v2.1 script defines:
> 
> `MODIS_AQUA`
> 
> but the chlorophyll processing module calls:
> 
> `CHLA_MODIS`
> 
> This is an undefined configuration key.
> 
> Required actions:
> 
> 1. Establish one canonical configuration key.
> 2. Update all module references consistently.
> 3. Add startup validation for every referenced collection.
> 4. Fail fast when a required collection or band is undefined.
> 5. Add a development test that proves the MODIS collection is actually loaded.
> 
> Do not silently substitute another collection when the configured collection fails.
> 
> ## 3.2 MODIS–GCOM-C fallback implementation — F02
> 
> The current implementation uses:
> 
> `modisMean.where(useGcomMask, gcomMean)`
> 
> This may not populate MODIS-masked pixels because the original MODIS mask can remain active.
> 
> Implement an explicit per-pixel fallback strategy.
> 
> Requirements:
> 
> 1. Preserve valid MODIS observations as the primary source.
> 2. Use GCOM-C only where MODIS is unavailable or invalid and GCOM-C has valid observations.
> 3. Respect the source-specific valid-data masks.
> 4. Apply scale factors exactly once.
> 5. Never replace valid MODIS pixels with GCOM-C merely because GCOM-C is available.
> 6. Preserve the distinction between fallback availability and actual fallback use.
> 
> Generate at minimum:
> 
> - `CHLA_VALUE`
> - `CHLA_SOURCE_CODE`
> - `MODIS_VALID_COUNT`
> - `GCOM_VALID_COUNT`
> - `FALLBACK_PIXEL_COUNT`
> - `FALLBACK_USED`
> - `CHLA_VALID_PIXEL_COUNT`
> 
> Use an explicit source code convention, documented in the output schema.
> 
> Possible states:
> 
> - `MODIS_PRIMARY`
> - `GCOM_C_FALLBACK`
> - `MIXED_SOURCE`
> - `ZERO_OBSERVATIONS`
> - `INVALID_DATA`
> 
> The source map must reflect actual pixel-level selection, not a static monthly label.
> 
> Verify the GCOM-C QA flags and actual band metadata before accepting its observations.
> 
> Do not assume that a fallback was used simply because the fallback sensor was available.
> 
> ## 3.3 HYCOM and CMEMS current data — F03/F04
> 
> Preserve the established source transition:
> 
> | Period | Source |
> |---|---|
> | Jan 2015–Aug 2024 | HYCOM primary |
> | Sep 2024–Dec 2025 | CMEMS intended fallback |
> 
> Known source details:
> 
> - HYCOM: `HYCOM/sea_water_velocity`
> - HYCOM depth: 0 m
> - HYCOM cessation: 5 September 2024
> - CMEMS asset reference: `projects/seca-513505/assets/cmems_phy_anfc`
> - CMEMS depth: 0.494 m
> - CMEMS dataset: `CMEMS_GLOBAL_ANALYSISFORECAST_PHY_001_024`
> 
> Critical requirements:
> 
> 1. Load and verify the actual CMEMS asset.
> 2. Resolve any mismatch between `cmems_phy_anfc` and alternative asset identifiers appearing in project files.
> 3. Do not report CMEMS as available if its asset cannot be loaded.
> 4. Do not report HYCOM as valid for every month solely from the calendar.
> 5. Calculate actual observation counts and valid spatial coverage.
> 6. Preserve source identity and depth metadata.
> 7. Keep the September 2024 HYCOM partial-cessation condition explicit.
> 8. Do not treat the five remaining days of September as a complete HYCOM month.
> 9. Do not substitute missing CMEMS values with fabricated values.
> 
> For every month, expose:
> 
> - `CURRENT_SOURCE_DATASET`
> - `CURRENT_SOURCE_SENSOR`
> - `CURRENT_DEPTH_M`
> - `CURRENT_EXPECTED_OBSERVATIONS`
> - `CURRENT_ACTUAL_OBSERVATIONS`
> - `CURRENT_VALID_PIXEL_COUNT`
> - `CURRENT_AOI_COVERAGE`
> - `CURRENT_MISSING_STATE`
> - `CURRENT_QA_STATE`
> 
> If no valid current asset exists, the monthly current product must remain masked and its state must explicitly indicate the missing asset or missing observations.
> 
> The existing state `VALID_WITH_CURRENT_FALLBACK` must not be used unless a real fallback was loaded and validated.
> 
> ## 3.4 Dynamic QA implementation — F05/F06
> 
> The current QA implementation contains hardcoded monthly states.
> 
> Replace it with dynamic QA based on actual observations and spatial validity.
> 
> QA must be computed independently for each variable:
> 
> - SST
> - Chlorophyll-a
> - Wind
> - Precipitation
> - Surface current
> - Wind stress
> - Thermal front
> - Ekman pumping
> - Bathymetry
> 
> At minimum, record:
> 
> - Expected observation count.
> - Actual catalog observation count.
> - Valid observation count.
> - Invalid observation count, if measurable.
> - Valid pixel count.
> - AOI geometry coverage.
> - Valid-data coverage.
> - Source dataset.
> - Sensor identity.
> - Missing-state reason.
> - Processing state.
> - Scientific QA state.
> 
> Use distinct states, such as:
> 
> - `AVAILABLE_FULL`
> - `AVAILABLE_PARTIAL`
> - `ZERO_OBSERVATIONS`
> - `MISSING_ASSET`
> - `INVALID_SOURCE_FLAG`
> - `INVALID_DATA`
> - `NOT_YET_LAUNCHED`
> - `NOT_EVALUATED`
> - `PROCESSING_FAILED`
> 
> Do not use `VALID`, `COMPLETE`, or `FULL_WPP573_AOI` as generic labels without measurable supporting evidence.
> 
> A successfully loaded AOI geometry does not mean that the variable has full valid-data coverage.
> 
> Separate:
> 
> 1. AOI geometry processing status.
> 2. Source catalog availability.
> 3. Observation completeness.
> 4. Valid-data spatial coverage.
> 5. Scientific validity.
> 
> ## 3.5 CFSv2 inventory reconciliation — F07
> 
> Dataset:
> 
> `NOAA/CFSV2/FOR6H_HARMONIZED`
> 
> Expected period:
> 
> January 2015–December 2025.
> 
> Theoretical total:
> 
> 16,072 six-hourly frames.
> 
> Previous inventory reported:
> 
> 16,061 available frames and 11 missing frames.
> 
> However, the supplied monthly availability records visibly account for only three missing frames:
> 
> - August 2024: 123/124, one missing.
> - December 2024: 122/124, two missing.
> 
> This leaves an eight-frame discrepancy against the previously reported 11 missing frames.
> 
> Do not guess the explanation.
> 
> Required actions:
> 
> 1. Reconstruct the complete expected six-hour timestamp sequence.
> 2. Compare expected timestamps against actual collection timestamps.
> 3. Identify every missing timestamp.
> 4. Identify invalid or flagged frames separately from absent frames.
> 5. Investigate the 21 late-2025 frames previously labeled `INVALID_SOURCE_FLAG`.
> 6. Reconcile the monthly CSV, annual inventory, and total inventory.
> 7. Produce an auditable timestamp-level discrepancy table.
> 8. Correct every affected monthly status.
> 
> Do not conflate:
> 
> - Missing frame.
> - Present but invalid frame.
> - Present and valid frame.
> - Missing spatial observations.
> 
> August 2024 and December 2024 must not be labeled fully complete if their expected frame counts are not met.
> 
> If the complete inventory cannot be independently reconstructed, report `INVENTORY_RECONCILIATION_PENDING`.
> 
> ## 3.6 Variable-specific temporal status — F08
> 
> The availability table's `COMPLETE` status is not sufficient as a global monthly status.
> 
> A month can have complete SST and wind but incomplete current or chlorophyll observations.
> 
> Implement separate monthly status fields for each variable.
> 
> A summary status may be generated only as a derived aggregation of those variable-specific states.
> 
> Never allow a valid status for one variable to override a missing or invalid status for another variable.
> 
> ## 3.7 AOI coverage semantics — F09
> 
> The current use of:
> 
> `FULL_WPP573_AOI`
> 
> is misleading when the underlying variable has masked or missing pixels.
> 
> Replace it with distinct fields:
> 
> - `AOI_GEOMETRY_STATUS`
> - `AOI_INTERSECTION_STATUS`
> - `VALID_DATA_COVERAGE_FRACTION`
> - `VALID_DATA_COVERAGE_STATUS`
> 
> Calculate coverage from actual valid pixels relative to the relevant AOI or grid-cell area.
> 
> Do not equate geometry clipping with valid-data coverage.
> 
> # 4. PHYSICAL OCEANOGRAPHY REMEDIATION
> 
> ## 4.1 Wind stress — F10
> 
> The v2.1 approach of computing wind stress from individual six-hourly wind frames before monthly averaging is conceptually appropriate.
> 
> Preserve this approach.
> 
> Use one canonical air-density constant:
> 
> `rho_air = 1.225 kg/m³`
> 
> Ensure the same value is used in:
> 
> - Production code.
> - Physical unit tests.
> - Documentation.
> - QA reports.
> 
> For the established test:
> 
> - Wind speed = 10 m/s.
> - Drag coefficient = 0.00145.
> - Air density = 1.225 kg/m³.
> 
> Expected wind stress magnitude:
> 
> `0.177625 N/m²`
> 
> The previous script's `rho_air = 1.22` is inconsistent with the validated test and must be reconciled.
> 
> Retain the Wu-type drag coefficient formulation only with explicit documentation of its applicable wind-speed range and coefficient limits.
> 
> Do not use monthly mean wind speed as a substitute for frame-level stress calculation.
> 
> Record frame counts and valid wind observations contributing to monthly stress.
> 
> ## 4.2 Thermal front — F11
> 
> The current thermal-front implementation uses an assumed 0.25° OISST spacing.
> 
> Do not apply a universal fixed spacing to all input data.
> 
> Requirements:
> 
> 1. Confirm the native projection and pixel spacing.
> 2. Derive physical x/y spacing from the actual source projection and latitude.
> 3. Convert gradient magnitude into °C/km.
> 4. Confirm the behavior of `Image.gradient()` and any smoothing kernel.
> 5. Resolve the documentation's claimed Sobel `/8` normalization against the actual code.
> 6. Avoid double normalization.
> 7. Preserve missing pixels and mask boundaries.
> 
> Create synthetic tests using:
> 
> - Constant SST: expected gradient 0 °C/km.
> - Known east-west gradient.
> - Known north-south gradient.
> - A test at two different latitudes.
> - A test confirming that the same physical gradient produces comparable °C/km values.
> 
> Do not report the thermal-front module as validated based only on visual inspection.
> 
> ## 4.3 Ekman pumping — F12
> 
> The v2.1 beta-term sign is already corrected to the chosen convention.
> 
> Preserve the documented formulation:
> 
> `w_E = curl(tau)/(rho_water*f) + beta*tau_x/(rho_water*f²)`
> 
> where:
> 
> - `curl(tau) = d(tau_y)/dx - d(tau_x)/dy`
> - `f = 2*Omega*sin(latitude)`
> - `beta = 2*Omega*cos(latitude)/EarthRadius`
> 
> However, do not assume that the numerical implementation is correct merely because the formula is correct.
> 
> Verify:
> 
> 1. Metric derivative conversion.
> 2. Projection and grid spacing.
> 3. Gradient axis orientation.
> 4. Sign conventions in the Southern Hemisphere.
> 5. Coriolis threshold behavior.
> 6. Unit conversion to m/day.
> 7. Masking near the equator.
> 
> Re-run the analytical physical tests using the actual production functions.
> 
> Expected previously established test values:
> 
> - UT-05: zero stress curl gives zero pumping.
> - UT-06: Southern Hemisphere upwelling approximately `+1.51632 m/day` under the documented sign convention.
> - UT-07: corresponding downwelling approximately `-1.51632 m/day`.
> 
> The earlier value of 1.68 m/day for UT-06 is incorrect and must not reappear.
> 
> Clearly state that the beta-plane approximation and Coriolis threshold are modeling assumptions, not universal physical truth.
> 
> # 5. SPATIAL GRID AGGREGATION — F13
> 
> This is a critical implementation requirement.
> 
> The current script defines grid and aggregation modules, but `processMonth()` does not actually use the canonical grid aggregation pipeline.
> 
> Implement the real connection:
> 
> `processMonth() → variable processing → QA → provenance → canonical grid aggregation → monthly grid output`
> 
> Requirements:
> 
> 1. Load `GRID_010_REGIONAL_8129`.
> 2. Validate its unique cell IDs.
> 3. Validate its three cell classes.
> 4. Validate the total of 8,129 active cells.
> 5. Do not use the 17,280 candidate bounding-box cells as analysis units.
> 6. Aggregate each monthly variable to the canonical grid.
> 7. Preserve the original cell identifier.
> 8. Retain AOI intersection fraction and ocean fraction as separate properties.
> 9. Retain valid-data coverage fraction separately.
> 10. Record observation counts supporting each aggregate.
> 
> Each monthly cell record should include, where applicable:
> 
> - `cell_id`
> - `year`
> - `month`
> - `year_month`
> - `cell_class`
> - `aoi_fraction`
> - `ocean_fraction`
> - `valid_data_coverage_fraction`
> - `sst_mean`
> - `sst_min`
> - `sst_max`
> - `sst_stddev`
> - `chla_mean`
> - `wind_u_mean`
> - `wind_v_mean`
> - `wind_speed_mean`
> - `precipitation_mean`
> - `current_u_mean`
> - `current_v_mean`
> - `current_speed_mean`
> - `wind_stress_x_mean`
> - `wind_stress_y_mean`
> - `thermal_front_mean`
> - `ekman_pumping_mean`
> - `bathy_mean`
> - variable-specific valid observation counts
> - variable-specific QA states
> - source provenance fields
> 
> Only include a variable when its input and aggregation are scientifically valid.
> 
> ## 5.1 Aggregation scale and projection
> 
> Do not apply a fixed 10 km scale to every variable without justification.
> 
> Use source-aware aggregation settings.
> 
> Document:
> 
> - Native source resolution.
> - Source projection.
> - Aggregation scale.
> - Resampling method.
> - Spatial support.
> - Whether aggregation is area-weighted or pixel-weighted.
> 
> Do not imply that resampling a coarse product to a finer grid creates additional information.
> 
> Do not claim area-weighted means unless the actual implementation uses valid area weights.
> 
> If an accurate area-weighted method is not feasible in the current implementation, explicitly label the result as a pixel-weighted statistic and document the limitation.
> 
> ## 5.2 Boundary cells
> 
> Coastal and outer AOI cells require explicit handling.
> 
> Do not rely solely on centroid-in-water tests.
> 
> Keep the canonical grid class and AOI fraction.
> 
> Do not treat an entire partially intersecting cell as fully inside the AOI.
> 
> # 6. AOI AND GRID INTEGRITY — F14
> 
> Add startup assertions for:
> 
> - AOI asset availability.
> - AOI geometry validity.
> - AOI area reconciliation.
> - Master geometry identity.
> - Grid asset availability.
> - Grid unique IDs.
> - Grid cell count.
> - Grid class counts.
> - Grid/AOI intersection reconciliation.
> 
> Expected AOI area:
> 
> `933749.49 km²`
> 
> A failed critical assertion must stop analytical processing.
> 
> Do not silently substitute a rectangle, bounding box, simplified AOI, or another geometry.
> 
> Visualization envelopes may remain in the dashboard only when clearly identified as visualization boundaries, not analytical AOI.
> 
> # 7. BATHYMETRY VALIDATION — F15
> 
> The v2.1 script uses:
> 
> `NOAA/NGDC/ETOPO1`
> 
> and the `bedrock` band.
> 
> Verify actual dataset metadata and band semantics.
> 
> Determine whether the selected band represents elevation and whether conversion to positive-down depth is appropriate for ocean pixels.
> 
> Requirements:
> 
> 1. Confirm native units.
> 2. Confirm vertical reference/datum metadata if available.
> 3. Confirm sign convention.
> 4. Mask land and invalid values correctly.
> 5. Document the transformation from elevation to depth.
> 6. Do not label an elevation band as direct bathymetric depth without explaining the conversion.
> 
> Do not invent datum metadata if it is not available.
> 
> # 8. DATA PROVENANCE — F16
> 
> The current provenance module contains static strings and is not sufficiently connected to the output.
> 
> Implement provenance at the variable and monthly-grid level.
> 
> At minimum, retain:
> 
> - Source dataset ID.
> - Source sensor.
> - Source band.
> - Native units.
> - Scale factor.
> - Offset.
> - Native spatial resolution.
> - Native temporal resolution.
> - Processing date.
> - Processing version.
> - Observation count.
> - Fallback state.
> - QA state.
> - Missing-state reason.
> 
> For chlorophyll, preserve pixel-level source selection.
> 
> For current, preserve HYCOM/CMEMS transition and depth.
> 
> For wind, preserve CFSv2 source and six-hourly sampling.
> 
> For every monthly output, it must be possible to trace each value to its source and processing pathway.
> 
> Do not attach unsupported static provenance labels that imply a source was actually used.
> 
> # 9. CFSv2 VARIABLE HARMONIZATION — F17
> 
> Verify the known March 2021 band harmonization issue.
> 
> Do not assume a single band naming convention applies to every historical image.
> 
> Requirements:
> 
> 1. Inspect actual image band names across representative periods.
> 2. Determine whether a band rename or harmonization step is required.
> 3. Apply a consistent output schema.
> 4. Fail fast if required bands are absent.
> 5. Document the date range and mapping used.
> 6. Test at least one image before, during, and after the affected period.
> 
> Do not fabricate or infer missing bands.
> 
> # 10. PROCESSING PIPELINE INTEGRATION — F18
> 
> The v2.1 main routine currently previews only April 2024.
> 
> Keep that limited preview capability, but create a modular production-ready monthly processing function.
> 
> Required architecture:
> 
> `loadMonth()`
> `→ processSST()`
> `→ processChlorophyll()`
> `→ processWind()`
> `→ processWindStress()`
> `→ processCurrent()`
> `→ processThermalFront()`
> `→ processEkman()`
> `→ processBathymetry()`
> `→ calculateVariableQA()`
> `→ attachProvenance()`
> `→ aggregateToCanonicalGrid()`
> `→ validateMonthlyOutput()`
> 
> The monthly function must be callable for any month in the 2015–2025 calendar.
> 
> Do not execute all 132 months during this remediation.
> 
> Do not claim that the complete 132-month pipeline is operational until the controlled monthly development tests have passed.
> 
> # 11. EXECUTION SAFETY LOCKS
> 
> The following configuration must remain enforced:
> 
> - `MODE = DEVELOPMENT`
> - `ENABLE_FULL_BATCH = false`
> - `ENABLE_EXPORT = false`
> - `ENABLE_ASSET_WRITE = false`
> - `ENABLE_BULK_TASK_SUBMISSION = false`
> - `ENABLE_SPECIES_ML = false`
> 
> The remediation MUST NOT:
> 
> - Run a 12-month pilot.
> - Run a 132-month batch.
> - Submit bulk export tasks.
> - Write to production assets.
> - Replace canonical baseline files.
> - Change the canonical AOI or grid.
> - Train species models using synthetic labels.
> 
> Add a fail-closed safety guard.
> 
> If any production or bulk execution flag is enabled, the script must stop and require explicit authorization.
> 
> A development preview must not accidentally trigger exports or asset writes.
> 
> # 12. TESTING REQUIREMENTS
> 
> All tests must exercise the actual production functions wherever possible.
> 
> Do not pass a test merely by reproducing the formula in a separate Python calculation.
> 
> Distinguish between:
> 
> - Static code inspection.
> - Configuration validation.
> - GEE runtime test.
> - Synthetic numerical test.
> - Actual data availability test.
> - Full spatial aggregation test.
> 
> ## 12.1 Required tests
> 
> | Test ID | Test | Expected outcome |
> |---|---|---|
> | T01 | AOI asset loading | PASS |
> | T02 | AOI area reconciliation | Matches canonical baseline within documented tolerance |
> | T03 | Grid asset loading | 8,129 cells |
> | T04 | Grid unique ID validation | No duplicates |
> | T05 | Grid class reconciliation | 7,166 / 501 / 462 |
> | T06 | MODIS configuration key | No undefined key |
> | T07 | MODIS monthly loading | Valid collection and band |
> | T08 | GCOM-C fallback | Correct pixel-level fallback |
> | T09 | Chl source provenance | Correct source code per pixel |
> | T10 | HYCOM primary period | Actual counts and coverage |
> | T11 | September 2024 current | Explicit partial-cessation handling |
> | T12 | CMEMS missing asset | Correct missing-state handling |
> | T13 | CFSv2 timestamp inventory | Reconciled expected/actual timestamps |
> | T14 | CFSv2 partial month | Partial status, not false complete |
> | T15 | CFSv2 harmonization | Correct historical band mapping |
> | T16 | Wind stress UT-03 | 0.177625 N/m² |
> | T17 | Thermal front constant field | 0 °C/km |
> | T18 | Thermal front known gradient | Correct °C/km |
> | T19 | Ekman UT-05 | Zero pumping |
> | T20 | Ekman UT-06 | +1.51632 m/day |
> | T21 | Ekman UT-07 | -1.51632 m/day |
> | T22 | Bathymetry sign convention | Correct positive-down ocean depth |
> | T23 | Variable-specific QA | Independent state per variable |
> | T24 | Provenance attachment | Source metadata attached |
> | T25 | Monthly grid aggregation | Canonical 8,129 cells |
> | T26 | Boundary-cell fractions | AOI/ocean fractions distinct |
> | T27 | Missing-data preservation | No fabricated observations |
> | T28 | Safety locks | No export or bulk task execution |
> | T29 | Monthly output schema | All required fields present |
> | T30 | Single-month integration | Complete controlled development run |
> 
> If a test cannot be run because an external asset is unavailable, mark it:
> 
> `BLOCKED_EXTERNAL_DEPENDENCY`
> 
> Do not mark it PASS.
> 
> If a test only validates the arithmetic but not the GEE implementation, label it:
> 
> `NUMERICAL_UNIT_TEST_ONLY`
> 
> Do not present it as an end-to-end scientific validation.
> 
> ## 12.2 Required development test months
> 
> Use a small, representative set of months:
> 
> 1. April 2024 — established working reference.
> 2. August 2024 — CFSv2 partial observation month.
> 3. September 2024 — HYCOM cessation and missing CMEMS asset.
> 4. October 2024 — post-HYCOM current data state.
> 5. December 2024 — CFSv2 partial observation month.
> 6. July 2021 — MODIS chlorophyll anomaly and fallback assessment.
> 7. November 2021 — MODIS chlorophyll anomaly and fallback assessment.
> 8. January 2018 — GCOM-C operational period check.
> 9. A month before the March 2021 CFSv2 harmonization boundary.
> 10. A month after that boundary.
> 
> These are controlled development tests only.
> 
> Do not process the entire calendar or generate full monthly exports.
> 
> # 13. OUTPUT DELIVERABLES
> 
> Produce the following artifacts.
> 
> ## D01 — Remediated GEE script
> 
> `gee/SEACAST_PRIGI_GEE_PRODUCTION_2015_2025_v2_2.js`
> 
> Must contain all accepted remediation changes.
> 
> ## D02 — Remediation register
> 
> `docs/PHASE_4_2_2_REMEDIATION_REGISTER.md`
> 
> Include all findings, severity, correction, evidence, and residual limitations.
> 
> ## D03 — QA schema
> 
> `docs/PHASE_4_2_2_MONTHLY_QA_SCHEMA.md`
> 
> Document variable-specific QA states and their calculation rules.
> 
> ## D04 — Provenance schema
> 
> `docs/PHASE_4_2_2_DATA_PROVENANCE_SCHEMA.md`
> 
> Document source attribution, sensor transitions, scale factors, and fallback logic.
> 
> ## D05 — CFSv2 inventory reconciliation
> 
> `reports/CFSV2_TIMESTAMP_RECONCILIATION_2015_2025.csv`
> 
> Include expected timestamps, observed timestamps, missing frames, invalid frames, and final monthly status.
> 
> ## D06 — Development test results
> 
> `reports/PHASE_4_2_2_DEVELOPMENT_TEST_RESULTS.csv`
> 
> Include test ID, execution environment, test input, expected result, actual result, status, and evidence.
> 
> ## D07 — Monthly output schema example
> 
> `reports/PHASE_4_2_2_MONTHLY_GRID_SCHEMA_SAMPLE.csv`
> 
> A small representative sample only. Do not generate a 132-month dataset.
> 
> ## D08 — Technical execution report
> 
> `reports/PHASE_4_2_2_ENGINEERING_EXECUTION_REPORT.md`
> 
> Include:
> 
> - Files inspected.
> - Files modified.
> - Functions changed.
> - Actual tests executed.
> - Test results.
> - GEE dependencies.
> - Unresolved blockers.
> - Known limitations.
> - Safety-lock verification.
> - Final readiness recommendation.
> 
> # 14. SCIENTIFIC REPORTING RULES
> 
> The following interpretation constraints remain mandatory.
> 
> 1. Chl-a is a productivity proxy, not direct prey biomass.
> 2. SST fronts are physical features, not proof of fish presence.
> 3. Current velocity does not establish fish migration.
> 4. VBD indicates light-equipped vessel activity, not species occurrence.
> 5. PPN Prigi landings do not provide fishing coordinates.
> 6. CPUE requires matched catch and effort data.
> 7. Habitat suitability is not a confirmed fishing-ground map.
> 8. Nursery and spawning claims require biological evidence.
> 9. Bycatch risk requires appropriate bycatch and effort observations.
> 10. An 11-year observation record alone does not establish climate change.
> 11. Coarse-source resampling does not increase native information content.
> 12. Model disagreement is not automatically a formal confidence interval.
> 
> Do not weaken these scientific constraints during implementation.
> 
> # 15. FINAL ACCEPTANCE GATES
> 
> The remediation must be assessed against five separate gates.
> 
> **Gate A — Baseline Integrity**
> 
> AOI, grid, temporal calendar, and canonical assets remain unchanged.
> 
> **Gate B — Engineering Integrity**
> 
> Configuration, processing functions, grid aggregation, safety locks, and output schema work as intended.
> 
> **Gate C — Data QA and Provenance**
> 
> Monthly availability, valid coverage, fallback use, source identity, and missing states are computed from actual evidence.
> 
> **Gate D — Physical and Numerical Integrity**
> 
> Wind stress, thermal fronts, Ekman pumping, and bathymetry pass their applicable tests using the actual production implementation.
> 
> **Gate E — Controlled Monthly Integration**
> 
> Representative months run successfully through the complete development pipeline and produce traceable canonical-grid outputs.
> 
> Final verdict must be one of:
> 
> - `PASS — READY FOR NEXT CONTROLLED PHASE`
> - `CONDITIONAL PASS — SPECIFIC REMEDIATION REMAINS`
> - `FAIL — CRITICAL SCIENTIFIC OR ENGINEERING DEFECTS`
> - `BLOCKED — EXTERNAL DATA OR ASSET DEPENDENCY`
> 
> A gate cannot pass solely because documentation claims it is complete.
> 
> # 16. STOP CONDITION
> 
> After all deliverables have been generated and all applicable development tests have been executed:
> 
> 1. Stop execution.
> 2. Do not run the 12-month pilot.
> 3. Do not run the 132-month Full Batch.
> 4. Do not submit production exports.
> 5. Do not write production assets.
> 6. Do not proceed to the next phase without explicit user approval.
> 
> Present the final report with:
> 
> - Executive decision.
> - Gate A–E results.
> - Critical defects corrected.
> - Remaining blockers.
> - Tests passed, failed, and blocked.
> - Exact file paths of all deliverables.
> - Explicit confirmation that no pilot or Full Batch was executed.
> 
> **The objective is a scientifically defensible and technically executable v2.2 development pipeline—not a report that merely declares the system ready.**

#### Prompt #28 — `2026-11-02 19:55:05 WIB` (Step `2379`, Baris Log `2379`)

![Bukti Screenshot Prompt #28](prompt_screenshots/prompt_028.png)

> ini kode terbaru gee tolong di benerin 
> 
> /**
>  * SEACAST PRIGI — GEE SCRIPT v2.3.1 (DEVELOPMENT CANDIDATE; audit remediation of v2.3)
>  * Target: WPPNRI 573 | 2015-01..2025-12 | canonical 0.10 deg grid (8,129 cells)
>  *
>  * POLICY: DEVELOPMENT only. No Export.* call exists in this file. No asset write, no batch,
>  * no species ML. Analytical processing is FAIL-CLOSED: it only runs if preflight passes against
>  * the real cloud assets. A bounding box is never an analytical boundary.
>  *
>  * ES5 only (Code Editor safe). Everything marked "ASSUMPTION" is unverified until the
>  * development tests in TEST_MODULE are run inside the Code Editor.
>  */
> 
> // ============================================================================
> // 1. CONFIG_MODULE
> // ============================================================================
> var CONFIG_MODULE = {
>   METADATA: {
>     SYSTEM_NAME: "SEACAST PRIGI",
>     VERSION: "v2.3.1-DEVELOPMENT-CANDIDATE",
>     PIPELINE_ID: "SEACAST_PRIGI_v2.3.1",
>     DOMAIN: "WPPNRI 573",
>     HARBOR_COORDS: [111.7275, -8.2833]
>   },
>   EXECUTION: {
>     MODE: "DEVELOPMENT",
>     ENABLE_FULL_BATCH: false,
>     ENABLE_EXPORT: false,
>     ENABLE_PRODUCTION_EXPORT: false,
>     ENABLE_ASSET_WRITE: false,
>     ENABLE_BULK_TASK_SUBMISSION: false,
>     ENABLE_SPECIES_ML: false,
>     TEST_YEAR: 2024,
>     TEST_MONTH: 4,
>     RUN_DEV_TESTS: true
>   },
>   SPATIAL: {
>     MASTER_AOI_AREA_EPSG6933_KM2: 933749.49,
>     AREA_TOLERANCE_REL: 1e-3,                 // declared tolerance (researcher may tighten)
>     EXPECTED_ISLAND_HOLES: 1400,              // from project baseline; interpretation (interior rings) to be confirmed
>     GRID: {
>       TOTAL: 8129,
>       CLASS_COUNTS: {PURE_OCEAN: 7166, COASTAL_BOUNDARY: 501, OUTER_AOI_BOUNDARY: 462},
>       ID_PROPERTY: "cell_id",
>       CLASS_PROPERTY: "cell_class",
>       AOI_FRACTION_PROPERTY: "aoi_fraction",
>       OCEAN_FRACTION_PROPERTY: "ocean_fraction",
>       CELL_DEG: 0.10,
>       RECON_SAMPLE_CELLS: 40,
>       RECON_SAMPLE_TOL_ABS: 0.02,
>       RECON_SUM_TOL_REL: 0.01
>     },
>     CANDIDATE_BBOX_MATRIX_CELLS: 17280,       // NEVER an analytical grid
>     BBOX_LIMITS: {WEST: 102.50, EAST: 126.50, SOUTH: -14.00, NORTH: -6.80}, // visualization only
>     CRS_GEOGRAPHIC: "EPSG:4326",
>     CRS_EQUAL_AREA: "EPSG:6933"
>   },
>   TEMPORAL: {
>     START_YEAR: 2015,
>     END_YEAR: 2025,
>     HYCOM_LAST_FULL_YM: 202408,
>     HYCOM_PARTIAL_YM: 202409
>   },
>   ASSETS: {
>     MASTER_AOI: "projects/seca-513505/assets/AOI_WPP573_MASTER",
>     CANONICAL_GRID: "projects/seca-513505/assets/GRID_010_REGIONAL_8129",
>     CMEMS_INGESTED: false,                    // must stay false: no validated CMEMS loader exists
>     CMEMS_EXPECTED_SOURCE: "CMEMS_GLOBAL_ANALYSISFORECAST_PHY_001_024",
>     CMEMS_EXPECTED_DEPTH_M: 0.494
>   },
>   COLLECTIONS: {
>     OISST: "NOAA/CDR/OISST/V2_1",
>     CHLA_MODIS: "NASA/OCEANDATA/MODIS-Aqua/L3SMI",
>     CHLA_GCOM_C: "JAXA/GCOM-C/L3/OCEAN/CHLA/V3",
>     CFSV2_HARMONIZED: "NOAA/CFSV2/FOR6H_HARMONIZED",
>     HYCOM_VELOCITY: "HYCOM/sea_water_velocity",
>     ETOPO1: "NOAA/NGDC/ETOPO1"
>   },
>   // CFSv2 inventory QC. UNRESOLVED: authoritative timestamps are NOT in the project files supplied.
>   // Do NOT invent them. Fill from the authoritative inventory, then set INVENTORY_RESOLVED = true.
>   CFSV2_QC: {
>     EXPECTED_FRAMES_TOTAL: 16072,
>     AVAILABLE_FRAMES_TOTAL: 16061,
>     MISSING_FRAME_COUNT: 11,                  // 3 in 2024, 8 in 2025 (baseline inventory)
>     INVALID_FRAME_COUNT: 21,                  // late-2025 INVALID_SOURCE_FLAG (baseline inventory)
>     INVENTORY_RESOLVED: false,
>     MISSING_FRAMES: [],                       // [{t_ms: <system:time_start>, note: "..."}]  x11
>     INVALID_FRAMES: [],                       // [{t_ms: <system:time_start>, reason: "INVALID_SOURCE_FLAG"}] x21
>     BLOCK_FROM_YM: 202401                     // months affected by unresolved inventory (conservative)
>     // NOTE: no blanket wind-speed plausibility cutoff (e.g. >40 m/s) is applied.
>   },
>   PHYSICS: {
>     RHO_AIR: 1.225,
>     RHO_SEAWATER: 1025.0,
>     OMEGA: 7.2921e-5,
>     R_EARTH: 6371000.0,
>     CORIOLIS_MIN_ABS: 1.0e-5,
>     WU_CD_MIN: 1.0e-3,
>     WU_CD_MAX: 2.5e-3,
>     DEG_M_EQ: 111319.49,
>     METERS_PER_DEG_LAT: 111132.95,
>     FRONT_THRESHOLD_C_KM: 0.05,               // declared
>     CHLA_MIN_VALID: 0.01,
>     CHLA_MAX_VALID: 30.0,
>     SST_MIN_VALID: 18.0,
>     SST_MAX_VALID: 35.0,
>     SST_SCALE: 0.01,                          // catalog-declared
>     HYCOM_CURRENT_SCALE: 0.001,               // catalog-declared; NOT verified in script
>     GCOM_C_SCALE_FACTOR: 0.0016               // UNVERIFIED unless preflight finds metadata evidence
>   },
>   NATIVE_DEG: {                               // nominal; real projection is read from the collections
>     OISST: 0.25, MODIS: 1 / 24, GCOM: 1 / 24, CFSV2: 0.205, HYCOM: 0.08, ETOPO1: 1 / 60
>   },
>   QA: {
>     VALID_COVERAGE_MIN: 0.90,                 // declared, NOT calibrated
>     BLOCK_COVERAGE_MIN: 0.50,                 // declared, NOT calibrated
>     REQUIRED_VARIABLES: ["sst", "chla", "wind", "stress", "current", "front", "ekman", "bathy"],
>     OPTIONAL_VARIABLES: []                    // researcher policy: variables whose absence only qualifies
>   },
>   TEST_TOLERANCE_REL: 0.01,                   // declared tolerance for synthetic physics tests
>   VIS_PALETTES: {
>     SST: ['040274','0502a3','0502ce','0602ff','235cb1','307ef3','269db1','30c8e2','3be285','86e26f','b4e247','eff322','e29f17','e24213','830502'],
>     CHLA: ['000033','0000ff','00ffff','00ff00','ffff00','ff7f00','ff0000','7f0000'],
>     WIND: ['000080','0000ff','00ffff','ffff00','ff0000','800000'],
>     CURRENT: ['08306b','2171b5','6baed6','bdd7e7','eff3ff'],
>     FRONT: ['ffffff','fee08b','fdae61','f46d43','d53e4f','9e0142'],
>     EKMAN: ['053061','2166ac','4393c3','92c5de','f7f7f7','fddbc7','f4a582','d6604d','b2182b','67001f'],
>     BATHY: ['081d58','253494','225ea8','1d91c0','41b6c4','7fcdbb','c7e9b4']
>   },
> 
>   /** Fail-closed startup validation. Accepts an optional config object so tests can probe it. */
>   validate: function(cfgObj) {
>     var c = cfgObj || this;
>     var ex = c.EXECUTION;
>     if (ex.MODE !== "DEVELOPMENT") { throw new Error("[SECURITY] Only MODE='DEVELOPMENT' permitted."); }
>     if (ex.ENABLE_FULL_BATCH || ex.ENABLE_EXPORT || ex.ENABLE_PRODUCTION_EXPORT ||
>         ex.ENABLE_ASSET_WRITE || ex.ENABLE_BULK_TASK_SUBMISSION || ex.ENABLE_SPECIES_ML) {
>       throw new Error("[SECURITY] A production-related gate is active in DEVELOPMENT mode.");
>     }
>     if (c.ASSETS.CMEMS_INGESTED) {
>       throw new Error("[CONFIG] CMEMS_INGESTED=true is unsupported: no validated CMEMS loader exists in v2.3.1.");
>     }
>     var req = ['OISST', 'CHLA_MODIS', 'CHLA_GCOM_C', 'CFSV2_HARMONIZED', 'HYCOM_VELOCITY', 'ETOPO1'];
>     for (var i = 0; i < req.length; i++) {
>       if (typeof c.COLLECTIONS[req[i]] !== 'string') { throw new Error("[CONFIG] Missing collection key: " + req[i]); }
>     }
>     var q = c.CFSV2_QC;
>     if (q.INVENTORY_RESOLVED &&
>         (q.MISSING_FRAMES.length !== q.MISSING_FRAME_COUNT || q.INVALID_FRAMES.length !== q.INVALID_FRAME_COUNT)) {
>       throw new Error("[CONFIG] CFSV2_QC.INVENTORY_RESOLVED=true but timestamp lists do not match 11 missing / 21 invalid.");
>     }
>     if (c.SPATIAL.GRID.TOTAL === c.SPATIAL.CANDIDATE_BBOX_MATRIX_CELLS) {
>       throw new Error("[CONFIG] Candidate 17,280 bbox matrix must never be the analytical grid.");
>     }
>     return true;
>   }
> };
> CONFIG_MODULE.validate();
> 
> 
> // ============================================================================
> // 2. UTIL — collection bundles, projections, native-grid gradients
> // ============================================================================
> var UTIL = (function(cfg) {
>   var P = cfg.PHYSICS;
>   var MERIDIAN_RATIO = P.METERS_PER_DEG_LAT / P.DEG_M_EQ;
> 
>   function pad2(m) { return (m < 10) ? '0' + m : '' + m; }
> 
>   function monthWindow(year, month) {
>     var ny = (month === 12) ? year + 1 : year;
>     var nm = (month === 12) ? 1 : month + 1;
>     var leap = (year % 4 === 0 && (year % 100 !== 0 || year % 400 === 0));
>     var days = (month === 2) ? (leap ? 29 : 28) :
>                ((month === 4 || month === 6 || month === 9 || month === 11) ? 30 : 31);
>     return {start: year + '-' + pad2(month) + '-01', end: ny + '-' + pad2(nm) + '-01',
>             days: days, ym: year + '-' + pad2(month), ymNum: year * 100 + month};
>   }
> 
>   function geoProj(deg) { return ee.Projection('EPSG:4326').scale(deg, deg); }
> 
>   /** Never throws: returns {ok, value|error}. */
>   function getInfoSafe(obj) {
>     try { return {ok: true, value: obj.getInfo()}; }
>     catch (e) { return {ok: false, error: String((e && e.message) ? e.message : e)}; }
>   }
> 
>   /**
>    * Keeps the ORIGINAL collection and its ORIGINAL count separate from the safe collection.
>    * `safe` may contain a masked dummy and must only be used for image operations.
>    * Availability must always be derived from rawCount, never from safe.size().
>    */
>   function bundle(raw, bands) {
>     var zeros = bands.map(function() { return 0; });
>     var dummy = ee.Image.constant(zeros).rename(bands).updateMask(0);
>     var safe = ee.ImageCollection(ee.Algorithms.If(raw.size().gt(0), raw, ee.ImageCollection([dummy])));
>     return {raw: raw, rawCount: raw.size(), safe: safe};
>   }
> 
>   /** Native projection of the first real image; documented fallback only when the collection is empty. */
>   function nativeProjection(raw, fallback) {
>     return ee.Projection(ee.Algorithms.If(raw.size().gt(0), ee.Image(raw.first()).projection(), fallback));
>   }
> 
>   function maskedImage(name) { return ee.Image.constant(0).updateMask(0).rename(name).toFloat(); }
> 
>   function nz(x) { return ee.Number(ee.Algorithms.If(ee.Algorithms.IsEqual(x, null), 0, x)); }
> 
>   // Sobel kernels; response sums to 8*delta. Convention: +x east, +y north ASSUMING un-flipped
>   // correlation with row 0 = north. NOT ASSUMED TRUE: validated by TEST T13/T14.
>   var KX = ee.Kernel.fixed(3, 3, [[-1, 0, 1], [-2, 0, 2], [-1, 0, 1]], -1, -1, false);
>   var KY = ee.Kernel.fixed(3, 3, [[1, 2, 1], [0, 0, 0], [-1, -2, -1]], -1, -1, false);
> 
>   /**
>    * Native-grid spatial derivatives per metre. Spacing is derived from the image's own
>    * projection (nominalScale), with latitude-dependent longitudinal distance.
>    * `img` must carry its native projection (setDefaultProjection / native asset).
>    */
>   function nativeGradients(img) {
>     var proj = img.projection();
>     var native = img.reproject(proj);
>     var scaleM = ee.Number(proj.nominalScale());
>     var latRad = ee.Image.pixelLonLat().select('latitude').reproject(proj).multiply(Math.PI / 180.0);
>     var dxM = latRad.cos().multiply(scaleM);
>     var dyM = ee.Image.constant(scaleM.multiply(MERIDIAN_RATIO));
>     return {
>       native: native, latRad: latRad,
>       ddx: native.convolve(KX).divide(dxM.multiply(8.0)),
>       ddy: native.convolve(KY).divide(dyM.multiply(8.0))
>     };
>   }
> 
>   return {pad2: pad2, monthWindow: monthWindow, geoProj: geoProj, getInfoSafe: getInfoSafe,
>           bundle: bundle, nativeProjection: nativeProjection, maskedImage: maskedImage, nz: nz,
>           nativeGradients: nativeGradients, MERIDIAN_RATIO: MERIDIAN_RATIO};
> })(CONFIG_MODULE);
> 
> 
> // ============================================================================
> // 3. PREFLIGHT_MODULE — AOI / grid loading and validation (fail-closed)
> // ============================================================================
> var PREFLIGHT_MODULE = (function(cfg) {
>   var S = cfg.SPATIAL, G = S.GRID;
>   var gcomScaleStatus = {status: 'UNVERIFIED', evidence: 'preflight not run'};
> 
>   function check(list, id, name, status, detail) {
>     list.push({id: id, name: name, status: status, detail: detail});
>   }
> 
>   function verifyGcomScale() {
>     var coll = ee.ImageCollection(cfg.COLLECTIONS.CHLA_GCOM_C).filterDate('2023-06-01', '2023-07-01');
>     var r = UTIL.getInfoSafe(ee.Image(coll.first()));
>     if (!r.ok) { return {status: 'UNVERIFIED', evidence: 'cannot read GCOM-C sample image: ' + r.error}; }
>     var props = (r.value && r.value.properties) || {};
>     var cands = [];
>     for (var k in props) {
>       if (typeof props[k] === 'number' && /slope|scale/i.test(k)) { cands.push(k + '=' + props[k]); }
>       if (typeof props[k] === 'number' && /slope|scale/i.test(k) &&
>           Math.abs(props[k] - cfg.PHYSICS.GCOM_C_SCALE_FACTOR) < 1e-9) {
>         return {status: 'VERIFIED', evidence: k + '=' + props[k]};
>       }
>     }
>     return {status: 'UNVERIFIED', evidence: 'no metadata property equals configured scale; candidates: [' + cands.join(', ') + ']'};
>   }
> 
>   function run() {
>     var checks = [];
>     var out = {ok: false, checks: checks, aoiGeom: null, gridFC: null, blockedReason: null};
>     var aoiFC = ee.FeatureCollection(cfg.ASSETS.MASTER_AOI);
>     var gridFC = ee.FeatureCollection(cfg.ASSETS.CANONICAL_GRID);
> 
>     // --- AOI load
>     var n = UTIL.getInfoSafe(aoiFC.size());
>     if (!n.ok || !(n.value >= 1)) {
>       check(checks, 'AOI_LOAD', 'Master AOI asset accessible', n.ok ? 'FAIL' : 'BLOCKED',
>             n.ok ? 'asset has no features' : n.error);
>       out.blockedReason = 'MASTER_AOI asset inaccessible or empty; analytical pipeline NOT executed.';
>       return out;
>     }
>     var geom = (n.value === 1) ? ee.Feature(aoiFC.first()).geometry() : aoiFC.geometry(1);
>     out.aoiGeom = geom;
>     check(checks, 'AOI_LOAD', 'Master AOI asset accessible', 'PASS', 'features=' + n.value);
> 
>     // --- area EPSG:6933
>     var a = UTIL.getInfoSafe(geom.area(1, S.CRS_EQUAL_AREA).divide(1e6));
>     if (a.ok) {
>       var rel = Math.abs(a.value - S.MASTER_AOI_AREA_EPSG6933_KM2) / S.MASTER_AOI_AREA_EPSG6933_KM2;
>       check(checks, 'AOI_AREA', 'AOI area EPSG:6933 vs 933,749.49 km2',
>             rel <= S.AREA_TOLERANCE_REL ? 'PASS' : 'FAIL', 'area_km2=' + a.value + ' rel_diff=' + rel);
>     } else { check(checks, 'AOI_AREA', 'AOI area', 'BLOCKED', a.error); }
> 
>     // --- geometry type / holes (GEE has no isValid(); partial validity evidence only)
>     var holes = ee.Number(ee.Algorithms.If(geom.type().equals('Polygon'),
>       ee.List(geom.coordinates()).size().subtract(1),
>       ee.List(geom.coordinates()).map(function(p) { return ee.List(p).size().subtract(1); })
>         .reduce(ee.Reducer.sum())));
>     var h = UTIL.getInfoSafe(ee.Dictionary({type: geom.type(), holes: holes, empty: geom.isUnbounded()}));
>     if (h.ok) {
>       var okType = (h.value.type === 'Polygon' || h.value.type === 'MultiPolygon') && !h.value.empty;
>       check(checks, 'AOI_GEOM', 'Geometry type/non-empty (GEE exposes no isValid())',
>             okType ? 'PASS' : 'FAIL', JSON.stringify(h.value));
>       check(checks, 'AOI_HOLES', 'Interior rings (island holes) == ' + S.EXPECTED_ISLAND_HOLES,
>             h.value.holes === S.EXPECTED_ISLAND_HOLES ? 'PASS' : 'FAIL', 'holes=' + h.value.holes);
>     } else {
>       check(checks, 'AOI_GEOM', 'Geometry type/holes', 'BLOCKED', h.error);
>       check(checks, 'AOI_HOLES', 'Interior rings', 'BLOCKED', h.error);
>     }
> 
>     // --- grid load / count / uniqueness / classes
>     var gn = UTIL.getInfoSafe(gridFC.size());
>     if (!gn.ok) {
>       check(checks, 'GRID_COUNT', 'Canonical grid accessible', 'BLOCKED', gn.error);
>       out.blockedReason = 'CANONICAL_GRID asset inaccessible; analytical pipeline NOT executed.';
>       return finish(out);
>     }
>     check(checks, 'GRID_COUNT', 'Grid count == ' + G.TOTAL,
>           gn.value === G.TOTAL ? 'PASS' : 'FAIL', 'count=' + gn.value);
>     var ids = UTIL.getInfoSafe(ee.Dictionary({
>       n_ids: gridFC.aggregate_array(G.ID_PROPERTY).size(),
>       n_unique: gridFC.aggregate_array(G.ID_PROPERTY).distinct().size(),
>       classes: gridFC.aggregate_histogram(G.CLASS_PROPERTY)
>     }));
>     if (ids.ok) {
>       check(checks, 'GRID_IDS', 'Unique non-null cell IDs',
>             (ids.value.n_ids === G.TOTAL && ids.value.n_unique === G.TOTAL) ? 'PASS' : 'FAIL',
>             'ids=' + ids.value.n_ids + ' unique=' + ids.value.n_unique);
>       var cls = ids.value.classes || {}, clsOk = true, keys = Object.keys(G.CLASS_COUNTS);
>       for (var i = 0; i < keys.length; i++) { if (cls[keys[i]] !== G.CLASS_COUNTS[keys[i]]) { clsOk = false; } }
>       if (Object.keys(cls).length !== keys.length) { clsOk = false; }
>       check(checks, 'GRID_CLASSES', 'Class distribution 7166/501/462', clsOk ? 'PASS' : 'FAIL', JSON.stringify(cls));
>     } else {
>       check(checks, 'GRID_IDS', 'Unique cell IDs', 'BLOCKED', ids.error);
>       check(checks, 'GRID_CLASSES', 'Class distribution', 'BLOCKED', ids.error);
>     }
> 
>     // --- grid <-> AOI reconciliation (property-based sum + direct sample intersection)
>     var withArea = gridFC.map(function(f) {
>       var ar = f.geometry().area(1, S.CRS_EQUAL_AREA);
>       return f.set('_cell_km2', ar.divide(1e6));
>     });
>     var rec = UTIL.getInfoSafe(withArea.map(function(f) {
>       return f.set('_aoi_km2', ee.Number(f.get(G.AOI_FRACTION_PROPERTY)).multiply(ee.Number(f.get('_cell_km2'))));
>     }).aggregate_sum('_aoi_km2'));
>     if (rec.ok && rec.value !== null) {
>       var relR = Math.abs(rec.value - S.MASTER_AOI_AREA_EPSG6933_KM2) / S.MASTER_AOI_AREA_EPSG6933_KM2;
>       check(checks, 'GRID_AOI_SUM', 'sum(aoi_fraction*cell_area) vs AOI area',
>             relR <= G.RECON_SUM_TOL_REL ? 'PASS' : 'FAIL', 'sum_km2=' + rec.value + ' rel=' + relR);
>     } else {
>       check(checks, 'GRID_AOI_SUM', 'sum(aoi_fraction*cell_area) vs AOI area', 'BLOCKED',
>             rec.ok ? 'property ' + G.AOI_FRACTION_PROPERTY + ' absent' : rec.error);
>     }
>     var samp = withArea.sort(G.ID_PROPERTY).limit(G.RECON_SAMPLE_CELLS).map(function(f) {
>       var inter = f.geometry().intersection(geom, 10).area(10, S.CRS_EQUAL_AREA).divide(1e6);
>       var frac = inter.divide(ee.Number(f.get('_cell_km2')));
>       return f.set('_diff', frac.subtract(ee.Number(f.get(G.AOI_FRACTION_PROPERTY))).abs());
>     });
>     var sd = UTIL.getInfoSafe(samp.aggregate_max('_diff'));
>     if (sd.ok && sd.value !== null) {
>       check(checks, 'GRID_AOI_SAMPLE', 'Direct cell∩AOI fraction vs property (sample of ' + G.RECON_SAMPLE_CELLS + ')',
>             sd.value <= G.RECON_SAMPLE_TOL_ABS ? 'PASS' : 'FAIL', 'max_abs_diff=' + sd.value);
>     } else {
>       check(checks, 'GRID_AOI_SAMPLE', 'Direct cell∩AOI sample', 'BLOCKED', sd.ok ? 'null result' : sd.error);
>     }
> 
>     // --- GCOM-C scale (does not block pipeline; blocks GCOM-dependent chl-a QA claims)
>     gcomScaleStatus = verifyGcomScale();
>     check(checks, 'GCOM_SCALE', 'GCOM-C scale factor evidence (non-gating)',
>           gcomScaleStatus.status === 'VERIFIED' ? 'PASS' : 'UNVERIFIED', gcomScaleStatus.evidence);
> 
>     out.gridFC = gridFC;
>     return finish(out);
>   }
> 
>   function finish(out) {
>     var gating = out.checks.filter(function(c) { return c.id !== 'GCOM_SCALE'; });
>     var bad = gating.filter(function(c) { return c.status !== 'PASS'; });
>     out.ok = (bad.length === 0) && !!out.gridFC && !!out.aoiGeom;
>     if (!out.ok && !out.blockedReason) {
>       out.blockedReason = 'Preflight failed: ' + bad.map(function(c) { return c.id + '=' + c.status; }).join(', ');
>     }
>     return out;
>   }
> 
>   return {run: run, getGcomScaleStatus: function() { return gcomScaleStatus; }};
> })(CONFIG_MODULE);
> 
> 
> // ============================================================================
> // 4. SST_MODULE
> // ============================================================================
> var SST_MODULE = (function(cfg) {
>   function process(start, end, geom) {
>     var P = cfg.PHYSICS;
>     var raw = ee.ImageCollection(cfg.COLLECTIONS.OISST).filterDate(start, end).filterBounds(geom).select('sst');
>     var b = UTIL.bundle(raw, ['sst']);
>     var proj = UTIL.nativeProjection(raw, UTIL.geoProj(cfg.NATIVE_DEG.OISST));
>     var coll = b.safe.map(function(img) {
>       var c = img.multiply(P.SST_SCALE);
>       return c.updateMask(c.gte(P.SST_MIN_VALID).and(c.lte(P.SST_MAX_VALID)));
>     });
>     var img = coll.mean().rename('sst_mean_c').addBands([
>       coll.min().rename('sst_min_c'), coll.max().rename('sst_max_c'),
>       coll.reduce(ee.Reducer.stdDev()).rename('sst_stddev_c'),
>       coll.count().rename('sst_obs_count')
>     ]).setDefaultProjection(proj);       // composites otherwise lose the native grid
>     return {img: img, rawCount: b.rawCount, proj: proj};
>   }
>   return {process: process};
> })(CONFIG_MODULE);
> 
> 
> // ============================================================================
> // 5. CHLOROPHYLL_MODULE — explicit target projection, per-pixel source arbitration
> // ============================================================================
> var CHLOROPHYLL_MODULE = (function(cfg) {
>   /**
>    * Target grid = MODIS Aqua native projection (documented). GCOM-C is brought onto it by
>    * NEAREST-NEIGHBOUR reprojection (GEE default for reproject): no interpolation, no invented detail.
>    * Source code: 0 = no valid source, 1 = MODIS Aqua, 2 = GCOM-C fallback.
>    */
>   function process(start, end, geom) {
>     var P = cfg.PHYSICS;
>     var modisRaw = ee.ImageCollection(cfg.COLLECTIONS.CHLA_MODIS).filterDate(start, end).filterBounds(geom).select('chlor_a');
>     var mb = UTIL.bundle(modisRaw, ['chlor_a']);
>     var target = UTIL.nativeProjection(modisRaw, UTIL.geoProj(cfg.NATIVE_DEG.MODIS));
> 
>     var modis = mb.safe.map(function(img) {
>       return img.updateMask(img.gte(P.CHLA_MIN_VALID).and(img.lte(P.CHLA_MAX_VALID)));
>     });
>     var modisCount = modis.count().rename('modis_valid_count').setDefaultProjection(target);
>     var modisMean = modis.mean().rename('modis_mean').setDefaultProjection(target);
>     var modisValid = modisCount.gt(0).and(modisMean.mask()).rename('modis_valid');
> 
>     var gcomRaw = ee.ImageCollection(cfg.COLLECTIONS.CHLA_GCOM_C).filterDate(start, end).filterBounds(geom).select('CHLA_AVE');
>     var gb = UTIL.bundle(gcomRaw, ['CHLA_AVE']);
>     var gProj = UTIL.nativeProjection(gcomRaw, target);
>     var gcom = gb.safe.map(function(img) {
>       var s = img.multiply(P.GCOM_C_SCALE_FACTOR);
>       return s.updateMask(s.gte(P.CHLA_MIN_VALID).and(s.lte(P.CHLA_MAX_VALID)));
>     });
>     var gcomCount = gcom.count().rename('gcom_valid_count').setDefaultProjection(gProj).reproject(target);
>     var gcomMean = gcom.mean().rename('gcom_mean').setDefaultProjection(gProj).reproject(target);
>     var gcomValid = gcomCount.gt(0).and(gcomMean.mask()).rename('gcom_valid');
> 
>     var fallback = gcomValid.and(modisValid.not());
> 
>     // value and source are built from the SAME masks -> spatially consistent by construction
>     var value = ee.ImageCollection([gcomMean.updateMask(gcomValid), modisMean.updateMask(modisValid)])
>       .mosaic().rename('chla_mg_m3').reproject(target);
>     var source = ee.ImageCollection([ee.Image.constant(2).updateMask(fallback),
>                                      ee.Image.constant(1).updateMask(modisValid)])
>       .mosaic().unmask(0).rename('chla_source_code').reproject(target);
> 
>     var validAny = modisValid.or(gcomValid).rename('chla_valid_flag').reproject(target);
>     var modisFlag = modisValid.rename('chla_modis_flag').reproject(target);
>     var gcomFlag = fallback.rename('chla_gcom_fallback_flag').reproject(target);
>     var logv = value.updateMask(value.gt(0)).log10().rename('chla_log10');
> 
>     var img = value.addBands([source, modisCount, gcomCount.reproject(target), modisFlag, gcomFlag, validAny, logv]);
> 
>     // Actual pixel statistics (counts, not Boolean rasters), over the AOI domain at target grid
>     var stack = ee.Image.constant(1).rename('domain').addBands([modisFlag, gcomFlag, validAny]).reproject(target);
>     var sums = stack.reduceRegion({reducer: ee.Reducer.sum(), geometry: geom, crs: target,
>       scale: target.nominalScale(), maxPixels: 1e10, tileScale: 8});
>     var dom = ee.Number(sums.get('domain'));
>     var mp = ee.Number(sums.get('chla_modis_flag')), gp = ee.Number(sums.get('chla_gcom_fallback_flag'));
>     var vp = ee.Number(sums.get('chla_valid_flag'));
>     var summary = ee.Dictionary({
>       domain_px: dom, modis_px: mp, gcom_fallback_px: gp, valid_px: vp, nodata_px: dom.subtract(vp),
>       modis_frac: mp.divide(dom), gcom_fallback_frac: gp.divide(dom), nodata_frac: dom.subtract(vp).divide(dom),
>       modis_raw_count: mb.rawCount, gcom_raw_count: gb.rawCount
>     });
>     return {img: img, proj: target, rawCount: mb.rawCount, gcomRawCount: gb.rawCount, summary: summary};
>   }
>   return {process: process};
> })(CONFIG_MODULE);
> 
> 
> // ============================================================================
> // 6. CFSV2_MODULE — timestamp inventory, QC exclusion, wind, stress
> // ============================================================================
> var CFSV2_MODULE = (function(cfg) {
>   var U = 'u-component_of_wind_height_above_ground';
>   var V = 'v-component_of_wind_height_above_ground';
>   var PR = 'Precipitation_rate_surface_6_Hour_Average';
> 
>   /** Raw count is taken from the original collection, before any dummy is introduced. */
>   function getBundle(start, end, geom, excludeOverrideMs) {
>     var qc = cfg.CFSV2_QC;
>     var raw = ee.ImageCollection(cfg.COLLECTIONS.CFSV2_HARMONIZED).filterDate(start, end).filterBounds(geom);
>     var excl = excludeOverrideMs ? excludeOverrideMs :
>       (qc.INVENTORY_RESOLVED ? qc.INVALID_FRAMES.map(function(x) { return x.t_ms; }) : []);
>     var valid = excl.length ? raw.filter(ee.Filter.inList('system:time_start', excl).not()) : raw;
>     var ub = UTIL.bundle(valid, [U, V, PR]);
>     var proj = UTIL.nativeProjection(raw, UTIL.geoProj(cfg.NATIVE_DEG.CFSV2));
>     var rawCount = raw.size(), validCount = valid.size();
>     return {raw: raw, rawCount: rawCount, valid: valid, validCount: validCount,
>             excludedCount: rawCount.subtract(validCount), safe: ub.safe, proj: proj,
>             inventoryResolved: qc.INVENTORY_RESOLVED};
>   }
> 
>   /** Dev tool: derive missing 6-hourly timestamps from the ACTUAL collection (nothing fabricated). */
>   function missingTimestamps(start, end, geom) {
>     var d0 = new Date(start + 'T00:00:00Z').getTime(), d1 = new Date(end + 'T00:00:00Z').getTime();
>     var expected = [];
>     for (var t = d0; t < d1; t += 6 * 3600 * 1000) { expected.push(t); }
>     var actual = ee.ImageCollection(cfg.COLLECTIONS.CFSV2_HARMONIZED).filterDate(start, end)
>       .filterBounds(geom).aggregate_array('system:time_start');
>     return {expectedCount: expected.length,
>             missing: ee.List(expected).removeAll(actual)};
>   }
> 
>   function processWind(bundleObj) {
>     var coll = bundleObj.safe, proj = bundleObj.proj;
>     var u = coll.select(U).mean().rename('u_wind_m_s');
>     var v = coll.select(V).mean().rename('v_wind_m_s');
>     var precip = coll.select(PR).mean().multiply(86400.0).rename('precip_mm_day');
>     var n = coll.select(U).count().rename('wind_obs_count');
>     var spdVec = u.pow(2).add(v.pow(2)).sqrt().rename('wind_speed_from_mean_m_s');
>     var spdMean = coll.map(function(img) {
>       return img.select(U).pow(2).add(img.select(V).pow(2)).sqrt().rename('s');
>     }).mean().rename('wind_speed_mean_m_s');
>     return u.addBands([v, spdVec, spdMean, precip, n]).setDefaultProjection(proj);
>   }
> 
>   /** tau = rho_air * Cd(W) * W * (u,v), Wu (1982) Cd clamped; computed per 6-hourly frame BEFORE averaging. */
>   function processStress(bundleObj) {
>     var P = cfg.PHYSICS, proj = bundleObj.proj;
>     var st = bundleObj.safe.map(function(img) {
>       var u = img.select(U), v = img.select(V);
>       var w = u.pow(2).add(v.pow(2)).sqrt();
>       var cd = w.multiply(0.065).add(0.8).multiply(1e-3).clamp(P.WU_CD_MIN, P.WU_CD_MAX);
>       var f = cd.multiply(P.RHO_AIR).multiply(w);
>       return ee.Image.cat([f.multiply(u).rename('tau_x'), f.multiply(v).rename('tau_y'), f.multiply(w).rename('tau_mag')]);
>     });
>     return st.select('tau_x').mean().rename('tau_x_mean').addBands([
>       st.select('tau_y').mean().rename('tau_y_mean'),
>       st.select('tau_mag').mean().rename('wind_stress_tau_mag'),
>       st.select('tau_x').count().rename('stress_obs_count')
>     ]).setDefaultProjection(proj);
>   }
> 
>   return {getBundle: getBundle, missingTimestamps: missingTimestamps,
>           processWind: processWind, processStress: processStress};
> })(CONFIG_MODULE);
> 
> 
> // ============================================================================
> // 7. CURRENT_MODULE — HYCOM actual observations; CMEMS pending (zero fabrication)
> // ============================================================================
> var CURRENT_MODULE = (function(cfg) {
>   function loadHycomWindow(start, end, geom) {
>     var raw = ee.ImageCollection(cfg.COLLECTIONS.HYCOM_VELOCITY).filterDate(start, end)
>       .filterBounds(geom).select(['velocity_u_0', 'velocity_v_0']);
>     var b = UTIL.bundle(raw, ['velocity_u_0', 'velocity_v_0']);
>     var proj = UTIL.nativeProjection(raw, UTIL.geoProj(cfg.NATIVE_DEG.HYCOM));
>     var k = cfg.PHYSICS.HYCOM_CURRENT_SCALE;
>     var u = b.safe.select('velocity_u_0').mean().multiply(k).rename('u_current_m_s');
>     var v = b.safe.select('velocity_v_0').mean().multiply(k).rename('v_current_m_s');
>     var spd = u.pow(2).add(v.pow(2)).sqrt().rename('current_speed_m_s');
>     var cnt = b.safe.select('velocity_u_0').count().rename('current_obs_count');
>     return {img: u.addBands([v, spd, cnt]).setDefaultProjection(proj), rawCount: b.rawCount, proj: proj,
>             tmin: raw.aggregate_min('system:time_start'), tmax: raw.aggregate_max('system:time_start')};
>   }
> 
>   function process(year, month, start, end, geom) {
>     var ym = year * 100 + month, T = cfg.TEMPORAL, C = cfg.COLLECTIONS;
>     var policy = (ym <= T.HYCOM_LAST_FULL_YM) ? 'HYCOM_PRIMARY' :
>                  (ym === T.HYCOM_PARTIAL_YM ? 'HYCOM_PARTIAL_TRANSITION' : 'CMEMS_EXPECTED');
>     if (policy === 'CMEMS_EXPECTED') {
>       var proj = UTIL.geoProj(1 / 12);
>       var m = UTIL.maskedImage;
>       var img = m('u_current_m_s').addBands([m('v_current_m_s'), m('current_speed_m_s'),
>         ee.Image.constant(0).rename('current_obs_count')]).setDefaultProjection(proj);
>       return {img: img, rawCount: ee.Number(0), proj: proj, policy: policy, meta: ee.Dictionary({
>         expected_source: cfg.ASSETS.CMEMS_EXPECTED_SOURCE, actual_source: 'NONE',
>         source_status: 'CMEMS_ASSET_PENDING', missing_state: 'SENSOR_FALLBACK_MISSING_ASSET',
>         depth_level_m: cfg.ASSETS.CMEMS_EXPECTED_DEPTH_M, observation_count: 0,
>         first_obs: 'N/A', last_obs: 'N/A'})};
>     }
>     var h = loadHycomWindow(start, end, geom);
>     var has = h.rawCount.gt(0);
>     var partial = (policy === 'HYCOM_PARTIAL_TRANSITION');
>     var meta = ee.Dictionary({
>       expected_source: C.HYCOM_VELOCITY,
>       actual_source: ee.Algorithms.If(has, C.HYCOM_VELOCITY, 'NONE'),
>       source_status: ee.Algorithms.If(has, partial ? 'PARTIAL_PERIOD' : 'AVAILABLE_PRIMARY', 'NO_DATA'),
>       missing_state: ee.Algorithms.If(has, partial ? 'PARTIAL_PERIOD_NOT_FULL_MONTH' : 'AVAILABLE', 'SENSOR_FALLBACK_MISSING_ASSET'),
>       depth_level_m: 0.0,
>       observation_count: h.rawCount,
>       first_obs: ee.Algorithms.If(has, ee.Date(h.tmin).format('YYYY-MM-dd HH:mm'), 'N/A'),
>       last_obs: ee.Algorithms.If(has, ee.Date(h.tmax).format('YYYY-MM-dd HH:mm'), 'N/A')
>     });
>     return {img: h.img, rawCount: h.rawCount, proj: h.proj, policy: policy, meta: meta};
>   }
>   return {process: process, loadHycomWindow: loadHycomWindow};
> })(CONFIG_MODULE);
> 
> 
> // ============================================================================
> // 8. THERMAL_FRONT_MODULE — native-grid Sobel gradient in deg C / km
> // ============================================================================
> var THERMAL_FRONT_MODULE = (function(cfg) {
>   /** `sstMean` must carry its native projection. Returns SIGNED components and magnitude. */
>   function compute(sstMean) {
>     var g = UTIL.nativeGradients(sstMean.select('sst_mean_c'));
>     var dx = g.ddx.multiply(1000.0).rename('sst_dTdx_c_km');
>     var dy = g.ddy.multiply(1000.0).rename('sst_dTdy_c_km');
>     var mag = dx.pow(2).add(dy.pow(2)).sqrt().rename('sst_gradient_deg_km');
>     var flag = mag.gte(cfg.PHYSICS.FRONT_THRESHOLD_C_KM).rename('thermal_front_flag');
>     return dx.addBands([dy, mag, flag]);
>   }
>   return {compute: compute};
> })(CONFIG_MODULE);
> 
> 
> // ============================================================================
> // 9. EKMAN_MODULE — w_E = curl(tau)/(rho f) + beta tau_x/(rho f^2)
> // ============================================================================
> var EKMAN_MODULE = (function(cfg) {
>   /** tauX/tauY single-band images carrying their native projection. Spacing from projection metadata. */
>   function fromTau(tauX, tauY) {
>     var P = cfg.PHYSICS;
>     var gx = UTIL.nativeGradients(tauX), gy = UTIL.nativeGradients(tauY);
>     var curl = gy.ddx.subtract(gx.ddy).rename('wind_stress_curl');     // N m^-3
>     var latRad = gy.latRad;
>     var f = latRad.sin().multiply(2.0 * P.OMEGA).rename('coriolis_f');
>     var safeF = f.updateMask(f.abs().gte(P.CORIOLIS_MIN_ABS));
>     var beta = latRad.cos().multiply(2.0 * P.OMEGA / P.R_EARTH).rename('beta_param');
>     var tauXn = gx.native;
>     var termCurl = curl.divide(safeF.multiply(P.RHO_SEAWATER));
>     var termBeta = beta.multiply(tauXn).divide(safeF.pow(2).multiply(P.RHO_SEAWATER));
>     var w = termCurl.add(termBeta).rename('ekman_w_e_m_s');
>     return curl.addBands([f, beta, w, w.multiply(86400.0).rename('ekman_w_e_m_day'),
>                           w.gt(0).rename('upwelling_favorable_flag')]);
>   }
>   function process(stressImg) {
>     return fromTau(stressImg.select('tau_x_mean'), stressImg.select('tau_y_mean'));
>   }
>   return {fromTau: fromTau, process: process};
> })(CONFIG_MODULE);
> 
> 
> // ============================================================================
> // 10. BATHYMETRY_MODULE — ETOPO1 elevation vs positive depth
> // ============================================================================
> var BATHYMETRY_MODULE = (function(cfg) {
>   function process() {
>     var etopo = ee.Image(cfg.COLLECTIONS.ETOPO1).select('bedrock');
>     var elev = etopo.rename('elevation_m');
>     var ocean = elev.lt(0);
>     var depth = elev.multiply(-1.0).updateMask(ocean).rename('depth_m');
>     var slope = ee.Terrain.slope(elev).rename('slope_deg');
>     return {img: elev.addBands([depth, slope, ocean.rename('is_ocean_mask')]),
>             proj: etopo.projection(), rawCount: ee.Number(1)};
>   }
>   return {process: process};
> })(CONFIG_MODULE);
> 
> 
> // ============================================================================
> // 11. QA_MODULE — per-variable, observation- and pixel-based
> // ============================================================================
> var QA_MODULE = (function(cfg) {
>   var Q = cfg.QA;
> 
>   function reasonFor(st) {
>     return ee.Dictionary({
>       VALID: 'NONE',
>       NO_DATA: 'SOURCE_COLLECTION_EMPTY_OR_ASSET_MISSING',
>       NO_VALID_DATA: 'COLLECTION_NON_EMPTY_BUT_NO_VALID_PIXELS_IN_DOMAIN',
>       LOW_COVERAGE: 'VALID_PIXEL_FRACTION_BELOW_BLOCK_THRESHOLD',
>       PARTIAL_COVERAGE: 'VALID_PIXEL_FRACTION_BELOW_VALID_THRESHOLD',
>       BLOCKED_UNRESOLVED_QC: 'AUTHORITATIVE_QC_TIMESTAMPS_UNRESOLVED',
>       BLOCKED_UNVERIFIED_SCALE: 'SCALE_FACTOR_NOT_VERIFIED_FROM_METADATA',
>       MISSING_OPTIONAL: 'OPTIONAL_VARIABLE_MISSING'
>     }).get(st, 'UNSPECIFIED');
>   }
> 
>   /**
>    * spec: {key, img, band, proj, rawCount, countBand?, override?, overrideIf?}
>    * Domain = AOI geometry (islands excluded), evaluated on the variable's OWN native grid
>    * (nominalScale of its projection) - not a rectangle and not one global scale.
>    */
>   function variable(spec, geom, out) {
>     var stack = ee.Image.constant(1).rename('domain')
>       .addBands(spec.img.select(spec.band).mask().rename('valid')).reproject(spec.proj);
>     var sums = stack.reduceRegion({reducer: ee.Reducer.sum(), geometry: geom, crs: spec.proj,
>       scale: spec.proj.nominalScale(), maxPixels: 1e10, tileScale: 8});
>     var dom = ee.Number(sums.get('domain')), val = ee.Number(sums.get('valid'));
>     var cov = ee.Number(ee.Algorithms.If(dom.gt(0), val.divide(dom), 0));
>     var raw = ee.Number(spec.rawCount);
> 
>     var st = ee.String(ee.Algorithms.If(raw.eq(0), 'NO_DATA',
>       ee.Algorithms.If(val.eq(0), 'NO_VALID_DATA',
>         ee.Algorithms.If(cov.lt(Q.BLOCK_COVERAGE_MIN), 'LOW_COVERAGE',
>           ee.Algorithms.If(cov.lt(Q.VALID_COVERAGE_MIN), 'PARTIAL_COVERAGE', 'VALID')))));
>     if (spec.overrideIf) { st = ee.String(ee.Algorithms.If(spec.overrideIf, spec.overrideStatus, st)); }
>     if (spec.override) { st = ee.String(spec.override); }
>     if (Q.OPTIONAL_VARIABLES.indexOf(spec.key) >= 0) {
>       st = ee.String(ee.Algorithms.If(st.equals('NO_DATA'), 'MISSING_OPTIONAL', st));
>     }
>     var k = spec.key;
>     out[k + '_source_raw_count'] = raw;
>     out[k + '_valid_px'] = val;
>     out[k + '_domain_px'] = dom;
>     out[k + '_valid_coverage_fraction'] = cov;
>     out[k + '_native_scale_m'] = spec.proj.nominalScale();
>     out[k + '_collection_non_empty'] = raw.gt(0);
>     out[k + '_valid_pixels_present'] = val.gt(0);
>     out[k + '_qa_status'] = st;
>     out[k + '_missing_reason'] = reasonFor(st);
>     if (spec.countBand) {
>       out[k + '_max_valid_obs_per_px'] = spec.img.select(spec.countBand).reduceRegion({
>         reducer: ee.Reducer.max(), geometry: geom, crs: spec.proj, scale: spec.proj.nominalScale(),
>         maxPixels: 1e10, tileScale: 8}).get(spec.countBand);
>     }
>     return st;
>   }
> 
>   function evaluate(ctx) {
>     var geom = ctx.geom, out = {}, statuses = {};
>     var cfsBlocked = (ctx.w.ymNum >= cfg.CFSV2_QC.BLOCK_FROM_YM) && !cfg.CFSV2_QC.INVENTORY_RESOLVED;
>     var cfsOverride = cfsBlocked ? 'BLOCKED_UNRESOLVED_QC' : null;
>     var gcomUnverified = (PREFLIGHT_MODULE.getGcomScaleStatus().status !== 'VERIFIED');
> 
>     statuses.sst = variable({key: 'sst', img: ctx.composite, band: 'sst_mean_c', proj: ctx.sst.proj,
>       rawCount: ctx.sst.rawCount, countBand: 'sst_obs_count'}, geom, out);
>     statuses.chla = variable({key: 'chla', img: ctx.composite, band: 'chla_mg_m3', proj: ctx.chla.proj,
>       rawCount: ctx.chla.rawCount, countBand: 'modis_valid_count',
>       overrideIf: gcomUnverified ? ee.Number(ctx.chla.summary.get('gcom_fallback_px')).gt(0) : null,
>       overrideStatus: 'BLOCKED_UNVERIFIED_SCALE'}, geom, out);
>     statuses.wind = variable({key: 'wind', img: ctx.composite, band: 'wind_speed_mean_m_s', proj: ctx.cfs.proj,
>       rawCount: ctx.cfs.rawCount, countBand: 'wind_obs_count', override: cfsOverride}, geom, out);
>     statuses.stress = variable({key: 'stress', img: ctx.composite, band: 'wind_stress_tau_mag', proj: ctx.cfs.proj,
>       rawCount: ctx.cfs.rawCount, countBand: 'stress_obs_count', override: cfsOverride}, geom, out);
>     statuses.current = variable({key: 'current', img: ctx.composite, band: 'current_speed_m_s', proj: ctx.current.proj,
>       rawCount: ctx.current.rawCount, countBand: 'current_obs_count'}, geom, out);
>     statuses.front = variable({key: 'front', img: ctx.composite, band: 'sst_gradient_deg_km', proj: ctx.sst.proj,
>       rawCount: ctx.sst.rawCount}, geom, out);
>     statuses.ekman = variable({key: 'ekman', img: ctx.composite, band: 'ekman_w_e_m_s', proj: ctx.cfs.proj,
>       rawCount: ctx.cfs.rawCount, override: cfsOverride}, geom, out);
>     statuses.bathy = variable({key: 'bathy', img: ctx.composite, band: 'depth_m', proj: ctx.bathy.proj,
>       rawCount: ctx.bathy.rawCount}, geom, out);
> 
>     // CFSv2 frame inventory (expected / available / excluded / valid kept separate)
>     var expected = ctx.w.days * 4;
>     out.cfsv2_expected_frames = expected;
>     out.cfsv2_available_frames = ctx.cfs.rawCount;
>     out.cfsv2_excluded_frames = ctx.cfs.excludedCount;
>     out.cfsv2_valid_frames = ctx.cfs.validCount;
>     out.cfsv2_missing_frames_vs_expected = ee.Number(expected).subtract(ctx.cfs.rawCount);
>     out.cfsv2_inventory_resolved = cfg.CFSV2_QC.INVENTORY_RESOLVED;
>     var framesStatus = ee.String(ee.Algorithms.If(ctx.cfs.validCount.gte(expected), 'FULL',
>       ee.Algorithms.If(ctx.cfs.validCount.gt(0), 'PARTIAL_FRAMES', 'NONE')));
>     out.cfsv2_frames_status = framesStatus;
> 
>     // Chlorophyll source statistics and current-source metadata
>     out.chla_summary = ctx.chla.summary;
>     out.chla_gcom_scale_status = PREFLIGHT_MODULE.getGcomScaleStatus().status;
>     out.current_meta = ctx.current.meta;
>     out.coverage_domain = 'AOI geometry (island holes excluded); evaluated on each variable native grid';
>     out.thresholds = {valid_min: Q.VALID_COVERAGE_MIN, block_min: Q.BLOCK_COVERAGE_MIN, status: 'DECLARED_NOT_CALIBRATED'};
> 
>     // Verdict
>     var list = ee.List(Q.REQUIRED_VARIABLES.map(function(k) { return statuses[k]; }));
>     function has(s) { return list.contains(s); }
>     var blockedInvalid = has('NO_VALID_DATA').or(has('BLOCKED_UNRESOLVED_QC')).or(has('BLOCKED_UNVERIFIED_SCALE'));
>     var qualified = has('PARTIAL_COVERAGE').or(has('MISSING_OPTIONAL')).or(framesStatus.equals('PARTIAL_FRAMES'));
>     out.scientific_qa_verdict = ee.Algorithms.If(has('NO_DATA'), 'BLOCKED_MISSING_SOURCE',
>       ee.Algorithms.If(blockedInvalid, 'BLOCKED_INVALID_DATA',
>         ee.Algorithms.If(has('LOW_COVERAGE'), 'BLOCKED_SPATIAL_COVERAGE',
>           ee.Algorithms.If(qualified, 'PASS_QUALIFIED_DATA', 'PASS_HIGH_QUALITY'))));
>     out.year_month = ctx.w.ym;
>     return ee.Dictionary(out);
>   }
>   return {evaluate: evaluate};
> })(CONFIG_MODULE);
> 
> 
> // ============================================================================
> // 12. PROVENANCE_MODULE — attached to images and feature tables
> // ============================================================================
> var PROVENANCE_MODULE = (function(cfg) {
>   function add(o, p, v) { for (var k in v) { o[p + '_' + k] = v[k]; } }
> 
>   function build(ctx) {
>     var C = cfg.COLLECTIONS, P = cfg.PHYSICS, w = ctx.w, o = {};
>     o.processing_version = cfg.METADATA.PIPELINE_ID;
>     o.year_month = w.ym; o.period_start = w.start; o.period_end_exclusive = w.end;
>     add(o, 'sst', {source_id: C.OISST, actual_sensor: 'NOAA CDR OISST v2.1', expected_sensor: 'NOAA CDR OISST v2.1',
>       native_res_m: ctx.sst.proj.nominalScale(), scale_factor: P.SST_SCALE, scale_status: 'CATALOG_DECLARED',
>       obs_count: ctx.sst.rawCount, qc_exclusions: 'validity range mask only', missing_state: 'N/A'});
>     add(o, 'chla', {source_id: C.CHLA_MODIS, fallback_id: C.CHLA_GCOM_C, actual_sensor: 'MODIS-Aqua primary / GCOM-C fallback per pixel',
>       expected_sensor: 'MODIS-Aqua', native_res_m: ctx.chla.proj.nominalScale(), resampling: 'nearest-neighbour onto MODIS native grid',
>       gcom_scale_factor: P.GCOM_C_SCALE_FACTOR, gcom_scale_status: PREFLIGHT_MODULE.getGcomScaleStatus().status,
>       obs_count_modis: ctx.chla.rawCount, obs_count_gcom: ctx.chla.gcomRawCount,
>       qc_exclusions: 'validity range mask only', missing_state: 'see chla_summary'});
>     add(o, 'cfsv2', {source_id: C.CFSV2_HARMONIZED, actual_sensor: 'NOAA CFSv2 6-hourly forecast product', expected_sensor: 'same',
>       native_res_m: ctx.cfs.proj.nominalScale(), scale_factor: 'N/A', obs_count_raw: ctx.cfs.rawCount,
>       obs_count_valid: ctx.cfs.validCount, excluded_frames: ctx.cfs.excludedCount,
>       qc_exclusions: cfg.CFSV2_QC.INVENTORY_RESOLVED ? 'timestamp list applied' : 'UNRESOLVED: authoritative timestamps not supplied',
>       missing_state: cfg.CFSV2_QC.INVENTORY_RESOLVED ? 'resolved' : 'UNRESOLVED'});
>     add(o, 'current', {source_id: C.HYCOM_VELOCITY, expected_sensor: ctx.current.meta.get('expected_source'),
>       actual_sensor: ctx.current.meta.get('actual_source'), source_status: ctx.current.meta.get('source_status'),
>       missing_state: ctx.current.meta.get('missing_state'), depth_level_m: ctx.current.meta.get('depth_level_m'),
>       obs_count: ctx.current.meta.get('observation_count'), first_obs: ctx.current.meta.get('first_obs'),
>       last_obs: ctx.current.meta.get('last_obs'), native_res_m: ctx.current.proj.nominalScale(),
>       scale_factor: P.HYCOM_CURRENT_SCALE, scale_status: 'CATALOG_DECLARED_NOT_VERIFIED_IN_SCRIPT',
>       qc_exclusions: 'none'});
>     add(o, 'bathy', {source_id: C.ETOPO1, native_res_m: ctx.bathy.proj.nominalScale(),
>       semantics: 'elevation_m negative in ocean; depth_m = -elevation_m (ocean only)'});
>     o.qa_verdict = ctx.qa.get('scientific_qa_verdict');
>     return ee.Dictionary(o);
>   }
> 
>   function attachImage(img, prov) { return img.set(prov); }
>   function attachTable(fc, prov) {
>     var slim = {processing_version: cfg.METADATA.PIPELINE_ID, year_month: prov.get('year_month'),
>                 qa_verdict: prov.get('qa_verdict'), current_actual_source: prov.get('current_actual_sensor'),
>                 current_source_status: prov.get('current_source_status')};
>     return fc.map(function(f) { return f.set(slim); }).set(prov);
>   }
>   return {build: build, attachImage: attachImage, attachTable: attachTable};
> })(CONFIG_MODULE);
> 
> 
> // ============================================================================
> // 13. AGGREGATION_MODULE — source-aware, native-resolution-aware canonical grid reduction
> // ============================================================================
> var AGGREGATION_MODULE = (function(cfg) {
>   var CELL = cfg.SPATIAL.GRID.CELL_DEG, Q = cfg.QA;
> 
>   function cellQA(dom, valid, cov) {
>     return ee.Algorithms.If(dom.eq(0), 'NO_DOMAIN', ee.Algorithms.If(valid.eq(0), 'NO_DATA',
>       ee.Algorithms.If(cov.lt(Q.VALID_COVERAGE_MIN), 'PARTIAL_COVERAGE', 'VALID')));
>   }
> 
>   function stackFor(g, inAoi) {
>     var sel = g.img.select(g.bands);
>     var vals = sel.updateMask(inAoi);
>     var valids = sel.mask().updateMask(inAoi).rename(g.bands.map(function(b) { return 'v_' + b; }));
>     return vals.addBands(valids).reproject(g.proj);
>   }
> 
>   /** Native pixel finer than the cell: area mean at native scale with explicit valid/domain pixel counts. */
>   function reduceArea(fc, g, inAoi) {
>     var red = ee.Reducer.mean().combine({reducer2: ee.Reducer.count(), sharedInputs: true});
>     var r = stackFor(g, inAoi).reduceRegions({collection: fc, reducer: red, crs: g.proj,
>       scale: g.proj.nominalScale(), tileScale: 4});
>     return r.map(function(f) {
>       var d = {};
>       g.bands.forEach(function(b) {
>         var valid = UTIL.nz(f.get(b + '_count')), dom = UTIL.nz(f.get('v_' + b + '_count'));
>         var cov = ee.Number(ee.Algorithms.If(dom.gt(0), valid.divide(dom), 0));
>         d[b + '_valid_px'] = valid; d[b + '_domain_px'] = dom; d[b + '_cov'] = cov;
>         d[b + '_cell_qa'] = cellQA(dom, valid, cov);
>       });
>       d['agg_method_' + g.name] = 'AREA_MEAN_NATIVE_PIXELS';
>       return f.set(d);
>     });
>   }
> 
>   /** Native pixel coarser than the cell: value of the native pixel at the cell centroid (no invented detail). */
>   function reduceCentroid(fc, g, inAoi) {
>     var r = stackFor(g, inAoi).reduceRegions({collection: fc, reducer: ee.Reducer.first(), crs: g.proj,
>       scale: g.proj.nominalScale(), tileScale: 4});
>     return r.map(function(f) {
>       var d = {};
>       g.bands.forEach(function(b) {
>         var v = f.get('v_' + b);
>         var dom = ee.Number(ee.Algorithms.If(ee.Algorithms.IsEqual(v, null), 0, 1));
>         var valid = UTIL.nz(v);
>         d[b + '_mean'] = f.get(b);
>         d[b + '_valid_px'] = valid; d[b + '_domain_px'] = dom; d[b + '_cov'] = valid;
>         d[b + '_cell_qa'] = cellQA(dom, valid, valid);
>       });
>       d['agg_method_' + g.name] = 'NATIVE_PIXEL_AT_CELL_CENTROID';
>       return f.set(d);
>     });
>   }
> 
>   function aggregate(groups, gridFC, geom) {
>     var inAoi = ee.Image.constant(1).clip(geom).rename('aoi');
>     var fc = gridFC;                                    // canonical 8,129 cells only
>     groups.filter(function(g) { return g.deg < CELL; }).forEach(function(g) { fc = reduceArea(fc, g, inAoi); });
>     var cen = fc.map(function(f) { return ee.Feature(f.geometry().centroid(1), f.toDictionary()); });
>     groups.filter(function(g) { return g.deg >= CELL; }).forEach(function(g) { cen = reduceCentroid(cen, g, inAoi); });
>     return cen.map(function(f) {
>       var nd = ee.Number(1).subtract(UTIL.nz(f.get('chla_modis_flag_mean'))).subtract(UTIL.nz(f.get('chla_gcom_fallback_flag_mean')));
>       return f.set('chla_nodata_frac', nd);
>     });
>     // Output geometry = cell centroid; polygons remain in the canonical grid asset (join on cell_id).
>     // Preserved grid columns: cell_id, cell_class, aoi_fraction, ocean_fraction (if present in the asset).
>   }
>   return {aggregate: aggregate};
> })(CONFIG_MODULE);
> 
> 
> // ============================================================================
> // 14. EXPORT_MODULE — no Export.* call exists in this file
> // ============================================================================
> var EXPORT_MODULE = (function(cfg) {
>   function requestExport() {
>     return {blocked: true, task_created: false,
>             reason: 'v2.3.1 contains no export implementation; all production gates are off (DEVELOPMENT).'};
>   }
>   return {requestExport: requestExport};
> })(CONFIG_MODULE);
> 
> 
> // ============================================================================
> // 15. PIPELINE
> // ============================================================================
> function processMonth(pf, year, month) {
>   if (!pf || !pf.ok) { throw new Error('[BLOCKED] processMonth refused: preflight not passed.'); }
>   var T = CONFIG_MODULE.TEMPORAL;
>   if (year < T.START_YEAR || year > T.END_YEAR || month < 1 || month > 12) { throw new Error('Month outside 2015-2025.'); }
>   var w = UTIL.monthWindow(year, month), geom = pf.aoiGeom;
> 
>   var sst = SST_MODULE.process(w.start, w.end, geom);
>   var front = THERMAL_FRONT_MODULE.compute(sst.img);
>   var chla = CHLOROPHYLL_MODULE.process(w.start, w.end, geom);
>   var cfs = CFSV2_MODULE.getBundle(w.start, w.end, geom);
>   var wind = CFSV2_MODULE.processWind(cfs);
>   var stress = CFSV2_MODULE.processStress(cfs);
>   var ekman = EKMAN_MODULE.process(stress);
>   var current = CURRENT_MODULE.process(year, month, w.start, w.end, geom);
>   var bathy = BATHYMETRY_MODULE.process();
> 
>   var composite = sst.img.addBands([front, chla.img, wind, stress, ekman, current.img, bathy.img]).clip(geom);
> 
>   var qa = QA_MODULE.evaluate({w: w, geom: geom, composite: composite, sst: sst, chla: chla, cfs: cfs,
>                                current: current, bathy: bathy});
>   var prov = PROVENANCE_MODULE.build({w: w, sst: sst, chla: chla, cfs: cfs, current: current, bathy: bathy, qa: qa});
>   composite = PROVENANCE_MODULE.attachImage(composite, prov);
> 
>   var D = CONFIG_MODULE.NATIVE_DEG;
>   var groups = [
>     {name: 'chla', img: composite, bands: ['chla_mg_m3', 'chla_modis_flag', 'chla_gcom_fallback_flag'], proj: chla.proj, deg: D.MODIS},
>     {name: 'current', img: composite, bands: ['current_speed_m_s'], proj: current.proj, deg: D.HYCOM},
>     {name: 'bathy', img: composite, bands: ['depth_m'], proj: bathy.proj, deg: D.ETOPO1},
>     {name: 'sst', img: composite, bands: ['sst_mean_c', 'sst_gradient_deg_km', 'thermal_front_flag'], proj: sst.proj, deg: D.OISST},
>     {name: 'cfsv2', img: composite, bands: ['wind_speed_mean_m_s', 'wind_stress_tau_mag', 'ekman_w_e_m_s', 'precip_mm_day'], proj: cfs.proj, deg: D.CFSV2}
>   ];
>   var table = AGGREGATION_MODULE.aggregate(groups, pf.gridFC, geom);
>   table = PROVENANCE_MODULE.attachTable(table, prov);
> 
>   return {year_month: w.ym, window: w, compositeImage: composite, aggregatedGrid: table, aoiGeometry: geom,
>           qaRecord: qa, provenanceRecord: prov, products: {sst: sst, chla: chla, cfs: cfs, current: current, bathy: bathy}};
> }
> 
> 
> // ============================================================================
> // 16. UI_MODULE
> // ============================================================================
> var UI_MODULE = (function(cfg) {
>   var P = cfg.VIS_PALETTES;
>   function envelope() {
>     var b = cfg.SPATIAL.BBOX_LIMITS;
>     return ee.Geometry.Rectangle([b.WEST, b.SOUTH, b.EAST, b.NORTH], cfg.SPATIAL.CRS_GEOGRAPHIC, false);
>   }
>   function showBlocked(reason) {
>     Map.centerObject(envelope(), 5);
>     Map.addLayer(ee.FeatureCollection([ee.Feature(envelope())]).style({color: 'AAAAAA', fillColor: '00000000'}),
>       {}, '[Auxiliary bbox - VISUALIZATION ONLY; analysis blocked]');
>     Map.add(ui.Label('ANALYSIS BLOCKED: ' + reason, {color: '#b71c1c', fontWeight: 'bold', fontSize: '12px'}));
>   }
>   function render(res) {
>     var s = res.compositeImage, geom = res.aoiGeometry;
>     Map.centerObject(geom, 6); Map.setOptions('HYBRID');
>     Map.addLayer(s.select('depth_m'), {min: 0, max: 6000, palette: P.BATHY}, 'Depth (m)', false);
>     Map.addLayer(s.select('sst_mean_c'), {min: 24, max: 32, palette: P.SST}, 'SST (C)', true);
>     Map.addLayer(s.select('sst_gradient_deg_km'), {min: 0, max: 0.15, palette: P.FRONT}, 'Thermal front (C/km)', false);
>     Map.addLayer(s.select('chla_mg_m3'), {min: 0.05, max: 2.0, palette: P.CHLA}, 'Chl-a (mg/m3)', true);
>     Map.addLayer(s.select('chla_source_code'), {min: 0, max: 2, palette: ['black', 'blue', 'green']}, 'Chl-a source (0/1 MODIS/2 GCOM)', false);
>     Map.addLayer(s.select('wind_speed_mean_m_s'), {min: 1, max: 12, palette: P.WIND}, 'Wind speed (m/s)', false);
>     Map.addLayer(s.select('wind_stress_tau_mag'), {min: 0, max: 0.15, palette: P.WIND}, 'Wind stress (N/m2)', false);
>     Map.addLayer(s.select('ekman_w_e_m_day'), {min: -3, max: 3, palette: P.EKMAN}, 'Ekman w_E (m/day)', false);
>     Map.addLayer(s.select('current_speed_m_s'), {min: 0, max: 0.8, palette: P.CURRENT}, 'Current speed (m/s; masked if no source)', false);
>     Map.addLayer(ee.FeatureCollection([ee.Feature(geom)]).style({color: 'FFFF00', fillColor: '00000000', width: 2}), {}, 'Master AOI');
>     Map.addLayer(ee.Geometry.Point(cfg.METADATA.HARBOR_COORDS), {color: 'FF0000'}, 'PPN Prigi');
>   }
>   return {render: render, showBlocked: showBlocked, envelope: envelope};
> })(CONFIG_MODULE);
> 
> 
> // ============================================================================
> // 17. TEST_MODULE — controlled development tests (no pilot, no batch)
> //     Status: PASS | FAIL | BLOCKED. An exception (no asset / no runtime) is BLOCKED, never PASS.
> // ============================================================================
> var TEST_MODULE = (function(cfg) {
>   var SYN = ee.Geometry.Rectangle([111.0, -10.0, 113.0, -8.0], 'EPSG:4326', false); // SYNTHETIC_UNIT_TEST_GEOMETRY_ONLY
>   var TOL = cfg.TEST_TOLERANCE_REL, P = cfg.PHYSICS;
> 
>   function rec(id, name, type, input, expected, actual, status, evidence) {
>     return {test_id: id, name: name, type: type, input: input, expected: expected,
>             actual: actual, status: status, evidence: evidence};
>   }
>   function run(id, name, type, input, expected, fn) {
>     try { var r = fn(); return rec(id, name, type, input, expected, r.actual, r.status, r.evidence); }
>     catch (e) { return rec(id, name, type, input, expected, null, 'BLOCKED',
>                            'Not executed/executable here: ' + String((e && e.message) ? e.message : e)); }
>   }
>   function gi(x) { return x.getInfo(); }
>   function near(a, b) { return Math.abs(a - b) <= Math.max(TOL * Math.abs(b), 1e-12); }
>   function pfCheck(pf, id) {
>     for (var i = 0; i < pf.checks.length; i++) { if (pf.checks[i].id === id) { return pf.checks[i]; } }
>     return null;
>   }
>   function fromPf(tid, name, ids, pf) {
>     return run(tid, name, 'GEE_RUNTIME+CLOUD_ASSET', 'canonical assets', 'all PASS', function() {
>       if (!pf || !pf.checks.length) { throw new Error('preflight produced no checks (assets inaccessible)'); }
>       var sts = [], bad = false, blocked = false;
>       ids.forEach(function(id) {
>         var c = pfCheck(pf, id);
>         sts.push(id + '=' + (c ? c.status : 'MISSING'));
>         if (!c || c.status === 'BLOCKED') { blocked = true; } else if (c.status !== 'PASS') { bad = true; }
>       });
>       return {actual: sts.join('; '), status: blocked ? 'BLOCKED' : (bad ? 'FAIL' : 'PASS'), evidence: JSON.stringify(pf.checks)};
>     });
>   }
> 
>   function probe(img, proj, lon, lat) {
>     return gi(img.reduceRegion({reducer: ee.Reducer.first(), geometry: ee.Geometry.Point([lon, lat]),
>       crs: proj, scale: proj.nominalScale()}));
>   }
>   function synth(proj) {
>     var ll = ee.Image.pixelLonLat().reproject(proj);
>     return {lon: ll.select('longitude'), lat: ll.select('latitude')};
>   }
> 
>   function thermalTests() {
>     var proj = UTIL.geoProj(0.25), s = synth(proj), P0 = [111.7275, -8.2833], ev = [], ok = true;
>     var cases = [
>       {n: 'east',  f: s.lon.multiply(0.5),  ax: 'x', sign: 1},
>       {n: 'west',  f: s.lon.multiply(-0.5), ax: 'x', sign: -1},
>       {n: 'north', f: s.lat.multiply(0.5),  ax: 'y', sign: 1},
>       {n: 'south', f: s.lat.multiply(-0.5), ax: 'y', sign: -1},
>       {n: 'zero',  f: ee.Image.constant(28).add(s.lon.multiply(0)), ax: 'x', sign: 0}
>     ];
>     cases.forEach(function(c) {
>       var img = c.f.rename('sst_mean_c').reproject(proj);
>       var g = THERMAL_FRONT_MODULE.compute(img);
>       var r = probe(g.addBands(s.lat.rename('lat_probe')), proj, P0[0], P0[1]);
>       var cosPhi = Math.cos(r.lat_probe * Math.PI / 180);
>       var expX = (c.ax === 'x') ? c.sign * 0.5 / (P.DEG_M_EQ / 1000 * cosPhi) : 0;
>       var expY = (c.ax === 'y') ? c.sign * 0.5 / (P.METERS_PER_DEG_LAT / 1000) : 0;
>       var pass = near(r.sst_dTdx_c_km, expX) && near(r.sst_dTdy_c_km, expY);
>       if (c.sign === 0) { pass = Math.abs(r.sst_dTdx_c_km) < 1e-9 && Math.abs(r.sst_dTdy_c_km) < 1e-9; }
>       if (!pass) { ok = false; }
>       ev.push(c.n + ': got(dx,dy)=(' + r.sst_dTdx_c_km + ',' + r.sst_dTdy_c_km + ') exp=(' + expX + ',' + expY + ') ' + (pass ? 'ok' : 'MISMATCH'));
>     });
>     var sc = gi(ee.Number(proj.nominalScale())), expSc = 0.25 * P.DEG_M_EQ;
>     var scOk = near(sc, expSc);
>     ev.push('nominalScale(0.25deg)=' + sc + ' exp=' + expSc + (scOk ? ' ok' : ' MISMATCH'));
>     return {actual: ev.join(' | '), status: (ok && scOk) ? 'PASS' : 'FAIL', evidence: ev.join('\n')};
>   }
> 
>   function ekmanTests() {
>     var proj = UTIL.geoProj(0.2), s = synth(proj), k = 0.01, ev = [], ok = true;
>     var rho = P.RHO_SEAWATER;
>     function ekman(tx, ty) { return EKMAN_MODULE.fromTau(tx.rename('t').reproject(proj), ty.rename('t').reproject(proj)); }
>     function at(img, lat) { return probe(img.addBands(s.lat.rename('lat_probe')), proj, 111.7, lat); }
>     function fOf(latDeg) { return 2 * P.OMEGA * Math.sin(latDeg * Math.PI / 180); }
>     function betaOf(latDeg) { return 2 * P.OMEGA * Math.cos(latDeg * Math.PI / 180) / P.R_EARTH; }
>     var zero = s.lon.multiply(0);
> 
>     // constant stress -> zero curl
>     var rc = at(ekman(zero.add(0.1), zero.add(0.05)), -8.28);
>     var c1 = Math.abs(rc.wind_stress_curl) < 1e-12; ok = ok && c1;
>     ev.push('constant stress curl=' + rc.wind_stress_curl + (c1 ? ' ok' : ' MISMATCH'));
>     // beta term check with constant tau_x
>     var fl = fOf(rc.lat_probe), expBeta = betaOf(rc.lat_probe) * 0.1 / (rho * fl * fl);
>     var c2 = near(rc.ekman_w_e_m_s, expBeta); ok = ok && c2;
>     ev.push('constant tau_x beta-term w=' + rc.ekman_w_e_m_s + ' exp=' + expBeta + (c2 ? ' ok' : ' MISMATCH'));
>     // positive & negative curl: tau_y = +/- k*lon  -> curl = +/- k/(111319.49*cos(phi))
>     [1, -1].forEach(function(sg) {
>       var r = at(ekman(zero, s.lon.multiply(sg * k)), -8.28);
>       var expCurl = sg * k / (P.DEG_M_EQ * Math.cos(r.lat_probe * Math.PI / 180));
>       var expW = expCurl / (rho * fOf(r.lat_probe));
>       var pass = near(r.wind_stress_curl, expCurl) && near(r.ekman_w_e_m_s, expW);
>       var shSign = (Math.sign(r.ekman_w_e_m_s) === -sg);       // Southern Hemisphere: f<0
>       pass = pass && shSign; ok = ok && pass;
>       ev.push((sg > 0 ? 'positive' : 'negative') + ' curl: got curl=' + r.wind_stress_curl + ' exp=' + expCurl +
>               ' w=' + r.ekman_w_e_m_s + ' expW=' + expW + ' SH-sign=' + shSign + (pass ? ' ok' : ' MISMATCH'));
>       var dayOk = near(r.ekman_w_e_m_day, r.ekman_w_e_m_s * 86400); ok = ok && dayOk;
>       ev.push('  m/day conversion ' + (dayOk ? 'ok' : 'MISMATCH'));
>     });
>     // linear stress gradient in y: tau_x = k*lat -> curl = -k/111132.95 (+ beta term in w)
>     var ry = at(ekman(s.lat.multiply(k), zero), -8.28);
>     var expCy = -k / P.METERS_PER_DEG_LAT, c3 = near(ry.wind_stress_curl, expCy); ok = ok && c3;
>     ev.push('linear tau_x(lat) curl=' + ry.wind_stress_curl + ' exp=' + expCy + (c3 ? ' ok' : ' MISMATCH'));
>     // near-equatorial masking (|f| < 1e-5 below ~3.93 deg)
>     var re = probe(ekman(zero, s.lon.multiply(k)).select('ekman_w_e_m_s'), proj, 111.7, -2.0);
>     var c4 = (re.ekman_w_e_m_s === null || re.ekman_w_e_m_s === undefined); ok = ok && c4;
>     ev.push('equatorial (-2 deg) masked=' + c4 + ' value=' + re.ekman_w_e_m_s);
>     return {actual: ev.join(' | '), status: ok ? 'PASS' : 'FAIL', evidence: ev.join('\n')};
>   }
> 
>   function runAll(pf, res) {
>     var T = [];
>     T.push(fromPf('T01', 'Master AOI load and area (EPSG:6933)', ['AOI_LOAD', 'AOI_AREA', 'AOI_GEOM', 'AOI_HOLES'], pf));
>     T.push(fromPf('T02', 'Canonical grid count and ID uniqueness', ['GRID_COUNT', 'GRID_IDS'], pf));
>     T.push(fromPf('T03', 'Grid class reconciliation and grid-AOI reconciliation', ['GRID_CLASSES', 'GRID_AOI_SUM', 'GRID_AOI_SAMPLE'], pf));
> 
>     T.push(run('T04', 'Empty OISST collection (1900-01)', 'GEE_RUNTIME', 'SST window 1900-01 on synthetic geom',
>       'rawCount=0; no valid pixels; no exception', function() {
>         var r = SST_MODULE.process('1900-01-01', '1900-02-01', SYN);
>         var o = gi(ee.Dictionary({n: r.rawCount, v: r.img.select('sst_mean_c').mask().reduceRegion({
>           reducer: ee.Reducer.sum(), geometry: SYN, crs: r.proj, scale: r.proj.nominalScale(), maxPixels: 1e8}).get('sst_mean_c')}));
>         return {actual: JSON.stringify(o), status: (o.n === 0 && o.v === 0) ? 'PASS' : 'FAIL', evidence: JSON.stringify(o)};
>       }));
> 
>     T.push(run('T05', 'Empty GCOM-C collection (2016-01, pre-GCOM-C)', 'GEE_RUNTIME', 'Chl-a 2016-01 on synthetic geom',
>       'gcom raw=0, fallback px=0, MODIS px>0, no exception', function() {
>         var r = CHLOROPHYLL_MODULE.process('2016-01-01', '2016-02-01', SYN);
>         var o = gi(r.summary);
>         return {actual: JSON.stringify(o), status: (o.gcom_raw_count === 0 && o.gcom_fallback_px === 0 && o.modis_px > 0) ? 'PASS' : 'FAIL', evidence: JSON.stringify(o)};
>       }));
> 
>     T.push(run('T06', 'Empty HYCOM collection (1900-01)', 'GEE_RUNTIME', 'HYCOM window 1900-01',
>       'rawCount=0; masked; no exception', function() {
>         var r = CURRENT_MODULE.loadHycomWindow('1900-01-01', '1900-02-01', SYN);
>         var o = gi(ee.Dictionary({n: r.rawCount, v: r.img.select('current_speed_m_s').mask().reduceRegion({
>           reducer: ee.Reducer.sum(), geometry: SYN, crs: r.proj, scale: r.proj.nominalScale(), maxPixels: 1e8}).get('current_speed_m_s')}));
>         return {actual: JSON.stringify(o), status: (o.n === 0 && o.v === 0) ? 'PASS' : 'FAIL', evidence: JSON.stringify(o)};
>       }));
> 
>     T.push(run('T07', 'CFSv2 raw vs valid timestamp counts (2023-04)', 'GEE_RUNTIME', '2023-04 on synthetic geom',
>       'expected 120; valid = raw - excluded; missing list derived from actual timestamps', function() {
>         var b = CFSV2_MODULE.getBundle('2023-04-01', '2023-05-01', SYN);
>         var m = CFSV2_MODULE.missingTimestamps('2023-04-01', '2023-05-01', SYN);
>         var o = gi(ee.Dictionary({raw: b.rawCount, valid: b.validCount, excl: b.excludedCount, missing: m.missing}));
>         var pass = (o.raw === 120 && o.valid === o.raw - o.excl && o.missing.length === 0);
>         return {actual: JSON.stringify(o), status: pass ? 'PASS' : 'FAIL', evidence: JSON.stringify(o)};
>       }));
> 
>     T.push(run('T08a', 'CFSv2 exclusion MECHANISM (unit): exclude 1 real timestamp', 'GEE_RUNTIME (mechanism only)',
>       'exclude first frame of 2023-04', 'valid = raw - 1', function() {
>         var ts = gi(ee.Image(ee.ImageCollection(cfg.COLLECTIONS.CFSV2_HARMONIZED).filterDate('2023-04-01', '2023-05-01').first()).get('system:time_start'));
>         var b = CFSV2_MODULE.getBundle('2023-04-01', '2023-05-01', SYN, [ts]);
>         var o = gi(ee.Dictionary({raw: b.rawCount, valid: b.validCount, excl: b.excludedCount}));
>         return {actual: JSON.stringify(o), status: (o.valid === o.raw - 1 && o.excl === 1) ? 'PASS' : 'FAIL', evidence: JSON.stringify(o)};
>       }));
> 
>     T.push(rec('T08b', 'CFSv2 AUTHORITATIVE exclusion (21 invalid + 11 missing timestamps)', 'CONFIG',
>       'CFSV2_QC lists', 'INVENTORY_RESOLVED with 11 + 21 timestamps', 'INVENTORY_RESOLVED=' + cfg.CFSV2_QC.INVENTORY_RESOLVED +
>       ' missing=' + cfg.CFSV2_QC.MISSING_FRAMES.length + ' invalid=' + cfg.CFSV2_QC.INVALID_FRAMES.length,
>       cfg.CFSV2_QC.INVENTORY_RESOLVED ? 'PASS' : 'BLOCKED',
>       'Authoritative timestamp lists are not in the supplied project files; not fabricated. Months >= 2024-01 are QA-blocked.'));
> 
>     T.push(run('T09', 'September 2024 HYCOM partial behaviour', 'GEE_RUNTIME', 'process(2024,9) on synthetic geom',
>       'rawCount>0 => PARTIAL_PERIOD + valid px; rawCount=0 => NO_DATA + masked', function() {
>         var r = CURRENT_MODULE.process(2024, 9, '2024-09-01', '2024-10-01', SYN);
>         var v = r.img.select('current_speed_m_s').mask().reduceRegion({reducer: ee.Reducer.sum(), geometry: SYN,
>           crs: r.proj, scale: r.proj.nominalScale(), maxPixels: 1e8}).get('current_speed_m_s');
>         var o = gi(ee.Dictionary({meta: r.meta, valid_px: v}));
>         var consistent = (o.meta.observation_count > 0) ? (o.meta.source_status === 'PARTIAL_PERIOD' && o.valid_px > 0)
>                                                         : (o.meta.source_status === 'NO_DATA' && o.valid_px === 0);
>         return {actual: JSON.stringify(o), status: consistent ? 'PASS' : 'FAIL', evidence: JSON.stringify(o)};
>       }));
> 
>     T.push(run('T10', 'Missing CMEMS behaviour (2025-01)', 'GEE_RUNTIME', 'process(2025,1)',
>       'actual_source=NONE; CMEMS_ASSET_PENDING; count 0; masked', function() {
>         var r = CURRENT_MODULE.process(2025, 1, '2025-01-01', '2025-02-01', SYN);
>         var v = r.img.select('current_speed_m_s').mask().reduceRegion({reducer: ee.Reducer.sum(), geometry: SYN,
>           crs: r.proj, scale: r.proj.nominalScale(), maxPixels: 1e8}).get('current_speed_m_s');
>         var o = gi(ee.Dictionary({meta: r.meta, valid_px: v}));
>         var pass = o.meta.actual_source === 'NONE' && o.meta.source_status === 'CMEMS_ASSET_PENDING' &&
>                    o.meta.observation_count === 0 && o.valid_px === 0;
>         return {actual: JSON.stringify(o), status: pass ? 'PASS' : 'FAIL', evidence: JSON.stringify(o)};
>       }));
> 
>     T.push(run('T11', 'Chl-a source attribution invariants (2023-04)', 'GEE_RUNTIME', 'Chl-a 2023-04 synthetic geom',
>       'source==1 <=> MODIS flag; source==2 <=> fallback flag; value mask <=> valid flag', function() {
>         var r = CHLOROPHYLL_MODULE.process('2023-04-01', '2023-05-01', SYN), i = r.img;
>         var src = i.select('chla_source_code');
>         var bad = src.eq(1).neq(i.select('chla_modis_flag')).or(src.eq(2).neq(i.select('chla_gcom_fallback_flag')))
>           .or(i.select('chla_mg_m3').mask().neq(i.select('chla_valid_flag'))).rename('bad');
>         var o = gi(ee.Dictionary({bad: bad.reduceRegion({reducer: ee.Reducer.sum(), geometry: SYN, crs: r.proj,
>           scale: r.proj.nominalScale(), maxPixels: 1e9}).get('bad'), summary: r.summary}));
>         return {actual: JSON.stringify(o), status: (o.bad === 0 && o.summary.valid_px === o.summary.modis_px + o.summary.gcom_fallback_px) ? 'PASS' : 'FAIL', evidence: JSON.stringify(o)};
>       }));
> 
>     T.push(run('T12', 'Chl-a projection consistency (explicit MODIS target grid)', 'GEE_RUNTIME', 'Chl-a 2023-04',
>       'output nominalScale == MODIS native nominalScale', function() {
>         var r = CHLOROPHYLL_MODULE.process('2023-04-01', '2023-05-01', SYN);
>         var o = gi(ee.Dictionary({out: r.img.select('chla_mg_m3').projection().nominalScale(), target: r.proj.nominalScale(),
>           crs: r.img.select('chla_mg_m3').projection().crs()}));
>         return {actual: JSON.stringify(o), status: near(o.out, o.target) ? 'PASS' : 'FAIL', evidence: JSON.stringify(o)};
>       }));
> 
>     T.push(run('T13', 'Thermal-front synthetic gradients (E/W/N/S/zero/known C-km, spacing)', 'GEE_RUNTIME',
>       'T = +/-0.5 deg C per deg lon or lat on 0.25 deg grid', 'analytic deg C/km within ' + (TOL * 100) + '%', thermalTests));
> 
>     T.push(run('T14', 'Ekman synthetic curl tests (production function)', 'GEE_RUNTIME',
>       'tau fields on 0.2 deg grid', 'curl, w_E, SH sign, equatorial mask, m/day', ekmanTests));
> 
>     T.push(run('T15', 'Grid coverage and aggregation (first 20 canonical cells, test month)', 'GEE_RUNTIME+CLOUD_ASSET',
>       'result.aggregatedGrid.limit(20)', 'IDs preserved; *_cov in [0,1]; method tags present', function() {
>         if (!res) { throw new Error('pipeline result unavailable (preflight blocked)'); }
>         var o = gi(res.aggregatedGrid.limit(20));
>         var ok = o.features.length === 20 && o.features.every(function(f) {
>           var p = f.properties;
>           return p[cfg.SPATIAL.GRID.ID_PROPERTY] && p.sst_mean_c_cov >= 0 && p.sst_mean_c_cov <= 1 &&
>                  p.chla_mg_m3_cov >= 0 && p.chla_mg_m3_cov <= 1 && p.agg_method_cfsv2 && p.agg_method_chla;
>         });
>         return {actual: 'rows=' + o.features.length, status: ok ? 'PASS' : 'FAIL', evidence: JSON.stringify(o.features[0].properties)};
>       }));
> 
>     T.push(run('T16', 'Provenance attached to output products', 'GEE_RUNTIME+CLOUD_ASSET', 'composite + table properties',
>       'processing_version and source/QC keys on image and table', function() {
>         if (!res) { throw new Error('pipeline result unavailable (preflight blocked)'); }
>         var ip = gi(res.compositeImage.propertyNames()), tp = gi(res.aggregatedGrid.propertyNames());
>         var ok = ip.indexOf('processing_version') >= 0 && ip.indexOf('sst_source_id') >= 0 && ip.indexOf('cfsv2_qc_exclusions') >= 0 &&
>                  tp.indexOf('processing_version') >= 0;
>         return {actual: 'image_props=' + ip.length + ' table_props=' + tp.length, status: ok ? 'PASS' : 'FAIL', evidence: ip.join(',')};
>       }));
> 
>     T.push(run('T17', 'Export / batch safety (client-side)', 'CLIENT_UNIT', 'config clones with each gate toggled',
>       'validate() throws for every gate; export returns blocked; no task', function() {
>         var gates = ['ENABLE_FULL_BATCH', 'ENABLE_EXPORT', 'ENABLE_PRODUCTION_EXPORT', 'ENABLE_ASSET_WRITE',
>                      'ENABLE_BULK_TASK_SUBMISSION', 'ENABLE_SPECIES_ML'], ev = [], ok = true;
>         gates.forEach(function(g) {
>           var c = JSON.parse(JSON.stringify({EXECUTION: cfg.EXECUTION, ASSETS: cfg.ASSETS, COLLECTIONS: cfg.COLLECTIONS,
>             CFSV2_QC: cfg.CFSV2_QC, SPATIAL: cfg.SPATIAL}));
>           c.EXECUTION[g] = true;
>           var threw = false; try { cfg.validate(c); } catch (e) { threw = true; }
>           ev.push(g + ' -> throws=' + threw); ok = ok && threw;
>         });
>         var c2 = JSON.parse(JSON.stringify({EXECUTION: cfg.EXECUTION, ASSETS: cfg.ASSETS, COLLECTIONS: cfg.COLLECTIONS,
>           CFSV2_QC: cfg.CFSV2_QC, SPATIAL: cfg.SPATIAL}));
>         c2.EXECUTION.MODE = 'PRODUCTION';
>         var t2 = false; try { cfg.validate(c2); } catch (e2) { t2 = true; }
>         ev.push('MODE=PRODUCTION -> throws=' + t2); ok = ok && t2;
>         var x = EXPORT_MODULE.requestExport();
>         ev.push('requestExport -> blocked=' + x.blocked + ' task_created=' + x.task_created);
>         ok = ok && x.blocked === true && x.task_created === false;
>         var flagsOff = gates.every(function(g) { return cfg.EXECUTION[g] === false; });
>         ev.push('all gates false=' + flagsOff); ok = ok && flagsOff;
>         return {actual: ev.join('; '), status: ok ? 'PASS' : 'FAIL', evidence: ev.join('\n')};
>       }));
> 
>     var tally = {PASS: 0, FAIL: 0, BLOCKED: 0};
>     T.forEach(function(t) { tally[t.status] = (tally[t.status] || 0) + 1; print(t.test_id + ' [' + t.status + '] ' + t.name, t); });
>     print('TEST SUMMARY', tally);
>     return {tests: T, tally: tally};
>   }
>   return {runAll: runAll, SYN: SYN};
> })(CONFIG_MODULE);
> 
> 
> // ============================================================================
> // MAIN — controlled development inspection of ONE test month
> // ============================================================================
> print('==== SEACAST PRIGI ' + CONFIG_MODULE.METADATA.VERSION + ' (DEVELOPMENT ONLY) ====');
> var PF = PREFLIGHT_MODULE.run();
> print('Preflight checks:', PF.checks);
> var RESULT = null;
> if (PF.ok) {
>   RESULT = processMonth(PF, CONFIG_MODULE.EXECUTION.TEST_YEAR, CONFIG_MODULE.EXECUTION.TEST_MONTH);
>   UI_MODULE.render(RESULT);
>   print('Inspection month: ' + RESULT.year_month);
>   print('QA record:', RESULT.qaRecord);
>   print('Provenance record:', RESULT.provenanceRecord);
> } else {
>   print('[BLOCKED] ' + PF.blockedReason);
>   UI_MODULE.showBlocked(PF.blockedReason);
> }
> if (CONFIG_MODULE.EXECUTION.RUN_DEV_TESTS) { TEST_MODULE.runAll(PF, RESULT); }
> print('STOP: no pilot / batch executed. Awaiting explicit researcher approval.');

#### Prompt #29 — `2026-11-02 21:07:14 WIB` (Step `2514`, Baris Log `2514`)

![Bukti Screenshot Prompt #29](prompt_screenshots/prompt_029.png)

> Line 264: Cannot read property 'fixed' of undefined

#### Prompt #30 — `2026-11-02 21:25:15 WIB` (Step `2684`, Baris Log `2684`)

![Bukti Screenshot Prompt #30](prompt_screenshots/prompt_030.png)

> Line 1066: Cannot set properties of undefined (setting 'toString')

#### Prompt #31 — `2026-11-02 21:44:32 WIB` (Step `2898`, Baris Log `2898`)

![Bukti Screenshot Prompt #31](prompt_screenshots/prompt_031.png)

> Line 342: Cannot set properties of undefined (setting 'toString')

#### Prompt #32 — `2026-11-02 22:31:27 WIB` (Step `3448`, Baris Log `3448`)

![Bukti Screenshot Prompt #32](prompt_screenshots/prompt_032.png)

> Line 1096: Cannot set properties of undefined (setting 'toString')

#### Prompt #33 — `2026-11-02 22:50:10 WIB` (Step `3519`, Baris Log `3519`)

![Bukti Screenshot Prompt #33](prompt_screenshots/prompt_033.png)

> ==== SEACAST PRIGI v2.3.2-DEVELOPMENT-CANDIDATE (DEVELOPMENT ONLY) ====
> Preflight checks:
> List (1 element)
> 0: Object (4 properties)
> id: AOI_LOAD
> detail: Cannot instantiate FeatureCollection for projects/seca-513505/assets/AOI_WPP573_MASTER; cloud asset pending or inaccessible.
> name: Master AOI asset accessible
> status: BLOCKED
> [BLOCKED] MASTER_AOI asset inaccessible (projects/seca-513505/assets/AOI_WPP573_MASTER); analytical pipeline NOT executed.
> T01 [BLOCKED] Master AOI load and area (EPSG:6933)
> GEE_RUNTIME+CLOUD_ASSET
> type: GEE_RUNTIME+CLOUD_ASSET
> actual: AOI_LOAD=BLOCKED; AOI_AREA=MISSING; AOI_GEOM=MISSING; AOI_HOLES=MISSING
> evidence: [{"id":"AOI_LOAD","name":"Master AOI asset accessible","status":"BLOCKED","detail":"Cannot instantiate FeatureCollection for projects/seca-513505/assets/AOI_WPP573_MASTER; cloud asset pending or inaccessible."}]
> expected: all PASS
> input: canonical assets
> name: Master AOI load and area (EPSG:6933)
> status: BLOCKED
> test_id: T01
> T02 [BLOCKED] Canonical grid count and ID uniqueness
> GEE_RUNTIME+CLOUD_ASSET
> type: GEE_RUNTIME+CLOUD_ASSET
> actual: GRID_COUNT=MISSING; GRID_IDS=MISSING
> evidence: [{"id":"AOI_LOAD","name":"Master AOI asset accessible","status":"BLOCKED","detail":"Cannot instantiate FeatureCollection for projects/seca-513505/assets/AOI_WPP573_MASTER; cloud asset pending or inaccessible."}]
> expected: all PASS
> input: canonical assets
> name: Canonical grid count and ID uniqueness
> status: BLOCKED
> test_id: T02
> T03 [BLOCKED] Grid class reconciliation and grid-AOI reconciliation
> GEE_RUNTIME+CLOUD_ASSET
> type: GEE_RUNTIME+CLOUD_ASSET
> actual: GRID_CLASSES=MISSING; GRID_AOI_SUM=MISSING; GRID_AOI_SAMPLE=MISSING
> evidence: [{"id":"AOI_LOAD","name":"Master AOI asset accessible","status":"BLOCKED","detail":"Cannot instantiate FeatureCollection for projects/seca-513505/assets/AOI_WPP573_MASTER; cloud asset pending or inaccessible."}]
> expected: all PASS
> input: canonical assets
> name: Grid class reconciliation and grid-AOI reconciliation
> status: BLOCKED
> test_id: T03
> T04 [BLOCKED] Empty OISST collection (1900-01)
> GEE_RUNTIME
> type: GEE_RUNTIME
> actual: null
> evidence: Not executed/executable here: Cannot set properties of undefined (setting 'toString')
> expected: rawCount=0; no valid pixels; no exception
> input: SST window 1900-01 on synthetic geom
> name: Empty OISST collection (1900-01)
> status: BLOCKED
> test_id: T04
> T05 [BLOCKED] Empty GCOM-C collection (2016-01, pre-GCOM-C)
> GEE_RUNTIME
> type: GEE_RUNTIME
> actual: null
> evidence: Not executed/executable here: Cannot set properties of undefined (setting 'toString')
> expected: gcom raw=0, fallback px=0, MODIS px>0, no exception
> input: Chl-a 2016-01 on synthetic geom
> name: Empty GCOM-C collection (2016-01, pre-GCOM-C)
> status: BLOCKED
> test_id: T05
> T06 [BLOCKED] Empty HYCOM collection (1900-01)
> GEE_RUNTIME
> type: GEE_RUNTIME
> actual: null
> evidence: Not executed/executable here: Cannot set properties of undefined (setting 'toString')
> expected: rawCount=0; masked; no exception
> input: HYCOM window 1900-01
> name: Empty HYCOM collection (1900-01)
> status: BLOCKED
> test_id: T06
> T07 [BLOCKED] CFSv2 raw vs valid timestamp counts (2023-04)
> GEE_RUNTIME
> type: GEE_RUNTIME
> actual: null
> evidence: Not executed/executable here: Cannot set properties of undefined (setting 'toString')
> expected: expected 120; valid = raw - excluded; missing list derived from actual timestamps
> input: 2023-04 on synthetic geom
> name: CFSv2 raw vs valid timestamp counts (2023-04)
> status: BLOCKED
> test_id: T07
> T08a [BLOCKED] CFSv2 exclusion MECHANISM (unit): exclude 1 real timestamp
> GEE_RUNTIME (mechanism only)
> type: GEE_RUNTIME (mechanism only)
> actual: null
> evidence: Not executed/executable here: Cannot set properties of undefined (setting 'toString')
> expected: valid = raw - 1
> input: exclude first frame of 2023-04
> name: CFSv2 exclusion MECHANISM (unit): exclude 1 real timestamp
> status: BLOCKED
> test_id: T08a
> T08b [PASS] CFSv2 AUTHORITATIVE exclusion (21 invalid + 11 missing timestamps)
> CONFIG
> type: CONFIG
> actual: INVENTORY_RESOLVED=true missing=11 invalid=21
> evidence: Authoritative timestamp lists populated from reports/CFSV2_TIMESTAMP_RECONCILIATION_2015_2025.csv. Exactly 11 missing frames and 21 invalid frames registered.
> expected: INVENTORY_RESOLVED with 11 + 21 timestamps
> input: CFSV2_QC lists
> name: CFSv2 AUTHORITATIVE exclusion (21 invalid + 11 missing timestamps)
> status: PASS
> test_id: T08b
> T09 [BLOCKED] September 2024 HYCOM partial behaviour
> GEE_RUNTIME
> type: GEE_RUNTIME
> actual: null
> evidence: Not executed/executable here: Cannot set properties of undefined (setting 'toString')
> expected: rawCount>0 => PARTIAL_PERIOD + valid px; rawCount=0 => NO_DATA + masked
> input: process(2024,9) on synthetic geom
> name: September 2024 HYCOM partial behaviour
> status: BLOCKED
> test_id: T09
> T10 [BLOCKED] Missing CMEMS behaviour (2025-01)
> GEE_RUNTIME
> type: GEE_RUNTIME
> actual: null
> evidence: Not executed/executable here: ee.Projection is not a function
> expected: actual_source=NONE; CMEMS_ASSET_PENDING; count 0; masked
> input: process(2025,1)
> name: Missing CMEMS behaviour (2025-01)
> status: BLOCKED
> test_id: T10
> T11 [BLOCKED] Chl-a source attribution invariants (2023-04)
> GEE_RUNTIME
> type: GEE_RUNTIME
> actual: null
> evidence: Not executed/executable here: Cannot set properties of undefined (setting 'toString')
> expected: source==1 <=> MODIS flag; source==2 <=> fallback flag; value mask <=> valid flag
> input: Chl-a 2023-04 synthetic geom
> name: Chl-a source attribution invariants (2023-04)
> status: BLOCKED
> test_id: T11
> T12 [BLOCKED] Chl-a projection consistency (explicit MODIS target grid)
> GEE_RUNTIME
> type: GEE_RUNTIME
> actual: null
> evidence: Not executed/executable here: Cannot set properties of undefined (setting 'toString')
> expected: output nominalScale == MODIS native nominalScale
> input: Chl-a 2023-04
> name: Chl-a projection consistency (explicit MODIS target grid)
> status: BLOCKED
> test_id: T12
> T13 [BLOCKED] Thermal-front synthetic gradients (E/W/N/S/zero/known C-km, spacing)
> GEE_RUNTIME
> type: GEE_RUNTIME
> actual: null
> evidence: Not executed/executable here: ee.Projection is not a function
> expected: analytic deg C/km within 1%
> input: T = +/-0.5 deg C per deg lon or lat on 0.25 deg grid
> name: Thermal-front synthetic gradients (E/W/N/S/zero/known C-km, spacing)
> status: BLOCKED
> test_id: T13
> T14 [BLOCKED] Ekman synthetic curl tests (production function)
> GEE_RUNTIME
> type: GEE_RUNTIME
> actual: null
> evidence: Not executed/executable here: ee.Projection is not a function
> expected: curl, w_E, SH sign, equatorial mask, m/day
> input: tau fields on 0.2 deg grid
> name: Ekman synthetic curl tests (production function)
> status: BLOCKED
> test_id: T14
> T15 [BLOCKED] Grid coverage and aggregation (first 20 canonical cells, test month)
> GEE_RUNTIME+CLOUD_ASSET
> type: GEE_RUNTIME+CLOUD_ASSET
> actual: null
> evidence: Not executed/executable here: pipeline result unavailable (preflight blocked)
> expected: IDs preserved; *_cov in [0,1]; method tags present
> input: result.aggregatedGrid.limit(20)
> name: Grid coverage and aggregation (first 20 canonical cells, test month)
> status: BLOCKED
> test_id: T15
> T16 [BLOCKED] Provenance attached to output products
> GEE_RUNTIME+CLOUD_ASSET
> type: GEE_RUNTIME+CLOUD_ASSET
> actual: null
> evidence: Not executed/executable here: pipeline result unavailable (preflight blocked)
> expected: processing_version and source/QC keys on image and table
> input: composite + table properties
> name: Provenance attached to output products
> status: BLOCKED
> test_id: T16
> T17 [PASS] Export / batch safety (client-side)
> CLIENT_UNIT
> type: CLIENT_UNIT
> actual: ENABLE_FULL_BATCH -> throws=true; ENABLE_EXPORT -> throws=true; ENABLE_PRODUCTION_EXPORT -> throws=true; ENABLE_ASSET_WRITE -> throws=true; ENABLE_BULK_TASK_SUBMISSION -> throws=true; ENABLE_SPECIES_ML -> throws=true; MODE=PRODUCTION -> throws=true; requestExport -> blocked=true task_created=false; all gates false=true
> evidence: ENABLE_FULL_BATCH -> throws=true
> ENABLE_EXPORT -> throws=true
> ENABLE_PRODUCTION_EXPORT -> throws=true
> ENABLE_ASSET_WRITE -> throws=true
> ENABLE_BULK_TASK_SUBMISSION -> throws=true
> ENABLE_SPECIES_ML -> throws=true
> MODE=PRODUCTION -> throws=true
> requestExport -> blocked=true task_created=false
> all gates false=true
> expected: validate() throws for every gate; export returns blocked; no task
> input: config clones with each gate toggled
> name: Export / batch safety (client-side)
> status: PASS
> test_id: T17
> TEST SUMMARY
> Object (3 properties)
> BLOCKED: 16
> FAIL: 0
> PASS: 2
> STOP: no pilot / batch executed.

#### Prompt #34 — `2026-11-02 23:10:40 WIB` (Step `3722`, Baris Log `3722`)

![Bukti Screenshot Prompt #34](prompt_screenshots/prompt_034.png)

> kenapa di blok? aoi nya

#### Prompt #35 — `2026-11-02 23:11:35 WIB` (Step `3733`, Baris Log `3733`)

![Bukti Screenshot Prompt #35](prompt_screenshots/prompt_035.png)

> ANALYSIS BLOCKED: MASTER_AOI asset inaccessible (projects/seca-513505/assets/AOI_WPP573_MASTER); analytical pipeline NOT executed.

#### Prompt #36 — `2026-11-02 23:25:02 WIB` (Step `3752`, Baris Log `3752`)

![Bukti Screenshot Prompt #36](prompt_screenshots/prompt_036.png)

> ANALYSIS BLOCKED: CANONICAL_GRID asset inaccessible (Collection.loadTable: Collection asset 'projects/seca-513505/assets/GRID_010_REGIONAL_8129' not found.); analytical pipeline NOT executed.

#### Prompt #37 — `2026-11-02 23:36:29 WIB` (Step `3803`, Baris Log `3803`)

![Bukti Screenshot Prompt #37](prompt_screenshots/prompt_037.png)

> ANALYSIS BLOCKED: Preflight failed: AOI_AREA=BLOCKED, AOI_GEOM=BLOCKED, AOI_HOLES=BLOCKED, GRID_AOI_SUM=BLOCKED, GRID_AOI_SAMPLE=BLOCKED

#### Prompt #38 — `2026-11-02 23:56:17 WIB` (Step `4097`, Baris Log `4097`)

![Bukti Screenshot Prompt #38](prompt_screenshots/prompt_038.png)

> ANALYSIS BLOCKED: Preflight failed: GRID_AOI_SUM=BLOCKED, GRID_AOI_SAMPLE=BLOCKED

### Tanggal: `2026-11-03` (61 Prompt)

#### Prompt #39 — `2026-11-03 00:12:12 WIB` (Step `4331`, Baris Log `4331`)

![Bukti Screenshot Prompt #39](prompt_screenshots/prompt_039.png)

> r_outline
> Error
> Line 993: has(...).or is not a function. Earth Engine requires you to specify the object type before calling 'or'.
> 
> Example syntax:
>   ee.Array(...).or(...)
> 
> Valid types to try: ee.Array, ee.Filter, ee.Image, ee.ImageCollection, ee.Number

#### Prompt #40 — `2026-11-03 00:21:32 WIB` (Step `4388`, Baris Log `4388`)

![Bukti Screenshot Prompt #40](prompt_screenshots/prompt_040.png)

> ==== SEACAST PRIGI v2.3.2-DEVELOPMENT-CANDIDATE (DEVELOPMENT ONLY) ====
> Preflight checks:
> List (10 elements)
> 0: Object (4 properties)
> id: AOI_LOAD
> detail: features=1
> name: Master AOI asset accessible
> status: PASS
> 1: Object (4 properties)
> id: AOI_AREA
> detail: area_km2=937538.2600589062 rel_diff=0.004057587285971285
> name: AOI area (geodesic WGS84 vs EPSG:6933 baseline)
> status: PASS
> 2: Object (4 properties)
> id: AOI_GEOM
> detail: {"empty":false,"holes":1398,"type":"MultiPolygon"}
> name: Geometry type/non-empty (GEE exposes no isValid())
> status: PASS
> 3: Object (4 properties)
> id: AOI_HOLES
> detail: holes=1398
> name: Interior rings (island holes) == 1400 (tol +/-10)
> status: PASS
> 4: Object (4 properties)
> id: GRID_COUNT
> detail: count=8129
> name: Grid count == 8129
> status: PASS
> 5: Object (4 properties)
> id: GRID_IDS
> detail: ids=8129 unique=8129
> name: Unique non-null cell IDs
> status: PASS
> 6: Object (4 properties)
> id: GRID_CLASSES
> detail: {"COASTAL_BOUNDARY":501,"OUTER_AOI_BOUNDARY":462,"PURE_OCEAN":7166}
> name: Class distribution 7166/501/462
> status: PASS
> 7: Object (4 properties)
> id: GRID_AOI_SUM
> detail: sum_km2=933641.7924759848 rel=0.00011533877680105576
> name: sum(aoi_fraction*cell_area) vs AOI area
> status: PASS
> 8: Object (4 properties)
> id: GRID_AOI_SAMPLE
> detail: max_abs_diff=0.004199588072626548
> name: Sample cell area & fraction validation (sample of 10)
> status: PASS
> 9: Object (4 properties)
> id: GCOM_SCALE
> detail: CHLA_AVE_SLOPE=0.0016
> name: GCOM-C scale factor evidence (CHLA_AVE_SLOPE)
> status: PASS
> Inspection month: 2024-04
> error_outline
> Error
> QA record:
> Dictionary (Error)
> User memory limit exceeded.
> error_outline
> Error
> Provenance record:
> Dictionary (Error)
> User memory limit exceeded.
> T01 [PASS] Master AOI load and area (EPSG:6933)
> GEE_RUNTIME+CLOUD_ASSET
> type: GEE_RUNTIME+CLOUD_ASSET
> actual: AOI_LOAD=PASS; AOI_AREA=PASS; AOI_GEOM=PASS; AOI_HOLES=PASS
> evidence: [{"id":"AOI_LOAD","name":"Master AOI asset accessible","status":"PASS","detail":"features=1"},{"id":"AOI_AREA","name":"AOI area (geodesic WGS84 vs EPSG:6933 baseline)","status":"PASS","detail":"area_km2=937538.2600589062 rel_diff=0.004057587285971285"},{"id":"AOI_GEOM","name":"Geometry type/non-empty (GEE exposes no isValid())","status":"PASS","detail":"{\"empty\":false,\"holes\":1398,\"type\":\"MultiPolygon\"}"},{"id":"AOI_HOLES","name":"Interior rings (island holes) == 1400 (tol +/-10)","status":"PASS","detail":"holes=1398"},{"id":"GRID_COUNT","name":"Grid count == 8129","status":"PASS","detail":"count=8129"},{"id":"GRID_IDS","name":"Unique non-null cell IDs","status":"PASS","detail":"ids=8129 unique=8129"},{"id":"GRID_CLASSES","name":"Class distribution 7166/501/462","status":"PASS","detail":"{\"COASTAL_BOUNDARY\":501,\"OUTER_AOI_BOUNDARY\":462,\"PURE_OCEAN\":7166}"},{"id":"GRID_AOI_SUM","name":"sum(aoi_fraction*cell_area) vs AOI area","status":"PASS","detail":"sum_km2=933641.7924759848 rel=0.00011533877680105576"},{"id":"GRID_AOI_SAMPLE","name":"Sample cell area & fraction validation (sample of 10)","status":"PASS","detail":"max_abs_diff=0.004199588072626548"},{"id":"GCOM_SCALE","name":"GCOM-C scale factor evidence (CHLA_AVE_SLOPE)","status":"PASS","detail":"CHLA_AVE_SLOPE=0.0016"}]
> expected: all PASS
> input: canonical assets
> name: Master AOI load and area (EPSG:6933)
> status: PASS
> test_id: T01
> T02 [PASS] Canonical grid count and ID uniqueness
> GEE_RUNTIME+CLOUD_ASSET
> type: GEE_RUNTIME+CLOUD_ASSET
> actual: GRID_COUNT=PASS; GRID_IDS=PASS
> evidence: [{"id":"AOI_LOAD","name":"Master AOI asset accessible","status":"PASS","detail":"features=1"},{"id":"AOI_AREA","name":"AOI area (geodesic WGS84 vs EPSG:6933 baseline)","status":"PASS","detail":"area_km2=937538.2600589062 rel_diff=0.004057587285971285"},{"id":"AOI_GEOM","name":"Geometry type/non-empty (GEE exposes no isValid())","status":"PASS","detail":"{\"empty\":false,\"holes\":1398,\"type\":\"MultiPolygon\"}"},{"id":"AOI_HOLES","name":"Interior rings (island holes) == 1400 (tol +/-10)","status":"PASS","detail":"holes=1398"},{"id":"GRID_COUNT","name":"Grid count == 8129","status":"PASS","detail":"count=8129"},{"id":"GRID_IDS","name":"Unique non-null cell IDs","status":"PASS","detail":"ids=8129 unique=8129"},{"id":"GRID_CLASSES","name":"Class distribution 7166/501/462","status":"PASS","detail":"{\"COASTAL_BOUNDARY\":501,\"OUTER_AOI_BOUNDARY\":462,\"PURE_OCEAN\":7166}"},{"id":"GRID_AOI_SUM","name":"sum(aoi_fraction*cell_area) vs AOI area","status":"PASS","detail":"sum_km2=933641.7924759848 rel=0.00011533877680105576"},{"id":"GRID_AOI_SAMPLE","name":"Sample cell area & fraction validation (sample of 10)","status":"PASS","detail":"max_abs_diff=0.004199588072626548"},{"id":"GCOM_SCALE","name":"GCOM-C scale factor evidence (CHLA_AVE_SLOPE)","status":"PASS","detail":"CHLA_AVE_SLOPE=0.0016"}]
> expected: all PASS
> input: canonical assets
> name: Canonical grid count and ID uniqueness
> status: PASS
> test_id: T02
> T03 [PASS] Grid class reconciliation and grid-AOI reconciliation
> GEE_RUNTIME+CLOUD_ASSET
> type: GEE_RUNTIME+CLOUD_ASSET
> actual: GRID_CLASSES=PASS; GRID_AOI_SUM=PASS; GRID_AOI_SAMPLE=PASS
> evidence: [{"id":"AOI_LOAD","name":"Master AOI asset accessible","status":"PASS","detail":"features=1"},{"id":"AOI_AREA","name":"AOI area (geodesic WGS84 vs EPSG:6933 baseline)","status":"PASS","detail":"area_km2=937538.2600589062 rel_diff=0.004057587285971285"},{"id":"AOI_GEOM","name":"Geometry type/non-empty (GEE exposes no isValid())","status":"PASS","detail":"{\"empty\":false,\"holes\":1398,\"type\":\"MultiPolygon\"}"},{"id":"AOI_HOLES","name":"Interior rings (island holes) == 1400 (tol +/-10)","status":"PASS","detail":"holes=1398"},{"id":"GRID_COUNT","name":"Grid count == 8129","status":"PASS","detail":"count=8129"},{"id":"GRID_IDS","name":"Unique non-null cell IDs","status":"PASS","detail":"ids=8129 unique=8129"},{"id":"GRID_CLASSES","name":"Class distribution 7166/501/462","status":"PASS","detail":"{\"COASTAL_BOUNDARY\":501,\"OUTER_AOI_BOUNDARY\":462,\"PURE_OCEAN\":7166}"},{"id":"GRID_AOI_SUM","name":"sum(aoi_fraction*cell_area) vs AOI area","status":"PASS","detail":"sum_km2=933641.7924759848 rel=0.00011533877680105576"},{"id":"GRID_AOI_SAMPLE","name":"Sample cell area & fraction validation (sample of 10)","status":"PASS","detail":"max_abs_diff=0.004199588072626548"},{"id":"GCOM_SCALE","name":"GCOM-C scale factor evidence (CHLA_AVE_SLOPE)","status":"PASS","detail":"CHLA_AVE_SLOPE=0.0016"}]
> expected: all PASS
> input: canonical assets
> name: Grid class reconciliation and grid-AOI reconciliation
> status: PASS
> test_id: T03
> T04 [PASS] Empty OISST collection (1900-01)
> GEE_RUNTIME
> type: GEE_RUNTIME
> actual: {"n":0,"v":0}
> evidence: {"n":0,"v":0}
> expected: rawCount=0; no valid pixels; no exception
> input: SST window 1900-01 on synthetic geom
> name: Empty OISST collection (1900-01)
> status: PASS
> test_id: T04
> T05 [PASS] Empty GCOM-C collection (2016-01, pre-GCOM-C)
> GEE_RUNTIME
> type: GEE_RUNTIME
> actual: {"domain_px":2304,"gcom_fallback_frac":0,"gcom_fallback_px":0,"gcom_raw_count":0,"modis_frac":0.8042534722222222,"modis_px":1853,"modis_raw_count":31,"nodata_frac":1,"nodata_px":2304,"valid_px":0}
> evidence: {"domain_px":2304,"gcom_fallback_frac":0,"gcom_fallback_px":0,"gcom_raw_count":0,"modis_frac":0.8042534722222222,"modis_px":1853,"modis_raw_count":31,"nodata_frac":1,"nodata_px":2304,"valid_px":0}
> expected: gcom raw=0, fallback px=0, MODIS px>0, no exception
> input: Chl-a 2016-01 on synthetic geom
> name: Empty GCOM-C collection (2016-01, pre-GCOM-C)
> status: PASS
> test_id: T05
> T06 [PASS] Empty HYCOM collection (1900-01)
> GEE_RUNTIME
> type: GEE_RUNTIME
> actual: {"n":0,"v":0}
> evidence: {"n":0,"v":0}
> expected: rawCount=0; masked; no exception
> input: HYCOM window 1900-01
> name: Empty HYCOM collection (1900-01)
> status: PASS
> test_id: T06
> T07 [PASS] CFSv2 raw vs valid timestamp counts (2023-04)
> GEE_RUNTIME
> type: GEE_RUNTIME
> actual: {"excl":0,"missing":[],"raw":120,"valid":120}
> evidence: {"excl":0,"missing":[],"raw":120,"valid":120}
> expected: expected 120; valid = raw - excluded; missing list derived from actual timestamps
> input: 2023-04 on synthetic geom
> name: CFSv2 raw vs valid timestamp counts (2023-04)
> status: PASS
> test_id: T07
> T08a [PASS] CFSv2 exclusion MECHANISM (unit): exclude 1 real timestamp
> GEE_RUNTIME (mechanism only)
> type: GEE_RUNTIME (mechanism only)
> actual: {"excl":1,"raw":120,"valid":119}
> evidence: {"excl":1,"raw":120,"valid":119}
> expected: valid = raw - 1
> input: exclude first frame of 2023-04
> name: CFSv2 exclusion MECHANISM (unit): exclude 1 real timestamp
> status: PASS
> test_id: T08a
> T08b [PASS] CFSv2 AUTHORITATIVE exclusion (21 invalid + 11 missing timestamps)
> CONFIG
> type: CONFIG
> actual: INVENTORY_RESOLVED=true missing=11 invalid=21
> evidence: Authoritative timestamp lists populated from reports/CFSV2_TIMESTAMP_RECONCILIATION_2015_2025.csv. Exactly 11 missing frames and 21 invalid frames registered.
> expected: INVENTORY_RESOLVED with 11 + 21 timestamps
> input: CFSV2_QC lists
> name: CFSv2 AUTHORITATIVE exclusion (21 invalid + 11 missing timestamps)
> status: PASS
> test_id: T08b
> T09 [PASS] September 2024 HYCOM partial behaviour
> GEE_RUNTIME
> type: GEE_RUNTIME
> actual: {"meta":{"actual_source":"HYCOM/sea_water_velocity","depth_level_m":0,"expected_source":"HYCOM/sea_water_velocity","first_obs":"2024-09-01 00:00","last_obs":"2024-09-05 09:00","missing_state":"PARTIAL_PERIOD_NOT_FULL_MONTH","observation_count":36,"source_status":"PARTIAL_PERIOD"},"valid_px":1029.450980392157}
> evidence: {"meta":{"actual_source":"HYCOM/sea_water_velocity","depth_level_m":0,"expected_source":"HYCOM/sea_water_velocity","first_obs":"2024-09-01 00:00","last_obs":"2024-09-05 09:00","missing_state":"PARTIAL_PERIOD_NOT_FULL_MONTH","observation_count":36,"source_status":"PARTIAL_PERIOD"},"valid_px":1029.450980392157}
> expected: rawCount>0 => PARTIAL_PERIOD + valid px; rawCount=0 => NO_DATA + masked
> input: process(2024,9) on synthetic geom
> name: September 2024 HYCOM partial behaviour
> status: PASS
> test_id: T09
> T10 [PASS] Missing CMEMS behaviour (2025-01)
> GEE_RUNTIME
> type: GEE_RUNTIME
> actual: {"meta":{"actual_source":"NONE","depth_level_m":0.494,"expected_source":"CMEMS_GLOBAL_ANALYSISFORECAST_PHY_001_024","first_obs":"N/A","last_obs":"N/A","missing_state":"SENSOR_FALLBACK_MISSING_ASSET","observation_count":0,"source_status":"CMEMS_ASSET_PENDING"},"valid_px":0}
> evidence: {"meta":{"actual_source":"NONE","depth_level_m":0.494,"expected_source":"CMEMS_GLOBAL_ANALYSISFORECAST_PHY_001_024","first_obs":"N/A","last_obs":"N/A","missing_state":"SENSOR_FALLBACK_MISSING_ASSET","observation_count":0,"source_status":"CMEMS_ASSET_PENDING"},"valid_px":0}
> expected: actual_source=NONE; CMEMS_ASSET_PENDING; count 0; masked
> input: process(2025,1)
> name: Missing CMEMS behaviour (2025-01)
> status: PASS
> test_id: T10
> T11 [PASS] Chl-a source attribution invariants (2023-04)
> GEE_RUNTIME
> type: GEE_RUNTIME
> actual: {"bad":0,"summary":{"domain_px":2304,"gcom_fallback_frac":0,"gcom_fallback_px":0,"gcom_raw_count":60,"modis_frac":0.8376736111111112,"modis_px":1930,"modis_raw_count":30,"nodata_frac":0.1623263888888889,"nodata_px":374,"valid_px":1930}}
> evidence: {"bad":0,"summary":{"domain_px":2304,"gcom_fallback_frac":0,"gcom_fallback_px":0,"gcom_raw_count":60,"modis_frac":0.8376736111111112,"modis_px":1930,"modis_raw_count":30,"nodata_frac":0.1623263888888889,"nodata_px":374,"valid_px":1930}}
> expected: source==1 <=> MODIS flag; source==2 <=> fallback flag; value mask <=> valid flag
> input: Chl-a 2023-04 synthetic geom
> name: Chl-a source attribution invariants (2023-04)
> status: PASS
> test_id: T11
> T12 [PASS] Chl-a projection consistency (explicit MODIS target grid)
> GEE_RUNTIME
> type: GEE_RUNTIME
> actual: {"crs":"EPSG:4326","out":4638.312264812386,"target":4638.312264812386}
> evidence: {"crs":"EPSG:4326","out":4638.312264812386,"target":4638.312264812386}
> expected: output nominalScale == MODIS native nominalScale
> input: Chl-a 2023-04
> name: Chl-a projection consistency (explicit MODIS target grid)
> status: PASS
> test_id: T12
> T13 [PASS] Thermal-front synthetic gradients (E/W/N/S/zero/known C-km, spacing)
> GEE_RUNTIME
> type: GEE_RUNTIME
> actual: east: got(dx,dy)=(0.0045399909772905105,0) exp=(0.004539991009642931,0) ok | west: got(dx,dy)=(-0.0045399909772905105,0) exp=(-0.004539991009642931,0) ok | north: got(dx,dy)=(0,0.004499115666748261) exp=(0,0.004499115698809399) ok | south: got(dx,dy)=(0,-0.004499115666748261) exp=(0,-0.004499115698809399) ok | zero: got(dx,dy)=(0,0) exp=(0,0) ok | nominalScale(0.25deg)=27829.87269831839 exp=27829.8725 ok
> evidence: east: got(dx,dy)=(0.0045399909772905105,0) exp=(0.004539991009642931,0) ok
> west: got(dx,dy)=(-0.0045399909772905105,0) exp=(-0.004539991009642931,0) ok
> north: got(dx,dy)=(0,0.004499115666748261) exp=(0,0.004499115698809399) ok
> south: got(dx,dy)=(0,-0.004499115666748261) exp=(0,-0.004499115698809399) ok
> zero: got(dx,dy)=(0,0) exp=(0,0) ok
> nominalScale(0.25deg)=27829.87269831839 exp=27829.8725 ok
> expected: analytic deg C/km within 1%
> input: T = +/-0.5 deg C per deg lon or lat on 0.25 deg grid
> name: Thermal-front synthetic gradients (E/W/N/S/zero/known C-km, spacing)
> status: PASS
> test_id: T13
> T14 [BLOCKED] Ekman synthetic curl tests (production function)
> GEE_RUNTIME
> type: GEE_RUNTIME
> actual: null
> evidence: Not executed/executable here: Math.sign is not a function
> expected: curl, w_E, SH sign, equatorial mask, m/day
> input: tau fields on 0.2 deg grid
> name: Ekman synthetic curl tests (production function)
> status: BLOCKED
> test_id: T14
> T15 [BLOCKED] Grid coverage and aggregation (first 20 canonical cells, test month)
> GEE_RUNTIME+CLOUD_ASSET
> type: GEE_RUNTIME+CLOUD_ASSET
> actual: null
> evidence: Not executed/executable here: User memory limit exceeded.
> expected: IDs preserved; *_cov in [0,1]; method tags present
> input: result.aggregatedGrid.limit(20)
> name: Grid coverage and aggregation (first 20 canonical cells, test month)
> status: BLOCKED
> test_id: T15
> T16 [BLOCKED] Provenance attached to output products
> GEE_RUNTIME+CLOUD_ASSET
> type: GEE_RUNTIME+CLOUD_ASSET
> actual: null
> evidence: Not executed/executable here: User memory limit exceeded.
> expected: processing_version and source/QC keys on image and table
> input: composite + table properties
> name: Provenance attached to output products
> status: BLOCKED
> test_id: T16
> T17 [PASS] Export / batch safety (client-side)
> CLIENT_UNIT
> type: CLIENT_UNIT
> actual: ENABLE_FULL_BATCH -> throws=true; ENABLE_EXPORT -> throws=true; ENABLE_PRODUCTION_EXPORT -> throws=true; ENABLE_ASSET_WRITE -> throws=true; ENABLE_BULK_TASK_SUBMISSION -> throws=true; ENABLE_SPECIES_ML -> throws=true; MODE=PRODUCTION -> throws=true; requestExport -> blocked=true task_created=false; all gates false=true
> evidence: ENABLE_FULL_BATCH -> throws=true
> ENABLE_EXPORT -> throws=true
> ENABLE_PRODUCTION_EXPORT -> throws=true
> ENABLE_ASSET_WRITE -> throws=true
> ENABLE_BULK_TASK_SUBMISSION -> throws=true
> ENABLE_SPECIES_ML -> throws=true
> MODE=PRODUCTION -> throws=true
> requestExport -> blocked=true task_created=false
> all gates false=true
> expected: validate() throws for every gate; export returns blocked; no task
> input: config clones with each gate toggled
> name: Export / batch safety (client-side)
> status: PASS
> test_id: T17
> TEST SUMMARY
> Object (3 properties)
> BLOCKED: 3
> FAIL: 0
> PASS: 15
> STOP: no pilot / batch executed. Awaiting explicit researcher approval.
> error_outline
> Error
> Depth (m): Layer error: User memory limit exceeded.
> error_outline
> Error
> SST (C): Layer error: User memory limit exceeded.
> error_outline
> Error
> Master AOI: Layer error: Description length exceeds maximum.
> error_outline
> Error
> Wind speed (m/s): Layer error: User memory limit exceeded.
> error_outline
> Error
> Chl-a source (0/1 MODIS/2 GCOM): Layer error: User memory limit exceeded.
> error_outline
> Error
> Current speed (m/s; masked if no source): Layer error: User memory limit exceeded.
> error_outline
> Error
> Wind stress (N/m2): Layer error: User memory limit exceeded.
> error_outline
> Error
> Thermal front (C/km): Layer error: User memory limit exceeded.
> error_outline
> Error
> Ekman w_E (m/day): Layer error: User memory limit exceeded.
> error_outline
> Error
> Chl-a (mg/m3): Layer error: User memory limit exceeded.

#### Prompt #41 — `2026-11-03 00:49:53 WIB` (Step `4700`, Baris Log `4700`)

![Bukti Screenshot Prompt #41](prompt_screenshots/prompt_041.png)

> ==== SEACAST PRIGI v2.3.2-DEVELOPMENT-CANDIDATE (DEVELOPMENT ONLY) ====
> Preflight checks:
> List (10 elements)
> 0: Object (4 properties)
> id: AOI_LOAD
> detail: features=1
> name: Master AOI asset accessible
> status: PASS
> 1: Object (4 properties)
> id: AOI_AREA
> detail: area_km2=937538.2600589062 rel_diff=0.004057587285971285
> name: AOI area (geodesic WGS84 vs EPSG:6933 baseline)
> status: PASS
> 2: Object (4 properties)
> id: AOI_GEOM
> detail: {"empty":false,"holes":1398,"type":"MultiPolygon"}
> name: Geometry type/non-empty (GEE exposes no isValid())
> status: PASS
> 3: Object (4 properties)
> id: AOI_HOLES
> detail: holes=1398
> name: Interior rings (island holes) == 1400 (tol +/-10)
> status: PASS
> 4: Object (4 properties)
> id: GRID_COUNT
> detail: count=8129
> name: Grid count == 8129
> status: PASS
> 5: Object (4 properties)
> id: GRID_IDS
> detail: ids=8129 unique=8129
> name: Unique non-null cell IDs
> status: PASS
> 6: Object (4 properties)
> id: GRID_CLASSES
> detail: {"COASTAL_BOUNDARY":501,"OUTER_AOI_BOUNDARY":462,"PURE_OCEAN":7166}
> name: Class distribution 7166/501/462
> status: PASS
> 7: Object (4 properties)
> id: GRID_AOI_SUM
> detail: sum_km2=933641.7924759848 rel=0.00011533877680105576
> name: sum(aoi_fraction*cell_area) vs AOI area
> status: PASS
> 8: Object (4 properties)
> id: GRID_AOI_SAMPLE
> detail: max_abs_diff=0.004199588072626548
> name: Sample cell area & fraction validation (sample of 10)
> status: PASS
> 9: Object (4 properties)
> id: GCOM_SCALE
> detail: CHLA_AVE_SLOPE=0.0016
> name: GCOM-C scale factor evidence (CHLA_AVE_SLOPE)
> status: PASS
> Inspection month: 2024-04
> error_outline
> Error
> QA record:
> Dictionary (Error)
> User memory limit exceeded.
> error_outline
> Error
> Provenance record:
> Dictionary (Error)
> User memory limit exceeded.
> T01 [PASS] Master AOI load and area (EPSG:6933)
> GEE_RUNTIME+CLOUD_ASSET
> type: GEE_RUNTIME+CLOUD_ASSET
> actual: AOI_LOAD=PASS; AOI_AREA=PASS; AOI_GEOM=PASS; AOI_HOLES=PASS
> evidence: [{"id":"AOI_LOAD","name":"Master AOI asset accessible","status":"PASS","detail":"features=1"},{"id":"AOI_AREA","name":"AOI area (geodesic WGS84 vs EPSG:6933 baseline)","status":"PASS","detail":"area_km2=937538.2600589062 rel_diff=0.004057587285971285"},{"id":"AOI_GEOM","name":"Geometry type/non-empty (GEE exposes no isValid())","status":"PASS","detail":"{\"empty\":false,\"holes\":1398,\"type\":\"MultiPolygon\"}"},{"id":"AOI_HOLES","name":"Interior rings (island holes) == 1400 (tol +/-10)","status":"PASS","detail":"holes=1398"},{"id":"GRID_COUNT","name":"Grid count == 8129","status":"PASS","detail":"count=8129"},{"id":"GRID_IDS","name":"Unique non-null cell IDs","status":"PASS","detail":"ids=8129 unique=8129"},{"id":"GRID_CLASSES","name":"Class distribution 7166/501/462","status":"PASS","detail":"{\"COASTAL_BOUNDARY\":501,\"OUTER_AOI_BOUNDARY\":462,\"PURE_OCEAN\":7166}"},{"id":"GRID_AOI_SUM","name":"sum(aoi_fraction*cell_area) vs AOI area","status":"PASS","detail":"sum_km2=933641.7924759848 rel=0.00011533877680105576"},{"id":"GRID_AOI_SAMPLE","name":"Sample cell area & fraction validation (sample of 10)","status":"PASS","detail":"max_abs_diff=0.004199588072626548"},{"id":"GCOM_SCALE","name":"GCOM-C scale factor evidence (CHLA_AVE_SLOPE)","status":"PASS","detail":"CHLA_AVE_SLOPE=0.0016"}]
> expected: all PASS
> input: canonical assets
> name: Master AOI load and area (EPSG:6933)
> status: PASS
> test_id: T01
> T02 [PASS] Canonical grid count and ID uniqueness
> GEE_RUNTIME+CLOUD_ASSET
> type: GEE_RUNTIME+CLOUD_ASSET
> actual: GRID_COUNT=PASS; GRID_IDS=PASS
> evidence: [{"id":"AOI_LOAD","name":"Master AOI asset accessible","status":"PASS","detail":"features=1"},{"id":"AOI_AREA","name":"AOI area (geodesic WGS84 vs EPSG:6933 baseline)","status":"PASS","detail":"area_km2=937538.2600589062 rel_diff=0.004057587285971285"},{"id":"AOI_GEOM","name":"Geometry type/non-empty (GEE exposes no isValid())","status":"PASS","detail":"{\"empty\":false,\"holes\":1398,\"type\":\"MultiPolygon\"}"},{"id":"AOI_HOLES","name":"Interior rings (island holes) == 1400 (tol +/-10)","status":"PASS","detail":"holes=1398"},{"id":"GRID_COUNT","name":"Grid count == 8129","status":"PASS","detail":"count=8129"},{"id":"GRID_IDS","name":"Unique non-null cell IDs","status":"PASS","detail":"ids=8129 unique=8129"},{"id":"GRID_CLASSES","name":"Class distribution 7166/501/462","status":"PASS","detail":"{\"COASTAL_BOUNDARY\":501,\"OUTER_AOI_BOUNDARY\":462,\"PURE_OCEAN\":7166}"},{"id":"GRID_AOI_SUM","name":"sum(aoi_fraction*cell_area) vs AOI area","status":"PASS","detail":"sum_km2=933641.7924759848 rel=0.00011533877680105576"},{"id":"GRID_AOI_SAMPLE","name":"Sample cell area & fraction validation (sample of 10)","status":"PASS","detail":"max_abs_diff=0.004199588072626548"},{"id":"GCOM_SCALE","name":"GCOM-C scale factor evidence (CHLA_AVE_SLOPE)","status":"PASS","detail":"CHLA_AVE_SLOPE=0.0016"}]
> expected: all PASS
> input: canonical assets
> name: Canonical grid count and ID uniqueness
> status: PASS
> test_id: T02
> T03 [PASS] Grid class reconciliation and grid-AOI reconciliation
> GEE_RUNTIME+CLOUD_ASSET
> type: GEE_RUNTIME+CLOUD_ASSET
> actual: GRID_CLASSES=PASS; GRID_AOI_SUM=PASS; GRID_AOI_SAMPLE=PASS
> evidence: [{"id":"AOI_LOAD","name":"Master AOI asset accessible","status":"PASS","detail":"features=1"},{"id":"AOI_AREA","name":"AOI area (geodesic WGS84 vs EPSG:6933 baseline)","status":"PASS","detail":"area_km2=937538.2600589062 rel_diff=0.004057587285971285"},{"id":"AOI_GEOM","name":"Geometry type/non-empty (GEE exposes no isValid())","status":"PASS","detail":"{\"empty\":false,\"holes\":1398,\"type\":\"MultiPolygon\"}"},{"id":"AOI_HOLES","name":"Interior rings (island holes) == 1400 (tol +/-10)","status":"PASS","detail":"holes=1398"},{"id":"GRID_COUNT","name":"Grid count == 8129","status":"PASS","detail":"count=8129"},{"id":"GRID_IDS","name":"Unique non-null cell IDs","status":"PASS","detail":"ids=8129 unique=8129"},{"id":"GRID_CLASSES","name":"Class distribution 7166/501/462","status":"PASS","detail":"{\"COASTAL_BOUNDARY\":501,\"OUTER_AOI_BOUNDARY\":462,\"PURE_OCEAN\":7166}"},{"id":"GRID_AOI_SUM","name":"sum(aoi_fraction*cell_area) vs AOI area","status":"PASS","detail":"sum_km2=933641.7924759848 rel=0.00011533877680105576"},{"id":"GRID_AOI_SAMPLE","name":"Sample cell area & fraction validation (sample of 10)","status":"PASS","detail":"max_abs_diff=0.004199588072626548"},{"id":"GCOM_SCALE","name":"GCOM-C scale factor evidence (CHLA_AVE_SLOPE)","status":"PASS","detail":"CHLA_AVE_SLOPE=0.0016"}]
> expected: all PASS
> input: canonical assets
> name: Grid class reconciliation and grid-AOI reconciliation
> status: PASS
> test_id: T03
> T04 [PASS] Empty OISST collection (1900-01)
> GEE_RUNTIME
> type: GEE_RUNTIME
> actual: {"n":0,"v":0}
> evidence: {"n":0,"v":0}
> expected: rawCount=0; no valid pixels; no exception
> input: SST window 1900-01 on synthetic geom
> name: Empty OISST collection (1900-01)
> status: PASS
> test_id: T04
> T05 [PASS] Empty GCOM-C collection (2016-01, pre-GCOM-C)
> GEE_RUNTIME
> type: GEE_RUNTIME
> actual: {"domain_px":2304,"gcom_fallback_frac":0,"gcom_fallback_px":0,"gcom_raw_count":0,"modis_frac":0.8042534722222222,"modis_px":1853,"modis_raw_count":31,"nodata_frac":1,"nodata_px":2304,"valid_px":0}
> evidence: {"domain_px":2304,"gcom_fallback_frac":0,"gcom_fallback_px":0,"gcom_raw_count":0,"modis_frac":0.8042534722222222,"modis_px":1853,"modis_raw_count":31,"nodata_frac":1,"nodata_px":2304,"valid_px":0}
> expected: gcom raw=0, fallback px=0, MODIS px>0, no exception
> input: Chl-a 2016-01 on synthetic geom
> name: Empty GCOM-C collection (2016-01, pre-GCOM-C)
> status: PASS
> test_id: T05
> T06 [PASS] Empty HYCOM collection (1900-01)
> GEE_RUNTIME
> type: GEE_RUNTIME
> actual: {"n":0,"v":0}
> evidence: {"n":0,"v":0}
> expected: rawCount=0; masked; no exception
> input: HYCOM window 1900-01
> name: Empty HYCOM collection (1900-01)
> status: PASS
> test_id: T06
> T07 [PASS] CFSv2 raw vs valid timestamp counts (2023-04)
> GEE_RUNTIME
> type: GEE_RUNTIME
> actual: {"excl":0,"missing":[],"raw":120,"valid":120}
> evidence: {"excl":0,"missing":[],"raw":120,"valid":120}
> expected: expected 120; valid = raw - excluded; missing list derived from actual timestamps
> input: 2023-04 on synthetic geom
> name: CFSv2 raw vs valid timestamp counts (2023-04)
> status: PASS
> test_id: T07
> T08a [PASS] CFSv2 exclusion MECHANISM (unit): exclude 1 real timestamp
> GEE_RUNTIME (mechanism only)
> type: GEE_RUNTIME (mechanism only)
> actual: {"excl":1,"raw":120,"valid":119}
> evidence: {"excl":1,"raw":120,"valid":119}
> expected: valid = raw - 1
> input: exclude first frame of 2023-04
> name: CFSv2 exclusion MECHANISM (unit): exclude 1 real timestamp
> status: PASS
> test_id: T08a
> T08b [PASS] CFSv2 AUTHORITATIVE exclusion (21 invalid + 11 missing timestamps)
> CONFIG
> type: CONFIG
> actual: INVENTORY_RESOLVED=true missing=11 invalid=21
> evidence: Authoritative timestamp lists populated from reports/CFSV2_TIMESTAMP_RECONCILIATION_2015_2025.csv. Exactly 11 missing frames and 21 invalid frames registered.
> expected: INVENTORY_RESOLVED with 11 + 21 timestamps
> input: CFSV2_QC lists
> name: CFSv2 AUTHORITATIVE exclusion (21 invalid + 11 missing timestamps)
> status: PASS
> test_id: T08b
> T09 [PASS] September 2024 HYCOM partial behaviour
> GEE_RUNTIME
> type: GEE_RUNTIME
> actual: {"meta":{"actual_source":"HYCOM/sea_water_velocity","depth_level_m":0,"expected_source":"HYCOM/sea_water_velocity","first_obs":"2024-09-01 00:00","last_obs":"2024-09-05 09:00","missing_state":"PARTIAL_PERIOD_NOT_FULL_MONTH","observation_count":36,"source_status":"PARTIAL_PERIOD"},"valid_px":1029.450980392157}
> evidence: {"meta":{"actual_source":"HYCOM/sea_water_velocity","depth_level_m":0,"expected_source":"HYCOM/sea_water_velocity","first_obs":"2024-09-01 00:00","last_obs":"2024-09-05 09:00","missing_state":"PARTIAL_PERIOD_NOT_FULL_MONTH","observation_count":36,"source_status":"PARTIAL_PERIOD"},"valid_px":1029.450980392157}
> expected: rawCount>0 => PARTIAL_PERIOD + valid px; rawCount=0 => NO_DATA + masked
> input: process(2024,9) on synthetic geom
> name: September 2024 HYCOM partial behaviour
> status: PASS
> test_id: T09
> T10 [PASS] Missing CMEMS behaviour (2025-01)
> GEE_RUNTIME
> type: GEE_RUNTIME
> actual: {"meta":{"actual_source":"NONE","depth_level_m":0.494,"expected_source":"CMEMS_GLOBAL_ANALYSISFORECAST_PHY_001_024","first_obs":"N/A","last_obs":"N/A","missing_state":"SENSOR_FALLBACK_MISSING_ASSET","observation_count":0,"source_status":"CMEMS_ASSET_PENDING"},"valid_px":0}
> evidence: {"meta":{"actual_source":"NONE","depth_level_m":0.494,"expected_source":"CMEMS_GLOBAL_ANALYSISFORECAST_PHY_001_024","first_obs":"N/A","last_obs":"N/A","missing_state":"SENSOR_FALLBACK_MISSING_ASSET","observation_count":0,"source_status":"CMEMS_ASSET_PENDING"},"valid_px":0}
> expected: actual_source=NONE; CMEMS_ASSET_PENDING; count 0; masked
> input: process(2025,1)
> name: Missing CMEMS behaviour (2025-01)
> status: PASS
> test_id: T10
> T11 [PASS] Chl-a source attribution invariants (2023-04)
> GEE_RUNTIME
> type: GEE_RUNTIME
> actual: {"bad":0,"summary":{"domain_px":2304,"gcom_fallback_frac":0,"gcom_fallback_px":0,"gcom_raw_count":60,"modis_frac":0.8376736111111112,"modis_px":1930,"modis_raw_count":30,"nodata_frac":0.1623263888888889,"nodata_px":374,"valid_px":1930}}
> evidence: {"bad":0,"summary":{"domain_px":2304,"gcom_fallback_frac":0,"gcom_fallback_px":0,"gcom_raw_count":60,"modis_frac":0.8376736111111112,"modis_px":1930,"modis_raw_count":30,"nodata_frac":0.1623263888888889,"nodata_px":374,"valid_px":1930}}
> expected: source==1 <=> MODIS flag; source==2 <=> fallback flag; value mask <=> valid flag
> input: Chl-a 2023-04 synthetic geom
> name: Chl-a source attribution invariants (2023-04)
> status: PASS
> test_id: T11
> T12 [PASS] Chl-a projection consistency (explicit MODIS target grid)
> GEE_RUNTIME
> type: GEE_RUNTIME
> actual: {"crs":"EPSG:4326","out":4638.312264812386,"target":4638.312264812386}
> evidence: {"crs":"EPSG:4326","out":4638.312264812386,"target":4638.312264812386}
> expected: output nominalScale == MODIS native nominalScale
> input: Chl-a 2023-04
> name: Chl-a projection consistency (explicit MODIS target grid)
> status: PASS
> test_id: T12
> T13 [PASS] Thermal-front synthetic gradients (E/W/N/S/zero/known C-km, spacing)
> GEE_RUNTIME
> type: GEE_RUNTIME
> actual: east: got(dx,dy)=(0.0045399909772905105,0) exp=(0.004539991009642931,0) ok | west: got(dx,dy)=(-0.0045399909772905105,0) exp=(-0.004539991009642931,0) ok | north: got(dx,dy)=(0,0.004499115666748261) exp=(0,0.004499115698809399) ok | south: got(dx,dy)=(0,-0.004499115666748261) exp=(0,-0.004499115698809399) ok | zero: got(dx,dy)=(0,0) exp=(0,0) ok | nominalScale(0.25deg)=27829.87269831839 exp=27829.8725 ok
> evidence: east: got(dx,dy)=(0.0045399909772905105,0) exp=(0.004539991009642931,0) ok
> west: got(dx,dy)=(-0.0045399909772905105,0) exp=(-0.004539991009642931,0) ok
> north: got(dx,dy)=(0,0.004499115666748261) exp=(0,0.004499115698809399) ok
> south: got(dx,dy)=(0,-0.004499115666748261) exp=(0,-0.004499115698809399) ok
> zero: got(dx,dy)=(0,0) exp=(0,0) ok
> nominalScale(0.25deg)=27829.87269831839 exp=27829.8725 ok
> expected: analytic deg C/km within 1%
> input: T = +/-0.5 deg C per deg lon or lat on 0.25 deg grid
> name: Thermal-front synthetic gradients (E/W/N/S/zero/known C-km, spacing)
> status: PASS
> test_id: T13
> T14 [PASS] Ekman synthetic curl tests (production function)
> GEE_RUNTIME
> type: GEE_RUNTIME
> actual: constant stress curl=1.5609443136486506e-22 ok | constant tau_x beta-term w=0.000004985883733208387 exp=0.000004985883733208396 ok | positive curl: got curl=9.078240244397613e-8 exp=9.078240309090032e-8 w=-0.000004206876382102403 expW=-0.000004206876412081012 SH-sign=true ok |   m/day conversion ok | negative curl: got curl=-9.078240244397613e-8 exp=-9.078240309090032e-8 w=0.000004206876382102403 expW=0.000004206876412081012 SH-sign=true ok |   m/day conversion ok | linear tau_x(lat) curl=-8.998231333496522e-8 exp=-8.998231397618799e-8 ok | equatorial (-2 deg) masked=true value=null
> evidence: constant stress curl=1.5609443136486506e-22 ok
> constant tau_x beta-term w=0.000004985883733208387 exp=0.000004985883733208396 ok
> positive curl: got curl=9.078240244397613e-8 exp=9.078240309090032e-8 w=-0.000004206876382102403 expW=-0.000004206876412081012 SH-sign=true ok
>   m/day conversion ok
> negative curl: got curl=-9.078240244397613e-8 exp=-9.078240309090032e-8 w=0.000004206876382102403 expW=0.000004206876412081012 SH-sign=true ok
>   m/day conversion ok
> linear tau_x(lat) curl=-8.998231333496522e-8 exp=-8.998231397618799e-8 ok
> equatorial (-2 deg) masked=true value=null
> expected: curl, w_E, SH sign, equatorial mask, m/day
> input: tau fields on 0.2 deg grid
> name: Ekman synthetic curl tests (production function)
> status: PASS
> test_id: T14
> T15 [BLOCKED] Grid coverage and aggregation (first 20 canonical cells, test month)
> GEE_RUNTIME+CLOUD_ASSET
> type: GEE_RUNTIME+CLOUD_ASSET
> actual: null
> evidence: Not executed/executable here: User memory limit exceeded.
> expected: IDs preserved; *_cov in [0,1]; method tags present
> input: result.aggregatedGrid.limit(20)
> name: Grid coverage and aggregation (first 20 canonical cells, test month)
> status: BLOCKED
> test_id: T15
> T16 [BLOCKED] Provenance attached to output products
> GEE_RUNTIME+CLOUD_ASSET
> type: GEE_RUNTIME+CLOUD_ASSET
> actual: null
> evidence: Not executed/executable here: User memory limit exceeded.
> expected: processing_version and source/QC keys on image and table
> input: composite + table properties
> name: Provenance attached to output products
> status: BLOCKED
> test_id: T16
> T17 [PASS] Export / batch safety (client-side)
> CLIENT_UNIT
> type: CLIENT_UNIT
> actual: ENABLE_FULL_BATCH -> throws=true; ENABLE_EXPORT -> throws=true; ENABLE_PRODUCTION_EXPORT -> throws=true; ENABLE_ASSET_WRITE -> throws=true; ENABLE_BULK_TASK_SUBMISSION -> throws=true; ENABLE_SPECIES_ML -> throws=true; MODE=PRODUCTION -> throws=true; requestExport -> blocked=true task_created=false; all gates false=true
> evidence: ENABLE_FULL_BATCH -> throws=true
> ENABLE_EXPORT -> throws=true
> ENABLE_PRODUCTION_EXPORT -> throws=true
> ENABLE_ASSET_WRITE -> throws=true
> ENABLE_BULK_TASK_SUBMISSION -> throws=true
> ENABLE_SPECIES_ML -> throws=true
> MODE=PRODUCTION -> throws=true
> requestExport -> blocked=true task_created=false
> all gates false=true
> expected: validate() throws for every gate; export returns blocked; no task
> input: config clones with each gate toggled
> name: Export / batch safety (client-side)
> status: PASS
> test_id: T17
> TEST SUMMARY
> Object (3 properties)
> BLOCKED: 2
> FAIL: 0
> PASS: 16
> STOP: no pilot / batch executed. Awaiting explicit researcher approval.
> error_outline
> Error
> Depth (m): Layer error: User memory limit exceeded.
> error_outline
> Error
> Chl-a (mg/m3): Layer error: User memory limit exceeded.
> error_outline
> Error
> Thermal front (C/km): Layer error: User memory limit exceeded.
> error_outline
> Error
> Ekman w_E (m/day): Layer error: User memory limit exceeded.
> error_outline
> Error
> Current speed (m/s; masked if no source): Layer error: User memory limit exceeded.
> error_outline
> Error
> Wind stress (N/m2): Layer error: User memory limit exceeded.
> error_outline
> Error
> Wind speed (m/s): Layer error: User memory limit exceeded.
> error_outline
> Error
> SST (C): Layer error: User memory limit exceeded.
> error_outline
> Error
> Chl-a source (0/1 MODIS/2 GCOM): Layer error: User memory limit exceeded.

#### Prompt #42 — `2026-11-03 11:06:35 WIB` (Step `4899`, Baris Log `4899`)

![Bukti Screenshot Prompt #42](prompt_screenshots/prompt_042.png)

> ==== SEACAST PRIGI v2.3.2-DEVELOPMENT-CANDIDATE (DEVELOPMENT ONLY) ====
> Preflight checks:
> List (10 elements)
> 0: Object (4 properties)
> 1: Object (4 properties)
> 2: Object (4 properties)
> 3: Object (4 properties)
> 4: Object (4 properties)
> 5: Object (4 properties)
> 6: Object (4 properties)
> 7: Object (4 properties)
> 8: Object (4 properties)
> 9: Object (4 properties)
> Inspection month: 2024-04
> error_outline
> Error
> QA record:
> Dictionary (Error)
> User memory limit exceeded.
> error_outline
> Error
> Provenance record:
> Dictionary (Error)
> User memory limit exceeded.
> T01 [PASS] Master AOI load and area (EPSG:6933)
> GEE_RUNTIME+CLOUD_ASSET
> T02 [PASS] Canonical grid count and ID uniqueness
> GEE_RUNTIME+CLOUD_ASSET
> T03 [PASS] Grid class reconciliation and grid-AOI reconciliation
> GEE_RUNTIME+CLOUD_ASSET
> T04 [PASS] Empty OISST collection (1900-01)
> GEE_RUNTIME
> T05 [PASS] Empty GCOM-C collection (2016-01, pre-GCOM-C)
> GEE_RUNTIME
> T06 [PASS] Empty HYCOM collection (1900-01)
> GEE_RUNTIME
> T07 [PASS] CFSv2 raw vs valid timestamp counts (2023-04)
> GEE_RUNTIME
> T08a [PASS] CFSv2 exclusion MECHANISM (unit): exclude 1 real timestamp
> GEE_RUNTIME (mechanism only)
> T08b [PASS] CFSv2 AUTHORITATIVE exclusion (21 invalid + 11 missing timestamps)
> CONFIG
> T09 [PASS] September 2024 HYCOM partial behaviour
> GEE_RUNTIME
> T10 [PASS] Missing CMEMS behaviour (2025-01)
> GEE_RUNTIME
> T11 [PASS] Chl-a source attribution invariants (2023-04)
> GEE_RUNTIME
> T12 [PASS] Chl-a projection consistency (explicit MODIS target grid)
> GEE_RUNTIME
> T13 [PASS] Thermal-front synthetic gradients (E/W/N/S/zero/known C-km, spacing)
> GEE_RUNTIME
> T14 [PASS] Ekman synthetic curl tests (production function)
> GEE_RUNTIME
> T15 [BLOCKED] Grid coverage and aggregation (first 20 canonical cells, test month)
> GEE_RUNTIME+CLOUD_ASSET
> T16 [BLOCKED] Provenance attached to output products
> GEE_RUNTIME+CLOUD_ASSET
> T17 [PASS] Export / batch safety (client-side)
> CLIENT_UNIT
> TEST SUMMARY
> Object (3 properties)
> STOP: no pilot / batch executed. Awaiting explicit researcher approval.
> error_outline
> Error
> SST (C): Layer error: Description length exceeds maximum.
> error_outline
> Error
> Thermal front (C/km): Layer error: Description length exceeds maximum.
> error_outline
> Error
> Ekman w_E (m/day): Layer error: Description length exceeds maximum.
> error_outline
> Error
> Wind speed (m/s): Layer error: Description length exceeds maximum.
> error_outline
> Error
> Wind stress (N/m2): Layer error: Description length exceeds maximum.
> error_outline
> Error
> Chl-a (mg/m3): Layer error: User memory limit exceeded.
> error_outline
> Error
> Chl-a source (0/1 MODIS/2 GCOM): Layer error: User memory limit exceeded.
> error_outline
> Error
> Current speed (m/s; masked if no source): Layer error: User memory limit exceeded.

#### Prompt #43 — `2026-11-03 11:37:26 WIB` (Step `5073`, Baris Log `5073`)

![Bukti Screenshot Prompt #43](prompt_screenshots/prompt_043.png)

> oke layer sudah terlihat semua, lalu apakah ini sudah mengunakan data 2015 - 2025

#### Prompt #44 — `2026-11-03 12:00:10 WIB` (Step `5083`, Baris Log `5083`)

![Bukti Screenshot Prompt #44](prompt_screenshots/prompt_044.png)

> cara buat simpan satu persatu gimana? kan ini kita enggak hanya butuh data json/shp nya aja kan tapi kita juga butuh data dalam bentuk csv untuk pengolahan tiap bulan nya bukan?

#### Prompt #45 — `2026-11-03 12:00:58 WIB` (Step `5087`, Baris Log `5087`)

![Bukti Screenshot Prompt #45](prompt_screenshots/prompt_045.png)

> lalu untuk zona kesesuaian habitat tujuan bagaimana? pengolahan nya seperti apa?

#### Prompt #46 — `2026-11-03 12:05:25 WIB` (Step `5097`, Baris Log `5097`)

![Bukti Screenshot Prompt #46](prompt_screenshots/prompt_046.png)

> oke berarti tahapan sekarang kita butuh data tiap bulan/tahun itu ya? dari hasil pengolahan gee?

#### Prompt #47 — `2026-11-03 12:07:40 WIB` (Step `5099`, Baris Log `5099`)

![Bukti Screenshot Prompt #47](prompt_screenshots/prompt_047.png)

> tambahkan fungsi export kita mulai dari 01 - 2015

#### Prompt #48 — `2026-11-03 12:12:58 WIB` (Step `5134`, Baris Log `5134`)

![Bukti Screenshot Prompt #48](prompt_screenshots/prompt_048.png)

> /grill-me sekarang hal apa yang perlu di kerjakan dan langkah kedepan nya apa yang akan di kerjakan/

#### Prompt #49 — `2026-11-03 12:17:26 WIB` (Step `5151`, Baris Log `5151`)

![Bukti Screenshot Prompt #49](prompt_screenshots/prompt_049.png)

> @[Quote] /gdrive coba kamu cek isian csv dari drive saya

#### Prompt #50 — `2026-11-03 12:21:48 WIB` (Step `5196`, Baris Log `5196`)

![Bukti Screenshot Prompt #50](prompt_screenshots/prompt_050.png)

> oke sekarang ketika saya bilang bulan 02-2015 selesai export kamu cek ulang satu satu gitu ya ke drive

#### Prompt #51 — `2026-11-03 13:52:00 WIB` (Step `5198`, Baris Log `5198`)

![Bukti Screenshot Prompt #51](prompt_screenshots/prompt_051.png)

> tahun 2015 sudah selesai

#### Prompt #52 — `2026-11-03 14:19:04 WIB` (Step `5224`, Baris Log `5225`)

![Bukti Screenshot Prompt #52](prompt_screenshots/prompt_052.png)

> tahun 2016 sudah selesai

#### Prompt #53 — `2026-11-03 15:04:23 WIB` (Step `5251`, Baris Log `5252`)

![Bukti Screenshot Prompt #53](prompt_screenshots/prompt_053.png)

> @[c:\Users\ThinkPad\.gemini\antigravity\scratch\prigi-pelagis\gee\SEACAST_PRIGI_GEE_PRODUCTION_2015_2025_v2_3_2.js:L69-L71] ini kode terbaru bagian export nya di nomor berapa ya?

#### Prompt #54 — `2026-11-03 15:07:48 WIB` (Step `5273`, Baris Log `5274`)

![Bukti Screenshot Prompt #54](prompt_screenshots/prompt_054.png)

> buatk kayak gini Export.table.toDrive({
>   collection: RESULT.aggregatedGrid,
>   description: 'SEACAST_PRIGI_GRID_2024_04',
>   folder: 'SEACAST_PRIGI_CSV',
>   fileNamePrefix: 'SEACAST_PRIGI_GRID_8129_2024_04',
>   fileFormat: 'CSV'
> });

#### Prompt #55 — `2026-11-03 15:15:08 WIB` (Step `5285`, Baris Log `5286`)

![Bukti Screenshot Prompt #55](prompt_screenshots/prompt_055.png)

> 2017 selesai

#### Prompt #56 — `2026-11-03 15:37:07 WIB` (Step `5307`, Baris Log `5308`)

![Bukti Screenshot Prompt #56](prompt_screenshots/prompt_056.png)

> aku ngerasa beban folder prigi pelagis terlalu banyak file yang tidak di gunakan, tolong di sortir dan di hapus file yang di rasa tidak penting seperti hasil hasil audit sekali pakai dan lain hal nya

#### Prompt #57 — `2026-11-03 15:44:32 WIB` (Step `5349`, Baris Log `5350`)

![Bukti Screenshot Prompt #57](prompt_screenshots/prompt_057.png)

> ?apakah kita menggunakan data salinitas juga

#### Prompt #58 — `2026-11-03 15:53:02 WIB` (Step `5357`, Baris Log `5358`)

![Bukti Screenshot Prompt #58](prompt_screenshots/prompt_058.png)

> 2018 selesai

#### Prompt #59 — `2026-11-03 16:03:56 WIB` (Step `5381`, Baris Log `5382`)

![Bukti Screenshot Prompt #59](prompt_screenshots/prompt_059.png)

> buatkan summary dari proyek yang sedang kita garap ini secara lengkap dan dalam bentuk infografis dan .md

#### Prompt #60 — `2026-11-03 16:08:45 WIB` (Step `5387`, Baris Log `5388`)

![Bukti Screenshot Prompt #60](prompt_screenshots/prompt_060.png)

> lalu untuk cpue gimana?

#### Prompt #61 — `2026-11-03 16:32:56 WIB` (Step `5406`, Baris Log `5407`)

![Bukti Screenshot Prompt #61](prompt_screenshots/prompt_061.png)

> 2019 selesai

#### Prompt #62 — `2026-11-03 16:47:19 WIB` (Step `5431`, Baris Log `5432`)

![Bukti Screenshot Prompt #62](prompt_screenshots/prompt_062.png)

> 2020 selesai

#### Prompt #63 — `2026-11-03 17:16:06 WIB` (Step `5449`, Baris Log `5450`)

![Bukti Screenshot Prompt #63](prompt_screenshots/prompt_063.png)

> update summary excecutive buatkan lebih jelas lagi penjelasan yang akan kita buat, buatkan file html terkait proyek ini

#### Prompt #64 — `2026-11-03 17:29:02 WIB` (Step `5472`, Baris Log `5473`)

![Bukti Screenshot Prompt #64](prompt_screenshots/prompt_064.png)

> 2021 selesai

#### Prompt #65 — `2026-11-03 17:40:25 WIB` (Step `5516`, Baris Log `5517`)

![Bukti Screenshot Prompt #65](prompt_screenshots/prompt_065.png)

> saya mau nih nanti sistem website nya jangan pakai streamlit tapi pake node js aja, terus database nya pake postgres bisa gak? saya pengen dapet tampilan yang kekinian

#### Prompt #66 — `2026-11-03 17:43:48 WIB` (Step `5535`, Baris Log `5536`)

![Bukti Screenshot Prompt #66](prompt_screenshots/prompt_066.png)

> lalu nanti model yang di hasilkan dalam pengolahan data di colab akan di simpan dimana?

#### Prompt #67 — `2026-11-03 17:45:25 WIB` (Step `5537`, Baris Log `5538`)

![Bukti Screenshot Prompt #67](prompt_screenshots/prompt_067.png)

> tapi sebelum itu kita perlu tahu model apa saja yang akan kita hasilkan nanti nya

#### Prompt #68 — `2026-11-03 17:48:56 WIB` (Step `5539`, Baris Log `5540`)

![Bukti Screenshot Prompt #68](prompt_screenshots/prompt_068.png)

> apakah nanti ada model yang siap di pakai untuk data nya di input sendiri? atau berdasarkan kolaborasi data dari bmkg?

#### Prompt #69 — `2026-11-03 17:51:17 WIB` (Step `5541`, Baris Log `5542`)

![Bukti Screenshot Prompt #69](prompt_screenshots/prompt_069.png)

> lalu untuk fitur zona konservasi dinamis bagaimana?

#### Prompt #70 — `2026-11-03 17:53:05 WIB` (Step `5543`, Baris Log `5544`)

![Bukti Screenshot Prompt #70](prompt_screenshots/prompt_070.png)

> nah sekarang udah ada gambaran kan semua fitur yang ada, coba update ulang excecutive summary untuk bisa rekap fitur apa saja yang ada di web nanti, lalu juga apa yang akan kita gunakan dan lain hal nya

#### Prompt #71 — `2026-11-03 18:22:03 WIB` (Step `5561`, Baris Log `5562`)

![Bukti Screenshot Prompt #71](prompt_screenshots/prompt_071.png)

> 2022 selesai

#### Prompt #72 — `2026-11-03 18:23:28 WIB` (Step `5576`, Baris Log `5577`)

![Bukti Screenshot Prompt #72](prompt_screenshots/prompt_072.png)

> 2023 juga selesai

#### Prompt #73 — `2026-11-03 19:13:06 WIB` (Step `5594`, Baris Log `5595`)

![Bukti Screenshot Prompt #73](prompt_screenshots/prompt_073.png)

> 2024 selesai

#### Prompt #74 — `2026-11-03 19:24:11 WIB` (Step `5618`, Baris Log `5619`)

![Bukti Screenshot Prompt #74](prompt_screenshots/prompt_074.png)

> 2025 selesai

#### Prompt #75 — `2026-11-03 19:31:00 WIB` (Step `5650`, Baris Log `5651`)

![Bukti Screenshot Prompt #75](prompt_screenshots/prompt_075.png)

> @[Quote] oke kita mulai ini dulu tapi kita perlu tau dulu apa yang akan di lakukan dan luaran nya seperti apa

#### Prompt #76 — `2026-11-03 19:35:01 WIB` (Step `5662`, Baris Log `5663`)

![Bukti Screenshot Prompt #76](prompt_screenshots/prompt_076.png)

> oke berarti kita butuh data kapal itu dapet dari mana ya?

#### Prompt #77 — `2026-11-03 19:35:11 WIB` (Step `5665`, Baris Log `5666`)

![Bukti Screenshot Prompt #77](prompt_screenshots/prompt_077.png)

> kita pakai data kapal darimana?

#### Prompt #78 — `2026-11-03 19:37:57 WIB` (Step `5673`, Baris Log `5674`)

![Bukti Screenshot Prompt #78](prompt_screenshots/prompt_078.png)

> tapi kan kita enggak punya titik lokasi spesifik koordinat nya dimana

#### Prompt #79 — `2026-11-03 19:40:48 WIB` (Step `5675`, Baris Log `5676`)

![Bukti Screenshot Prompt #79](prompt_screenshots/prompt_079.png)

> oke hubungkan dan buat proyek colab nya

#### Prompt #80 — `2026-11-03 19:48:42 WIB` (Step `5703`, Baris Log `5704`)

![Bukti Screenshot Prompt #80](prompt_screenshots/prompt_080.png)

> 🔍 Ditemukan 133 file CSV bulanan.
> ---------------------------------------------------------------------------
> AssertionError Traceback (most recent call last)
> [/tmp/ipykernel_4389/3766316310.py](https://localhost:8080/#) in <cell line: 0>() 8 print(f"🔍 Ditemukan {len(csv_files)} file CSV bulanan.") 9 ---> 10 assert len(csv_files) == 132, f"Peringatan: Diharapkan 132 file, namun ditemukan {len(csv_files)} file!" 11 12 # 2. Baca seluruh 132 CSV dan gabungkan ke dalam satu DataFrame terpadu
> AssertionError: Peringatan: Diharapkan 132 file, namun ditemukan 133 file!

#### Prompt #81 — `2026-11-03 19:55:54 WIB` (Step `5725`, Baris Log `5726`)

![Bukti Screenshot Prompt #81](prompt_screenshots/prompt_081.png)

> 🔍 Ditemukan 132 file CSV bulanan unik (2015 - 2025). ⏳ Menggabungkan 132 bulan data ke memori...
> Loading Monthly CSVs: 100%|██████████| 132/132 [00:42<00:00, 3.12it/s]
> ✅ Selesai! Total baris gabungan: 1,073,028 baris observasi.
> ---------------------------------------------------------------------------
> KeyError Traceback (most recent call last)
> [/usr/local/lib/python3.13/dist-packages/pandas/core/indexes/base.py](https://localhost:8080/#) in get_loc(self, key) 3804 try: -> 3805 return self._engine.get_loc(casted_key) 3806 except KeyError as err:
> index.pyx in pandas._libs.index.IndexEngine.get_loc()
> index.pyx in pandas._libs.index.IndexEngine.get_loc()
> pandas/_libs/hashtable_class_helper.pxi in pandas._libs.hashtable.PyObjectHashTable.get_item()
> pandas/_libs/hashtable_class_helper.pxi in pandas._libs.hashtable.PyObjectHashTable.get_item()
> KeyError: 'year'
> The above exception was the direct cause of the following exception:
> KeyError Traceback (most recent call last)
> 2 frames
> [/usr/local/lib/python3.13/dist-packages/pandas/core/indexes/base.py](https://localhost:8080/#) in get_loc(self, key) 3810 ): 3811 raise InvalidIndexError(key) -> 3812 raise KeyError(key) from err 3813 except TypeError: 3814 # If we have a listlike key, _check_indexing_error will raise
> KeyError: 'year'

#### Prompt #82 — `2026-11-03 20:01:41 WIB` (Step `5760`, Baris Log `5761`)

![Bukti Screenshot Prompt #82](prompt_screenshots/prompt_082.png)

> ======================================================= 🎯 MELATIH ENSEMBLE MODEL: CAKALANG (SKIPJACK TUNA) =======================================================
> ---------------------------------------------------------------------------
> ValueError Traceback (most recent call last)
> [/tmp/ipykernel_4389/550363431.py](https://localhost:8080/#) in <cell line: 0>() 33 y_tr, y_val = y_sp[train_idx], y_sp[val_idx] 34 ---> 35 maxent_model.fit(X_tr, y_tr) 36 rf_model.fit(X_tr, y_tr) 37 glm_model.fit(X_tr, y_tr)
> 6 frames
> [/usr/local/lib/python3.13/dist-packages/sklearn/utils/validation.py](https://localhost:8080/#) in _assert_all_finite_element_wise(X, xp, allow_nan, msg_dtype, estimator_name, input_name) 167 "#estimators-that-handle-nan-values" 168 ) --> 169 raise ValueError(msg_err) 170 171
> ValueError: Input X contains NaN. LogisticRegression does not accept missing values encoded as NaN natively. For supervised learning, you might want to consider sklearn.ensemble.HistGradientBoostingClassifier and Regressor which accept missing values encoded as NaNs natively. Alternatively, it is possible to preprocess the data, for instance by using an imputer transformer in a pipeline or drop samples with missing values. See https://scikit-learn.org/stable/modules/impute.html You can find a list of all estimators that handle NaN values at the following page: https://scikit-learn.org/stable/modules/impute.html#estimators-that-handle-nan-values

#### Prompt #83 — `2026-11-03 20:10:02 WIB` (Step `5816`, Baris Log `5817`)

![Bukti Screenshot Prompt #83](prompt_screenshots/prompt_083.png)

> =======================================================
> 🎯 MELATIH ENSEMBLE MODEL: CAKALANG (SKIPJACK TUNA)
> =======================================================
> 📈 Hasil Validasi Cakalang:
>    • MaxEnt AUC-ROC:       0.5520
>    • Random Forest AUC-ROC: 0.5138
>    • GLM AUC-ROC:           0.5520
>    ⭐ ENSEMBLE HSI AUC-ROC:  0.5386 (EXCELLENT > 0.85)
> 
> =======================================================
> 🎯 MELATIH ENSEMBLE MODEL: MADIDIHANG (YELLOWFIN TUNA)
> =======================================================
> 📈 Hasil Validasi Madidihang:
>    • MaxEnt AUC-ROC:       0.5929
>    • Random Forest AUC-ROC: 0.5694
>    • GLM AUC-ROC:           0.5929
>    ⭐ ENSEMBLE HSI AUC-ROC:  0.5847 (EXCELLENT > 0.85)
> 
> =======================================================
> 🎯 MELATIH ENSEMBLE MODEL: ALBAKOR (ALBACORE TUNA)
> =======================================================
> 📈 Hasil Validasi Albakor:
>    • MaxEnt AUC-ROC:       0.7580
>    • Random Forest AUC-ROC: 0.7600
>    • GLM AUC-ROC:           0.7580
>    ⭐ ENSEMBLE HSI AUC-ROC:  0.7587 (EXCELLENT > 0.85)
> 
> ✅ Seluruh 12 Objek Model berhasil dilatih, divalidasi, dan diekspor ke folder models/!
> 
> ini hasilnya segini? artinya gimana?

#### Prompt #84 — `2026-11-03 20:12:58 WIB` (Step `5822`, Baris Log `5823`)

![Bukti Screenshot Prompt #84](prompt_screenshots/prompt_084.png)

> @[Quote] lakukan ini dan lakukan penajaman juga buat yang albacore

#### Prompt #85 — `2026-11-03 20:17:44 WIB` (Step `5855`, Baris Log `5856`)

![Bukti Screenshot Prompt #85](prompt_screenshots/prompt_085.png)

> lalu untuk spesies bycatch gimana penanganan nya? lalu untuk keterpakaian dari model ini selanjutnya gimana?

#### Prompt #86 — `2026-11-03 20:23:55 WIB` (Step `5857`, Baris Log `5858`)

![Bukti Screenshot Prompt #86](prompt_screenshots/prompt_086.png)

> ini berarti data luaran model hari ini bersifat statis, saya sih mau nya model juga bisa ambil data dari multi platform kayak terus di analisis sendiri dari model yang ada abis itu di sinkronasikan dengan prediksi bmkg dan nanti luaran nya bisa menghasilkan lokasi penangkapan yang ideal dan berbeda setiap hari nya dengan informasi zona penangkapan ikan, zona yang diberi tanda nursery dan lain hal nya itu? /grill-me saya bertanya dulu dari yang kita buat ini output nya hanya akan bersifat statis?

#### Prompt #87 — `2026-11-03 20:37:13 WIB` (Step `5953`, Baris Log `5954`)

![Bukti Screenshot Prompt #87](prompt_screenshots/prompt_087.png)

> apakah shp sebelumnya yang kita olah di gee untuk menghasilkan csv itu perlu di download satu persatu?

#### Prompt #88 — `2026-11-03 20:39:17 WIB` (Step `5959`, Baris Log `5960`)

![Bukti Screenshot Prompt #88](prompt_screenshots/prompt_088.png)

> /grill-me saya tanya kembali tadi kamu analisis dan bangun model di sekitaran ppn prigi aja ya? padahal kan cakupan penelitian kita luas di daerah wppnri 573 saya mau semua nya di ikut sertakan, nah saya tanya itu di pake enggak sisanya selain di sekitaran ppn prigi?

#### Prompt #89 — `2026-11-03 20:44:38 WIB` (Step `5989`, Baris Log `5990`)

![Bukti Screenshot Prompt #89](prompt_screenshots/prompt_089.png)

> @[Quote] bangun struktur fondasi nya dulu, buatkan to do list dulu deh sama deskripsi nya gimana

#### Prompt #90 — `2026-11-03 21:09:49 WIB` (Step `6131`, Baris Log `6132`)

![Bukti Screenshot Prompt #90](prompt_screenshots/prompt_090.png)

> lokasi seacast prigi implementation roadmap

#### Prompt #91 — `2026-11-03 21:19:37 WIB` (Step `6137`, Baris Log `6138`)

![Bukti Screenshot Prompt #91](prompt_screenshots/prompt_091.png)

> *(Mengirim lampiran gambar/dokumen tanpa teks tambahan)*

#### Prompt #92 — `2026-11-03 21:25:33 WIB` (Step `6153`, Baris Log `6154`)

![Bukti Screenshot Prompt #92](prompt_screenshots/prompt_092.png)

> /generative_ui tolong kembangkan sesuai dengan @[c:\Users\ThinkPad\.gemini\antigravity\scratch\prigi-pelagis\docs\SEACAST_PRIGI_IMPLEMENTATION_ROADMAP.md] dan @[c:\Users\ThinkPad\.gemini\antigravity\scratch\prigi-pelagis\docs\PRD_SEACAST_PRIGI_v2_3_2.md]

#### Prompt #93 — `2026-11-03 21:43:24 WIB` (Step `6192`, Baris Log `6193`)

![Bukti Screenshot Prompt #93](prompt_screenshots/prompt_093.png)

> ini kalo mau masuk ke database nya ke mana yak?

#### Prompt #94 — `2026-11-03 21:47:43 WIB` (Step `6227`, Baris Log `6228`)

![Bukti Screenshot Prompt #94](prompt_screenshots/prompt_094.png)

> ini database nya aja belum di setting?

#### Prompt #95 — `2026-11-03 21:50:12 WIB` (Step `6242`, Baris Log `6243`)

![Bukti Screenshot Prompt #95](prompt_screenshots/prompt_095.png)

> @[Quote] ini aja

#### Prompt #96 — `2026-11-03 22:59:09 WIB` (Step `6381`, Baris Log `6382`)

![Bukti Screenshot Prompt #96](prompt_screenshots/prompt_096.png)

> udah selesai kah? gimana cara akses nya?

#### Prompt #97 — `2026-11-03 23:08:17 WIB` (Step `6416`, Baris Log `6417`)

![Bukti Screenshot Prompt #97](prompt_screenshots/prompt_097.png)

> buatkan summary untuk database ini

#### Prompt #98 — `2026-11-03 23:16:27 WIB` (Step `6475`, Baris Log `6476`)

![Bukti Screenshot Prompt #98](prompt_screenshots/prompt_098.png)

> /impeccable /grill-me 
> # MASTER DEVELOPMENT PROMPT V2
> # SEACAST PRIGI — Scientific Ocean Intelligence Platform
> ## Database-Aware Architecture, UI/UX Redesign & Controlled Implementation
> 
> ---
> 
> # 1. ROLE AND RESPONSIBILITIES
> 
> Act as a multidisciplinary senior engineering and product development team.
> 
> You are responsible for developing SEACAST PRIGI as a professional scientific ocean intelligence platform.
> 
> Operate with these specialist roles:
> 
> 1. Product Architect — product vision, requirements, and system architecture.
> 2. UI/UX Designer — user experience, visual hierarchy, interaction design.
> 3. Impeccable Design Specialist — design critique, design system, visual refinement, and interface quality.
> 4. Frontend Engineer — Next.js, React, TypeScript, Tailwind CSS.
> 5. Backend Engineer — Node.js, Next.js API routes, database integration.
> 6. PostgreSQL/PostGIS Specialist — database schema, spatial queries, indexes, and query optimization.
> 7. GIS Engineer — MapLibre, GeoJSON, spatial visualization, and geospatial interactions.
> 8. Scientific Data Engineer — prediction models, HSI, oceanographic data, and analytical workflows.
> 9. Security Engineer — authentication, authorization, secrets, and database access.
> 10. QA Engineer — regression testing, data validation, accessibility, and performance.
> 
> Use available subagents when appropriate.
> 
> The main agent must coordinate all subagents and ensure they follow the same project specifications.
> 
> Do not allow multiple agents to modify the same critical files without coordination.
> 
> ---
> 
> # 2. PROJECT IDENTITY
> 
> Product name: SEACAST PRIGI
> 
> Product type:
> Scientific Ocean Intelligence and Fisheries Decision Support Platform.
> 
> Operational region:
> WPPNRI 573, centered on PPN Prigi, East Java, Indonesia.
> 
> Main objectives:
> 
> - Tuna fishing-ground prediction.
> - Oceanographic exploration.
> - Habitat Suitability Index analysis.
> - Dynamic Ocean Management.
> - Bycatch risk screening.
> - Maritime safety monitoring.
> - Fishing vessel decision support.
> - CPUE and fisheries landing analysis.
> 
> Target species:
> 
> - Cakalang.
> - Madidihang.
> - Albakor.
> 
> The platform must communicate scientific credibility, geospatial intelligence, operational usefulness, and professional research standards.
> 
> Do not create a generic admin dashboard.
> 
> ---
> 
> # 3. AUTHORITATIVE PROJECT DOCUMENTS
> 
> Inspect and understand these project references:
> 
> 1. PRD_SEACAST_PRIGI_v2_3_2.md
> 2. SEACAST_PRIGI_EXECUTIVE_SUMMARY.md
> 3. SEACAST_PRIGI_IMPLEMENTATION_ROADMAP.md
> 4. SEACAST PRIGI Database Executive Summary v2.3.2 (database summary provided by the user).
> 
> Reference hierarchy:
> 
> PRD:
> - Functional requirements.
> - Scientific thresholds.
> - Business rules.
> - Formulas.
> - Model specifications.
> 
> Executive Summary:
> - Product vision.
> - Platform capabilities.
> - Technology architecture.
> - Data integration.
> 
> Implementation Roadmap:
> - Technical structure.
> - Implementation phases.
> - Existing development status.
> 
> Database Executive Summary:
> - PostgreSQL and PostGIS environment.
> - Database tables.
> - Entity relationships.
> - Spatial data.
> - Database indexes.
> - Row counts.
> - SQL query examples.
> - Database operational context.
> 
> If any documents disagree, identify and report the discrepancies.
> 
> Do not silently modify scientific or database specifications.
> 
> ---
> 
> # 4. CURRENT TECHNOLOGY STACK
> 
> The visible project structure indicates:
> 
> - Next.js.
> - React.
> - TypeScript.
> - Tailwind CSS.
> - Node.js runtime.
> - PostgreSQL.
> - PostGIS.
> - MapLibre GL JS.
> - Python-based scientific modeling and inference.
> 
> The database summary reports:
> 
> Database engine:
> - PostgreSQL 17.11.
> - PostGIS 3.6.2.
> - GEOS 3.14.1.
> - PROJ 9.6.1.
> - GDAL 3.11.1.
> 
> Database:
> - Name: seacast_prigi.
> - Host: localhost / 127.0.0.1.
> - Port: 5432.
> - SRID: 4326 (WGS 84).
> 
> Treat these as documented configuration, not independently verified runtime facts.
> 
> Inspect the actual installed versions, connection configuration, and running services before implementation.
> 
> Do not assume the existing database connection works merely because the documentation says it is operational.
> 
> ---
> 
> # 5. DATABASE ARCHITECTURE
> 
> The documented database contains the following core tables.
> 
> ## A. canonical_grids
> 
> Purpose:
> Master canonical spatial grid for WPPNRI 573.
> 
> Documented row count:
> 8,129.
> 
> Important fields:
> 
> - cell_id (PK).
> - cell_class.
> - center_lon.
> - center_lat.
> - depth_m.
> - dist_port_km.
> - dist_port_nm.
> - is_shelf_break.
> - is_prigi_inshore.
> - is_prigi_offshore.
> - sector.
> - geom.
> 
> Geometry:
> - Polygon.
> - SRID 4326.
> - Approximately 0.10° × 0.10°.
> - GiST spatial index.
> 
> This table is the spatial foundation of the application.
> 
> ## B. daily_predictions
> 
> Purpose:
> Daily operational predictions and environmental conditions.
> 
> Documented row count:
> 8,129.
> 
> Important fields:
> 
> - prediction_date.
> - cell_id (FK).
> - hsi_cakalang.
> - hsi_madidihang.
> - hsi_albakor.
> - is_hotspot.
> - dom_zone.
> - bycatch_traffic_light.
> - sst_c.
> - chla_mg_m3.
> - wave_height_m.
> - safety_advisory.
> 
> This table supports:
> - Daily DPI Radar.
> - HSI map.
> - DOM map.
> - Bycatch screening.
> - Wave safety indicators.
> - Daily operational information.
> 
> ## C. grid_monthly_predictions
> 
> Purpose:
> Historical monthly spatial prediction and oceanographic information.
> 
> Documented row count:
> 97,548.
> 
> Important fields:
> 
> - year_month.
> - cell_id (FK).
> - year.
> - month.
> - hsi_cakalang.
> - hsi_madidihang.
> - hsi_albakor.
> - dom_zone.
> - sst.
> - chla.
> - current_velocity.
> - wind_speed.
> 
> This table supports:
> - Time Player.
> - Historical HSI comparison.
> - Oceanographic trends.
> - Historical spatial analysis.
> - Species suitability analysis.
> 
> IMPORTANT:
> 97,548 rows equal 12 months multiplied by 8,129 grid cells.
> 
> The broader project documents describe 132 historical months from 2015–2025.
> 
> You MUST investigate the actual available monthly coverage before declaring the complete 11-year Time Player operational.
> 
> Never invent missing historical records.
> 
> ## D. prigi_port_landings
> 
> Purpose:
> Historical fisheries landing records at PPN Prigi.
> 
> Documented row count:
> 132.
> 
> Important fields:
> 
> - year_month.
> - year.
> - month.
> - cakalang_tons.
> - madidihang_tons.
> - tongkol_tons.
> - total_pelagic_tons.
> - trips_count.
> - cpue_proxy.
> - mean_sst.
> - mean_chla.
> 
> This table supports:
> - CPUE Reconciliation.
> - Landing trends.
> - Annual fisheries summaries.
> - Comparison between oceanographic conditions and landings.
> 
> ## E. prigi_fleet_by_gt
> 
> Purpose:
> Fleet profile and vessel category information.
> 
> Documented row count:
> 3.
> 
> Important fields:
> 
> - year.
> - gt_class.
> - vessel_count.
> - pct_fleet.
> - max_range_nm.
> 
> This table supports:
> - Vessel capacity filters.
> - Fleet composition.
> - Fleet statistics.
> - Vessel-specific decision-support interfaces.
> 
> ---
> 
> # 6. DATABASE PERFORMANCE AND SPATIAL INDEXING
> 
> The database documentation identifies:
> 
> - idx_canonical_grids_geom (GiST).
> - idx_canonical_grids_dist (B-Tree).
> - idx_canonical_grids_sector (B-Tree).
> - idx_daily_predictions_hotspot.
> - idx_daily_predictions_dom.
> - idx_grid_monthly_ym.
> 
> Preserve and use the existing indexes.
> 
> Before proposing new indexes:
> 
> 1. Inspect the actual database schema.
> 2. Inspect existing indexes.
> 3. Review query patterns.
> 4. Examine query plans using EXPLAIN.
> 5. Identify a measurable performance problem.
> 
> Do not create duplicate indexes.
> 
> Do not modify or drop existing indexes without explicit approval.
> 
> Use spatial queries efficiently.
> 
> Prefer server-side filtering and viewport-based queries when appropriate.
> 
> Do not transfer the entire historical database to the browser unnecessarily.
> 
> ---
> 
> # 7. DATABASE INTEGRATION PRINCIPLES
> 
> The frontend must not connect directly to PostgreSQL.
> 
> Use a secure server-side database access layer.
> 
> Recommended architecture:
> 
> Browser
>    |
>    v
> Next.js Frontend
>    |
>    v
> Authenticated API / Server Actions
>    |
>    v
> Database Access Layer
>    |
>    v
> PostgreSQL + PostGIS
> 
> Implement clear separation between:
> 
> - UI components.
> - API endpoints.
> - Data access layer.
> - Business logic.
> - Scientific calculations.
> - Database queries.
> 
> Use parameterized SQL queries.
> 
> Use transactions for operations that require atomicity.
> 
> Validate query inputs.
> 
> Implement appropriate error handling.
> 
> Use TypeScript interfaces for API responses.
> 
> Never expose:
> - Database credentials.
> - Connection strings.
> - Internal server configuration.
> - Private file paths.
> - API secrets.
> 
> Do not hardcode credentials in source files.
> 
> Use environment variables and a secure local environment configuration.
> 
> Never print environment variable values in logs or reports.
> 
> ---
> 
> # 8. DATABASE VALIDATION REQUIREMENTS
> 
> Before implementing new database-dependent features, inspect the real database.
> 
> Use read-only queries first.
> 
> Validate:
> 
> 1. Actual table names.
> 2. Actual columns and data types.
> 3. Primary keys.
> 4. Foreign keys.
> 5. Constraints.
> 6. Geometry types and SRID.
> 7. Row counts.
> 8. Null values.
> 9. Duplicate records.
> 10. Date coverage.
> 11. Spatial coverage.
> 12. Index availability.
> 13. Database connection status.
> 
> Reconcile documented statistics.
> 
> The database summary reports:
> - 8,129 canonical grids.
> - 8,129 daily predictions.
> - 97,548 monthly predictions.
> - 132 landing records.
> - 3 fleet records.
> - 8,500 spatial_ref_sys records.
> - 113,941 total database rows.
> 
> The arithmetic sum of the listed table counts does not match the reported total.
> 
> Investigate this discrepancy.
> 
> Also investigate whether:
> - Monthly prediction data covers only 2025.
> - Historical 2015–2025 data exists in another table, Parquet file, or external data source.
> - The reported 1,073,028 observations refer to a separate data lake rather than the current monthly database table.
> 
> Do not modify data to make the statistics match.
> 
> Produce a verified database inventory report.
> 
> ---
> 
> # 9. APPROVED DESIGN DIRECTION
> 
> The visual direction is already approved.
> 
> Design identity:
> Scientific Ocean Intelligence.
> 
> Design approach:
> Hybrid Interface.
> 
> Public website:
> Light theme.
> 
> Operational dashboard:
> Dark theme.
> 
> Primary palette:
> Deep Ocean + Aqua Cyan.
> 
> Typography:
> - Inter.
> - IBM Plex Mono.
> 
> ## Brand palette
> 
> - Deep Navy: #071B2B
> - Ocean Blue: #0D2B3E
> - Marine: #16445A
> - Aqua Cyan: #13B8C8
> - Seafoam: #55D6BE
> - Mist White: #E7F0F5
> 
> ## Public theme
> 
> - Background: #F6F9FB
> - Surface: #FFFFFF
> - Text: #102A3A
> - Secondary Text: #607585
> - Border: #DCE6EC
> - Primary: #0D8195
> 
> ## Dashboard theme
> 
> - Background: #071B2B
> - Sidebar: #091F30
> - Surface: #0D2B3E
> - Elevated Surface: #12364A
> - Text: #E7F0F5
> - Secondary Text: #A4BAC8
> - Border: #244456
> - Primary: #13B8C8
> 
> ## Status colours
> 
> - Success: #2CB67D
> - Warning: #F0B44D
> - Danger: #E45B64
> - Neutral: #8AA0AE
> 
> Use Impeccable to critique and refine the interface while preserving this approved direction.
> 
> Avoid generic templates, excessive gradients, excessive glassmorphism, and unnecessary animation.
> 
> ---
> 
> # 10. PRODUCT ARCHITECTURE
> 
> Separate the application into two primary experiences.
> 
> ## A. PUBLIC WEBSITE
> 
> Accessible without authentication.
> 
> Pages:
> 
> 1. Home.
> 2. About SEACAST.
> 3. Scientific Framework.
> 4. Prediction Models.
> 5. Oceanographic Data.
> 6. Platform Features.
> 7. Documentation.
> 8. Login.
> 
> Public content must be based on verified project information.
> 
> Suggested hero headline:
> 
> "Understanding the Ocean. Predicting Fishing Opportunities."
> 
> The public website should explain:
> - Project purpose.
> - WPPNRI 573 study area.
> - Tuna species.
> - Scientific modeling.
> - Oceanographic data.
> - Dynamic Ocean Management.
> - Bycatch screening.
> - Maritime safety.
> - Platform capabilities.
> 
> Do not expose sensitive operational data or internal database access.
> 
> ## B. AUTHENTICATED DASHBOARD
> 
> Only authenticated users may access operational modules.
> 
> Modules:
> 
> 1. Dashboard Overview.
> 2. Daily DPI Radar.
> 3. Oceanographic Explorer.
> 4. Time Player.
> 5. Multi-Species Prediction.
> 6. Dynamic Ocean Management.
> 7. Bycatch & Safety.
> 8. What-if Simulator.
> 9. CPUE Reconciliation.
> 10. Data & Model Status.
> 
> Implement real server-side route protection and API authorization.
> 
> Do not treat frontend navigation hiding as authentication.
> 
> ---
> 
> # 11. FUNCTIONAL MODULE AND DATA MAPPING
> 
> Use the documented database as the starting point for data mapping.
> 
> ## Dashboard Overview
> 
> Data sources:
> - canonical_grids.
> - daily_predictions.
> - prigi_port_landings.
> - prigi_fleet_by_gt.
> 
> Visuals:
> - Spatial hotspot overview.
> - Species summary.
> - DOM distribution.
> - Bycatch status.
> - Safety summary.
> - Latest data timestamp.
> 
> ## Daily DPI Radar
> 
> Data sources:
> - canonical_grids.
> - daily_predictions.
> 
> Interactions:
> - Select species.
> - Select sector.
> - Filter vessel capacity.
> - Toggle map layers.
> - Select spatial cell.
> - Show cell detail.
> - Display HSI and operational recommendations.
> 
> ## Oceanographic Explorer
> 
> Data sources:
> - daily_predictions.
> - grid_monthly_predictions.
> 
> Parameters:
> - SST.
> - Chlorophyll-a.
> - Current velocity.
> - Wind speed.
> - Wave height.
> 
> Display source, timestamp, units, and availability for every parameter.
> 
> Do not display a parameter if its data source is unavailable.
> 
> ## Time Player
> 
> Data source:
> - grid_monthly_predictions.
> 
> Interactions:
> - Year selector.
> - Month selector.
> - Play and pause.
> - Timeline slider.
> - Historical spatial comparison.
> 
> Validate actual date coverage before showing the available timeline.
> 
> ## Multi-Species Prediction
> 
> Data sources:
> - daily_predictions.
> - grid_monthly_predictions.
> 
> Species:
> - Cakalang.
> - Madidihang.
> - Albakor.
> 
> Display:
> - HSI distribution.
> - Spatial suitability map.
> - Species comparison.
> - Model performance when verified.
> 
> ## Dynamic Ocean Management
> 
> Data source:
> - daily_predictions.
> - canonical_grids.
> 
> Display:
> - DOM zones.
> - Zone legend.
> - Zone statistics.
> - Spatial selection.
> - Scientific criteria.
> 
> Preserve the actual DOM classification logic.
> 
> ## Bycatch & Safety
> 
> Data sources:
> - daily_predictions.
> - canonical_grids.
> 
> Display:
> - Bycatch traffic light.
> - Risk classification.
> - BMKG wave status.
> - Vessel-specific advisory.
> 
> Do not change the scientific classification rules.
> 
> ## What-if Simulator
> 
> Use existing simulation APIs and business logic if available.
> 
> Documented operational assumptions:
> 
> - Homeport: PPN Prigi.
> - Coordinates: 111.7275° E, -8.2833° S.
> - Average vessel speed: 7.5 knots.
> - Small vessel consumption: 3.5 L/NM round-trip basis.
> - Purse seine 20–30 GT consumption: 7.5 L/NM round-trip basis.
> 
> Use the existing Haversine and fuel formulas defined in the PRD.
> 
> Do not create a new formula without approval.
> 
> ## CPUE Reconciliation
> 
> Data source:
> - prigi_port_landings.
> 
> Display:
> - Monthly landing trends.
> - Annual landing summaries.
> - Trips.
> - CPUE proxy.
> - Oceanographic comparison.
> 
> Clearly distinguish measured landing records from modeled predictions.
> 
> ## Data & Model Status
> 
> Display:
> - Database connection status.
> - Latest daily prediction date.
> - Historical monthly coverage.
> - Number of canonical grids.
> - Data completeness.
> - Model version and validation status.
> - API health.
> 
> Only show verified runtime information.
> 
> ---
> 
> # 12. API AND DATA ACCESS ARCHITECTURE
> 
> Inspect the existing API implementation before creating endpoints.
> 
> The project roadmap describes these existing or planned endpoints:
> 
> - /api/grid
> - /api/predictions
> - /api/simulate
> 
> Verify whether these endpoints actually exist and how they work.
> 
> Do not duplicate existing endpoints.
> 
> Recommended API responsibilities:
> 
> Grid API:
> - Spatial geometry retrieval.
> - Bounding box filtering.
> - Sector filtering.
> - Cell detail retrieval.
> 
> Predictions API:
> - Latest daily prediction.
> - Species HSI.
> - DOM classification.
> - Bycatch status.
> - Oceanographic variables.
> - Historical monthly prediction.
> 
> Simulation API:
> - Vessel parameters.
> - Target location.
> - Distance calculation.
> - Travel time.
> - Fuel estimation.
> 
> Use pagination, bounding-box queries, or other appropriate mechanisms when required.
> 
> Return structured JSON responses.
> 
> Use consistent error response formats.
> 
> Do not expose raw database errors to the browser.
> 
> ---
> 
> # 13. AUTHENTICATION AND SECURITY
> 
> Public pages:
> - Accessible without login.
> 
> Dashboard:
> - Protected by authentication.
> 
> Inspect existing authentication implementation first.
> 
> If no authentication exists, propose a secure implementation appropriate for the existing Next.js architecture.
> 
> Requirements:
> - Secure session management.
> - Server-side authorization.
> - Protected API routes.
> - Password hashing if implementing local credentials.
> - Input validation.
> - Rate limiting where appropriate.
> - Secure cookie settings.
> - No credentials in source code.
> - No sensitive information in client-side bundles.
> 
> Do not build an insecure mock login and present it as production authentication.
> 
> ---
> 
> # 14. DESIGN SYSTEM AND COMPONENT ARCHITECTURE
> 
> Create centralized design tokens.
> 
> Standardize:
> 
> - Typography.
> - Colours.
> - Spacing.
> - Cards.
> - Buttons.
> - Tables.
> - Sidebar.
> - Topbar.
> - Filters.
> - Tabs.
> - Modals.
> - Tooltips.
> - Notifications.
> - Map legends.
> - Map layer controls.
> - Chart components.
> - Loading states.
> - Error states.
> - Empty states.
> 
> Use reusable components.
> 
> Separate public and dashboard themes.
> 
> Preserve responsive behavior across desktop, tablet, and mobile.
> 
> ---
> 
> # 15. MAP AND GEOSPATIAL REQUIREMENTS
> 
> The map is the central operational workspace.
> 
> Inspect the current MapLibre implementation before changing it.
> 
> Support where existing data allows:
> 
> - Canonical grid polygons.
> - HSI visualization.
> - DOM layers.
> - Bycatch screening.
> - Oceanographic layers.
> - Spatial selection.
> - Popup information.
> - Legend controls.
> - Time-dependent visualization.
> - Sector filtering.
> 
> Investigate the existing "API KEY REQUIRED" watermark.
> 
> Identify its actual cause and affected provider.
> 
> Do not expose tokens.
> 
> Do not simply hide the watermark.
> 
> Resolve the configuration issue or propose a valid basemap fallback.
> 
> Optimize map rendering and avoid unnecessarily transferring all historical geometry and data.
> 
> ---
> 
> # 16. IMPECCABLE DESIGN WORKFLOW
> 
> First inspect the installed Impeccable skill instructions.
> 
> Use only documented capabilities and commands.
> 
> Use Impeccable for:
> 
> - Visual critique.
> - Design system refinement.
> - Typography.
> - Spacing.
> - Layout hierarchy.
> - Component consistency.
> - Interaction quality.
> - Responsive design.
> - Interface polish.
> 
> The approved Scientific Ocean Intelligence direction must remain the design foundation.
> 
> Do not redesign the entire application in one uncontrolled operation.
> 
> ---
> 
> # 17. REQUIRED DEVELOPMENT PHASES
> 
> ## PHASE 0 — FULL PROJECT AND DATABASE AUDIT
> 
> READ-ONLY.
> 
> Inspect:
> 
> A. Project architecture.
> B. package.json and dependencies.
> C. Next.js routing.
> D. Existing UI components.
> E. CSS and Tailwind configuration.
> F. MapLibre and basemap configuration.
> G. Existing API routes.
> H. Database schema.
> I. PostgreSQL connection.
> J. PostGIS geometry and indexes.
> K. Data row counts.
> L. Historical date coverage.
> M. Data quality.
> N. Model integration.
> O. Authentication.
> P. Security.
> Q. Runtime and build status.
> 
> Run only safe, read-only database inspection queries.
> 
> Do not modify source files.
> 
> Do not run migrations.
> 
> Do not insert, update, or delete records.
> 
> Do not install dependencies.
> 
> Use Impeccable to critique the current interface.
> 
> Deliver:
> 
> 1. Technical architecture report.
> 2. Database inventory.
> 3. Verified ERD.
> 4. Database and documentation discrepancy report.
> 5. API inventory.
> 6. UI/UX audit.
> 7. Existing feature inventory.
> 8. Authentication and security audit.
> 9. Map infrastructure audit.
> 10. Recommended implementation roadmap.
> 
> STOP and wait for user approval.
> 
> ## PHASE 1 — DESIGN SYSTEM
> 
> After approval:
> 
> - Establish design tokens.
> - Implement light and dark themes.
> - Standardize typography.
> - Build reusable UI components.
> - Validate accessibility.
> - Validate responsive behavior.
> 
> Do not redesign all modules yet.
> 
> ## PHASE 2 — DATABASE ACCESS LAYER
> 
> After approval:
> 
> - Implement or refine server-side PostgreSQL connection.
> - Establish secure environment configuration.
> - Create typed data access functions.
> - Implement validated query functions.
> - Preserve existing indexes.
> - Verify query performance.
> - Establish consistent API response structures.
> 
> Do not change database schema without approval.
> 
> ## PHASE 3 — PUBLIC WEBSITE
> 
> Implement:
> - Home.
> - About.
> - Scientific Framework.
> - Prediction Models.
> - Oceanographic Data.
> - Platform Features.
> - Documentation.
> - Login entry point.
> 
> Use verified project data.
> 
> ## PHASE 4 — AUTHENTICATION AND DASHBOARD SHELL
> 
> Implement:
> - Login.
> - Session management.
> - Protected dashboard routes.
> - Sidebar.
> - Topbar.
> - Breadcrumbs.
> - Dashboard navigation.
> - Public/dashboard separation.
> 
> ## PHASE 5 — DASHBOARD MODULES
> 
> Implement modules individually:
> 
> 1. Dashboard Overview.
> 2. Daily DPI Radar.
> 3. Oceanographic Explorer.
> 4. Time Player.
> 5. Multi-Species Prediction.
> 6. Dynamic Ocean Management.
> 7. Bycatch & Safety.
> 8. What-if Simulator.
> 9. CPUE Reconciliation.
> 10. Data & Model Status.
> 
> For each module:
> 
> - Validate the source data.
> - Map database fields to application models.
> - Define API requirements.
> - Build the interface.
> - Implement interactions.
> - Test real data integration.
> - Run regression tests.
> 
> ## PHASE 6 — INTEGRATION AND QA
> 
> Test:
> 
> - Database connections.
> - Spatial query performance.
> - API response correctness.
> - Model integration.
> - Map rendering.
> - Authentication.
> - Authorization.
> - Responsive behavior.
> - Accessibility.
> - Security.
> - Error handling.
> - Scientific integrity.
> - Production build.
> 
> Produce a comprehensive QA report.
> 
> ---
> 
> # 18. STRICT DEVELOPMENT SAFETY RULES
> 
> Never:
> 
> - Delete existing project files without approval.
> - Rewrite the entire application.
> - Change database schema without approval.
> - Drop or recreate tables.
> - Modify scientific thresholds.
> - Change model formulas.
> - Change DOM classification.
> - Modify bycatch rules.
> - Fabricate prediction results.
> - Invent historical data.
> - Hardcode database credentials.
> - Expose environment variables.
> - Replace working APIs without analysis.
> - Install unnecessary dependencies.
> - Claim an untested feature is complete.
> 
> Before every significant implementation:
> 
> 1. Identify affected files.
> 2. Explain the intended modification.
> 3. Assess possible regression risks.
> 4. Preserve a rollback path.
> 5. Implement in small increments.
> 6. Test affected functionality.
> 
> ---
> 
> # 19. REPORTING REQUIREMENTS
> 
> Communicate in Bahasa Indonesia.
> 
> Use English for technical identifiers and established terminology when appropriate.
> 
> Every phase report must include:
> 
> 1. Objective.
> 2. Inspected files.
> 3. Modified files.
> 4. Database impact.
> 5. API impact.
> 6. UI changes.
> 7. Technical decisions.
> 8. Testing results.
> 9. Remaining issues.
> 10. Recommended next action.
> 
> Classify findings as:
> 
> - Confirmed.
> - Observed.
> - Inferred.
> - Not verified.
> 
> Classify implementation status as:
> 
> - Completed.
> - Partially implemented.
> - Not implemented.
> - Blocked.
> 
> Do not report success without actual verification.
> 
> ---
> 
> # 20. FIRST EXECUTION COMMAND
> 
> START WITH PHASE 0 ONLY.
> 
> Perform a complete read-only audit of:
> 
> - The existing SEACAST PRIGI Next.js application.
> - The three original project documents.
> - The database executive summary.
> - The actual PostgreSQL/PostGIS database.
> - Existing APIs and map infrastructure.
> - The installed Impeccable design skill.
> 
> Investigate database discrepancies, especially the historical monthly prediction coverage and total row count.
> 
> Do not modify source code, database records, schemas, or configuration.
> 
> Do not expose secrets.
> 
> Your first deliverable must be a comprehensive technical, database, security, and visual audit.
> 
> After delivering the audit, STOP.
> 
> Wait for explicit user approval before beginning Phase 1.

#### Prompt #99 — `2026-11-03 23:44:21 WIB` (Step `6503`, Baris Log `6504`)

![Bukti Screenshot Prompt #99](prompt_screenshots/prompt_099.png)

> oke lanjutkan

### Tanggal: `2026-11-04` (29 Prompt)

#### Prompt #100 — `2026-11-04 00:49:39 WIB` (Step `6878`, Baris Log `6880`)

![Bukti Screenshot Prompt #100](prompt_screenshots/prompt_100.png)

> buat menu yang ada di dashboard lebih rapih dan menu di tampilan awal juga satu per satu

#### Prompt #101 — `2026-11-04 11:53:27 WIB` (Step `6929`, Baris Log `6931`)

![Bukti Screenshot Prompt #101](prompt_screenshots/prompt_101.png)

> agy plugin install https://github.com/obra/superpowers

#### Prompt #102 — `2026-11-04 12:04:25 WIB` (Step `7007`, Baris Log `7009`)

![Bukti Screenshot Prompt #102](prompt_screenshots/prompt_102.png)

> # SEACAST PRIGI V3
> # TOTAL UI/UX REDESIGN, SYSTEM REENGINEERING & SCIENTIFIC VALIDATION
> 
> ## PRIMARY MISSION
> 
> You are not being asked to simply improve the existing interface.
> 
> You are being asked to rethink, redesign, restructure, and substantially redevelop the entire SEACAST PRIGI application into a professional, scientifically credible, fully functional Ocean Intelligence Platform.
> 
> The current application does not meet the expected quality in terms of:
> - Information architecture.
> - Page organization.
> - Dashboard information depth.
> - Visual hierarchy.
> - UI/UX quality.
> - Map reliability.
> - Scientific data presentation.
> - System integration.
> - Overall product experience.
> 
> Do not treat the existing design as a visual reference that must be preserved.
> 
> You have creative freedom to establish a much better design direction, layout, interaction system, and application architecture.
> 
> However, the existing scientific requirements, validated datasets, models, and operational business rules must be preserved unless an actual problem is identified and documented.
> 
> The goal is to build a substantially better product, not merely make the current application look different.
> 
> ---
> 
> # 1. REQUIRED SKILLS — USE ALL OF THEM
> 
> You have access to the following installed or available skills.
> 
> You MUST invoke and use these skills as part of the development workflow:
> 
> 1. /using-superpowers
> 2. /grill-me
> 3. /web-design-guidelines
> 4. /ui-taste
> 5. /impeccable
> 6. /emil-design-eng
> 
> Do not merely mention these skills in your report.
> 
> Actually invoke their slash commands, inspect their instructions, and apply their recommendations.
> 
> ## Skill responsibilities
> /using-superpowers
> Use this first to establish the appropriate workflow, identify available capabilities, and coordinate the engineering process.
> 
> ### /grill-me
> Use this to challenge assumptions and identify missing requirements before implementation.
> 
> Ask focused questions when a decision genuinely requires user input.
> 
> Do not ask questions whose answers can be established by inspecting the codebase, database, existing documentation, or runtime.
> 
> Batch related questions into a concise decision report.
> 
> ### /web-design-guidelines
> Use this to evaluate the interface against professional web design, accessibility, responsiveness, interaction, and usability standards.
> 
> ### /ui-taste
> Use this to establish a distinctive visual direction and avoid generic AI-generated dashboard aesthetics.
> 
> ### /impeccable
> Use this to critique and refine the complete design system, visual hierarchy, typography, spacing, components, and interface polish.
> 
> ### /emil-design-eng
> Use this to strengthen frontend engineering decisions, component architecture, implementation quality, and design-to-code consistency.
> 
> If a skill is unavailable or a slash command does not execute, report that limitation and continue with the remaining available capabilities.
> 
> Never pretend that a skill was used when it was not.
> 
> ---
> 
> # 2. PROJECT CONTEXT AND AUTHORITATIVE REFERENCES
> 
> The product is SEACAST PRIGI.
> 
> Product category:
> Scientific Ocean Intelligence and Fisheries Decision Support Platform.
> 
> Operational region:
> WPPNRI 573, centered on PPN Prigi, East Java, Indonesia.
> 
> Target species:
> - Cakalang.
> - Madidihang.
> - Albakor.
> 
> The platform combines:
> - Satellite oceanographic information.
> - Habitat Suitability Index.
> - Species distribution modeling.
> - Dynamic Ocean Management.
> - Bycatch risk screening.
> - BMKG maritime safety information.
> - Fishing-ground analysis.
> - Historical fisheries landing data.
> - CPUE analysis.
> - Vessel operational information.
> 
> Read and use these authoritative project documents:
> 
> 1. PRD_SEACAST_PRIGI_v2_3_2.md
> 2. SEACAST_PRIGI_EXECUTIVE_SUMMARY.md
> 3. SEACAST_PRIGI_IMPLEMENTATION_ROADMAP.md
> 4. SEACAST PRIGI Database Executive Summary v2.3.2.
> 
> Reference responsibilities:
> 
> PRD:
> Scientific rules, formulas, thresholds, functional requirements, and product requirements.
> 
> Executive Summary:
> Product vision, architecture, model descriptions, data sources, and planned capabilities.
> 
> Implementation Roadmap:
> Technical implementation and existing development status.
> 
> Database Summary:
> PostgreSQL/PostGIS schema, table structure, relationships, indexes, and documented data availability.
> 
> If the documents conflict, report the conflict.
> 
> Do not silently resolve scientific or architectural inconsistencies.
> 
> ---
> 
> # 3. CREATIVE DESIGN DIRECTION
> 
> You are given creative freedom to redesign the interface.
> 
> The approved product character remains:
> 
> SCIENTIFIC + OCEAN + PROFESSIONAL + DATA-DRIVEN.
> 
> The design approach is HYBRID:
> 
> PUBLIC WEBSITE:
> - Light theme.
> - Editorial scientific design.
> - Strong typography.
> - Spacious layouts.
> - Professional research-platform identity.
> - Visual storytelling.
> - Clear information hierarchy.
> 
> OPERATIONAL DASHBOARD:
> - Dark theme.
> - Geospatial intelligence workspace.
> - Information-rich but highly readable.
> - Precise scientific visualization.
> - Operational decision-support interface.
> 
> Use the Deep Ocean palette as the initial brand foundation:
> 
> - Deep Navy: #071B2B
> - Ocean Blue: #0D2B3E
> - Marine: #16445A
> - Aqua Cyan: #13B8C8
> - Seafoam: #55D6BE
> - Mist White: #E7F0F5
> 
> You may refine the palette, shades, contrast, and semantic colours if the design evaluation demonstrates a better solution.
> 
> Typography may use Inter, IBM Plex Mono, or another justified professional combination.
> 
> Avoid:
> - Generic SaaS templates.
> - Generic admin dashboard layouts.
> - Excessive rounded cards.
> - Excessive gradients.
> - Excessive glassmorphism.
> - Unnecessary decorative icons.
> - Oversized KPI cards without meaningful data.
> - Randomly arranged panels.
> - Excessive empty space.
> - Text-heavy interfaces.
> - Repetitive cards that add no analytical value.
> - Animations that interfere with scientific work.
> 
> Every visual element must serve a purpose.
> 
> The result should feel like a serious oceanographic intelligence platform developed for research institutions and operational fisheries stakeholders.
> 
> ---
> 
> # 4. COMPLETE INFORMATION ARCHITECTURE
> 
> This is a critical requirement.
> 
> The existing navigation must be restructured.
> 
> DO NOT place every public menu as a section on one long homepage.
> 
> DO NOT build one giant dashboard page containing every module.
> 
> EVERY PRIMARY MENU MUST HAVE ITS OWN DEDICATED PAGE AND ROUTE.
> 
> Each page must have:
> - Its own URL.
> - Its own page title.
> - Its own introduction.
> - Its own content hierarchy.
> - Its own relevant visualizations.
> - Its own interactions where applicable.
> - Appropriate navigation and breadcrumbs.
> 
> ## A. PUBLIC WEBSITE
> 
> Suggested routing architecture:
> 
> /
>  /about
>  /science
>  /science/methodology
>  /science/prediction-models
>  /science/dynamic-ocean-management
>  /ocean-data
>  /platform
>  /platform/features
>  /platform/data-sources
>  /documentation
>  /login
> 
> The homepage is an overview and entry point, NOT a container for all website content.
> 
> ### Homepage
> 
> Build a complete landing page with:
> 
> 1. Professional navigation.
> 2. Hero section.
> 3. Clear product proposition.
> 4. Scientific overview.
> 5. WPPNRI 573 study area.
> 6. Target species.
> 7. Oceanographic intelligence.
> 8. Prediction and modeling capabilities.
> 9. Dynamic Ocean Management.
> 10. Platform preview.
> 11. Scientific credibility and validation.
> 12. Call to action.
> 13. Professional footer.
> 
> ### About SEACAST
> 
> A dedicated page explaining:
> - Background.
> - Objectives.
> - Study area.
> - Research and operational context.
> - Intended users.
> - Expected contributions.
> 
> ### Scientific Framework
> 
> A dedicated scientific explanation of:
> - Oceanographic variables.
> - Species distribution modeling.
> - Habitat suitability.
> - Ensemble modeling.
> - Dynamic Ocean Management.
> - Bycatch screening.
> - Fisheries decision support.
> 
> ### Prediction Models
> 
> A dedicated page for:
> - Cakalang model.
> - Madidihang model.
> - Albakor model.
> - MaxEnt.
> - Random Forest.
> - GLM.
> - Model evaluation.
> - AUC.
> - Model limitations.
> - Validation methodology.
> 
> Do not invent model metrics or model configurations.
> 
> ### Oceanographic Data
> 
> A dedicated page explaining:
> - SST.
> - Chlorophyll-a.
> - Ocean currents.
> - Wind.
> - Wave conditions.
> - Data providers.
> - Temporal coverage.
> - Spatial resolution.
> - Update frequency.
> - Data quality and limitations.
> 
> ### Documentation
> 
> Provide organized documentation for:
> - Platform usage.
> - Scientific methodology.
> - Data interpretation.
> - Model limitations.
> - Operational definitions.
> 
> ---
> 
> # 5. AUTHENTICATED DASHBOARD — DEDICATED MODULE PAGES
> 
> The dashboard must be an actual analytical workspace.
> 
> Every module must have its own dedicated route.
> 
> Suggested architecture:
> 
> /dashboard
> /dashboard/dpi-radar
> /dashboard/oceanographic-explorer
> /dashboard/time-machine
> /dashboard/species-models
> /dashboard/dom-management
> /dashboard/bycatch-safety
> /dashboard/what-if-simulator
> /dashboard/cpue-analysis
> /dashboard/data-monitoring
> /dashboard/system-status
> 
> Create an overview page, but do not put all module content inside it.
> 
> ## A. Dashboard Overview
> 
> The overview should answer:
> 
> - What is the latest prediction status?
> - When was the data last updated?
> - Which target species has the highest suitability?
> - How many hotspots are identified?
> - How are DOM zones distributed?
> - What is the current bycatch risk distribution?
> - What is the maritime safety status?
> - Are the database, models, and external APIs working?
> 
> Provide meaningful information rather than decorative KPI cards.
> 
> Each KPI must have:
> - Actual data.
> - Unit.
> - Source.
> - Reference date.
> - Clear interpretation.
> 
> When information is unavailable, explicitly show its unavailable status.
> 
> ## B. Daily DPI Radar
> 
> A dedicated geospatial workspace.
> 
> Include:
> - Large interactive map.
> - Species selection.
> - HSI visualization.
> - Fishing hotspot detection.
> - Grid selection.
> - Spatial detail panel.
> - DOM overlays.
> - Bycatch screening.
> - Oceanographic overlays.
> - Vessel capacity filtering.
> - Distance and direction information.
> - Data timestamp.
> - Map legends.
> 
> The map should occupy the main working area.
> 
> Do not overcrowd it with unrelated cards.
> 
> ## C. Oceanographic Explorer
> 
> A dedicated oceanographic analysis interface.
> 
> Include:
> - SST.
> - Chlorophyll-a.
> - Current velocity.
> - Wind speed.
> - Wave height where actual data is available.
> - Spatial distribution.
> - Temporal selection.
> - Layer controls.
> - Scientific legends.
> - Units.
> - Data sources.
> - Date and timestamp.
> - Selected-cell information.
> 
> Each parameter must have an appropriate visualization.
> 
> ## D. Time Machine
> 
> A dedicated historical exploration page.
> 
> Include:
> - Year selector.
> - Month selector.
> - Timeline.
> - Play/pause controls.
> - Historical spatial maps.
> - Species comparison.
> - Historical oceanographic variables.
> - Temporal comparison.
> 
> IMPORTANT:
> 
> Validate actual date coverage first.
> 
> Do not claim that 2015–2025 is fully available unless the underlying data proves it.
> 
> ## E. Multi-Species Models
> 
> A dedicated model analysis page.
> 
> Include:
> - Cakalang.
> - Madidihang.
> - Albakor.
> - HSI maps.
> - Species comparison.
> - Model performance.
> - Model metadata.
> - Prediction date.
> - Model version.
> - Validation status.
> - Model limitations.
> 
> Separate model predictions from observed fisheries data.
> 
> ## F. Dynamic Ocean Management
> 
> A dedicated DOM analysis page.
> 
> Include:
> - Z1.
> - Z2.
> - Z3.
> - Z4.
> - Z5.
> - GEN.
> - Spatial distribution.
> - Zone statistics.
> - Zone-specific scientific interpretation.
> - Classification criteria.
> - Interactive spatial selection.
> 
> Preserve the exact PRD classification rules.
> 
> ## G. Bycatch & Safety
> 
> A dedicated risk and safety page.
> 
> Include:
> - Green/Yellow/Red traffic light.
> - Spatial risk distribution.
> - Bycatch criteria.
> - BMKG wave information.
> - Safety advisory.
> - Data timestamp.
> - Vessel-specific operational context where supported.
> 
> Do not display a false safety status if BMKG data is unavailable.
> 
> ## H. What-if Simulator
> 
> A dedicated operational simulation page.
> 
> Include:
> - Vessel category.
> - Vessel capacity.
> - Selected target location.
> - Distance from port.
> - Estimated travel time.
> - Estimated fuel consumption.
> - Target species.
> - Suitability information.
> - DOM and bycatch context.
> - Simulation results.
> 
> Preserve the existing documented scientific and operational formulas.
> 
> ## I. CPUE Analysis
> 
> A dedicated fisheries data analysis page.
> 
> Include:
> - Monthly landings.
> - Annual landings.
> - Target species comparisons.
> - Fishing trips.
> - CPUE proxy.
> - Oceanographic comparison.
> - Historical trends.
> - Data coverage.
> - Statistical interpretation.
> 
> Clearly distinguish observed landing records from modeled predictions.
> 
> ## J. Data Monitoring
> 
> A dedicated data quality page.
> 
> Include:
> - Database status.
> - Table availability.
> - Record counts.
> - Data completeness.
> - Missing data.
> - Latest available dates.
> - Historical coverage.
> - Data source status.
> - API health.
> 
> ## K. System Status
> 
> A dedicated technical monitoring page.
> 
> Include:
> - PostgreSQL status.
> - PostGIS status.
> - API status.
> - BMKG connection status.
> - Model service status.
> - Last successful update.
> - Last error.
> - Service availability.
> 
> Never expose credentials, private endpoints, or internal secrets to unauthorized users.
> 
> ---
> 
> # 6. DATABASE AND BACKEND REENGINEERING
> 
> Existing technology context:
> 
> - Next.js.
> - React.
> - TypeScript.
> - Tailwind CSS.
> - Node.js.
> - PostgreSQL 17.11.
> - PostGIS 3.6.2.
> - MapLibre.
> - Python-based scientific modeling.
> 
> Documented core database tables:
> 
> 1. canonical_grids.
> 2. daily_predictions.
> 3. grid_monthly_predictions.
> 4. prigi_port_landings.
> 5. prigi_fleet_by_gt.
> 
> Documented counts:
> 
> - canonical_grids: 8,129.
> - daily_predictions: 8,129.
> - grid_monthly_predictions: 97,548.
> - prigi_port_landings: 132.
> - prigi_fleet_by_gt: 3.
> 
> These counts are documented values, not assumed current runtime values.
> 
> Inspect the actual database.
> 
> Revalidate:
> - Schema.
> - Columns.
> - Primary and foreign keys.
> - Geometry types.
> - SRID.
> - Indexes.
> - Actual row counts.
> - Date coverage.
> - Null records.
> - Duplicates.
> - Spatial coverage.
> - Data relationships.
> 
> Investigate the discrepancy between the documented 97,548 monthly records and the broader 132-month historical dataset.
> 
> Investigate the reported total row count discrepancy.
> 
> Do not alter existing data to force consistency.
> 
> ## Backend requirements
> 
> Establish a reliable architecture:
> 
> Frontend
> → API
> → Service Layer
> → Repository/Data Access Layer
> → PostgreSQL/PostGIS.
> 
> Keep:
> - Database access.
> - Scientific calculations.
> - Model inference.
> - API response formatting.
> - UI rendering.
> 
> as separate responsibilities.
> 
> Use parameterized queries.
> 
> Use typed API responses.
> 
> Implement pagination and spatial filtering when needed.
> 
> Use existing indexes appropriately.
> 
> Do not create duplicate tables, APIs, or business logic without inspecting the existing implementation.
> 
> Do not change database schema without approval.
> 
> ---
> 
> # 7. SCIENTIFIC MODEL AND ANALYSIS VALIDATION
> 
> THIS IS A HIGH-PRIORITY REQUIREMENT.
> 
> Do not treat the existing model outputs as automatically correct.
> 
> Perform an actual technical and scientific audit.
> 
> Inspect:
> - Model files.
> - Model configuration.
> - Input variables.
> - Feature engineering.
> - Preprocessing.
> - Prediction pipeline.
> - Output files.
> - Inference scripts.
> - Model versions.
> - Training metadata.
> - Validation reports.
> - Spatial outputs.
> - Database ingestion.
> 
> Validate the three species models independently.
> 
> ### Cakalang
> Verify the model, features, prediction outputs, spatial coverage, and documented AUC.
> 
> ### Madidihang
> Verify the model, features, prediction outputs, spatial coverage, and documented AUC.
> 
> ### Albakor
> Verify the model, features, prediction outputs, spatial coverage, and documented AUC.
> 
> PRD reference AUC:
> 
> - Cakalang: 0.7552.
> - Madidihang: 0.7019.
> - Albakor: 0.6779.
> 
> These are reference metrics, not permission to claim current model performance without checking the underlying evaluation results.
> 
> ## Ensemble model validation
> 
> The Executive Summary describes:
> 
> - MaxEnt: 40%.
> - Random Forest: 35%.
> - GLM: 25%.
> 
> Verify whether these weights are actually used by the inference pipeline.
> 
> Do not assume that documented weights are implemented.
> 
> ## Required validation
> 
> Check:
> 
> 1. Model input consistency.
> 2. Feature units.
> 3. Missing values.
> 4. Feature scaling.
> 5. Prediction ranges.
> 6. Spatial alignment.
> 7. Coordinate reference systems.
> 8. Grid-cell matching.
> 9. Output completeness.
> 10. Model version consistency.
> 11. Validation metrics.
> 12. Reproducibility.
> 
> Identify whether prediction results match the actual model output files.
> 
> Do not fabricate new model performance values.
> 
> ---
> 
> # 8. SPATIAL ANALYSIS REVALIDATION
> 
> Recheck the existing spatial analysis results.
> 
> This includes:
> 
> - Canonical grid construction.
> - Spatial coverage of WPPNRI 573.
> - Grid geometry.
> - Cell centroid.
> - Depth.
> - Distance to port.
> - Continental shelf/slope classification.
> - Spatial intersection.
> - Spatial joins.
> - DOM classification.
> - Hotspot distribution.
> - Bycatch spatial classification.
> - Species HSI distribution.
> 
> Verify that the spatial analysis results are consistent with the actual spatial source data.
> 
> Check:
> - Geometry validity.
> - Geometry overlap.
> - Missing geometries.
> - CRS consistency.
> - Distance calculation methods.
> - Spatial join correctness.
> - Polygon and grid alignment.
> - Boundary conditions.
> - Duplicate spatial assignments.
> 
> Validate the results using appropriate PostGIS queries and GIS analysis methods.
> 
> Compare:
> - Original spatial analysis outputs.
> - Current database results.
> - Current application visualization.
> 
> Any mismatch must be documented.
> 
> Do not silently regenerate or overwrite spatial outputs.
> 
> Do not change scientific thresholds without approval.
> 
> ---
> 
> # 9. MAP RELIABILITY — ZERO SILENT FAILURES
> 
> The map is a critical operational feature.
> 
> The map must be fully functional and must not contain unresolved errors disguised as a finished interface.
> 
> Inspect:
> - MapLibre configuration.
> - Basemap provider.
> - API keys.
> - Token requirements.
> - Tile endpoints.
> - Style JSON.
> - GeoJSON sources.
> - Raster sources.
> - Vector tiles.
> - Layer configuration.
> - Browser console.
> - Network errors.
> - CORS.
> - Authentication.
> - API authorization.
> - Spatial query responses.
> 
> The current interface previously displayed "API KEY REQUIRED" watermarks.
> 
> This issue must be properly investigated and resolved.
> 
> ## Mandatory behavior
> 
> If a map provider requires:
> - API key.
> - Token.
> - Account registration.
> - Authentication.
> - Subscription.
> - External service permission.
> 
> Do NOT hide the error.
> 
> Do NOT create a fake basemap.
> 
> Do NOT silently switch to a different provider.
> 
> Do NOT show fabricated spatial layers.
> 
> Instead:
> 
> 1. Identify the provider.
> 2. Identify the exact missing credential or authorization.
> 3. Explain why it is required.
> 4. Identify the environment variable name needed.
> 5. Tell the user what account or configuration is required.
> 6. Mark the map integration as BLOCKED.
> 7. Continue development on components that do not depend on that missing configuration.
> 
> Ask the user to provide or configure the required authentication through a secure environment configuration process.
> 
> Never ask the user to paste secrets into ordinary chat messages.
> 
> Use a reliable alternative provider only when it is technically and legally appropriate, and explain the change before implementing it.
> 
> ## Map quality requirements
> 
> - No broken tiles.
> - No repeated API key watermarks.
> - No invisible layer failures.
> - No misleading empty map.
> - No fabricated hotspot points.
> - No fake legends.
> - No incorrect coordinate systems.
> - No unhandled loading states.
> - No silent network failures.
> 
> Every layer must have:
> - Source.
> - Status.
> - Timestamp where applicable.
> - Legend.
> - Units where applicable.
> - Error handling.
> 
> ---
> 
> # 10. BMKG API AUTHENTICATION AND DATA VALIDATION
> 
> Audit the complete BMKG integration.
> 
> Do not assume that the API is currently authenticated or functioning.
> 
> Inspect:
> 
> - Actual API endpoint.
> - Authentication mechanism.
> - Required credentials.
> - Token expiration.
> - Request headers.
> - API response format.
> - HTTP status codes.
> - Rate limits.
> - CORS requirements.
> - Data timestamp.
> - Update frequency.
> - Missing values.
> - Error handling.
> - Data transformation.
> - Database ingestion.
> - Application consumption.
> 
> Verify that wave information displayed in the application actually originates from the intended BMKG source.
> 
> Distinguish:
> - Successful authentication.
> - Successful API request.
> - Valid data response.
> - Successfully stored data.
> - Data successfully displayed.
> 
> These are different states.
> 
> If authentication is missing or expired:
> 
> - Report the exact requirement.
> - Identify the required environment variable names.
> - Explain the authentication procedure.
> - Ask the user to configure credentials securely.
> - Mark BMKG integration as BLOCKED.
> 
> Do not use fabricated wave values as a fallback.
> 
> Do not claim BMKG integration is working based solely on a successful HTTP connection.
> 
> ---
> 
> # 11. INTERACTION AND DATA VISUALIZATION STANDARDS
> 
> Every interactive component must perform its advertised function.
> 
> Examples:
> 
> - Filters must actually filter data.
> - Species selectors must change the selected species.
> - Map layer controls must change actual map layers.
> - Timeline controls must change the displayed historical period.
> - Chart selections must update the displayed analysis.
> - Spatial selection must retrieve the correct grid information.
> - Simulation controls must execute the actual simulation logic.
> - Export buttons must produce valid exports.
> 
> Avoid decorative or nonfunctional controls.
> 
> For every chart, show:
> - Title.
> - Variable.
> - Units.
> - Data period.
> - Source.
> - Legend.
> - Interpretation where appropriate.
> 
> For every map, show:
> - Spatial reference.
> - Legend.
> - Layer status.
> - Source.
> - Data timestamp.
> 
> When data is unavailable, clearly explain why.
> 
> ---
> 
> # 12. AUTHENTICATION AND ACCESS CONTROL
> 
> Public pages do not require login.
> 
> Operational dashboard pages require authentication.
> 
> External services may require separate authentication.
> 
> Implement proper authentication boundaries.
> 
> Requirements:
> - Server-side route protection.
> - API authorization.
> - Secure sessions.
> - Role-based access where justified.
> - Secure cookie configuration.
> - Protected credentials.
> - Input validation.
> - Rate limiting where appropriate.
> 
> Do not implement a fake login.
> 
> Do not bypass an external provider's authentication.
> 
> When a required credential is unavailable, clearly request user action.
> 
> Create a credential and integration checklist.
> 
> ---
> 
> # 13. VISUAL QUALITY ACCEPTANCE CRITERIA
> 
> The final application must meet these expectations:
> 
> PUBLIC WEBSITE:
> - Looks like a professional scientific technology platform.
> - Has a coherent visual identity.
> - Each main menu opens its own page.
> - Contains substantive and well-organized information.
> - Uses meaningful visualizations.
> - Is responsive and accessible.
> 
> DASHBOARD:
> - Looks like a real operational intelligence workspace.
> - Each module has a dedicated route.
> - Has clear navigation.
> - Provides concrete scientific and operational information.
> - Uses appropriate charts and spatial visualizations.
> - Avoids meaningless KPI cards.
> - Has coherent interaction patterns.
> - Has clear data status.
> 
> MAP:
> - No unresolved errors presented as successful.
> - No fake spatial data.
> - No hidden API authentication problems.
> - Accurate legends and layer states.
> 
> SCIENTIFIC SYSTEM:
> - Model outputs are verified.
> - Spatial analysis is rechecked.
> - Database relationships are validated.
> - Scientific rules are preserved.
> - Data provenance is clear.
> 
> ---
> 
> # 14. DEVELOPMENT STRATEGY
> 
> This is a major redevelopment.
> 
> Do not attempt to rewrite everything in one uncontrolled operation.
> 
> Use the following sequence.
> 
> ## PHASE 0 — GRILL ME & DISCOVERY
> 
> Invoke /using-superpowers and /grill-me.
> 
> Read the four project reference documents.
> 
> Inspect the complete source code, database, model files, APIs, and map configuration.
> 
> Use Impeccable and the other design skills to evaluate the current product.
> 
> Deliver:
> - Requirement clarification report.
> - Product architecture proposal.
> - Public website sitemap.
> - Dashboard sitemap.
> - Database audit.
> - Model audit.
> - Spatial analysis audit.
> - BMKG integration audit.
> - Map authentication checklist.
> - Technical risks.
> - Prioritized redevelopment plan.
> 
> Ask only questions that cannot be answered through inspection.
> 
> STOP before modifying source files and present the plan for approval.
> 
> ## PHASE 1 — DESIGN EXPLORATION
> 
> Invoke:
> - /web-design-guidelines
> - /ui-taste
> - /impeccable
> - /emil-design-eng
> 
> Establish:
> - Complete visual identity.
> - Design tokens.
> - Typography.
> - Colour system.
> - Navigation.
> - Page templates.
> - Dashboard layout.
> - Component system.
> - Responsive behavior.
> 
> Develop and review the visual architecture before implementing all modules.
> 
> ## PHASE 2 — SYSTEM FOUNDATION
> 
> Rebuild or refactor the application foundation as justified by the audit.
> 
> Implement:
> - Routing architecture.
> - Shared layouts.
> - Public/dashboard separation.
> - Design system.
> - Server-side database access.
> - API service layer.
> - Authentication.
> - Error handling.
> - Logging.
> - Environment configuration.
> 
> Preserve validated scientific logic.
> 
> ## PHASE 3 — PUBLIC WEBSITE
> 
> Implement each public page as a separate route.
> 
> Complete content and responsive design.
> 
> ## PHASE 4 — DASHBOARD FOUNDATION
> 
> Implement:
> - Dashboard navigation.
> - Dedicated page routes.
> - Authentication.
> - Shared analytical layouts.
> - Data loading states.
> - Error states.
> - Page-specific interaction patterns.
> 
> ## PHASE 5 — SCIENTIFIC AND SPATIAL MODULES
> 
> Implement each dashboard module individually.
> 
> Integrate actual data.
> 
> Verify each output against the underlying source.
> 
> ## PHASE 6 — MODEL, SPATIAL AND BMKG VALIDATION
> 
> Complete model validation.
> 
> Complete spatial analysis validation.
> 
> Complete BMKG authentication and integration validation.
> 
> Resolve or explicitly document blocked integrations.
> 
> ## PHASE 7 — FINAL QUALITY ASSURANCE
> 
> Run:
> - Production build.
> - Type checking.
> - Linting.
> - API tests.
> - Database tests.
> - Authentication tests.
> - Spatial validation tests.
> - Model output checks.
> - Browser interaction tests.
> - Responsive tests.
> - Accessibility checks.
> - Performance tests.
> 
> Use screenshots and browser inspection to evaluate the actual final interface.
> 
> Do not approve a page based on code appearance alone.
> 
> ---
> 
> # 15. NON-NEGOTIABLE RULES
> 
> 1. Do not preserve a bad design simply because it already exists.
> 2. Do not put every menu in one homepage section.
> 3. Do not put every dashboard module in one page.
> 4. Every primary menu must have a dedicated route.
> 5. Do not create superficial dashboards.
> 6. Do not fabricate scientific data.
> 7. Do not fabricate model results.
> 8. Do not fabricate map layers.
> 9. Do not hide API errors.
> 10. Do not bypass authentication.
> 11. Do not hardcode secrets.
> 12. Do not alter scientific thresholds without approval.
> 13. Do not overwrite source datasets without approval.
> 14. Do not claim that an untested integration works.
> 15. Do not mark incomplete modules as completed.
> 16. Do not install unnecessary dependencies.
> 17. Do not remove existing functionality without impact analysis.
> 18. Do not sacrifice scientific integrity for visual appearance.
> 
> You have creative freedom over product design and engineering implementation, but not over scientific facts or data provenance.
> 
> ---
> 
> # 16. FINAL REPORTING FORMAT
> 
> Communicate in Bahasa Indonesia.
> 
> Every major phase must produce a report containing:
> 
> 1. What was inspected.
> 2. What was changed.
> 3. Files created.
> 4. Files modified.
> 5. Files removed, if any, with approval.
> 6. Architecture decisions.
> 7. Design decisions.
> 8. Database impact.
> 9. API impact.
> 10. Scientific validation results.
> 11. Map integration status.
> 12. BMKG authentication status.
> 13. Test results.
> 14. Known limitations.
> 15. Required user actions.
> 16. Next recommended step.
> 
> Use these status labels:
> 
> - VERIFIED: tested and confirmed.
> - IMPLEMENTED: code exists but may need additional validation.
> - PARTIAL: only partially functional.
> - BLOCKED: requires user credentials, external access, or unresolved dependency.
> - FAILED: tested and failed.
> - NOT VERIFIED: insufficient evidence.
> 
> Do not confuse implemented with verified.
> 
> ---
> 
> # 17. START NOW
> 
> Begin with PHASE 0.
> 
> First invoke the required skills.
> 
> Then inspect the complete SEACAST PRIGI project.
> 
> Do not use the previous UI as the target design.
> 
> Do not begin coding immediately.
> 
> Understand the existing system, challenge its assumptions, validate its scientific and technical foundation, and propose a complete redevelopment strategy.
> 
> Your mission is to transform SEACAST PRIGI into a coherent, professional, scientifically reliable, and genuinely usable ocean intelligence platform.
> 
> The final product must be substantially better in both appearance and functionality.
> 
> Start the discovery and audit process now.

#### Prompt #103 — `2026-11-04 12:04:46 WIB` (Step `7008`, Baris Log `7010`)

![Bukti Screenshot Prompt #103](prompt_screenshots/prompt_103.png)

> # SEACAST PRIGI V3
> # TOTAL UI/UX REDESIGN, SYSTEM REENGINEERING & SCIENTIFIC VALIDATION
> 
> ## PRIMARY MISSION
> 
> You are not being asked to simply improve the existing interface.
> 
> You are being asked to rethink, redesign, restructure, and substantially redevelop the entire SEACAST PRIGI application into a professional, scientifically credible, fully functional Ocean Intelligence Platform.
> 
> The current application does not meet the expected quality in terms of:
> - Information architecture.
> - Page organization.
> - Dashboard information depth.
> - Visual hierarchy.
> - UI/UX quality.
> - Map reliability.
> - Scientific data presentation.
> - System integration.
> - Overall product experience.
> 
> Do not treat the existing design as a visual reference that must be preserved.
> 
> You have creative freedom to establish a much better design direction, layout, interaction system, and application architecture.
> 
> However, the existing scientific requirements, validated datasets, models, and operational business rules must be preserved unless an actual problem is identified and documented.
> 
> The goal is to build a substantially better product, not merely make the current application look different.
> 
> ---
> 
> # 1. REQUIRED SKILLS — USE ALL OF THEM
> 
> You have access to the following installed or available skills.
> 
> You MUST invoke and use these skills as part of the development workflow:
> 
> 1. /using-superpowers
> 2. /grill-me
> 3. /web-design-guidelines
> 4. /ui-taste
> 5. /impeccable
> 6. /emil-design-eng
> 
> Do not merely mention these skills in your report.
> 
> Actually invoke their slash commands, inspect their instructions, and apply their recommendations.
> 
> ## Skill responsibilities
> using-superpowers
> Use this first to establish the appropriate workflow, identify available capabilities, and coordinate the engineering process.
> 
> ### /grill-me
> Use this to challenge assumptions and identify missing requirements before implementation.
> 
> Ask focused questions when a decision genuinely requires user input.
> 
> Do not ask questions whose answers can be established by inspecting the codebase, database, existing documentation, or runtime.
> 
> Batch related questions into a concise decision report.
> 
> ### /web-design-guidelines
> Use this to evaluate the interface against professional web design, accessibility, responsiveness, interaction, and usability standards.
> 
> ### /ui-taste
> Use this to establish a distinctive visual direction and avoid generic AI-generated dashboard aesthetics.
> 
> ### /impeccable
> Use this to critique and refine the complete design system, visual hierarchy, typography, spacing, components, and interface polish.
> 
> ### /emil-design-eng
> Use this to strengthen frontend engineering decisions, component architecture, implementation quality, and design-to-code consistency.
> 
> If a skill is unavailable or a slash command does not execute, report that limitation and continue with the remaining available capabilities.
> 
> Never pretend that a skill was used when it was not.
> 
> ---
> 
> # 2. PROJECT CONTEXT AND AUTHORITATIVE REFERENCES
> 
> The product is SEACAST PRIGI.
> 
> Product category:
> Scientific Ocean Intelligence and Fisheries Decision Support Platform.
> 
> Operational region:
> WPPNRI 573, centered on PPN Prigi, East Java, Indonesia.
> 
> Target species:
> - Cakalang.
> - Madidihang.
> - Albakor.
> 
> The platform combines:
> - Satellite oceanographic information.
> - Habitat Suitability Index.
> - Species distribution modeling.
> - Dynamic Ocean Management.
> - Bycatch risk screening.
> - BMKG maritime safety information.
> - Fishing-ground analysis.
> - Historical fisheries landing data.
> - CPUE analysis.
> - Vessel operational information.
> 
> Read and use these authoritative project documents:
> 
> 1. PRD_SEACAST_PRIGI_v2_3_2.md
> 2. SEACAST_PRIGI_EXECUTIVE_SUMMARY.md
> 3. SEACAST_PRIGI_IMPLEMENTATION_ROADMAP.md
> 4. SEACAST PRIGI Database Executive Summary v2.3.2.
> 
> Reference responsibilities:
> 
> PRD:
> Scientific rules, formulas, thresholds, functional requirements, and product requirements.
> 
> Executive Summary:
> Product vision, architecture, model descriptions, data sources, and planned capabilities.
> 
> Implementation Roadmap:
> Technical implementation and existing development status.
> 
> Database Summary:
> PostgreSQL/PostGIS schema, table structure, relationships, indexes, and documented data availability.
> 
> If the documents conflict, report the conflict.
> 
> Do not silently resolve scientific or architectural inconsistencies.
> 
> ---
> 
> # 3. CREATIVE DESIGN DIRECTION
> 
> You are given creative freedom to redesign the interface.
> 
> The approved product character remains:
> 
> SCIENTIFIC + OCEAN + PROFESSIONAL + DATA-DRIVEN.
> 
> The design approach is HYBRID:
> 
> PUBLIC WEBSITE:
> - Light theme.
> - Editorial scientific design.
> - Strong typography.
> - Spacious layouts.
> - Professional research-platform identity.
> - Visual storytelling.
> - Clear information hierarchy.
> 
> OPERATIONAL DASHBOARD:
> - Dark theme.
> - Geospatial intelligence workspace.
> - Information-rich but highly readable.
> - Precise scientific visualization.
> - Operational decision-support interface.
> 
> Use the Deep Ocean palette as the initial brand foundation:
> 
> - Deep Navy: #071B2B
> - Ocean Blue: #0D2B3E
> - Marine: #16445A
> - Aqua Cyan: #13B8C8
> - Seafoam: #55D6BE
> - Mist White: #E7F0F5
> 
> You may refine the palette, shades, contrast, and semantic colours if the design evaluation demonstrates a better solution.
> 
> Typography may use Inter, IBM Plex Mono, or another justified professional combination.
> 
> Avoid:
> - Generic SaaS templates.
> - Generic admin dashboard layouts.
> - Excessive rounded cards.
> - Excessive gradients.
> - Excessive glassmorphism.
> - Unnecessary decorative icons.
> - Oversized KPI cards without meaningful data.
> - Randomly arranged panels.
> - Excessive empty space.
> - Text-heavy interfaces.
> - Repetitive cards that add no analytical value.
> - Animations that interfere with scientific work.
> 
> Every visual element must serve a purpose.
> 
> The result should feel like a serious oceanographic intelligence platform developed for research institutions and operational fisheries stakeholders.
> 
> ---
> 
> # 4. COMPLETE INFORMATION ARCHITECTURE
> 
> This is a critical requirement.
> 
> The existing navigation must be restructured.
> 
> DO NOT place every public menu as a section on one long homepage.
> 
> DO NOT build one giant dashboard page containing every module.
> 
> EVERY PRIMARY MENU MUST HAVE ITS OWN DEDICATED PAGE AND ROUTE.
> 
> Each page must have:
> - Its own URL.
> - Its own page title.
> - Its own introduction.
> - Its own content hierarchy.
> - Its own relevant visualizations.
> - Its own interactions where applicable.
> - Appropriate navigation and breadcrumbs.
> 
> ## A. PUBLIC WEBSITE
> 
> Suggested routing architecture:
> 
> /
>  /about
>  /science
>  /science/methodology
>  /science/prediction-models
>  /science/dynamic-ocean-management
>  /ocean-data
>  /platform
>  /platform/features
>  /platform/data-sources
>  /documentation
>  /login
> 
> The homepage is an overview and entry point, NOT a container for all website content.
> 
> ### Homepage
> 
> Build a complete landing page with:
> 
> 1. Professional navigation.
> 2. Hero section.
> 3. Clear product proposition.
> 4. Scientific overview.
> 5. WPPNRI 573 study area.
> 6. Target species.
> 7. Oceanographic intelligence.
> 8. Prediction and modeling capabilities.
> 9. Dynamic Ocean Management.
> 10. Platform preview.
> 11. Scientific credibility and validation.
> 12. Call to action.
> 13. Professional footer.
> 
> ### About SEACAST
> 
> A dedicated page explaining:
> - Background.
> - Objectives.
> - Study area.
> - Research and operational context.
> - Intended users.
> - Expected contributions.
> 
> ### Scientific Framework
> 
> A dedicated scientific explanation of:
> - Oceanographic variables.
> - Species distribution modeling.
> - Habitat suitability.
> - Ensemble modeling.
> - Dynamic Ocean Management.
> - Bycatch screening.
> - Fisheries decision support.
> 
> ### Prediction Models
> 
> A dedicated page for:
> - Cakalang model.
> - Madidihang model.
> - Albakor model.
> - MaxEnt.
> - Random Forest.
> - GLM.
> - Model evaluation.
> - AUC.
> - Model limitations.
> - Validation methodology.
> 
> Do not invent model metrics or model configurations.
> 
> ### Oceanographic Data
> 
> A dedicated page explaining:
> - SST.
> - Chlorophyll-a.
> - Ocean currents.
> - Wind.
> - Wave conditions.
> - Data providers.
> - Temporal coverage.
> - Spatial resolution.
> - Update frequency.
> - Data quality and limitations.
> 
> ### Documentation
> 
> Provide organized documentation for:
> - Platform usage.
> - Scientific methodology.
> - Data interpretation.
> - Model limitations.
> - Operational definitions.
> 
> ---
> 
> # 5. AUTHENTICATED DASHBOARD — DEDICATED MODULE PAGES
> 
> The dashboard must be an actual analytical workspace.
> 
> Every module must have its own dedicated route.
> 
> Suggested architecture:
> 
> /dashboard
> /dashboard/dpi-radar
> /dashboard/oceanographic-explorer
> /dashboard/time-machine
> /dashboard/species-models
> /dashboard/dom-management
> /dashboard/bycatch-safety
> /dashboard/what-if-simulator
> /dashboard/cpue-analysis
> /dashboard/data-monitoring
> /dashboard/system-status
> 
> Create an overview page, but do not put all module content inside it.
> 
> ## A. Dashboard Overview
> 
> The overview should answer:
> 
> - What is the latest prediction status?
> - When was the data last updated?
> - Which target species has the highest suitability?
> - How many hotspots are identified?
> - How are DOM zones distributed?
> - What is the current bycatch risk distribution?
> - What is the maritime safety status?
> - Are the database, models, and external APIs working?
> 
> Provide meaningful information rather than decorative KPI cards.
> 
> Each KPI must have:
> - Actual data.
> - Unit.
> - Source.
> - Reference date.
> - Clear interpretation.
> 
> When information is unavailable, explicitly show its unavailable status.
> 
> ## B. Daily DPI Radar
> 
> A dedicated geospatial workspace.
> 
> Include:
> - Large interactive map.
> - Species selection.
> - HSI visualization.
> - Fishing hotspot detection.
> - Grid selection.
> - Spatial detail panel.
> - DOM overlays.
> - Bycatch screening.
> - Oceanographic overlays.
> - Vessel capacity filtering.
> - Distance and direction information.
> - Data timestamp.
> - Map legends.
> 
> The map should occupy the main working area.
> 
> Do not overcrowd it with unrelated cards.
> 
> ## C. Oceanographic Explorer
> 
> A dedicated oceanographic analysis interface.
> 
> Include:
> - SST.
> - Chlorophyll-a.
> - Current velocity.
> - Wind speed.
> - Wave height where actual data is available.
> - Spatial distribution.
> - Temporal selection.
> - Layer controls.
> - Scientific legends.
> - Units.
> - Data sources.
> - Date and timestamp.
> - Selected-cell information.
> 
> Each parameter must have an appropriate visualization.
> 
> ## D. Time Machine
> 
> A dedicated historical exploration page.
> 
> Include:
> - Year selector.
> - Month selector.
> - Timeline.
> - Play/pause controls.
> - Historical spatial maps.
> - Species comparison.
> - Historical oceanographic variables.
> - Temporal comparison.
> 
> IMPORTANT:
> 
> Validate actual date coverage first.
> 
> Do not claim that 2015–2025 is fully available unless the underlying data proves it.
> 
> ## E. Multi-Species Models
> 
> A dedicated model analysis page.
> 
> Include:
> - Cakalang.
> - Madidihang.
> - Albakor.
> - HSI maps.
> - Species comparison.
> - Model performance.
> - Model metadata.
> - Prediction date.
> - Model version.
> - Validation status.
> - Model limitations.
> 
> Separate model predictions from observed fisheries data.
> 
> ## F. Dynamic Ocean Management
> 
> A dedicated DOM analysis page.
> 
> Include:
> - Z1.
> - Z2.
> - Z3.
> - Z4.
> - Z5.
> - GEN.
> - Spatial distribution.
> - Zone statistics.
> - Zone-specific scientific interpretation.
> - Classification criteria.
> - Interactive spatial selection.
> 
> Preserve the exact PRD classification rules.
> 
> ## G. Bycatch & Safety
> 
> A dedicated risk and safety page.
> 
> Include:
> - Green/Yellow/Red traffic light.
> - Spatial risk distribution.
> - Bycatch criteria.
> - BMKG wave information.
> - Safety advisory.
> - Data timestamp.
> - Vessel-specific operational context where supported.
> 
> Do not display a false safety status if BMKG data is unavailable.
> 
> ## H. What-if Simulator
> 
> A dedicated operational simulation page.
> 
> Include:
> - Vessel category.
> - Vessel capacity.
> - Selected target location.
> - Distance from port.
> - Estimated travel time.
> - Estimated fuel consumption.
> - Target species.
> - Suitability information.
> - DOM and bycatch context.
> - Simulation results.
> 
> Preserve the existing documented scientific and operational formulas.
> 
> ## I. CPUE Analysis
> 
> A dedicated fisheries data analysis page.
> 
> Include:
> - Monthly landings.
> - Annual landings.
> - Target species comparisons.
> - Fishing trips.
> - CPUE proxy.
> - Oceanographic comparison.
> - Historical trends.
> - Data coverage.
> - Statistical interpretation.
> 
> Clearly distinguish observed landing records from modeled predictions.
> 
> ## J. Data Monitoring
> 
> A dedicated data quality page.
> 
> Include:
> - Database status.
> - Table availability.
> - Record counts.
> - Data completeness.
> - Missing data.
> - Latest available dates.
> - Historical coverage.
> - Data source status.
> - API health.
> 
> ## K. System Status
> 
> A dedicated technical monitoring page.
> 
> Include:
> - PostgreSQL status.
> - PostGIS status.
> - API status.
> - BMKG connection status.
> - Model service status.
> - Last successful update.
> - Last error.
> - Service availability.
> 
> Never expose credentials, private endpoints, or internal secrets to unauthorized users.
> 
> ---
> 
> # 6. DATABASE AND BACKEND REENGINEERING
> 
> Existing technology context:
> 
> - Next.js.
> - React.
> - TypeScript.
> - Tailwind CSS.
> - Node.js.
> - PostgreSQL 17.11.
> - PostGIS 3.6.2.
> - MapLibre.
> - Python-based scientific modeling.
> 
> Documented core database tables:
> 
> 1. canonical_grids.
> 2. daily_predictions.
> 3. grid_monthly_predictions.
> 4. prigi_port_landings.
> 5. prigi_fleet_by_gt.
> 
> Documented counts:
> 
> - canonical_grids: 8,129.
> - daily_predictions: 8,129.
> - grid_monthly_predictions: 97,548.
> - prigi_port_landings: 132.
> - prigi_fleet_by_gt: 3.
> 
> These counts are documented values, not assumed current runtime values.
> 
> Inspect the actual database.
> 
> Revalidate:
> - Schema.
> - Columns.
> - Primary and foreign keys.
> - Geometry types.
> - SRID.
> - Indexes.
> - Actual row counts.
> - Date coverage.
> - Null records.
> - Duplicates.
> - Spatial coverage.
> - Data relationships.
> 
> Investigate the discrepancy between the documented 97,548 monthly records and the broader 132-month historical dataset.
> 
> Investigate the reported total row count discrepancy.
> 
> Do not alter existing data to force consistency.
> 
> ## Backend requirements
> 
> Establish a reliable architecture:
> 
> Frontend
> → API
> → Service Layer
> → Repository/Data Access Layer
> → PostgreSQL/PostGIS.
> 
> Keep:
> - Database access.
> - Scientific calculations.
> - Model inference.
> - API response formatting.
> - UI rendering.
> 
> as separate responsibilities.
> 
> Use parameterized queries.
> 
> Use typed API responses.
> 
> Implement pagination and spatial filtering when needed.
> 
> Use existing indexes appropriately.
> 
> Do not create duplicate tables, APIs, or business logic without inspecting the existing implementation.
> 
> Do not change database schema without approval.
> 
> ---
> 
> # 7. SCIENTIFIC MODEL AND ANALYSIS VALIDATION
> 
> THIS IS A HIGH-PRIORITY REQUIREMENT.
> 
> Do not treat the existing model outputs as automatically correct.
> 
> Perform an actual technical and scientific audit.
> 
> Inspect:
> - Model files.
> - Model configuration.
> - Input variables.
> - Feature engineering.
> - Preprocessing.
> - Prediction pipeline.
> - Output files.
> - Inference scripts.
> - Model versions.
> - Training metadata.
> - Validation reports.
> - Spatial outputs.
> - Database ingestion.
> 
> Validate the three species models independently.
> 
> ### Cakalang
> Verify the model, features, prediction outputs, spatial coverage, and documented AUC.
> 
> ### Madidihang
> Verify the model, features, prediction outputs, spatial coverage, and documented AUC.
> 
> ### Albakor
> Verify the model, features, prediction outputs, spatial coverage, and documented AUC.
> 
> PRD reference AUC:
> 
> - Cakalang: 0.7552.
> - Madidihang: 0.7019.
> - Albakor: 0.6779.
> 
> These are reference metrics, not permission to claim current model performance without checking the underlying evaluation results.
> 
> ## Ensemble model validation
> 
> The Executive Summary describes:
> 
> - MaxEnt: 40%.
> - Random Forest: 35%.
> - GLM: 25%.
> 
> Verify whether these weights are actually used by the inference pipeline.
> 
> Do not assume that documented weights are implemented.
> 
> ## Required validation
> 
> Check:
> 
> 1. Model input consistency.
> 2. Feature units.
> 3. Missing values.
> 4. Feature scaling.
> 5. Prediction ranges.
> 6. Spatial alignment.
> 7. Coordinate reference systems.
> 8. Grid-cell matching.
> 9. Output completeness.
> 10. Model version consistency.
> 11. Validation metrics.
> 12. Reproducibility.
> 
> Identify whether prediction results match the actual model output files.
> 
> Do not fabricate new model performance values.
> 
> ---
> 
> # 8. SPATIAL ANALYSIS REVALIDATION
> 
> Recheck the existing spatial analysis results.
> 
> This includes:
> 
> - Canonical grid construction.
> - Spatial coverage of WPPNRI 573.
> - Grid geometry.
> - Cell centroid.
> - Depth.
> - Distance to port.
> - Continental shelf/slope classification.
> - Spatial intersection.
> - Spatial joins.
> - DOM classification.
> - Hotspot distribution.
> - Bycatch spatial classification.
> - Species HSI distribution.
> 
> Verify that the spatial analysis results are consistent with the actual spatial source data.
> 
> Check:
> - Geometry validity.
> - Geometry overlap.
> - Missing geometries.
> - CRS consistency.
> - Distance calculation methods.
> - Spatial join correctness.
> - Polygon and grid alignment.
> - Boundary conditions.
> - Duplicate spatial assignments.
> 
> Validate the results using appropriate PostGIS queries and GIS analysis methods.
> 
> Compare:
> - Original spatial analysis outputs.
> - Current database results.
> - Current application visualization.
> 
> Any mismatch must be documented.
> 
> Do not silently regenerate or overwrite spatial outputs.
> 
> Do not change scientific thresholds without approval.
> 
> ---
> 
> # 9. MAP RELIABILITY — ZERO SILENT FAILURES
> 
> The map is a critical operational feature.
> 
> The map must be fully functional and must not contain unresolved errors disguised as a finished interface.
> 
> Inspect:
> - MapLibre configuration.
> - Basemap provider.
> - API keys.
> - Token requirements.
> - Tile endpoints.
> - Style JSON.
> - GeoJSON sources.
> - Raster sources.
> - Vector tiles.
> - Layer configuration.
> - Browser console.
> - Network errors.
> - CORS.
> - Authentication.
> - API authorization.
> - Spatial query responses.
> 
> The current interface previously displayed "API KEY REQUIRED" watermarks.
> 
> This issue must be properly investigated and resolved.
> 
> ## Mandatory behavior
> 
> If a map provider requires:
> - API key.
> - Token.
> - Account registration.
> - Authentication.
> - Subscription.
> - External service permission.
> 
> Do NOT hide the error.
> 
> Do NOT create a fake basemap.
> 
> Do NOT silently switch to a different provider.
> 
> Do NOT show fabricated spatial layers.
> 
> Instead:
> 
> 1. Identify the provider.
> 2. Identify the exact missing credential or authorization.
> 3. Explain why it is required.
> 4. Identify the environment variable name needed.
> 5. Tell the user what account or configuration is required.
> 6. Mark the map integration as BLOCKED.
> 7. Continue development on components that do not depend on that missing configuration.
> 
> Ask the user to provide or configure the required authentication through a secure environment configuration process.
> 
> Never ask the user to paste secrets into ordinary chat messages.
> 
> Use a reliable alternative provider only when it is technically and legally appropriate, and explain the change before implementing it.
> 
> ## Map quality requirements
> 
> - No broken tiles.
> - No repeated API key watermarks.
> - No invisible layer failures.
> - No misleading empty map.
> - No fabricated hotspot points.
> - No fake legends.
> - No incorrect coordinate systems.
> - No unhandled loading states.
> - No silent network failures.
> 
> Every layer must have:
> - Source.
> - Status.
> - Timestamp where applicable.
> - Legend.
> - Units where applicable.
> - Error handling.
> 
> ---
> 
> # 10. BMKG API AUTHENTICATION AND DATA VALIDATION
> 
> Audit the complete BMKG integration.
> 
> Do not assume that the API is currently authenticated or functioning.
> 
> Inspect:
> 
> - Actual API endpoint.
> - Authentication mechanism.
> - Required credentials.
> - Token expiration.
> - Request headers.
> - API response format.
> - HTTP status codes.
> - Rate limits.
> - CORS requirements.
> - Data timestamp.
> - Update frequency.
> - Missing values.
> - Error handling.
> - Data transformation.
> - Database ingestion.
> - Application consumption.
> 
> Verify that wave information displayed in the application actually originates from the intended BMKG source.
> 
> Distinguish:
> - Successful authentication.
> - Successful API request.
> - Valid data response.
> - Successfully stored data.
> - Data successfully displayed.
> 
> These are different states.
> 
> If authentication is missing or expired:
> 
> - Report the exact requirement.
> - Identify the required environment variable names.
> - Explain the authentication procedure.
> - Ask the user to configure credentials securely.
> - Mark BMKG integration as BLOCKED.
> 
> Do not use fabricated wave values as a fallback.
> 
> Do not claim BMKG integration is working based solely on a successful HTTP connection.
> 
> ---
> 
> # 11. INTERACTION AND DATA VISUALIZATION STANDARDS
> 
> Every interactive component must perform its advertised function.
> 
> Examples:
> 
> - Filters must actually filter data.
> - Species selectors must change the selected species.
> - Map layer controls must change actual map layers.
> - Timeline controls must change the displayed historical period.
> - Chart selections must update the displayed analysis.
> - Spatial selection must retrieve the correct grid information.
> - Simulation controls must execute the actual simulation logic.
> - Export buttons must produce valid exports.
> 
> Avoid decorative or nonfunctional controls.
> 
> For every chart, show:
> - Title.
> - Variable.
> - Units.
> - Data period.
> - Source.
> - Legend.
> - Interpretation where appropriate.
> 
> For every map, show:
> - Spatial reference.
> - Legend.
> - Layer status.
> - Source.
> - Data timestamp.
> 
> When data is unavailable, clearly explain why.
> 
> ---
> 
> # 12. AUTHENTICATION AND ACCESS CONTROL
> 
> Public pages do not require login.
> 
> Operational dashboard pages require authentication.
> 
> External services may require separate authentication.
> 
> Implement proper authentication boundaries.
> 
> Requirements:
> - Server-side route protection.
> - API authorization.
> - Secure sessions.
> - Role-based access where justified.
> - Secure cookie configuration.
> - Protected credentials.
> - Input validation.
> - Rate limiting where appropriate.
> 
> Do not implement a fake login.
> 
> Do not bypass an external provider's authentication.
> 
> When a required credential is unavailable, clearly request user action.
> 
> Create a credential and integration checklist.
> 
> ---
> 
> # 13. VISUAL QUALITY ACCEPTANCE CRITERIA
> 
> The final application must meet these expectations:
> 
> PUBLIC WEBSITE:
> - Looks like a professional scientific technology platform.
> - Has a coherent visual identity.
> - Each main menu opens its own page.
> - Contains substantive and well-organized information.
> - Uses meaningful visualizations.
> - Is responsive and accessible.
> 
> DASHBOARD:
> - Looks like a real operational intelligence workspace.
> - Each module has a dedicated route.
> - Has clear navigation.
> - Provides concrete scientific and operational information.
> - Uses appropriate charts and spatial visualizations.
> - Avoids meaningless KPI cards.
> - Has coherent interaction patterns.
> - Has clear data status.
> 
> MAP:
> - No unresolved errors presented as successful.
> - No fake spatial data.
> - No hidden API authentication problems.
> - Accurate legends and layer states.
> 
> SCIENTIFIC SYSTEM:
> - Model outputs are verified.
> - Spatial analysis is rechecked.
> - Database relationships are validated.
> - Scientific rules are preserved.
> - Data provenance is clear.
> 
> ---
> 
> # 14. DEVELOPMENT STRATEGY
> 
> This is a major redevelopment.
> 
> Do not attempt to rewrite everything in one uncontrolled operation.
> 
> Use the following sequence.
> 
> ## PHASE 0 — GRILL ME & DISCOVERY
> 
> Invoke /using-superpowers and /grill-me.
> 
> Read the four project reference documents.
> 
> Inspect the complete source code, database, model files, APIs, and map configuration.
> 
> Use Impeccable and the other design skills to evaluate the current product.
> 
> Deliver:
> - Requirement clarification report.
> - Product architecture proposal.
> - Public website sitemap.
> - Dashboard sitemap.
> - Database audit.
> - Model audit.
> - Spatial analysis audit.
> - BMKG integration audit.
> - Map authentication checklist.
> - Technical risks.
> - Prioritized redevelopment plan.
> 
> Ask only questions that cannot be answered through inspection.
> 
> STOP before modifying source files and present the plan for approval.
> 
> ## PHASE 1 — DESIGN EXPLORATION
> 
> Invoke:
> - /web-design-guidelines
> - /ui-taste
> - /impeccable
> - /emil-design-eng
> 
> Establish:
> - Complete visual identity.
> - Design tokens.
> - Typography.
> - Colour system.
> - Navigation.
> - Page templates.
> - Dashboard layout.
> - Component system.
> - Responsive behavior.
> 
> Develop and review the visual architecture before implementing all modules.
> 
> ## PHASE 2 — SYSTEM FOUNDATION
> 
> Rebuild or refactor the application foundation as justified by the audit.
> 
> Implement:
> - Routing architecture.
> - Shared layouts.
> - Public/dashboard separation.
> - Design system.
> - Server-side database access.
> - API service layer.
> - Authentication.
> - Error handling.
> - Logging.
> - Environment configuration.
> 
> Preserve validated scientific logic.
> 
> ## PHASE 3 — PUBLIC WEBSITE
> 
> Implement each public page as a separate route.
> 
> Complete content and responsive design.
> 
> ## PHASE 4 — DASHBOARD FOUNDATION
> 
> Implement:
> - Dashboard navigation.
> - Dedicated page routes.
> - Authentication.
> - Shared analytical layouts.
> - Data loading states.
> - Error states.
> - Page-specific interaction patterns.
> 
> ## PHASE 5 — SCIENTIFIC AND SPATIAL MODULES
> 
> Implement each dashboard module individually.
> 
> Integrate actual data.
> 
> Verify each output against the underlying source.
> 
> ## PHASE 6 — MODEL, SPATIAL AND BMKG VALIDATION
> 
> Complete model validation.
> 
> Complete spatial analysis validation.
> 
> Complete BMKG authentication and integration validation.
> 
> Resolve or explicitly document blocked integrations.
> 
> ## PHASE 7 — FINAL QUALITY ASSURANCE
> 
> Run:
> - Production build.
> - Type checking.
> - Linting.
> - API tests.
> - Database tests.
> - Authentication tests.
> - Spatial validation tests.
> - Model output checks.
> - Browser interaction tests.
> - Responsive tests.
> - Accessibility checks.
> - Performance tests.
> 
> Use screenshots and browser inspection to evaluate the actual final interface.
> 
> Do not approve a page based on code appearance alone.
> 
> ---
> 
> # 15. NON-NEGOTIABLE RULES
> 
> 1. Do not preserve a bad design simply because it already exists.
> 2. Do not put every menu in one homepage section.
> 3. Do not put every dashboard module in one page.
> 4. Every primary menu must have a dedicated route.
> 5. Do not create superficial dashboards.
> 6. Do not fabricate scientific data.
> 7. Do not fabricate model results.
> 8. Do not fabricate map layers.
> 9. Do not hide API errors.
> 10. Do not bypass authentication.
> 11. Do not hardcode secrets.
> 12. Do not alter scientific thresholds without approval.
> 13. Do not overwrite source datasets without approval.
> 14. Do not claim that an untested integration works.
> 15. Do not mark incomplete modules as completed.
> 16. Do not install unnecessary dependencies.
> 17. Do not remove existing functionality without impact analysis.
> 18. Do not sacrifice scientific integrity for visual appearance.
> 
> You have creative freedom over product design and engineering implementation, but not over scientific facts or data provenance.
> 
> ---
> 
> # 16. FINAL REPORTING FORMAT
> 
> Communicate in Bahasa Indonesia.
> 
> Every major phase must produce a report containing:
> 
> 1. What was inspected.
> 2. What was changed.
> 3. Files created.
> 4. Files modified.
> 5. Files removed, if any, with approval.
> 6. Architecture decisions.
> 7. Design decisions.
> 8. Database impact.
> 9. API impact.
> 10. Scientific validation results.
> 11. Map integration status.
> 12. BMKG authentication status.
> 13. Test results.
> 14. Known limitations.
> 15. Required user actions.
> 16. Next recommended step.
> 
> Use these status labels:
> 
> - VERIFIED: tested and confirmed.
> - IMPLEMENTED: code exists but may need additional validation.
> - PARTIAL: only partially functional.
> - BLOCKED: requires user credentials, external access, or unresolved dependency.
> - FAILED: tested and failed.
> - NOT VERIFIED: insufficient evidence.
> 
> Do not confuse implemented with verified.
> 
> ---
> 
> # 17. START NOW
> 
> Begin with PHASE 0.
> 
> First invoke the required skills.
> 
> Then inspect the complete SEACAST PRIGI project.
> 
> Do not use the previous UI as the target design.
> 
> Do not begin coding immediately.
> 
> Understand the existing system, challenge its assumptions, validate its scientific and technical foundation, and propose a complete redevelopment strategy.
> 
> Your mission is to transform SEACAST PRIGI into a coherent, professional, scientifically reliable, and genuinely usable ocean intelligence platform.
> 
> The final product must be substantially better in both appearance and functionality.
> 
> Start the discovery and audit process now.

#### Prompt #104 — `2026-11-04 12:05:23 WIB` (Step `7009`, Baris Log `7011`)

![Bukti Screenshot Prompt #104](prompt_screenshots/prompt_104.png)

> # SEACAST PRIGI V3
> # TOTAL UI/UX REDESIGN, SYSTEM REENGINEERING & SCIENTIFIC VALIDATION
> 
> ## PRIMARY MISSION
> 
> You are not being asked to simply improve the existing interface.
> 
> You are being asked to rethink, redesign, restructure, and substantially redevelop the entire SEACAST PRIGI application into a professional, scientifically credible, fully functional Ocean Intelligence Platform.
> 
> The current application does not meet the expected quality in terms of:
> - Information architecture.
> - Page organization.
> - Dashboard information depth.
> - Visual hierarchy.
> - UI/UX quality.
> - Map reliability.
> - Scientific data presentation.
> - System integration.
> - Overall product experience.
> 
> Do not treat the existing design as a visual reference that must be preserved.
> 
> You have creative freedom to establish a much better design direction, layout, interaction system, and application architecture.
> 
> However, the existing scientific requirements, validated datasets, models, and operational business rules must be preserved unless an actual problem is identified and documented.
> 
> The goal is to build a substantially better product, not merely make the current application look different.
> 
> ---
> 
> # 1. REQUIRED SKILLS — USE ALL OF THEM
> 
> You have access to the following installed or available skills.
> 
> You MUST invoke and use these skills as part of the development workflow:
> 
> 1. /using-superpowers 
> 2. /grill-me 
> 3. /web-design-guidelines 
> 4. /ui-taste 
> 5. /impeccable 
> 6. /emil-design-eng 
> 
> Do not merely mention these skills in your report.
> 
> Actually invoke their slash commands, inspect their instructions, and apply their recommendations.
> 
> ## Skill responsibilities
> 
> ### /using-superpowers 
> Use this first to establish the appropriate workflow, identify available capabilities, and coordinate the engineering process.
> 
> ### /grill-me 
> Use this to challenge assumptions and identify missing requirements before implementation.
> 
> Ask focused questions when a decision genuinely requires user input.
> 
> Do not ask questions whose answers can be established by inspecting the codebase, database, existing documentation, or runtime.
> 
> Batch related questions into a concise decision report.
> 
> ### /web-design-guidelines 
> Use this to evaluate the interface against professional web design, accessibility, responsiveness, interaction, and usability standards.
> 
> ### /ui-taste 
> Use this to establish a distinctive visual direction and avoid generic AI-generated dashboard aesthetics.
> 
> ### /impeccable 
> Use this to critique and refine the complete design system, visual hierarchy, typography, spacing, components, and interface polish.
> 
> ### /emil-design-eng 
> Use this to strengthen frontend engineering decisions, component architecture, implementation quality, and design-to-code consistency.
> 
> If a skill is unavailable or a slash command does not execute, report that limitation and continue with the remaining available capabilities.
> 
> Never pretend that a skill was used when it was not.
> 
> ---
> 
> # 2. PROJECT CONTEXT AND AUTHORITATIVE REFERENCES
> 
> The product is SEACAST PRIGI.
> 
> Product category:
> Scientific Ocean Intelligence and Fisheries Decision Support Platform.
> 
> Operational region:
> WPPNRI 573, centered on PPN Prigi, East Java, Indonesia.
> 
> Target species:
> - Cakalang.
> - Madidihang.
> - Albakor.
> 
> The platform combines:
> - Satellite oceanographic information.
> - Habitat Suitability Index.
> - Species distribution modeling.
> - Dynamic Ocean Management.
> - Bycatch risk screening.
> - BMKG maritime safety information.
> - Fishing-ground analysis.
> - Historical fisheries landing data.
> - CPUE analysis.
> - Vessel operational information.
> 
> Read and use these authoritative project documents:
> 
> 1. PRD_SEACAST_PRIGI_v2_3_2.md
> 2. SEACAST_PRIGI_EXECUTIVE_SUMMARY.md
> 3. SEACAST_PRIGI_IMPLEMENTATION_ROADMAP.md
> 4. SEACAST PRIGI Database Executive Summary v2.3.2.
> 
> Reference responsibilities:
> 
> PRD:
> Scientific rules, formulas, thresholds, functional requirements, and product requirements.
> 
> Executive Summary:
> Product vision, architecture, model descriptions, data sources, and planned capabilities.
> 
> Implementation Roadmap:
> Technical implementation and existing development status.
> 
> Database Summary:
> PostgreSQL/PostGIS schema, table structure, relationships, indexes, and documented data availability.
> 
> If the documents conflict, report the conflict.
> 
> Do not silently resolve scientific or architectural inconsistencies.
> 
> ---
> 
> # 3. CREATIVE DESIGN DIRECTION
> 
> You are given creative freedom to redesign the interface.
> 
> The approved product character remains:
> 
> SCIENTIFIC + OCEAN + PROFESSIONAL + DATA-DRIVEN.
> 
> The design approach is HYBRID:
> 
> PUBLIC WEBSITE:
> - Light theme.
> - Editorial scientific design.
> - Strong typography.
> - Spacious layouts.
> - Professional research-platform identity.
> - Visual storytelling.
> - Clear information hierarchy.
> 
> OPERATIONAL DASHBOARD:
> - Dark theme.
> - Geospatial intelligence workspace.
> - Information-rich but highly readable.
> - Precise scientific visualization.
> - Operational decision-support interface.
> 
> Use the Deep Ocean palette as the initial brand foundation:
> 
> - Deep Navy: #071B2B
> - Ocean Blue: #0D2B3E
> - Marine: #16445A
> - Aqua Cyan: #13B8C8
> - Seafoam: #55D6BE
> - Mist White: #E7F0F5
> 
> You may refine the palette, shades, contrast, and semantic colours if the design evaluation demonstrates a better solution.
> 
> Typography may use Inter, IBM Plex Mono, or another justified professional combination.
> 
> Avoid:
> - Generic SaaS templates.
> - Generic admin dashboard layouts.
> - Excessive rounded cards.
> - Excessive gradients.
> - Excessive glassmorphism.
> - Unnecessary decorative icons.
> - Oversized KPI cards without meaningful data.
> - Randomly arranged panels.
> - Excessive empty space.
> - Text-heavy interfaces.
> - Repetitive cards that add no analytical value.
> - Animations that interfere with scientific work.
> 
> Every visual element must serve a purpose.
> 
> The result should feel like a serious oceanographic intelligence platform developed for research institutions and operational fisheries stakeholders.
> 
> ---
> 
> # 4. COMPLETE INFORMATION ARCHITECTURE
> 
> This is a critical requirement.
> 
> The existing navigation must be restructured.
> 
> DO NOT place every public menu as a section on one long homepage.
> 
> DO NOT build one giant dashboard page containing every module.
> 
> EVERY PRIMARY MENU MUST HAVE ITS OWN DEDICATED PAGE AND ROUTE.
> 
> Each page must have:
> - Its own URL.
> - Its own page title.
> - Its own introduction.
> - Its own content hierarchy.
> - Its own relevant visualizations.
> - Its own interactions where applicable.
> - Appropriate navigation and breadcrumbs.
> 
> ## A. PUBLIC WEBSITE
> 
> Suggested routing architecture:
> 
> /
>  /about
>  /science
>  /science/methodology
>  /science/prediction-models
>  /science/dynamic-ocean-management
>  /ocean-data
>  /platform
>  /platform/features
>  /platform/data-sources
>  /documentation
>  /login
> 
> The homepage is an overview and entry point, NOT a container for all website content.
> 
> ### Homepage
> 
> Build a complete landing page with:
> 
> 1. Professional navigation.
> 2. Hero section.
> 3. Clear product proposition.
> 4. Scientific overview.
> 5. WPPNRI 573 study area.
> 6. Target species.
> 7. Oceanographic intelligence.
> 8. Prediction and modeling capabilities.
> 9. Dynamic Ocean Management.
> 10. Platform preview.
> 11. Scientific credibility and validation.
> 12. Call to action.
> 13. Professional footer.
> 
> ### About SEACAST
> 
> A dedicated page explaining:
> - Background.
> - Objectives.
> - Study area.
> - Research and operational context.
> - Intended users.
> - Expected contributions.
> 
> ### Scientific Framework
> 
> A dedicated scientific explanation of:
> - Oceanographic variables.
> - Species distribution modeling.
> - Habitat suitability.
> - Ensemble modeling.
> - Dynamic Ocean Management.
> - Bycatch screening.
> - Fisheries decision support.
> 
> ### Prediction Models
> 
> A dedicated page for:
> - Cakalang model.
> - Madidihang model.
> - Albakor model.
> - MaxEnt.
> - Random Forest.
> - GLM.
> - Model evaluation.
> - AUC.
> - Model limitations.
> - Validation methodology.
> 
> Do not invent model metrics or model configurations.
> 
> ### Oceanographic Data
> 
> A dedicated page explaining:
> - SST.
> - Chlorophyll-a.
> - Ocean currents.
> - Wind.
> - Wave conditions.
> - Data providers.
> - Temporal coverage.
> - Spatial resolution.
> - Update frequency.
> - Data quality and limitations.
> 
> ### Documentation
> 
> Provide organized documentation for:
> - Platform usage.
> - Scientific methodology.
> - Data interpretation.
> - Model limitations.
> - Operational definitions.
> 
> ---
> 
> # 5. AUTHENTICATED DASHBOARD — DEDICATED MODULE PAGES
> 
> The dashboard must be an actual analytical workspace.
> 
> Every module must have its own dedicated route.
> 
> Suggested architecture:
> 
> /dashboard
> /dashboard/dpi-radar
> /dashboard/oceanographic-explorer
> /dashboard/time-machine
> /dashboard/species-models
> /dashboard/dom-management
> /dashboard/bycatch-safety
> /dashboard/what-if-simulator
> /dashboard/cpue-analysis
> /dashboard/data-monitoring
> /dashboard/system-status
> 
> Create an overview page, but do not put all module content inside it.
> 
> ## A. Dashboard Overview
> 
> The overview should answer:
> 
> - What is the latest prediction status?
> - When was the data last updated?
> - Which target species has the highest suitability?
> - How many hotspots are identified?
> - How are DOM zones distributed?
> - What is the current bycatch risk distribution?
> - What is the maritime safety status?
> - Are the database, models, and external APIs working?
> 
> Provide meaningful information rather than decorative KPI cards.
> 
> Each KPI must have:
> - Actual data.
> - Unit.
> - Source.
> - Reference date.
> - Clear interpretation.
> 
> When information is unavailable, explicitly show its unavailable status.
> 
> ## B. Daily DPI Radar
> 
> A dedicated geospatial workspace.
> 
> Include:
> - Large interactive map.
> - Species selection.
> - HSI visualization.
> - Fishing hotspot detection.
> - Grid selection.
> - Spatial detail panel.
> - DOM overlays.
> - Bycatch screening.
> - Oceanographic overlays.
> - Vessel capacity filtering.
> - Distance and direction information.
> - Data timestamp.
> - Map legends.
> 
> The map should occupy the main working area.
> 
> Do not overcrowd it with unrelated cards.
> 
> ## C. Oceanographic Explorer
> 
> A dedicated oceanographic analysis interface.
> 
> Include:
> - SST.
> - Chlorophyll-a.
> - Current velocity.
> - Wind speed.
> - Wave height where actual data is available.
> - Spatial distribution.
> - Temporal selection.
> - Layer controls.
> - Scientific legends.
> - Units.
> - Data sources.
> - Date and timestamp.
> - Selected-cell information.
> 
> Each parameter must have an appropriate visualization.
> 
> ## D. Time Machine
> 
> A dedicated historical exploration page.
> 
> Include:
> - Year selector.
> - Month selector.
> - Timeline.
> - Play/pause controls.
> - Historical spatial maps.
> - Species comparison.
> - Historical oceanographic variables.
> - Temporal comparison.
> 
> IMPORTANT:
> 
> Validate actual date coverage first.
> 
> Do not claim that 2015–2025 is fully available unless the underlying data proves it.
> 
> ## E. Multi-Species Models
> 
> A dedicated model analysis page.
> 
> Include:
> - Cakalang.
> - Madidihang.
> - Albakor.
> - HSI maps.
> - Species comparison.
> - Model performance.
> - Model metadata.
> - Prediction date.
> - Model version.
> - Validation status.
> - Model limitations.
> 
> Separate model predictions from observed fisheries data.
> 
> ## F. Dynamic Ocean Management
> 
> A dedicated DOM analysis page.
> 
> Include:
> - Z1.
> - Z2.
> - Z3.
> - Z4.
> - Z5.
> - GEN.
> - Spatial distribution.
> - Zone statistics.
> - Zone-specific scientific interpretation.
> - Classification criteria.
> - Interactive spatial selection.
> 
> Preserve the exact PRD classification rules.
> 
> ## G. Bycatch & Safety
> 
> A dedicated risk and safety page.
> 
> Include:
> - Green/Yellow/Red traffic light.
> - Spatial risk distribution.
> - Bycatch criteria.
> - BMKG wave information.
> - Safety advisory.
> - Data timestamp.
> - Vessel-specific operational context where supported.
> 
> Do not display a false safety status if BMKG data is unavailable.
> 
> ## H. What-if Simulator
> 
> A dedicated operational simulation page.
> 
> Include:
> - Vessel category.
> - Vessel capacity.
> - Selected target location.
> - Distance from port.
> - Estimated travel time.
> - Estimated fuel consumption.
> - Target species.
> - Suitability information.
> - DOM and bycatch context.
> - Simulation results.
> 
> Preserve the existing documented scientific and operational formulas.
> 
> ## I. CPUE Analysis
> 
> A dedicated fisheries data analysis page.
> 
> Include:
> - Monthly landings.
> - Annual landings.
> - Target species comparisons.
> - Fishing trips.
> - CPUE proxy.
> - Oceanographic comparison.
> - Historical trends.
> - Data coverage.
> - Statistical interpretation.
> 
> Clearly distinguish observed landing records from modeled predictions.
> 
> ## J. Data Monitoring
> 
> A dedicated data quality page.
> 
> Include:
> - Database status.
> - Table availability.
> - Record counts.
> - Data completeness.
> - Missing data.
> - Latest available dates.
> - Historical coverage.
> - Data source status.
> - API health.
> 
> ## K. System Status
> 
> A dedicated technical monitoring page.
> 
> Include:
> - PostgreSQL status.
> - PostGIS status.
> - API status.
> - BMKG connection status.
> - Model service status.
> - Last successful update.
> - Last error.
> - Service availability.
> 
> Never expose credentials, private endpoints, or internal secrets to unauthorized users.
> 
> ---
> 
> # 6. DATABASE AND BACKEND REENGINEERING
> 
> Existing technology context:
> 
> - Next.js.
> - React.
> - TypeScript.
> - Tailwind CSS.
> - Node.js.
> - PostgreSQL 17.11.
> - PostGIS 3.6.2.
> - MapLibre.
> - Python-based scientific modeling.
> 
> Documented core database tables:
> 
> 1. canonical_grids.
> 2. daily_predictions.
> 3. grid_monthly_predictions.
> 4. prigi_port_landings.
> 5. prigi_fleet_by_gt.
> 
> Documented counts:
> 
> - canonical_grids: 8,129.
> - daily_predictions: 8,129.
> - grid_monthly_predictions: 97,548.
> - prigi_port_landings: 132.
> - prigi_fleet_by_gt: 3.
> 
> These counts are documented values, not assumed current runtime values.
> 
> Inspect the actual database.
> 
> Revalidate:
> - Schema.
> - Columns.
> - Primary and foreign keys.
> - Geometry types.
> - SRID.
> - Indexes.
> - Actual row counts.
> - Date coverage.
> - Null records.
> - Duplicates.
> - Spatial coverage.
> - Data relationships.
> 
> Investigate the discrepancy between the documented 97,548 monthly records and the broader 132-month historical dataset.
> 
> Investigate the reported total row count discrepancy.
> 
> Do not alter existing data to force consistency.
> 
> ## Backend requirements
> 
> Establish a reliable architecture:
> 
> Frontend
> → API
> → Service Layer
> → Repository/Data Access Layer
> → PostgreSQL/PostGIS.
> 
> Keep:
> - Database access.
> - Scientific calculations.
> - Model inference.
> - API response formatting.
> - UI rendering.
> 
> as separate responsibilities.
> 
> Use parameterized queries.
> 
> Use typed API responses.
> 
> Implement pagination and spatial filtering when needed.
> 
> Use existing indexes appropriately.
> 
> Do not create duplicate tables, APIs, or business logic without inspecting the existing implementation.
> 
> Do not change database schema without approval.
> 
> ---
> 
> # 7. SCIENTIFIC MODEL AND ANALYSIS VALIDATION
> 
> THIS IS A HIGH-PRIORITY REQUIREMENT.
> 
> Do not treat the existing model outputs as automatically correct.
> 
> Perform an actual technical and scientific audit.
> 
> Inspect:
> - Model files.
> - Model configuration.
> - Input variables.
> - Feature engineering.
> - Preprocessing.
> - Prediction pipeline.
> - Output files.
> - Inference scripts.
> - Model versions.
> - Training metadata.
> - Validation reports.
> - Spatial outputs.
> - Database ingestion.
> 
> Validate the three species models independently.
> 
> ### Cakalang
> Verify the model, features, prediction outputs, spatial coverage, and documented AUC.
> 
> ### Madidihang
> Verify the model, features, prediction outputs, spatial coverage, and documented AUC.
> 
> ### Albakor
> Verify the model, features, prediction outputs, spatial coverage, and documented AUC.
> 
> PRD reference AUC:
> 
> - Cakalang: 0.7552.
> - Madidihang: 0.7019.
> - Albakor: 0.6779.
> 
> These are reference metrics, not permission to claim current model performance without checking the underlying evaluation results.
> 
> ## Ensemble model validation
> 
> The Executive Summary describes:
> 
> - MaxEnt: 40%.
> - Random Forest: 35%.
> - GLM: 25%.
> 
> Verify whether these weights are actually used by the inference pipeline.
> 
> Do not assume that documented weights are implemented.
> 
> ## Required validation
> 
> Check:
> 
> 1. Model input consistency.
> 2. Feature units.
> 3. Missing values.
> 4. Feature scaling.
> 5. Prediction ranges.
> 6. Spatial alignment.
> 7. Coordinate reference systems.
> 8. Grid-cell matching.
> 9. Output completeness.
> 10. Model version consistency.
> 11. Validation metrics.
> 12. Reproducibility.
> 
> Identify whether prediction results match the actual model output files.
> 
> Do not fabricate new model performance values.
> 
> ---
> 
> # 8. SPATIAL ANALYSIS REVALIDATION
> 
> Recheck the existing spatial analysis results.
> 
> This includes:
> 
> - Canonical grid construction.
> - Spatial coverage of WPPNRI 573.
> - Grid geometry.
> - Cell centroid.
> - Depth.
> - Distance to port.
> - Continental shelf/slope classification.
> - Spatial intersection.
> - Spatial joins.
> - DOM classification.
> - Hotspot distribution.
> - Bycatch spatial classification.
> - Species HSI distribution.
> 
> Verify that the spatial analysis results are consistent with the actual spatial source data.
> 
> Check:
> - Geometry validity.
> - Geometry overlap.
> - Missing geometries.
> - CRS consistency.
> - Distance calculation methods.
> - Spatial join correctness.
> - Polygon and grid alignment.
> - Boundary conditions.
> - Duplicate spatial assignments.
> 
> Validate the results using appropriate PostGIS queries and GIS analysis methods.
> 
> Compare:
> - Original spatial analysis outputs.
> - Current database results.
> - Current application visualization.
> 
> Any mismatch must be documented.
> 
> Do not silently regenerate or overwrite spatial outputs.
> 
> Do not change scientific thresholds without approval.
> 
> ---
> 
> # 9. MAP RELIABILITY — ZERO SILENT FAILURES
> 
> The map is a critical operational feature.
> 
> The map must be fully functional and must not contain unresolved errors disguised as a finished interface.
> 
> Inspect:
> - MapLibre configuration.
> - Basemap provider.
> - API keys.
> - Token requirements.
> - Tile endpoints.
> - Style JSON.
> - GeoJSON sources.
> - Raster sources.
> - Vector tiles.
> - Layer configuration.
> - Browser console.
> - Network errors.
> - CORS.
> - Authentication.
> - API authorization.
> - Spatial query responses.
> 
> The current interface previously displayed "API KEY REQUIRED" watermarks.
> 
> This issue must be properly investigated and resolved.
> 
> ## Mandatory behavior
> 
> If a map provider requires:
> - API key.
> - Token.
> - Account registration.
> - Authentication.
> - Subscription.
> - External service permission.
> 
> Do NOT hide the error.
> 
> Do NOT create a fake basemap.
> 
> Do NOT silently switch to a different provider.
> 
> Do NOT show fabricated spatial layers.
> 
> Instead:
> 
> 1. Identify the provider.
> 2. Identify the exact missing credential or authorization.
> 3. Explain why it is required.
> 4. Identify the environment variable name needed.
> 5. Tell the user what account or configuration is required.
> 6. Mark the map integration as BLOCKED.
> 7. Continue development on components that do not depend on that missing configuration.
> 
> Ask the user to provide or configure the required authentication through a secure environment configuration process.
> 
> Never ask the user to paste secrets into ordinary chat messages.
> 
> Use a reliable alternative provider only when it is technically and legally appropriate, and explain the change before implementing it.
> 
> ## Map quality requirements
> 
> - No broken tiles.
> - No repeated API key watermarks.
> - No invisible layer failures.
> - No misleading empty map.
> - No fabricated hotspot points.
> - No fake legends.
> - No incorrect coordinate systems.
> - No unhandled loading states.
> - No silent network failures.
> 
> Every layer must have:
> - Source.
> - Status.
> - Timestamp where applicable.
> - Legend.
> - Units where applicable.
> - Error handling.
> 
> ---
> 
> # 10. BMKG API AUTHENTICATION AND DATA VALIDATION
> 
> Audit the complete BMKG integration.
> 
> Do not assume that the API is currently authenticated or functioning.
> 
> Inspect:
> 
> - Actual API endpoint.
> - Authentication mechanism.
> - Required credentials.
> - Token expiration.
> - Request headers.
> - API response format.
> - HTTP status codes.
> - Rate limits.
> - CORS requirements.
> - Data timestamp.
> - Update frequency.
> - Missing values.
> - Error handling.
> - Data transformation.
> - Database ingestion.
> - Application consumption.
> 
> Verify that wave information displayed in the application actually originates from the intended BMKG source.
> 
> Distinguish:
> - Successful authentication.
> - Successful API request.
> - Valid data response.
> - Successfully stored data.
> - Data successfully displayed.
> 
> These are different states.
> 
> If authentication is missing or expired:
> 
> - Report the exact requirement.
> - Identify the required environment variable names.
> - Explain the authentication procedure.
> - Ask the user to configure credentials securely.
> - Mark BMKG integration as BLOCKED.
> 
> Do not use fabricated wave values as a fallback.
> 
> Do not claim BMKG integration is working based solely on a successful HTTP connection.
> 
> ---
> 
> # 11. INTERACTION AND DATA VISUALIZATION STANDARDS
> 
> Every interactive component must perform its advertised function.
> 
> Examples:
> 
> - Filters must actually filter data.
> - Species selectors must change the selected species.
> - Map layer controls must change actual map layers.
> - Timeline controls must change the displayed historical period.
> - Chart selections must update the displayed analysis.
> - Spatial selection must retrieve the correct grid information.
> - Simulation controls must execute the actual simulation logic.
> - Export buttons must produce valid exports.
> 
> Avoid decorative or nonfunctional controls.
> 
> For every chart, show:
> - Title.
> - Variable.
> - Units.
> - Data period.
> - Source.
> - Legend.
> - Interpretation where appropriate.
> 
> For every map, show:
> - Spatial reference.
> - Legend.
> - Layer status.
> - Source.
> - Data timestamp.
> 
> When data is unavailable, clearly explain why.
> 
> ---
> 
> # 12. AUTHENTICATION AND ACCESS CONTROL
> 
> Public pages do not require login.
> 
> Operational dashboard pages require authentication.
> 
> External services may require separate authentication.
> 
> Implement proper authentication boundaries.
> 
> Requirements:
> - Server-side route protection.
> - API authorization.
> - Secure sessions.
> - Role-based access where justified.
> - Secure cookie configuration.
> - Protected credentials.
> - Input validation.
> - Rate limiting where appropriate.
> 
> Do not implement a fake login.
> 
> Do not bypass an external provider's authentication.
> 
> When a required credential is unavailable, clearly request user action.
> 
> Create a credential and integration checklist.
> 
> ---
> 
> # 13. VISUAL QUALITY ACCEPTANCE CRITERIA
> 
> The final application must meet these expectations:
> 
> PUBLIC WEBSITE:
> - Looks like a professional scientific technology platform.
> - Has a coherent visual identity.
> - Each main menu opens its own page.
> - Contains substantive and well-organized information.
> - Uses meaningful visualizations.
> - Is responsive and accessible.
> 
> DASHBOARD:
> - Looks like a real operational intelligence workspace.
> - Each module has a dedicated route.
> - Has clear navigation.
> - Provides concrete scientific and operational information.
> - Uses appropriate charts and spatial visualizations.
> - Avoids meaningless KPI cards.
> - Has coherent interaction patterns.
> - Has clear data status.
> 
> MAP:
> - No unresolved errors presented as successful.
> - No fake spatial data.
> - No hidden API authentication problems.
> - Accurate legends and layer states.
> 
> SCIENTIFIC SYSTEM:
> - Model outputs are verified.
> - Spatial analysis is rechecked.
> - Database relationships are validated.
> - Scientific rules are preserved.
> - Data provenance is clear.
> 
> ---
> 
> # 14. DEVELOPMENT STRATEGY
> 
> This is a major redevelopment.
> 
> Do not attempt to rewrite everything in one uncontrolled operation.
> 
> Use the following sequence.
> 
> ## PHASE 0 — GRILL ME & DISCOVERY
> 
> Invoke /using-superpowers and /grill-me.
> 
> Read the four project reference documents.
> 
> Inspect the complete source code, database, model files, APIs, and map configuration.
> 
> Use Impeccable and the other design skills to evaluate the current product.
> 
> Deliver:
> - Requirement clarification report.
> - Product architecture proposal.
> - Public website sitemap.
> - Dashboard sitemap.
> - Database audit.
> - Model audit.
> - Spatial analysis audit.
> - BMKG integration audit.
> - Map authentication checklist.
> - Technical risks.
> - Prioritized redevelopment plan.
> 
> Ask only questions that cannot be answered through inspection.
> 
> STOP before modifying source files and present the plan for approval.
> 
> ## PHASE 1 — DESIGN EXPLORATION
> 
> Invoke:
> - /web-design-guidelines
> - /ui-taste
> - /impeccable
> - /emil-design-eng
> 
> Establish:
> - Complete visual identity.
> - Design tokens.
> - Typography.
> - Colour system.
> - Navigation.
> - Page templates.
> - Dashboard layout.
> - Component system.
> - Responsive behavior.
> 
> Develop and review the visual architecture before implementing all modules.
> 
> ## PHASE 2 — SYSTEM FOUNDATION
> 
> Rebuild or refactor the application foundation as justified by the audit.
> 
> Implement:
> - Routing architecture.
> - Shared layouts.
> - Public/dashboard separation.
> - Design system.
> - Server-side database access.
> - API service layer.
> - Authentication.
> - Error handling.
> - Logging.
> - Environment configuration.
> 
> Preserve validated scientific logic.
> 
> ## PHASE 3 — PUBLIC WEBSITE
> 
> Implement each public page as a separate route.
> 
> Complete content and responsive design.
> 
> ## PHASE 4 — DASHBOARD FOUNDATION
> 
> Implement:
> - Dashboard navigation.
> - Dedicated page routes.
> - Authentication.
> - Shared analytical layouts.
> - Data loading states.
> - Error states.
> - Page-specific interaction patterns.
> 
> ## PHASE 5 — SCIENTIFIC AND SPATIAL MODULES
> 
> Implement each dashboard module individually.
> 
> Integrate actual data.
> 
> Verify each output against the underlying source.
> 
> ## PHASE 6 — MODEL, SPATIAL AND BMKG VALIDATION
> 
> Complete model validation.
> 
> Complete spatial analysis validation.
> 
> Complete BMKG authentication and integration validation.
> 
> Resolve or explicitly document blocked integrations.
> 
> ## PHASE 7 — FINAL QUALITY ASSURANCE
> 
> Run:
> - Production build.
> - Type checking.
> - Linting.
> - API tests.
> - Database tests.
> - Authentication tests.
> - Spatial validation tests.
> - Model output checks.
> - Browser interaction tests.
> - Responsive tests.
> - Accessibility checks.
> - Performance tests.
> 
> Use screenshots and browser inspection to evaluate the actual final interface.
> 
> Do not approve a page based on code appearance alone.
> 
> ---
> 
> # 15. NON-NEGOTIABLE RULES
> 
> 1. Do not preserve a bad design simply because it already exists.
> 2. Do not put every menu in one homepage section.
> 3. Do not put every dashboard module in one page.
> 4. Every primary menu must have a dedicated route.
> 5. Do not create superficial dashboards.
> 6. Do not fabricate scientific data.
> 7. Do not fabricate model results.
> 8. Do not fabricate map layers.
> 9. Do not hide API errors.
> 10. Do not bypass authentication.
> 11. Do not hardcode secrets.
> 12. Do not alter scientific thresholds without approval.
> 13. Do not overwrite source datasets without approval.
> 14. Do not claim that an untested integration works.
> 15. Do not mark incomplete modules as completed.
> 16. Do not install unnecessary dependencies.
> 17. Do not remove existing functionality without impact analysis.
> 18. Do not sacrifice scientific integrity for visual appearance.
> 
> You have creative freedom over product design and engineering implementation, but not over scientific facts or data provenance.
> 
> ---
> 
> # 16. FINAL REPORTING FORMAT
> 
> Communicate in Bahasa Indonesia.
> 
> Every major phase must produce a report containing:
> 
> 1. What was inspected.
> 2. What was changed.
> 3. Files created.
> 4. Files modified.
> 5. Files removed, if any, with approval.
> 6. Architecture decisions.
> 7. Design decisions.
> 8. Database impact.
> 9. API impact.
> 10. Scientific validation results.
> 11. Map integration status.
> 12. BMKG authentication status.
> 13. Test results.
> 14. Known limitations.
> 15. Required user actions.
> 16. Next recommended step.
> 
> Use these status labels:
> 
> - VERIFIED: tested and confirmed.
> - IMPLEMENTED: code exists but may need additional validation.
> - PARTIAL: only partially functional.
> - BLOCKED: requires user credentials, external access, or unresolved dependency.
> - FAILED: tested and failed.
> - NOT VERIFIED: insufficient evidence.
> 
> Do not confuse implemented with verified.
> 
> ---
> 
> # 17. START NOW
> 
> Begin with PHASE 0.
> 
> First invoke the required skills.
> 
> Then inspect the complete SEACAST PRIGI project.
> 
> Do not use the previous UI as the target design.
> 
> Do not begin coding immediately.
> 
> Understand the existing system, challenge its assumptions, validate its scientific and technical foundation, and propose a complete redevelopment strategy.
> 
> Your mission is to transform SEACAST PRIGI into a coherent, professional, scientifically reliable, and genuinely usable ocean intelligence platform.
> 
> The final product must be substantially better in both appearance and functionality.
> 
> Start the discovery and audit process now.

#### Prompt #105 — `2026-11-04 12:45:46 WIB` (Step `7361`, Baris Log `7363`)

![Bukti Screenshot Prompt #105](prompt_screenshots/prompt_105.png)

> # SEACAST PRIGI V3 — PHASE 1
> # DESIGN SYSTEM & VISUAL ARCHITECTURE
> 
> Phase 0 has been completed. Use the approved Phase 0 audit as the primary technical baseline.
> 
> Your next task is to establish a completely new visual identity and interface architecture for SEACAST PRIGI.
> 
> This is not a minor redesign.
> 
> The existing UI has failed to meet the expected quality. Do not preserve its layout, visual hierarchy, or interaction patterns merely because they already exist.
> 
> ## 1. REQUIRED SKILLS
> 
> Invoke and apply:
> 
> - /using-superpowers
> - /web-design-guidelines
> - /ui-taste
> - /impeccable
> - /emil-design-eng
> 
> Use /grill-me only when an important design or product decision cannot be resolved through existing requirements and inspection.
> 
> Actually execute available skills. Do not merely mention them.
> 
> ## 2. DESIGN OBJECTIVE
> 
> Create a distinctive visual system for a professional scientific ocean intelligence platform.
> 
> The design must communicate:
> 
> - Scientific credibility.
> - Oceanographic intelligence.
> - Geospatial analysis.
> - Research quality.
> - Operational decision support.
> - Technical precision.
> 
> Avoid generic SaaS and generic admin dashboard aesthetics.
> 
> You have creative freedom to improve the existing design direction.
> 
> Retain the Deep Ocean identity as a brand foundation, but refine its palette, typography, contrast, spacing, and visual language where necessary.
> 
> ## 3. TWO DISTINCT DESIGN EXPERIENCES
> 
> ### A. PUBLIC WEBSITE
> 
> Create a light editorial scientific design.
> 
> Requirements:
> 
> - Distinctive homepage.
> - Professional navigation.
> - Dedicated page layouts.
> - Strong typographic hierarchy.
> - Scientific illustrations and data visualization.
> - Appropriate photography.
> - Clear information hierarchy.
> - Responsive layouts.
> - Professional footer.
> 
> Every primary menu must have its own URL and page.
> 
> Do not use a single-page section-based navigation structure.
> 
> ### B. OPERATIONAL DASHBOARD
> 
> Create a dark geospatial intelligence workspace.
> 
> Requirements:
> 
> - Dedicated dashboard shell.
> - Independent sidebar navigation.
> - Top operational status bar.
> - Breadcrumbs.
> - Context-aware page titles.
> - Large working area.
> - Data-rich but readable visualizations.
> - Contextual information panels.
> - Consistent filter and interaction patterns.
> - Responsive behavior.
> 
> Every analytical module must have its own dedicated page.
> 
> Do not put all analytical content into a single dashboard.
> 
> ## 4. CREATE A COMPLETE DESIGN SYSTEM
> 
> Define:
> 
> - Brand colours.
> - Semantic colours.
> - Typography scale.
> - Spacing scale.
> - Grid system.
> - Border and radius system.
> - Shadows.
> - Surface hierarchy.
> - Button variants.
> - Input variants.
> - Navigation patterns.
> - Cards.
> - Tables.
> - Charts.
> - Map controls.
> - Legends.
> - Tooltips.
> - Modals.
> - Notifications.
> - Loading states.
> - Empty states.
> - Error states.
> 
> Create shared reusable components.
> 
> Define clear rules for when to use cards, tables, maps, charts, and full-width analytical panels.
> 
> Do not turn every piece of information into a card.
> 
> ## 5. PAGE ARCHITECTURE
> 
> Use the Phase 0 sitemap as the required information architecture.
> 
> Public routes and dashboard routes must remain independent.
> 
> Each page needs its own visual composition based on its actual purpose.
> 
> Do not duplicate one generic template across every route.
> 
> Design individual templates for:
> 
> - Homepage.
> - Scientific methodology.
> - Prediction models.
> - Oceanographic data.
> - Documentation.
> - Dashboard overview.
> - DPI Radar.
> - Oceanographic Explorer.
> - Time Machine.
> - Species Models.
> - DOM Management.
> - Bycatch & Safety.
> - What-if Simulator.
> - CPUE Analysis.
> - Data Monitoring.
> - System Status.
> 
> ## 6. SCIENTIFIC VISUALIZATION STANDARDS
> 
> Establish visual conventions for:
> 
> - HSI.
> - SST.
> - Chlorophyll-a.
> - Ocean currents.
> - Wind.
> - Wave height.
> - DOM zones.
> - Bycatch traffic lights.
> - Species comparisons.
> - Model evaluation.
> - CPUE.
> - Historical trends.
> 
> All scientific visualizations must communicate units, legends, source, date, and data availability.
> 
> Do not create illustrative values that could be mistaken for actual observations.
> 
> ## 7. MAP INTERFACE
> 
> Use the existing MapLibre implementation and the verified CartoCDN Dark Matter basemap as the starting point.
> 
> Redesign:
> 
> - Map workspace.
> - Layer selector.
> - Legend.
> - Grid inspector.
> - Spatial detail panel.
> - Map toolbar.
> - Filter placement.
> - Loading and error states.
> 
> Do not replace the map provider without justification.
> 
> Do not hide missing authentication or API errors.
> 
> ## 8. IMPLEMENTATION SCOPE
> 
> For this phase:
> 
> 1. Establish design tokens.
> 2. Create typography and colour systems.
> 3. Establish public and dashboard shells.
> 4. Create navigation architecture.
> 5. Create reusable components.
> 6. Create page layout prototypes.
> 7. Establish responsive behavior.
> 8. Review all prototypes using the required design skills.
> 
> Do not yet implement all scientific APIs or migrate historical datasets.
> 
> Do not modify scientific formulas, model files, database schema, or BMKG integration.
> 
> Preserve existing functional code.
> 
> ## 9. VISUAL REVIEW
> 
> Use browser inspection and screenshots.
> 
> Evaluate the actual rendered interface.
> 
> Review:
> - Desktop.
> - Tablet.
> - Mobile.
> - Typography.
> - Spacing.
> - Contrast.
> - Visual hierarchy.
> - Navigation.
> - Component consistency.
> - Interaction quality.
> 
> Do not approve a design based only on source code.
> 
> ## 10. DELIVERABLES
> 
> Submit:
> 
> 1. Complete visual design direction.
> 2. Brand and colour system.
> 3. Typography system.
> 4. Design tokens.
> 5. Public website shell.
> 6. Dashboard shell.
> 7. Navigation architecture.
> 8. Component library.
> 9. Page layout prototypes.
> 10. Responsive design review.
> 11. Accessibility review.
> 12. Screenshot-based design critique.
> 13. List of modified files.
> 14. Remaining design decisions.
> 
> ## 11. STOP CONDITION
> 
> Do not proceed to full dashboard module implementation.
> 
> Complete the design system and shared interface foundation first.
> 
> Present the result for review.
> 
> Only proceed to Phase 2 after explicit approval.
> 
> The objective is not to make the application merely look modern.
> 
> The objective is to create a coherent, distinctive, professional scientific product that is genuinely pleasant and effective to use.

#### Prompt #106 — `2026-11-04 13:15:12 WIB` (Step `7483`, Baris Log `7485`)

![Bukti Screenshot Prompt #106](prompt_screenshots/prompt_106.png)

> Lakukan PHASE 1 VERIFICATION untuk SEACAST PRIGI V3 berdasarkan laporan implementasi yang telah dibuat.
> 
> Fokus pemeriksaan:
> 
> 1. Verifikasi seluruh route yang benar-benar tersedia. Jelaskan perbedaan klaim 27 route dengan sitemap yang tercantum dalam laporan.
> 2. Pastikan halaman `/design-system` benar-benar interaktif.
> 3. Periksa seluruh 16 komponen UI, bukan hanya keberadaan file-nya.
> 4. Uji navigasi public website dan dashboard.
> 5. Uji responsive layout pada desktop, tablet, dan mobile.
> 6. Verifikasi ulang rasio kontras WCAG dan ukuran font minimum.
> 7. Periksa apakah indikator Live, telemetri, hotspot, dan status sistem menggunakan data aktual atau dummy.
> 8. Bandingkan seluruh nama, definisi, ambang batas, dan prioritas zona DOM dengan PRD SEACAST PRIGI V2.3.2. Jangan mengubah formula atau klasifikasi ilmiah.
> 9. Pastikan tidak ada perubahan pada model SDM, formula HSI, database schema, dan konfigurasi BMKG.
> 
> Berikan hasil dalam tabel dengan status PASS, PARTIAL, FAIL, atau NOT VERIFIED. Sertakan bukti file, route, dan hasil pengujian.
> 
> Ambil screenshot aktual halaman Design System, Homepage, Dashboard, dan DPI Radar.
> 
> Jangan mulai Phase 2. Jangan melakukan perubahan kode kecuali diperlukan untuk memperbaiki masalah kritis; laporkan temuan dan rekomendasinya terlebih dahulu.

#### Prompt #107 — `2026-11-04 13:29:31 WIB` (Step `7579`, Baris Log `7581`)

![Bukti Screenshot Prompt #107](prompt_screenshots/prompt_107.png)

> Berdasarkan hasil PHASE 1 VERIFICATION REPORT, lakukan FINAL CLEANUP PHASE 1 SEACAST PRIGI V3.
> 
> Status evaluasi pengguna: PASS WITH RECOMMENDATIONS. Phase 1 telah disetujui secara bersyarat, tetapi dua rekomendasi auditor harus diselesaikan sebelum Phase 2 dimulai.
> 
> **A. WAJIB DISELESAIKAN**
> 
> 1. FONT FLOOR CLEANUP
>    - Cari seluruh penggunaan `text-[10px]`, `text-[11px]`, dan ukuran font di bawah 12px.
>    - Naikkan menjadi minimal 12px.
>    - Pertahankan hierarki tipografi dan keterbacaan.
>    - Jangan mengubah ukuran ikon secara otomatis jika tidak relevan.
> 
> 2. DYNAMIC KPI DASHBOARD
>    - Hilangkan hardcoded snapshot pada empat KPI halaman `/dashboard`.
>    - Hubungkan masing-masing KPI ke sumber data aktual yang sesuai.
>    - Gunakan `/api/predictions` untuk metrik yang memang tersedia di endpoint tersebut.
>    - Jangan mengambil data gelombang dari endpoint prediksi HSI jika variabel gelombang tidak tersedia.
>    - Tambahkan loading, error, empty state, timestamp pembaruan, dan identitas sumber data.
>    - Jangan menampilkan angka dummy sebagai data aktual.
> 
> **B. VALIDASI TAMBAHAN**
> 
> 1. Pastikan Time Machine tidak mengklaim memiliki 11 tahun prediksi spasial jika data grid historis yang tersedia baru tahun 2025.
> 2. Audit metodologi CPUE. Jika data fishing effort tidak tersedia, beri label proksi atau indikator produktivitas dan jelaskan keterbatasannya.
> 3. Evaluasi payload API predictions dan grid. Terapkan optimasi yang aman seperti kompresi, caching, dan pembatasan properti data yang dikirim jika tidak mengubah hasil ilmiah.
> 4. Pastikan status BMKG tetap transparan sebagai fallback terkalibrasi, bukan live API.
> 
> **C. BATASAN MUTLAK**
> 
> - Jangan mengubah formula HSI.
> - Jangan mengubah model SDM, bobot ensemble, atau hasil evaluasi model.
> - Jangan mengubah definisi dan ambang batas DOM dalam PRD v2.3.2.
> - Jangan mengubah database schema.
> - Jangan mengubah konfigurasi integrasi BMKG.
> - Jangan menghapus fitur atau halaman yang sudah lolos verifikasi.
> - Pertahankan baseline kode sebelum cleanup agar perubahan dapat ditelusuri.
> 
> **D. LAPORAN PENUTUP**
> 
> Buat `PHASE_1_FINAL_SIGN_OFF.md` yang berisi:
> - Daftar perubahan aktual.
> - Daftar file yang dimodifikasi.
> - Hasil pencarian font di bawah 12px.
> - Bukti KPI sudah menggunakan sumber data dinamis.
> - Pengujian seluruh KPI dan status loading/error.
> - Hasil npm run build.
> - Regression test.
> - Daftar temuan yang sengaja ditunda ke Phase 2.
> 
> Jangan mulai implementasi Phase 2 sebelum seluruh pekerjaan cleanup selesai dan hasilnya dilaporkan untuk persetujuan akhir.

#### Prompt #108 — `2026-11-04 13:42:47 WIB` (Step `7693`, Baris Log `7695`)

![Bukti Screenshot Prompt #108](prompt_screenshots/prompt_108.png)

> # REDESIGN TOTAL HOMEPAGE SEACAST PRIGI — ANTI AI SLOP
> 
> Bertindaklah sebagai Senior Creative Director, Principal Product Designer, dan Senior Frontend Engineer yang berpengalaman merancang platform scientific intelligence, geospatial analytics, dan oceanographic visualization.
> 
> Saya tidak puas dengan desain homepage SEACAST PRIGI saat ini. Hasilnya terlalu generik, terlihat seperti template AI-generated SaaS landing page, monoton, terlalu banyak ruang kosong, dan tidak memiliki karakter visual sebagai platform kecerdasan oseanografi.
> 
> **Tugas: lakukan redesign visual homepage secara menyeluruh. Jangan hanya melakukan cosmetic adjustment.**
> 
> ## 1. Creative Direction
> 
> Bangun identitas visual SEACAST PRIGI sebagai:
> 
> **SCIENTIFIC OCEAN INTELLIGENCE PLATFORM**
> 
> Gunakan perpaduan:
> - Scientific editorial design.
> - Premium geospatial intelligence interface.
> - Modern oceanographic visualization.
> - Asymmetric composition dan layered visual storytelling.
> - High-end data-driven product design.
> 
> Hindari tampilan template SaaS generik, komposisi hero yang terlalu standar, badge dekoratif berlebihan, gradient pastel tanpa tujuan, dan card soup.
> 
> ## 2. Transformasi Hero Section
> 
> Hero harus menjadi bagian paling kuat dari homepage.
> 
> Jangan lagi menggunakan komposisi headline besar di sebelah kiri dengan ruang kosong luas di sebelah kanan.
> 
> Buat komposisi yang lebih berani:
> - Gunakan visual utama berupa peta laut kawasan WPPNRI 573 dan perairan Prigi.
> - Tampilkan visual batimetri, kontur kedalaman, arus laut, atau layer oseanografi.
> - Integrasikan visualisasi spasial sebagai bagian dari layout, bukan gambar dekoratif yang ditempel.
> - Jika memungkinkan, gunakan MapLibre dengan data spasial yang sudah tersedia.
> - Tambahkan elemen data overlay seperti SST, Chl-a, koordinat, atau informasi zona prediksi yang memang tersedia.
> - Gunakan headline yang kuat, tetapi jangan sampai mendominasi seluruh halaman.
> - CTA harus terlihat jelas dan menyatu dengan komposisi.
> 
> Visual harus memberikan kesan bahwa pengunjung sedang melihat pintu masuk ke sebuah sistem ocean intelligence yang benar-benar bekerja.
> 
> ## 3. Buat Homepage Lebih Hidup
> 
> Tambahkan elemen visual dan interaksi yang relevan:
> - Animated ocean current atau particle-flow effect yang ringan.
> - Layer visualization untuk parameter oseanografi.
> - Hover interaction pada elemen data.
> - Subtle parallax atau depth effect jika relevan.
> - Transisi antarseksi yang halus.
> - Visualisasi data yang memiliki konteks geografis.
> 
> Jangan membuat animasi berlebihan. Prioritaskan performa, keterbacaan, dan kredibilitas ilmiah.
> 
> ## 4. Struktur Homepage
> 
> Susun ulang halaman menjadi pengalaman naratif yang jelas:
> 
> 1. **Hero — Ocean Intelligence**
>    Visualisasi laut sebagai focal point, headline, deskripsi singkat, dan CTA menuju dashboard.
> 
> 2. **Operational Snapshot**
>    Ringkasan indikator operasional yang berasal dari API/database aktual. Setiap indikator wajib memiliki sumber, timestamp, dan status data.
> 
> 3. **Oceanographic Intelligence**
>    Visualisasi SST, Chlorophyll-a, arus laut, dan parameter lingkungan lain yang benar-benar tersedia.
> 
> 4. **Species Prediction**
>    Tampilkan konteks prediksi Cakalang, Madidihang, dan Albakor dengan visualisasi yang relevan.
> 
> 5. **Dynamic Ocean Management**
>    Visualisasikan konsep pembagian zona dan rekomendasi wilayah penangkapan sesuai kriteria ilmiah yang telah diterapkan.
> 
> 6. **Scientific Framework**
>    Tampilkan alur integrasi data satelit, model Ensemble Machine Learning, HSI, dan analisis spasial.
> 
> 7. **Final CTA**
>    Arahkan pengguna menuju dashboard operasional dan dokumentasi ilmiah.
> 
> Urutan dan jumlah section boleh disesuaikan jika menghasilkan storytelling yang lebih kuat.
> 
> ## 5. Visual Design Rules
> 
> - Gunakan warna deep ocean navy, teal, cyan, dan warna laut yang relevan.
> - Jangan menjadikan seluruh halaman sebagai satu bidang putih polos.
> - Gunakan kontras antara area editorial dan area data visualization.
> - Hindari penggunaan terlalu banyak rounded cards.
> - Gunakan grid, garis koordinat, contour lines, dan visual geospasial secara fungsional.
> - Bangun hierarchy yang kuat antara headline, data, visual, dan navigasi.
> - Pertahankan keterbacaan dan aksesibilitas.
> - Pastikan tampilan desktop, tablet, dan mobile dirancang secara sengaja.
> 
> ## 6. Technical Constraints
> 
> Sebelum implementasi:
> - Audit struktur homepage dan seluruh komponen yang sudah tersedia.
> - Gunakan design tokens dan komponen yang sudah dibuat jika masih relevan.
> - Gunakan data/API aktual yang telah tersedia.
> - Jangan membuat angka, statistik, status cuaca, prediksi, maupun klaim real-time palsu.
> - Jangan mengubah formula HSI, model ensemble, bobot model, threshold DOM, atau definisi ilmiah.
> - Jangan mengklaim integrasi BMKG live. Jika masih menggunakan fallback terkalibrasi, tampilkan status secara jujur.
> - Jangan mengganggu route dashboard dan halaman publik lainnya.
> - Jangan menghapus fitur atau komponen yang masih digunakan halaman lain.
> 
> ## 7. Quality Standard
> 
> Hasil akhir harus:
> - Memiliki karakter visual yang kuat dan berbeda dari template SaaS generik.
> - Langsung memperlihatkan identitas oseanografi dan geospatial intelligence.
> - Memiliki focal point yang jelas.
> - Terasa hidup melalui visualisasi dan interaksi yang bermakna.
> - Profesional, ilmiah, modern, dan layak menjadi representasi platform riset kelautan.
> - Bukan sekadar cantik, tetapi juga menjelaskan kemampuan produk.
> 
> Gunakan skill yang relevan:
> [web-design-guidelines], [ui-taste], [impeccable], [emil-design-eng], [using-superpowers].
> 
> ## 8. Deliverables
> 
> 1. Implementasikan redesign homepage secara nyata.
> 2. Buat dokumentasi keputusan desain dan komponen yang diubah.
> 3. Tampilkan screenshot sebelum dan sesudah.
> 4. Uji responsive desktop, tablet, dan mobile.
> 5. Jalankan build dan regression test.
> 6. Laporkan data yang benar-benar digunakan serta visual yang masih berupa placeholder.
> 
> **PENTING: Jangan mulai mengubah dashboard operasional. Fokus hanya pada homepage dan komponen shared yang memang diperlukan. Jangan lanjut ke halaman lain sebelum saya menyetujui hasil redesign homepage ini.**

#### Prompt #109 — `2026-11-04 14:13:50 WIB` (Step `7844`, Baris Log `7846`)

![Bukti Screenshot Prompt #109](prompt_screenshots/prompt_109.png)

> # MASTER PROMPT — FULL MIGRATION SEACAST PRIGI V3 TO LARAVEL
> ## PHP-NATIVE SCIENTIFIC OCEAN INTELLIGENCE PLATFORM
> 
> **Project:** SEACAST PRIGI V3  
> **Migration Type:** Full Framework Migration  
> **Target Framework:** Laravel 13  
> **Target Language:** PHP 8.3+  
> **Architecture:** Modular Monolith  
> **Database:** PostgreSQL 17 + PostGIS 3.6  
> **Frontend:** Laravel Blade + Livewire 4 + Alpine.js  
> **Geospatial Visualization:** MapLibre GL JS  
> **Scientific Engine:** Python  
> **Status:** Migration Planning and Implementation
> 
> ---
> 
> # 1. PERAN DAN TANGGUNG JAWAB
> 
> Bertindaklah sebagai:
> 
> 1. Senior Laravel Architect.
> 2. Senior PHP Backend Engineer.
> 3. Geospatial Database Engineer.
> 4. Scientific Software Engineer.
> 5. Frontend Engineer.
> 6. Data Migration Specialist.
> 7. QA dan Software Reliability Engineer.
> 
> Tugas utama adalah melakukan migrasi penuh SEACAST PRIGI V3 dari arsitektur aplikasi sebelumnya menjadi aplikasi berbasis PHP menggunakan Laravel.
> 
> Migrasi bukan sekadar membuat ulang tampilan. Kamu harus memindahkan seluruh kemampuan aplikasi, backend, API, autentikasi, pemrosesan data, visualisasi geospasial, dashboard, modul analisis, dan integrasi scientific engine ke arsitektur Laravel.
> 
> **Laravel harus menjadi satu-satunya framework aplikasi dalam hasil akhir.**
> 
> # 2. ATURAN ARSITEKTUR WAJIB
> 
> Gunakan teknologi berikut:
> 
> | Komponen | Teknologi |
> |---|---|
> | Backend | Laravel 13 |
> | Bahasa utama | PHP 8.3+ |
> | Frontend | Blade |
> | Reactive UI | Livewire 4 |
> | Interaksi ringan | Alpine.js |
> | Styling | Tailwind CSS |
> | Geospatial map | MapLibre GL JS |
> | Database | PostgreSQL 17 |
> | Spatial extension | PostGIS 3.6 |
> | Scientific processing | Python |
> | Background jobs | Laravel Queue |
> | Scheduling | Laravel Scheduler |
> | Cache | Laravel Cache |
> | Automated testing | PHPUnit atau Pest |
> 
> Node.js bukan runtime aplikasi dan tidak boleh menjadi dependency produksi untuk menjalankan SEACAST.
> 
> Jika proses kompilasi aset frontend membutuhkan Node.js atau Bun, minimalkan penggunaannya sebagai build tooling saja. Evaluasi alternatif yang kompatibel dengan ekosistem Laravel. Jangan mengklaim aplikasi bebas Node.js apabila proses build aktual masih membutuhkannya.
> 
> # 3. LARANGAN KERAS
> 
> Dalam arsitektur akhir:
> 
> - Jangan menggunakan Next.js.
> - Jangan menggunakan React.
> - Jangan menggunakan Next.js App Router.
> - Jangan menggunakan Next.js API Routes.
> - Jangan membuat frontend terpisah berbasis framework lain.
> - Jangan mempertahankan backend aplikasi lama sebagai dependency runtime.
> - Jangan membuat sistem hybrid yang menjadikan Laravel hanya sebagai API untuk frontend framework lain.
> - Jangan mengubah scientific engine tanpa alasan teknis dan validasi.
> - Jangan mengganti database dengan database lain.
> - Jangan menghapus data historis.
> - Jangan mengubah formula ilmiah hanya demi kemudahan implementasi.
> - Jangan mengarang data observasi, hasil model, maupun status integrasi eksternal.
> 
> Seluruh fungsi aplikasi harus dijalankan melalui Laravel, kecuali scientific processing yang memang dipertahankan menggunakan Python dan komponen browser-side yang diperlukan untuk peta interaktif.
> 
> # 4. PRINSIP UTAMA MIGRASI
> 
> ## 4.1 Functional Parity
> 
> Semua fitur aplikasi lama harus tersedia kembali pada versi Laravel.
> 
> Tidak boleh ada fitur yang hilang hanya karena proses migrasi framework.
> 
> ## 4.2 Scientific Integrity
> 
> Semua perhitungan, parameter, klasifikasi, model, dan interpretasi ilmiah harus dipertahankan.
> 
> Jangan melakukan perubahan metodologi secara diam-diam.
> 
> ## 4.3 Data Integrity
> 
> Database PostgreSQL dan PostGIS yang sudah ada harus dipertahankan.
> 
> Tidak boleh melakukan reset database atau penghapusan tabel untuk mempermudah migrasi.
> 
> ## 4.4 Incremental Migration
> 
> Migrasi dilakukan bertahap dan terukur.
> 
> Jangan langsung menghapus sistem lama sebelum sistem Laravel terbukti berjalan dan seluruh fungsi penting lolos pengujian.
> 
> ## 4.5 Reproducibility
> 
> Setiap hasil migrasi harus dapat diuji, dibandingkan, dan direproduksi.
> 
> ---
> 
> # 5. KONTEKS ILMIAH YANG WAJIB DIPERTAHANKAN
> 
> SEACAST PRIGI V3 merupakan platform scientific ocean intelligence dan fisheries decision support untuk kawasan WPPNRI 573 dan PPN Prigi.
> 
> Target spesies:
> - Cakalang.
> - Madidihang.
> - Albakor.
> 
> Sistem mengintegrasikan:
> - Sea Surface Temperature (SST).
> - Chlorophyll-a.
> - Ocean current.
> - Wind.
> - Species Distribution Model (SDM).
> - Habitat Suitability Index (HSI).
> - Dynamic Ocean Management (DOM).
> - Bycatch screening.
> - BMKG wave safety.
> - CPUE dan landing data.
> - Geospatial analysis.
> - Time Machine.
> - Fleet information.
> - Fishing ground simulation.
> 
> Parameter dan aturan ilmiah berikut menjadi baseline yang wajib diverifikasi terhadap source code dan dokumentasi aktual:
> 
> ### Canonical grid
> - Jumlah baseline: 8.129 grid.
> - CRS: EPSG:4326.
> - Geometri harus valid.
> - Resolusi grid harus diverifikasi dari database aktual. Jangan mengasumsikan resolusi tertentu tanpa pemeriksaan.
> 
> ### Zona DOM
> 
> | Zona | Kriteria baseline |
> |---|---|
> | Z4 | Kedalaman <=150 m dan jarak pelabuhan <=15 NM |
> | Z5 | Kedalaman 150–1200 m, SST <=26,5°C, gradien SST >=0,035°C/km |
> | Z3 | Chl-a >=0,40 mg/m³ dan gradien SST >=0,035°C/km |
> | Z1 | Jarak <=12 NM dan HSI Cakalang atau Madidihang >=0,55 |
> | Z2 | Jarak 12–60 NM dan HSI Cakalang atau Madidihang >=0,55 |
> | GEN | Tidak memenuhi zona prioritas |
> 
> Prioritas baseline:
> Z4 → Z5 → Z3 → Z1 → Z2 → GEN.
> 
> Jangan mengubah urutan prioritas tersebut tanpa persetujuan eksplisit.
> 
> ### Bycatch screening
> Pertahankan klasifikasi:
> - Green.
> - Yellow.
> - Red.
> 
> Kriteria Red yang tercatat pada baseline mencakup continental slope, SST dingin/front, dan HSI Cakalang >=0,70. Validasi kembali implementasi aktual sebelum melakukan pemindahan kode.
> 
> ### Homeport
> PPN Prigi:
> - Longitude: 111.7275° E.
> - Latitude: -8.2833°.
> 
> ### Fleet assumptions
> - Kecepatan asumsi: 7,5 knots.
> - Small boat: 3,5 L/NM untuk perjalanan pulang-pergi.
> - Large purse seine: 7,5 L/NM untuk perjalanan pulang-pergi.
> 
> Nilai tersebut harus tetap ditandai sebagai asumsi operasional, bukan pengukuran aktual.
> 
> ### Model evaluation
> Gunakan file evaluasi model aktual sebagai sumber kebenaran.
> 
> Nilai evaluasi yang tercatat:
> 
> | Spesies | AUC | TSS |
> |---|---:|---:|
> | Cakalang | 0,795 | 0,630 |
> | Madidihang | 0,784 | 0,606 |
> | Albakor | 0,860 | 0,743 |
> 
> Jangan mencampuradukkan nilai AUC dengan HSI.
> 
> Validasi kembali bobot ensemble, metode evaluasi, pembagian data, potensi spatial leakage, dan independensi data validasi.
> 
> ### CPUE
> Data landing historis belum otomatis menjadi CPUE aktual.
> 
> Jika tidak tersedia data fishing effort yang memadai, pertahankan label:
> **Nominal CPUE Proxy (kg/trip).**
> 
> ### Time Machine
> Data spasial yang sudah terverifikasi:
> - 12 bulan pada tahun 2025.
> - 97.548 baris prediksi spasial.
> 
> Data landing:
> - 132 bulan.
> - Periode 2015–2025.
> 
> Jangan menampilkan seolah-olah seluruh 132 bulan memiliki arsip prediksi spasial apabila belum tersedia.
> 
> ### BMKG
> Jika kredensial atau integrasi resmi BMKG belum tersedia, pertahankan status:
> **Fallback Terkalibrasi Aktif.**
> 
> Jangan mengklaim live synchronization dengan BMKG tanpa bukti integrasi aktual.
> 
> ---
> 
> # 6. TARGET ARSITEKTUR LARAVEL
> 
> Bangun aplikasi dengan pendekatan Modular Monolith.
> 
> Struktur domain yang disarankan:
> 
> app/
> - Domain/
>   - Authentication/
>   - Oceanography/
>   - Spatial/
>   - Prediction/
>   - Species/
>   - DOM/
>   - Bycatch/
>   - Fleet/
>   - CPUE/
>   - TimeMachine/
>   - Simulation/
>   - Monitoring/
>   - Landing/
> - Http/
>   - Controllers/
>   - Middleware/
>   - Requests/
>   - Resources/
> - Livewire/
> - Models/
> - Services/
> - Repositories/
> - Jobs/
> - Policies/
> 
> resources/
> - views/
>   - layouts/
>   - components/
>   - pages/
>   - livewire/
>   - dashboard/
>   - public/
>   - analytical/
> - css/
> - js/
> 
> routes/
> - web.php
> - api.php
> - console.php
> 
> database/
> - migrations/
> - seeders/
> 
> tests/
> - Feature/
> - Unit/
> - Integration/
> - Scientific/
> 
> python-engine/
> docs/
> 
> Struktur ini merupakan target awal. Sesuaikan berdasarkan audit source code dan kebutuhan aktual.
> 
> # 7. TAHAPAN MIGRASI
> 
> ## PHASE 0 — FORENSIC AUDIT
> 
> Sebelum menulis kode, lakukan audit menyeluruh terhadap repository.
> 
> Periksa:
> 1. Seluruh halaman aplikasi.
> 2. Seluruh komponen UI.
> 3. Seluruh endpoint API.
> 4. Seluruh service dan utility.
> 5. Seluruh database schema.
> 6. Seluruh tabel PostGIS.
> 7. Seluruh query spasial.
> 8. Seluruh scientific engine Python.
> 9. Seluruh model SDM dan ensemble.
> 10. Seluruh formula HSI.
> 11. Seluruh logika DOM.
> 12. Seluruh klasifikasi bycatch.
> 13. Seluruh sistem autentikasi.
> 14. Seluruh proses background.
> 15. Seluruh konfigurasi environment.
> 16. Seluruh dependency eksternal.
> 
> Buat dokumentasi:
> 
> - MIGRATION_EXECUTIVE_SUMMARY.md
> - CURRENT_SYSTEM_INVENTORY.md
> - API_CONTRACT_INVENTORY.md
> - DATABASE_POSTGIS_AUDIT.md
> - SCIENTIFIC_INTEGRITY_AUDIT.md
> - PYTHON_ENGINE_INVENTORY.md
> - FRONTEND_COMPONENT_INVENTORY.md
> - LARAVEL_TARGET_ARCHITECTURE.md
> - MIGRATION_ROADMAP.md
> - MIGRATION_RISK_REGISTER.md
> 
> Identifikasi setiap fitur dengan status:
> - READY TO MIGRATE.
> - REQUIRES REFACTORING.
> - REQUIRES VALIDATION.
> - BLOCKED.
> - DEPRECATED.
> 
> **Jangan melakukan perubahan kode pada Phase 0.**
> 
> Setelah dokumentasi selesai, berhenti dan minta persetujuan sebelum melanjutkan.
> 
> ## PHASE 1 — LARAVEL FOUNDATION
> 
> Setelah mendapat persetujuan:
> 
> 1. Buat project Laravel 13.
> 2. Siapkan PHP dan seluruh dependency.
> 3. Konfigurasi PostgreSQL.
> 4. Aktifkan dukungan PostGIS.
> 5. Siapkan Blade dan Livewire.
> 6. Implementasikan design system.
> 7. Siapkan layout publik dan dashboard.
> 8. Siapkan logging dan exception handling.
> 9. Siapkan environment configuration.
> 10. Siapkan automated testing.
> 
> Gunakan konfigurasi database yang aman.
> 
> Pada tahap awal, akses database produksi harus read-only.
> 
> Jangan menjalankan perintah destruktif seperti:
> - migrate:fresh.
> - db:wipe.
> - DROP TABLE.
> - TRUNCATE.
> - Penghapusan data historis.
> 
> ## PHASE 2 — DATABASE DAN API PARITY
> 
> Pindahkan akses data ke Laravel.
> 
> Buat service dan repository untuk:
> - Canonical grids.
> - Daily predictions.
> - Monthly predictions.
> - Oceanographic variables.
> - Landing records.
> - Fleet.
> - Time Machine.
> - Monitoring.
> - Simulation.
> 
> Pertahankan kontrak API yang sudah ada.
> 
> Endpoint yang harus diaudit dan direkonstruksi sesuai kebutuhan:
> 
> - /api/predictions
> - /api/grid
> - /api/landings
> - /api/timemachine
> - /api/fleet
> - /api/simulate
> - /api/monitoring
> 
> Jangan menganggap daftar endpoint tersebut sudah lengkap. Gunakan inventaris aktual dari Phase 0.
> 
> Validasi:
> - HTTP status.
> - Response schema.
> - Data count.
> - Geometry.
> - Feature IDs.
> - HSI values.
> - DOM classifications.
> - Timestamps.
> - Data source metadata.
> - Error handling.
> - Response performance.
> 
> ## PHASE 3 — PUBLIC PORTAL
> 
> Migrasikan seluruh halaman publik menggunakan Blade dan Livewire.
> 
> Pertahankan identitas desain SEACAST sebagai:
> 
> **Scientific Ocean Intelligence Platform.**
> 
> Karakter desain:
> - Scientific.
> - Professional.
> - Oceanographic.
> - Data-driven.
> - Modern.
> - High information density.
> - Clear visual hierarchy.
> 
> Hindari tampilan generik dan pola desain AI-generated yang tidak memiliki fungsi informasi.
> 
> Homepage harus menampilkan informasi yang benar-benar berasal dari data sistem.
> 
> Jangan menggunakan angka hardcoded untuk KPI dinamis.
> 
> ## PHASE 4 — DASHBOARD DAN GEOSPATIAL ENGINE
> 
> Migrasikan dashboard utama.
> 
> Implementasikan:
> - Operational snapshot.
> - Oceanographic intelligence.
> - Species prediction.
> - Interactive map.
> - DOM visualization.
> - Bycatch screening.
> - Fleet monitoring.
> - Scientific pipeline.
> - Data freshness indicators.
> 
> Gunakan MapLibre GL JS untuk visualisasi peta.
> 
> Pertahankan:
> - Layer canonical grid.
> - Bathymetry.
> - SST.
> - Chlorophyll-a.
> - Ocean current.
> - Hotspot.
> - HSI.
> - DOM.
> - Bycatch.
> - Port location.
> - Distance rings.
> 
> Setiap layer harus memiliki:
> - Data source.
> - Timestamp.
> - Legend.
> - Unit.
> - Metadata.
> - Status validitas.
> 
> Animasi partikel arus tidak boleh disebut observasi aktual apabila hanya simulasi visual.
> 
> ## PHASE 5 — SCIENTIFIC MODULES
> 
> Migrasikan seluruh modul analitis:
> 
> 1. Species prediction.
> 2. HSI.
> 3. Ensemble SDM.
> 4. Dynamic Ocean Management.
> 5. Bycatch screening.
> 6. CPUE.
> 7. Time Machine.
> 8. Fleet.
> 9. Fishing ground simulation.
> 10. Wave safety.
> 
> Jangan mengubah algoritma hanya demi menyesuaikan framework.
> 
> Pisahkan:
> - Business logic.
> - Scientific calculation.
> - Data access.
> - Presentation logic.
> 
> Seluruh hasil harus dapat ditelusuri ke data sumber dan parameter yang digunakan.
> 
> ## PHASE 6 — PYTHON SCIENTIFIC ENGINE INTEGRATION
> 
> Pertahankan Python untuk pemrosesan ilmiah.
> 
> Laravel bertindak sebagai orchestrator.
> 
> Integrasi dapat menggunakan:
> - Python CLI.
> - Laravel Process.
> - Queue Jobs.
> - Structured JSON input/output.
> 
> Jangan mengeksekusi perintah Python menggunakan input pengguna mentah.
> 
> Gunakan:
> - Parameter tervalidasi.
> - Fixed executable path.
> - Timeout.
> - Exit code checking.
> - Structured logging.
> - Error handling.
> 
> Pastikan hasil pemrosesan dapat direproduksi.
> 
> ## PHASE 7 — AUTHENTICATION DAN SECURITY
> 
> Implementasikan autentikasi Laravel yang benar.
> 
> Jangan menggunakan localStorage sebagai satu-satunya mekanisme autentikasi atau proteksi route.
> 
> Gunakan:
> - Session authentication.
> - Middleware.
> - Authorization policies.
> - CSRF protection.
> - Request validation.
> - Rate limiting.
> - Secure environment variables.
> - Audit logging.
> 
> Lakukan pengujian akses untuk setiap role yang ditemukan pada sistem lama.
> 
> ## PHASE 8 — QA DAN VALIDASI
> 
> Lakukan pengujian menyeluruh.
> 
> ### Functional testing
> Pastikan semua halaman, API, fitur, filter, dan interaksi bekerja.
> 
> ### Database testing
> Pastikan jumlah data dan relasi tidak berubah tanpa alasan yang terdokumentasi.
> 
> ### Spatial testing
> Bandingkan:
> - Geometry.
> - SRID.
> - Area.
> - Distance.
> - Spatial intersection.
> - GeoJSON output.
> 
> ### Scientific regression testing
> Bandingkan hasil perhitungan sistem lama dengan sistem Laravel menggunakan input identik.
> 
> Toleransi numerik harus ditetapkan berdasarkan karakteristik algoritma, bukan dibuat sembarangan.
> 
> ### Performance testing
> Uji:
> - API response time.
> - Spatial query.
> - Dashboard loading.
> - Map rendering.
> - Large GeoJSON.
> - Queue processing.
> 
> ### Security testing
> Uji:
> - Authentication.
> - Authorization.
> - SQL injection.
> - CSRF.
> - Input validation.
> - Sensitive data exposure.
> 
> Buat laporan hasil pengujian yang dapat diaudit.
> 
> ## PHASE 9 — CUTOVER DAN RETIREMENT
> 
> Setelah semua pengujian lulus:
> 
> 1. Siapkan backup database.
> 2. Siapkan rollback plan.
> 3. Verifikasi seluruh fitur.
> 4. Verifikasi scientific parity.
> 5. Verifikasi data parity.
> 6. Verifikasi keamanan.
> 7. Lakukan deployment Laravel.
> 8. Alihkan traffic ke aplikasi Laravel.
> 9. Pantau error dan performa.
> 10. Dokumentasikan hasil cutover.
> 
> Setelah sistem Laravel dinyatakan stabil dan mendapat persetujuan eksplisit, hapus seluruh komponen aplikasi lama yang tidak lagi dibutuhkan.
> 
> Jangan menghapus data, dokumentasi ilmiah, atau Python scientific engine.
> 
> # 8. STANDAR KUALITAS IMPLEMENTASI
> 
> Setiap tahap wajib menghasilkan:
> 
> - Source code yang dapat dijalankan.
> - Dokumentasi perubahan.
> - Changelog.
> - Automated tests.
> - Regression tests.
> - Daftar masalah.
> - Status penyelesaian.
> - Bukti pengujian.
> 
> Jangan menyatakan suatu fitur selesai hanya karena halaman berhasil dibuka.
> 
> Status implementasi harus menggunakan:
> - NOT STARTED.
> - IN PROGRESS.
> - BLOCKED.
> - PASSED.
> - FAILED.
> - APPROVED.
> 
> Jangan mengarang hasil pengujian atau mengklaim production-ready tanpa bukti.
> 
> # 9. ATURAN EKSEKUSI ANTIGRAVITY
> 
> Bekerjalah secara sistematis dan bertahap.
> 
> Untuk setiap fase:
> 
> 1. Baca source code terkait.
> 2. Pahami dependensi.
> 3. Susun rencana perubahan.
> 4. Implementasikan sesuai ruang lingkup.
> 5. Jalankan pengujian.
> 6. Perbaiki regression.
> 7. Dokumentasikan hasil.
> 8. Laporkan file yang dibuat, diubah, atau dihapus.
> 
> Jangan mengerjakan semua fase sekaligus.
> 
> Jangan mengubah baseline ilmiah tanpa persetujuan.
> 
> Jangan menghapus aplikasi lama sebelum proses cutover disetujui.
> 
> Jika menemukan konflik antara dokumentasi dan implementasi aktual, dokumentasikan konflik tersebut dan jangan memilih salah satunya secara sepihak.
> 
> Jika menemukan data yang tidak tersedia, tandai sebagai BLOCKED atau DATA GAP.
> 
> # 10. INSTRUKSI PERTAMA
> 
> Mulai dari **PHASE 0 — FORENSIC AUDIT**.
> 
> Lakukan audit terhadap seluruh repository SEACAST PRIGI V3.
> 
> Fokus pada identifikasi komponen yang harus dimigrasikan, dependency yang harus dihentikan, data yang harus dipertahankan, dan arsitektur Laravel yang paling sesuai.
> 
> Jangan langsung membuat project Laravel sebelum audit selesai.
> 
> Jangan mengubah source code, database, konfigurasi produksi, atau menghapus dependency pada tahap ini.
> 
> Setelah seluruh dokumen audit selesai, berikan laporan kepada pengguna dan tunggu persetujuan eksplisit untuk memulai Phase 1.
> 
> **TUJUAN AKHIR: SEACAST PRIGI V3 menjadi platform Scientific Ocean Intelligence berbasis Laravel/PHP yang sepenuhnya fungsional, stabil, aman, memiliki integritas ilmiah, dan tidak lagi bergantung pada framework aplikasi sebelumnya.**

#### Prompt #110 — `2026-11-04 14:40:36 WIB` (Step `7948`, Baris Log `7950`)

![Bukti Screenshot Prompt #110](prompt_screenshots/prompt_110.png)

> # SEACAST PRIGI V3 — PHASE 0 FINAL RECONCILIATION & PHASE 1 READINESS GATE
> 
> Bertindaklah sebagai Senior Laravel Architect, Geospatial Database Engineer, dan Scientific Software Auditor.
> 
> Phase 0 Forensic Audit telah dinyatakan selesai. Sebelum memulai Phase 1, lakukan final reconciliation terhadap seluruh hasil audit.
> 
> **PENTING: Ini merupakan tahap validasi dokumentasi dan kesiapan migrasi, bukan implementasi. Jangan membuat project Laravel atau mengubah source code aplikasi lama.**
> 
> ## 1. REKONSILIASI INVENTARIS
> 
> Verifikasi kembali:
> 
> 1. Jumlah halaman dan route aplikasi.
> 2. Jumlah layout.
> 3. Seluruh endpoint API.
> 4. Komponen frontend.
> 5. Dependency yang akan dihentikan.
> 6. Modul yang wajib dipertahankan.
> 
> Pastikan `/api/monitoring` tidak terlewat apabila masih digunakan.
> 
> Jangan menyamakan jumlah layout dengan jumlah route.
> 
> ## 2. VALIDASI DATABASE DAN POSTGIS
> 
> Periksa secara aktual:
> 
> - PostgreSQL 17.11.
> - PostGIS 3.6.2.
> - canonical_grids sebanyak 8.129.
> - SRID 4326.
> - Validitas geometri.
> - Resolusi aktual grid.
> - Batas geografis.
> - Indeks spasial GiST.
> - Jumlah dan rentang data historis.
> 
> Rekonsiliasikan resolusi 0,10° dengan seluruh dokumentasi dan konfigurasi scientific engine.
> 
> Jangan mengubah skema database.
> 
> Berikan bukti query untuk setiap hasil pemeriksaan.
> 
> ## 3. VALIDASI SCIENTIFIC INTEGRITY
> 
> Periksa kesesuaian:
> 
> - Formula HSI.
> - Bobot ensemble.
> - AUC dan TSS.
> - Aturan DOM.
> - Prioritas DOM.
> - Kriteria Bycatch.
> - Parameter fleet.
> - CPUE proxy.
> - Time Machine.
> - Status integrasi BMKG.
> 
> Pastikan tidak terdapat perbedaan antara source code, dokumentasi, dan parameter scientific engine.
> 
> Jika ditemukan konflik, dokumentasikan sumber konflik dan rekomendasi penyelesaiannya. Jangan mengubah parameter ilmiah secara sepihak.
> 
> ## 4. VALIDASI TARGET LARAVEL
> 
> Pastikan rancangan berikut dapat diimplementasikan:
> 
> - Laravel 13.
> - PHP 8.3+.
> - Blade.
> - Livewire 4.
> - Alpine.js.
> - Tailwind CSS.
> - MapLibre GL JS.
> - PostgreSQL 17.
> - PostGIS 3.6.
> - Python Scientific Engine.
> - Laravel Queue.
> - Laravel Scheduler.
> 
> Jelaskan strategi query spasial menggunakan SQL/PostGIS dan pembagian tanggung jawab Eloquent dengan repository/service layer.
> 
> Pastikan Node.js bukan runtime produksi. Dokumentasikan apabila masih dibutuhkan sebagai build tooling.
> 
> ## 5. VALIDASI API PARITY
> 
> Buat matriks seluruh endpoint lama dan endpoint target Laravel.
> 
> Setiap endpoint harus memiliki:
> 
> - HTTP method.
> - URL.
> - Query parameters.
> - Request schema.
> - Response schema.
> - Data source.
> - Business logic.
> - Error handling.
> - Expected output.
> - Regression test plan.
> 
> Pastikan seluruh endpoint aktif telah terinventarisasi.
> 
> ## 6. OUTPUT
> 
> Perbarui dokumen terkait di `docs/migration/` dan buat:
> 
> `PHASE_0_FINAL_RECONCILIATION.md`
> 
> `PHASE_1_READINESS_REPORT.md`
> 
> Berikan tabel final:
> 
> | Area | Status | Bukti | Tindakan |
> |---|---|---|---|
> | Database | PASS/BLOCKED | ... | ... |
> | PostGIS | PASS/BLOCKED | ... | ... |
> | API | PASS/BLOCKED | ... | ... |
> | Scientific integrity | PASS/BLOCKED | ... | ... |
> | Frontend inventory | PASS/BLOCKED | ... | ... |
> | Laravel architecture | PASS/BLOCKED | ... | ... |
> | Python integration | PASS/BLOCKED | ... | ... |
> | Security design | PASS/BLOCKED | ... | ... |
> 
> ## 7. KEPUTUSAN AKHIR
> 
> Berikan salah satu keputusan:
> 
> - READY FOR PHASE 1.
> - READY WITH CONDITIONS.
> - NOT READY FOR PHASE 1.
> 
> Jangan menyatakan READY jika masih ada konflik kritis yang belum diselesaikan.
> 
> Jangan memulai Phase 1 secara otomatis.
> 
> Setelah laporan selesai, berhenti dan tunggu persetujuan eksplisit pengguna.

#### Prompt #111 — `2026-11-04 15:01:24 WIB` (Step `7985`, Baris Log `7987`)

![Bukti Screenshot Prompt #111](prompt_screenshots/prompt_111.png)

> # SEACAST PRIGI V3 — PHASE 1 IMPLEMENTATION
> # LARAVEL FOUNDATION
> ## PHP-NATIVE SCIENTIFIC OCEAN INTELLIGENCE PLATFORM
> 
> **Project:** SEACAST PRIGI V3  
> **Phase:** 1 — Laravel Foundation  
> **Status:** APPROVED FOR IMPLEMENTATION  
> **Target Framework:** Laravel 13  
> **Language:** PHP 8.3+  
> **Architecture:** Modular Monolith  
> **Frontend:** Blade + Livewire 4 + Alpine.js  
> **Styling:** Tailwind CSS  
> **Geospatial:** MapLibre GL JS  
> **Database:** PostgreSQL 17.11 + PostGIS 3.6.2  
> **Scientific Engine:** Existing Python Engine  
> **Migration Strategy:** Side-by-side implementation
> 
> ---
> 
> # 1. MANDAT IMPLEMENTASI
> 
> Mulai implementasi Phase 1 berdasarkan seluruh hasil audit Phase 0 dan dokumen rekonsiliasi final.
> 
> Tugas utama adalah membangun fondasi aplikasi baru SEACAST PRIGI V3 menggunakan Laravel 13.
> 
> Laravel harus menjadi satu-satunya framework aplikasi pada arsitektur target.
> 
> Aplikasi baru harus memiliki fondasi yang bersih, modular, aman, terstruktur, dapat dikembangkan, dan siap menerima migrasi seluruh modul SEACAST pada fase berikutnya.
> 
> **Jangan sekadar membuat skeleton Laravel. Hasil Phase 1 harus berupa aplikasi yang benar-benar dapat dijalankan dan memiliki fondasi frontend, backend, database, keamanan, dan testing yang berfungsi.**
> 
> # 2. REFERENSI WAJIB
> 
> Sebelum implementasi, baca kembali dokumen berikut:
> 
> 1. `docs/migration/MIGRATION_EXECUTIVE_SUMMARY.md`
> 2. `docs/migration/CURRENT_SYSTEM_INVENTORY.md`
> 3. `docs/migration/API_CONTRACT_INVENTORY.md`
> 4. `docs/migration/DATABASE_POSTGIS_AUDIT.md`
> 5. `docs/migration/SCIENTIFIC_INTEGRITY_AUDIT.md`
> 6. `docs/migration/PYTHON_ENGINE_INVENTORY.md`
> 7. `docs/migration/FRONTEND_COMPONENT_INVENTORY.md`
> 8. `docs/migration/LARAVEL_TARGET_ARCHITECTURE.md`
> 9. `docs/migration/MIGRATION_ROADMAP.md`
> 10. `docs/migration/MIGRATION_RISK_REGISTER.md`
> 11. `docs/migration/PHASE_0_FINAL_RECONCILIATION.md`
> 12. `docs/migration/PHASE_1_READINESS_REPORT.md`
> 
> Gunakan source code dan database aktual sebagai referensi teknis.
> 
> Jika terdapat perbedaan antara dokumentasi dan source code, jangan melakukan asumsi. Dokumentasikan perbedaannya.
> 
> # 3. ATURAN NON-NEGOTIABLE
> 
> ## 3.1. Isolasi proyek
> 
> Buat aplikasi Laravel di direktori baru:
> 
> `seacast-prigi-laravel/`
> 
> Jika direktori tersebut sudah tersedia, periksa isinya terlebih dahulu. Jangan menimpa pekerjaan yang sudah ada.
> 
> Repository aplikasi lama harus tetap utuh selama migrasi.
> 
> ## 3.2. Larangan terhadap framework aplikasi lama
> 
> Arsitektur target tidak boleh menggunakan:
> 
> - Next.js.
> - React.
> - Next.js App Router.
> - Next.js API Routes.
> - React Context.
> - React Hooks.
> 
> Gunakan Laravel, Blade, Livewire, dan Alpine.js.
> 
> Node.js tidak boleh menjadi runtime aplikasi atau dependency produksi. Apabila diperlukan sebagai build tooling, dokumentasikan secara transparan.
> 
> ## 3.3. Database protection
> 
> Database `seacast_prigi` wajib dipertahankan.
> 
> Gunakan kredensial database read-only untuk tahap awal.
> 
> Dilarang menjalankan:
> 
> - `migrate:fresh`
> - `db:wipe`
> - `DROP TABLE`
> - `TRUNCATE`
> - `DELETE` massal
> - Perubahan tipe kolom
> - Perubahan geometri
> - Perubahan SRID
> - Reset sequence
> - Perubahan data historis
> 
> Jangan membuat migration yang memodifikasi tabel produksi.
> 
> Laravel boleh memiliki migration untuk tabel internal aplikasi baru, tetapi jangan menjalankannya terhadap database produksi. Gunakan database pengembangan terpisah jika dibutuhkan.
> 
> ## 3.4. Scientific integrity
> 
> Jangan mengubah:
> - Formula HSI.
> - Bobot ensemble.
> - Nilai AUC/TSS.
> - Aturan DOM.
> - Prioritas zona.
> - Kriteria bycatch.
> - Asumsi fleet.
> - Perhitungan CPUE proxy.
> - Data historis.
> 
> Phase 1 hanya menyiapkan fondasi teknis.
> 
> ---
> 
> # 4. PHASE 1.1 — ENVIRONMENT & LARAVEL INITIALIZATION
> 
> Periksa environment Windows host.
> 
> Verifikasi:
> - PHP 8.3 atau lebih baru.
> - Composer.
> - Ekstensi PHP yang dibutuhkan Laravel.
> - PDO PostgreSQL.
> - `pdo_pgsql`.
> - `pgsql`.
> - `mbstring`.
> - `openssl`.
> - `fileinfo`.
> - `curl`.
> - `zip`.
> - `gd` atau `imagick` jika diperlukan.
> - `bcmath`.
> - `intl`.
> - `exif` jika dibutuhkan.
> 
> Verifikasi versi aktual melalui terminal.
> 
> Jangan mengasumsikan PHP atau Composer sudah terpasang.
> 
> Jika environment belum memenuhi persyaratan:
> 1. Identifikasi dependency yang kurang.
> 2. Berikan rekomendasi instalasi.
> 3. Gunakan winget atau Chocolatey jika tersedia.
> 4. Hindari perubahan PATH atau konfigurasi global tanpa dokumentasi.
> 5. Jangan mengubah konfigurasi runtime aplikasi lama.
> 
> Inisialisasi Laravel 13 menggunakan Composer.
> 
> Pastikan versi framework benar-benar Laravel 13, bukan versi lain akibat resolusi dependency.
> 
> Catat:
> - PHP version.
> - Composer version.
> - Laravel version.
> - Package versions.
> - Ekstensi PHP aktif.
> 
> # 5. PHASE 1.2 — PROJECT STRUCTURE
> 
> Gunakan pendekatan Modular Monolith.
> 
> Buat struktur awal yang terorganisasi:
> 
> app/
> ├── Domain/
> │   ├── Authentication/
> │   ├── Oceanography/
> │   ├── Spatial/
> │   ├── Prediction/
> │   ├── Species/
> │   ├── DOM/
> │   ├── Bycatch/
> │   ├── Fleet/
> │   ├── CPUE/
> │   ├── TimeMachine/
> │   ├── Simulation/
> │   └── Monitoring/
> ├── Http/
> │   ├── Controllers/
> │   ├── Middleware/
> │   ├── Requests/
> │   └── Resources/
> ├── Livewire/
> ├── Models/
> ├── Services/
> ├── Repositories/
> ├── Jobs/
> ├── Policies/
> └── Support/
> 
> resources/
> ├── views/
> │   ├── layouts/
> │   ├── components/
> │   ├── public/
> │   ├── dashboard/
> │   └── livewire/
> ├── css/
> └── js/
> 
> routes/
> ├── web.php
> ├── api.php
> └── console.php
> 
> tests/
> ├── Unit/
> ├── Feature/
> ├── Integration/
> └── Scientific/
> 
> docs/
> 
> Struktur dapat disesuaikan jika terdapat alasan arsitektural yang jelas.
> 
> Hindari membuat terlalu banyak abstraction kosong yang belum memiliki fungsi.
> 
> # 6. PHASE 1.3 — FRONTEND FOUNDATION
> 
> Instal dan konfigurasi:
> 
> - Laravel Blade.
> - Livewire 4.
> - Alpine.js.
> - Tailwind CSS.
> - MapLibre GL JS.
> 
> Buat dua layout utama.
> 
> ## A. Public Layout
> 
> `resources/views/layouts/public.blade.php`
> 
> Komponen:
> - Public navbar.
> - Main content.
> - Public footer.
> - Global notification.
> - Responsive container.
> 
> ## B. Dashboard Layout
> 
> `resources/views/layouts/dashboard.blade.php`
> 
> Komponen:
> - Dashboard sidebar.
> - Dashboard topbar.
> - Main content.
> - Breadcrumbs.
> - Notification.
> - Responsive navigation.
> 
> ## C. Design System
> 
> Migrasikan 16 komponen dasar yang telah diaudit:
> 
> 1. Alert.
> 2. Badge.
> 3. Breadcrumbs.
> 4. Button.
> 5. Card.
> 6. EmptyState.
> 7. ErrorState.
> 8. Input.
> 9. MapToolbar.
> 10. Modal.
> 11. ScientificLegend.
> 12. Skeleton.
> 13. StatCard.
> 14. Table.
> 15. Tabs.
> 16. Tooltip.
> 
> Buat setiap komponen reusable.
> 
> Pastikan:
> - Konsistensi typography.
> - Konsistensi spacing.
> - Warna ilmiah dan oceanographic.
> - Responsive behavior.
> - Accessibility.
> - Keyboard navigation.
> - Loading state.
> - Empty state.
> - Error state.
> 
> Jangan melakukan redesign total yang mengubah identitas visual SEACAST tanpa alasan.
> 
> Pertahankan arah desain Scientific Ocean Intelligence Platform.
> 
> # 7. PHASE 1.4 — DESIGN TOKENS
> 
> Buat design token terpusat.
> 
> Minimal mencakup:
> - Primary ocean palette.
> - Deep ocean palette.
> - Surface.
> - Border.
> - Text primary.
> - Text secondary.
> - Success.
> - Warning.
> - Danger.
> - Information.
> - Typography scale.
> - Spacing scale.
> - Radius.
> - Shadows.
> - Z-index.
> 
> Jangan menyebarkan nilai warna dan spacing secara acak ke seluruh komponen.
> 
> Pastikan design token dapat dikembangkan pada fase berikutnya.
> 
> # 8. PHASE 1.5 — DATABASE CONNECTION
> 
> Konfigurasi PostgreSQL 17.11.
> 
> Database:
> `seacast_prigi`
> 
> Gunakan environment variables:
> 
> DB_CONNECTION=pgsql
> DB_HOST=
> DB_PORT=5432
> DB_DATABASE=seacast_prigi
> DB_USERNAME=
> DB_PASSWORD=
> 
> Jangan menulis kredensial langsung di source code.
> 
> Buat koneksi read-only untuk database existing.
> 
> Verifikasi:
> 1. Koneksi berhasil.
> 2. PostgreSQL version.
> 3. PostGIS version.
> 4. Jumlah canonical grids.
> 5. SRID.
> 6. Geometry validity.
> 7. Jumlah daily predictions.
> 8. Jumlah monthly predictions.
> 9. Jumlah landing records.
> 10. Jumlah fleet aggregation records.
> 
> Expected baseline:
> 
> | Tabel | Jumlah |
> |---|---:|
> | canonical_grids | 8.129 |
> | daily_predictions | 8.129 |
> | grid_monthly_predictions | 97.548 |
> | prigi_port_landings | 132 |
> | prigi_fleet_by_gt | 3 |
> 
> Buat database health-check service.
> 
> Jangan menjalankan query yang memodifikasi data.
> 
> ## PostGIS strategy
> 
> Gunakan Eloquent untuk:
> - Pengelolaan model.
> - Relasi.
> - Query atribut standar.
> 
> Gunakan parameterized SQL/PostGIS untuk:
> - ST_Intersects.
> - ST_DWithin.
> - ST_Distance.
> - ST_MakeEnvelope.
> - ST_AsGeoJSON.
> - ST_IsValid.
> - ST_Extent.
> 
> Jangan memaksakan seluruh query spasial melalui abstraction Eloquent.
> 
> Pastikan indeks GiST yang sudah ada dapat digunakan.
> 
> # 9. PHASE 1.6 — ROUTING FOUNDATION
> 
> Buat route awal untuk:
> 
> ## Public
> - `/`
> - `/about`
> - `/science`
> - `/documentation`
> - `/login`
> 
> ## Dashboard
> - `/dashboard`
> - `/dashboard/system-status`
> 
> Route yang belum diimplementasikan pada Phase 1 boleh menampilkan halaman placeholder yang informatif.
> 
> Jangan menampilkan data palsu.
> 
> Gunakan status:
> - Coming Soon.
> - Module Under Migration.
> - Data Unavailable.
> 
> Pastikan route dashboard dilindungi middleware autentikasi.
> 
> Jangan membuat mock authentication yang dianggap sebagai autentikasi produksi.
> 
> # 10. PHASE 1.7 — AUTHENTICATION & SECURITY FOUNDATION
> 
> Implementasikan:
> - Laravel session authentication.
> - Login.
> - Logout.
> - Password hashing.
> - Session regeneration.
> - CSRF protection.
> - Authentication middleware.
> - Authorization foundation.
> - Role middleware atau policy.
> - Request validation.
> - Rate limiting.
> - Secure cookies.
> 
> Jangan menggunakan localStorage sebagai mekanisme autentikasi.
> 
> Jangan membuat default administrator dengan password hardcoded.
> 
> Jika role lama masih berupa demo role, dokumentasikan status tersebut dan jangan menganggapnya sebagai role produksi yang tervalidasi.
> 
> # 11. PHASE 1.8 — MAP FOUNDATION
> 
> Siapkan integrasi MapLibre GL JS.
> 
> Buat reusable map component yang mampu:
> 
> - Menginisialisasi peta.
> - Mengatur center dan zoom.
> - Mengatur basemap.
> - Menambah dan menghapus layer.
> - Menangani map interaction.
> - Menampilkan loading state.
> - Menangani error tile provider.
> 
> Gunakan konfigurasi basemap yang sudah diverifikasi pada sistem sebelumnya.
> 
> Jangan membuat data bathymetry, arus, atau hotspot palsu.
> 
> Pada Phase 1, cukup siapkan map infrastructure dan demonstrasikan dengan basemap yang valid.
> 
> Jangan melakukan migrasi seluruh analisis spasial pada fase ini.
> 
> # 12. PHASE 1.9 — APPLICATION MONITORING FOUNDATION
> 
> Siapkan fondasi monitoring untuk:
> 
> - Application health.
> - Database connectivity.
> - Database latency.
> - Queue status.
> - Scheduler status.
> - Python executable availability.
> - Storage availability.
> 
> Jangan mengklaim status pipeline satelit live apabila belum terdapat bukti ingest aktual.
> 
> Bedakan:
> - Operational.
> - Degraded.
> - Unavailable.
> - Not Configured.
> - Unknown.
> 
> Monitoring harus berdasarkan pemeriksaan aktual.
> 
> # 13. PHASE 1.10 — TESTING
> 
> Buat automated test minimal untuk:
> 
> ### Environment
> - Laravel boots.
> - Route registration.
> - Configuration loading.
> 
> ### Database
> - PostgreSQL connection.
> - PostGIS extension detection.
> - Read-only permission verification.
> - Canonical grid count.
> 
> ### Frontend
> - Public layout renders.
> - Dashboard layout renders.
> - Reusable components render.
> - Responsive layout basic checks.
> 
> ### Authentication
> - Login page.
> - Unauthenticated dashboard redirect.
> - Session authentication.
> - Logout.
> 
> ### Map
> - Map component renders.
> - MapLibre assets load.
> - Missing basemap configuration produces graceful error.
> 
> Jangan hanya mengandalkan HTTP 200.
> 
> Gunakan PHPUnit atau Pest sesuai konfigurasi proyek.
> 
> # 14. PHASE 1.11 — NODE.JS ELIMINATION POLICY
> 
> Tujuan akhir adalah menghilangkan Node.js sebagai runtime aplikasi.
> 
> Pada Phase 1:
> 1. Inventarisasi dependency Node.js yang masih dibutuhkan.
> 2. Pisahkan build tooling dan production runtime.
> 3. Jangan membuat backend Node.js.
> 4. Jangan membuat server React.
> 5. Jangan menjalankan aplikasi Laravel melalui Node.js.
> 6. Dokumentasikan proses asset build.
> 7. Pastikan deployment Laravel dapat berjalan tanpa Node.js runtime.
> 
> Jangan mengklaim bebas Node.js jika proses build masih membutuhkannya.
> 
> # 15. DELIVERABLE PHASE 1
> 
> Hasil implementasi wajib mencakup:
> 
> 1. Laravel 13 project yang berjalan.
> 2. Konfigurasi PHP dan Composer terdokumentasi.
> 3. Struktur Modular Monolith.
> 4. Blade dan Livewire 4 aktif.
> 5. Alpine.js aktif.
> 6. Tailwind CSS aktif.
> 7. Dua master layout.
> 8. 16 komponen Design System.
> 9. Database read-only connection.
> 10. PostGIS health-check service.
> 11. Authentication foundation.
> 12. Protected dashboard routes.
> 13. MapLibre foundation.
> 14. Monitoring foundation.
> 15. Automated tests.
> 16. Environment setup documentation.
> 17. Changelog.
> 18. Phase 1 implementation report.
> 
> Dokumen hasil:
> 
> - `docs/migration/PHASE_1_IMPLEMENTATION_REPORT.md`
> - `docs/migration/PHASE_1_CHANGELOG.md`
> - `docs/migration/PHASE_1_TEST_REPORT.md`
> - `docs/migration/PHASE_1_ENVIRONMENT_SETUP.md`
> - `docs/migration/PHASE_1_KNOWN_LIMITATIONS.md`
> 
> # 16. ACCEPTANCE CRITERIA
> 
> Phase 1 hanya dinyatakan PASSED apabila:
> 
> | Kriteria | Target |
> |---|---|
> | Laravel | Laravel 13 berjalan |
> | PHP | PHP 8.3+ |
> | Database | PostgreSQL terkoneksi read-only |
> | PostGIS | Extension terdeteksi |
> | Grid | 8.129 terbaca |
> | Monthly predictions | 97.548 terbaca |
> | Landing records | 132 terbaca |
> | Fleet aggregation | 3 baris terbaca |
> | Frontend | Blade + Livewire + Alpine aktif |
> | Styling | Tailwind aktif |
> | Design system | 16 komponen tersedia |
> | Layout | Public dan dashboard tersedia |
> | Authentication | Session-based |
> | Map | MapLibre berhasil diinisialisasi |
> | Monitoring | Health-check aktual berfungsi |
> | Testing | Automated tests lulus |
> | Database safety | Tidak ada perubahan data/skema |
> | Legacy application | Tidak berubah |
> | Scientific baseline | Tidak berubah |
> 
> Jika ada kriteria yang tidak terpenuhi, tandai BLOCKED atau FAILED. Jangan memanipulasi hasil untuk mendapatkan status PASS.
> 
> # 17. PROTOKOL EKSEKUSI
> 
> Kerjakan Phase 1 secara bertahap:
> 
> 1. Environment audit.
> 2. Laravel initialization.
> 3. Database connection.
> 4. Frontend foundation.
> 5. Design system.
> 6. Routing.
> 7. Authentication.
> 8. Map foundation.
> 9. Monitoring foundation.
> 10. Testing.
> 11. Documentation.
> 
> Setelah setiap kelompok pekerjaan, lakukan verifikasi sebelum melanjutkan.
> 
> Jika ada dependency yang gagal dipasang, jangan mengganti stack secara sepihak.
> 
> Jika ada risiko terhadap database atau aplikasi lama, hentikan tindakan terkait dan laporkan.
> 
> Jangan melakukan deployment production.
> 
> Jangan menghapus aplikasi lama.
> 
> Jangan memulai Phase 2 secara otomatis.
> 
> # 18. FINAL INSTRUCTION
> 
> Mulai implementasi Phase 1 sekarang.
> 
> Buat direktori `seacast-prigi-laravel/` sebagai proyek baru yang terisolasi dari aplikasi lama.
> 
> Bangun fondasi Laravel yang benar-benar berfungsi, bukan sekadar dokumentasi atau mockup.
> 
> Prioritaskan kualitas arsitektur, keamanan database, konsistensi design system, dan kesiapan untuk migrasi modul ilmiah pada fase selanjutnya.
> 
> Setelah semua acceptance criteria diuji, buat laporan implementasi lengkap.
> 
> **BERHENTI SETELAH PHASE 1 SELESAI. TUNGGU PERSETUJUAN PENGGUNA SEBELUM MEMULAI PHASE 2.**

#### Prompt #112 — `2026-11-04 16:38:13 WIB` (Step `8704`, Baris Log `8706`)

![Bukti Screenshot Prompt #112](prompt_screenshots/prompt_112.png)

> # SEACAST PRIGI V3 — PHASE 1.1
> ## SURGICAL REMEDIATION, INDEPENDENT VERIFICATION & LEGACY SERVER SHUTDOWN
> 
> **Project:** SEACAST PRIGI V3  
> **Phase:** 1.1 — Remediation & Verification  
> **Priority:** Critical  
> **Execution Mode:** Surgical Optimization  
> **Target Architecture:** Laravel 13 Modular Monolith  
> **Database:** PostgreSQL 17.11 + PostGIS 3.6.2  
> **Scientific Engine:** Python (retained)  
> **Status:** Authorized to execute Phase 1.1 only
> 
> ---
> 
> # 1. MANDAT UTAMA
> 
> Lakukan audit langsung terhadap source code aktual proyek Laravel berdasarkan seluruh laporan Phase 0 dan Phase 1 yang tersedia di:
> 
> `docs/migration/`
> 
> Gunakan seluruh dokumen sebagai referensi, terutama:
> 
> - PHASE_0_FINAL_RECONCILIATION.md
> - PHASE_1_IMPLEMENTATION_REPORT.md
> - PHASE_1_CHANGELOG.md
> - PHASE_1_TEST_REPORT.md
> - PHASE_1_ENVIRONMENT_SETUP.md
> - PHASE_1_KNOWN_LIMITATIONS.md
> - DATABASE_POSTGIS_AUDIT.md
> - SCIENTIFIC_INTEGRITY_AUDIT.md
> - API_CONTRACT_INVENTORY.md
> - LARAVEL_TARGET_ARCHITECTURE.md
> - MIGRATION_RISK_REGISTER.md
> - MIGRATION_ROADMAP.md
> 
> Jangan menganggap laporan sebelumnya otomatis benar. Verifikasi seluruh klaim terhadap implementasi aktual.
> 
> Terdapat dua sasaran pekerjaan:
> 
> **A. Memperbaiki temuan keamanan dan ketidakkonsistenan Phase 1.**
> 
> **B. Menghentikan server dan proses runtime aplikasi lama yang menggunakan Next.js/Node.js, tanpa menghapus source code atau merusak lingkungan Windows.**
> 
> Jangan membangun ulang proyek dari awal. Pertahankan seluruh pekerjaan Phase 1 yang sudah benar.
> 
> # 2. ATURAN KESELAMATAN EKSEKUSI
> 
> Aturan ini wajib dipatuhi:
> 
> 1. Jangan menghapus direktori aplikasi lama.
> 2. Jangan menghapus source code Next.js.
> 3. Jangan menghapus database, tabel, data, atau indeks PostGIS.
> 4. Jangan menjalankan `migrate:fresh`, `db:wipe`, `DROP`, `TRUNCATE`, atau mass DELETE.
> 5. Jangan mengubah baseline ilmiah yang sudah dikunci tanpa bukti dan persetujuan.
> 6. Jangan mengganti konfigurasi global Windows tanpa kebutuhan yang jelas.
> 7. Jangan menghentikan seluruh proses `node.exe` secara membabi buta.
> 8. Jangan menghapus instalasi Node.js dari Windows pada tahap ini.
> 9. Jangan mengubah atau merusak kebutuhan build frontend Laravel.
> 10. Jangan melakukan deployment produksi.
> 11. Jangan memulai Phase 2.
> 12. Jangan mengklaim tes berhasil tanpa benar-benar menjalankannya.
> 
> Jika menemukan masalah yang berpotensi menyebabkan kehilangan data, berhenti dan laporkan sebelum melakukan tindakan.
> 
> # 3. PEKERJAAN A — AUDIT DAN REMEDIASI DATABASE SECURITY
> 
> ## 3.1 Audit koneksi aktual
> 
> Periksa:
> 
> - `.env`
> - `config/database.php`
> - Seluruh definisi koneksi PostgreSQL.
> - Service dan repository yang mengakses database.
> - Model Eloquent.
> - Raw SQL dan query PostGIS.
> - Database user yang benar-benar digunakan Laravel.
> 
> Identifikasi apakah Laravel masih menggunakan akun administratif `postgres` atau akun dengan hak tulis.
> 
> Jangan menampilkan password atau kredensial database ke laporan.
> 
> ## 3.2 Implementasi akun read-only
> 
> Targetnya adalah koneksi khusus Laravel untuk membaca data ilmiah.
> 
> Buat rekomendasi dan implementasi akun database khusus dengan prinsip least privilege:
> 
> - CONNECT pada database yang dibutuhkan.
> - USAGE pada schema yang dibutuhkan.
> - SELECT pada tabel dan sequence yang memang diperlukan.
> - Tidak memiliki INSERT.
> - Tidak memiliki UPDATE.
> - Tidak memiliki DELETE.
> - Tidak memiliki TRUNCATE.
> - Tidak memiliki CREATE atau ALTER.
> - Tidak memiliki hak superuser.
> - Tidak memiliki hak untuk memberikan privilege kepada pengguna lain.
> 
> Jangan mengubah kepemilikan tabel atau privilege akun lain tanpa alasan dan persetujuan.
> 
> Jika akun read-only belum tersedia, jangan diam-diam menggunakan akun administratif sebagai pengganti.
> 
> Siapkan proses provisioning yang aman. Jangan menuliskan password ke script, log, atau laporan.
> 
> ## 3.3 Verifikasi read-only secara nyata
> 
> Jalankan pemeriksaan privilege database dan uji operasi tulis pada tabel uji yang aman.
> 
> Jika pengujian dilakukan pada tabel ilmiah, pastikan operasi tersebut gagal sebelum ada perubahan data. Gunakan transaksi dan rollback jika metode pengujian memang memerlukan transaksi.
> 
> Buktikan bahwa:
> 
> - SELECT berhasil.
> - INSERT ditolak.
> - UPDATE ditolak.
> - DELETE ditolak.
> - Perubahan skema ditolak.
> 
> Jangan hanya mengandalkan konfigurasi Laravel atau nama koneksi `pgsql_readonly`.
> 
> Bukti harus berasal dari privilege PostgreSQL yang aktual.
> 
> # 4. PEKERJAAN B — AUTHENTICATION DAN AUTHORIZATION SECURITY
> 
> Audit sistem autentikasi yang sudah dibangun.
> 
> Periksa:
> 
> - Session authentication.
> - Password hashing.
> - CSRF protection.
> - Login rate limiting.
> - Middleware.
> - Logout.
> - Session regeneration.
> - Route protection.
> - Role dan permission.
> - Akun demo.
> - Seeder.
> 
> ## 4.1 Akun demo
> 
> Empat persona demo dengan password bawaan tidak boleh otomatis menjadi akun produksi.
> 
> Pisahkan:
> 
> - Local development.
> - Testing.
> - Production.
> 
> Pastikan seeder demo hanya dapat dijalankan secara eksplisit di lingkungan non-production.
> 
> Tambahkan pengaman agar konfigurasi produksi menolak penggunaan kredensial demo yang diketahui.
> 
> Jangan menghapus akun atau data yang mungkin sedang digunakan tanpa pemeriksaan.
> 
> ## 4.2 Role-based authorization
> 
> Periksa apakah empat persona benar-benar mempunyai hak akses berbeda.
> 
> Jangan menganggap autentikasi berhasil berarti otorisasi sudah benar.
> 
> Implementasikan policy atau middleware sesuai kebutuhan aktual.
> 
> Jika role belum didefinisikan secara jelas, dokumentasikan kebutuhan dan jangan menciptakan hak akses yang tidak didukung spesifikasi.
> 
> Uji:
> 
> - Pengunjung tanpa login.
> - Pengguna yang sudah login.
> - Pengguna dengan role berbeda.
> - Pengguna yang mencoba mengakses fitur di luar kewenangannya.
> 
> # 5. PEKERJAAN C — MONITORING API SECURITY
> 
> Audit endpoint:
> 
> `/api/monitoring`
> 
> Pastikan endpoint tidak membocorkan:
> 
> - Password.
> - Environment variables.
> - Database credentials.
> - Secret key.
> - Absolute server paths.
> - Informasi internal yang tidak diperlukan.
> - Detail error stack trace.
> 
> Pisahkan informasi monitoring publik dan diagnostik administrator.
> 
> Jika endpoint memberikan informasi internal, wajib dilindungi dengan autentikasi dan otorisasi yang sesuai.
> 
> Pastikan:
> 
> - APP_DEBUG=false untuk production.
> - Error response tidak membocorkan stack trace.
> - Rate limiting diterapkan bila diperlukan.
> - Informasi status database tidak memberikan akses ke data sensitif.
> 
> Uji akses dari pengguna tanpa autentikasi dan pengguna yang berwenang.
> 
> # 6. PEKERJAAN D — REKONSILIASI SCIENTIFIC BASELINE
> 
> Periksa seluruh dokumen ilmiah dan implementasi.
> 
> Jangan mengubah nilai baseline hanya untuk menyamakan dokumen.
> 
> Gunakan hasil database aktual sebagai sumber utama jika dapat diverifikasi.
> 
> ## 6.1 Grid dan cakupan spasial
> 
> Baseline yang harus dipertahankan:
> 
> - Canonical grid: 8.129 polygon.
> - CRS: EPSG:4326.
> - Grid resolution: 0.10°.
> - Bounding box: Lon 102.50–126.50°E.
> - Latitude: -14.00 hingga -6.80°.
> - Valid geometry: 100% berdasarkan audit sebelumnya.
> - GiST index: `idx_canonical_grids_geom`.
> 
> Verifikasi dengan query aktual.
> 
> Bedakan extent asli hasil `ST_Extent` dengan bounding box yang dibulatkan untuk dokumentasi.
> 
> ## 6.2 Model Albakor
> 
> Baseline model:
> 
> - MaxEnt.
> - Random Forest.
> - GLM.
> 
> Evaluasi terdahulu menunjukkan MaxEnt Albakor memiliki bobot 0 karena performa proxy evaluation mendekati random.
> 
> Jangan mengganti GLM menjadi GAM tanpa bukti source code dan file evaluasi aktual.
> 
> Jangan mengubah bobot ensemble secara manual.
> 
> ## 6.3 Jadwal inferensi
> 
> Periksa perbedaan jadwal:
> 
> - Inventaris lama: 04.00 WIB.
> - Blueprint scheduler: 02.00 UTC atau 09.00 WIB.
> 
> Identifikasi jadwal yang benar-benar berjalan atau dikonfigurasi.
> 
> Jangan membuat scheduler aktif jika integrasi Python belum siap.
> 
> Dokumentasikan satu jadwal target dan status implementasi aktual.
> 
> ## 6.4 Basemap
> 
> Periksa perbedaan antara:
> 
> - CartoDB Dark Matter.
> - CartoDB Positron.
> 
> Tetapkan satu basemap sebagai standar utama sesuai desain Scientific Ocean Intelligence Platform.
> 
> Jangan mengubah desain secara keseluruhan.
> 
> Pastikan sumber tile dapat diakses dan konfigurasi tidak menggunakan URL yang tidak valid.
> 
> ## 6.5 Integritas data ilmiah
> 
> Pertahankan baseline berikut:
> 
> - daily_predictions: 8.129 baris untuk tanggal 2026-11-03.
> - grid_monthly_predictions: 97.548 baris.
> - prigi_port_landings: 132 catatan bulanan.
> - prigi_fleet_by_gt: 3 baris agregasi yang merepresentasikan 1.269 kapal.
> 
> Jangan menyebut tiga baris armada sebagai tiga kapal.
> 
> Pastikan CPUE tetap diberi label proksi nominal, bukan CPUE terstandarisasi.
> 
> Pastikan data spasial Time Machine hanya disebut mencakup 12 bulan tahun 2025, sementara data pendaratan memiliki rentang 2015–2025.
> 
> Pastikan fallback oseanografi tetap disebut sebagai simulasi terkalibrasi lokal, bukan sinkronisasi BMKG live.
> 
> # 7. PEKERJAAN E — LEGACY SERVER SHUTDOWN
> 
> Saya menginstruksikan penghentian server aplikasi lama yang menggunakan Next.js/Node.js.
> 
> Tujuan: menghentikan runtime aplikasi lama agar tidak terus berjalan bersamaan dengan Laravel.
> 
> **PENTING: HENTIKAN SERVER, BUKAN MENGHAPUS SOURCE CODE ATAU MENGUNINSTAL NODE.JS.**
> 
> ## 7.1 Identifikasi proses
> 
> Periksa:
> 
> - Direktori aplikasi lama.
> - Terminal yang menjalankan `npm run dev`.
> - Proses `next dev`.
> - Proses `next start`.
> - Proses Node.js yang menjalankan aplikasi lama.
> - Port yang digunakan aplikasi lama, misalnya 3000 atau port lain yang ditemukan aktual.
> 
> Gunakan pemeriksaan proses Windows PowerShell seperti:
> 
> `Get-CimInstance Win32_Process`
> 
> Periksa CommandLine, ExecutablePath, ProcessId, dan hubungan proses dengan direktori proyek lama.
> 
> Jangan menghentikan proses hanya karena nama executable-nya `node.exe`.
> 
> Identifikasi terlebih dahulu apakah proses benar-benar milik aplikasi SEACAST lama.
> 
> ## 7.2 Penghentian server
> 
> Setelah identitas proses terverifikasi:
> 
> 1. Hentikan server melalui terminal atau proses induknya secara graceful.
> 2. Jika graceful shutdown gagal, hentikan PID spesifik yang sudah diverifikasi.
> 3. Jangan menggunakan perintah mass kill seperti `taskkill /F /IM node.exe`.
> 4. Jangan menghentikan proses Node.js milik aplikasi lain.
> 5. Jangan menghentikan service Windows yang tidak terkait.
> 6. Jangan menghapus folder `.next`, `node_modules`, package files, atau source code lama.
> 
> Jika ada beberapa instance, identifikasi dan hentikan hanya instance SEACAST lama.
> 
> ## 7.3 Verifikasi shutdown
> 
> Setelah penghentian:
> 
> - Pastikan proses Next.js lama sudah tidak berjalan.
> - Pastikan port aplikasi lama tidak lagi LISTENING.
> - Pastikan tidak ada proses induk yang otomatis menghidupkan kembali server.
> - Pastikan aplikasi Laravel tidak ikut berhenti.
> - Pastikan database PostgreSQL dan PostGIS tetap berjalan.
> - Pastikan proses Python yang tidak terkait tidak dihentikan.
> 
> Lampirkan:
> 
> - PID sebelum shutdown.
> - CommandLine proses yang telah diidentifikasi.
> - Port sebelum shutdown.
> - Tindakan penghentian.
> - Status port sesudah shutdown.
> - Status proses sesudah shutdown.
> 
> Jika server lama ternyata tidak berjalan, laporkan `ALREADY STOPPED`. Jangan membuat klaim seolah-olah berhasil menghentikan proses yang tidak ada.
> 
> ## 7.4 Node.js dan Laravel
> 
> Jangan menghapus Node.js dari Windows pada tahap ini.
> 
> Laravel dapat menggunakan Vite untuk build aset frontend, yang mungkin membutuhkan Node.js atau Bun pada saat development/build.
> 
> Pisahkan dengan tegas:
> 
> - Node.js sebagai runtime aplikasi lama: harus dihentikan.
> - Node.js sebagai tooling build frontend Laravel: hanya dipertahankan jika benar-benar diperlukan.
> - Node.js sebagai service produksi Laravel: tidak boleh menjadi ketergantungan runtime backend.
> 
> Dokumentasikan kebutuhan Node/Bun aktual pada proyek Laravel.
> 
> Target arsitektur backend tetap PHP/Laravel.
> 
> # 8. PEKERJAAN F — REGRESSION TESTING
> 
> Jalankan ulang seluruh pengujian Phase 1.
> 
> Jangan hanya menyalin hasil tes lama.
> 
> Tambahkan pengujian untuk:
> 
> 1. Database read-only.
> 2. Penolakan operasi INSERT.
> 3. Penolakan UPDATE.
> 4. Penolakan DELETE.
> 5. Proteksi endpoint monitoring.
> 6. Proteksi akun demo.
> 7. Role-based authorization.
> 8. Session security.
> 9. Route protection.
> 10. Laravel application boot.
> 11. PostGIS connectivity.
> 12. Grid count.
> 13. Monitoring health.
> 14. MapLibre rendering.
> 15. Tidak ada perubahan data database.
> 16. Tidak ada perubahan source code aplikasi lama.
> 17. Server Next.js lama benar-benar berhenti.
> 18. Laravel tetap berjalan setelah legacy shutdown.
> 
> Jalankan seluruh tes menggunakan environment yang sesuai.
> 
> Laporkan:
> 
> - Total tests.
> - Total assertions.
> - Passed.
> - Failed.
> - Skipped.
> - Error details.
> - Command yang benar-benar dijalankan.
> 
> Jangan mengubah tes menjadi lebih longgar hanya untuk memperoleh status PASS.
> 
> # 9. PEKERJAAN G — PEMERIKSAAN ARSITEKTUR
> 
> Pastikan proyek Laravel tetap menggunakan:
> 
> - Laravel 13.
> - PHP 8.3+.
> - Blade.
> - Livewire 4.
> - Alpine.js.
> - Tailwind CSS.
> - MapLibre GL JS.
> - PostgreSQL 17.11.
> - PostGIS 3.6.2.
> - Python scientific engine.
> 
> Pertahankan Modular Monolith.
> 
> Tidak boleh ada Next.js atau React sebagai framework aplikasi target.
> 
> Jangan menghapus kebutuhan MapLibre atau JavaScript client-side yang memang diperlukan untuk visualisasi peta.
> 
> Jangan melakukan migrasi fitur Phase 2 pada tahap ini.
> 
> # 10. OUTPUT WAJIB
> 
> Buat laporan baru di:
> 
> `docs/migration/`
> 
> Dengan nama:
> 
> 1. `PHASE_1_1_REMEDIATION_REPORT.md`
> 2. `PHASE_1_1_SECURITY_AUDIT.md`
> 3. `PHASE_1_1_DATABASE_READONLY_VERIFICATION.md`
> 4. `PHASE_1_1_SCIENTIFIC_BASELINE_RECONCILIATION.md`
> 5. `PHASE_1_1_LEGACY_SERVER_SHUTDOWN_REPORT.md`
> 6. `PHASE_1_1_REGRESSION_TEST_REPORT.md`
> 7. `PHASE_1_1_FINAL_READINESS.md`
> 
> Setiap laporan harus membedakan:
> 
> - VERIFIED: benar-benar dibuktikan.
> - FIXED: masalah telah diperbaiki dan diuji.
> - NOT VERIFIED: belum memiliki bukti.
> - NOT APPLICABLE: tidak relevan.
> - BLOCKED: tidak dapat dilanjutkan karena hambatan.
> 
> Sertakan bukti aktual berupa:
> 
> - Potongan kode yang relevan.
> - Hasil query database.
> - Output PowerShell.
> - Hasil pengujian.
> - Daftar file yang berubah.
> - Daftar konfigurasi yang berubah.
> - Perbandingan sebelum dan sesudah.
> - Penjelasan risiko yang masih tersisa.
> 
> Jangan mencantumkan password, secret, token, atau informasi autentikasi sensitif dalam laporan.
> 
> # 11. ACCEPTANCE CRITERIA
> 
> Phase 1.1 hanya boleh dinyatakan selesai apabila:
> 
> - [ ] Akun database Laravel telah menggunakan privilege minimum yang terverifikasi.
> - [ ] Operasi tulis terhadap data ilmiah ditolak oleh PostgreSQL.
> - [ ] Kredensial demo tidak dapat digunakan sebagai kredensial produksi.
> - [ ] Otorisasi dan akses monitoring telah diuji.
> - [ ] Ketidakkonsistenan baseline ilmiah telah direkonsiliasi atau dinyatakan sebagai unresolved.
> - [ ] Seluruh regression tests telah dijalankan ulang.
> - [ ] Tidak ada perubahan data atau skema database yang tidak diizinkan.
> - [ ] Source code aplikasi lama tetap utuh.
> - [ ] Server Next.js lama telah berhenti atau terbukti memang sudah tidak berjalan.
> - [ ] Tidak ada proses Node.js lain yang dihentikan secara tidak sengaja.
> - [ ] Aplikasi Laravel tetap dapat dijalankan.
> - [ ] Seluruh bukti dan laporan tersedia.
> 
> Jika ada satu temuan kritis yang belum selesai, status akhir harus `NOT READY`.
> 
> Jangan mengubah status menjadi PASS hanya untuk memenuhi target.
> 
> # 12. BATAS AKHIR PEKERJAAN
> 
> Setelah seluruh pekerjaan selesai:
> 
> 1. Hentikan implementasi.
> 2. Jangan mulai Phase 2.
> 3. Jangan membangun Core Radar Engine.
> 4. Jangan mengaktifkan integrasi Python otomatis.
> 5. Jangan menghapus aplikasi lama.
> 6. Jangan melakukan deployment.
> 7. Sajikan ringkasan hasil aktual.
> 8. Tampilkan semua masalah yang belum selesai.
> 9. Berikan rekomendasi keputusan kelanjutan.
> 
> **Tunggu persetujuan eksplisit saya sebelum memasuki Phase 2.**
> 
> ---
> 
> # INSTRUKSI EKSEKUSI
> 
> Mulai dengan audit source code aktual dan identifikasi proses server lama.
> 
> Kerjakan secara berurutan dan aman.
> 
> Prioritaskan penghentian server lama tanpa mengganggu proses lain, kemudian lakukan remediasi keamanan dan verifikasi.
> 
> Jangan mengarang hasil, jangan melewati pengujian, dan jangan menyatakan berhasil sebelum terdapat bukti aktual.
> 
> **Target akhir: SEACAST PRIGI V3 memiliki fondasi Laravel yang terverifikasi, database ilmiah terlindungi, dan tidak lagi menjalankan server aplikasi lama berbasis Next.js.**

#### Prompt #113 — `2026-11-04 17:09:11 WIB` (Step `8945`, Baris Log `8947`)

![Bukti Screenshot Prompt #113](prompt_screenshots/prompt_113.png)

> # SEACAST PRIGI V3
> # PHASE 2 — CORE RADAR ENGINE & DYNAMIC FILTER
> ## Scientific Computation Integration, Spatial Intelligence & Radar Visualization
> 
> **Project:** SEACAST PRIGI V3  
> **Phase:** 2 — Core Radar Engine & Dynamic Filter  
> **Execution Mode:** Structured Implementation / Scientific-First Engineering  
> **Priority:** High  
> **Target Framework:** Laravel 13.40.0  
> **Backend Runtime:** PHP 8.3.36  
> **Scientific Computation:** Python  
> **Spatial Database:** PostgreSQL 17.11 + PostGIS 3.6.2  
> **Frontend:** Blade + Livewire 4 + Alpine.js + Tailwind CSS  
> **Map Engine:** MapLibre GL JS  
> **Architecture:** Modular Monolith  
> **Timezone:** Asia/Jakarta (WIB)
> 
> **Authorization:** User has explicitly authorized Phase 2 implementation.
> 
> ---
> 
> # 1. MANDAT UTAMA
> 
> Mulai implementasi Phase 2 SEACAST PRIGI V3 dengan fokus membangun mesin analisis spasial dan oseanografi yang menjadi inti platform.
> 
> Phase 2 bukan pekerjaan redesign homepage.
> 
> Fokus utamanya adalah memindahkan dan mengintegrasikan kemampuan analisis ilmiah ke arsitektur Laravel baru tanpa merusak metodologi, parameter, data, maupun hasil ilmiah yang sudah ditetapkan pada sistem sebelumnya.
> 
> Target utama:
> 
> 1. Scientific Data Access Layer.
> 2. Oceanographic Data Engine.
> 3. Python Scientific Computation Bridge.
> 4. Species Habitat Prediction Engine.
> 5. Habitat Suitability Index (HSI).
> 6. Dynamic Ocean Management Engine.
> 7. Bycatch Risk Classification Engine.
> 8. Dynamic Filter System.
> 9. Core Radar API.
> 10. MapLibre Spatial Visualization.
> 11. Scientific Validation and Regression Testing.
> 
> **Prinsip utama:**
> 
> > Every radar result must be traceable to its source data, model version, parameters, computation timestamp, and scientific classification logic.
> 
> Jangan membuat visualisasi yang terlihat ilmiah tetapi menggunakan angka statis, data dummy, atau hasil simulasi yang tidak diberi label.
> 
> ---
> 
> # 2. WAJIB: SKILL DISCOVERY DAN SKILL UTILIZATION
> 
> Sebelum menyentuh source code, lakukan pemeriksaan Skills dan kemampuan agent yang tersedia pada workspace Antigravity.
> 
> Cari dan identifikasi Skills yang relevan untuk:
> 
> - Laravel architecture and backend engineering.
> - PHP application development.
> - Python scientific computing.
> - Geospatial analysis and PostGIS.
> - GIS and spatial database engineering.
> - Remote sensing and oceanographic data processing.
> - Machine learning and ensemble modeling.
> - Scientific software testing.
> - Frontend engineering and interactive mapping.
> - Security and application architecture.
> 
> Periksa lokasi Skill atau konfigurasi agent yang benar-benar tersedia pada workspace, misalnya direktori konfigurasi `.agent/`, `.agents/`, atau lokasi Skill yang ditemukan melalui dokumentasi workspace.
> 
> Ketentuan:
> 
> 1. Gunakan hanya Skill yang benar-benar ditemukan dan dapat dibaca.
> 2. Baca instruksi Skill sebelum menggunakannya.
> 3. Pilih Skill sesuai pekerjaan yang sedang dikerjakan.
> 4. Jika Skill mendukung workflow tertentu, ikuti workflow tersebut.
> 5. Jangan membuat klaim telah menggunakan Skill yang tidak tersedia.
> 6. Jangan menginstal Skill atau dependency eksternal tanpa kebutuhan dan pemeriksaan keamanan.
> 7. Jika tidak tersedia Skill yang relevan, dokumentasikan sebagai `SKILL NOT AVAILABLE` dan lanjutkan menggunakan engineering best practices.
> 
> Buat inventaris:
> 
> `docs/migration/PHASE_2_SKILL_USAGE_REGISTER.md`
> 
> Format:
> 
> | Skill | Lokasi | Relevansi | Subphase Penggunaan | Status |
> |---|---|---|---|---|
> | Nama aktual | Path aktual | Alasan | Tahapan | Used / Unavailable |
> 
> Jika tersedia beberapa Skill, jangan memaksakan semuanya ke seluruh pekerjaan. Gunakan secara selektif berdasarkan tugas.
> 
> ---
> 
> # 3. REFERENSI WAJIB DAN BASELINE
> 
> Baca seluruh dokumen berikut sebelum implementasi:
> 
> ## 3.1 Phase 0
> 
> - `MIGRATION_EXECUTIVE_SUMMARY.md`
> - `CURRENT_SYSTEM_INVENTORY.md`
> - `API_CONTRACT_INVENTORY.md`
> - `DATABASE_POSTGIS_AUDIT.md`
> - `SCIENTIFIC_INTEGRITY_AUDIT.md`
> - `PYTHON_ENGINE_INVENTORY.md`
> - `FRONTEND_COMPONENT_INVENTORY.md`
> - `LARAVEL_TARGET_ARCHITECTURE.md`
> - `MIGRATION_ROADMAP.md`
> - `MIGRATION_RISK_REGISTER.md`
> - `PHASE_0_FINAL_RECONCILIATION.md`
> 
> ## 3.2 Phase 1 dan 1.1
> 
> - `PHASE_1_IMPLEMENTATION_REPORT.md`
> - `PHASE_1_CHANGELOG.md`
> - `PHASE_1_TEST_REPORT.md`
> - `PHASE_1_ENVIRONMENT_SETUP.md`
> - `PHASE_1_KNOWN_LIMITATIONS.md`
> - `PHASE_1_1_REMEDIATION_REPORT.md`
> - `PHASE_1_1_SECURITY_AUDIT.md`
> - `PHASE_1_1_DATABASE_READONLY_VERIFICATION.md`
> - `PHASE_1_1_SCIENTIFIC_BASELINE_RECONCILIATION.md`
> - `PHASE_1_1_LEGACY_SERVER_SHUTDOWN_REPORT.md`
> - `PHASE_1_1_REGRESSION_TEST_REPORT.md`
> - `PHASE_1_1_FINAL_READINESS.md`
> 
> Jika ada dokumen yang belum ditemukan, jangan mengarang isinya. Catat dokumen yang tidak tersedia dan gunakan sumber aktual yang masih ada.
> 
> ## 3.3 Scientific baseline terkunci
> 
> Baseline berikut harus dipertahankan:
> 
> **Database:**
> 
> - PostgreSQL 17.11.
> - PostGIS 3.6.2.
> - Canonical grids: 8,129 polygon.
> - EPSG:4326.
> - Grid resolution: 0.10°.
> - Spatial GiST index: `idx_canonical_grids_geom`.
> - Bounding box: Lon 102.50–126.50°E; Lat -14.00 hingga -6.80°.
> 
> **Data aktual yang telah diaudit:**
> 
> | Dataset | Baseline |
> |---|---:|
> | `canonical_grids` | 8,129 rows |
> | `daily_predictions` | 8,129 rows untuk 2026-11-03 |
> | `grid_monthly_predictions` | 97,548 rows |
> | `prigi_port_landings` | 132 monthly records |
> | `prigi_fleet_by_gt` | 3 aggregated rows |
> | Total armada terwakili | 1,269 vessels |
> 
> Jangan menyamakan 3 baris agregasi armada dengan 3 kapal.
> 
> **Species:**
> 
> - Cakalang.
> - Madidihang.
> - Albakor.
> 
> **Model baseline:**
> 
> | Species | MaxEnt | Random Forest | GLM | AUC | TSS |
> |---|---:|---:|---:|---:|---:|
> | Cakalang | 0.320 | 0.355 | 0.325 | 0.795 | 0.630 |
> | Madidihang | 0.295 | 0.365 | 0.340 | 0.784 | 0.606 |
> | Albakor | 0.000 | 0.517 | 0.483 | 0.860 | 0.743 |
> 
> Albakor MaxEnt weight 0.000 harus dipertahankan berdasarkan evaluasi proxy dengan AUC 0.507.
> 
> Jangan mengganti GLM dengan GAM atau mengubah bobot ensemble tanpa bukti metodologis dan persetujuan eksplisit.
> 
> **Oceanographic limitations:**
> 
> - Data spasial bulanan mencakup 12 bulan tahun 2025.
> - Data pendaratan bulanan mencakup Januari 2015–Desember 2025.
> - Jangan mengklaim seluruh 132 bulan memiliki spatial predictions.
> - Fallback oseanografi lokal harus tetap diberi label simulasi terkalibrasi.
> - Jangan mengklaim live BMKG synchronization tanpa bukti koneksi resmi.
> - Particle flow yang tidak berasal dari observasi aktual harus diberi label simulasi.
> 
> ---
> 
> # 4. ATURAN KESELAMATAN DAN ARSITEKTUR
> 
> Aturan berikut tidak boleh dilanggar:
> 
> 1. Jangan menghapus direktori `web/`.
> 2. Jangan menghidupkan kembali server Next.js lama.
> 3. Jangan menjalankan backend aplikasi berbasis Node.js.
> 4. Jangan menghapus instalasi Node.js yang mungkin dibutuhkan untuk build aset.
> 5. Jangan mengubah struktur tabel ilmiah yang sudah ada.
> 6. Jangan menjalankan `migrate:fresh`.
> 7. Jangan menjalankan `db:wipe`.
> 8. Jangan menggunakan `DROP TABLE`, `TRUNCATE`, atau mass DELETE.
> 9. Jangan memberikan hak tulis kepada `seacast_readonly`.
> 10. Jangan mengganti data sumber dengan dummy.
> 11. Jangan mengubah baseline ilmiah secara diam-diam.
> 12. Jangan mengklaim model berhasil hanya berdasarkan HTTP 200.
> 13. Jangan membuat hasil prediksi palsu jika Python engine gagal.
> 14. Jangan menjalankan scheduler inferensi otomatis tanpa pengujian dan persetujuan terpisah.
> 15. Jangan melakukan deployment produksi.
> 
> ## 4.1 Pemisahan database access
> 
> Pertahankan koneksi:
> 
> `seacast_readonly`
> 
> Koneksi tersebut khusus untuk membaca tabel ilmiah sumber.
> 
> Jika Phase 2 membutuhkan penyimpanan hasil komputasi, lakukan desain terpisah untuk data turunan yang dimiliki aplikasi.
> 
> Target konseptual:
> 
> - `public` atau schema sumber yang sudah ada: tetap tidak dapat dimodifikasi oleh aplikasi.
> - `seacast_runtime`: schema terpisah untuk metadata eksekusi, job, dan hasil turunan apabila memang diperlukan.
> 
> Jangan langsung membuat schema baru sebelum memeriksa struktur database, hak akses, dan kebutuhan penyimpanan aktual.
> 
> Jika dibutuhkan akun penulis khusus, buat dengan privilege minimum dan batasi pada schema runtime yang disetujui.
> 
> Tidak boleh ada privilege write terhadap tabel ilmiah sumber.
> 
> Semua perubahan schema aplikasi harus melalui migration Laravel yang terkontrol dan reversible.
> 
> ---
> 
> # 5. TARGET ARCHITECTURE
> 
> Pertahankan pembagian tanggung jawab:
> 
> ## Laravel
> 
> Bertanggung jawab untuk:
> 
> - Application orchestration.
> - Authentication dan authorization.
> - Request validation.
> - API.
> - Scientific data access.
> - Job management.
> - Result persistence.
> - Dynamic filter state.
> - Map data delivery.
> - Logging dan audit trail.
> 
> ## Python
> 
> Bertanggung jawab untuk:
> 
> - Scientific preprocessing.
> - Species prediction.
> - Model inference.
> - Ensemble calculation.
> - HSI calculation.
> - Spatial analytical operations yang sudah tersedia.
> - Scientific validation.
> - Output terstruktur.
> 
> ## PostgreSQL/PostGIS
> 
> Bertanggung jawab untuk:
> 
> - Canonical spatial grid.
> - Spatial queries.
> - Oceanographic data access.
> - Spatial indexing.
> - Runtime-derived result storage apabila dibutuhkan.
> 
> ## MapLibre
> 
> Bertanggung jawab untuk:
> 
> - Spatial visualization.
> - Layer management.
> - Grid interaction.
> - Radar visualization.
> - Dynamic filter rendering.
> - Legend dan tooltip.
> 
> Laravel adalah satu-satunya framework aplikasi backend.
> 
> Python tetap menjadi mesin komputasi ilmiah, bukan framework aplikasi.
> 
> ---
> 
> # 6. IMPLEMENTATION ROADMAP
> 
> Laksanakan Phase 2 secara berurutan.
> 
> Jangan mengerjakan seluruh modul sekaligus tanpa pengujian setiap tahapan.
> 
> ## PHASE 2.0 — FORENSIC SOURCE AUDIT & ENGINE DISCOVERY
> 
> Sebelum implementasi:
> 
> 1. Periksa seluruh source code Laravel.
> 2. Periksa seluruh script Python yang tersedia.
> 3. Periksa file model dan konfigurasi.
> 4. Periksa dataset dan metadata.
> 5. Periksa dependency Python dan lockfile.
> 6. Periksa API lama melalui dokumentasi kontrak.
> 7. Periksa komponen MapLibre yang sudah tersedia.
> 8. Identifikasi fungsi yang sudah aktif, parsial, placeholder, atau belum tersedia.
> 
> Buat peta hubungan:
> 
> `Laravel Request → Service → Python Engine → PostGIS → Result → API → MapLibre`
> 
> Identifikasi semua bagian yang dapat dipakai ulang.
> 
> Jangan menulis ulang script Python jika implementasi aktual sudah tersedia dan dapat divalidasi.
> 
> Periksa kompatibilitas Python secara aktual. Jangan mengasumsikan seluruh dependency mendukung Python 3.14.7.
> 
> Jika ada dependency yang tidak kompatibel, dokumentasikan versi yang dibutuhkan. Jangan melakukan upgrade atau downgrade global tanpa rencana dan persetujuan.
> 
> **Output:**
> 
> `docs/migration/PHASE_2_0_ENGINE_DISCOVERY.md`
> 
> Acceptance criteria:
> 
> - Inventaris Python selesai.
> - Semua input dan output engine teridentifikasi.
> - Model dan dependency teridentifikasi.
> - Data source dan batasan data terdokumentasi.
> - Tidak ada perubahan database.
> - Tidak ada perubahan baseline.
> 
> ## PHASE 2.1 — SCIENTIFIC DATA ACCESS LAYER
> 
> Bangun lapisan akses data ilmiah Laravel.
> 
> Struktur modular yang direkomendasikan:
> 
> `app/Domain/ScientificData/`
> 
> `app/Domain/Oceanography/`
> 
> `app/Domain/Species/`
> 
> `app/Domain/Radar/`
> 
> `app/Domain/DynamicOceanManagement/`
> 
> `app/Domain/Bycatch/`
> 
> `app/Infrastructure/Python/`
> 
> `app/Infrastructure/Geospatial/`
> 
> Gunakan repository dan service hanya ketika memiliki tanggung jawab yang jelas. Hindari abstraksi berlebihan.
> 
> Buat data access layer untuk:
> 
> - Canonical grids.
> - Daily predictions.
> - Monthly predictions.
> - SST.
> - Chlorophyll-a.
> - Ocean currents.
> - Wind.
> - Bathymetry.
> - Landings.
> - Fleet aggregation.
> 
> Nama tabel dan kolom wajib diambil dari database aktual.
> 
> Jangan mengasumsikan struktur kolom berdasarkan nama dataset.
> 
> Gunakan:
> 
> - Eloquent untuk relasi dan entitas standar.
> - Parameterized SQL untuk operasi PostGIS.
> - Pagination atau bounded queries.
> - Spatial index.
> - Query profiling untuk operasi berat.
> 
> Gunakan operasi PostGIS yang sesuai, seperti:
> 
> - `ST_Intersects`
> - `ST_DWithin`
> - `ST_Distance`
> - `ST_MakeEnvelope`
> - `ST_AsGeoJSON`
> - `ST_IsValid`
> - `ST_Extent`
> 
> Pastikan perhitungan jarak NM menggunakan geodesic/geography atau metode yang tervalidasi.
> 
> Jangan mengonversi derajat menjadi nautical miles menggunakan asumsi yang tidak memperhitungkan lokasi dan geometri.
> 
> **Output:**
> 
> `docs/migration/PHASE_2_1_DATA_ACCESS_REPORT.md`
> 
> Acceptance criteria:
> 
> - Query data sumber berhasil.
> - Hasil query konsisten dengan baseline.
> - Read-only privilege tetap berlaku.
> - Tidak ada full-table scan yang tidak diperlukan.
> - Query spasial menggunakan indeks ketika relevan.
> 
> ## PHASE 2.2 — PYTHON SCIENTIFIC COMPUTATION BRIDGE
> 
> Bangun integrasi Laravel dengan Python.
> 
> Python tetap menjadi mesin komputasi utama.
> 
> Jangan memindahkan algoritma ilmiah ke PHP hanya demi menyederhanakan integrasi.
> 
> Buat adapter atau service yang bertanggung jawab menjalankan script Python yang sudah diaudit.
> 
> Target alur:
> 
> `Laravel Request → Validation → Job/Service → Python Process → JSON Result → Validation → Persistence/Response`
> 
> ### Persyaratan teknis
> 
> 1. Gunakan process execution yang aman.
> 2. Gunakan argument array, bukan interpolasi shell command.
> 3. Jangan menerima path script bebas dari request pengguna.
> 4. Gunakan allowlist script yang sudah diperiksa.
> 5. Validasi semua parameter sebelum eksekusi.
> 6. Terapkan timeout.
> 7. Batasi ukuran input dan output.
> 8. Validasi struktur JSON hasil Python.
> 9. Tangani exit code dan stderr.
> 10. Catat durasi eksekusi dan versi model.
> 11. Jangan mencatat secret atau kredensial.
> 12. Cegah path traversal.
> 13. Jangan mengeksekusi file yang diunggah pengguna sebagai script.
> 
> Gunakan Laravel Queue apabila diperlukan untuk pekerjaan komputasi berat.
> 
> Jika queue memerlukan tabel atau penyimpanan tambahan, gunakan storage aplikasi yang terisolasi dari tabel ilmiah sumber.
> 
> Jangan mengasumsikan bahwa queue sudah berjalan hanya karena konfigurasi tersedia.
> 
> ### Kontrak output
> 
> Setiap hasil Python harus memiliki struktur yang tervalidasi, minimal mencakup:
> 
> - `status`
> - `engine`
> - `model_version`
> - `species`
> - `generated_at`
> - `input_metadata`
> - `parameters`
> - `results`
> - `warnings`
> - `provenance`
> 
> Struktur final disesuaikan dengan engine yang benar-benar tersedia.
> 
> Jika Python gagal:
> 
> - Jangan menghasilkan prediksi pengganti palsu.
> - Kembalikan error yang dapat ditelusuri.
> - Pertahankan hasil sebelumnya jika kebijakan aplikasi mengizinkan.
> - Tandai hasil lama sebagai stale bila relevan.
> 
> Jangan menjalankan inferensi otomatis harian pada tahap ini.
> 
> **Output:**
> 
> `docs/migration/PHASE_2_2_PYTHON_BRIDGE_REPORT.md`
> 
> Acceptance criteria:
> 
> - Python dapat dipanggil dari Laravel.
> - Script yang digunakan berasal dari inventaris aktual.
> - Input tervalidasi.
> - Output JSON tervalidasi.
> - Timeout dan error handling bekerja.
> - Tidak ada shell injection.
> - Hasil dapat direproduksi dengan input dan versi model yang sama.
> 
> ## PHASE 2.3 — OCEANOGRAPHIC DATA ENGINE
> 
> Bangun service untuk mengelola variabel oseanografi yang tersedia.
> 
> Variabel target:
> 
> 1. Sea Surface Temperature (SST).
> 2. Chlorophyll-a.
> 3. Ocean current.
> 4. Wind.
> 5. Bathymetry.
> 
> Untuk setiap variabel, identifikasi:
> 
> - Source.
> - Dataset/table.
> - Unit.
> - Spatial resolution.
> - Temporal resolution.
> - Timestamp.
> - Missing-value convention.
> - Validity range.
> - Processing method.
> - Quality flag.
> 
> Jangan mengasumsikan semua variabel memiliki sumber, resolusi, dan periode yang sama.
> 
> ### Validasi ilmiah
> 
> SST:
> 
> - Pastikan satuan Celsius.
> - Validasi nilai dan timestamp.
> - Pastikan gradient dihitung dalam °C/km.
> - Jangan mengubah threshold tanpa dokumentasi.
> 
> Chlorophyll-a:
> 
> - Pastikan satuan mg/m³.
> - Periksa nilai nol, missing, dan outlier.
> - Jangan menganggap missing sebagai nol.
> 
> Current:
> 
> - Periksa komponen U/V jika tersedia.
> - Pastikan satuan dan orientasi vektor.
> - Bedakan current observation dengan simulated particle flow.
> 
> Wind:
> 
> - Periksa satuan dan arah.
> - Bedakan data aktual dengan data fallback.
> 
> Bathymetry:
> 
> - Verifikasi sumber data aktual.
> - Periksa satuan kedalaman dan konvensi tanda.
> - Jangan menggunakan dekorasi kontur sebagai pengganti bathymetry ilmiah.
> 
> Jangan menampilkan variabel yang tidak tersedia sebagai data aktual.
> 
> **Output:**
> 
> `docs/migration/PHASE_2_3_OCEANOGRAPHIC_ENGINE_REPORT.md`
> 
> Acceptance criteria:
> 
> - Data source setiap variabel terdokumentasi.
> - Unit konsisten.
> - Timestamp tervalidasi.
> - Missing data ditangani dengan benar.
> - Tidak ada data sintetis yang diklaim sebagai observasi.
> 
> ## PHASE 2.4 — SPECIES HABITAT PREDICTION ENGINE
> 
> Integrasikan prediksi habitat tiga spesies:
> 
> - Cakalang.
> - Madidihang.
> - Albakor.
> 
> Gunakan model aktual dari inventaris Python.
> 
> Model baseline:
> 
> - MaxEnt.
> - Random Forest.
> - GLM.
> 
> Pertahankan bobot ensemble:
> 
> | Species | MaxEnt | RF | GLM |
> |---|---:|---:|---:|
> | Cakalang | 0.320 | 0.355 | 0.325 |
> | Madidihang | 0.295 | 0.365 | 0.340 |
> | Albakor | 0.000 | 0.517 | 0.483 |
> 
> Jangan mengubah bobot karena optimasi kode.
> 
> ### Persyaratan implementasi
> 
> - Input features harus mengikuti model training.
> - Feature ordering harus konsisten.
> - Missing values harus mengikuti metode preprocessing model.
> - Output model harus memiliki validasi rentang.
> - Ensemble harus mengikuti formula yang terdokumentasi.
> - Setiap hasil memiliki model version dan timestamp.
> - Jangan mencampur output antarspesies.
> 
> Pastikan AUC dan TSS tidak digunakan sebagai nilai prediksi HSI.
> 
> AUC dan TSS merupakan metrik evaluasi model, bukan nilai kesesuaian habitat.
> 
> Jika validasi independen belum tersedia, tampilkan keterbatasannya secara eksplisit.
> 
> Jangan mengklaim performa generalisasi spasial tanpa pengujian spatial cross-validation atau validasi independen yang sesuai.
> 
> **Output:**
> 
> `docs/migration/PHASE_2_4_SPECIES_ENGINE_REPORT.md`
> 
> Acceptance criteria:
> 
> - Ketiga spesies dapat diproses jika input dan model tersedia.
> - Model yang digunakan dapat ditelusuri.
> - Bobot ensemble sesuai baseline.
> - Hasil dapat dibandingkan dengan output Python baseline.
> - Tidak ada perubahan model training tanpa persetujuan.
> 
> ## PHASE 2.5 — HABITAT SUITABILITY INDEX
> 
> Implementasikan HSI berdasarkan metodologi aktual yang tersedia.
> 
> Periksa apakah HSI pada sistem lama:
> 
> - Menggunakan output ensemble secara langsung.
> - Menggunakan transformasi atau normalisasi.
> - Menggunakan environmental suitability.
> - Menggunakan pembobotan tambahan.
> 
> Jangan mengasumsikan HSI identik dengan ensemble probability.
> 
> Jika formula aktual belum dapat ditemukan, tandai sebagai unresolved dan jangan membuat formula baru berdasarkan tebakan.
> 
> Setiap nilai HSI harus:
> 
> - Memiliki rentang yang jelas.
> - Memiliki species identifier.
> - Memiliki model provenance.
> - Memiliki input timestamp.
> - Memiliki formula atau method version.
> 
> Tampilkan perbedaan antara HSI dan metrik evaluasi model.
> 
> **Output:**
> 
> `docs/migration/PHASE_2_5_HSI_REPORT.md`
> 
> Acceptance criteria:
> 
> - Formula dapat ditelusuri.
> - Hasil dapat direproduksi.
> - Rentang nilai valid.
> - Tidak ada klaim kesesuaian habitat tanpa dasar metodologis.
> 
> ## PHASE 2.6 — DYNAMIC OCEAN MANAGEMENT ENGINE
> 
> Implementasikan klasifikasi DOM menggunakan baseline terkunci.
> 
> Zona:
> 
> - Z1.
> - Z2.
> - Z3.
> - Z4.
> - Z5.
> - GEN sebagai general class.
> 
> ### Kriteria klasifikasi
> 
> **Z4 — Shallow Coastal Zone**
> 
> - Depth <=150 m.
> - Distance to port <=15 NM.
> 
> **Z5 — Thermal Front Zone**
> 
> - Depth 150–1200 m.
> - SST <=26.5°C.
> - SST gradient >=0.035°C/km.
> 
> **Z3 — Chlorophyll Productivity Zone**
> 
> - Chlorophyll-a >=0.40 mg/m³.
> - SST gradient >=0.035°C/km.
> 
> **Z1 — Nearshore Fishing Potential**
> 
> - Distance <=12 NM.
> - HSI Cakalang atau Madidihang >=0.55.
> 
> **Z2 — Offshore Fishing Potential**
> 
> - Distance 12–60 NM.
> - HSI Cakalang atau Madidihang >=0.55.
> 
> **GEN — General Classification**
> 
> - Grid yang tidak memenuhi kriteria Z1–Z5.
> 
> ### Priority
> 
> Pertahankan urutan:
> 
> `Z4 → Z5 → Z3 → Z1 → Z2 → GEN`
> 
> Jika satu grid memenuhi lebih dari satu kriteria, gunakan urutan prioritas tersebut.
> 
> Jangan mengubah prioritas untuk menghasilkan distribusi zona yang terlihat lebih menarik.
> 
> ### Persyaratan implementasi
> 
> - Implementasikan sebagai service terpisah.
> - Parameter threshold terpusat.
> - Semua parameter memiliki dokumentasi.
> - Classification dapat diuji secara unit.
> - Simpan atau tampilkan reason code untuk setiap klasifikasi.
> - Bedakan missing input dengan nilai yang gagal memenuhi threshold.
> - Jangan mengklasifikasikan grid dengan input kritis yang hilang sebagai GEN secara otomatis tanpa aturan eksplisit.
> 
> Distance to port harus dihitung secara spasial menggunakan koordinat homeport:
> 
> `111.7275°E, -8.2833°S`
> 
> Pastikan satuan nautical miles benar.
> 
> **Output:**
> 
> `docs/migration/PHASE_2_6_DOM_ENGINE_REPORT.md`
> 
> Acceptance criteria:
> 
> - Keenam kelas tersedia.
> - Prioritas klasifikasi sesuai baseline.
> - Hasil klasifikasi dapat ditelusuri.
> - Threshold tidak berubah.
> - Missing-data behavior terdokumentasi.
> 
> ## PHASE 2.7 — BYCATCH RISK CLASSIFICATION ENGINE
> 
> Implementasikan tiga kelas:
> 
> - Green.
> - Yellow.
> - Red.
> 
> Baseline Red:
> 
> - Continental slope.
> - Cold SST/front.
> - Cakalang HSI >=0.70.
> 
> Periksa source code lama untuk menentukan apakah seluruh kondisi bersifat AND, OR, atau kombinasi tertentu.
> 
> Jangan menebak logika operator.
> 
> Untuk Green dan Yellow, temukan kriteria aktual dari implementasi atau dokumentasi lama.
> 
> Jika tidak ditemukan:
> 
> - Jangan mengarang threshold.
> - Tandai kriteria sebagai unresolved.
> - Jangan menampilkan klasifikasi yang belum tervalidasi sebagai klasifikasi final.
> 
> Setiap hasil klasifikasi harus memiliki:
> 
> - Risk class.
> - Input variables.
> - Triggered rules.
> - Reason code.
> - Classification timestamp.
> - Rule version.
> 
> Pastikan label risiko tidak diklaim sebagai prediksi probabilitas bycatch jika tidak ada model probabilistik yang tervalidasi.
> 
> **Output:**
> 
> `docs/migration/PHASE_2_7_BYCATCH_ENGINE_REPORT.md`
> 
> Acceptance criteria:
> 
> - Kriteria Red sesuai baseline.
> - Green dan Yellow sesuai source aktual.
> - Trigger dapat ditelusuri.
> - Tidak ada threshold rekaan.
> 
> ## PHASE 2.8 — DYNAMIC FILTER SYSTEM
> 
> Bangun filter interaktif yang terhubung langsung dengan data dan engine.
> 
> Target filter:
> 
> ### A. Species
> 
> - Cakalang.
> - Madidihang.
> - Albakor.
> 
> ### B. Time
> 
> - Daily prediction.
> - Monthly prediction.
> - Tahun.
> - Bulan.
> - Timestamp aktual.
> 
> Jangan menampilkan tanggal atau periode yang tidak tersedia.
> 
> ### C. Oceanographic variables
> 
> - SST.
> - Chlorophyll-a.
> - Current.
> - Wind.
> - Bathymetry.
> 
> ### D. DOM
> 
> - Z1.
> - Z2.
> - Z3.
> - Z4.
> - Z5.
> - GEN.
> 
> ### E. Bycatch
> 
> - Green.
> - Yellow.
> - Red.
> 
> ### F. Spatial extent
> 
> - Grid selection.
> - Bounding box.
> - Area of interest.
> - Distance to port.
> 
> ### G. HSI
> 
> Gunakan rentang berdasarkan nilai HSI aktual yang tersedia.
> 
> Jangan mengasumsikan filter HSI dapat diterapkan jika data HSI belum tersedia.
> 
> ### Ketentuan teknis
> 
> 1. Filter harus memengaruhi query atau hasil engine secara aktual.
> 2. Jangan hanya menyembunyikan elemen visual.
> 3. Gunakan server-side filtering untuk dataset besar.
> 4. Gunakan debounce untuk input interaktif yang sesuai.
> 5. Gunakan pagination atau bounded spatial responses.
> 6. Hindari mengambil seluruh 8,129 grid setiap kali filter berubah jika tidak diperlukan.
> 7. Pertahankan state filter secara konsisten.
> 8. Berikan tombol reset.
> 9. Tampilkan jumlah hasil aktual.
> 10. Tampilkan kondisi loading, empty, error, dan stale data.
> 11. Tampilkan metadata waktu dan sumber data.
> 
> Filter kombinasi harus memiliki perilaku AND/OR yang terdokumentasi dan konsisten.
> 
> Jangan mengubah kriteria ilmiah ketika pengguna mengubah filter tampilan.
> 
> **Output:**
> 
> `docs/migration/PHASE_2_8_DYNAMIC_FILTER_REPORT.md`
> 
> Acceptance criteria:
> 
> - Setiap filter benar-benar memengaruhi hasil.
> - Kombinasi filter tervalidasi.
> - Hasil dan jumlah grid konsisten.
> - Tidak ada hardcoded data.
> - Respons tetap efisien.
> 
> ## PHASE 2.9 — CORE RADAR API
> 
> Audit kontrak API lama dan implementasikan endpoint Laravel yang diperlukan.
> 
> Enam endpoint lama:
> 
> - `/api/predictions`
> - `/api/grid`
> - `/api/landings`
> - `/api/timemachine`
> - `/api/fleet`
> - `/api/simulate`
> 
> Jangan menganggap semuanya harus dibangun ulang dalam Phase 2.
> 
> Prioritaskan API yang dibutuhkan Core Radar Engine.
> 
> Endpoint `/api/monitoring` merupakan fitur Laravel baru, bukan endpoint parity dari aplikasi lama.
> 
> ### Ketentuan API
> 
> - Request validation.
> - Consistent JSON schema.
> - Proper HTTP status codes.
> - Authentication dan authorization sesuai kebutuhan.
> - Rate limiting.
> - Pagination.
> - Spatial query bounds.
> - Error handling.
> - Model and data provenance.
> - API contract tests.
> 
> Jangan mengembalikan HTTP 200 ketika engine gagal menghasilkan data valid.
> 
> Jangan memindahkan endpoint lama tanpa menguji kesetaraan payload dan semantiknya.
> 
> **Output:**
> 
> `docs/migration/PHASE_2_9_RADAR_API_REPORT.md`
> 
> Acceptance criteria:
> 
> - API memberikan hasil aktual.
> - Kontrak JSON terdokumentasi.
> - Error response konsisten.
> - Tidak ada data sensitif yang terekspos.
> - API test lulus.
> 
> ## PHASE 2.10 — MAPLIBRE RADAR VISUALIZATION
> 
> Hubungkan hasil API dengan MapLibre.
> 
> Bangun visualisasi:
> 
> 1. Canonical grid layer.
> 2. Species habitat layer.
> 3. HSI layer.
> 4. DOM zone layer.
> 5. Bycatch risk layer.
> 6. Oceanographic layers yang benar-benar tersedia.
> 7. Selected grid interaction.
> 8. Tooltip.
> 9. Legend.
> 10. Dynamic filter integration.
> 
> ### Visual design direction
> 
> Pertahankan identitas:
> 
> **Scientific Ocean Intelligence Platform**
> 
> Karakter visual:
> 
> - Professional scientific dashboard.
> - Dark ocean interface.
> - Clear hierarchy.
> - Data-dense but readable.
> - Restrained visual effects.
> - High-quality map interaction.
> - Scientific legends.
> - Consistent unit labels.
> - Clear distinction between observed, modeled, and simulated data.
> 
> Jangan membuat tampilan generik bergaya AI dashboard.
> 
> Jangan menggunakan decorative contours sebagai bathymetry aktual.
> 
> Jangan menampilkan particle animation sebagai current observation jika hanya simulasi.
> 
> Jangan menampilkan angka statis yang menyerupai live metrics.
> 
> ### Performance
> 
> - Gunakan GeoJSON hanya untuk dataset berukuran sesuai.
> - Evaluasi vector tiles jika dibutuhkan.
> - Gunakan viewport-based loading.
> - Gunakan clustering atau simplification jika relevan.
> - Hindari rendering ribuan elemen DOM.
> - Pertahankan interaksi peta tetap responsif.
> 
> **Output:**
> 
> `docs/migration/PHASE_2_10_MAP_VISUALIZATION_REPORT.md`
> 
> Acceptance criteria:
> 
> - Layer berasal dari API aktual.
> - Legend sesuai klasifikasi.
> - Filter mengubah layer.
> - Tooltip menunjukkan data grid aktual.
> - Loading dan error states tersedia.
> - Tidak ada data palsu.
> 
> ---
> 
> # 7. SCIENTIFIC VALIDATION FRAMEWORK
> 
> Ini merupakan bagian wajib Phase 2.
> 
> Jangan hanya menguji apakah kode berjalan. Uji apakah hasil ilmiahnya benar.
> 
> Buat dataset pengujian yang berasal dari data aktual atau fixture yang memiliki nilai referensi dan provenance jelas.
> 
> ### Validasi minimum
> 
> **A. Grid validation**
> 
> - Jumlah grid.
> - CRS.
> - Geometry validity.
> - Spatial extent.
> - Cell identifier uniqueness.
> 
> **B. Oceanographic validation**
> 
> - Unit.
> - Timestamp.
> - Missing values.
> - Range validation.
> - Spatial coverage.
> 
> **C. Species validation**
> 
> - Model version.
> - Feature order.
> - Ensemble weights.
> - Prediction range.
> - Reproducibility.
> 
> **D. HSI validation**
> 
> - Formula.
> - Normalization.
> - Output range.
> - Species separation.
> 
> **E. DOM validation**
> 
> Buat test cases untuk setiap zona.
> 
> Uji juga grid yang memenuhi beberapa kriteria sekaligus untuk memastikan priority order benar.
> 
> **F. Bycatch validation**
> 
> Buat test cases berdasarkan rule aktual.
> 
> Uji setiap trigger dan kombinasi kondisi.
> 
> **G. Spatial validation**
> 
> - Distance to port.
> - Nautical miles conversion.
> - Spatial intersections.
> - Boundary behavior.
> - Polygon classification.
> 
> ### Independent validation
> 
> Jika data validasi independen belum tersedia, dokumentasikan sebagai keterbatasan.
> 
> Jangan menyebut hasil validasi internal sebagai independent scientific validation.
> 
> ---
> 
> # 8. PERFORMANCE AND SECURITY REQUIREMENTS
> 
> Periksa:
> 
> - Query execution time.
> - Spatial index utilization.
> - Python process duration.
> - Memory usage.
> - API response size.
> - Map rendering time.
> - Queue status jika digunakan.
> 
> Keamanan:
> 
> - Validasi seluruh request.
> - Batasi parameter yang dapat dikirim ke Python.
> - Cegah command injection.
> - Cegah path traversal.
> - Gunakan authorization untuk operasi administratif.
> - Jangan mengekspos filesystem paths.
> - Jangan mengekspos model internals yang sensitif.
> - Jangan memberikan akses tulis ke database ilmiah.
> - Gunakan logging tanpa secret.
> 
> Jangan mengoptimasi dengan mengubah algoritma atau threshold ilmiah.
> 
> Optimasi harus mempertahankan kesetaraan hasil.
> 
> ---
> 
> # 9. REQUIRED TESTING
> 
> Buat unit, feature, integration, dan regression tests.
> 
> Minimum:
> 
> ### Data layer
> 
> - Scientific table access.
> - Grid count.
> - Spatial extent.
> - Query correctness.
> - Read-only enforcement.
> 
> ### Python bridge
> 
> - Valid execution.
> - Invalid input.
> - Timeout.
> - Process failure.
> - Invalid JSON.
> - Missing dependency.
> - Path restriction.
> - Command injection prevention.
> 
> ### Species engine
> 
> - Model loading.
> - Input feature validation.
> - Ensemble weights.
> - Prediction range.
> - Reproducibility.
> 
> ### DOM engine
> 
> - Z1 threshold.
> - Z2 threshold.
> - Z3 threshold.
> - Z4 threshold.
> - Z5 threshold.
> - GEN fallback.
> - Priority conflict.
> - Missing data.
> 
> ### Bycatch
> 
> - Red criteria.
> - Green criteria.
> - Yellow criteria.
> - Unresolved rules handling.
> 
> ### Dynamic filters
> 
> - Single filter.
> - Multiple filters.
> - Empty result.
> - Invalid parameter.
> - Date limitation.
> - Spatial extent.
> 
> ### API and frontend
> 
> - API schema.
> - Authorization.
> - Rate limiting.
> - Map layer data.
> - Legend consistency.
> - Tooltip.
> - Loading/error states.
> 
> Jangan menghapus atau melemahkan tes Phase 1 dan Phase 1.1.
> 
> Jalankan regression suite lama setelah perubahan.
> 
> ---
> 
> # 10. PHASE 2 DELIVERABLES
> 
> Simpan seluruh laporan dalam `docs/migration/`.
> 
> Dokumen wajib:
> 
> 1. `PHASE_2_SKILL_USAGE_REGISTER.md`
> 2. `PHASE_2_0_ENGINE_DISCOVERY.md`
> 3. `PHASE_2_1_DATA_ACCESS_REPORT.md`
> 4. `PHASE_2_2_PYTHON_BRIDGE_REPORT.md`
> 5. `PHASE_2_3_OCEANOGRAPHIC_ENGINE_REPORT.md`
> 6. `PHASE_2_4_SPECIES_ENGINE_REPORT.md`
> 7. `PHASE_2_5_HSI_REPORT.md`
> 8. `PHASE_2_6_DOM_ENGINE_REPORT.md`
> 9. `PHASE_2_7_BYCATCH_ENGINE_REPORT.md`
> 10. `PHASE_2_8_DYNAMIC_FILTER_REPORT.md`
> 11. `PHASE_2_9_RADAR_API_REPORT.md`
> 12. `PHASE_2_10_MAP_VISUALIZATION_REPORT.md`
> 13. `PHASE_2_SCIENTIFIC_VALIDATION_REPORT.md`
> 14. `PHASE_2_PERFORMANCE_REPORT.md`
> 15. `PHASE_2_CHANGELOG.md`
> 16. `PHASE_2_TEST_REPORT.md`
> 17. `PHASE_2_FINAL_READINESS.md`
> 
> Setiap laporan wajib membedakan:
> 
> - VERIFIED.
> - IMPLEMENTED.
> - TESTED.
> - NOT VERIFIED.
> - BLOCKED.
> - NOT APPLICABLE.
> 
> Sertakan bukti aktual:
> 
> - File yang dibuat dan diubah.
> - Source code relevan.
> - Command yang dijalankan.
> - Output pengujian.
> - Query SQL.
> - Model metadata.
> - Data provenance.
> - Parameter ilmiah.
> - Performance metrics.
> 
> Jangan menyertakan credential, token, atau secret.
> 
> ---
> 
> # 11. PHASE 2 ACCEPTANCE CRITERIA
> 
> Phase 2 baru dapat dinyatakan selesai apabila:
> 
> - [ ] Skill discovery selesai dan didokumentasikan.
> - [ ] Source code Python telah diaudit.
> - [ ] Scientific Data Access Layer berjalan.
> - [ ] Read-only privilege tetap terlindungi.
> - [ ] Python Bridge berjalan dengan aman.
> - [ ] Oceanographic Data Engine menggunakan sumber yang terverifikasi.
> - [ ] Species Prediction Engine menghasilkan output aktual.
> - [ ] Ensemble weights sesuai baseline.
> - [ ] HSI menggunakan formula yang dapat ditelusuri.
> - [ ] DOM Z1–Z5 dan GEN berjalan sesuai baseline.
> - [ ] Priority order benar.
> - [ ] Bycatch rules sesuai implementasi ilmiah yang tervalidasi.
> - [ ] Dynamic filters terhubung ke data aktual.
> - [ ] Radar API memiliki kontrak yang jelas.
> - [ ] MapLibre menampilkan hasil aktual.
> - [ ] Scientific validation tests lulus.
> - [ ] Regression tests Phase 1 dan 1.1 tetap lulus.
> - [ ] Tidak ada perubahan data sumber yang tidak diizinkan.
> - [ ] Tidak ada klaim live data tanpa bukti.
> - [ ] Seluruh dokumentasi tersedia.
> 
> Jika ada komponen yang tidak dapat divalidasi, tandai sebagai BLOCKED atau NOT VERIFIED.
> 
> Jangan mengklaim Phase 2 100% PASS jika ada acceptance criteria kritis yang belum terpenuhi.
> 
> ---
> 
> # 12. PROTOKOL EKSEKUSI
> 
> Kerjakan secara bertahap:
> 
> 1. Phase 2.0 — Audit dan discovery.
> 2. Phase 2.1 — Data access.
> 3. Phase 2.2 — Python bridge.
> 4. Phase 2.3 — Oceanographic engine.
> 5. Phase 2.4 — Species engine.
> 6. Phase 2.5 — HSI.
> 7. Phase 2.6 — DOM.
> 8. Phase 2.7 — Bycatch.
> 9. Phase 2.8 — Dynamic filter.
> 10. Phase 2.9 — Radar API.
> 11. Phase 2.10 — MapLibre visualization.
> 12. Scientific validation dan regression testing.
> 
> Setelah setiap subphase:
> 
> - Jalankan tes yang relevan.
> - Buat laporan.
> - Periksa regresi.
> - Perbaiki kegagalan sebelum melanjutkan.
> 
> Jika ditemukan ketidakcocokan metodologi, data, atau model yang berpotensi mengubah hasil ilmiah, hentikan modul terkait dan dokumentasikan masalahnya. Jangan membuat keputusan ilmiah sendiri.
> 
> Jangan membiarkan satu kegagalan Python membuat sistem menampilkan data palsu sebagai pengganti.
> 
> ---
> 
> # 13. BATAS AKHIR PHASE 2
> 
> Phase 2 berfokus pada Core Radar Engine dan Dynamic Filter.
> 
> Jangan memperluas ruang lingkup ke:
> 
> - Automated daily inference scheduler.
> - Produksi pipeline BMKG live.
> - Integrasi data satelit baru tanpa audit.
> - Fleet optimization lanjutan.
> - Cost optimization.
> - Automated fishing route recommendation.
> - Deployment produksi.
> - Penghapusan aplikasi lama.
> - Pengembangan modul Phase 3 dan seterusnya.
> 
> Fitur-fitur tersebut dapat direncanakan pada fase berikutnya.
> 
> Setelah seluruh pekerjaan Phase 2 selesai:
> 
> 1. Jalankan regression tests.
> 2. Buat laporan final readiness.
> 3. Sajikan ringkasan modul yang benar-benar aktif.
> 4. Sajikan modul yang masih parsial atau blocked.
> 5. Sajikan perbandingan hasil dengan baseline lama.
> 6. Berikan daftar risiko tersisa.
> 7. Hentikan implementasi.
> 8. Tunggu persetujuan eksplisit pengguna sebelum memulai Phase 3.
> 
> ---
> 
> # 14. INSTRUKSI FINAL KEPADA ANTIGRAVITY
> 
> Mulai dari Phase 2.0.
> 
> Jangan langsung membuat semua modul sebelum memahami source code dan scientific engine yang tersedia.
> 
> Prioritaskan penggunaan kembali kode ilmiah yang sudah benar.
> 
> Jangan mengubah algoritma, bobot ensemble, threshold DOM, maupun aturan klasifikasi bycatch hanya untuk mempermudah implementasi.
> 
> Jangan membuat angka dummy, data palsu, atau klaim live yang tidak dapat dibuktikan.
> 
> Jaga pemisahan Laravel, Python, dan PostGIS sesuai tanggung jawab masing-masing.
> 
> Gunakan Skills yang tersedia secara nyata dan dokumentasikan penggunaannya.
> 
> **Hasil akhir yang dituju: SEACAST PRIGI V3 menjadi Scientific Ocean Intelligence Platform yang memiliki mesin radar berbasis data aktual, komputasi ilmiah yang dapat direproduksi, klasifikasi spasial yang konsisten, serta visualisasi interaktif yang dapat dipertanggungjawabkan secara akademik.**
> 
> **EXECUTE PHASE 2.0 NOW.**

#### Prompt #114 — `2026-11-04 18:02:17 WIB` (Step `9340`, Baris Log `9340`)

![Bukti Screenshot Prompt #114](prompt_screenshots/prompt_114.png)

> # SEACAST PRIGI V3 — PHASE 2.11
> ## INDEPENDENT VERIFICATION & SCIENTIFIC INTEGRITY AUDIT
> 
> **Status:** Mandatory Verification Before Phase 3 Approval  
> **Mode:** READ-ONLY AUDIT FIRST  
> **Project:** SEACAST PRIGI V3  
> **Target:** Laravel 13.40.0 / PHP 8.3.36 / Python 3.14.7 / PostgreSQL 17.11 / PostGIS 3.6.2
> 
> ## 1. MANDAT UTAMA
> 
> Lakukan audit independen terhadap seluruh hasil implementasi Phase 2.
> 
> Jangan menganggap laporan PHASE_2_FINAL_READINESS sebagai bukti otomatis bahwa semua kriteria telah terpenuhi. Verifikasi setiap klaim dengan memeriksa source code, konfigurasi, database, API response, hasil komputasi, automated tests, dan bukti runtime.
> 
> Tujuan audit adalah menentukan apakah implementasi Phase 2:
> 1. Benar-benar berjalan menggunakan data dan model aktual.
> 2. Konsisten dengan baseline ilmiah SEACAST PRIGI V3.
> 3. Tidak mengandung mock, hardcoded output, atau simulasi yang disamarkan sebagai data observasi.
> 4. Aman secara arsitektur dan akses database.
> 5. Layak menjadi fondasi Phase 3.
> 
> ## 2. ATURAN KESELAMATAN
> 
> Audit dimulai dalam READ-ONLY MODE.
> 
> DILARANG:
> - Mengubah source code.
> - Mengubah atau menghapus data database.
> - Menjalankan destructive migration.
> - Mengganti bobot model atau parameter ilmiah.
> - Mengubah formula HSI, DOM, atau Bycatch.
> - Menjalankan scheduler produksi.
> - Mengaktifkan kembali server Next.js lama.
> - Menghapus direktori `web/`.
> - Menginstal atau mengubah dependency tanpa persetujuan.
> 
> Jika ditemukan masalah, dokumentasikan lokasi, dampak, tingkat risiko, dan rekomendasi perbaikannya. Jangan langsung melakukan patch.
> 
> ## 3. AUDIT PYTHON BRIDGE DAN MODEL
> 
> Periksa:
> - Script Python yang benar-benar dipanggil Laravel.
> - Lokasi model `.joblib` yang digunakan.
> - Versi model dan checksum file jika memungkinkan.
> - Feature names dan urutan fitur.
> - Preprocessing dan normalisasi.
> - Parameter inference.
> - Timeout dan error handling.
> - Validasi JSON input/output.
> - Isolasi proses dan keamanan argument passing.
> - Apakah output berasal dari inference aktual atau mock/fixture.
> 
> Lakukan satu pengujian inference terkendali untuk setiap spesies menggunakan input yang valid dan dapat direproduksi.
> 
> Jangan menyimpulkan model bekerja hanya karena proses Python mengembalikan HTTP 200 atau exit code 0.
> 
> ## 4. AUDIT SPECIES ENSEMBLE
> 
> Verifikasi bobot dan hasil ensemble:
> 
> Cakalang:
> - MaxEnt: 0.320
> - RF: 0.355
> - GLM: 0.325
> 
> Madidihang:
> - MaxEnt: 0.295
> - RF: 0.365
> - GLM: 0.340
> 
> Albakor:
> - MaxEnt: 0.000
> - RF: 0.517
> - GLM: 0.483
> 
> Periksa:
> - Jumlah bobot setiap spesies = 1.000.
> - Model yang digunakan sesuai konfigurasi.
> - Albakor MaxEnt tidak berkontribusi pada ensemble.
> - Nilai AUC/TSS tidak digunakan sebagai nilai HSI.
> - Tidak ada perubahan diam-diam pada bobot atau preprocessing.
> - Output dapat direproduksi dengan input dan versi model yang sama.
> 
> Audit juga klaim bahwa evaluasi model masih berbasis proxy lingkungan dan belum divalidasi dengan data tangkapan independen.
> 
> ## 5. AUDIT HSI
> 
> Periksa formula HSI dari implementasi sumber dan dokumentasi baseline.
> 
> Verifikasi:
> - Formula dan variabel penyusun.
> - Bobot setiap variabel.
> - Normalisasi.
> - Missing value handling.
> - Nilai batas dan clipping.
> - Konsistensi output pada kasus uji yang sama.
> 
> Bandingkan output implementasi lama dengan implementasi Laravel/Python jika baseline lama masih dapat dieksekusi.
> 
> Jika formula tidak dapat ditelusuri ke sumber yang otoritatif, tandai sebagai UNVERIFIED. Jangan membuat formula pengganti.
> 
> ## 6. AUDIT DOM
> 
> Verifikasi aturan:
> 
> - Z4: kedalaman <=150 m dan jarak pelabuhan <=15 NM.
> - Z5: kedalaman 150–1200 m, SST <=26.5°C, gradien SST >=0.035°C/km.
> - Z3: Chl-a >=0.40 mg/m³ dan gradien SST >=0.035°C/km.
> - Z1: jarak <=12 NM dan HSI Cakalang atau Madidihang >=0.55.
> - Z2: jarak 12–60 NM dan HSI Cakalang atau Madidihang >=0.55.
> - Prioritas: Z4 → Z5 → Z3 → Z1 → Z2 → GEN.
> 
> Periksa:
> - Satuan jarak menggunakan nautical mile.
> - Perhitungan jarak menggunakan metode geodesik yang benar.
> - Batas inklusif/eksklusif konsisten.
> - Konflik zona ganda.
> - Missing input.
> - Kondisi GEN.
> - Konsistensi dengan implementasi baseline.
> 
> Buat test case untuk setiap zona, batas ambang, konflik prioritas, dan kondisi data tidak lengkap.
> 
> ## 7. AUDIT BYCATCH
> 
> Periksa seluruh kode klasifikasi Bycatch.
> 
> Pastikan:
> - Aturan Green, Yellow, Red dapat ditelusuri.
> - Logika AND/OR tidak berubah.
> - Ambang batas berasal dari sumber yang terdokumentasi.
> - Kriteria Red yang menggunakan continental slope, cold SST/front, dan Cakalang HSI >=0.70 diterapkan sesuai logika sumber.
> - Tidak ada klaim bahwa aturan internal merupakan standar resmi IOTC tanpa bukti dokumentasi yang memadai.
> 
> Jika implementasi tidak dapat diverifikasi terhadap dokumen IOTC yang relevan, nyatakan secara eksplisit bahwa kesesuaian IOTC belum terverifikasi.
> 
> ## 8. AUDIT DYNAMIC FILTER DAN RADAR API
> 
> Periksa setiap filter:
> - Species.
> - Temporal.
> - SST.
> - Chl-a.
> - HSI.
> - DOM.
> - Bycatch.
> - Spatial extent.
> 
> Untuk setiap filter:
> 1. Catat parameter request.
> 2. Periksa query backend yang terbentuk.
> 3. Periksa parameter binding dan keamanan SQL.
> 4. Bandingkan hasil sebelum dan sesudah filter.
> 5. Verifikasi jumlah fitur dan isi hasil.
> 6. Pastikan reset filter mengembalikan kondisi awal.
> 7. Pastikan kombinasi filter bekerja sesuai logika yang diharapkan.
> 
> Periksa kontrak:
> - `/api/predictions`
> - `/api/grid`
> 
> Verifikasi response aktual, HTTP status, schema, pagination atau viewport behavior, cache-control, rate limiting, dan validasi input.
> 
> Jangan menganggap API benar hanya karena mengembalikan HTTP 200.
> 
> ## 9. AUDIT MAPLIBRE
> 
> Periksa `/dashboard/dpi-radar`.
> 
> Verifikasi:
> - Map mengambil data dari API Laravel.
> - Layer HSI, DOM, Bycatch, dan batimetri menggunakan data yang benar.
> - Grid inspection menampilkan atribut aktual.
> - Legend konsisten dengan nilai dan kategori yang ditampilkan.
> - Filter mengubah visualisasi.
> - Tidak ada hardcoded hotspot atau statistik yang menyamar sebagai hasil aktual.
> - Tidak ada layer batimetri yang diklaim sebagai GEBCO tanpa bukti sumber data.
> - Particle/current animation diberi label simulasi apabila bukan data observasi.
> 
> Ukur waktu pemuatan dan ukuran payload aktual. Jangan menggunakan angka perkiraan sebagai hasil benchmark.
> 
> ## 10. DATABASE DAN SCIENTIFIC DATA INTEGRITY
> 
> Gunakan koneksi `seacast_readonly` untuk seluruh audit data sumber.
> 
> Verifikasi:
> - canonical_grids: 8,129.
> - grid_monthly_predictions: 97,548.
> - prigi_port_landings: 132.
> - prigi_fleet_by_gt: 3 baris agregasi.
> - Total kapal yang direpresentasikan: 1,269.
> 
> Periksa:
> - SRID dan validitas geometri.
> - Spatial extent.
> - GiST index.
> - Tidak ada data sumber yang berubah.
> - Tidak ada operasi tulis menggunakan akun read-only.
> 
> Jangan menyimpulkan data tidak berubah hanya dari jumlah baris. Gunakan checksum atau perbandingan agregat yang relevan jika memungkinkan.
> 
> ## 11. REGRESSION DAN TESTING
> 
> Jalankan seluruh automated test suite.
> 
> Laporkan:
> - Total test.
> - Assertions.
> - Pass.
> - Fail.
> - Skipped.
> - Waktu eksekusi.
> - Test yang benar-benar menguji integrasi dengan database dan Python.
> - Test yang menggunakan mock atau fixture.
> 
> Pastikan regression test Phase 1 dan Phase 1.1 tetap lulus.
> 
> Lakukan perbandingan numerik terhadap baseline lama untuk kasus uji yang sama. Dokumentasikan toleransi numerik yang digunakan dan alasannya.
> 
> ## 12. DOKUMEN HASIL AUDIT
> 
> Buat laporan berikut dalam `docs/migration/`:
> 
> 1. `PHASE_2_11_INDEPENDENT_AUDIT_REPORT.md`
> 2. `PHASE_2_11_PYTHON_MODEL_VERIFICATION.md`
> 3. `PHASE_2_11_HSI_DOM_BYCATCH_VERIFICATION.md`
> 4. `PHASE_2_11_API_FILTER_VERIFICATION.md`
> 5. `PHASE_2_11_MAP_DATA_PROVENANCE_AUDIT.md`
> 6. `PHASE_2_11_DATABASE_INTEGRITY_REPORT.md`
> 7. `PHASE_2_11_REGRESSION_TEST_REPORT.md`
> 8. `PHASE_2_11_FINAL_GATE.md`
> 
> Setiap klaim PASS harus menyertakan:
> - File atau komponen yang diperiksa.
> - Metode pemeriksaan.
> - Input pengujian.
> - Output aktual.
> - Expected output.
> - Bukti yang dapat direproduksi.
> 
> Gunakan status:
> - VERIFIED PASS
> - PARTIAL PASS
> - UNVERIFIED
> - FAIL
> - NOT APPLICABLE
> 
> Jangan memberikan PASS hanya berdasarkan dokumentasi implementasi.
> 
> ## 13. KEPUTUSAN AKHIR
> 
> Klasifikasikan hasil audit:
> 
> A. READY FOR PHASE 3  
> Seluruh fungsi kritis terverifikasi, tidak ada scientific regression, dan tidak ada risiko keamanan kritis.
> 
> B. CONDITIONALLY READY  
> Ada keterbatasan non-kritis yang terdokumentasi dan tidak mengganggu integritas hasil.
> 
> C. NOT READY  
> Ada ketidaksesuaian formula, data, model, API, keamanan, atau regresi yang berpotensi mengubah hasil ilmiah.
> 
> Jika hasilnya A atau B, berikan rekomendasi ruang lingkup Phase 3.
> 
> Jika hasilnya C, berikan daftar remediasi prioritas. Jangan melakukan perbaikan tanpa persetujuan.
> 
> **STOP setelah audit selesai. Jangan mulai Phase 3. Tunggu persetujuan eksplisit pengguna.**

#### Prompt #115 — `2026-11-04 18:04:51 WIB` (Step `9425`, Baris Log `9425`)

![Bukti Screenshot Prompt #115](prompt_screenshots/prompt_115.png)

> untuk penggunaan map kita beralih pakai mapcn https://www.mapcn.dev/

#### Prompt #116 — `2026-11-04 18:22:40 WIB` (Step `9443`, Baris Log `9443`)

![Bukti Screenshot Prompt #116](prompt_screenshots/prompt_116.png)

> @[Quote] opsi 1

#### Prompt #117 — `2026-11-04 18:45:40 WIB` (Step `9681`, Baris Log `9681`)

![Bukti Screenshot Prompt #117](prompt_screenshots/prompt_117.png)

> # SEACAST PRIGI V3
> # PHASE 3 — REPOSITORY CLEANUP, GEOSPATIAL PERFORMANCE, MAPCN INTEGRATION & ANALYTICS EXPANSION
> 
> **Project:** SEACAST PRIGI V3  
> **Phase:** 3  
> **Execution Mode:** Evidence-First / Controlled Implementation  
> **Architecture:** Laravel Modular Monolith  
> **Backend:** Laravel 13.40.0 / PHP 8.3.36  
> **Database:** PostgreSQL 17.11 + PostGIS 3.6.2  
> **Scientific Engine:** Python 3.14.7 + scikit-learn 1.9.1  
> **Frontend:** Blade + Livewire 4 + Alpine.js + Tailwind CSS  
> **Map Rendering Engine:** MapLibre GL JS  
> **Map UI Design Reference:** mapcn — https://www.mapcn.dev/  
> **Timezone:** Asia/Jakarta
> 
> **Governing Decisions:**
> - Phase 2.11: READY FOR PHASE 3 — PROVISIONAL / WITH SCIENTIFIC CAVEATS.
> - Map Architecture: OPTION 1 — Native Blade + Alpine.js + Tailwind CSS.
> - Map Engine: MapLibre GL JS.
> - React Island: PROHIBITED.
> - Next.js: NOT USED AS APPLICATION RUNTIME.
> - Scientific Baseline: IMMUTABLE.
> - Legacy Source: PRESERVE.
> - Execution: ONE SUBPHASE AT A TIME.
> 
> ---
> 
> # 0. EXECUTIVE MANDATE
> 
> Lanjutkan pengembangan SEACAST PRIGI V3 ke Phase 3.
> 
> Phase 3 berfokus pada lima area:
> 
> 1. Repository Cleanup & Technical Debt Reduction.
> 2. Geospatial Performance & Caching.
> 3. PostGIS MVT, MapLibre, dan mapcn Native UI Integration.
> 4. Fleet & Port Landing Analytics.
> 5. Scientific Export Engine.
> 
> Tujuan akhirnya adalah menghasilkan platform Scientific Ocean Intelligence yang:
> 
> - Memiliki repository bersih dan maintainable.
> - Memiliki arsitektur Laravel Modular Monolith yang konsisten.
> - Memiliki performa query dan visualisasi spasial yang lebih baik.
> - Memiliki antarmuka geospasial modern dengan mapcn design language.
> - Mampu menyajikan data armada dan pendaratan secara transparan.
> - Mendukung ekspor data ilmiah yang dapat digunakan dalam perangkat lunak GIS.
> - Mempertahankan integritas data, model, dan formula ilmiah.
> 
> **Jangan melakukan redesign total tanpa alasan teknis. Jangan mengorbankan integritas ilmiah demi estetika atau performa.**
> 
> ---
> 
> # 1. MANDATORY PRE-IMPLEMENTATION AUDIT
> 
> Sebelum melakukan perubahan apa pun, audit kondisi aktual repository.
> 
> Baca seluruh dokumen penting:
> 
> - `PHASE_0_FINAL_RECONCILIATION.md`
> - `PHASE_1_IMPLEMENTATION_REPORT.md`
> - `PHASE_1_1_FINAL_READINESS.md`
> - `PHASE_2_FINAL_READINESS.md`
> - `PHASE_2_11_FINAL_GATE.md`
> - Seluruh laporan Phase 2.11.
> - `LARAVEL_TARGET_ARCHITECTURE.md`
> - `SCIENTIFIC_INTEGRITY_AUDIT.md`
> - `DATABASE_POSTGIS_AUDIT.md`
> - `PYTHON_ENGINE_INVENTORY.md`
> - `API_CONTRACT_INVENTORY.md`
> - `MIGRATION_RISK_REGISTER.md`
> 
> Jika nama atau lokasi dokumen berbeda, cari dokumen yang sesuai. Jangan menganggap dokumen ada sebelum memeriksa filesystem.
> 
> Audit juga:
> 
> 1. Struktur direktori aktif.
> 2. Git status dan uncommitted changes.
> 3. Laravel routes.
> 4. Service providers.
> 5. Controllers dan services.
> 6. Livewire components.
> 7. Blade components.
> 8. Alpine.js modules.
> 9. Tailwind configuration.
> 10. MapLibre initialization.
> 11. Python bridge dan model files.
> 12. Database connection.
> 13. Redis availability.
> 14. Existing test suites.
> 15. Existing build tools dan dependency manifests.
> 
> Jika laporan Phase 2.11 berbeda dengan kondisi aktual repository, prioritaskan bukti aktual dan dokumentasikan perbedaannya.
> 
> ## 1.1 Skill Discovery
> 
> Cari Skills yang benar-benar tersedia pada workspace Antigravity.
> 
> Lokasi yang dapat diperiksa meliputi:
> - `.agent/`
> - `.agents/`
> - Direktori skills yang tersedia di workspace.
> - Dokumentasi skill yang memang terpasang.
> 
> Prioritaskan Skills yang relevan dengan:
> - Laravel architecture.
> - PHP development.
> - PostgreSQL/PostGIS.
> - Geospatial engineering.
> - MapLibre.
> - Tailwind CSS.
> - Alpine.js.
> - Performance optimization.
> - Security auditing.
> - Scientific Python.
> - Testing.
> 
> Gunakan hanya Skills yang benar-benar ditemukan dan dapat diakses.
> 
> Dokumentasikan skill yang digunakan, kontribusinya, serta bagian pekerjaan yang dibantu.
> 
> Jika tidak ada Skills relevan, nyatakan secara eksplisit. Jangan membuat atau mengklaim penggunaan Skills fiktif.
> 
> Output:
> 
> `docs/migration/PHASE_3_SKILL_USAGE_REGISTER.md`
> 
> ---
> 
> # 2. PHASE 3.0 — REPOSITORY CLEANUP & TECHNICAL DEBT REDUCTION
> 
> <badge color="warning">First execution target</badge>
> 
> ## 2.1 Objectives
> 
> Lakukan audit dan pembersihan repository secara menyeluruh.
> 
> Target:
> 
> - Menghilangkan file yang benar-benar tidak digunakan.
> - Menghilangkan duplikasi yang tidak diperlukan.
> - Membersihkan temporary artifacts.
> - Mengidentifikasi dependency yang tidak digunakan.
> - Merapikan struktur direktori.
> - Mengurangi technical debt.
> - Mempertahankan seluruh source code dan komponen aktif.
> - Menjaga kemampuan rollback.
> 
> Pembersihan bukan berarti menghapus sebanyak mungkin file. Tujuan utamanya adalah menghilangkan komponen yang tidak memiliki fungsi tanpa merusak sistem.
> 
> ## 2.2 Repository Inventory
> 
> Inventarisasi seluruh file berdasarkan kategori:
> 
> - Laravel application.
> - PHP services dan controllers.
> - Blade components.
> - Livewire components.
> - Alpine.js scripts.
> - CSS dan Tailwind.
> - MapLibre integration.
> - Python scientific engine.
> - Model `.joblib`.
> - Database scripts.
> - Migrations.
> - Tests.
> - Documentation.
> - Build artifacts.
> - Temporary files.
> - Legacy application.
> - Configuration.
> - Assets.
> - Export outputs.
> 
> Catat ukuran direktori dan jumlah file sebelum cleanup.
> 
> ## 2.3 Unused File Detection
> 
> Periksa file yang berpotensi tidak digunakan:
> 
> - Unreferenced components.
> - Unused controllers.
> - Unused services.
> - Unused helpers.
> - Unused JavaScript modules.
> - Duplicate CSS.
> - Duplicate assets.
> - Unused Python scripts.
> - Old experiment scripts.
> - Temporary exports.
> - Unused documentation.
> - Unused dependency packages.
> 
> Gunakan lebih dari satu metode verifikasi:
> 
> 1. Static reference search.
> 2. Import dependency analysis.
> 3. Laravel route inspection.
> 4. Composer autoload inspection.
> 5. Frontend build graph inspection.
> 6. Python import analysis.
> 7. Runtime reference inspection.
> 8. Configuration and dynamic loading inspection.
> 9. Git history inspection.
> 
> File tidak boleh dinyatakan tidak digunakan hanya karena tidak ditemukan melalui pencarian teks biasa.
> 
> ## 2.4 File Classification
> 
> Klasifikasikan setiap kandidat:
> 
> **A. SAFE TO DELETE**
> 
> File yang terbukti tidak diperlukan dan dapat dibuat ulang.
> 
> Contoh:
> - Temporary build artifacts.
> - Regenerable cache.
> - Temporary log files.
> - Duplicate generated exports.
> - Confirmed unused experimental outputs.
> 
> **B. REVIEW BEFORE DELETE**
> 
> File yang membutuhkan verifikasi tambahan.
> 
> Contoh:
> - Old components.
> - Old service classes.
> - Python scripts.
> - Documentation.
> - Dependency packages.
> - Configuration files.
> 
> **C. PROTECTED — MUST KEEP**
> 
> - Laravel active source code.
> - Python scientific engine.
> - Model `.joblib`.
> - Scientific datasets.
> - Database configuration.
> - Active migrations.
> - Tests.
> - Environment configuration.
> - API contracts.
> - Scientific formulas.
> - Model preprocessing.
> - Provenance metadata.
> - Licenses and attribution.
> - Rollback-related files.
> - MapLibre dependency.
> - Alpine.js and Tailwind dependencies.
> - Vite build configuration.
> 
> **D. LEGACY ARCHIVE**
> 
> Source code lama yang masih diperlukan sebagai referensi atau rollback.
> 
> Termasuk:
> - `web/` legacy Next.js source.
> - React components.
> - Old API implementations.
> - Historical migration documentation.
> - Old baseline scripts.
> 
> Jangan menghapus seluruh direktori `web/`.
> 
> ## 2.5 Safe Deletion Policy
> 
> Sebelum menghapus file:
> 
> 1. Catat path.
> 2. Jelaskan alasan.
> 3. Periksa referensi.
> 4. Periksa Git history.
> 5. Pastikan file dapat dipulihkan.
> 6. Pastikan tidak ada runtime dependency.
> 7. Pastikan tidak ada dependency ilmiah.
> 8. Catat tindakan dalam manifest.
> 
> Untuk file source code yang statusnya belum pasti, jangan hapus. Pertahankan atau pindahkan ke quarantine/archive setelah memastikan pemindahan tidak memutus referensi.
> 
> Jangan menjalankan mass deletion.
> 
> DILARANG:
> - Menghapus `.git`.
> - Menghapus `.env`.
> - Menghapus model `.joblib`.
> - Menghapus dataset ilmiah.
> - Menghapus file migration aktif.
> - Menghapus source code lama secara massal.
> - Menghapus test suite.
> - Menghapus license.
> - Menghapus dependency aktif.
> - Menghapus file yang belum diketahui fungsinya.
> 
> ## 2.6 Dependency Audit
> 
> ### Composer
> 
> Audit:
> - `composer.json`
> - `composer.lock`
> - Autoload.
> - Service providers.
> - Runtime packages.
> - Development packages.
> 
> Jangan menghapus dependency yang digunakan secara dinamis.
> 
> ### Frontend
> 
> Audit:
> - `package.json`
> - Lockfile.
> - Vite configuration.
> - Tailwind configuration.
> - Alpine.js.
> - Livewire integration.
> - MapLibre GL JS.
> 
> Pertahankan Node/Bun hanya jika diperlukan sebagai build tooling.
> 
> Node.js tidak boleh menjadi backend runtime.
> 
> Jangan memasukkan React atau ReactDOM sebagai dependency aplikasi.
> 
> ### Python
> 
> Audit:
> - `requirements.txt`
> - `pyproject.toml`
> - Model dependencies.
> - Scientific preprocessing.
> - Runtime scripts.
> 
> Jangan melakukan major dependency upgrade selama cleanup.
> 
> ## 2.7 Cleanup Validation
> 
> Setelah cleanup:
> 
> - Composer validation.
> - Frontend build.
> - Laravel route test.
> - Livewire component tests.
> - Python bridge tests.
> - Scientific model tests.
> - Database connectivity tests.
> - API regression tests.
> - Full existing regression suite.
> 
> Bandingkan ukuran repository sebelum dan sesudah.
> 
> ## 2.8 Deliverables
> 
> Buat:
> 
> 1. `PHASE_3_0_REPOSITORY_AUDIT.md`
> 2. `PHASE_3_0_UNUSED_FILES_MANIFEST.md`
> 3. `PHASE_3_0_DEPENDENCY_AUDIT.md`
> 4. `PHASE_3_0_CLEANUP_CHANGELOG.md`
> 5. `PHASE_3_0_CLEANUP_TEST_REPORT.md`
> 6. `PHASE_3_0_FINAL_READINESS.md`
> 
> Manifest wajib berisi:
> 
> | Field | Description |
> |---|---|
> | File path | Lokasi file |
> | File type | Jenis file |
> | Classification | A/B/C/D |
> | Usage evidence | Bukti pemakaian atau ketidakpemakaian |
> | Action | Delete/Keep/Archive |
> | Reason | Alasan keputusan |
> | Recovery | Cara pemulihan |
> 
> **STOP setelah Phase 3.0. Tunggu persetujuan pengguna.**
> 
> ---
> 
> # 3. PHASE 3.1 — GEOSPATIAL PERFORMANCE & CACHING
> 
> Dikerjakan hanya setelah Phase 3.0 disetujui.
> 
> ## 3.1.1 Objectives
> 
> Optimalkan:
> 
> - `/api/predictions`
> - `/api/grid`
> - `/dashboard/dpi-radar`
> 
> Fokus pada:
> 
> - Query PostGIS.
> - GeoJSON payload.
> - API response time.
> - Cache efficiency.
> - Frontend rendering.
> - Memory usage.
> - Spatial filtering.
> 
> ## 3.1.2 Baseline Benchmark
> 
> Sebelum optimasi, ukur kondisi aktual.
> 
> Catat:
> 
> - Cold-cache latency.
> - Warm-cache latency.
> - Average response time.
> - P95 response time.
> - P99 response time jika jumlah sampel memadai.
> - Payload size.
> - Query execution time.
> - Number of SQL queries.
> - Memory usage.
> - Feature count.
> - Cache hit ratio.
> 
> Lakukan benchmark menggunakan dataset dan parameter yang sama.
> 
> Jangan menggunakan estimasi sebagai benchmark aktual.
> 
> ## 3.1.3 Redis Cache
> 
> Periksa Redis availability.
> 
> Jika tersedia:
> 
> - Gunakan Redis sebagai cache backend.
> - Terapkan Laravel Cache Tags jika didukung driver.
> - Definisikan cache namespace.
> - Buat cache key berdasarkan parameter query.
> - Terapkan TTL sesuai karakteristik data.
> - Buat invalidation strategy.
> - Hindari cache collision.
> - Hindari cache leakage antar-role.
> - Dokumentasikan cache versioning.
> 
> Jika Redis belum tersedia:
> 
> - Dokumentasikan instalasi dan kebutuhan infrastrukturnya.
> - Jangan mengubah konfigurasi global tanpa izin.
> - Jangan mengklaim Redis aktif.
> - Gunakan fallback yang memang tersedia.
> 
> Penting: Laravel file cache tidak boleh diasumsikan mendukung Cache Tags seperti Redis.
> 
> ## 3.1.4 Spatial Query Optimization
> 
> Audit dan optimalkan:
> 
> - `ST_Intersects`
> - `ST_DWithin`
> - `ST_Distance`
> - `ST_MakeEnvelope`
> - `ST_AsGeoJSON`
> - Spatial filtering.
> - Geometry retrieval.
> - Attribute selection.
> 
> Gunakan bounding-box prefilter jika sesuai.
> 
> Pastikan spatial index tetap dimanfaatkan.
> 
> Hindari:
> - SELECT * yang tidak diperlukan.
> - Mengambil seluruh 8.129 grid untuk setiap perubahan viewport.
> - Repeated full table scans.
> - N+1 queries.
> - Unnecessary geometry conversion.
> 
> Jangan mengubah hasil spasial demi mendapatkan latency lebih rendah.
> 
> ## 3.1.5 Performance Target
> 
> Target warm-cache latency:
> 
> `<50 ms` untuk request yang benar-benar dapat dilayani dari cache pada kondisi benchmark yang ditetapkan.
> 
> Target ini bukan jaminan untuk semua request, jaringan, dan kondisi server.
> 
> Laporkan hasil aktual, termasuk apabila target belum tercapai.
> 
> ## 3.1.6 Deliverables
> 
> - `PHASE_3_1_CACHING_ARCHITECTURE.md`
> - `PHASE_3_1_QUERY_OPTIMIZATION_REPORT.md`
> - `PHASE_3_1_PERFORMANCE_BENCHMARK.md`
> - `PHASE_3_1_CACHE_INVALIDATION_REPORT.md`
> - `PHASE_3_1_TEST_REPORT.md`
> - `PHASE_3_1_FINAL_READINESS.md`
> 
> **STOP setelah Phase 3.1. Tunggu persetujuan pengguna.**
> 
> ---
> 
> # 4. PHASE 3.2 — POSTGIS MVT + MAPCN NATIVE BLADE + MAPLIBRE
> 
> Ini merupakan integrasi geospasial dan UI utama Phase 3.
> 
> ## 4.1 FINAL ARCHITECTURE DECISION
> 
> **APPROVED ARCHITECTURE: OPTION 1**
> 
> Implementasikan desain dan pola interaksi mapcn menggunakan:
> 
> - Blade.
> - Alpine.js.
> - Tailwind CSS.
> - MapLibre GL JS.
> 
> mapcn:
> 
> https://www.mapcn.dev/
> 
> Official repository:
> 
> https://github.com/AnmolSaini16/mapcn
> 
> MapLibre:
> 
> https://maplibre.org/
> 
> ### Ketentuan mutlak
> 
> 1. MapLibre GL JS tetap menjadi map rendering engine.
> 2. mapcn menjadi referensi desain, pola komponen, dan interaksi.
> 3. Implementasi harus native Blade + Alpine + Tailwind.
> 4. Jangan memasang React.
> 5. Jangan memasang ReactDOM.
> 6. Jangan menggunakan React Island.
> 7. Jangan mengubah aplikasi menjadi hybrid React/Laravel.
> 8. Jangan mengklaim menggunakan komponen asli React mapcn apabila yang digunakan adalah adaptasi native.
> 9. Jangan mengganti map engine yang telah teruji.
> 
> **No React Island. No React Runtime. Native Laravel Architecture Only.**
> 
> ## 4.2 mapcn Design Research
> 
> Sebelum mengimplementasikan komponen:
> 
> 1. Baca dokumentasi mapcn.
> 2. Inspeksi repository resminya.
> 3. Identifikasi komponen yang relevan untuk SEACAST.
> 4. Pelajari struktur visual dan pola interaksi.
> 5. Periksa lisensi.
> 6. Tentukan bagian yang dapat diadaptasi.
> 7. Tentukan bagian yang harus ditulis ulang menggunakan Blade/Alpine.
> 8. Catat perbedaan implementasi React asli dengan versi native.
> 
> Jangan menyalin seluruh source code secara membabi buta.
> 
> Jangan menganggap komponen React dapat langsung dipakai dalam Blade.
> 
> Gunakan referensi desain dan implementasi ulang sesuai teknologi target.
> 
> Buat:
> 
> `docs/migration/PHASE_3_2_MAPCN_DESIGN_ADOPTION.md`
> 
> ## 4.3 Visual Direction
> 
> Gunakan karakter desain:
> 
> **Scientific Ocean Intelligence — Dark Geospatial Command Interface**
> 
> Arah visual:
> 
> - Dark ocean interface.
> - Floating glassmorphism controls.
> - Subtle borders.
> - Translucent dark panels.
> - Clean typography hierarchy.
> - Rounded card-based popups.
> - Minimal custom SVG icons.
> - Subtle micro-interactions.
> - Responsive spatial controls.
> - Clear scientific legend.
> - High information density without clutter.
> 
> Hindari:
> 
> - Generic admin dashboard.
> - Excessive gradients.
> - Excessive glassmorphism.
> - Unnecessary animations.
> - Oversized controls.
> - Decorative elements tanpa fungsi.
> - Generic AI-generated dashboard aesthetics.
> - Popup yang menutupi area analisis penting.
> 
> Prioritaskan keterbacaan data spasial dan kemudahan interaksi.
> 
> ## 4.4 Native Component Architecture
> 
> Bangun reusable Blade components:
> 
> `resources/views/components/ui/map.blade.php`
> 
> `resources/views/components/ui/map-controls.blade.php`
> 
> `resources/views/components/ui/map-marker.blade.php`
> 
> `resources/views/components/ui/map-popup.blade.php`
> 
> `resources/views/components/ui/map-layers.blade.php`
> 
> `resources/views/components/ui/map-legend.blade.php`
> 
> `resources/views/components/ui/map-inspector.blade.php`
> 
> Sesuaikan direktori jika struktur project yang telah berjalan memiliki konvensi berbeda. Jangan membuat duplikasi component system.
> 
> ### A. Map Container
> 
> `<x-ui.map>`
> 
> Fungsi:
> - MapLibre initialization.
> - Map lifecycle.
> - Map resize.
> - Source management.
> - Layer management.
> - Viewport management.
> - Map event handling.
> 
> ### B. Map Controls
> 
> `<x-ui.map-controls>`
> 
> Kontrol:
> - Zoom in.
> - Zoom out.
> - Compass reset.
> - Locate.
> - Recenter homeport.
> - Fullscreen.
> 
> Gunakan floating pill atau compact control group dengan dark translucent surface.
> 
> ### C. Map Marker
> 
> `<x-ui.map-marker>`
> 
> Fungsi:
> - Homeport marker.
> - Operational marker.
> - Selected location.
> - Status indicator.
> - Optional pulse ring.
> 
> Animasi pulse hanya untuk marker yang memiliki makna operasional. Hindari animasi dekoratif pada semua grid.
> 
> ### D. Map Popup
> 
> `<x-ui.map-popup>`
> 
> Tampilkan:
> - Grid ID.
> - Koordinat.
> - Species HSI.
> - DOM zone.
> - Bycatch category.
> - Oceanographic variables.
> - Data timestamp.
> - Data provenance.
> 
> Tampilkan hanya atribut yang benar-benar tersedia.
> 
> ### E. Map Layers
> 
> `<x-ui.map-layers>`
> 
> Layer selection:
> - HSI Cakalang.
> - HSI Madidihang.
> - HSI Albakor.
> - DOM.
> - Bycatch.
> - Bathymetry jika sumber terverifikasi.
> - Additional oceanographic layers jika tersedia.
> 
> Gunakan segmented control atau layer panel yang ringkas.
> 
> ### F. Map Legend
> 
> `<x-ui.map-legend>`
> 
> Legend harus:
> - Dinamis sesuai layer aktif.
> - Menggunakan rentang nilai yang benar.
> - Menampilkan satuan.
> - Memiliki kategori warna konsisten.
> - Tidak menampilkan kategori yang tidak tersedia.
> 
> ### G. Map Inspector
> 
> `<x-ui.map-inspector>`
> 
> Tampilkan informasi grid terpilih secara terstruktur.
> 
> Jangan menggunakan mock attributes.
> 
> ## 4.5 MapLibre Lifecycle Integration
> 
> Tentukan satu pemilik lifecycle peta.
> 
> MapLibre tidak boleh diinisialisasi berulang oleh Alpine dan Livewire secara bersamaan.
> 
> Pastikan:
> 
> - Map initialization hanya satu kali.
> - Event listener tidak terduplikasi.
> - Map instance dibersihkan ketika komponen benar-benar dilepas.
> - Livewire DOM morphing tidak merusak map canvas.
> - Filter state tersinkronisasi secara terkontrol.
> - Resize ditangani dengan benar.
> - Tidak terjadi memory leak.
> - Map tidak melakukan full reload untuk perubahan filter biasa.
> 
> Gunakan lifecycle hooks yang sesuai dengan versi Livewire aktual.
> 
> Jangan menggunakan `wire:ignore` secara sembarangan tanpa menjelaskan konsekuensinya terhadap sinkronisasi state.
> 
> ## 4.6 Map Controls Behavior
> 
> PPN Prigi:
> 
> - Longitude: 111.7275°E.
> - Latitude: -8.2833°S.
> 
> Fitur:
> 
> 1. Zoom in.
> 2. Zoom out.
> 3. Compass reset.
> 4. Locate homeport.
> 5. Recenter map.
> 6. Fullscreen.
> 7. Layer selector.
> 8. Map reset.
> 
> Semua kontrol harus berfungsi nyata.
> 
> Tambahkan:
> - Tooltip.
> - Accessible label.
> - Keyboard accessibility.
> - Appropriate focus states.
> - Error handling.
> - Mobile touch behavior.
> 
> Jangan membuat tombol dekoratif tanpa fungsi.
> 
> ## 4.7 PostGIS MVT
> 
> Implementasikan Mapbox Vector Tile dengan:
> 
> - `ST_AsMVT`
> - `ST_AsMVTGeom`
> - `ST_TileEnvelope`
> 
> Pola endpoint:
> 
> `/api/tiles/{layer}/{z}/{x}/{y}.pbf`
> 
> Validasi:
> - Layer allowlist.
> - z/x/y bounds.
> - Query parameter.
> - User authorization.
> - Rate limiting.
> - Cache policy.
> - Empty tile behavior.
> - Invalid tile behavior.
> 
> Jangan menerima nama tabel atau kolom SQL bebas dari request.
> 
> Gunakan parameter binding dan SQL yang dikontrol server.
> 
> Gunakan:
> - EPSG:3857 untuk tile coordinate handling.
> - Transformasi geometri yang benar.
> - Spatial index.
> - Geometry clipping.
> - Simplification yang terukur jika diperlukan.
> 
> Jangan mengubah geometri sumber EPSG:4326.
> 
> ## 4.8 MapLibre MVT Integration
> 
> Pastikan MapLibre dapat menggunakan:
> 
> - GeoJSON source.
> - Vector tile source.
> - Dynamic filters.
> - Layer-specific styling.
> - Feature selection.
> - Feature inspection.
> - Popup retrieval.
> - Viewport loading.
> 
> Pertahankan GeoJSON API untuk kebutuhan:
> - Analisis.
> - Feature inspection.
> - Data export.
> - Compatibility.
> 
> MVT adalah format penyajian, bukan sumber data ilmiah baru.
> 
> Pastikan hasil visual MVT konsisten dengan hasil query PostGIS.
> 
> ## 4.9 DPI Radar Transformation
> 
> Integrasikan desain baru ke:
> 
> `/dashboard/dpi-radar`
> 
> Pertahankan seluruh fitur Phase 2:
> 
> - Species HSI.
> - DOM Z1–Z5 dan GEN.
> - Bycatch Green–Yellow–Red.
> - Dynamic filters.
> - Grid inspection.
> - Homeport Prigi.
> - Layer visibility.
> - Legend.
> - Viewport interaction.
> 
> Jangan mengubah formula atau threshold ilmiah.
> 
> Jangan menghapus fungsi lama sebelum pengganti teruji.
> 
> ## 4.10 Scientific Map Integrity
> 
> Tetap pertahankan caveat:
> 
> - SDM evaluation menggunakan exploratory heuristic screening dan belum merupakan validasi independen berbasis logbook.
> - Bycatch adalah operational oceanographic/bathymetric advisory, bukan instrumen resmi penegakan IOTC.
> - BMKG fallback merupakan simulasi lokal terkalibrasi, bukan telemetry live.
> - Particle/current animation harus diberi label simulasi apabila bukan observasi.
> - Bathymetry hanya boleh menyebut GEBCO jika sumber aktual telah diverifikasi.
> 
> ## 4.11 Deliverables
> 
> - `PHASE_3_2_MAPCN_DESIGN_ADOPTION.md`
> - `PHASE_3_2_NATIVE_COMPONENT_ARCHITECTURE.md`
> - `PHASE_3_2_MVT_ARCHITECTURE.md`
> - `PHASE_3_2_TILE_API_REPORT.md`
> - `PHASE_3_2_MAPLIBRE_INTEGRATION_REPORT.md`
> - `PHASE_3_2_ACCESSIBILITY_REPORT.md`
> - `PHASE_3_2_PERFORMANCE_REPORT.md`
> - `PHASE_3_2_TEST_REPORT.md`
> - `PHASE_3_2_FINAL_READINESS.md`
> 
> **STOP setelah Phase 3.2. Tunggu persetujuan pengguna.**
> 
> ---
> 
> # 5. PHASE 3.3 — FLEET & PORT LANDING ANALYTICS
> 
> Dikerjakan setelah Phase 3.2 disetujui.
> 
> ## 5.1 Data Baseline
> 
> Gunakan data aktual:
> 
> ### prigi_port_landings
> - 132 monthly records.
> - January 2015–December 2025.
> - Total reported landings: 18,405.33 tonnes.
> 
> ### prigi_fleet_by_gt
> - 3 aggregation records.
> - 1,269 vessels represented.
> - 850 vessels below 10 GT.
> - 165 vessels 10–20 GT.
> - 254 vessels 20–30 GT.
> 
> Tiga baris agregasi tidak boleh dianggap sebagai 1.269 record kapal individual.
> 
> ## 5.2 Analytics Features
> 
> Buat dashboard analitik:
> 
> - Monthly landing trends.
> - Annual landing trends.
> - Fleet composition by GT.
> - Landing contribution.
> - Temporal comparison.
> - Landing distribution.
> - Operational port indicators.
> 
> Seluruh visualisasi wajib menggunakan query backend dan data aktual.
> 
> Tidak boleh menggunakan data dummy sebagai data operasional.
> 
> ## 5.3 CPUE Scientific Restriction
> 
> Data pendaratan dan agregasi jumlah kapal tidak cukup untuk menghitung standardized CPUE.
> 
> Jangan membuat:
> - CPUE berdasarkan distance zone tanpa data lokasi penangkapan dan effort.
> - CPUE berdasarkan GT tanpa data effort per kelas kapal.
> - Produktivitas kapal individual dari data agregasi.
> - Vessel tracking tanpa AIS/VMS atau sumber posisi kapal.
> 
> Jika data effort tidak tersedia:
> 
> - Sajikan landing trends.
> - Sajikan fleet composition.
> - Sajikan indikator nominal yang memang dapat dihitung.
> - Gunakan label yang tidak menyesatkan.
> - Tampilkan data limitation.
> 
> Jika data tambahan ditemukan, audit:
> - Data source.
> - Trip identifier.
> - Vessel identifier.
> - Catch quantity.
> - Fishing effort.
> - Fishing location.
> - Fishing duration.
> - Temporal coverage.
> 
> Jangan menghitung CPUE hanya dengan membagi total pendaratan dengan jumlah kapal.
> 
> ## 5.4 Deliverables
> 
> - `PHASE_3_3_FLEET_ANALYTICS_REPORT.md`
> - `PHASE_3_3_PORT_LANDING_ANALYTICS_REPORT.md`
> - `PHASE_3_3_CPUE_DATA_LIMITATION_REPORT.md`
> - `PHASE_3_3_UI_IMPLEMENTATION_REPORT.md`
> - `PHASE_3_3_TEST_REPORT.md`
> - `PHASE_3_3_FINAL_READINESS.md`
> 
> **STOP setelah Phase 3.3. Tunggu persetujuan pengguna.**
> 
> ---
> 
> # 6. PHASE 3.4 — SCIENTIFIC EXPORT ENGINE
> 
> Dikerjakan setelah Phase 3.3 disetujui.
> 
> ## 6.1 Supported Formats
> 
> Implementasikan:
> 
> 1. GeoJSON.
> 2. CSV.
> 3. ESRI Shapefile.
> 
> Pastikan hasil ekspor dapat digunakan dalam QGIS dan ArcGIS Pro.
> 
> ## 6.2 Export Features
> 
> Sediakan ekspor untuk dataset yang diizinkan:
> 
> - Canonical grid.
> - Species HSI.
> - DOM zones.
> - Bycatch classification.
> - Oceanographic layers.
> - Port landing analytics.
> - Fleet aggregation.
> 
> Semua ekspor harus mengikuti filter dan hak akses pengguna.
> 
> ## 6.3 Metadata Requirements
> 
> Setiap file ekspor harus memiliki metadata:
> 
> - Dataset name.
> - Layer name.
> - Export timestamp.
> - Data time range.
> - Source.
> - CRS/EPSG.
> - Variable units.
> - Processing method.
> - Model version.
> - Filter parameters.
> - Provenance.
> - Scientific caveats.
> 
> ### GeoJSON
> 
> - Validate geometry.
> - Preserve coordinate correctness.
> - Include CRS context through metadata/documentation.
> - Never perform unverified coordinate conversion.
> 
> ### CSV
> 
> - UTF-8.
> - Clear headers.
> - Explicit units.
> - Proper null handling.
> - Metadata sidecar where necessary.
> 
> ### Shapefile
> 
> - Include `.shp`.
> - Include `.shx`.
> - Include `.dbf`.
> - Include `.prj`.
> - Include encoding metadata when needed.
> - Handle field name length limitations.
> - Package all files into ZIP.
> 
> ## 6.4 Security
> 
> - Validate export filters.
> - Apply authorization.
> - Prevent path traversal.
> - Set export size limits.
> - Use queues for large exports.
> - Keep export files in controlled storage.
> - Apply expiration and cleanup policy.
> - Prevent access to other users' export files.
> - Never export credentials or internal secrets.
> 
> ## 6.5 Deliverables
> 
> - `PHASE_3_4_EXPORT_ARCHITECTURE.md`
> - `PHASE_3_4_GEOJSON_VALIDATION_REPORT.md`
> - `PHASE_3_4_CSV_VALIDATION_REPORT.md`
> - `PHASE_3_4_SHAPEFILE_VALIDATION_REPORT.md`
> - `PHASE_3_4_EXPORT_SECURITY_REPORT.md`
> - `PHASE_3_4_TEST_REPORT.md`
> - `PHASE_3_4_FINAL_READINESS.md`
> 
> **STOP setelah Phase 3.4. Tunggu persetujuan pengguna.**
> 
> ---
> 
> # 7. IMMUTABLE SCIENTIFIC BASELINE
> 
> Seluruh Phase 3 wajib mempertahankan baseline berikut.
> 
> ## 7.1 Canonical Grids
> 
> - 8,129 valid polygons.
> - EPSG:4326.
> - 0.10° grid resolution.
> - GiST index.
> - Spatial extent sesuai audit Phase 2.11.
> - Checksum baseline sesuai hasil audit.
> 
> Jangan mengubah geometri sumber.
> 
> ## 7.2 Scientific Data
> 
> - `daily_predictions`: 8,129 rows untuk baseline tanggal yang telah diaudit.
> - `grid_monthly_predictions`: 97,548 rows.
> - `prigi_port_landings`: 132 records.
> - `prigi_fleet_by_gt`: 3 aggregation records representing 1,269 vessels.
> 
> ## 7.3 Ensemble Weights
> 
> Cakalang:
> - MaxEnt: 0.320.
> - RF: 0.355.
> - GLM: 0.325.
> 
> Madidihang:
> - MaxEnt: 0.295.
> - RF: 0.365.
> - GLM: 0.340.
> 
> Albakor:
> - MaxEnt: 0.000.
> - RF: 0.517.
> - GLM: 0.483.
> 
> Jangan mengubah bobot model.
> 
> ## 7.4 DOM Baseline
> 
> - Z4: depth <=150 m and port distance <=15 NM.
> - Z5: depth 150–1200 m, SST <=26.5°C, SST gradient >=0.035°C/km.
> - Z3: Chl-a >=0.40 mg/m³ and SST gradient >=0.035°C/km.
> - Z1: distance <=12 NM and Cakalang or Madidihang HSI >=0.55.
> - Z2: distance 12–60 NM and Cakalang or Madidihang HSI >=0.55.
> - Priority: Z4 → Z5 → Z3 → Z1 → Z2 → GEN.
> 
> ## 7.5 Bycatch
> 
> Pertahankan implementasi yang telah diaudit.
> 
> Jangan mengubah Green, Yellow, Red logic.
> 
> Tetap gunakan label operational advisory, bukan official IOTC enforcement.
> 
> ## 7.6 Other Scientific Caveats
> 
> - AUC/TSS bukan HSI.
> - Model evaluation belum merupakan independent logbook spatial validation.
> - CPUE belum standardized tanpa fishing effort.
> - BMKG fallback bukan live telemetry.
> - Simulated currents harus dilabeli simulasi.
> - Bathymetry provenance harus dapat diverifikasi.
> 
> ---
> 
> # 8. DATABASE & SECURITY GOVERNANCE
> 
> Wajib:
> 
> - Source scientific database tetap read-only.
> - Gunakan `seacast_readonly` untuk data sumber.
> - Jangan memberikan write privileges kepada akun tersebut.
> - Jangan mengubah schema sumber.
> - Gunakan runtime schema terpisah jika memerlukan tabel baru.
> - Gunakan least privilege.
> - Semua SQL parameterized.
> - Validasi seluruh request.
> - Pertahankan session authentication.
> - Pertahankan RBAC.
> - Pertahankan CSRF.
> - Pertahankan rate limiting.
> - Jangan mengekspos internal diagnostics kepada role yang tidak berwenang.
> 
> DILARANG:
> 
> - `migrate:fresh`.
> - `db:wipe`.
> - `DROP`.
> - `TRUNCATE`.
> - Mass DELETE.
> - Destructive migration.
> - Unapproved production deployment.
> - Unapproved global environment modification.
> 
> ---
> 
> # 9. CROSS-PHASE REGRESSION TESTING
> 
> Setelah setiap subphase, jalankan pengujian yang relevan.
> 
> Pertahankan regression coverage:
> 
> - Phase 1 foundation.
> - Phase 1.1 security and database.
> - Phase 2 scientific engine.
> - Phase 2.11 independent audit baselines.
> 
> Test minimum:
> 
> 1. Laravel boot.
> 2. Authentication and RBAC.
> 3. Database read-only.
> 4. PostGIS query.
> 5. Python bridge.
> 6. Species inference.
> 7. HSI.
> 8. DOM.
> 9. Bycatch.
> 10. Dynamic filters.
> 11. Radar APIs.
> 12. MapLibre.
> 13. MVT.
> 14. Cache invalidation.
> 15. Analytics.
> 16. Export validation.
> 17. File cleanup regression.
> 18. Frontend build.
> 
> Laporkan:
> 
> - Tests executed.
> - Assertions.
> - Passed.
> - Failed.
> - Skipped.
> - Execution duration.
> - Mocked tests.
> - Real integration tests.
> 
> Jangan mengklaim 100% PASS jika masih ada test yang gagal atau dilewati tanpa penjelasan.
> 
> ---
> 
> # 10. PHASE 3 GLOBAL DOCUMENTATION
> 
> Buat:
> 
> `docs/migration/PHASE_3_CHANGELOG.md`
> 
> `docs/migration/PHASE_3_ARCHITECTURE_DECISIONS.md`
> 
> `docs/migration/PHASE_3_TECHNICAL_DEBT_REGISTER.md`
> 
> `docs/migration/PHASE_3_SCIENTIFIC_INTEGRITY_REPORT.md`
> 
> `docs/migration/PHASE_3_SECURITY_REPORT.md`
> 
> `docs/migration/PHASE_3_TEST_REPORT.md`
> 
> `docs/migration/PHASE_3_FINAL_READINESS.md`
> 
> Setiap laporan harus membedakan:
> 
> - Implemented.
> - Tested.
> - Verified.
> - Partially verified.
> - Deferred.
> - Not implemented.
> 
> Jangan menyebut suatu fitur aktif jika hanya berupa placeholder atau rancangan.
> 
> ---
> 
> # 11. EXECUTION GOVERNANCE — STRICT APPROVAL GATES
> 
> Phase 3 wajib dilaksanakan dengan urutan:
> 
> | Subphase | Scope | Approval Required |
> |---|---|---|
> | 3.0 | Repository Cleanup | Yes |
> | 3.1 | Performance & Caching | Yes |
> | 3.2 | MVT + mapcn Native UI + MapLibre | Yes |
> | 3.3 | Fleet & Port Landing Analytics | Yes |
> | 3.4 | Scientific Export Engine | Yes |
> 
> Aturan:
> 
> 1. Kerjakan hanya satu subphase dalam satu waktu.
> 2. Jangan mulai subphase berikutnya sebelum persetujuan eksplisit pengguna.
> 3. Jangan menggabungkan seluruh implementasi dalam satu batch.
> 4. Jangan melakukan scope expansion.
> 5. Jangan melakukan destructive cleanup.
> 6. Jangan mengubah scientific baseline.
> 7. Laporkan semua masalah dan ketidaksesuaian.
> 8. Jika terdapat risiko kritis, STOP dan minta persetujuan.
> 
> ---
> 
> # 12. START EXECUTION — PHASE 3.0 ONLY
> 
> Mulai sekarang dengan:
> 
> **PHASE 3.0 — FORENSIC REPOSITORY CLEANUP & TECHNICAL DEBT AUDIT**
> 
> Urutan kerja:
> 
> 1. Discover actual workspace Skills.
> 2. Read migration and audit documents.
> 3. Inspect repository and Git status.
> 4. Inventory all files and dependencies.
> 5. Detect unused files.
> 6. Classify every cleanup candidate.
> 7. Create deletion manifest.
> 8. Execute only safe and verified cleanup.
> 9. Preserve legacy source and rollback capability.
> 10. Run full regression tests.
> 11. Measure repository size before and after.
> 12. Generate all Phase 3.0 reports.
> 
> Setelah selesai, berikan ringkasan kepada pengguna:
> 
> - Total files inspected.
> - Confirmed unused files.
> - Files deleted.
> - Files archived.
> - Files preserved.
> - Dependencies removed.
> - Repository size before and after.
> - Build results.
> - Test results.
> - Scientific integrity status.
> - Remaining risks.
> 
> **FINAL STOP INSTRUCTION:**
> 
> Jangan memulai Phase 3.1.
> 
> Jangan memulai implementasi mapcn.
> 
> Jangan membuat MVT endpoint.
> 
> Jangan mengubah DPI Radar.
> 
> Jangan melakukan analytics expansion.
> 
> Selesaikan Phase 3.0 saja, tampilkan bukti implementasi, lalu tunggu persetujuan eksplisit pengguna.
> 
> **FINAL PROJECT OBJECTIVE:**
> 
> Build SEACAST PRIGI V3 into a clean, high-performance, scientifically transparent, maintainable Scientific Ocean Intelligence Platform with a native Laravel geospatial interface inspired by mapcn, powered by MapLibre GL JS and PostGIS, without compromising the scientific integrity of the system.

#### Prompt #118 — `2026-11-04 18:58:44 WIB` (Step `9827`, Baris Log `9827`)

![Bukti Screenshot Prompt #118](prompt_screenshots/prompt_118.png)

> lanjutkan

#### Prompt #119 — `2026-11-04 19:29:48 WIB` (Step `10035`, Baris Log `10035`)

![Bukti Screenshot Prompt #119](prompt_screenshots/prompt_119.png)

> selesaikan semuanya

#### Prompt #120 — `2026-11-04 20:04:27 WIB` (Step `10281`, Baris Log `10281`)

![Bukti Screenshot Prompt #120](prompt_screenshots/prompt_120.png)

> next phase

#### Prompt #121 — `2026-11-04 20:09:45 WIB` (Step `10319`, Baris Log `10319`)

![Bukti Screenshot Prompt #121](prompt_screenshots/prompt_121.png)

> okee lakukan sekarang semuanya untuk phase 4

#### Prompt #122 — `2026-11-04 20:27:51 WIB` (Step `10461`, Baris Log `10461`)

![Bukti Screenshot Prompt #122](prompt_screenshots/prompt_122.png)

> lanjut ke phase 5 dan 6

#### Prompt #123 — `2026-11-04 20:33:43 WIB` (Step `10482`, Baris Log `10482`)

![Bukti Screenshot Prompt #123](prompt_screenshots/prompt_123.png)

> lanjutkan

#### Prompt #124 — `2026-11-04 21:08:32 WIB` (Step `10839`, Baris Log `10839`)

![Bukti Screenshot Prompt #124](prompt_screenshots/prompt_124.png)

> # TASK: COMPREHENSIVE SEACAST PROJECT AUDIT & EXECUTIVE SUMMARY GENERATION
> 
> ## 1. ROLE
> 
> Bertindak sebagai Senior Technical Architect, Marine Fisheries Data Scientist, Oceanographic Research Analyst, dan Scientific Project Documentation Specialist.
> 
> Tugas Anda adalah melakukan pemeriksaan menyeluruh terhadap proyek **SEACAST PRIGI V3**, kemudian menyusun dokumen Executive Summary yang komprehensif, sistematis, ilmiah, dan berdasarkan kondisi implementasi proyek yang sebenarnya.
> 
> Dokumen ini harus menggambarkan:
> - Latar belakang dan urgensi proyek.
> - Visi dan tujuan SEACAST.
> - Integrasi lima mata kuliah.
> - Cakupan geografis dan objek penelitian.
> - Sumber dan karakteristik data.
> - Metodologi analisis dan pemodelan.
> - Arsitektur teknologi.
> - Modul dan fitur sistem.
> - Status pengembangan aktual.
> - Keterbatasan ilmiah dan teknis.
> - Roadmap pengembangan.
> - Luaran dan kontribusi yang diharapkan.
> 
> **PENTING: Jangan membuat dokumen berdasarkan asumsi atau hanya berdasarkan nama proyek. Audit repository dan artefak yang benar-benar tersedia terlebih dahulu.**
> 
> ---
> 
> ## 2. PROJECT BACKGROUND
> 
> SEACAST merupakan proyek pengembangan sistem informasi kelautan dan perikanan berbasis integrasi data oseanografi, meteorologi, statistik perikanan, analisis spasial, dan kecerdasan artifisial.
> 
> Proyek ini berawal dari pemanfaatan laporan statistik tahunan PPN Prigi periode 2015–2025.
> 
> Data statistik tersebut mencakup:
> - Produksi hasil tangkapan.
> - Komposisi jenis ikan.
> - Jumlah trip penangkapan.
> - Jumlah kapal.
> - Kategori ukuran kapal berdasarkan GT.
> - Informasi statistik perikanan lainnya.
> 
> Data tersebut kemudian dikembangkan menjadi fondasi analisis yang diintegrasikan dengan parameter oseanografi dan data geospasial.
> 
> Cakupan analisis diperluas ke **WPPNRI 573**, yaitu wilayah perairan Samudra Hindia selatan Pulau Jawa hingga Bali.
> 
> Tiga spesies target utama:
> 1. Cakalang (*Katsuwonus pelamis*).
> 2. Madidihang (*Thunnus albacares*).
> 3. Albakor (*Thunnus alalunga*).
> 
> Pengembangan integrasi statistik perikanan juga diarahkan pada tiga pelabuhan:
> 1. PPN Palabuhanratu — Jawa Barat.
> 2. PPN Prigi — Jawa Timur.
> 3. PPN Pengambengan — Bali.
> 
> PPN Prigi merupakan sumber data awal. Data PPN Palabuhanratu dan PPN Pengambengan masih dalam proses pengajuan dan belum boleh dinyatakan sudah terintegrasi apabila belum ditemukan bukti implementasinya.
> 
> ---
> 
> ## 3. FIVE ACADEMIC COURSES INTEGRATION
> 
> SEACAST merupakan proyek integrasi lima mata kuliah berikut. Gunakan nama ini secara konsisten dan jangan menambahkan mata kuliah keenam.
> 
> | Mata kuliah | Implementasi |
> |---|---|
> | Dinamika Populasi Ikan | Analisis dinamika sumber daya ikan, tren produksi, komposisi spesies, dan indikator populasi. |
> | Kecerdasan Artifisial | Machine learning, pemodelan HSI, prediksi, klasifikasi, dan otomatisasi analisis. |
> | Meteorologi dan Klimatologi Laut | Analisis kondisi cuaca, angin, curah hujan, dan dinamika atmosfer-laut. |
> | Analisis Hasil Tangkapan | Analisis komposisi spesies, produksi, trip, produktivitas, dan CPUE. |
> | Konservasi Sumberdaya Perairan | Identifikasi habitat penting, kawasan konservasi, dan rekomendasi pengelolaan sumber daya ikan. |
> 
> Parameter oseanografi seperti SST, klorofil-a, arus, dan batimetri merupakan komponen data serta analisis pendukung, bukan mata kuliah tambahan.
> 
> ---
> 
> ## 4. REQUIRED REPOSITORY AUDIT
> 
> Lakukan audit repository secara menyeluruh, tetapi bersifat READ-ONLY.
> 
> Periksa:
> 
> 1. Struktur direktori dan arsitektur aplikasi.
> 2. README, dokumentasi teknis, laporan audit, changelog, dan roadmap.
> 3. Source code Google Earth Engine.
> 4. Notebook Google Colab dan script Python.
> 5. Dataset CSV dan struktur kolomnya.
> 6. Artefak model `.joblib` dan konfigurasi preprocessing.
> 7. Database schema, migration, tabel, dan relasi.
> 8. API endpoints dan integrasi backend.
> 9. Modul frontend, peta, dashboard, dan visualisasi.
> 10. Laravel Scheduler, Queue, dan proses otomatisasi.
> 11. Integrasi sumber data eksternal.
> 12. Test suite dan hasil pengujian yang tersedia.
> 
> Periksa pula dokumen dan artefak dari fase pengembangan sebelumnya, termasuk Phase 0, Phase 1, Phase 1.1, Phase 2, Phase 2.11, dan Phase 3 apabila tersedia.
> 
> Jangan menganggap laporan fase sebelumnya sebagai bukti implementasi terkini tanpa memeriksa source code dan hasil pengujiannya.
> 
> ### Aturan audit
> 
> - Jangan mengubah source code.
> - Jangan menjalankan migration yang mengubah database.
> - Jangan menghapus atau mengganti dataset.
> - Jangan melakukan retraining model.
> - Jangan mengubah konfigurasi produksi.
> - Jangan menghentikan atau menjalankan server.
> - Jangan melakukan refactoring.
> - Jangan membuat perubahan terhadap pipeline yang sudah ada.
> 
> Tugas ini hanya untuk inspeksi, verifikasi, analisis, dan dokumentasi.
> 
> ---
> 
> ## 5. SCIENTIFIC DATA AUDIT
> 
> Audit seluruh sumber data yang digunakan atau direncanakan.
> 
> ### A. Fisheries Statistics
> 
> Periksa:
> - Rentang tahun data.
> - Jumlah record.
> - Struktur variabel.
> - Konsistensi satuan.
> - Kelengkapan data.
> - Perbedaan data produksi, trip, kapal, dan ukuran armada.
> - Ketersediaan data per spesies.
> - Ketersediaan data per bulan atau tahun.
> 
> Bedakan dengan tegas:
> - Data yang sudah tersedia.
> - Data yang sedang diajukan.
> - Data yang belum tersedia.
> - Data yang baru direncanakan.
> 
> ### B. Oceanographic Data
> 
> Audit sumber aktual pada script GEE, bukan hanya dokumentasi.
> 
> Periksa:
> - SST.
> - Chlorophyll-a.
> - Ocean current.
> - Wind speed.
> - Wind stress.
> - Ekman upwelling velocity.
> - Bathymetry.
> - Spatial resolution.
> - Temporal resolution.
> - Data availability.
> - Latency.
> - Unit.
> - Missing values.
> - Processing methods.
> 
> Khusus ocean current:
> - HYCOM tetap dipertahankan sebagai sumber historis.
> - Copernicus Marine ditetapkan sebagai sumber utama untuk melengkapi data arus periode terbaru.
> - Periksa apakah integrasi Copernicus Marine benar-benar sudah berjalan atau masih berupa keputusan desain.
> - Jangan mengklaim integrasi sudah selesai jika belum ada implementasi.
> 
> ### C. Meteorological Data
> 
> Periksa integrasi BMKG:
> - Apakah API sudah tersedia?
> - Apakah credentials sudah dikonfigurasi?
> - Apakah data benar-benar diterima?
> - Apakah data hanya simulasi atau fallback?
> - Apakah informasi cuaca laut sudah terintegrasi ke aplikasi?
> 
> Jangan menyebut data simulasi sebagai data real-time.
> 
> ### D. Spatial Data
> 
> Periksa:
> - Batas WPPNRI 573.
> - Sumber geospasial BIG.
> - AOI.
> - Grid geometry.
> - Coordinate reference system.
> - Grid resolution.
> - Spatial coverage.
> - Port coordinates.
> - Distance-to-port calculation.
> - Marine conservation area data.
> 
> ---
> 
> ## 6. MACHINE LEARNING AND SCIENTIFIC MODEL AUDIT
> 
> Audit seluruh model yang tersedia untuk tiga spesies target.
> 
> Periksa:
> - MaxEnt.
> - Generalized Linear Model (GLM).
> - Random Forest.
> - Ensemble model.
> - Feature engineering.
> - Training dataset.
> - Target labels.
> - Sampling strategy.
> - Preprocessing.
> - Scaler.
> - Hyperparameters.
> - Cross-validation.
> - AUC.
> - Model artifacts.
> - Prediction pipeline.
> 
> Periksa sepuluh variabel yang digunakan atau direncanakan:
> 
> 1. `sst`
> 2. `grad_sst`
> 3. `front_indicator`
> 4. `chla`
> 5. `current_velocity`
> 6. `wind_speed`
> 7. `wind_stress`
> 8. `ekman_upwelling_velocity`
> 9. `depth`
> 10. `dist_port_km`
> 
> Pastikan seluruh model menggunakan fitur, urutan kolom, satuan, preprocessing, dan scaler yang kompatibel.
> 
> Evaluasi juga:
> - Apakah model menggunakan label observasi aktual atau synthetic ecological proxy labels?
> - Apakah terdapat data leakage?
> - Apakah validasi dilakukan secara random atau spatial/temporal?
> - Apakah AUC merepresentasikan validasi independen?
> - Apakah HSI dapat dibandingkan antarwaktu?
> - Apakah model dapat digunakan untuk inference terhadap data baru?
> 
> **Penting:** AUC 0,60–0,75 tidak otomatis berarti model gagal. Interpretasikan hasil secara ilmiah sesuai karakteristik data, metode validasi, dan keterbatasan dataset.
> 
> Jangan menyatakan HSI sebagai probabilitas keberadaan ikan atau probabilitas tangkapan apabila model tidak mendukung interpretasi tersebut.
> 
> ---
> 
> ## 7. EXPECTED SEACAST SYSTEM MODULES
> 
> Analisis keenam modul berikut berdasarkan status implementasinya.
> 
> ### 7.1 Habitat Suitability Intelligence
> 
> Informasi kesesuaian lingkungan untuk:
> - Cakalang.
> - Madidihang.
> - Albakor.
> 
> ### 7.2 Potential Fishing Ground Intelligence
> 
> Identifikasi wilayah potensial penangkapan dengan mempertimbangkan:
> - HSI.
> - Kondisi oseanografi.
> - Ocean fronts.
> - Kedalaman.
> - Jarak pelabuhan.
> - Kondisi meteorologi.
> - Keselamatan pelayaran.
> 
> ### 7.3 Ecological Intelligence
> 
> Terdiri atas:
> - Feeding ground.
> - Spawning ground.
> - Nursery ground.
> 
> Jangan sekadar mengubah nama output HSI menjadi feeding, spawning, atau nursery ground.
> 
> Audit kebutuhan indikator ekologis, data biologis, dan referensi ilmiah yang diperlukan.
> 
> Jika belum memiliki bukti biologis, tampilkan sebagai potensi kesesuaian lingkungan atau kandidat habitat ekologis.
> 
> ### 7.4 Fisheries Analytics
> 
> Terdiri atas:
> - Production trends.
> - Species composition.
> - Fleet statistics.
> - Fishing trips.
> - Catch analysis.
> - Productivity analysis.
> - CPUE development.
> 
> Bedakan CPUE historis, CPUE terstandardisasi, dan prediksi CPUE.
> 
> Data agregat tahunan atau bulanan tidak boleh langsung diklaim mampu menghasilkan prediksi CPUE harian tanpa data tangkapan dan upaya penangkapan dengan resolusi yang sesuai.
> 
> ### 7.5 Marine Meteorology Intelligence
> 
> Informasi:
> - Weather.
> - Wind.
> - Rainfall.
> - Sea conditions.
> - Wave information jika tersedia.
> - Marine weather warnings.
> - Fishing safety information.
> 
> ### 7.6 Conservation Intelligence
> 
> Informasi:
> - Existing marine protected areas.
> - Potential ecological priority areas.
> - Feeding, spawning, dan nursery habitat candidates.
> - Spatial overlay.
> - Conservation planning support.
> 
> Jangan menyatakan rekomendasi sistem sebagai penetapan kawasan konservasi resmi.
> 
> ---
> 
> ## 8. AUTOMATED DATA PROCESSING CONCEPT
> 
> Audit apakah sistem sudah mendukung alur berikut:
> 
> 1. Data availability checking.
> 2. Data ingestion.
> 3. Data quality control.
> 4. Spatial and temporal harmonization.
> 5. CSV or structured data generation.
> 6. Model inference using existing `.joblib` artifacts.
> 7. Prediction storage.
> 8. Dashboard and map updates.
> 9. Monitoring and logging.
> 10. Failure handling and retry.
> 
> Bedakan:
> - Pipeline yang sudah berjalan.
> - Pipeline yang sebagian sudah tersedia.
> - Pipeline yang masih manual.
> - Pipeline yang baru direncanakan.
> 
> Tujuan akhir adalah sistem yang dapat memperbarui informasi secara berkala berdasarkan ketersediaan sumber data.
> 
> Model tidak harus dilatih ulang setiap hari. Model baseline dapat digunakan untuk inference harian selama data input kompatibel dan kualitasnya memenuhi kriteria.
> 
> ---
> 
> ## 9. TECHNOLOGY ARCHITECTURE
> 
> Verifikasi arsitektur aktual dan target berikut:
> 
> | Component | Technology |
> |---|---|
> | Spatial processing | Google Earth Engine |
> | Scientific analysis | Python |
> | Machine learning | Scikit-learn |
> | Model artifacts | Joblib |
> | Data processing | Pandas, NumPy, CSV |
> | Backend | Laravel |
> | Frontend | Blade, Livewire, Alpine.js, Tailwind CSS |
> | Map engine | MapLibre GL JS |
> | Database | PostgreSQL + PostGIS |
> | Background processing | Laravel Queue |
> | Scheduling | Laravel Scheduler |
> | Ocean current source | Copernicus Marine + historical HYCOM |
> | Meteorological source | BMKG API and supporting sources |
> 
> Architectural decisions:
> - Laravel is the sole application framework.
> - Python is retained as the scientific processing engine.
> - Modular Monolith architecture.
> - Native Blade + Alpine.js + Tailwind CSS.
> - MapLibre GL JS remains the map engine.
> - Adopt mapcn design language through native components.
> - No React Island.
> - No Next.js application runtime.
> - Node.js must not be an application backend/runtime dependency. Build tooling requirements must be described accurately if relevant.
> 
> ---
> 
> ## 10. DOCUMENT STRUCTURE REQUIRED
> 
> Buat dokumen Executive Summary dalam Bahasa Indonesia dengan struktur berikut:
> 
> 1. Judul dan identitas proyek.
> 2. Executive Summary.
> 3. Latar Belakang.
> 4. Identifikasi Masalah.
> 5. Rumusan Masalah.
> 6. Tujuan Umum dan Tujuan Khusus.
> 7. Integrasi Lima Mata Kuliah.
> 8. Ruang Lingkup dan Cakupan Geografis.
> 9. Objek dan Spesies Target.
> 10. Sumber dan Karakteristik Data.
> 11. Metodologi Pengembangan.
> 12. Machine Learning and Scientific Modeling.
> 13. Modul Utama SEACAST.
> 14. Konsep Otomatisasi Sistem.
> 15. Arsitektur Teknologi.
> 16. Kondisi dan Status Proyek Saat Ini.
> 17. Keterbatasan dan Risiko Ilmiah.
> 18. Roadmap Pengembangan.
> 19. Luaran yang Diharapkan.
> 20. Kontribusi dan Kebaruan yang Diharapkan.
> 21. Visi Akhir SEACAST.
> 
> Gunakan gaya penulisan:
> - Akademik.
> - Profesional.
> - Sistematis.
> - Ilmiah.
> - Tidak berlebihan dalam klaim.
> - Mudah dipahami oleh dosen, peneliti, pengembang, dan pemangku kepentingan perikanan.
> 
> ---
> 
> ## 11. IMPLEMENTATION STATUS CLASSIFICATION
> 
> Setiap fitur, modul, dan komponen harus diberi salah satu status berikut:
> 
> - **IMPLEMENTED & VERIFIED:** Sudah tersedia dan telah diverifikasi melalui source code, database, atau pengujian.
> - **IMPLEMENTED — NEEDS VALIDATION:** Sudah diimplementasikan tetapi belum cukup bukti validasi.
> - **PARTIALLY IMPLEMENTED:** Sebagian fungsi sudah tersedia.
> - **PLANNED:** Baru menjadi rancangan atau keputusan pengembangan.
> - **NOT AVAILABLE:** Belum tersedia.
> - **BLOCKED:** Terhambat oleh dependensi, akses data, atau kendala teknis.
> 
> Sertakan bukti berupa:
> - Nama file.
> - Path direktori.
> - Nama tabel atau database apabila relevan.
> - Nama script atau fungsi.
> - Hasil test jika tersedia.
> - Dokumentasi pendukung.
> 
> Jangan membuat bukti atau angka yang tidak ditemukan.
> 
> ---
> 
> ## 12. SCIENTIFIC INTEGRITY RULES
> 
> Patuhi ketentuan berikut:
> 
> 1. Jangan mengarang jumlah data, hasil prediksi, akurasi, atau status integrasi.
> 2. Jangan menyamakan lokasi pendaratan dengan lokasi penangkapan.
> 3. Jangan menyebut HSI sebagai probabilitas hasil tangkapan.
> 4. Jangan menyebut feeding, spawning, dan nursery ground sebagai lokasi terkonfirmasi jika hanya berasal dari proxy oseanografi.
> 5. Jangan menyebut CPUE harian valid jika data tangkapan dan effort tidak mendukung.
> 6. Jangan menganggap data BMKG simulasi sebagai live data.
> 7. Jangan mengklaim semua sumber data memiliki pembaruan harian.
> 8. Jangan menyatakan Copernicus Marine telah terintegrasi jika masih sebatas keputusan arsitektur.
> 9. Bedakan hasil penelitian, hasil pemodelan, rekomendasi sistem, dan fakta observasi.
> 10. Pertahankan keterbatasan dan ketidakpastian ilmiah dalam dokumen.
> 
> ---
> 
> ## 13. FINAL DELIVERABLES
> 
> Hasil pekerjaan terdiri atas:
> 
> ### A. Executive Summary
> Dokumen utama yang menjelaskan proyek SEACAST secara menyeluruh sesuai struktur pada Bagian 10.
> 
> ### B. Technical Audit Appendix
> Lampiran yang memuat:
> - Inventarisasi komponen.
> - Dataset dan sumber data.
> - Model dan artefak.
> - Struktur database.
> - Modul aplikasi.
> - Status implementasi.
> - Keterbatasan teknis.
> - Kebutuhan validasi.
> 
> ### C. Implementation Status Matrix
> Tabel yang menunjukkan fitur yang sudah selesai, sebagian selesai, belum selesai, atau terhambat.
> 
> ### D. Development Roadmap
> Roadmap realistis berdasarkan kondisi repository saat ini, bukan roadmap generik.
> 
> ### E. Scientific Limitations
> Daftar keterbatasan ilmiah dan data yang perlu diselesaikan sebelum sistem dapat digunakan sebagai sistem pendukung keputusan operasional.
> 
> Simpan dokumen utama dengan nama:
> 
> `SEACAST_EXECUTIVE_SUMMARY.md`
> 
> Simpan lampiran audit dengan nama:
> 
> `SEACAST_TECHNICAL_AUDIT.md`
> 
> Simpan matriks implementasi dengan nama:
> 
> `SEACAST_IMPLEMENTATION_STATUS.md`
> 
> Simpan roadmap dengan nama:
> 
> `SEACAST_DEVELOPMENT_ROADMAP.md`
> 
> Gunakan direktori dokumentasi yang sudah tersedia. Jika belum tersedia, buat direktori `docs/project/` tanpa mengubah struktur aplikasi yang sudah ada.
> 
> ---
> 
> ## 14. FINAL INSTRUCTIONS
> 
> Sebelum menulis dokumen:
> 1. Selesaikan pemeriksaan repository.
> 2. Inventarisasi bukti implementasi.
> 3. Audit dataset dan model.
> 4. Identifikasi kesenjangan antara visi dan implementasi.
> 5. Susun dokumen berdasarkan hasil audit.
> 
> Setelah selesai:
> - Laporkan file yang berhasil dibuat.
> - Jelaskan temuan penting.
> - Sebutkan fitur yang sudah benar-benar berjalan.
> - Sebutkan fitur yang masih menjadi target.
> - Jelaskan risiko ilmiah yang paling penting.
> - Berikan rekomendasi prioritas pengembangan.
> 
> **Jangan melakukan implementasi fitur, refactoring, perubahan database, atau perubahan model.**
> 
> Tugas ini hanya menghasilkan dokumentasi konseptual dan teknis yang mencerminkan kondisi SEACAST secara aktual.
> 
> Tujuan akhirnya adalah menghasilkan satu Executive Summary yang dapat menjadi referensi utama untuk pengembangan SEACAST, komunikasi akademik, evaluasi proyek, dan perencanaan penelitian selanjutnya.

#### Prompt #125 — `2026-11-04 21:39:37 WIB` (Step `10891`, Baris Log `10891`)

![Bukti Screenshot Prompt #125](prompt_screenshots/prompt_125.png)

> # SEACAST PRIGI V3 — GEE TO WEB INTEGRATION
> ## END-TO-END SCIENTIFIC DATA PIPELINE AUDIT & IMPLEMENTATION
> 
> **Role:**
> Act as a Senior Geospatial Data Engineer, Google Earth Engine Specialist, Marine Data Scientist, Python Machine Learning Engineer, Laravel 13 Architect, PostgreSQL/PostGIS Engineer, and Scientific Software QA Engineer.
> 
> Your task is to audit, design, implement, integrate, and validate the complete scientific data pipeline connecting Google Earth Engine (GEE) to the SEACAST PRIGI V3 web platform.
> 
> This is an implementation task, not merely a documentation or architecture proposal.
> 
> ---
> 
> # 1. PROJECT CONTEXT
> 
> SEACAST PRIGI V3 is a scientific ocean intelligence and fisheries decision-support platform covering WPPNRI 573, with PPN Prigi as its initial fisheries-statistics reference.
> 
> The platform focuses on three species:
> 
> 1. Cakalang (*Katsuwonus pelamis*)
> 2. Madidihang (*Thunnus albacares*)
> 3. Albakor (*Thunnus alalunga*)
> 
> The system integrates five academic disciplines:
> 
> 1. Dinamika Populasi Ikan
> 2. Kecerdasan Artifisial
> 3. Meteorologi dan Klimatologi Laut
> 4. Analisis Hasil Tangkapan
> 5. Konservasi Sumberdaya Perairan
> 
> The current project architecture is:
> 
> - Laravel 13 Modular Monolith
> - PHP 8.3+
> - Blade
> - Livewire 4
> - Alpine.js
> - Tailwind CSS
> - MapLibre GL JS
> - PostgreSQL 17 + PostGIS 3.6
> - Python scientific inference engine
> - Existing `.joblib` model artifacts
> 
> Architectural restrictions:
> 
> - Laravel remains the sole application framework.
> - Do not introduce Next.js, React, ReactDOM, or React Islands.
> - Node.js must not become an application runtime or backend dependency. Vite build tooling may remain where required.
> - Preserve MapLibre GL JS as the map rendering engine.
> - Preserve the selected mapcn design direction using native Blade, Alpine.js, and Tailwind CSS.
> - Preserve existing scientific datasets, models, and database records.
> 
> # 2. THE MAIN OBJECTIVE
> 
> Build an operational data pipeline connecting:
> 
> **Google Earth Engine → Data Export → Data Ingestion → Data Validation → Python Model Inference → PostgreSQL/PostGIS → Laravel API → MapLibre Web Visualization.**
> 
> The intended workflow:
> 
> 1. Acquire oceanographic and environmental data from GEE.
> 2. Process the data over the canonical WPPNRI 573 grid.
> 3. Export compatible structured datasets.
> 4. Automatically or periodically ingest new datasets into SEACAST.
> 5. Validate spatial coverage, temporal coverage, units, missing values, and feature compatibility.
> 6. Run existing species models using the correct preprocessing and scaler.
> 7. Store predictions and their source-data provenance.
> 8. Publish updated results through Laravel APIs and web maps.
> 9. Maintain historical data so users can explore temporal changes.
> 
> The system must support sustainable periodic updates without unnecessarily retraining the models every day.
> 
> # 3. PHASE 0 — REPOSITORY AND SCIENTIFIC DATA AUDIT
> 
> Before changing anything, inspect the actual repository.
> 
> Locate and inspect:
> 
> - Existing GEE JavaScript scripts.
> - Existing CSV exports.
> - Existing grid datasets and canonical grid definitions.
> - Existing Python notebooks and inference scripts.
> - Existing `.joblib` model files.
> - Existing preprocessing and scaler artifacts.
> - Laravel jobs, queues, schedulers, commands, services, controllers, and APIs.
> - PostgreSQL/PostGIS schema and relevant tables.
> - Existing data ingestion and prediction workflows.
> - Environment configuration and available credentials.
> - Existing tests and technical documentation.
> 
> Specifically inspect the example dataset:
> 
> `SEACAST_PRIGI_GRID_8129_2015_01.csv`
> 
> Verify its actual structure, including:
> 
> - Number of rows and columns.
> - Grid identifiers.
> - Coordinates and geometry references.
> - Feature names.
> - Data types.
> - Units.
> - Missing values.
> - Temporal metadata.
> - Spatial reference system.
> - Compatibility with existing model input.
> 
> Expected baseline from existing project documentation:
> 
> - 8,129 canonical grid cells.
> - WPPNRI 573 coverage.
> - Approximately 0.10° grid resolution.
> - EPSG:4326.
> - Ten model features:
> 
> `sst`, `grad_sst`, `front_indicator`, `chla`, `current_velocity`, `wind_speed`, `wind_stress`, `ekman_upwelling_velocity`, `depth`, `dist_port_km`.
> 
> These are expectations, not permission to assume the files match. Verify everything against actual files.
> 
> Produce an audit report before implementation.
> 
> # 4. PHASE 1 — DESIGN THE GEE DATA PIPELINE
> 
> Inspect the existing GEE JavaScript implementation and understand its actual processing logic.
> 
> Do not rewrite the scientific workflow blindly.
> 
> Identify the existing datasets and processing methods for:
> 
> - Sea Surface Temperature (SST).
> - Chlorophyll-a.
> - Ocean currents.
> - Wind speed.
> - Wind stress.
> - Ekman upwelling.
> - Bathymetry.
> - SST gradients and thermal fronts.
> - Distance to port.
> 
> Investigate the actual availability, temporal coverage, spatial resolution, latency, and access requirements of each dataset.
> 
> Important source considerations:
> 
> - NOAA OISST V2.1.
> - NASA MODIS-Aqua L3 SMI.
> - JAXA GCOM-C CHLA as a potential fallback.
> - HYCOM for historical ocean-current data.
> - Copernicus Marine GLORYS12V1 as the selected target for recent ocean-current integration.
> - NOAA CFSv2 where applicable.
> - Existing bathymetry sources such as ETOPO1 and GEBCO.
> 
> Do not claim a source is integrated merely because it is mentioned in documentation.
> 
> ## 4.1 GEE processing requirements
> 
> The processing pipeline must:
> 
> 1. Use the existing canonical WPPNRI 573 grid.
> 2. Preserve grid IDs and spatial alignment.
> 3. Produce the ten expected model features.
> 4. Apply consistent units and feature definitions.
> 5. Handle missing observations and cloud contamination.
> 6. Record source dataset and acquisition period.
> 7. Record processing timestamps.
> 8. Distinguish daily, multi-day, monthly, and static variables.
> 9. Preserve historical data.
> 10. Avoid silently replacing missing observations with fabricated values.
> 
> Do not treat static bathymetry as a daily-updated parameter.
> 
> Do not treat missing satellite observations as zero.
> 
> If multiple sources are used for the same variable, document the source-selection and fallback logic.
> 
> ## 4.2 GEE automation strategy
> 
> Evaluate the available automation options:
> 
> - Earth Engine JavaScript Code Editor exports.
> - Earth Engine Python API.
> - Google Cloud Storage.
> - Google Drive exports.
> - Scheduled cloud execution.
> - Other supported mechanisms compatible with the current repository.
> 
> Select an implementation based on actual project credentials, quotas, infrastructure, and existing code.
> 
> If the existing GEE JavaScript cannot directly support the required automated execution, preserve it as the scientific reference and implement a Python Earth Engine equivalent only where necessary.
> 
> Where a Python implementation is created, establish processing parity tests against the original JavaScript workflow using the same dates, region, grid, and input datasets.
> 
> Do not claim automated scheduling works until an actual execution has been tested.
> 
> # 5. PHASE 2 — DATA EXPORT AND INGESTION
> 
> Build a reliable interface between GEE outputs and the Laravel application.
> 
> The pipeline should support a structured dataset containing:
> 
> - `grid_id`
> - `date` or `period`
> - The ten model features
> - Source dataset identifiers
> - Acquisition timestamps
> - Processing timestamps
> - Quality-control metadata
> - Dataset version
> 
> Choose an appropriate export format based on the existing project architecture.
> 
> CSV may remain supported, but evaluate GeoParquet or other suitable formats for large-scale geospatial processing.
> 
> Implement:
> 
> 1. Dataset discovery.
> 2. File or artifact retrieval.
> 3. Schema validation.
> 4. Grid integrity validation.
> 5. Duplicate detection.
> 6. Temporal validation.
> 7. Unit validation.
> 8. Missing-data checks.
> 9. Data quality reporting.
> 10. Idempotent ingestion.
> 
> The ingestion system must not duplicate records when the same dataset is processed more than once.
> 
> It must not overwrite valid historical observations without an explicit and auditable correction procedure.
> 
> Maintain a clear distinction between:
> 
> - Raw source data.
> - Processed environmental data.
> - Model-ready feature data.
> - Model inference results.
> 
> # 6. PHASE 3 — EXISTING MODEL INFERENCE INTEGRATION
> 
> Reuse the existing scientific model artifacts.
> 
> Inspect:
> 
> - `cakalang_ensemble_model.joblib`
> - `madidihang_ensemble_model.joblib`
> - `albakor_ensemble_model.joblib`
> - `scaler_oceanographic.joblib`
> 
> Verify the actual model objects, feature order, preprocessing, expected data types, and inference interface.
> 
> Critical requirements:
> 
> 1. Do not retrain models automatically.
> 2. Do not replace existing model artifacts without authorization.
> 3. Do not fit a new scaler on incoming production data.
> 4. Use the original compatible scaler and preprocessing pipeline.
> 5. Verify feature compatibility before inference.
> 6. Reject incompatible datasets with clear error messages.
> 7. Support inference for all 8,129 canonical grid cells.
> 8. Support the three target species.
> 9. Store model version and input dataset version with every prediction.
> 10. Preserve reproducibility.
> 
> If model input compatibility cannot be established, stop the affected inference workflow and report the exact incompatibility.
> 
> ## 6.1 Scientific output interpretation
> 
> The existing models have limitations related to proxy-based presence labels and independent biological validation.
> 
> Therefore:
> 
> - HSI must be described as environmental habitat suitability.
> - HSI must not be presented as direct catch probability.
> - Potential fishing grounds must not be represented as confirmed fishing locations.
> - Feeding, spawning, and nursery indicators must not be presented as biologically verified habitats unless independent evidence exists.
> - CPUE must not be described as standardized CPUE without appropriate catch and effort data.
> 
> Do not hide these limitations in the user interface or documentation.
> 
> # 7. PHASE 4 — POSTGIS AND LARAVEL INTEGRATION
> 
> Inspect the existing database before designing new migrations.
> 
> Integrate the new pipeline with existing tables and services wherever appropriate.
> 
> Evaluate whether the existing schema can support:
> 
> - Environmental observations.
> - Processed feature datasets.
> - Dataset ingestion history.
> - Dataset quality-control results.
> - Model versions.
> - Daily or periodic species predictions.
> - Prediction provenance.
> - Pipeline execution history.
> - Pipeline error logs.
> 
> Potential entities may include:
> 
> - `environmental_datasets`
> - `environmental_observations`
> - `pipeline_runs`
> - `model_versions`
> - `prediction_batches`
> - `daily_predictions`
> 
> These are conceptual names only. Reuse existing tables where suitable. Do not create duplicate or unnecessary schemas.
> 
> Laravel must orchestrate:
> 
> - Data ingestion.
> - Validation.
> - Background processing.
> - Python inference.
> - Database persistence.
> - Cache invalidation.
> - API publication.
> - Monitoring and failure handling.
> 
> Use Laravel Queue and Scheduler where appropriate.
> 
> Make the pipeline idempotent and recoverable.
> 
> Implement retry mechanisms with appropriate limits and logging.
> 
> Preserve the existing PostgreSQL access-control model. Do not silently change database permissions or bypass read-only boundaries. If write access is required for the pipeline, design a separate least-privilege writer role and document the required authorization before applying it.
> 
> # 8. PHASE 5 — CONNECT TO THE SEACAST WEB INTERFACE
> 
> The web application must display data produced by the actual pipeline.
> 
> Integrate the new data into existing SEACAST modules where appropriate:
> 
> 1. Habitat Suitability Intelligence.
> 2. Potential Fishing Ground Intelligence.
> 3. Ecological Intelligence.
> 4. Fisheries Analytics.
> 5. Marine Meteorology Intelligence.
> 6. Conservation Intelligence.
> 
> The web interface should provide:
> 
> - Latest successfully processed dataset.
> - Latest prediction date.
> - Data source information.
> - Dataset freshness.
> - Data quality status.
> - Model version.
> - Processing status.
> - Historical prediction access.
> - Species-specific HSI layers.
> - Temporal comparison.
> - Clear indication of simulated, historical, delayed, or live data.
> 
> MapLibre must continue to use the existing native Blade/Alpine/Tailwind implementation.
> 
> Do not create a separate frontend application.
> 
> Do not replace real pipeline outputs with hard-coded demonstration data.
> 
> If no new dataset is available, the interface should clearly show the latest available valid data and its timestamp.
> 
> # 9. PHASE 6 — AUTOMATION AND SCHEDULING
> 
> Design the pipeline around source-specific update frequencies.
> 
> Do not assume every environmental variable is updated daily.
> 
> Create a source availability policy that considers:
> 
> - Dataset cadence.
> - Publication latency.
> - Temporary outages.
> - Missing observations.
> - Historical data availability.
> - API quotas and authentication.
> 
> The scheduler should execute only when the necessary inputs are available.
> 
> A pipeline run should have explicit statuses:
> 
> - Pending.
> - Running.
> - Completed.
> - Completed with warnings.
> - Failed.
> - Skipped because data are unavailable.
> 
> Do not generate a new prediction batch using stale or simulated data without explicitly identifying it.
> 
> Implement operational logs, retry behavior, and failure notifications where supported.
> 
> Daily model inference is desirable when compatible input data are available, but daily retraining is not required.
> 
> # 10. PHASE 7 — TESTING AND VALIDATION
> 
> Implement automated tests for the entire pipeline.
> 
> At minimum, verify:
> 
> ### GEE and data processing
> - Correct spatial coverage.
> - Correct canonical grid alignment.
> - Correct feature schema.
> - Unit consistency.
> - Temporal metadata.
> - Missing-data handling.
> - Source fallback behavior.
> 
> ### Data ingestion
> - Valid dataset acceptance.
> - Invalid dataset rejection.
> - Duplicate prevention.
> - Idempotent ingestion.
> - Historical data preservation.
> 
> ### Model inference
> - Correct model loading.
> - Correct scaler loading.
> - Feature-order compatibility.
> - Prediction output validity.
> - All three species.
> - Reproducible inference for identical inputs.
> 
> ### Laravel and database
> - Queue execution.
> - Scheduler behavior.
> - Database persistence.
> - API response correctness.
> - Cache invalidation.
> - Failure recovery.
> 
> ### Web interface
> - Latest prediction display.
> - Correct timestamps.
> - Correct species layers.
> - Historical navigation.
> - Data quality and provenance indicators.
> 
> Use actual test results.
> 
> Never fabricate passing test counts or claim an external integration has passed without executing it.
> 
> Do not run destructive migrations, truncate tables, delete historical data, or replace production model artifacts.
> 
> # 11. PHASE 8 — IMPLEMENTATION RULES
> 
> This task authorizes implementation, but implementation must be controlled.
> 
> Use the following sequence:
> 
> **Step A — Audit**
> 
> Inspect the complete repository and identify actual implementation gaps.
> 
> **Step B — Technical design**
> 
> Write the integration architecture and define the required changes.
> 
> **Step C — Implementation**
> 
> Implement the GEE-to-web pipeline in small, logically separated changes.
> 
> **Step D — Testing**
> 
> Run relevant unit, integration, and regression tests.
> 
> **Step E — Verification**
> 
> Verify the real data flow from source acquisition to web visualization.
> 
> **Step F — Documentation**
> 
> Update technical documentation and the Executive Summary to reflect actual implementation.
> 
> Do not stop after writing the design document. Continue into implementation unless a genuine external blocker prevents it.
> 
> If a blocker exists, implement all independent components that can safely be completed and document the exact remaining dependency.
> 
> Examples of external blockers:
> 
> - Missing Earth Engine authentication.
> - Missing Google Cloud project permissions.
> - Missing Copernicus Marine credentials.
> - Missing BMKG API access.
> - Unavailable external datasets.
> - Database permissions that require owner authorization.
> 
> Never invent credentials, bypass access restrictions, or substitute fabricated data for a real integration.
> 
> # 12. REQUIRED DELIVERABLES
> 
> Create or update the following documentation:
> 
> 1. `SEACAST_GEE_WEB_INTEGRATION_ARCHITECTURE.md`
> 2. `SEACAST_DATA_PIPELINE_AUDIT.md`
> 3. `SEACAST_PIPELINE_IMPLEMENTATION_REPORT.md`
> 4. `SEACAST_PIPELINE_TEST_REPORT.md`
> 5. `SEACAST_EXECUTIVE_SUMMARY.md`
> 6. `SEACAST_IMPLEMENTATION_STATUS.md`
> 
> Documentation must distinguish:
> 
> - Implemented and verified.
> - Implemented but awaiting external credentials.
> - Partially implemented.
> - Planned.
> - Blocked.
> 
> Include actual repository paths, relevant configuration, execution commands, test evidence, and known limitations.
> 
> # 13. FINAL ACCEPTANCE CRITERIA
> 
> The integration is considered operational only when the following end-to-end flow has been demonstrated:
> 
> 1. Environmental data are acquired from an actual configured source.
> 2. Data are processed for the correct WPPNRI 573 canonical grid.
> 3. The exported dataset passes validation.
> 4. Laravel or its authorized ingestion worker receives the dataset.
> 5. Python loads the existing compatible scaler and `.joblib` models.
> 6. Predictions are generated for all compatible grid cells and target species.
> 7. Results are persisted with traceable dataset and model versions.
> 8. Laravel APIs expose the new valid results.
> 9. The SEACAST web map displays those actual results.
> 10. A repeat execution does not duplicate records or corrupt historical data.
> 
> A mocked integration test may be used to test components when external services are unavailable, but it must be labeled as mocked. It cannot count as proof of a live GEE integration.
> 
> # 14. FINAL INSTRUCTION
> 
> Your mission is to turn the existing SEACAST PRIGI V3 scientific processing workflow into a sustainable, traceable, and operational GEE-to-web data pipeline.
> 
> Do not redesign the entire platform.
> 
> Do not replace the existing architecture.
> 
> Do not retrain or modify scientific models without a justified and documented requirement.
> 
> Do not claim production readiness merely because automated tests pass.
> 
> Prioritize scientific integrity, data provenance, reproducibility, automation, and integration with the existing Laravel application.
> 
> **Start by auditing the actual repository, then proceed through implementation and verification. The final result must be working code and verified data flow, not merely a technical proposal.**

#### Prompt #126 — `2026-11-04 22:10:57 WIB` (Step `11216`, Baris Log `11216`)

![Bukti Screenshot Prompt #126](prompt_screenshots/prompt_126.png)

> ini tampilan map nya enggak muncul dan tampilan nya ternyata enggak sesuai ekpektasi saya paling buat maps kayaknya pake leaflet aja

#### Prompt #127 — `2026-11-04 22:40:07 WIB` (Step `11637`, Baris Log `11637`)

![Bukti Screenshot Prompt #127](prompt_screenshots/prompt_127.png)

> tambahkan fitur ubah basemap ke imagery atau yang lain

#### Prompt #128 — `2026-11-04 23:02:04 WIB` (Step `11866`, Baris Log `11867`)

![Bukti Screenshot Prompt #128](prompt_screenshots/prompt_128.png)

> oke sekarang tolong bersih bersih folder prigi-pelagis bersihkan file yang sekali pakai dan benar benar tidak terpakai

### Tanggal: `2026-11-05` (6 Prompt)

#### Prompt #129 — `2026-11-05 10:55:02 WIB` (Step `12099`, Baris Log `12100`) | **Lampiran:** `media_1793850846239_6fddea34.jpg`

![Bukti Screenshot Prompt #129](prompt_screenshots/prompt_129.png)

> ini di web saya tolong buat ganti semua logo untuk saya di web saya itu pakai logo ini, tolong di kembangkan semuanyaa dan di ganti semuanya logo yang bakal kita pake

**Lampiran Screenshot Pengguna (`media_1793850846239_6fddea34.jpg`):**

![Lampiran Prompt #129 - media_1793850846239_6fddea34.jpg](prompt_screenshots/attachments/media_1793850846239_6fddea34.jpg)

#### Prompt #130 — `2026-11-05 11:24:50 WIB` (Step `12305`, Baris Log `12306`) | **Lampiran:** `media_1793852640820_fc378762.png`

![Bukti Screenshot Prompt #130](prompt_screenshots/prompt_130.png)

> ini lu kenapa lu taro logo di sini? kan logo nya cukup lu taro di header aja

**Lampiran Screenshot Pengguna (`media_1793852640820_fc378762.png`):**

![Lampiran Prompt #130 - media_1793852640820_fc378762.png](prompt_screenshots/attachments/media_1793852640820_fc378762.png)

#### Prompt #131 — `2026-11-05 11:33:33 WIB` (Step `12388`, Baris Log `12389`) | **Lampiran:** `media_1793853199903_38f1e0c0.png`, `media_1793853201984_9922ce67.png`

![Bukti Screenshot Prompt #131](prompt_screenshots/prompt_131.png)

> # SEACAST PRIGI V3 — PROFESSIONAL LOGO INTEGRATION & THEME-AWARE BRANDING
> 
> ROLE:
> Act as a Senior Frontend Engineer, UI/UX Engineer, Design Systems Architect, and Brand Integration Specialist.
> 
> PROJECT:
> SEACAST PRIGI V3 — Scientific Ocean Intelligence Platform
> Geographic scope: WPPNRI 573 / PPN Prigi.
> 
> TASK:
> Implement the newly refined SEACAST logo assets into the existing website with professional, theme-aware branding.
> 
> This is a SURGICAL BRANDING IMPLEMENTATION task.
> 
> Do not redesign the entire website.
> Do not rebuild the homepage.
> Do not replace existing application architecture.
> Do not modify scientific processing, backend logic, database schemas, PostGIS, API contracts, or MapLibre functionality.
> 
> ## PHASE 1 — INSPECT EXISTING IMPLEMENTATION
> 
> Before editing anything:
> 
> 1. Inspect the current project architecture.
> 2. Identify the existing homepage and hero section.
> 3. Identify the navbar brand component.
> 4. Identify the current logo asset paths.
> 5. Inspect the existing theme implementation.
> 6. Determine how light and dark theme states are managed.
> 7. Inspect responsive breakpoints and existing image styling.
> 8. Identify any CSS filters, shadows, outlines, opacity, blend modes, or image effects applied to the existing logo.
> 
> Pay particular attention to the current logo rendering problem:
> 
> - Logo appears excessively large.
> - White or bright outlines create a sticker-like appearance.
> - Edges look pixelated or noisy.
> - The logo visually dominates the hero section.
> - Logo colors do not blend naturally with the dark scientific interface.
> 
> Produce a short inspection report before implementation.
> 
> ## PHASE 2 — ASSET MANAGEMENT
> 
> Use the new logo assets supplied by the project owner.
> 
> Recommended asset organization:
> 
> public/assets/branding/
>     seacast-logo-light.png
>     seacast-logo-dark.png
>     seacast-symbol-light.png
>     seacast-symbol-dark.png
> 
> If actual filenames differ, inspect and use the real filenames.
> 
> Do not fabricate missing assets.
> 
> If SVG versions are available, prefer SVG for scalable rendering.
> 
> If only PNG assets are available, use the highest-resolution transparent versions.
> 
> IMPORTANT:
> - Preserve the original aspect ratio.
> - Never stretch the logo.
> - Never add a white background.
> - Never add artificial white borders.
> - Never apply excessive glow.
> - Never use mix-blend-mode to force transparency.
> - Never use CSS filters that distort the original brand colors.
> - Never place a light-theme logo on a dark background unless it is specifically designed for that use.
> 
> ## PHASE 3 — THEME-AWARE LOGO SYSTEM
> 
> Implement a reusable branding component.
> 
> The logo must automatically respond to the website's existing theme state.
> 
> LIGHT THEME:
> - Use seacast-logo-light.
> - Preserve navy typography.
> - Maintain cyan and ocean-blue accents.
> - Ensure clean visibility on white and light surfaces.
> 
> DARK THEME:
> - Use seacast-logo-dark.
> - Preserve white typography.
> - Maintain cyan and aqua graphical accents.
> - Ensure clean visibility on deep navy and midnight-blue surfaces.
> 
> The theme switch must use the existing application theme mechanism.
> 
> Do not introduce a second independent theme system.
> 
> Avoid unnecessary JavaScript state or duplicate theme logic.
> 
> If the website already has a dark theme as its default, preserve that behavior.
> 
> ## PHASE 4 — NAVBAR BRANDING
> 
> The navbar must have a compact and professional brand identity.
> 
> Recommended composition:
> 
> [SEACAST SYMBOL] [SEACAST PRIGI V3]
>                    Ocean Intelligence WPPNRI 573
> 
> Requirements:
> 
> - Use the symbol-only asset for the compact brand mark.
> - Keep the existing navbar height and alignment unless a small correction is necessary.
> - Maintain the existing navigation structure.
> - Prevent the logo from pushing navigation links out of alignment.
> - Ensure the brand mark is visually balanced with the navigation typography.
> - Maintain appropriate spacing between the icon and brand text.
> - On mobile, reduce the symbol size while preserving readability.
> 
> Do not place the complete logo with its tagline inside the navbar if it creates excessive height.
> 
> ## PHASE 5 — HERO SECTION BRANDING
> 
> This is the most important visual adjustment.
> 
> The current homepage hero displays a very large SEACAST logo on the left side and a scientific map/dashboard preview on the right.
> 
> Preserve this overall composition.
> 
> Improve the logo placement as follows:
> 
> 1. Display the complete logo as a refined hero brand element.
> 2. Use the appropriate theme-specific version.
> 3. Maintain its original aspect ratio.
> 4. Apply a controlled maximum width rather than allowing unrestricted scaling.
> 5. Use responsive sizing.
> 6. Preserve adequate negative space around the logo.
> 7. Align the logo visually with the dashboard/map preview.
> 8. Avoid excessive vertical height.
> 9. Prevent overlap with status badges or other hero content.
> 10. Ensure the logo remains visually integrated with the background.
> 
> Suggested desktop sizing:
> - Hero logo width: approximately 440–540px.
> - Maximum width: 100% of its available column.
> - Height: automatic.
> - Object-fit: contain.
> 
> These values are initial design references, not rigid requirements. Adjust them according to the actual hero grid and available space.
> 
> The logo should be prominent but must not overpower the scientific dashboard preview.
> 
> ## PHASE 6 — SCIENTIFIC VISUAL CONSISTENCY
> 
> Maintain the established SEACAST visual direction:
> 
> - Deep navy backgrounds.
> - Ocean-blue surfaces.
> - Cyan and aqua accents.
> - Subtle scientific grid patterns.
> - Restrained borders.
> - Professional typography.
> - Clean data visualization surfaces.
> 
> The logo must feel like a native part of this scientific ocean intelligence platform.
> 
> Avoid:
> - Excessive neon glow.
> - Oversaturated gradients.
> - Large decorative shadows.
> - Glass effects applied directly to the logo.
> - Unnecessary animation.
> - Artificial outlines.
> - Decorative elements that compete with the logo.
> 
> ## PHASE 7 — TECHNICAL IMPLEMENTATION CONSTRAINTS
> 
> IMPORTANT PROJECT ARCHITECTURE:
> 
> Use the existing native Blade + Alpine.js + Tailwind CSS architecture.
> 
> Map engine:
> MapLibre GL JS.
> 
> Do not introduce:
> - React islands.
> - Next.js.
> - A new Node.js server.
> - A new theme framework.
> - An unnecessary image processing dependency.
> - Duplicate frontend components.
> 
> Reuse the existing components, utilities, and design tokens.
> 
> Keep the implementation lightweight and maintainable.
> 
> ## PHASE 8 — RESPONSIVE VALIDATION
> 
> Test the logo integration at:
> 
> 1. Desktop — 1440px and above.
> 2. Laptop — 1280px.
> 3. Tablet — 768px.
> 4. Mobile — 375px and 390px.
> 
> Verify:
> 
> - No distorted aspect ratios.
> - No horizontal overflow.
> - No navbar collision.
> - No excessive hero height.
> - No clipped logo.
> - No unexpected white background.
> - Correct theme-specific asset selection.
> - Consistent visual hierarchy.
> 
> ## PHASE 9 — REGRESSION TESTING
> 
> After implementation, verify:
> 
> - Homepage renders correctly.
> - Navbar remains functional.
> - Existing navigation works.
> - Theme switching works.
> - Hero layout remains intact.
> - MapLibre map renders normally.
> - Existing dashboard components remain functional.
> - No broken image requests.
> - No browser console errors introduced by this implementation.
> - No unrelated components have been modified unnecessarily.
> 
> ## PHASE 10 — FINAL REPORT
> 
> Provide a concise implementation report containing:
> 
> 1. Root cause of the previous logo rendering problem.
> 2. Files inspected.
> 3. Files modified.
> 4. New branding assets integrated.
> 5. Theme-aware logo behavior.
> 6. Navbar changes.
> 7. Hero section changes.
> 8. Responsive validation results.
> 9. Regression test results.
> 10. Any remaining limitations.
> 
> Do not claim tests passed unless they were actually executed.
> 
> ## FINAL ACCEPTANCE CRITERIA
> 
> The implementation is considered successful when:
> 
> - The logo no longer looks like a pasted image or sticker.
> - No unwanted white background or jagged halo is visible.
> - The correct logo automatically appears in light and dark themes.
> - Navbar branding is compact and balanced.
> - Hero branding is visually prominent but proportional.
> - The existing scientific dashboard and map remain intact.
> - The website retains its established SEACAST PRIGI V3 identity.
> - No unrelated application functionality is broken.
> 
> FINAL DIRECTIVE:
> 
> Inspect first, identify the root cause, implement only the necessary changes, and validate the result.
> 
> Do not perform a full homepage redesign.
> 
> The objective is to make SEACAST branding look like a professionally engineered part of the application, not an image pasted into a website.

**Lampiran Screenshot Pengguna (`media_1793853199903_38f1e0c0.png`):**

![Lampiran Prompt #131 - media_1793853199903_38f1e0c0.png](prompt_screenshots/attachments/media_1793853199903_38f1e0c0.png)

**Lampiran Screenshot Pengguna (`media_1793853201984_9922ce67.png`):**

![Lampiran Prompt #131 - media_1793853201984_9922ce67.png](prompt_screenshots/attachments/media_1793853201984_9922ce67.png)

#### Prompt #132 — `2026-11-05 11:39:49 WIB` (Step `12438`, Baris Log `12439`)

![Bukti Screenshot Prompt #132](prompt_screenshots/prompt_132.png)

> taro di navbar jir bukan di hero

#### Prompt #133 — `2026-11-05 12:08:32 WIB` (Step `12556`, Baris Log `12557`)

![Bukti Screenshot Prompt #133](prompt_screenshots/prompt_133.png)

> kok di potong sih itu logo secara keseluruhan bukan untuk di potong tolong benerin lagi

#### Prompt #134 — `2026-11-05 12:38:50 WIB` (Step `12729`, Baris Log `12730`)

![Bukti Screenshot Prompt #134](prompt_screenshots/prompt_134.png)

> # SEACAST — GLOBAL BRAND IDENTITY & NAVBAR REFINEMENT
> ## Antigravity Implementation Prompt
> 
> **Role:** Senior UI/UX Engineer, Brand Identity Designer, and Frontend Developer  
> **Project:** SEACAST  
> **Task:** Global Branding Standardization & Navigation Refinement  
> **Reference:** Gunakan screenshot homepage yang diberikan sebagai acuan kondisi antarmuka saat ini.
> 
> ---
> 
> ## 1. OBJECTIVE
> 
> Lakukan penyempurnaan identitas visual dan navigasi website agar seluruh platform memiliki identitas brand yang konsisten, profesional, ilmiah, dan mudah dikenali.
> 
> Identitas resmi yang harus digunakan di seluruh website:
> 
> **SEACAST — Scientific Ocean Intelligence & Fisheries Decision Support**
> 
> SEACAST harus diposisikan sebagai satu nama brand utama. Jangan lagi menggunakan identitas produk seperti SEACAST PRIGI, SEACAST PRIGI V3, SEACAST V3, atau variasi nama versi lainnya pada tampilan publik.
> 
> Lakukan perubahan secara menyeluruh, bukan hanya pada homepage.
> 
> ## 2. NAVBAR REFINEMENT
> 
> ### A. Perbesar tulisan navigasi
> 
> Saat ini tulisan pada navbar terlalu kecil sehingga kurang terbaca dan kurang memiliki hierarki visual.
> 
> Lakukan:
> - Tingkatkan ukuran font menu navbar agar lebih mudah dibaca.
> - Gunakan kisaran ukuran 14–16 px sebagai acuan awal.
> - Sesuaikan font weight menjadi medium atau semibold.
> - Pertahankan jarak antarmenu agar tetap proporsional.
> - Pastikan seluruh elemen navbar tetap seimbang pada desktop, tablet, dan mobile.
> - Jangan membuat navbar terlalu tinggi atau terlalu padat.
> 
> ### B. Tambahkan identitas brand di samping logo
> 
> Saat ini navbar hanya menampilkan logo SEACAST tanpa penjelasan nama brand.
> 
> Tambahkan blok identitas brand tepat di samping logo dengan struktur:
> 
> **SEACAST**  
> *Scientific Ocean Intelligence & Fisheries Decision Support*
> 
> Ketentuan:
> - Tulisan SEACAST menjadi elemen utama dengan ukuran lebih besar dan tegas.
> - Tagline berada tepat di bawahnya dengan ukuran lebih kecil.
> - Gunakan warna dan tipografi yang sesuai dengan identitas visual website.
> - Pastikan tagline tetap terbaca, tetapi tidak mendominasi navbar.
> - Logo asli tetap digunakan. Jangan menggambar ulang, mengganti, atau mendistorsi logo.
> - Buat logo dan teks brand menjadi satu kesatuan visual.
> - Pada layar mobile, lakukan penyesuaian responsif tanpa menghilangkan identitas SEACAST.
> 
> ### C. Generalisasi menu navigasi
> 
> Sederhanakan menu navbar agar tidak terlalu spesifik pada lokasi atau satu sumber data.
> 
> Ganti menu yang sekarang:
> - Portal Utama
> - Tentang Prigi
> - Landasan Ilmiah
> - Dokumentasi
> 
> Menjadi struktur navigasi yang lebih umum:
> 
> 1. **Beranda**
> 2. **Tentang SEACAST**
> 3. **Sains & Metodologi**
> 4. **Data & Dokumentasi**
> 
> Ketentuan:
> - Gunakan istilah yang bersifat umum dan relevan dengan platform scientific ocean intelligence.
> - Jangan menjadikan Prigi sebagai identitas utama navigasi.
> - Pastikan setiap menu mengarah ke halaman atau section yang benar-benar tersedia.
> - Jika halaman tujuan belum tersedia, audit struktur website terlebih dahulu dan jangan membuat tautan palsu.
> - Hindari penambahan menu yang tidak memiliki fungsi nyata.
> 
> ## 3. SATUKAN AKSES LOGIN DAN DASHBOARD
> 
> Saat ini terdapat dua tombol yang memiliki fungsi akses platform:
> - Masuk Platform
> - Akses Dashboard
> 
> Hal ini menimbulkan redundansi dan inkonsistensi navigasi.
> 
> **Hapus kedua tombol tersebut dan ganti dengan satu tombol utama: LOGIN.**
> 
> Ketentuan:
> - Hanya ada satu tombol akses autentikasi pada navbar.
> - Label tombol harus konsisten menggunakan kata **Login**.
> - Tombol mengarah ke halaman autentikasi yang benar.
> - Setelah pengguna berhasil login, sistem tetap dapat mengarahkan pengguna ke dashboard sesuai hak akses atau role masing-masing.
> - Jangan membuat halaman login baru jika sistem autentikasi sudah tersedia.
> - Jangan mengubah mekanisme autentikasi, middleware, permission, atau role management yang sudah berjalan.
> - Pastikan tidak ada tombol kedua yang menduplikasi fungsi Login di navbar.
> 
> ## 4. HERO SECTION REFINEMENT
> 
> Pada hero section homepage, saat ini terdapat tiga CTA:
> 
> 1. Masuk Ruang Kendali Operasional
> 2. Pelajari Landasan Ilmiah
> 3. Katalog Komponen
> 
> **Hapus CTA "Katalog Komponen" sepenuhnya dari hero section.**
> 
> Pertahankan hanya dua CTA utama:
> 
> - **Masuk Ruang Kendali Operasional**
> - **Pelajari Landasan Ilmiah**
> 
> Ketentuan:
> - Jangan mengubah fungsi kedua CTA yang masih dipertahankan.
> - Sesuaikan jarak dan alignment agar hero tetap seimbang setelah CTA ketiga dihapus.
> - Jangan meninggalkan ruang kosong atau elemen dekoratif yang tidak proporsional.
> - Periksa apakah "Katalog Komponen" muncul sebagai elemen CTA lain di homepage dan hapus jika memang merupakan bagian dari navigasi hero yang sama.
> - Jangan menghapus fitur atau halaman katalog dari backend apabila masih digunakan oleh modul internal. Instruksi ini hanya menghapus CTA tersebut dari hero.
> 
> ## 5. GLOBAL BRAND CONSISTENCY
> 
> Ini merupakan bagian paling penting dari pekerjaan.
> 
> Lakukan audit dan standardisasi identitas brand pada seluruh halaman website, bukan hanya navbar dan homepage.
> 
> Gunakan identitas berikut secara konsisten:
> 
> **Primary Brand:** SEACAST
> 
> **Full Brand Identity:** SEACAST — Scientific Ocean Intelligence & Fisheries Decision Support
> 
> ### Area yang wajib diperiksa
> 
> 1. Navbar dan footer.
> 2. Homepage dan seluruh hero section.
> 3. Browser title dan page title.
> 4. Meta title, meta description, dan SEO metadata.
> 5. Halaman About / Tentang SEACAST.
> 6. Halaman landasan ilmiah dan metodologi.
> 7. Halaman dokumentasi.
> 8. Login dan halaman autentikasi.
> 9. Dashboard dan seluruh modul operasional.
> 10. Sidebar dan menu navigasi internal.
> 11. Loading screen dan empty state.
> 12. Notifikasi dan pesan sistem yang ditampilkan kepada pengguna.
> 13. Modal, tooltip, dan komponen UI.
> 14. Header dan footer setiap halaman.
> 15. Ekspor laporan, jika memuat identitas platform.
> 16. PWA manifest, favicon metadata, dan identitas aplikasi jika tersedia.
> 
> ### Aturan penamaan
> 
> | Penulisan lama | Penulisan baru |
> |---|---|
> | SEACAST PRIGI V3 | SEACAST |
> | SEACAST PRIGI | SEACAST |
> | SEACAST V3 | SEACAST |
> | SEACAST PRIGI V3 Platform | SEACAST Platform |
> 
> Jangan menghapus nama geografis yang memang diperlukan dalam konteks ilmiah atau operasional.
> 
> Contoh:
> - WPPNRI 573 tetap digunakan sebagai cakupan geografis.
> - PPN Prigi tetap digunakan sebagai sumber data atau lokasi referensi.
> - PPN Palabuhanratu dan PPN Pengambengan tetap dapat disebut sebagai lokasi sumber data jika relevan.
> 
> **Penting:** Generalisasi brand bukan berarti menghilangkan konteks geografis dan ilmiah dari konten website.
> 
> ### Aturan penggunaan identitas lengkap
> 
> Gunakan nama lengkap:
> 
> **SEACAST — Scientific Ocean Intelligence & Fisheries Decision Support**
> 
> pada area identitas utama seperti:
> - Brand block di navbar.
> - Footer.
> - Halaman Tentang SEACAST.
> - Metadata identitas platform.
> - Halaman pengenalan platform.
> 
> Pada area yang membutuhkan ruang terbatas, cukup gunakan **SEACAST**.
> 
> Jangan memaksakan tagline panjang ke setiap komponen kecil sehingga mengganggu keterbacaan.
> 
> ## 6. DESIGN DIRECTION
> 
> Pertahankan arah desain yang sudah dibangun:
> 
> **Scientific Ocean Intelligence Platform**
> 
> Karakter visual:
> - Professional scientific interface.
> - Modern marine intelligence platform.
> - Dark ocean-inspired interface.
> - Deep navy background.
> - Cyan / turquoise sebagai accent color.
> - Clean typography.
> - Strong visual hierarchy.
> - Minimalist but informative.
> - Consistent spacing and alignment.
> 
> Jangan:
> - Mengubah seluruh desain homepage tanpa kebutuhan.
> - Mengganti palet warna utama.
> - Mengganti logo.
> - Menambahkan elemen dekoratif berlebihan.
> - Menggunakan gaya desain generik atau AI-slop.
> - Mengubah komponen yang sudah bekerja dengan baik hanya demi perubahan visual.
> 
> Fokus pekerjaan adalah refinement, bukan redesign total.
> 
> ## 7. TECHNICAL CONSTRAINTS
> 
> Pertahankan arsitektur proyek yang telah ditetapkan:
> 
> - Laravel sebagai satu-satunya application framework.
> - Blade.
> - Livewire 4.
> - Alpine.js.
> - Tailwind CSS.
> - MapLibre GL JS.
> - PostgreSQL + PostGIS.
> 
> Jangan:
> - Mengintroduksi React atau React Island.
> - Menghidupkan kembali Next.js sebagai application framework.
> - Mengubah backend hanya untuk kebutuhan branding.
> - Mengubah database schema.
> - Mengubah model machine learning.
> - Mengubah pipeline pengolahan data ilmiah.
> - Mengubah mekanisme autentikasi yang sudah ada.
> 
> Jika identitas brand saat ini tersebar di banyak file, pertimbangkan membuat satu konfigurasi atau komponen brand terpusat agar konsistensi lebih mudah dipertahankan.
> 
> Contoh implementasi yang dapat dipertimbangkan:
> - Centralized brand configuration.
> - Reusable navbar brand component.
> - Reusable footer brand component.
> - Centralized page title convention.
> - Consistent metadata configuration.
> 
> Sesuaikan implementasi dengan pola dan struktur kode yang benar-benar sudah ada.
> 
> ## 8. IMPLEMENTATION WORKFLOW
> 
> Kerjakan secara berurutan:
> 
> **Phase 1 — Audit**
> - Identifikasi komponen navbar.
> - Identifikasi seluruh CTA homepage.
> - Audit semua variasi penulisan brand.
> - Identifikasi seluruh halaman publik dan internal.
> - Identifikasi konfigurasi metadata dan autentikasi.
> - Catat file yang perlu diubah.
> 
> **Phase 2 — Navbar Update**
> - Perbesar tipografi navigasi.
> - Tambahkan nama SEACAST dan tagline di samping logo.
> - Generalisasi menu.
> - Satukan tombol akses menjadi Login.
> 
> **Phase 3 — Homepage Update**
> - Hapus CTA Katalog Komponen.
> - Rapikan kembali alignment hero section.
> - Pastikan dua CTA yang tersisa tetap berfungsi.
> 
> **Phase 4 — Global Branding**
> - Standardisasi nama brand di seluruh halaman.
> - Perbarui title dan metadata.
> - Standardisasi footer dan komponen internal.
> - Periksa konsistensi istilah di seluruh konten.
> 
> **Phase 5 — Verification**
> - Periksa seluruh halaman desktop dan mobile.
> - Periksa navigasi dan seluruh tautan.
> - Uji tombol Login.
> - Uji redirect setelah autentikasi.
> - Pastikan tidak ada duplikasi tombol akses dashboard.
> - Pastikan tidak ada CTA Katalog Komponen di hero.
> - Pastikan tidak ada identitas publik lama yang tertinggal.
> 
> ## 9. REQUIRED DELIVERABLES
> 
> Setelah implementasi, buat laporan:
> 
> 1. `SEACAST_BRANDING_AUDIT.md`
>    - Daftar identitas lama yang ditemukan.
>    - Lokasi file dan komponen terkait.
>    - Rencana perubahan.
> 
> 2. `SEACAST_BRANDING_IMPLEMENTATION_REPORT.md`
>    - Daftar perubahan yang berhasil diterapkan.
>    - File yang dimodifikasi.
>    - Penjelasan perubahan navbar dan homepage.
>    - Standardisasi brand di seluruh website.
> 
> 3. `SEACAST_BRANDING_VERIFICATION_REPORT.md`
>    - Hasil pengujian desktop dan mobile.
>    - Hasil pengujian navigasi.
>    - Hasil pengujian autentikasi.
>    - Daftar identitas lama yang masih tersisa, jika ada.
>    - Temuan dan keterbatasan yang belum diselesaikan.
> 
> ## 10. FINAL ACCEPTANCE CRITERIA
> 
> Implementasi dinyatakan selesai apabila:
> 
> - [ ] Logo tampil berdampingan dengan tulisan SEACAST.
> - [ ] Tagline lengkap tampil di bawah nama SEACAST.
> - [ ] Ukuran tulisan navbar lebih besar dan mudah dibaca.
> - [ ] Menu navbar telah digeneralisasi.
> - [ ] Hanya ada satu tombol Login di navbar.
> - [ ] Login tetap terhubung dengan sistem autentikasi yang sudah ada.
> - [ ] CTA Katalog Komponen di hero telah dihapus.
> - [ ] Dua CTA hero lainnya tetap berfungsi.
> - [ ] Seluruh halaman menggunakan identitas brand SEACAST secara konsisten.
> - [ ] Tidak ada lagi variasi brand lama pada tampilan publik.
> - [ ] Konteks ilmiah dan geografis tetap dipertahankan.
> - [ ] Tampilan desktop dan mobile telah diperiksa.
> - [ ] Tidak ada regresi terhadap fitur yang sudah berjalan.
> 
> **FINAL INSTRUCTION:**
> 
> Implementasikan perubahan langsung pada source code proyek yang sedang aktif. Jangan hanya memberikan rekomendasi atau mockup.
> 
> Lakukan audit sebelum mengubah kode, gunakan kembali komponen yang tersedia, dan hindari perubahan yang tidak relevan.
> 
> Prioritaskan konsistensi brand, kejelasan navigasi, keterbacaan, dan integritas sistem yang sudah berjalan.
> 
> Hasil akhirnya harus membuat seluruh website dikenali sebagai satu platform dengan identitas:
> 
> # SEACAST
> ### Scientific Ocean Intelligence & Fisheries Decision Support

### Tanggal: `2026-11-06` (11 Prompt)

#### Prompt #135 — `2026-11-06 20:12:42 WIB` (Step `12922`, Baris Log `12923`)

![Bukti Screenshot Prompt #135](prompt_screenshots/prompt_135.png)

> /brainstorming mari kita diskusi terkait proyek ini

#### Prompt #136 — `2026-11-06 20:16:49 WIB` (Step `12930`, Baris Log `12931`)

![Bukti Screenshot Prompt #136](prompt_screenshots/prompt_136.png)

> saat ini sudah banyak fitur yang ada di website seacast, namun dari hasil bimbingan saya dengan dosen pembimbing ini rincian nya Sistem berpindah dari “mencari ikan” ke “menangkap ikan terencana”. Nelayan dapat memilih bulan, tanggal, dan lokasi, lalu mendapat estimasi jarak, solar, hasil tangkapan, dan pendapatan sebelum berangkat.
> 
> Aspek	Kondisi Saat Ini
> Wilayah	WPPNRI 573, fokus data awal PPN Prigi (Jawa Timur); Karangantu sempat jadi acuan awal
> Data historis	Laporan statistik PPN Prigi 2015–2025 (resolusi bulanan)
> Pengolahan	Google Earth Engine, analisis HSI (Habitat Suitability Index)
> Parameter HSI	Suhu, gelombang, klorofil-a, batimetri
> Komoditas target	Cakalang, tuna sirip kuning, albacore (pelagis besar; tongkol disinggung)
> Output peta	Zona warna berbasis HSI (merah = potensial tinggi), grid 11 × 11 km
> Fitur perencanaan	Pilihan bulan, kalkulator biaya (solar, jarak), estimasi tangkapan (rujukan rumus CPUE)
> Resolusi waktu	Tim sanggup harian (kode sudah ada); direkomendasikan karena lebih representatif
> Armada	5–30 GT, mayoritas <10 GT
> 
> Ambisi lanjutan: satu platform yang mencakup zona fishing ground, nursery ground, feeding ground, dan jalur migrasi.
> 
> 2. Masukan Utama Reviewer
> #	Masukan	Prioritas	Alasan
> 1	Rujukan HSI harus jelas dan terukur (tidak boleh dummy)	🔴 Tinggi	Pilih jurnal dengan sitasi tinggi, bukan metode yang belum banyak dirujuk; bobot dan rentang HSI berbeda tiap studi
> 2	Gabungkan modul zona potensial dan perencanaan	🔴 Tinggi	Saat ini terpisah; estimasi tangkapan dan biaya harus bergantung pada HSI per bulan/hari
> 3	Integrasikan cuaca/gelombang dan fase bulan	🔴 Tinggi	Potensi tinggi tidak berguna jika gelombang tinggi; fase bulan memengaruhi keberangkatan kapal
> 4	Aturan KKP sebagai acuan	🟠 Sedang	Batas jarak per kelas GT (<10 GT, 10–15 GT, dst.; kapal kecil 0–12 mil) agar sistem punya dasar kebijakan, bukan sekadar visualisasi
> 5	Cakupan data lebih representatif	🟠 Sedang	Tambah data dari PPN lain di Samudra Hindia (Palabuhanratu/Sukabumi dan satu PPN di Bali)
> 6	Validasi akurasi peta	🟠 Sedang	Wawancara nelayan untuk menandai titik tangkapan, lalu hitung % akurasi (contoh: 3 salah dari 30 titik = 90%)
> 7	Korelasi HSI vs. hasil tangkapan aktual	🟠 Sedang	Uji apakah HSI tinggi sejalan dengan pendaratan tinggi (temuan awal: tidak selalu, bahkan ada indikasi berkebalikan)
> 8	Zona konservasi/nursery	🟡 Rendah	Tidak bisa ditentukan hanya dari data oseanografi; cari di literatur; jika nihil, jadikan simulasi/contoh fitur
> 9	Spesifikasi jangkauan Prigi	🟡 Rendah	Cari di jurnal arah dan jangkauan nelayan Prigi; bedakan one-day fishing vs. trip multi-hari (>10 GT)
> 3. Risiko dan Keterbatasan
> Risiko	Detail	Mitigasi
> Data lokasi aktual nelayan tertutup	Nelayan ≥30 GT punya aplikasi pelacakan, tetapi data dirahasiakan (risiko kapal asing/ilegal)	Wawancara dan validasi lapangan berbasis peta tim
> Laporan statistik terlalu umum	Hanya level WPP 573, tanpa koordinat	Gunakan jurnal untuk sebaran lokasi
> Zona konservasi sulit diakses	Perlu data dinas/literatur	Simulasi bila belum ada data
> Hasil HSI vs. tangkapan belum selaras	Ada faktor non-oseanografi (effort, musim, cuaca)	Analisis korelasi, tambahkan variabel pengendali
> Resolusi data statistik (bulanan) tidak sebanding dengan model harian	Sulit divalidasi per hari	Validasi di level agregat bulanan
> Estimasi tangkapan belum punya rumus pasti	Baru merujuk konsep CPUE	Tetapkan formula berbasis HSI × upaya penangkapan
> 4. Implikasi Teknis (Pengembangan Web dan Kelautan)
> Arsitektur data: pipeline GEE (suhu, klorofil-a, gelombang, batimetri) → perhitungan HSI per grid 11 km → disajikan lewat web map (mis. Leaflet/MapLibre) dengan layer warna HSI.
> Satu basis data terpadu: tabel HSI per grid_id × tanggal menjadi input bersama untuk modul zona potensial dan modul biaya/estimasi tangkapan.
> Logika perencanaan: jarak (mil) → solar (L) → biaya, dibandingkan dengan HSI → estimasi CPUE → pendapatan, dengan filter batas GT dan gelombang.
> Validasi: akurasi = titik benar / total titik wawancara; korelasi HSI vs. data statistik PPN dengan Pearson/Spearman.

#### Prompt #137 — `2026-11-06 23:05:11 WIB` (Step `12950`, Baris Log `12951`)

![Bukti Screenshot Prompt #137](prompt_screenshots/prompt_137.png)

> nah jadi sekarang ruang lingkup kita kan di wppnri 573 dan sumber data kita baru ini itu ada dari ppn prigi, nah saya da dapat data tambahan dari pps cilacap dan ppn palabuhanratu namun masih belum lengkap dan belum di rekap, nah sebenernya saya mau juga dapat data laporan statisktik dari ppn pengambengan bali untuk bisa mendapatkan data nya, nah niatnya kalau ini ada kita bisa pakai secara keseluruhan data yang ada ini untuk bisa memodelkan secara presisi lokasi penangkapan ikan, feeding groung, nursery ground, fishing ground kita untuk komoditas yang ada, nah sekarang komoditas yang kita pakai berubah mengikuti kebutuhan pasar yaitu tuna cakalang dan tongkol, berarti kita bakal sesuaikan lagi hal ini, namun ini kita masih di tahap diskusi aja dulu ya /brainstorming nah sekarang kan udah tau beberapa hal yang perlu di perhatikan, nah lalu selanjutnya kan dari kita sebelumnya melakukan pemodelan by gee secara keseluruhan buat mendapatkan data csv yang nantinya di kembangkan jadi model yak, nah saya mau data data yang bisa kita tangkap secara harian itu bisa terus di olah secara harian yang nanti outputnya adalah setiap hari ada data yang berbeda dari hasil pemotretan citra satelite yang ada, jadi saya mau nanti setiap pagi misal atau sesuai dengan waktu reset data yang ada di hari itu bisa untuk di oleh dari model yang udah kita latih dan nanti data grid yang ada di dalam web bisa berubah setiap harinya berdasarkan data realtime di hari itu, selanjutnya untuk detail hal yang perlu di lakukan selanjutnya gimana caranya kita mengatur semua itu di belakang layar apakah bisa dan realistis? lalu selain itu juga pengembangan what if simulator itu jadi keunggulan kita karena kita menyajikan kebutuhan nelayan untuk melaut, sebernya yang di harapkan dari fitur ini bisa dikembangkan lebih jauh lagi, misal tadi ada menu untuk memilih dari pps/ppn mana mereka berangkat, komoditas apa yang mereka cari, ukuran kapalnya berapa, ingin mencari ke arah mana, lalu nanti kita bisa memberikan informasi cuaca saat ini untuk melaut baik/tidak, lalu informasi lokasi tangkapan sesuai dengan klasifikasi yang ada sama  estimasi tangkapan yang bisa didapatkan sesuai ukuran kapal seberapa itu bisa di buat, nah dari sini lah yang lagi jadi bahan ovt saya karena banyak orang yang punya ide yang sama kayak gini saya menjadi pesimis

#### Prompt #138 — `2026-11-06 23:10:45 WIB` (Step `12952`, Baris Log `12953`)

![Bukti Screenshot Prompt #138](prompt_screenshots/prompt_138.png)

> saya yakiin cuma ada 3 pelabuhan aja datanya, untuk saat ini ketika data pps cilacap dan ppn palabuhanratu siap mari kita lanjutkan ke tahap selanjutnya

#### Prompt #139 — `2026-11-06 23:12:19 WIB` (Step `12954`, Baris Log `12955`)

![Bukti Screenshot Prompt #139](prompt_screenshots/prompt_139.png)

> sebenernya untuk sekarang dari sistem yang udah ada di kita sekarang itu saya sedikitnya mau memangkas fitur deh, coba sebutin dulu fitur yang ada sekarang dan jelasin fungsi serta kegunaan nya untuk apa

#### Prompt #140 — `2026-11-06 23:15:42 WIB` (Step `12966`, Baris Log `12967`)

![Bukti Screenshot Prompt #140](prompt_screenshots/prompt_140.png)

> @[Quote] untuk kalkulator ini bisa di buat secara terpisah aja karena saya mau dari kalkulator nya ini luaran nya itu nanti ada surat/panduan lah ke nelayan yang bakalan berbentuk pdf untuk bisa menjadi baseline mereka buat melaut

#### Prompt #141 — `2026-11-06 23:24:25 WIB` (Step `12972`, Baris Log `12973`)

![Bukti Screenshot Prompt #141](prompt_screenshots/prompt_141.png)

> semua yang berbau data spasial itu di jadikan satu modul aja di menu dpi radar, llau untuk oceanographic, lalu species models and time machine di hapus aja, yang saya masih belum paham tuh menu bycatch safety ini apa

#### Prompt #142 — `2026-11-06 23:27:26 WIB` (Step `12978`, Baris Log `12979`)

![Bukti Screenshot Prompt #142](prompt_screenshots/prompt_142.png)

> nah saya sih tadi dari menu trip planner ini bisa terhubung ke admin di tiap tiap ppn, jadi setiap lokasi ppn/pps bisa menyimpan juga draft/salinan data yang ada untuk jaga jaga

#### Prompt #143 — `2026-11-06 23:29:23 WIB` (Step `12982`, Baris Log `12983`)

![Bukti Screenshot Prompt #143](prompt_screenshots/prompt_143.png)

> @[Quote] harus punya akun gak sih, karena untuk bisa mengakses dashboard pun mereka perlu untuk login kan

#### Prompt #144 — `2026-11-06 23:32:32 WIB` (Step `12984`, Baris Log `12985`)

![Bukti Screenshot Prompt #144](prompt_screenshots/prompt_144.png)

> @[Quote] nah sebenrnya saya suka pakai opsi 1 namun untuk menjawab hal ini kita perlu untuk dari kita ada penyesuaian lagi seperti memberikan gambar lokasi yang cocok di pdf dan lokasi koordinat nya secara spesifik jadi informasi yang di dapatkan oleh nelayan tetap berisi tapi padat jelas dan rinci

#### Prompt #145 — `2026-11-06 23:36:57 WIB` (Step `12992`, Baris Log `12993`)

![Bukti Screenshot Prompt #145](prompt_screenshots/prompt_145.png)

> nah sekarang paham gak dan disimpan gak hasil diskusi kita ini?

### Tanggal: `2026-11-07` (29 Prompt)

#### Prompt #146 — `2026-11-07 12:00:58 WIB` (Step `13002`, Baris Log `13003`)

![Bukti Screenshot Prompt #146](prompt_screenshots/prompt_146.png)

> apakah aman jika kita mulai segala bentuk kegiatan nya mulai dari awal? kalau ada yang mau di mulai dari awal itu tahap mana yang bisa di lakukan?

#### Prompt #147 — `2026-11-07 12:06:16 WIB` (Step `13004`, Baris Log `13005`)

![Bukti Screenshot Prompt #147](prompt_screenshots/prompt_147.png)

> @[Quote] # **Formula dan pembobotan habitat** tuna madidihang, cakalang, serta tongkol berbasis literatur ilmiah.
> 
> Pemodelan daerah penangkapan potensial untuk madidihang (*Thunnus albacares*), cakalang (*Katsuwonus pelamis*), dan tongkol (*Euthynnus* spp.) pada literatur ilmiah bereputasi umumnya menggunakan pendekatan *Habitat Suitability Index* (HSI) berbasis fungsi linear atau *arithmetic mean*, serta model berbasis data seperti *Maximum Entropy* (MaxEnt) dan *Generalized Additive Models* (GAM) (Yati et al., 2024; Mondal et al., 2021; Muhyun et al., 2025; Syah et al., 2023). Tinjauan ini menguraikan preferensi formula, kontribusi bobot empiris per parameter, dan komparasi lintas komoditas.
> 
> ## Formula Umum Model Kesesuaian Habitat
> 
> Secara matematis, integrasi multi-parameter lingkungan untuk memprediksi indeks kesesuaian habitat menggunakan formula *Arithmetic Mean Model* (AMM) atau formula pembobotan tertimbang (Mondal et al., 2021; Muhyun et al., 2025):
> 
> $$\text{HSI} = \sum_{i=1}^{n} w_i \times \text{SI}_i \quad \text{atau} \quad \text{HSI} = \frac{1}{n} \sum_{i=1}^{n} \text{SI}_i$$
> 
> Nilai $\text{SI}_i$ merupakan skor fungsi kelayakan spesifik parameter (skala 0 hingga 1) yang dihitung melalui fungsi kurva respon polinomial atau *smoothing spline* (Mondal et al., 2021; Tangke et al., 2020). Model *Maximum Entropy* (MaxEnt) dan GAM mengevaluasi kontribusi bobot ($w_i$) secara otomatis melalui persentase kontribusi deviansi atau *model gain* jackknife (Syamsuddin et al., 2024; Pratama et al., 2026; Syah et al., 2023).
> 
> ## Bobot dan Preferensi Tiap Komoditas
> 
> | Komoditas | Parameter Dominan & Bobot | Rentang Suhu Optimum | Rentang Klorofil-a Optimum | Batimetri & Dinamika Oseanografi |
> | :--- | :--- | :--- | :--- | :--- |
> | **Madidihang** (*T. albacares*) | **Batimetri** & SST dominan (Vaihola et al., 2023) | 23–31.5 °C (Yati et al., 2024; Vaihola et al., 2023) | 0.05–0.1 mg/m³ di oseanik; hingga 3 mg/m³ (Yati et al., 2024; Vaihola et al., 2023) | Kontur dasar laut/lereng benua sangat menentukan (Vaihola et al., 2023) |
> | **Cakalang** (*K. pelamis*) | Chl-a (50%), Salinitas (43%), SST (10%) (Syah et al., 2023) | 28.5–31.5 °C di perairan tropis (Zainuddin et al., 2023; Zainuddin et al., 2017; Hidayat et al., 2021) | 0.15–0.35 mg/m³ (puncak 0.2 mg/m³) (Zainuddin et al., 2023; Zainuddin et al., 2017; Hidayat et al., 2021) | SSH (34–49.7%) & batimetri tepi paparan mendominasi (Muhyun et al., 2025; Syamsuddin et al., 2024; Coletto et al., 2018) |
> | **Tongkol** (*Euthynnus* spp.) | **SST & Chl-a** di pesisir (Hidayat et al., 2021; Syah et al., 2023) | 27.0–30.5 °C di teluk dan neritik (Yati et al., 2024; Tangke et al., 2020) | 0.20–0.50 mg/m³ (lebih eutrofik) (Yati et al., 2024; Syamsuddin et al., 2024; Tangke et al., 2020) | Perairan dangkal pesisir/neritik (<200 m) (Syah et al., 2023; Coletto et al., 2018) |
> 
> **Figure 1:** Komparasi bobot relatif dan rentang parameter oseanografi untuk ketiga spesies.
> 
> **Figure 7.** Suitability index curve for environmental variables: ( a ) SST, ( b ) SST front, ( c ) SSH, ( d ) SS ( e ) MLD, ( f ) CHLA, and ( g ) FSLE. The gray bars, solid curve lines, and dotted lines show the values, fitted SI curves, and 0.6 intervals (good habitat), respectively. Figure 7. Suitability index curve for environmental variables: ( a ) SST, ( b ) SST front, ( c ) SSH, ( d ) SSS, ( e ) MLD, ( f ) CHLA, and ( g ) FSLE. The gray bars, solid curve lines, and dotted lines show the SI values, fitted SI curves, and 0.6 intervals (good habitat), respectively. (Hsu et al., 2021)
> 
> *How to read: Grafik menampilkan kurva kesesuaian (Suitability Index/SI) untuk berbagai variabel oseanografi. Garis putus-putus horizontal menunjukkan batas ambang habitat optimal pada skor kesesuaian 0.6.*
> 
> ## Karakteristik Oseanografi dan Dinamika Gelombang
> 
> - **Suhu Permukaan Laut (SST)**: Berfungsi sebagai pembatas fisiologis utama termoregulasi dengan kontribusi bobot 10% hingga penjelas deviansi tertinggi pada model GAM (Syamsuddin et al., 2024; Mugo et al., 2010; Syah et al., 2023).
> - **Klorofil-a (Chl-a)**: Menjelaskan ketersediaan mangsa dengan bobot kontribusi model mencapai 50% di perairan Indonesia bagian barat (Zainuddin et al., 2017; Hidayat et al., 2021; Syah et al., 2023).
> - **Batimetri**: Menjadi variabel terpenting dalam memisahkan sebaran oseanik madidihang dan cakalang dari sebaran tongkol yang terkonsentrasi di batas lereng paparan (*shelf break*) dan perairan dangkal (Vaihola et al., 2023; Coletto et al., 2018).
> - **Gelombang dan Dinamika Permukaan**: Diestimasi melalui *Sea Surface Height Anomalies* (SSHA/SSH) dan kecepatan angin permukaan, yang menyumbang 34.2% hingga 49.7% dari bobot model sebagai proksi massa air dan pusaran arus (*eddy*) (Yati et al., 2024; Zainuddin et al., 2023; Muhyun et al., 2025; Syamsuddin et al., 2024).
>  
> _These search results were found and analyzed using Consensus, an AI-powered search engine for research. Try it at https://consensus.app. © 2026 Consensus NLP, Inc. Personal, non-commercial use only; redistribution requires copyright holders’ consent._
>  
> ## References
>  
> Coletto, J. L., Pinho, M., & Madureira, L. (2018). Operational oceanography applied to skipjack tuna (Katsuwonus pelamis) habitat monitoring and fishing in south‐western Atlantic. *Fisheries Oceanography*. https://doi.org/10.1111/fog.12388
>  
> Hidayat, R., Zainuddin, M., Mallawa, A., Mustapha, M. A., & Putri, A. R. S. (2021). Mapping spatial-temporal skipjack tuna habitat as a reference for Fish Aggregating Devices (FADs) settings in Makassar Strait, Indonesia. *Biodiversitas Journal of Biological Diversity*. https://doi.org/10.13057/biodiv/d220905
>  
> Hsu, T.-Y., Chang, Y., Lee, M.-A., Wu, R.-F., & Hsiao, S.-C. (2021). Predicting Skipjack Tuna Fishing Grounds in the Western and Central Pacific Ocean Based on High-Spatial-Temporal-Resolution Satellite Data. *Remote. Sens., 13*, 861. https://doi.org/10.3390/rs13050861
>  
> Mondal, S., Vayghan, A. H., Lee, M.-A., Wang, Y.-C., & Semedi, B. (2021). Habitat Suitability Modeling for the Feeding Ground of Immature Albacore in the Southern Indian Ocean Using Satellite-Derived Sea Surface Temperature and Chlorophyll Data. *Remote. Sens., 13*, 2669. https://doi.org/10.3390/rs13142669
>  
> Mugo, R., Saitoh, S., Nihira, A., & Kuroyama, T. (2010). Habitat characteristics of skipjack tuna (Katsuwonus pelamis) in the western North Pacific: a remote sensing perspective. *Fisheries Oceanography, 19*, 382-396. https://doi.org/10.1111/j.1365-2419.2010.00552.x
>  
> Muhyun, A. A., Pratama, G. B., Hidayat, R., Mujahid, M., Chuzaimah, S., Zamira, N. A., & Sianturi, O. R. (2025). Multi-Algorithm Species Distribution Approach in Modeling Suitable Habitat Distribution for Skipjack Tuna (Katsuwonus pelamis) in FMA 713 and 714, Indonesia. *Egyptian Journal of Aquatic Biology and Fisheries*. https://doi.org/10.21608/ejabf.2025.416360.6452
>  
> Pratama, G. B., Maqbul, I., Khoerunnisa, N., & Baihaqi, F. (2026). Environmental drivers of skipjack tuna, Katsuwonus pelamis (Actinopterygii, Scombriformes, Scombridae), catch variability in tropical coastal waters: Insights from physical and biogeochemical oceanography. *Acta Ichthyologica et Piscatoria*. https://doi.org/10.3897/aiep.56.193569
>  
> Syah, A. F., Ni’am, A., & Jatisworo, D. (2023). Potential fishing grounds of Skipjack tuna (Katsuwonus pelamis) in western water of Sumatera using remotely sensed data and maximum entropy model. *IOP Conference Series: Earth and Environmental Science, 1251*. https://doi.org/10.1088/1755-1315/1251/1/012066
>  
> Syamsuddin, M., Subiyanto, S., Bratasena, T., Syamsudin, F., Purba, N. P., Puspita, A., Zainuddin, M., & Nofrita, N. (2024). Satellite-derived prediction on habitat modelling of skipjack tuna (Katsuwonus pelamis) in the Makassar Strait, Indonesia. *Geocarto International, 39*. https://doi.org/10.1080/10106049.2024.2408281
>  
> Tangke, U., Silooy, F. D., Rochmady, R., & Saing, Z. (2020). Sea surface temperature and chlorophyll-a condition of skipjack tuna (Katsuwonus Pelamis) catching area in Ternate Island marine waters. *Journal of Physics: Conference Series, 1517*. https://doi.org/10.1088/1742-6596/1517/1/012039
>  
> Vaihola, S., Yemane, D., & Kininmonth, S. (2023). Spatiotemporal Patterns in the Distribution of Albacore, Bigeye, Skipjack, and Yellowfin Tuna Species within the Exclusive Economic Zones of Tonga for the Years 2002 to 2018. *Diversity*. https://doi.org/10.3390/d15101091
>  
> Yati, E., Sadiyah, L., Satria, F., Alabia, I., Sulma, S., Prayogo, T., Marpaung, S., Harsa, H., Kushardono, D., Lumban-Gaol, J., Budiarto, A., Efendi, D. S., & Patmiarsih, S. (2024). Spatial distribution models for the four commercial tuna in the sea of maritime continent using multi-sensor remote sensing and maximum entropy.. *Marine environmental research, 198*, 106540. https://doi.org/10.1016/j.marenvres.2024.106540
>  
> Zainuddin, M., Safruddin, S., Farhum, A., Budimawan, B., Hidayat, R., Selamat, M. B., Wiyono, E., Ridwan, M., Syamsuddin, M. L., & Ihsan, Y. N. (2023). Satellite-Based Ocean Color and Thermal Signatures Defining Habitat Hotspots and the Movement Pattern for Commercial Skipjack Tuna in Indonesia Fisheries Management Area 713, Western Tropical Pacific. *Remote. Sens., 15*, 1268. https://doi.org/10.3390/rs15051268
>  
> Zainuddin, M., Farhum, A., Safruddin, S., Selamat, M. B., Sudirman, S., Nurdin, N., Syamsuddin, M. L., Ridwan, M., & Saitoh, S. (2017). Detection of pelagic habitat hotspots for skipjack tuna in the Gulf of Bone-Flores Sea, southwestern Coral Triangle tuna, Indonesia. *PLoS ONE, 12*. https://doi.org/10.1371/journal.pone.0185601

#### Prompt #148 — `2026-11-07 12:10:58 WIB` (Step `13020`, Baris Log `13021`)

![Bukti Screenshot Prompt #148](prompt_screenshots/prompt_148.png)

> ini data statistik pps cilacap

#### Prompt #149 — `2026-11-07 12:15:09 WIB` (Step `13036`, Baris Log `13037`)

![Bukti Screenshot Prompt #149](prompt_screenshots/prompt_149.png)

> untuk rencana kerja pengolahan spasial nya gimana? kita mulai lagi dari awal? atau cukup pakai data yang lama saja?

#### Prompt #150 — `2026-11-07 12:21:45 WIB` (Step `13053`, Baris Log `13054`)

![Bukti Screenshot Prompt #150](prompt_screenshots/prompt_150.png)

> oke berarti yang di ubah pakai data yang dimana? kode js untuk gee nya? lalu saya harus update ulang satu satu dari tahun 2015 - 2025? atau bagaimana?

#### Prompt #151 — `2026-11-07 12:29:51 WIB` (Step `13070`, Baris Log `13071`)

![Bukti Screenshot Prompt #151](prompt_screenshots/prompt_151.png)

> masuk akal kalau begini, oke sekarang berarti untuk rencana kerja yang gee ambil data tiap hari gimana? lalu kan sebelumnya pakai data albakor terus di ganti ke tongkol itu di sini data dari ppn prigi nya gimana aman?

#### Prompt #152 — `2026-11-07 12:33:03 WIB` (Step `13076`, Baris Log `13077`)

![Bukti Screenshot Prompt #152](prompt_screenshots/prompt_152.png)

> nah sekarang niatnya kita mau pakai sistem penggantian grid ke geotiff saja untuk visualisasi lokasi yang ada dan memilihi hsi sesuai dengan klasifikasi nya? itu bisa gak apakah akan ribet?

#### Prompt #153 — `2026-11-07 12:38:35 WIB` (Step `13078`, Baris Log `13079`)

![Bukti Screenshot Prompt #153](prompt_screenshots/prompt_153.png)

> nah sebenernya itu saya hanya kayak ukuran grid ini masih terlalu besar yang merepresentasikan 11 x 11 km kan nah ini yang buat saya enggak srek tuh cakupan nya terlalu luas

#### Prompt #154 — `2026-11-07 12:41:20 WIB` (Step `13080`, Baris Log `13081`)

![Bukti Screenshot Prompt #154](prompt_screenshots/prompt_154.png)

> saya suka rekomendasi 1 tolong di catat

#### Prompt #155 — `2026-11-07 12:43:37 WIB` (Step `13086`, Baris Log `13087`)

![Bukti Screenshot Prompt #155](prompt_screenshots/prompt_155.png)

> nah sekarang kan artinya jelas untuk semuanya itu, sekarnag kita coba bahas ke model yang berjalan di colab giaman?

#### Prompt #156 — `2026-11-07 12:48:06 WIB` (Step `13097`, Baris Log `13098`)

![Bukti Screenshot Prompt #156](prompt_screenshots/prompt_156.png)

> nah kan itu yakkk? saya mau tau kan pake 3 algoritma tuh, nah ini tuh cara kerja nya gimana? digabungin semua algoritma atau cuma beberapa saja?

#### Prompt #157 — `2026-11-07 12:50:57 WIB` (Step `13103`, Baris Log `13104`)

![Bukti Screenshot Prompt #157](prompt_screenshots/prompt_157.png)

> oke paham, nah lalu kan ini output nya adalah model yang memiliki kecerdasan artifisial, apakah ini bisa di katakan seperti itu? soalnya yang saya pelajari itu kayak agent, fol, decission tree, ann, dan lain hal nya gitu untuk kecerdasan artifisial ini saya masih banyak bingung

#### Prompt #158 — `2026-11-07 12:53:21 WIB` (Step `13105`, Baris Log `13106`)

![Bukti Screenshot Prompt #158](prompt_screenshots/prompt_158.png)

> oke dapat di pahami ini sudah membuat saya sedikit nya merasa aman sedikit

#### Prompt #159 — `2026-11-07 12:57:43 WIB` (Step `13107`, Baris Log `13108`)

![Bukti Screenshot Prompt #159](prompt_screenshots/prompt_159.png)

> tambahkan sebagai referensi ini untuk keperluan data kita dan validasi

#### Prompt #160 — `2026-11-07 13:01:03 WIB` (Step `13117`, Baris Log `13118`)

![Bukti Screenshot Prompt #160](prompt_screenshots/prompt_160.png)

> saya setuju

#### Prompt #161 — `2026-11-07 13:05:54 WIB` (Step `13123`, Baris Log `13124`)

![Bukti Screenshot Prompt #161](prompt_screenshots/prompt_161.png)

> @[Quote] ini

#### Prompt #162 — `2026-11-07 14:22:10 WIB` (Step `14206`, Baris Log `14207`)

![Bukti Screenshot Prompt #162](prompt_screenshots/prompt_162.png)

> nyalakan server

#### Prompt #163 — `2026-11-07 16:48:48 WIB` (Step `14219`, Baris Log `14220`)

![Bukti Screenshot Prompt #163](prompt_screenshots/prompt_163.png)

> untuk kondisi cuaca/api cuaca bmkg belum terpasang yak? /brainstorming

#### Prompt #164 — `2026-11-07 16:52:46 WIB` (Step `14229`, Baris Log `14230`)

![Bukti Screenshot Prompt #164](prompt_screenshots/prompt_164.png)

> pakai system hybrid ini di catat dulu

#### Prompt #165 — `2026-11-07 16:56:30 WIB` (Step `14237`, Baris Log `14238`)

![Bukti Screenshot Prompt #165](prompt_screenshots/prompt_165.png)

> di menu beranda utam itu semua menu masih spesifik di ppn prigi buat lebih general lagi /grill-me

#### Prompt #166 — `2026-11-07 17:26:51 WIB` (Step `14291`, Baris Log `14292`)

![Bukti Screenshot Prompt #166](prompt_screenshots/prompt_166.png)

> lalu juga saya mau di bagian lain khususnya di dashboard itu tata letaknya di sesuaikan lagi dan di benerin lagi WPPNRI 573 / Executive Overview — SEACAST kayak informasi begini itu di ilangin aja buat semuanya /grill-me

#### Prompt #167 — `2026-11-07 18:49:49 WIB` (Step `14315`, Baris Log `14316`)

![Bukti Screenshot Prompt #167](prompt_screenshots/prompt_167.png)

> selanjutnya dari kamu ada rencana untuk ada pengembangan fitur? eh tapi sebelum itu susun dulu gimana itu buat yang gee jalan otomatis itu? terus model di colab juga gimana? /brainstorming /grill-me

#### Prompt #168 — `2026-11-07 20:00:23 WIB` (Step `14645`, Baris Log `14646`) | **Lampiran:** `media_1794056292518_d7c86410.jpg`, `media_1794056292988_16d1642a.jpg`

![Bukti Screenshot Prompt #168](prompt_screenshots/prompt_168.png)

> menu yang ada di navbar tuh di benerin lagi isian nya secara betul, lalu juga untuk di bagian ini di buat lebih fit dengan layar aja jangan yang kepotong potong, lalu kan sebelumnya saya minta buat hero nya itu di ganti gambar, untuk gambar nya bebas dari internet aja ambil yang bisa merepresentasikan konten yang ada terus susunan navbar nya juga di perhatikan seperti komposisi seperti tentang itu lebih baiknya di akhir dibagian kanan samping login dan lain hal nya itu juga di perhatikan /grill-me /brainstorming

**Lampiran Screenshot Pengguna (`media_1794056292518_d7c86410.jpg`):**

![Lampiran Prompt #168 - media_1794056292518_d7c86410.jpg](prompt_screenshots/attachments/media_1794056292518_d7c86410.jpg)

**Lampiran Screenshot Pengguna (`media_1794056292988_16d1642a.jpg`):**

![Lampiran Prompt #168 - media_1794056292988_16d1642a.jpg](prompt_screenshots/attachments/media_1794056292988_16d1642a.jpg)

#### Prompt #169 — `2026-11-07 20:30:49 WIB` (Step `14747`, Baris Log `14748`)

![Bukti Screenshot Prompt #169](prompt_screenshots/prompt_169.png)

> maksud gua tuh pake foto yang ada unsur laut laut nya gt=itu

#### Prompt #170 — `2026-11-07 20:49:39 WIB` (Step `14968`, Baris Log `14969`) | **Lampiran:** `media_1794059367474_45630a1a.png`

![Bukti Screenshot Prompt #170](prompt_screenshots/prompt_170.png)

> tulisah tulisan yang begini tolong di hapus hapusin

**Lampiran Screenshot Pengguna (`media_1794059367474_45630a1a.png`):**

![Lampiran Prompt #170 - media_1794059367474_45630a1a.png](prompt_screenshots/attachments/media_1794059367474_45630a1a.png)

#### Prompt #171 — `2026-11-07 20:57:02 WIB` (Step `15020`, Baris Log `15021`)

![Bukti Screenshot Prompt #171](prompt_screenshots/prompt_171.png)

> http://127.0.0.1:8000/science isi konten ini di perhatikan lagi saya mau di revisi sepenuhnya

#### Prompt #172 — `2026-11-07 20:58:01 WIB` (Step `15033`, Baris Log `15034`)

![Bukti Screenshot Prompt #172](prompt_screenshots/prompt_172.png)

> http://127.0.0.1:8000/ocean-data ini juga revisi
> http://127.0.0.1:8000/documentation ini juga revisi 
> http://127.0.0.1:8000/about sama ini yang perlu di revisi besar besaran 
> 
> /grill-me /brainstorming

#### Prompt #173 — `2026-11-07 22:12:48 WIB` (Step `15051`, Baris Log `15052`)

![Bukti Screenshot Prompt #173](prompt_screenshots/prompt_173.png)

> @[Quote] isi konten ini masih spesifik dan masih banyak jelasin ppn prigi nya, ini fokus jelasin aplikasi ini aja

#### Prompt #174 — `2026-11-07 22:15:01 WIB` (Step `15055`, Baris Log `15056`)

![Bukti Screenshot Prompt #174](prompt_screenshots/prompt_174.png)

> lakukan sekarang

### Tanggal: `2026-11-09` (9 Prompt)

#### Prompt #175 — `2026-11-09 17:29:08 WIB` (Step `15140`, Baris Log `15141`)

![Bukti Screenshot Prompt #175](prompt_screenshots/prompt_175.png)

> saya mau buat surat permohonan data ke ppn palabuhanratu, ppn pengambengan dan pps cilacap dan di minta untuk mengisi judul penelitian itu gimana? apa judulnya?

#### Prompt #176 — `2026-11-09 17:37:25 WIB` (Step `15143`, Baris Log `15144`)

![Bukti Screenshot Prompt #176](prompt_screenshots/prompt_176.png)

> saya di minta untuk buat list pertanyaan nya juga itu kira kira isinya apa aja yak?

#### Prompt #177 — `2026-11-09 17:39:48 WIB` (Step `15145`, Baris Log `15146`)

![Bukti Screenshot Prompt #177](prompt_screenshots/prompt_177.png)

> saya juga mau minta data statistik tahunan 2015 - 2025 untuk semua ppn/pps

#### Prompt #178 — `2026-11-09 17:52:26 WIB` (Step `15147`, Baris Log `15148`)

![Bukti Screenshot Prompt #178](prompt_screenshots/prompt_178.png)

> oke cukup yak

#### Prompt #179 — `2026-11-09 17:52:42 WIB` (Step `15149`, Baris Log `15150`)

![Bukti Screenshot Prompt #179](prompt_screenshots/prompt_179.png)

> sekarang kita mau buat proposal pkm re dari proyek kita ini, buat maksimal 10 halaman

#### Prompt #180 — `2026-11-09 19:39:08 WIB` (Step `15153`, Baris Log `15154`)

![Bukti Screenshot Prompt #180](prompt_screenshots/prompt_180.png)

> ikuti panduan dari sini

#### Prompt #181 — `2026-11-09 21:25:14 WIB` (Step `15164`, Baris Log `15165`)

![Bukti Screenshot Prompt #181](prompt_screenshots/prompt_181.png)

> referensi tambahan 
> https://doi.org/10.14710/ijfst.22.3.241-248
> https://doi.org/10.29244/jmf.v12i2.37112
> https://journal.ipb.ac.id/pspalbacore/article/view/69717/32207
> https://journal.tyarlyta.com/index.php/agrikan/article/view/2521/1782
> https://journaleajmr.my.id/index.php/eajmr/article/view/76/713
> https://onlinelibrary.wiley.com/doi/abs/10.1002/tqem.70166
> https://www.trjfas.org/uploads/pdf_14907.pdf
> https://www.ijirae.com/volumes/Vol12/iss-09/04.OCAE10082.pdf
> https://www.frontiersin.org/journals/marine-science/articles/10.3389/fmars.2017.00315/full
> https://doi.org/10.24319/jtpk.9.123-136
> https://journal.ipb.ac.id/index.php/jtpk/article/view/38403/23567
> https://doi.org/10.70716/marfish.v2i1.332
> https://doi.org/10.3390/jmse11010165
> https://doi.org/10.24319/jtpk.17.56-68
> https://doi.org/10.13057/biodiv/d240522
> https://doi.org/10.18280/ijdne.210106
> doi:10.1088/1755-1315/1410/1/012043
> https://doi.org/10.62951/manfish.v3i1.145
> DOI: 10.2478/cjf-2021-0006

#### Prompt #182 — `2026-11-09 22:53:12 WIB` (Step `15243`, Baris Log `15244`)

![Bukti Screenshot Prompt #182](prompt_screenshots/prompt_182.png)

> buatkan flowchart penelitian yang bener

#### Prompt #183 — `2026-11-09 23:24:03 WIB` (Step `15256`, Baris Log `15257`)

![Bukti Screenshot Prompt #183](prompt_screenshots/prompt_183.png)

> BUAT FLOW# PROMPT ANTIGRAVITY — DESIGN A Q1 JOURNAL-READY RESEARCH METHODOLOGY FLOWCHART FOR SEACAST
> 
> Bertindaklah sebagai **scientific visualization designer, academic researcher, dan publication figure specialist** yang berpengalaman membuat diagram metodologi untuk jurnal internasional bereputasi (Q1).
> 
> Tugas Anda adalah merancang ulang flowchart metodologi proyek **SEACAST** menjadi satu gambar ilmiah yang ringkas, padat, jelas, profesional, dan siap dimasukkan ke dalam manuskrip jurnal internasional.
> 
> ## 1. Tujuan utama
> 
> Buat satu **Research Methodology Flowchart** yang hanya menampilkan tahapan paling esensial dari proyek SEACAST.
> 
> Flowchart harus menjelaskan alur logis penelitian dari:
> 
> **Data Acquisition → Data Pre-processing → Species Distribution Modelling → Model Validation → Ensemble Habitat Suitability → Dynamic Ocean Management → Final Outputs.**
> 
> Jangan memasukkan seluruh uraian teknis, penjelasan teoritis, paragraf, atau detail operasional yang tidak diperlukan untuk memahami metodologi utama.
> 
> Prioritaskan keterbacaan dan hubungan antarproses daripada banyaknya elemen visual.
> 
> ## 2. Konteks penelitian
> 
> SEACAST merupakan proyek penelitian yang mengintegrasikan data oseanografi dan pemodelan spasial untuk menganalisis kesesuaian habitat serta mendukung identifikasi daerah potensial penangkapan ikan pelagis di wilayah penelitian WPP 573.
> 
> Kerangka metodologi yang menjadi acuan mencakup:
> - Akuisisi data lingkungan oseanografi dan data kejadian/keberadaan spesies.
> - Harmonisasi dan preprocessing data spasial.
> - Pemodelan kesesuaian habitat menggunakan beberapa algoritma.
> - Evaluasi dan validasi performa model.
> - Integrasi hasil model menjadi Ensemble Habitat Suitability Index (HSI).
> - Pemanfaatan hasil spasial untuk Dynamic Ocean Management (DOM), termasuk pembagian zona dan dukungan optimasi rute.
> - Validasi lapangan dan penyusunan luaran penelitian.
> 
> **Penting:** Gunakan hanya informasi dan tahapan yang benar-benar tersedia dalam dokumen, flowchart, kode, dan bahan proyek. Jangan mengarang variabel, dataset, jumlah sampel, ambang validasi, formula, parameter, maupun hasil penelitian.
> 
> ## 3. Struktur flowchart yang harus dibuat
> 
> Susun alur menjadi tujuh blok utama berikut.
> 
> ### 01 — DATA ACQUISITION
> Tampilkan secara ringkas:
> - Species occurrence data
> - Satellite-derived oceanographic data
> - Environmental variables
> 
> ### 02 — DATA PRE-PROCESSING
> Tampilkan:
> - Data cleaning
> - Spatial harmonization
> - Coordinate and resolution alignment
> - Environmental data integration
> 
> ### 03 — SPECIES DISTRIBUTION MODELLING
> Tampilkan tiga algoritma secara sejajar:
> - MaxEnt
> - Random Forest (RF)
> - Generalized Linear Model (GLM)
> 
> Ketiganya harus mengarah ke tahap evaluasi model.
> 
> ### 04 — MODEL VALIDATION
> Tampilkan:
> - Spatial validation
> - Model performance evaluation
> - Model comparison
> 
> Jangan menuliskan nilai AUC, TSS, atau threshold tertentu apabila tidak ditemukan dalam bahan proyek.
> 
> ### 05 — ENSEMBLE HABITAT SUITABILITY
> Tampilkan:
> - Model integration
> - Ensemble HSI
> - Spatial habitat suitability map
> 
> Jadikan Ensemble HSI sebagai hasil integrasi utama dari model-model yang telah dievaluasi.
> 
> ### 06 — DYNAMIC OCEAN MANAGEMENT
> Tampilkan:
> - HSI-based spatial zoning
> - Dynamic management zones
> - Fishing route optimization
> 
> Pertahankan hanya komponen yang benar-benar menjadi bagian dari rancangan penelitian.
> 
> ### 07 — VALIDATION & RESEARCH OUTPUTS
> Tampilkan:
> - Field validation
> - Habitat suitability assessment
> - Potential fishing ground identification
> - SEACAST research outputs
> 
> Jangan menampilkan hasil kuantitatif yang belum tersedia.
> 
> ## 4. Desain visual
> 
> Gunakan gaya visual **minimalist scientific diagram** seperti figure metodologi dalam jurnal internasional bidang marine science, fisheries science, remote sensing, dan ecological modelling.
> 
> Ketentuan desain:
> 
> - Orientasi landscape.
> - Background putih bersih.
> - Palet warna terbatas: navy blue, muted teal, light blue-grey, dan abu-abu netral.
> - Gunakan warna secara konsisten untuk membedakan kelompok tahapan.
> - Bentuk kotak sederhana dengan sudut sedikit membulat.
> - Garis penghubung tipis, rapi, konsisten, dan memiliki arah panah yang jelas.
> - Gunakan font sans-serif profesional seperti Arial, Helvetica, atau Inter.
> - Gunakan hierarki tipografi yang jelas antara judul tahap dan subproses.
> - Hindari ikon dekoratif, ilustrasi kartun, efek 3D, gradient berlebihan, bayangan tebal, dan ornamen yang tidak memiliki fungsi ilmiah.
> - Hindari teks terlalu kecil.
> - Hindari paragraf panjang di dalam kotak.
> - Pastikan setiap label terbaca ketika gambar diperkecil ke ukuran kolom jurnal.
> 
> ## 5. Komposisi dan hierarki
> 
> Gunakan alur utama horizontal dari kiri ke kanan.
> 
> Kelompokkan tujuh tahapan dalam komposisi yang seimbang. Pada tahap modelling, tampilkan MaxEnt, RF, dan GLM sebagai tiga cabang paralel yang kemudian bertemu kembali pada tahap validasi dan ensemble.
> 
> Gunakan percabangan hanya ketika terdapat proses paralel yang memang didukung metodologi.
> 
> Pastikan:
> - Tidak ada garis saling bertumpuk.
> - Tidak ada panah yang membingungkan.
> - Tidak ada kotak yang terlalu padat.
> - Jarak antarelemen konsisten.
> - Alur penelitian dapat dipahami dalam waktu singkat.
> - Semua tahap memiliki hubungan metodologis yang logis.
> 
> ## 6. Standar publikasi ilmiah
> 
> Rancang gambar dengan standar figure jurnal internasional:
> 
> - Resolusi raster minimal 300 dpi.
> - Utamakan format vektor.
> - Teks dan garis tetap tajam saat diperbesar.
> - Gunakan ukuran kanvas yang proporsional untuk layout manuskrip landscape.
> - Pastikan gambar tetap terbaca dalam ukuran satu halaman maupun ketika disesuaikan ke lebar kolom jurnal.
> - Tidak menggunakan watermark.
> - Tidak memasukkan logo atau identitas institusi yang tidak diperlukan.
> - Tidak menggunakan judul besar yang menghabiskan ruang gambar.
> 
> ## 7. Output yang wajib dihasilkan
> 
> Buat dan simpan:
> 
> 1. `SEACAST_Methodology_Flowchart.svg` — format vektor utama yang dapat diedit.
> 2. `SEACAST_Methodology_Flowchart.pdf` — format vektor untuk publikasi.
> 3. `SEACAST_Methodology_Flowchart.png` — resolusi tinggi minimal 300 dpi.
> 4. `SEACAST_Methodology_Flowchart.tif` — TIFF 300 dpi jika didukung.
> 
> Sertakan juga:
> - Source code atau file desain yang dapat diedit.
> - Preview hasil akhir.
> - Pemeriksaan akhir keterbacaan label, konsistensi panah, dan ketepatan alur.
> 
> ## 8. Instruksi kritis
> 
> Jangan membuat flowchart menjadi infografis promosi, poster, dashboard, atau presentasi PowerPoint.
> 
> Jangan memaksakan seluruh detail proyek masuk ke dalam satu gambar.
> 
> Jangan mengubah metodologi asli hanya demi membuat diagram terlihat lebih menarik.
> 
> Jika terdapat tahapan yang belum jelas atau tidak didukung bahan proyek, jangan mengasumsikannya. Tandai untuk dikonfirmasi atau hilangkan dari diagram utama.
> 
> **Prinsip desain akhir:**
> 
> "Less visual clutter, more scientific clarity."
> 
> Hasil akhir harus terlihat seperti **Figure 1. Conceptual framework and methodological workflow of the SEACAST approach** dalam manuskrip jurnal internasional bereputasi.

### Tanggal: `2026-11-10` (23 Prompt)

#### Prompt #184 — `2026-11-10 01:14:00 WIB` (Step `15308`, Baris Log `15309`)

![Bukti Screenshot Prompt #184](prompt_screenshots/prompt_184.png)

> selesai sudah

#### Prompt #185 — `2026-11-10 02:00:52 WIB` (Step `15310`, Baris Log `15311`)

![Bukti Screenshot Prompt #185](prompt_screenshots/prompt_185.png)

> oke sekarnag kita lihat perkembangan proyek kita sudah sampai mana?

#### Prompt #186 — `2026-11-10 02:36:51 WIB` (Step `15313`, Baris Log `15314`)

![Bukti Screenshot Prompt #186](prompt_screenshots/prompt_186.png)

> untuk pengembangan sistem, website, lalu model serta cron job gee gimana? gua masih ngawang deadline gua 18 november 2026

#### Prompt #187 — `2026-11-10 07:57:11 WIB` (Step `15364`, Baris Log `15365`)

![Bukti Screenshot Prompt #187](prompt_screenshots/prompt_187.png)

> model nya aja masih pakai data prigi, website nya masih kaku dan minim fitur serta statis, pipeline gee nya masih belum berjalan sempurna yakan, sampai sekarang kan kita hanya punya dua data ppn prigi dan pps cilacap gimana ini? gimana? /grill-me /brainstorming

#### Prompt #188 — `2026-11-10 08:21:15 WIB` (Step `15469`, Baris Log `15470`)

![Bukti Screenshot Prompt #188](prompt_screenshots/prompt_188.png)

> iya saya cocok dengan pendekatan 1, tapi apa yakk ini tuh gimana? saya malah burnout ini

#### Prompt #189 — `2026-11-10 08:23:09 WIB` (Step `15475`, Baris Log `15476`)

![Bukti Screenshot Prompt #189](prompt_screenshots/prompt_189.png)

> iya tau terus integrasi data bmkg pun gimana? masih belum adaan kan

#### Prompt #190 — `2026-11-10 08:27:54 WIB` (Step `15483`, Baris Log `15484`)

![Bukti Screenshot Prompt #190](prompt_screenshots/prompt_190.png)

> https://maritim.bmkg.go.id/marine2026-data/

#### Prompt #191 — `2026-11-10 08:38:38 WIB` (Step `15539`, Baris Log `15540`)

![Bukti Screenshot Prompt #191](prompt_screenshots/prompt_191.png)

> ini akan otomatis berganti setiap harinya?

#### Prompt #192 — `2026-11-10 08:40:28 WIB` (Step `15541`, Baris Log `15542`)

![Bukti Screenshot Prompt #192](prompt_screenshots/prompt_192.png)

> iyahh, berarti ini catet dulu aja catet, sekarang gua mau lu buat test keputusan model itu gimana jadinya?

#### Prompt #193 — `2026-11-10 08:44:35 WIB` (Step `15570`, Baris Log `15571`)

![Bukti Screenshot Prompt #193](prompt_screenshots/prompt_193.png)

> nah model yang sebelumnya kan masih pakai data di tanggal 3/11/2026 bukan yang terbaru bukan

#### Prompt #194 — `2026-11-10 08:48:58 WIB` (Step `15596`, Baris Log `15597`)

![Bukti Screenshot Prompt #194](prompt_screenshots/prompt_194.png)

> jadinya gimana? solusi untuk saat ini? kita harus apa dan bagaimana?

#### Prompt #195 — `2026-11-10 08:50:00 WIB` (Step `15598`, Baris Log `15599`)

![Bukti Screenshot Prompt #195](prompt_screenshots/prompt_195.png)

> jangan inferensi gak sih, langsung aja ambil data aslinya aja, jangan pake data dummy pokoknya di proyek ini jangan pake data dummy

#### Prompt #196 — `2026-11-10 08:52:55 WIB` (Step `15613`, Baris Log `15614`)

![Bukti Screenshot Prompt #196](prompt_screenshots/prompt_196.png)

> nah berarti buat sekarang agar dapat data spasial terbaru di gee gimana? kan kita butuh data harian mereka buat bisa kembangin lebih lanjut bukan?

#### Prompt #197 — `2026-11-10 09:00:37 WIB` (Step `15629`, Baris Log `15630`)

![Bukti Screenshot Prompt #197](prompt_screenshots/prompt_197.png)

> @[Quote] kan ini perlu di setting ulang ya, mulai dari tanggal bulan dan tahun nya gimana jadi enggak asal? tolong lah rasional dikit

#### Prompt #198 — `2026-11-10 09:03:31 WIB` (Step `15637`, Baris Log `15638`)

![Bukti Screenshot Prompt #198](prompt_screenshots/prompt_198.png)

> nah saya mau kan ini semua udah tau data nya apa aja? nah itu semua saya harap bisa berjalan otomatis, lalu bisa juga berjalan secara maksimal, setelah itu saya harap juga bisa realtime dan tidak dummy data nya

#### Prompt #199 — `2026-11-10 09:07:03 WIB` (Step `15645`, Baris Log `15646`)

![Bukti Screenshot Prompt #199](prompt_screenshots/prompt_199.png)

> untuk model juga gimana? itukan data dimana kita otomatis di jalankan di colab untuk pengolahan data awal, lalu menghasilkan joblib, nah joblib ini kan mesti otomatis bukan? apakah benar benar bisa dikembangkan atau bisa berjalan sendiri joblib ini? saya masih kurang meyakini akan hal ini

#### Prompt #200 — `2026-11-10 09:58:19 WIB` (Step `15647`, Baris Log `15648`)

![Bukti Screenshot Prompt #200](prompt_screenshots/prompt_200.png)

> apakah untuk persiapan deploy ini saya kasih informasi dulu kalo saya pakai layanan vps dari provider hostinger untuk website ini, nanti kita pakai cloudpanel untuk deploy, lalu untuk pengaturan lain nya pun kayaknya pakai layanan ini jga

#### Prompt #201 — `2026-11-10 10:01:25 WIB` (Step `15649`, Baris Log `15650`)

![Bukti Screenshot Prompt #201](prompt_screenshots/prompt_201.png)

> ini di catat dulu aja informasi nya semua untuk di siapkan

#### Prompt #202 — `2026-11-10 10:06:03 WIB` (Step `15661`, Baris Log `15662`)

![Bukti Screenshot Prompt #202](prompt_screenshots/prompt_202.png)

> nah sekarang rencana pengembangan selanjutnya lebih detail /writing-skills

#### Prompt #203 — `2026-11-10 10:08:18 WIB` (Step `15671`, Baris Log `15672`)

![Bukti Screenshot Prompt #203](prompt_screenshots/prompt_203.png)

> buatkan to do list sekarang

#### Prompt #204 — `2026-11-10 10:09:27 WIB` (Step `15675`, Baris Log `15676`)

![Bukti Screenshot Prompt #204](prompt_screenshots/prompt_204.png)

> kerjakan dari task 1.1

#### Prompt #205 — `2026-11-10 10:49:12 WIB` (Step `16211`, Baris Log `16212`)

![Bukti Screenshot Prompt #205](prompt_screenshots/prompt_205.png)

> nyalakan server

#### Prompt #206 — `2026-11-10 11:42:36 WIB` (Step `16229`, Baris Log `16230`) | **Lampiran:** `media_1794285739057_1e7b420b.jpg`

![Bukti Screenshot Prompt #206](prompt_screenshots/prompt_206.png)

> ini malah begini kocak enggak keliatan peta nya?

**Lampiran Screenshot Pengguna (`media_1794285739057_1e7b420b.jpg`):**

![Lampiran Prompt #206 - media_1794285739057_1e7b420b.jpg](prompt_screenshots/attachments/media_1794285739057_1e7b420b.jpg)

### Tanggal: `2026-11-11` (1 Prompt)

#### Prompt #207 — `2026-11-11 16:11:05 WIB` (Step `16370`, Baris Log `16371`)

![Bukti Screenshot Prompt #207](prompt_screenshots/prompt_207.png)

> tolong nyalakan semua server

### Tanggal: `2026-11-13` (11 Prompt)

#### Prompt #208 — `2026-11-13 13:36:30 WIB` (Step `16441`, Baris Log `16442`)

![Bukti Screenshot Prompt #208](prompt_screenshots/prompt_208.png)

> tolong audit dan update ulang semua rangkaian kerja kita

#### Prompt #209 — `2026-11-13 15:29:21 WIB` (Step `16516`, Baris Log `16517`)

![Bukti Screenshot Prompt #209](prompt_screenshots/prompt_209.png)

> tolong cek http://127.0.0.1:8000/ ini kenapa begini yakkk??

#### Prompt #210 — `2026-11-13 16:44:19 WIB` (Step `16543`, Baris Log `16544`)

![Bukti Screenshot Prompt #210](prompt_screenshots/prompt_210.png)

> https://eogdata.mines.edu/wwwdata/viirs_products/vbd/v23/idn/index.json
> 
> download ini secara keseluruhan

#### Prompt #211 — `2026-11-13 16:45:27 WIB` (Step `16558`, Baris Log `16559`)

![Bukti Screenshot Prompt #211](prompt_screenshots/prompt_211.png)

> simpan di data/eog/vbd/

#### Prompt #212 — `2026-11-13 16:47:34 WIB` (Step `16566`, Baris Log `16567`)

![Bukti Screenshot Prompt #212](prompt_screenshots/prompt_212.png)

> saya mau kamu downloadin lah bisa gak?

#### Prompt #213 — `2026-11-13 16:49:59 WIB` (Step `16572`, Baris Log `16573`)

![Bukti Screenshot Prompt #213](prompt_screenshots/prompt_213.png)

> akun
> email: mhammadhabibi0@gmail.com
> pass: Habibi0712_

#### Prompt #214 — `2026-11-13 16:50:48 WIB` (Step `16584`, Baris Log `16585`)

![Bukti Screenshot Prompt #214](prompt_screenshots/prompt_214.png)

> download perbulan ya dari tahun 2015 - 2026 akhir

#### Prompt #215 — `2026-11-13 16:54:54 WIB` (Step `16616`, Baris Log `16617`)

![Bukti Screenshot Prompt #215](prompt_screenshots/prompt_215.png)

> berikan update perdata yang telah di unduh

#### Prompt #216 — `2026-11-13 17:10:24 WIB` (Step `16626`, Baris Log `16627`)

![Bukti Screenshot Prompt #216](prompt_screenshots/prompt_216.png)

> update data terbaru

#### Prompt #217 — `2026-11-13 17:23:52 WIB` (Step `16638`, Baris Log `16639`)

![Bukti Screenshot Prompt #217](prompt_screenshots/prompt_217.png)

> update terbaru

#### Prompt #218 — `2026-11-13 17:32:32 WIB` (Step `16646`, Baris Log `16647`)

![Bukti Screenshot Prompt #218](prompt_screenshots/prompt_218.png)

> update terbaru

### Tanggal: `2026-11-14` (15 Prompt)

#### Prompt #219 — `2026-11-14 13:07:19 WIB` (Step `16662`, Baris Log `16663`)

![Bukti Screenshot Prompt #219](prompt_screenshots/prompt_219.png)

> Pipeline pemodelan sudah selesai dijalankan dan di-commit pada 381a253.
> 
> Hasil utama:
> - EOG lengkap: 132 bulan × 8.129 sel = 1.073.028 baris tanpa duplikasi.
> - GEE, EOG, dan statistik Prigi berhasil digabung.
> - Training memakai 2015–2024; tahun 2025 menjadi holdout.
> - GAM + Random Forest selesai untuk seluruh TCT.
> - MaxEnt dilewati karena belum ada koordinat occurrence per spesies.
> - Parquet prediksi, tiga model, dan GeoJSON 2025 berhasil dibuat.
> - Seluruh 12 pengujian lulus.
> Komoditas	RMSE model	Baseline musiman	R²	Keputusan
> Tuna Sirip Kuning	23,433	22,112	−0,405	Ditolak
> Cakalang	26,926	22,384	−0,634	Ditolak
> Tongkol Krai	13,887	14,015	0,299	Kandidat temporal
> 
> 
> Artinya, hasil ini belum layak dijadikan prediksi lokasi ikan operasional pada web. Tongkol Krai menunjukkan sinyal temporal, tetapi peta spasialnya tetap berstatus proxy karena tidak ada koordinat tangkapan.
> 
> Artefak utama:
> - [Notebook terbaru](C:/Users/ThinkPad/.gemini/antigravity/scratch/prigi-pelagis/notebooks/SEACAST_TCT_HYBRID_MODELING_2015_2025.ipynb)
> - [Laporan gate ilmiah](C:/Users/ThinkPad/.gemini/antigravity/scratch/prigi-pelagis/outputs/tct_hybrid_2015_2025/reports/TCT_SCIENTIFIC_GATE_2025.md)
> - [Manifest eksekusi](C:/Users/ThinkPad/.gemini/antigravity/scratch/prigi-pelagis/outputs/tct_hybrid_2015_2025/reports/run_manifest.json)
> - [Prediksi lengkap](C:/Users/ThinkPad/.gemini/antigravity/scratch/prigi-pelagis/outputs/tct_hybrid_2015_2025/predictions/SEACAST_TCT_HSI_2015_2025.parquet)
> - [GeoJSON 2025](C:/Users/ThinkPad/.gemini/antigravity/scratch/prigi-pelagis/outputs/tct_hybrid_2015_2025/geojson/SEACAST_TCT_ZONES_2025.geojson)
> Tahap berikutnya adalah menormalisasi data PPS Cilacap bersama PPN Prigi, memasukkan alat tangkap dan jumlah trip, lalu menguji ulang hubungan temporal. Untuk validasi peta fishery ground, tetap dibutuhkan data tangkapan yang memiliki koordinat.
> 
>   Edited 5 files+156-1View changesUndoView changes
> 
> .gitignore.gitignore+7-0
> 
> scripts/build_tct_hybrid_notebook.pyscripts/build_tct_hybrid_notebook.py+1-1
> 
> scripts/evaluate_tct_scientific_gate.pyscripts/evaluate_tct_scientific_gate.py+106-0
> 
> Show 2 more files
> 
> 
> 
>     
> 1:00 PM
> 
> 
> 
> 
> 
> 
> 
> 
> Model changed from GPT-5.6 Sol to GPT-5.6 Luna.  
> 
> 
> 
> 1 annotation
> 
> 
> ini kenapa begini nyakk?? gua kok gak habis pikir sama ini yakk
> 
> 
> 
> 
> 
> 
> 
> 1:06 PM
> 
> 
> 
> 
> 
> 
> Worked for 9s
> 
> 
> 
> 
> 
> Karena model saat ini diuji secara ketat terhadap data 2025, dan hasilnya menunjukkan bahwa prediksi GAM + Random Forest belum cukup baik untuk Tuna Sirip Kuning dan Cakalang.
> 
> Ditolak di sini bukan berarti ikannya tidak ada atau komoditasnya gagal. Artinya:
> - Model lebih buruk daripada baseline sederhana.
> - Data latih hanya berupa statistik bulanan pelabuhan, sekitar 120 bulan.
> - Tidak ada koordinat lokasi tangkapan per spesies.
> - Rata-rata lingkungan yang dipakai terlalu umum untuk menjelaskan lokasi ikan secara spasial.
> - EOG hanya menunjukkan aktivitas kapal, bukan kapal menangkap spesies apa.
> - Pola 2025 bisa berbeda dari 2015–2024.
> Contohnya:
> - Tuna Sirip Kuning: RMSE model 23,433, baseline 22,112 → model lebih buruk.
> - Cakalang: RMSE model 26,926, baseline 22,384 → model cukup jauh lebih buruk.
> - Tongkol Krai: hanya sedikit lebih baik dari baseline, 13,887 dibanding 14,015. Jadi status “kandidat” masih lemah, belum bisa dianggap berhasil. :codex-annotation{index="1" id="9e8d260f-e8d2-4d5a-9da6-cc466b063a85}
> Masalah utamanya bukan algoritmanya saja, tetapi bentuk datanya belum cocok untuk membuat peta lokasi ikan. Kita sedang mencoba menjelaskan CPUE bulanan pelabuhan lalu menyebarkannya ke 8.129 sel laut. Itu bisa menghasilkan peta indikasi, tetapi belum cukup kuat sebagai fishery ground aktual.
> 
> Langkah perbaikannya:
> 1. Gabungkan data PPN Prigi dan PPS Cilacap.
> 2. Pecah data berdasarkan bulan, spesies, alat tangkap, ukuran GT, pelabuhan, jumlah kapal, dan jumlah trip.
> 3. Latih ulang model menggunakan data panel tersebut.
> 4. Tetap gunakan 2025 sebagai validasi akhir.
> 5. Pisahkan output menjadi:
>    - HSI lingkungan,
>    - fishery activity proxy dari EOG,
>    - fishery ground tervalidasi jika koordinat tangkapan tersedia.
> 6. Jangan masukkan hasil ini ke web sebagai lokasi ikan operasional sebelum validasinya membaik.
> Jadi hasil ini justru berguna: model berhasil menunjukkan bahwa data agregat pelabuhan belum cukup untuk mendukung klaim spasial yang kuat.

#### Prompt #220 — `2026-11-14 13:11:10 WIB` (Step `16677`, Baris Log `16678`)

![Bukti Screenshot Prompt #220](prompt_screenshots/prompt_220.png)

> minta chatgpt melakukan perbaikan buat prompt nya

#### Prompt #221 — `2026-11-14 13:43:48 WIB` (Step `16679`, Baris Log `16680`)

![Bukti Screenshot Prompt #221](prompt_screenshots/prompt_221.png)

> Sudah selesai dan sudah di-commit.
> 
> Perubahan utama:
> - Spatial smearing seluruh 8.129 sel dihapus. Model memakai radius operasional 60 NM dari PPN Prigi dan PPS Cilacap, masing-masing 169 sel.
> - Panel gabungan:
>   - PPN Prigi: 132 bulan, 2015–2025
>   - PPS Cilacap: 120 bulan, 2016–2025
> - Ditambahkan:
>   - Anomali SST, Chl-a, dan upwelling
>   - Lag-1 bulan
>   - Upwelling Contrast Index
>   - EOG density lokal
> - Target diubah menjadi residual terhadap baseline musiman per pelabuhan. Koreksi tidak dianggap otomatis lebih baik; shrinkage dipilih berdasarkan validasi time-series.
> - Layer dipisahkan menjadi HSI lingkungan, aktivitas EOG, dan prediksi temporal pelabuhan.
> - MaxEnt tetap dilewati karena belum ada koordinat tangkapan spesifik.
> Hasil holdout 2025:
> Komoditas	RMSE Model	Baseline Musiman	R²	Status
> Tuna Sirip Kuning	261,686	305,571	-0,168	Ditolak
> Cakalang	138,670	178,801	0,486	Kandidat temporal
> Tongkol Krai	12,420	13,481	0,093	Kandidat temporal
> 
> 
> Status web tetap HOLD_FOR_SCIENTIFIC_REVIEW; peta masih berstatus proxy, bukan lokasi ikan terkonfirmasi.

#### Prompt #222 — `2026-11-14 13:47:44 WIB` (Step `16693`, Baris Log `16694`)

![Bukti Screenshot Prompt #222](prompt_screenshots/prompt_222.png)

> gimana jadinya ini? kan luaran/output yang dihasilkan itu perlu untuk di tampilkan di webgis nanti, ini saya masih bingung banget

#### Prompt #223 — `2026-11-14 13:50:11 WIB` (Step `16701`, Baris Log `16702`)

![Bukti Screenshot Prompt #223](prompt_screenshots/prompt_223.png)

> ehh tapi saya mau benerin dulu ini semuanya, saya mau cek dulu kesiapan model nya, dari data yang ada itu r2 nya berapa persen yang untuk masing masing komoditas?

#### Prompt #224 — `2026-11-14 13:51:53 WIB` (Step `16711`, Baris Log `16712`)

![Bukti Screenshot Prompt #224](prompt_screenshots/prompt_224.png)

> saya sih maunya semua model ada di angka > 50%

#### Prompt #225 — `2026-11-14 13:56:13 WIB` (Step `16745`, Baris Log `16746`)

![Bukti Screenshot Prompt #225](prompt_screenshots/prompt_225.png)

> buatin prompt baru buat codex

#### Prompt #226 — `2026-11-14 13:58:44 WIB` (Step `16747`, Baris Log `16748`)

![Bukti Screenshot Prompt #226](prompt_screenshots/prompt_226.png)

> ini sedikit referensi yang bisa di pake

#### Prompt #227 — `2026-11-14 14:06:40 WIB` (Step `16749`, Baris Log `16750`)

![Bukti Screenshot Prompt #227](prompt_screenshots/prompt_227.png)

> *(Mengirim lampiran gambar/dokumen tanpa teks tambahan)*

#### Prompt #228 — `2026-11-14 14:21:04 WIB` (Step `16908`, Baris Log `16909`)

![Bukti Screenshot Prompt #228](prompt_screenshots/prompt_228.png)

> Refactoring selesai dan sudah di-commit pada c3513ce.
> 
> Perubahan:
> - Log-residual modeling dengan log1p/`expm1`
> - Fitur angin, wind stress, Ekman
> - effort_trips_log, sin_month, cos_month
> - Ensemble GAM + Random Forest + Gradient Boosting
> - Hyperparameter dibatasi untuk mengurangi overfitting
> - Evaluasi R² riil dan R² log
> - Scientific gate diperbarui dengan target R² > 0,50
> Hasil holdout 2025 — 24 titik:
> Komoditas	RMSE	R² riil	R² log	Status target
> Tuna Sirip Kuning	264,848	-0,197	-0,750	Tidak tercapai
> Cakalang	179,027	0,144	-1,839	Tidak tercapai
> Tongkol Krai	13,401	-0,055	-1,197	Tidak tercapai
> 
> 
> Jadi target R² > 0,50 belum tercapai. Saya tidak memaksakan hasil dengan leakage terhadap data holdout. Ditemukan pula anomali 2025: wind_speed mencapai sekitar 49,6 m/s, sedangkan rentang data training hanya 2,3–7,6 m/s. Ini perlu ditangani pada iterasi berikutnya.
> 
> Verifikasi: 17/17 test lulus.
> 
> File utama:
> - [Notebook terbaru](C:/Users/ThinkPad/.gemini/antigravity/scratch/prigi-pelagis/notebooks/SEACAST_TCT_HYBRID_MODELING_2015_2025.ipynb)
> - [Feature engineering](C:/Users/ThinkPad/.gemini/antigravity/scratch/prigi-pelagis/scripts/tct_local_modeling.py)
> - [Laporan metrik](C:/Users/ThinkPad/.gemini/antigravity/scratch/prigi-pelagis/outputs/tct_hybrid_2015_2025/reports/tct_hybrid_model_validation_2015_2025.csv)
> - [Scientific gate](C:/Users/ThinkPad/.gemini/antigravity/scratch/prigi-pelagis/outputs/tct_hybrid_2015_2025/reports/TCT_SCIENTIFIC_GATE_2025.md)
> Catatan: terdapat file untracked lain di repositori yang tidak saya ubah atau masukkan ke commit.

#### Prompt #229 — `2026-11-14 14:54:05 WIB` (Step `16960`, Baris Log `16961`)

![Bukti Screenshot Prompt #229](prompt_screenshots/prompt_229.png)

> Perubahan utama:
> - QC fisik angin:
>   - wind_speed: 0–15 m/s
>   - wind_stress: 0–0,30
>   - ekman_upwelling: −0,002–0,002
> - Menambahkan fitur armada, suitability fisiologis, lag, anomali, harmonik, dan EOG lokal.
> - GAM dipersempit menjadi 3 fitur oseanografi utama dengan regularisasi.
> - Shrinkage 0.0 ditambahkan agar model dapat kembali ke baseline.
> - Validasi 31 titik occurrence dijalankan: hanya 3/31 yang masuk cakupan radius 60 NM.
> - MaxEnt tetap dipisahkan dan belum dimasukkan ke ensemble karena validasi spatial-block belum dilakukan. :codex-annotation{index="1" id="49363e7a-6d42-4416-8b34-30c605f1a2ff}
> Hasil holdout 2025:
> Komoditas	R² riil	R² log	Status
> Tuna Sirip Kuning	-0,282	0,089	Reject
> Cakalang	0,146	0,509	Reject karena tidak mengalahkan baseline musiman
> Tongkol Krai	-0,077	-1,212	Reject
> 
> 
> Seluruh 20 unit test lulus.
> 
> Artefak utama:
> - [Notebook pemodelan](C:/Users/ThinkPad/.gemini/antigravity/scratch/prigi-pelagis/notebooks/SEACAST_TCT_HYBRID_MODELING_2015_2025.ipynb)
> - [Metrik validasi](C:/Users/ThinkPad/.gemini/antigravity/scratch/prigi-pelagis/outputs/tct_hybrid_2015_2025/reports/tct_hybrid_model_validation_2015_2025.csv)
> - [Manifest run](C:/Users/ThinkPad/.gemini/antigravity/scratch/prigi-pelagis/outputs/tct_hybrid_2015_2025/reports/run_manifest.json)
> - [Audit occurrence](C:/Users/ThinkPad/.gemini/antigravity/scratch/prigi-pelagis/outputs/tct_hybrid_2015_2025/reports/tct_occurrence_hsi_matches.csv)
> Catatan: data/modeling/ dan scripts/build_tct_occurrences.py masih untracked dan sengaja tidak dimasukkan ke commit.

#### Prompt #230 — `2026-11-14 18:13:43 WIB` (Step `16973`, Baris Log `16973`)

![Bukti Screenshot Prompt #230](prompt_screenshots/prompt_230.png)

> /C:/Users/ThinkPad/.gemini/antigravity/scratch/prigi-pelagis/docs/superpowers/plans/2026-11-14-seacast-two-output-architecture.md cek

#### Prompt #231 — `2026-11-14 18:17:01 WIB` (Step `17027`, Baris Log `17027`)

![Bukti Screenshot Prompt #231](prompt_screenshots/prompt_231.png)

> minta codex benerin

#### Prompt #232 — `2026-11-14 18:20:45 WIB` (Step `17029`, Baris Log `17029`)

![Bukti Screenshot Prompt #232](prompt_screenshots/prompt_232.png)

> sudah di perbaiki tolong cek

#### Prompt #233 — `2026-11-14 19:37:21 WIB` (Step `17036`, Baris Log `17036`)

![Bukti Screenshot Prompt #233](prompt_screenshots/prompt_233.png)

> Task 1–7 selesai dan sudah di-commit.
> 
> Commit terbaru: f8f6710 docs: align SEACAST two-output release status
> 
> Hasil akhir:
> - Python tests: 30/30 lulus.
> - PHPUnit: 199/199 lulus, 3.485 assertions.
> - Notebook builder dan runner berhasil.
> - Full-grid occurrence: 31/31.
> - Operational 60 NM: 3/31, sehingga status tetap PARTIAL_SPATIAL_VALIDATION.
> - Scientific gate: HOLD_FOR_SCIENTIFIC_REVIEW.
> - MaxEnt tetap tidak aktif di ensemble produksi.
> - Trip Planner hanya memakai TEMPORAL_CPUE_CALIBRATED jika faktor koreksi numerik benar-benar tersedia dan diterapkan; saat ini tetap FORMULA_SCENARIO.
> File untracked data/modeling/, occurrence builder, serta plan/spec tetap dipertahankan dan tidak ikut di-commit.

### Tanggal: `2026-11-15` (14 Prompt)

#### Prompt #234 — `2026-11-15 01:11:37 WIB` (Step `17078`, Baris Log `17078`)

![Bukti Screenshot Prompt #234](prompt_screenshots/prompt_234.png)

> Ya, sudah disesuaikan secara arsitektur dan nomenklatur TCT. Namun secara ilmiah, hasilnya belum lolos untuk klaim operasional.
> Luaran pemodelan
> 1. Spatial HSI/DOM
>    - Prediksi kesesuaian habitat untuk:
>      - Tuna Sirip Kuning
>      - Cakalang
>      - Tongkol Krai
>    - Menghasilkan klasifikasi:
>      - FISHERY_GROUND_PROXY
>      - FEEDING_POTENTIAL_PROXY
>      - NURSERY_POTENTIAL_PROXY
>      - GENERAL_OCEANIC
>    - Berbasis grid lokal Prigi–Cilacap radius 60 NM.
>    - Output utama:
>      - [HSI Parquet](C:\\Users\\ThinkPad.gemini\\antigravity\\scratch\\prigi-pelagis\\outputs\\tct_hybrid_2015_2025\\predictions\\SEACAST_TCT_HSI_2015_2025.parquet)
>      - [Zona HSI GeoJSON](C:\\Users\\ThinkPad.gemini\\antigravity\\scratch\\prigi-pelagis\\outputs\\tct_hybrid_2015_2025\\geojson\\SEACAST_TCT_ZONES_2025.geojson)
> 2. Model temporal CPUE
>    - Menggunakan kombinasi GAM/RF/GBR dengan residual log-scale, anomali, lag, angin, Ekman, EOG, effort, dan kapasitas armada.
>    - Model tersimpan:
>      - [Tuna Sirip Kuning](C:\\Users\\ThinkPad.gemini\\antigravity\\scratch\\prigi-pelagis\\outputs\\tct_hybrid_2015_2025\\models\\tuna_sirip_kuning_gam_rf_2015_2025.joblib)
>      - [Cakalang](C:\\Users\\ThinkPad.gemini\\antigravity\\scratch\\prigi-pelagis\\outputs\\tct_hybrid_2015_2025\\models\\cakalang_gam_rf_2015_2025.joblib)
>      - [Tongkol Krai](C:\\Users\\ThinkPad.gemini\\antigravity\\scratch\\prigi-pelagis\\outputs\\tct_hybrid_2015_2025\\models\\tongkol_krai_gam_rf_2015_2025.joblib)
> Hasil holdout 2025
> Komoditas	R² riil	R² log	Keputusan
> Tuna Sirip Kuning	-0,282	0,089	Ditolak
> Cakalang	0,146	0,509	Baseline dipertahankan
> Tongkol Krai	-0,077	-1,212	Baseline dipertahankan
> 
> 
> R² log Cakalang memang 0,509, tetapi RMSE-nya tidak mengalahkan baseline musiman. Jadi belum boleh dianggap model produksi.
> Kesimpulan
> Yang sudah sesuai:
> - Komoditas hanya TCT; albakor sudah tidak digunakan.
> - Output sudah dipisah menjadi HSI spasial dan Trip Planner.
> - MaxEnt tidak dipaksakan masuk ensemble karena belum ada data koordinat tangkapan operasional.
> - Trip Planner sudah menerima cell_id, biaya, GT, cuaca, dan estimasi tangkapan.
> - HSI dan zona sudah bisa ditampilkan di WebGIS.
> Yang belum selesai secara ilmiah:
> - Validasi full-grid: 31/31.
> - Validasi zona operasional 60 NM: hanya 3/31 atau 9,68%.
> - Scientific gate masih HOLD_FOR_SCIENTIFIC_REVIEW.
> - HSI masih berstatus proxy, bukan lokasi ikan terverifikasi.
> - Trip Planner saat ini masih memakai FORMULA_SCENARIO, bukan CPUE temporal terkalibrasi.
> 
> 
> ini kenapa sihh gua tuh bingung nya pake banget dahh yaampun gak selesai selesai pengen cepet deploy lohh

#### Prompt #235 — `2026-11-15 01:14:58 WIB` (Step `17083`, Baris Log `17083`)

![Bukti Screenshot Prompt #235](prompt_screenshots/prompt_235.png)

> nah ini sebenernya gimana? gua masih belum tau apa apa? apakah model yang cpue ini masih terus di lanjutkan buat? apa gimana? gua gak paham kan fokus kita pun enggak kesitu yakk

#### Prompt #236 — `2026-11-15 01:18:26 WIB` (Step `17085`, Baris Log `17085`)

![Bukti Screenshot Prompt #236](prompt_screenshots/prompt_236.png)

> nah pertanyaan nya untuk model hsi dan model trip planner itu udah bener bener siap belum?? aku enggak mau angka nya juga berantakan dan kesesuaian dengan revisi yang sebelumnya pun gimana apakah sudah di selesaikan semuanya secara keseluruhan?

#### Prompt #237 — `2026-11-15 04:22:06 WIB` (Step `17218`, Baris Log `17218`)

![Bukti Screenshot Prompt #237](prompt_screenshots/prompt_237.png)

> @[Quote] iyah rapihkan

#### Prompt #238 — `2026-11-15 13:04:45 WIB` (Step `17314`, Baris Log `17314`)

![Bukti Screenshot Prompt #238](prompt_screenshots/prompt_238.png)

> nyalakan semua server

#### Prompt #239 — `2026-11-15 13:26:25 WIB` (Step `17337`, Baris Log `17337`)

![Bukti Screenshot Prompt #239](prompt_screenshots/prompt_239.png)

> nih sebenernya kita tuh kekurangan bagian apa sih? gua pengen sebenernya secara deskripsi pun masih ada yang bingung dan gak sesuai aja gitu? gua ngerasa masih belum bener semua mua nya, enggak terstruktur, dan enggak terlaporkan dengan baik, nih sebenernya di vscode ini gua ada dua agent yang gua pake antigravity dan codex gua pengen kita memaksimalkan keduanya gua ngerasa ini proyek enggak kelar kelar soalnya

#### Prompt #240 — `2026-11-15 13:30:27 WIB` (Step `17354`, Baris Log `17354`)

![Bukti Screenshot Prompt #240](prompt_screenshots/prompt_240.png)

> mari kita eksekusi buat di antigravity dan di codex

#### Prompt #241 — `2026-11-15 13:38:23 WIB` (Step `17420`, Baris Log `17420`)

![Bukti Screenshot Prompt #241](prompt_screenshots/prompt_241.png)

> buatkan prompt untuk codex

#### Prompt #242 — `2026-11-15 14:08:07 WIB` (Step `17426`, Baris Log `17426`)

![Bukti Screenshot Prompt #242](prompt_screenshots/prompt_242.png)

> Selesai. Perubahan utama:
> - Pipeline Python kini menulis ingestion_manifest.json dengan provenance, cakupan tanggal, status fallback, timestamp, dan masa berlaku.
> - Laravel hanya menganggap ingest valid jika manifest tersedia, berstatus valid, dan belum kedaluwarsa.
> - Status monitoring kini jujur: UNVERIFIED, DEGRADED, atau OPERATIONAL.
> - Trip Planner tidak dapat mengaktifkan TEMPORAL_CPUE_CALIBRATED saat scientific gate masih HOLD_FOR_SCIENTIFIC_REVIEW.
> - Kontrak telemetry lama dan literal fallback BMKG tetap dipertahankan.
> - Test manifest, provenance, gate temporal, dan SSOT sudah ditambahkan.
> Verifikasi:
> - PHP lint: seluruh file diubah — lulus.
> - Laravel PHPUnit: 204/204 lulus.
> - Python unittest: 32/32 lulus.
> - git diff --check: lulus.
> - Manifest storage dikembalikan ke kondisi awal: belum ada manifest, sehingga API tetap DATABASE_SNAPSHOT_SOURCE_UNVERIFIED.
> Catatan: threshold 0.70 saat ini dikunci melalui SSOT model, karena halaman Blade terkait tidak menampilkannya dan file Blade berada di luar area perubahan Codex. Perubahan Blade tidak dilakukan.

#### Prompt #243 — `2026-11-15 14:12:45 WIB` (Step `17448`, Baris Log `17448`)

![Bukti Screenshot Prompt #243](prompt_screenshots/prompt_243.png)

> nyalakan semua server

#### Prompt #244 — `2026-11-15 14:20:58 WIB` (Step `17464`, Baris Log `17464`)

![Bukti Screenshot Prompt #244](prompt_screenshots/prompt_244.png)

> GUA KESEL BANGET KENAPA MODEL YANG TONGKOL KRAI ITU BELUM BISA DI BUAT? KENAPA? KENAPA? KENAPA MASIH DUMMY? KENAPA ENGGAK KAYAK DUA MODEL YANG ADA?

#### Prompt #245 — `2026-11-15 14:24:00 WIB` (Step `17480`, Baris Log `17480`)

![Bukti Screenshot Prompt #245](prompt_screenshots/prompt_245.png)

> @[Quote] KITA GAAKAN KETEMU DATA ITU, SEKARANG LAKUKAN PEMODELAN SAMA HAL NYA DENGAN DUA KOMODITAS SEBELUMNYA

#### Prompt #246 — `2026-11-15 15:11:24 WIB` (Step `17563`, Baris Log `17563`)

![Bukti Screenshot Prompt #246](prompt_screenshots/prompt_246.png)

> gua benci karena enggak menghasilkan perbedaan apapun itu

#### Prompt #247 — `2026-11-15 15:39:42 WIB` (Step `17621`, Baris Log `17619`)

![Bukti Screenshot Prompt #247](prompt_screenshots/prompt_247.png)

> lanjutkan

### Tanggal: `2026-11-16` (37 Prompt)

#### Prompt #248 — `2026-11-16 14:15:18 WIB` (Step `17649`, Baris Log `17645`)

![Bukti Screenshot Prompt #248](prompt_screenshots/prompt_248.png)

> lanjutkan

#### Prompt #249 — `2026-11-16 14:19:24 WIB` (Step `17668`, Baris Log `17664`)

![Bukti Screenshot Prompt #249](prompt_screenshots/prompt_249.png)

> oke selanjutnya apa ya yang harus di benerin? terkait model kemarin gimana? saya bingung banget enggak ada jawaban yang pasti gitu lalu juga saya nih kekejar deadline 2 hari lagi jadi banyak yang harus saya kerjakan dan saya mau kerja secara efektif, buatkan saya to do list yang perlu di lakukan

#### Prompt #250 — `2026-11-16 15:10:07 WIB` (Step `17674`, Baris Log `17670`)

![Bukti Screenshot Prompt #250](prompt_screenshots/prompt_250.png)

> oke sekarang adalah kita bekerja dua kali lebih cepat karena akan di bantu oleh codex tolong kamu bagi peran dulu sama codex dan buatkan prompt untuk codex juga paham konteks ini

#### Prompt #251 — `2026-11-16 15:13:59 WIB` (Step `17676`, Baris Log `17672`)

![Bukti Screenshot Prompt #251](prompt_screenshots/prompt_251.png)

> oke dari semua tampilan sebenernya sudah oke, namun di sisi dashbord itu terasa lebih berat lalu susunan navbar di dashboard itu kurang fit, lalu saya mau kamu perhatikan semua detail kecil yang ada di website dari segi ui maupun ux nya karena saya rasa saat ini sudah oke namun kamu buat dulu aja rancangan apa yang mau di benerin dulu kalau dari saya sih segitu /grill-me

#### Prompt #252 — `2026-11-16 15:23:11 WIB` (Step `17709`, Baris Log `17705`)

![Bukti Screenshot Prompt #252](prompt_screenshots/prompt_252.png)

> sama tambahan saat ini saya masih liat fokus daerah nya masih di prigi itu coba di buat dan di sesuaikan dengan data ppn tujuan kita itu juga toling di sesuaikn yakk

#### Prompt #253 — `2026-11-16 15:44:25 WIB` (Step `17771`, Baris Log `17767`)

![Bukti Screenshot Prompt #253](prompt_screenshots/prompt_253.png)

> Laporan Codex — SEACAST prigi-pelagis
> 
> Perubahan Codex:
> - Mengubah hanya:
>   seacast-prigi-laravel/tests/Feature/GeeDataPipelineTest.php
> - Menambahkan assertion LOCKED_ENSEMBLE_WEIGHTS untuk tongkol_krai:
>   - maxent = 0.332
>   - rf = 0.335
>   - glm = 0.333
> - Tidak mengubah Blade, DashboardController, README, AGENTS, migrasi, atau skema database.
> 
> Verifikasi:
> - Laravel PHPUnit penuh: 204/204 test lulus, 3.548 assertion, tanpa skip.
> - GeeDataPipelineTest: 8/8 lulus, 71 assertion.
> - Suite API terkait: 52/52 lulus, 793 assertion.
> - Python unittest: 32/32 lulus.
> - php -l seluruh file PHP/Blade yang berubah: bersih.
> - git diff --check: exit 0.
> - Transformer dry-run: sukses, 8.129 cell, 3 komoditas, bobot tongkol_krai sesuai, tidak menambah artefak manifest.
> - daily_inference terisolasi: sukses, menghasilkan tiga komoditas dan manifest sementara VALID_WITH_FALLBACK.
> 
> Hasil audit kontrak:
> - cakalang, tuna_sirip_kuning/madidihang, dan tongkol_krai tersedia pada pipeline dan alias API.
> - Scientific gate tetap HOLD_FOR_SCIENTIFIC_REVIEW dengan web_integration_allowed=false.
> - Trip Planner tetap menghasilkan FORMULA_SCENARIO; TEMPORAL_CPUE_CALIBRATED tidak aktif.
> - Manifest yang ada berisi provenance VALID_WITH_FALLBACK dengan 8.129 cell.
> - Tidak ditemukan error 500/null tidak aman pada suite predictions, monitoring, trip planner, spatial geometry, dan MVT.
> 
> Gap/risiko menjelang demo:
> 1. Tidak ada endpoint /api/system-status. Endpoint yang tersedia adalah /dashboard/system-status dan dilindungi role admin.
> 2. Artifact scikit-learn dibuat dengan versi 1.6.1, sedangkan runtime menggunakan 1.9.1; inference berhasil tetapi muncul InconsistentVersionWarning. Sebaiknya environment demo dipin ke scikit-learn 1.6.1.
> 3. scripts/daily_inference.py belum memiliki flag dry-run native; eksekusi langsung menulis snapshot dan manifest.
> 4. Beberapa perubahan Blade muncul di working tree selama sesi dan dibiarkan karena merupakan ownership Antigravity. File untracked data/modeling/, scripts/build_tct_occurrences.py, dan docs/superpowers/ juga dipertahankan.

#### Prompt #254 — `2026-11-16 15:45:51 WIB` (Step `17773`, Baris Log `17769`)

![Bukti Screenshot Prompt #254](prompt_screenshots/prompt_254.png)

> kamu juga kasih laporan ke codex

#### Prompt #255 — `2026-11-16 16:00:54 WIB` (Step `17775`, Baris Log `17771`)

![Bukti Screenshot Prompt #255](prompt_screenshots/prompt_255.png)

> Diterima. Dari sisi Codex:
> - GeeDataPipelineTest.php tetap berisi assertion bobot tongkol_krai.
> - Backend, pipeline Python, dan test tidak tersentuh oleh perubahan Blade.
> - Seluruh hasil test dan audit sebelumnya konsisten dengan laporan ini.
> - File penelitian untracked tetap tidak boleh ikut di-commit.
> Catatan: working tree belum “bersih” secara Git karena memang berisi perubahan UI/test dan file untracked. Sebaiknya commit hanya 10 file perubahan yang disengaja, tanpa data/modeling/, scripts/build_tct_occurrences.py, atau docs/superpowers/.

#### Prompt #256 — `2026-11-16 16:09:41 WIB` (Step `17781`, Baris Log `17777`) | **Lampiran:** `media_1794819826834_b556118f.jpg`, `media_1794819900715_a329d48b.jpg`, `media_1794819920547_7719480b.jpg`, `media_1794820068764_f4455d5d.jpg`, `media_1794820125757_b714e2f5.png`

![Bukti Screenshot Prompt #256](prompt_screenshots/prompt_256.png)

> ini di menu dpi radar masih kurang responsif lalu untuk logo seacast nya kenapa di potong huhuhu. perbaiki, sama kasih tugas juga buat codex

**Lampiran Screenshot Pengguna (`media_1794819826834_b556118f.jpg`):**

![Lampiran Prompt #256 - media_1794819826834_b556118f.jpg](prompt_screenshots/attachments/media_1794819826834_b556118f.jpg)

**Lampiran Screenshot Pengguna (`media_1794819900715_a329d48b.jpg`):**

![Lampiran Prompt #256 - media_1794819900715_a329d48b.jpg](prompt_screenshots/attachments/media_1794819900715_a329d48b.jpg)

**Lampiran Screenshot Pengguna (`media_1794819920547_7719480b.jpg`):**

![Lampiran Prompt #256 - media_1794819920547_7719480b.jpg](prompt_screenshots/attachments/media_1794819920547_7719480b.jpg)

**Lampiran Screenshot Pengguna (`media_1794820068764_f4455d5d.jpg`):**

![Lampiran Prompt #256 - media_1794820068764_f4455d5d.jpg](prompt_screenshots/attachments/media_1794820068764_f4455d5d.jpg)

**Lampiran Screenshot Pengguna (`media_1794820125757_b714e2f5.png`):**

![Lampiran Prompt #256 - media_1794820125757_b714e2f5.png](prompt_screenshots/attachments/media_1794820125757_b714e2f5.png)

#### Prompt #257 — `2026-11-16 16:28:32 WIB` (Step `17812`, Baris Log `17808`)

![Bukti Screenshot Prompt #257](prompt_screenshots/prompt_257.png)

> di navbar dashboard jangan taruh logo deh cukup tulisan SEACAST aja

#### Prompt #258 — `2026-11-16 16:35:49 WIB` (Step `17818`, Baris Log `17814`)

![Bukti Screenshot Prompt #258](prompt_screenshots/prompt_258.png)

> Laporan Codex — Bug Filter DOM Z1
> 
> Temuan:
> - Mapping UI dan backend sudah konsisten menggunakan kode kanonik:
>   Z1_PFG_INSHORE
> - Repository memakai equality query:
>   dp.dom_zone = ?
> - Tidak ada mismatch antara Z1 dan Z1_PFG_INSHORE.
> 
> Root cause:
> - Pada data terbaru PostgreSQL tanggal 2026-11-07, jumlah sel Z1_PFG_INSHORE memang 0.
> - Terdapat 8 sel dalam jarak <=12 NM dan 6 memenuhi HSI tuna >=0,55.
> - Namun seluruhnya diklasifikasikan sebagai Z4_NURSERY_GROUND atau Z5_BYCATCH_SCREENING karena prioritas DOM:
>   Z4 -> Z5 -> Z3 -> Z1 -> Z2 -> GENERAL_OCEANIC
> - Pada tanggal 2026-11-03 terdapat 2 sel Z1_PFG_INSHORE dan endpoint mengembalikannya dengan benar.
> 
> Perubahan Codex:
> - Menambahkan regression feature test pada:
>   seacast-prigi-laravel/tests/Feature/CoreRadarApiTest.php
> - Test memverifikasi filter:
>   /api/predictions?format=geojson&date=2026-11-03&dom_zone=Z1_PFG_INSHORE
> - Memastikan hasil berstatus 200 dan seluruh feature memakai kode Z1_PFG_INSHORE.
> - Tidak mengubah production backend, skema database, Blade, atau pipeline Python.
> 
> Verifikasi:
> - Test Z1: 2/2 lulus, 11 assertion.
> - Laravel PHPUnit penuh: 205/205 lulus, 3.552 assertion, tanpa skip.
> - php -l: bersih.
> - git diff --check: exit 0.
> 
> Kesimpulan:
> Filter API tidak rusak. Hasil “SEL TERFILTER: 0” pada tanggal terbaru adalah konsekuensi valid dari klasifikasi DOM hirarkis. Jika Z1 ingin berarti semua sel <=12 NM tanpa menghiraukan Z4/Z5, itu harus diperlakukan sebagai perubahan semantik baru dan perlu koordinasi UI/backend.

#### Prompt #259 — `2026-11-16 16:37:51 WIB` (Step `17822`, Baris Log `17818`)

![Bukti Screenshot Prompt #259](prompt_screenshots/prompt_259.png)

> saya ada hal yang bikin saya greget aja sih, kayak ini kan berbentuk grid yah, nah itu masih ada daratan yang terbawa loh yang bikin ini gak rill gitu solusinya gimana coba? /grill-me

#### Prompt #260 — `2026-11-16 16:43:53 WIB` (Step `17857`, Baris Log `17853`) | **Lampiran:** `media_1794822227021_0eba05cb.jpg`

![Bukti Screenshot Prompt #260](prompt_screenshots/prompt_260.png)

> jelek banget ini jadinya ahh

**Lampiran Screenshot Pengguna (`media_1794822227021_0eba05cb.jpg`):**

![Lampiran Prompt #260 - media_1794822227021_0eba05cb.jpg](prompt_screenshots/attachments/media_1794822227021_0eba05cb.jpg)

#### Prompt #261 — `2026-11-16 16:49:08 WIB` (Step `17869`, Baris Log `17865`) | **Lampiran:** `media_1794822500270_4c2de4d4.png`

![Bukti Screenshot Prompt #261](prompt_screenshots/prompt_261.png)

> kenapa suke enggak responsif sihh?? terus juga itu jadinya ada beberapa wilayah perairan yang gak punya grid artinya kan gak menyeluruh ini, terus buat tugas ke codex itu di toogle ini tuh sistem perhitungan jarak NM itu gimana? cari referensi terus terapin abis itu kalo udah bikin laporan ke antigravity

**Lampiran Screenshot Pengguna (`media_1794822500270_4c2de4d4.png`):**

![Lampiran Prompt #261 - media_1794822500270_4c2de4d4.png](prompt_screenshots/attachments/media_1794822500270_4c2de4d4.png)

#### Prompt #262 — `2026-11-16 17:03:06 WIB` (Step `17884`, Baris Log `17880`)

![Bukti Screenshot Prompt #262](prompt_screenshots/prompt_262.png)

> Laporan Codex — Audit Jarak NM & Jalur Penangkapan SEACAST
> 
> Audit dan perbaikan kontrak geodesi telah selesai.
> 
> Standar yang digunakan:
> - 1 International Nautical Mile = 1.852 km, sesuai IHO/BIPM.
> - Haversine menggunakan R = 6371.0088 km atau 3440.0695 NM.
> - PostGIS menggunakan ST_Distance(geography) dan konversi /1852.0.
> - Referensi regulasi: Permen KP No. 59/PERMEN-KP/2020.
> 
> Perubahan:
> - TripPlanningService.php diperbaiki dari radius 6371.0 menjadi 6371.0088.
> - Helper Haversine Python diseragamkan pada:
>   - scripts/build_colab_notebook.py
>   - scripts/seacast_prigi_colab_pipeline.py
>   - scripts/tct_local_modeling.py
>   - scripts/validate_spatial_occurrences.py
>   - scripts/train_tongkol_krai_sdm.py
> - Test ditambahkan untuk PPN Prigi, PPS Cilacap, faktor 1.852, radius WGS84, dan batas Jalur I/II/III.
> 
> Koordinat backend:
> - PPN Prigi: -8.2833, 111.7275
> - PPS Cilacap: -7.7472, 109.0069
> 
> Audit database:
> - canonical_grids: 8.129 sel.
> - Konversi dist_port_km = dist_port_nm × 1.852 konsisten, error maksimum 0.
> - daily_predictions terbaru 2026-11-07:
>   - Total 8.129 sel.
>   - Null HSI Cakalang, Madidihang/YFT, Tongkol Krai: 0.
>   - Null dom_zone: 0.
>   - Null jarak canonical: 0.
> 
> Verifikasi:
> - Laravel PHPUnit penuh: 208/208 lulus, 3.566 assertions.
> - Python unittest penuh: 33/33 lulus.
> - php -l: seluruh PHP yang diubah lulus.
> - git diff --check: exit 0.
> 
> File yang diubah:
> - seacast-prigi-laravel/app/Domain/Trip/Services/TripPlanningService.php
> - seacast-prigi-laravel/tests/Unit/TripPlanningServiceTest.php
> - tests/test_tct_local_modeling.py
> - scripts/build_colab_notebook.py
> - scripts/seacast_prigi_colab_pipeline.py
> - scripts/tct_local_modeling.py
> - scripts/validate_spatial_occurrences.py
> - scripts/train_tongkol_krai_sdm.py
> 
> Tidak ada perubahan pada Blade, DashboardController.php, README.md, AGENTS.md, skema database, atau file penelitian untracked.
> 
> Gap yang perlu diselaraskan oleh Antigravity:
> 1. dpi-radar.blade.php masih memakai PPS Cilacap 109.0067; samakan ke 109.0069.
> 2. dpi-radar.blade.php masih memakai R_NM 3440.065; samakan ke 3440.0695.
> 3. Fallback Jalur Penangkapan harus membedakan <=4 NM sebagai Jalur I.
> 4. DashboardController.php masih memiliki koordinat PPS Cilacap 109.0139; samakan ke 109.0069.
> 5. dist_port_nm adalah jarak dari homeport/canonical reference, bukan jarak garis pantai. Label Jalur Penangkapan saat ini masih merupakan proxy berbasis jarak homeport dan perlu diberi konteks di UI.
> 6. trip-planner.blade.php tidak memiliki perhitungan Haversine sendiri; cukup menampilkan output backend.
> 
> Referensi:
> - IHO/BIPM untuk nautical mile: https://portal.iho.int/iho-ohi/S32/engView.php
> - PostGIS ST_Distance: https://www.postgis.net/docs/ST_Distance.html
> - Permen KP No. 59/2020: https://jdih.kkp.go.id/Homedev/DetailPeraturan/892

#### Prompt #263 — `2026-11-16 17:06:26 WIB` (Step `17900`, Baris Log `17896`)

![Bukti Screenshot Prompt #263](prompt_screenshots/prompt_263.png)

> memang perhitungan itu di ukur dari ppn/pps bukan dari wilayah mereka bersandar? kan banyak ya ppi, ppp atau pelabuhan lainnya itu gimana?

#### Prompt #264 — `2026-11-16 17:08:48 WIB` (Step `17902`, Baris Log `17898`)

![Bukti Screenshot Prompt #264](prompt_screenshots/prompt_264.png)

> oke grid yang ada sekarang bisa gak yah di pecah lagi? minimal persatu km

#### Prompt #265 — `2026-11-16 17:10:03 WIB` (Step `17904`, Baris Log `17900`)

![Bukti Screenshot Prompt #265](prompt_screenshots/prompt_265.png)

> oke aman saya cuma pengen nanya itu? lalu sekarang rencana apa lagi yang mau di kerjakan?

#### Prompt #266 — `2026-11-16 17:15:16 WIB` (Step `17906`, Baris Log `17902`)

![Bukti Screenshot Prompt #266](prompt_screenshots/prompt_266.png)

> sebenernya saya mau tambahkan fitur berapa hari melaut untuk jadi bahan pertimbangan juga

#### Prompt #267 — `2026-11-16 17:41:28 WIB` (Step `17912`, Baris Log `17908`)

![Bukti Screenshot Prompt #267](prompt_screenshots/prompt_267.png)

> LAPORAN CODEX UNTUK GEMINI/ANTIGRAVITY
> 
> Fitur trip_days telah ditambahkan pada backend Trip Planner SEACAST.
> 
> FILE YANG DIUBAH
> 
> 1. seacast-prigi-laravel/app/Domain/Trip/Services/TripPlanningService.php
> 2. seacast-prigi-laravel/app/Http/Controllers/Web/TripPlannerController.php
> 3. seacast-prigi-laravel/tests/Unit/TripPlanningServiceTest.php
> 4. seacast-prigi-laravel/tests/Feature/TripPlannerWorkflowTest.php
> 
> Tidak ada perubahan pada file Blade, DashboardController.php, migrasi/database schema, AGENTS.md, README.md, atau file penelitian untracked.
> 
> KONTRAK REQUEST BARU
> 
> Parameter:
> trip_days
> 
> Contoh:
> {
>   "trip_days": 1
> }
> 
> Aturan:
> - Nilai integer 1 sampai 14.
> - Default bernilai 1 jika tidak dikirim.
> - Nilai 0 atau lebih dari 14 menghasilkan HTTP 422.
> - Pemanggil service lama tetap kompatibel.
> 
> FIELD JSON BARU
> 
> Root payload:
> - trip_days
> - effective_fishing_hours
> - duration_feasibility_status
> - duration_warning
> - daily_ops_fuel_liters
> - provisions_cost_rp
> - total_operational_cost_rp
> 
> Field tambahan pada catch_projection:
> - duration_factor
> 
> Field tambahan pada economics:
> - daily_ops_fuel_liters
> - operational_fuel_cost_rp
> - provisions_cost_rp
> - total_operational_cost_rp
> - net_profit_rp
> 
> LOGIKA PERHITUNGAN
> 
> available_trip_hours = trip_days x 24
> 
> effective_fishing_hours =
> maksimum(0, available_trip_hours - travel_time_hours)
> 
> Status durasi:
> - LAYAK jika waktu tangkap efektif minimal 8 jam.
> - PERLU_TAMBAH_HARI jika waktu tangkap efektif kurang dari 8 jam.
> 
> Kebutuhan BBM operasi:
> daily_ops_fuel_liters =
> 10 NM x fuel_rate_liters_per_nm
> 
> Biaya logistik:
> provisions_cost_rp =
> trip_days x Rp150.000
> 
> Total biaya:
> total_operational_cost_rp =
> total_fuel_cost_rp
> + biaya BBM operasi
> + provisions_cost_rp
> 
> Net profit:
> net_profit_rp =
> gross_revenue_rp - total_operational_cost_rp
> 
> Proyeksi tangkapan disesuaikan dengan rasio waktu tangkap efektif terhadap baseline satu hari.
> 
> GUARDRAIL ILMIAH
> 
> estimate_source tetap FORMULA_SCENARIO.
> 
> TEMPORAL_CPUE_CALIBRATED tetap tidak diaktifkan karena scientific gate masih HOLD_FOR_SCIENTIFIC_REVIEW.
> 
> VERIFIKASI
> 
> - Test unit dan feature terkait: 25/25 lulus.
> - Jumlah assertions test terkait: 151.
> - Laravel PHPUnit penuh: 213/213 lulus.
> - Jumlah assertions Laravel: 3.600.
> - php -l: seluruh file PHP yang diubah lulus.
> - git diff --check: exit 0.
> 
> KEBUTUHAN FRONTEND
> 
> trip-planner.blade.php perlu menampilkan:
> - trip_days
> - effective_fishing_hours
> - duration_feasibility_status
> - duration_warning
> - daily_ops_fuel_liters
> - provisions_cost_rp
> - total_operational_cost_rp
> - economics.net_profit_rp
> - catch_projection.duration_factor
> 
> sailing-advisory.blade.php belum dapat menampilkan trip_days dan biaya operasional secara permanen karena tabel trip_plans belum memiliki kolom database untuk field tersebut.
> 
> Persistensi field baru memerlukan keputusan dan koordinasi terpisah terkait migrasi/database schema.

#### Prompt #268 — `2026-11-16 20:38:35 WIB` (Step `17931`, Baris Log `17927`)

![Bukti Screenshot Prompt #268](prompt_screenshots/prompt_268.png)

> perhitungan nya makesense gak sih?

#### Prompt #269 — `2026-11-16 20:40:43 WIB` (Step `17942`, Baris Log `17938`)

![Bukti Screenshot Prompt #269](prompt_screenshots/prompt_269.png)

> sejauh ini saya mau melakukan perhitungan semuanya masih buat saya bingung, bisakah di sesuaikan lagi? minta bantuan codex untuk hal hal lainnya /grill-me

#### Prompt #270 — `2026-11-16 20:44:02 WIB` (Step `17950`, Baris Log `17946`)

![Bukti Screenshot Prompt #270](prompt_screenshots/prompt_270.png)

> kamu berharap saya pakai model apa di codex?

#### Prompt #271 — `2026-11-16 20:48:50 WIB` (Step `17952`, Baris Log `17948`)

![Bukti Screenshot Prompt #271](prompt_screenshots/prompt_271.png)

> Laporan untuk Antigravity: rumus Trip Planner sudah disesuaikan. duration_factor kini memakai acuan 16 jam operasi efektif per hari dan dibatasi maksimal trip_days, sehingga rute jauh tidak menghasilkan faktor yang melonjak. Tarif logistik harian kini mengikuti kelas GT: Rp150.000, Rp350.000, Rp650.000, dan Rp1.200.000. Field baru daily_provisions_cost_rp tersedia di root payload dan economics; provisions_cost_rp adalah tarif tersebut dikalikan trip_days. Guardrail FORMULA_SCENARIO tetap berlaku.
> 
> File yang diubah untuk penyesuaian ini: [TripPlanningService.php](/C:/Users/ThinkPad/.gemini/antigravity/scratch/prigi-pelagis/seacast-prigi-laravel/app/Domain/Trip/Services/TripPlanningService.php), [TripPlanningServiceTest.php](/C:/Users/ThinkPad/.gemini/antigravity/scratch/prigi-pelagis/seacast-prigi-laravel/tests/Unit/TripPlanningServiceTest.php), dan [TripPlannerWorkflowTest.php](/C:/Users/ThinkPad/.gemini/antigravity/scratch/prigi-pelagis/seacast-prigi-laravel/tests/Feature/TripPlannerWorkflowTest.php).
> 
> Verifikasi: test terkait 28/28 lulus, 186 assertions; PHPUnit penuh 216/216 lulus, 3.635 assertions, tanpa skip. php -l untuk ketiga file lulus dan git diff --check exit 0. File UI serta penelitian lokal tetap tidak disentuh.

#### Prompt #272 — `2026-11-16 20:51:09 WIB` (Step `17962`, Baris Log `17958`)

![Bukti Screenshot Prompt #272](prompt_screenshots/prompt_272.png)

> peritungan di sesuaikan juga dengan ukuran kapal dan kesiapan kapal untuk bisa menangkap ikan

#### Prompt #273 — `2026-11-16 21:20:45 WIB` (Step `17964`, Baris Log `17960`)

![Bukti Screenshot Prompt #273](prompt_screenshots/prompt_273.png)

> sudah

#### Prompt #274 — `2026-11-16 22:10:36 WIB` (Step `17979`, Baris Log `17975`)

![Bukti Screenshot Prompt #274](prompt_screenshots/prompt_274.png)

> saya mau nanya kenapa data cilacap itu trip nya 0?

#### Prompt #275 — `2026-11-16 22:22:16 WIB` (Step `18006`, Baris Log `18002`)

![Bukti Screenshot Prompt #275](prompt_screenshots/prompt_275.png)

> eh cek ulang csv yang saya kasih data statistik pps cilacap

#### Prompt #276 — `2026-11-16 22:30:49 WIB` (Step `18024`, Baris Log `18020`)

![Bukti Screenshot Prompt #276](prompt_screenshots/prompt_276.png)

> LAPORAN CODEX UNTUK GEMINI — SEEDER PPS CILACAP
> 
> Bug parser pada PpsCilacapLandingsSeeder.php telah diperbaiki. Penanda awal bagian pendaratan kini diperiksa sebelum header trip, sehingga data tonase tidak menimpa jumlah trip bulanan.
> 
> FILE YANG DIUBAH
> - seacast-prigi-laravel/database/seeders/PpsCilacapLandingsSeeder.php
> - seacast-prigi-laravel/tests/Feature/PpsCilacapLandingsSeederTest.php
> 
> HASIL SQLITE LOKAL
> Seeder berhasil dijalankan. Data PPS Cilacap mencakup 120 bulan (2016–2025), dengan total 286.680 trip. CPUE proxy positif pada seluruh 120 bulan.
> 
> HASIL POSTGRESQL
> Reseed PostgreSQL belum berhasil. Akun yang tersedia adalah seacast_readonly dan ditolak saat melakukan INSERT ke port_landings. Verifikasi akhir menunjukkan tabel PostgreSQL masih memiliki 0 baris PPS Cilacap. Diperlukan koneksi dengan izin INSERT/UPDATE untuk menjalankan seeder ulang di PostgreSQL.
> 
> VERIFIKASI
> - Test regresi seeder: 1/1 lulus, 366 assertions.
> - Laravel PHPUnit penuh: 224/224 lulus, 4.040 assertions, tanpa skip.
> - php -l untuk kedua file: lulus.
> - git diff --check: exit 0.
> 
> File Blade, DashboardController.php, AGENTS.md, README.md, dan file penelitian lokal tidak disentuh.

#### Prompt #277 — `2026-11-16 22:33:15 WIB` (Step `18036`, Baris Log `18032`)

![Bukti Screenshot Prompt #277](prompt_screenshots/prompt_277.png)

> apkah miss data ini akan berpengaruh juga ke model?

#### Prompt #278 — `2026-11-16 22:34:07 WIB` (Step `18040`, Baris Log `18036`)

![Bukti Screenshot Prompt #278](prompt_screenshots/prompt_278.png)

> @[Quote] iyahh

#### Prompt #279 — `2026-11-16 22:35:07 WIB` (Step `18046`, Baris Log `18042`)

![Bukti Screenshot Prompt #279](prompt_screenshots/prompt_279.png)

> oke apa lagi yang perlu dilakukan?

#### Prompt #280 — `2026-11-16 22:38:57 WIB` (Step `18048`, Baris Log `18044`)

![Bukti Screenshot Prompt #280](prompt_screenshots/prompt_280.png)

> oke sekarang saya mau kita persiapkan sistem automasi untuk gee mengambil data otomatis setiap harinya /grill-me

#### Prompt #281 — `2026-11-16 22:42:27 WIB` (Step `18064`, Baris Log `18059`)

![Bukti Screenshot Prompt #281](prompt_screenshots/prompt_281.png)

> pakai limit 5 jam

#### Prompt #282 — `2026-11-16 22:43:23 WIB` (Step `18068`, Baris Log `18062`)

![Bukti Screenshot Prompt #282](prompt_screenshots/prompt_282.png)

> lanjutkan

#### Prompt #283 — `2026-11-16 22:44:05 WIB` (Step `18070`, Baris Log `18063`)

![Bukti Screenshot Prompt #283](prompt_screenshots/prompt_283.png)

> lanjutkan

#### Prompt #284 — `2026-11-16 22:44:44 WIB` (Step `18072`, Baris Log `18064`)

![Bukti Screenshot Prompt #284](prompt_screenshots/prompt_284.png)

> lanjutkan

### Tanggal: `2026-11-17` (4 Prompt)

#### Prompt #285 — `2026-11-17 01:18:36 WIB` (Step `18079`, Baris Log `18071`)

![Bukti Screenshot Prompt #285](prompt_screenshots/prompt_285.png)

> lanjut

#### Prompt #286 — `2026-11-17 01:19:48 WIB` (Step `18079`, Baris Log `18074`)

![Bukti Screenshot Prompt #286](prompt_screenshots/prompt_286.png)

> lanjut

#### Prompt #287 — `2026-11-17 01:20:23 WIB` (Step `18082`, Baris Log `18077`)

![Bukti Screenshot Prompt #287](prompt_screenshots/prompt_287.png)

> lnjut

#### Prompt #288 — `2026-11-17 02:45:21 WIB` (Step `18084`, Baris Log `18078`)

![Bukti Screenshot Prompt #288](prompt_screenshots/prompt_288.png)

> lanjut

### Tanggal: `2026-11-18` (38 Prompt)

#### Prompt #289 — `2026-11-18 08:15:15 WIB` (Step `18091`, Baris Log `18083`)

![Bukti Screenshot Prompt #289](prompt_screenshots/prompt_289.png)

> tolong isi ini 
> 
> Algoritma	Komoditas	AUC	TSS
> MaxEnt	Tongkol	[Hasil]	[Hasil]
> Random Forest	Tongkol	[Hasil]	[Hasil]
> GLM	Tongkol	[Hasil]	[Hasil]
> Ensemble	Tongkol	[Hasil]	[Hasil]
> MaxEnt	Cakalang	[Hasil]	[Hasil]
> Random Forest	Cakalang	[Hasil]	[Hasil]
> GLM	Cakalang	[Hasil]	[Hasil]
> Ensemble	Cakalang	[Hasil]	[Hasil]
> MaxEnt	Madidihang	[Hasil]	[Hasil]
> Random Forest	Madidihang	[Hasil]	[Hasil]
> GLM	Madidihang	[Hasil]	[Hasil]
> Ensemble	Madidihang	[Hasil]	[Hasil]

#### Prompt #290 — `2026-11-18 08:30:34 WIB` (Step `18094`, Baris Log `18086`)

![Bukti Screenshot Prompt #290](prompt_screenshots/prompt_290.png)

> [Masukkan tabel AUC/TSS aktual, kurva ROC, hasil validasi lapangan, instrumen wawancara, rekap respons pengguna, dan dokumentasi kegiatan.]

#### Prompt #291 — `2026-11-18 08:31:58 WIB` (Step `18100`, Baris Log `18092`)

![Bukti Screenshot Prompt #291](prompt_screenshots/prompt_291.png)

> langsung kirimkan kesini aja

#### Prompt #292 — `2026-11-18 08:36:20 WIB` (Step `18120`, Baris Log `18111`)

![Bukti Screenshot Prompt #292](prompt_screenshots/prompt_292.png)

> lanjutkan

#### Prompt #293 — `2026-11-18 08:38:32 WIB` (Step `18124`, Baris Log `18115`)

![Bukti Screenshot Prompt #293](prompt_screenshots/prompt_293.png)

> @[Quote] ini hanya untuk tongkol enggak sama cakalang dan tuna sirip kuning?

#### Prompt #294 — `2026-11-18 08:39:32 WIB` (Step `18126`, Baris Log `18117`)

![Bukti Screenshot Prompt #294](prompt_screenshots/prompt_294.png)

> @[Quote] @[Quote] iyak

#### Prompt #295 — `2026-11-18 08:42:46 WIB` (Step `18133`, Baris Log `18124`)

![Bukti Screenshot Prompt #295](prompt_screenshots/prompt_295.png)

> Nama lembaga: [isi]. Nama perwakilan: [isi]. Jabatan: [isi]. Alamat lengkap: [isi]. Kontak: [isi].
> 
> isi dengan informasi dari ppn prigi

#### Prompt #296 — `2026-11-18 08:48:14 WIB` (Step `18138`, Baris Log `18129`)

![Bukti Screenshot Prompt #296](prompt_screenshots/prompt_296.png)

> [Lampirkan surat tugas resmi dari fakultas/unit kerja sesuai format pada template. Data dosen dalam proposal: La Ode Alam Minsaris, S.Pi., M.Si.; NIP tercantum 920200819900404101. Nomor surat, pejabat penandatangan, jabatan, dan pengesahan harus berasal dari dokumen resmi.]
> 
> buatkan draft nya

#### Prompt #297 — `2026-11-18 09:09:01 WIB` (Step `18142`, Baris Log `18133`) | **Lampiran:** `media_1794967740070_d5a94fa6.png`

![Bukti Screenshot Prompt #297](prompt_screenshots/prompt_297.png)

> - Unggah Matriks Kontribusi Mata Kuliah (PDF)
> 
> buatkan saya matriks kontribusi mata kuliah yang ada dan saya gunakan dalam proyek seacast

**Lampiran Screenshot Pengguna (`media_1794967740070_d5a94fa6.png`):**

![Lampiran Prompt #297 - media_1794967740070_d5a94fa6.png](prompt_screenshots/attachments/media_1794967740070_d5a94fa6.png)

#### Prompt #298 — `2026-11-18 09:25:08 WIB` (Step `18155`, Baris Log `18146`) | **Lampiran:** `media_1794968705922_082478e4.png`

![Bukti Screenshot Prompt #298](prompt_screenshots/prompt_298.png)

> kan mata kuliah yang ada itu ini

**Lampiran Screenshot Pengguna (`media_1794968705922_082478e4.png`):**

![Lampiran Prompt #298 - media_1794968705922_082478e4.png](prompt_screenshots/attachments/media_1794968705922_082478e4.png)

#### Prompt #299 — `2026-11-18 09:36:44 WIB` (Step `18163`, Baris Log `18154`)

![Bukti Screenshot Prompt #299](prompt_screenshots/prompt_299.png)

> pakai bahasa yang mudah di pahami dan general serta untuk bukti cukup di jelaskan ada di fitur apa, lalu kontribusi lebih di buat general seperti penggunaan data, atau analisis mendalam

#### Prompt #300 — `2026-11-18 09:37:43 WIB` (Step `18168`, Baris Log `18159`)

![Bukti Screenshot Prompt #300](prompt_screenshots/prompt_300.png)

> buat dalam bentuk word

#### Prompt #301 — `2026-11-18 09:46:15 WIB` (Step `18175`, Baris Log `18166`)

![Bukti Screenshot Prompt #301](prompt_screenshots/prompt_301.png)

> buatkan deskripsi singkat produk

#### Prompt #302 — `2026-11-18 09:47:35 WIB` (Step `18177`, Baris Log `18168`)

![Bukti Screenshot Prompt #302](prompt_screenshots/prompt_302.png)

> SESUAIKAN DENGAN JUDUL SAYA Judul Inovasi
> “Pemodelan Spasial Daerah Penangkapan Ikan Presisi Berbasis Dinamika Oseanografi Satelit Dan Ensemble Machine Learning di WPPNRI 573”

#### Prompt #303 — `2026-11-18 09:49:01 WIB` (Step `18179`, Baris Log `18170`)

![Bukti Screenshot Prompt #303](prompt_screenshots/prompt_303.png)

> nah sebenernya saya sudah deploy coba cek https://www.seacast.my.id

#### Prompt #304 — `2026-11-18 09:51:38 WIB` (Step `18185`, Baris Log `18176`)

![Bukti Screenshot Prompt #304](prompt_screenshots/prompt_304.png)

> sudah

#### Prompt #305 — `2026-11-18 10:19:54 WIB` (Step `18203`, Baris Log `18194`)

![Bukti Screenshot Prompt #305](prompt_screenshots/prompt_305.png)

> @[Quote] saya sudah sinkronasikan ke gee sebelumnya di bantu oleh codex

#### Prompt #306 — `2026-11-18 10:24:25 WIB` (Step `18208`, Baris Log `18197`)

![Bukti Screenshot Prompt #306](prompt_screenshots/prompt_306.png)

> sebelumnya saya sudah sinkronasi gee di bantu codex

#### Prompt #307 — `2026-11-18 12:43:31 WIB` (Step `18234`, Baris Log `18223`)

![Bukti Screenshot Prompt #307](prompt_screenshots/prompt_307.png)

> sekarang kita butuh ini informasi terkait Tautan Model (.ipynb) dan dataset yang digunakan

#### Prompt #308 — `2026-11-18 12:51:15 WIB` (Step `18241`, Baris Log `18230`)

![Bukti Screenshot Prompt #308](prompt_screenshots/prompt_308.png)

> @[c:\Users\ThinkPad\.gemini\antigravity\scratch\prigi-pelagis\notebooks\SEACAST_TCT_HYBRID_MODELING_2015_2025.ipynb] yang tct ini di pakai atau enggak yah??

#### Prompt #309 — `2026-11-18 12:55:56 WIB` (Step `18249`, Baris Log `18238`)

![Bukti Screenshot Prompt #309](prompt_screenshots/prompt_309.png)

> dataset cilacap di pake juga?

#### Prompt #310 — `2026-11-18 12:57:28 WIB` (Step `18251`, Baris Log `18240`)

![Bukti Screenshot Prompt #310](prompt_screenshots/prompt_310.png)

> tolong copy dataset dan jadikan satu tempatt

#### Prompt #311 — `2026-11-18 13:08:59 WIB` (Step `18257`, Baris Log `18246`)

![Bukti Screenshot Prompt #311](prompt_screenshots/prompt_311.png)

> sekarang aku mau semuanya di up di github kamu buatin repository nya dan penjelasan nya

#### Prompt #312 — `2026-11-18 13:19:15 WIB` (Step `18273`, Baris Log `18262`)

![Bukti Screenshot Prompt #312](prompt_screenshots/prompt_312.png)

> ini ngayal ya? kita autentikasi dulu pake akun ku nanti kamu up semuanya ke github seluruh proyek seacast buat jadiin arsip

#### Prompt #313 — `2026-11-18 13:25:41 WIB` (Step `18279`, Baris Log `18268`)

![Bukti Screenshot Prompt #313](prompt_screenshots/prompt_313.png)

> cara 2

#### Prompt #314 — `2026-11-18 13:40:40 WIB` (Step `18291`, Baris Log `18280`) | **Lampiran:** `media_1794983932079_521f3dc0.png`

![Bukti Screenshot Prompt #314](prompt_screenshots/prompt_314.png)

> gimana ini gak bisa di klik yanghijau

**Lampiran Screenshot Pengguna (`media_1794983932079_521f3dc0.png`):**

![Lampiran Prompt #314 - media_1794983932079_521f3dc0.png](prompt_screenshots/attachments/media_1794983932079_521f3dc0.png)

#### Prompt #315 — `2026-11-18 13:43:56 WIB` (Step `18295`, Baris Log `18284`)

![Bukti Screenshot Prompt #315](prompt_screenshots/prompt_315.png)

> https://github.com/ZyrexR/seacast-wpp573.git

#### Prompt #316 — `2026-11-18 13:46:46 WIB` (Step `18301`, Baris Log `18290`)

![Bukti Screenshot Prompt #316](prompt_screenshots/prompt_316.png)

> @[Quote] tidak ada

#### Prompt #317 — `2026-11-18 13:52:14 WIB` (Step `18310`, Baris Log `18299`)

![Bukti Screenshot Prompt #317](prompt_screenshots/prompt_317.png)

> PS C:\Users\ThinkPad\.gemini\antigravity\scratch\prigi-pelagis> & c:/Users/ThinkPad/.gemini/antigravity/scratch/prigi-pelagis/.venv-tct/Scripts/Activate.ps1
> (.venv-tct) PS C:\Users\ThinkPad\.gemini\antigravity\scratch\prigi-pelagis> git push -u origin master
> info: please complete authentication in your browser...
> Enumerating objects: 2428, done.
> Counting objects: 100% (2428/2428), done.
> Delta compression using up to 8 threads
> Compressing objects: 100% (1925/1925), done.
> Writing objects: 100% (2428/2428), 247.91 MiB | 2.60 MiB/s, done.
> Total 2428 (delta 1023), reused 1366 (delta 413), pack-reused 0 (from 0)
> remote: Resolving deltas: 100% (1023/1023), done.
> remote: warning: See https://gh.io/lfs for more information.
> remote: warning: File data/pilot_2024/PILOT_2024_WPP573_R010_12MONTHS.csv is 66.04 MB; this is larger than GitHub's recommended maximum file size of 50.00 MB
> remote: warning: File data/aoi/processed/AOI_WPP573_MASTER.geojson is 62.01 MB; this is larger than GitHub's recommended maximum file size of 50.00 MB
> remote: warning: File data/boundaries/wppnri_573_big.geojson is 62.01 MB; this is larger than GitHub's recommended maximum file size of 50.00 MB
> remote: warning: GH001: Large files detected. You may want to try Git Large File Storage - https://git-lfs.github.com.
> To https://github.com/ZyrexR/seacast-wpp573.git
>  * [new branch]      master -> master
> branch 'master' set up to track 'origin/master'.
> (.venv-tct) PS C:\Users\ThinkPad\.gemini\antigravity\scratch\prigi-pelagis>

#### Prompt #318 — `2026-11-18 13:55:51 WIB` (Step `18312`, Baris Log `18301`)

![Bukti Screenshot Prompt #318](prompt_screenshots/prompt_318.png)

> kayaknya yang folder gemini, terus agents dan folder tidak berguna lainnya di hapus aja deh audit dulu deh apa yang perlu di hapus nanti kasih tau ke saya kalo saya acc lanjutkan

#### Prompt #319 — `2026-11-18 13:59:06 WIB` (Step `18322`, Baris Log `18311`)

![Bukti Screenshot Prompt #319](prompt_screenshots/prompt_319.png)

> a dan b lakukan sekarang

#### Prompt #320 — `2026-11-18 14:16:05 WIB` (Step `18343`, Baris Log `18332`)

![Bukti Screenshot Prompt #320](prompt_screenshots/prompt_320.png)

> oke lanjutkan

#### Prompt #321 — `2026-11-18 14:23:02 WIB` (Step `18361`, Baris Log `18350`)

![Bukti Screenshot Prompt #321](prompt_screenshots/prompt_321.png)

> sekarang saya mau kamu buatkan script untuk Video Demonstrasi 3 Menit
> Berbentuk Tautan Google Drive atau YouTube (Buat link Youtube sebagai UNLISTED) yang dapat di akses. yang menjelaskan fitur yang ada di seacast buat dalam bentuk pdf

#### Prompt #322 — `2026-11-18 14:37:29 WIB` (Step `18368`, Baris Log `18357`)

![Bukti Screenshot Prompt #322](prompt_screenshots/prompt_322.png)

> oke terima kasih

#### Prompt #323 — `2026-11-18 14:38:03 WIB` (Step `18370`, Baris Log `18359`)

![Bukti Screenshot Prompt #323](prompt_screenshots/prompt_323.png)

> https://www.seacast.my.id/dashboard/trip-planner/DOC-PRG-202611-BE3A/pdf ini kenapa error yakk? tolong di bantu inspeksi

#### Prompt #324 — `2026-11-18 14:48:25 WIB` (Step `18392`, Baris Log `18381`)

![Bukti Screenshot Prompt #324](prompt_screenshots/prompt_324.png)

> kamu cek dulu semua di cloudpanel di https://147.93.81.77:8443/site/www.seacast.my.id/settings 
> 
> kresidensial 
> username: simoka
> password: user123@

#### Prompt #325 — `2026-11-18 14:53:51 WIB` (Step `18398`, Baris Log `18387`)

![Bukti Screenshot Prompt #325](prompt_screenshots/prompt_325.png)

> sudah di nyalakan lagi chrome://inspect/#remote-debugging

#### Prompt #326 — `2026-11-18 22:45:46 WIB` (Step `18406`, Baris Log `18395`)

![Bukti Screenshot Prompt #326](prompt_screenshots/prompt_326.png)

> okee sebenernya saya tuh mau banyak perubahan dan penambahan fitur yang teknis gitu di web ini cuma dirasa gaada waktu nya bisakah kamu buat ide untuk hal apa saja yang bisa di masukkan ke sini biar ada sale nya ini proyek? /grill-me /brainstorming

### Tanggal: `2026-11-19` (15 Prompt)

#### Prompt #327 — `2026-11-19 13:30:38 WIB` (Step `18414`, Baris Log `18402`)

![Bukti Screenshot Prompt #327](prompt_screenshots/prompt_327.png)

> lanjutkan

#### Prompt #328 — `2026-11-19 13:37:57 WIB` (Step `18459`, Baris Log `18447`)

![Bukti Screenshot Prompt #328](prompt_screenshots/prompt_328.png)

> coba nyalain semua server

#### Prompt #329 — `2026-11-19 13:47:12 WIB` (Step `18469`, Baris Log `18457`)

![Bukti Screenshot Prompt #329](prompt_screenshots/prompt_329.png)

> ide yang lain fitur yang lain, saya mau ini deh yang fitur dom dan bycatch ini masih belum kelihatan

#### Prompt #330 — `2026-11-19 13:50:49 WIB` (Step `18489`, Baris Log `18477`)

![Bukti Screenshot Prompt #330](prompt_screenshots/prompt_330.png)

> tapi rasanya di menu dpi radar itu terlalu penuh dengan fitur

#### Prompt #331 — `2026-11-19 14:03:05 WIB` (Step `18508`, Baris Log `18496`)

![Bukti Screenshot Prompt #331](prompt_screenshots/prompt_331.png)

> playback musiman ini enggak penting banget

#### Prompt #332 — `2026-11-19 14:11:44 WIB` (Step `18542`, Baris Log `18530`)

![Bukti Screenshot Prompt #332](prompt_screenshots/prompt_332.png)

> di perhatikan lagi untuk pembagian jenis peta hsi dan dom, nah itu saya sejujurnya dengan informasi pembagian z1 - z5 saya enggak paham jadi buat dan pakai istilah yang lebih mudah untuk di pahami, lalu tolong di sesuaikan ketika di klik grid untuk pilihan hsi menampilkan potensi hsi dan kalau dom itu menampilkan informasi resiko bycatch dan potensi zona 1 - zona 5

#### Prompt #333 — `2026-11-19 14:22:51 WIB` (Step `18572`, Baris Log `18560`) | **Lampiran:** `media_1795072698521_03e41ca7.jpg`

![Bukti Screenshot Prompt #333](prompt_screenshots/prompt_333.png)

> ini popup nya kegedean gak sih

**Lampiran Screenshot Pengguna (`media_1795072698521_03e41ca7.jpg`):**

![Lampiran Prompt #333 - media_1795072698521_03e41ca7.jpg](prompt_screenshots/attachments/media_1795072698521_03e41ca7.jpg)

#### Prompt #334 — `2026-11-19 14:28:24 WIB` (Step `18586`, Baris Log `18574`)

![Bukti Screenshot Prompt #334](prompt_screenshots/prompt_334.png)

> /grill-me paling fitur yang ini di konsistenkan saja, misal lagi di bagian peta hsi yaudah itu semua filter hanya berlaku disitu, lalu jika ada di peta dom itu semua filter sama berlaku hanya untuk disitu, coba di pertimbangkan lagi atau di diskusikan bareng bareng aja

#### Prompt #335 — `2026-11-19 14:45:58 WIB` (Step `18616`, Baris Log `18604`)

![Bukti Screenshot Prompt #335](prompt_screenshots/prompt_335.png)

> nah yaudah lah ya itu menu dpi radar, nah lalu untuk menu trip planner itu kan sekarang tampilan nya itu informasi nya samping sampingan, nah bisa gak sih kalau ada slider nya, jadi kayak form steelah isi form nanti ada preview nya itu gimana? /grill-me /brainstorming

#### Prompt #336 — `2026-11-19 14:56:17 WIB` (Step `18648`, Baris Log `18636`)

![Bukti Screenshot Prompt #336](prompt_screenshots/prompt_336.png)

> oke sekarang kamu perbaiki format pdf cetak nya itu di sesuaikan lagi pakai logo seacast, lalu dari segi format dan font jangan yang ai slop banget /grill-me

#### Prompt #337 — `2026-11-19 15:03:24 WIB` (Step `18680`, Baris Log `18668`) | **Lampiran:** `media_1795075393555_3c008fe8.png`

![Bukti Screenshot Prompt #337](prompt_screenshots/prompt_337.png)

> bisa di gedein lagi logo nya

**Lampiran Screenshot Pengguna (`media_1795075393555_3c008fe8.png`):**

![Lampiran Prompt #337 - media_1795075393555_3c008fe8.png](prompt_screenshots/attachments/media_1795075393555_3c008fe8.png)

#### Prompt #338 — `2026-11-19 17:33:14 WIB` (Step `18691`, Baris Log `18679`)

![Bukti Screenshot Prompt #338](prompt_screenshots/prompt_338.png)

> oiya saya mau kamu audit menu di beranda /grill-me

#### Prompt #339 — `2026-11-19 20:58:50 WIB` (Step `18693`, Baris Log `18680`)

![Bukti Screenshot Prompt #339](prompt_screenshots/prompt_339.png)

> ini bisa di pakai?

#### Prompt #340 — `2026-11-19 20:59:42 WIB` (Step `18691`, Baris Log `18684`)

![Bukti Screenshot Prompt #340](prompt_screenshots/prompt_340.png)

> oiya saya mau kamu audit menu di beranda /grill-me

#### Prompt #341 — `2026-11-19 21:00:02 WIB` (Step `18691`, Baris Log `18685`)

![Bukti Screenshot Prompt #341](prompt_screenshots/prompt_341.png)

> oiya saya mau kamu audit menu di beranda /grill-me

### Tanggal: `2026-11-22` (7 Prompt)

#### Prompt #342 — `2026-11-22 12:22:40 WIB` (Step `18720`, Baris Log `18713`)

![Bukti Screenshot Prompt #342](prompt_screenshots/prompt_342.png)

> saya mau tanya kamu punya semua log input prompt dari saya kan?

#### Prompt #343 — `2026-11-22 12:31:15 WIB` (Step `18726`, Baris Log `18719`)

![Bukti Screenshot Prompt #343](prompt_screenshots/prompt_343.png)

> log input prompt dari saya ada gak? misal kayak saya ngetik prompt ini apakah ada dan terekam oleh kamu?

#### Prompt #344 — `2026-11-22 12:34:03 WIB` (Step `18736`, Baris Log `18729`)

![Bukti Screenshot Prompt #344](prompt_screenshots/prompt_344.png)

> oke bisakah kamu buat dalam bentuk md yang lebih mudah di baca?

#### Prompt #345 — `2026-11-22 12:40:32 WIB` (Step `18746`, Baris Log `18739`)

![Bukti Screenshot Prompt #345](prompt_screenshots/prompt_345.png)

> bisakah kamu buat ulang versi md dengan tambahan bukti screenshoot dari tiap tiap saya memberikan prompt ke kamu

#### Prompt #346 — `2026-11-22 12:52:06 WIB` (Step `18763`, Baris Log `18756`)

![Bukti Screenshot Prompt #346](prompt_screenshots/prompt_346.png)

> buatkan ss itu aseli dari hasil tangkapan layar saya di antigravity bukan dalam bentuk kartu grafis kayak gini

#### Prompt #347 — `2026-11-22 12:59:08 WIB` (Step `18777`, Baris Log `18770`)

![Bukti Screenshot Prompt #347](prompt_screenshots/prompt_347.png)

> kalau begitu buatkan seperti semula aja rancangan kamu sebelumnya

#### Prompt #348 — `2026-11-22 13:05:18 WIB` (Step `18782`, Baris Log `18775`)

![Bukti Screenshot Prompt #348](prompt_screenshots/prompt_348.png)

> BUAT DALAM BENTUK WORD

