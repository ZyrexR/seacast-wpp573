<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Domain\Trip\Services\TripPlanningService;
use App\Services\BmkgGridForecastService;
use App\Models\CanonicalGrid;
use App\Models\DailyPrediction;
use App\Models\TripPlan;
use App\Support\SailingRouteMapSvg;
use App\Services\TargetZoneLookup;
use App\Services\LatestPredictionDateService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TripPlannerController extends Controller
{
    public function __construct(
        protected TripPlanningService $plannerService,
        protected BmkgGridForecastService $gridForecast
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $predictionRange = DailyPrediction::query()->selectRaw('min(prediction_date) as min_date, max(prediction_date) as max_date')->first();

        // Defaults from query params (e.g. from DPI Radar shortcut)
        $initialTarget = [
            'port_code' => $request->query('port', 'PPN_PRIGI'),
            'cell_id' => $request->query('cell_id'),
            'dom_zone' => $request->query('dom_zone'),
            'bycatch_traffic_light' => $request->query('bycatch_traffic_light'),
            'vessel_name' => $request->query('vessel_name', $user->name ? "KM {$user->name}" : 'KM Nelayan Bahari'),
            'skipper_name' => $request->query('skipper_name', $user->name ?? 'Nakhoda Sukirno'),
            'gt_class' => $request->query('gt_class', '< 10 GT'),
            'target_commodity' => $this->canonicalCommodity((string)$request->query('species', 'Cakalang')),
            'target_lat' => (float)$request->query('lat', -8.4500),
            'target_lon' => (float)$request->query('lon', 111.7500),
            'departure_date' => $request->query('date', $predictionRange->max_date ?? date('Y-m-d')),
            'trip_days' => max(1, min(14, (int)$request->query('trip_days', 1))),
            'vessel_readiness' => $request->query('vessel_readiness', 'OPTIMAL'),
            'fuel_type' => TripPlanningService::fuelTypeForGtClass($request->query('gt_class', '< 10 GT')),
        ];

        // Initial calculation
        $initialPlan = $this->planWithPrediction($initialTarget);

        // User's own trip history
        $myTrips = TripPlan::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        // Port Admin / Syahbandar Logbook (Review Focus 5: Port-scoped admin access)
        $adminLogbook = null;
        if ($user->isAdmin() || $user->hasRole('syahbandar') || $user->hasRole('peneliti')) {
            $logQuery = TripPlan::with('user')->orderBy('departure_date', 'desc')->orderBy('id', 'desc');

            // If user has specific port affiliation
            if ($user->hasRole('syahbandar') && str_contains(strtolower($user->name . $user->email), 'cilacap')) {
                $logQuery->where('port_code', 'PPS_CILACAP');
            } elseif ($user->hasRole('syahbandar') && str_contains(strtolower($user->name . $user->email), 'prigi')) {
                $logQuery->where('port_code', 'PPN_PRIGI');
            }

            $adminLogbook = $logQuery->take(100)->get();
        }

        return view('dashboard.trip-planner', [
            'ports' => TripPlanningService::availablePorts(),
            'gtSpecs' => TripPlanningService::GT_SPECS,
            'commodityPrices' => TripPlanningService::COMMODITY_PRICES,
            'gridCellCount' => CanonicalGrid::count(),
            'initialTarget' => $initialTarget,
            'initialPlan' => $initialPlan,
            'predictionRange' => ['min' => $predictionRange->min_date, 'max' => $predictionRange->max_date],
            'myTrips' => $myTrips,
            'adminLogbook' => $adminLogbook,
        ]);
    }

    public function calculate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'port_code' => 'required|string',
            'gt_class' => 'required|string',
            'target_commodity' => 'required|string',
            'target_lat' => 'required|numeric',
            'target_lon' => 'required|numeric',
            'cell_id' => 'nullable|string|max:100',
            'departure_date' => 'required|date',
            'hsi_score' => 'nullable|numeric|between:0,1',
            'wave_height_m' => 'nullable|numeric|min:0',
            'trip_days' => 'sometimes|integer|between:1,14',
            'vessel_readiness' => 'sometimes|in:OPTIMAL,CUKUP,TERBATAS',
            'fuel_type' => 'sometimes|in:SUBSIDIZED,NON_SUBSIDIZED',
            'vessel_name' => 'nullable|string',
            'skipper_name' => 'nullable|string',
        ]);

        $plan = $this->planWithPrediction($validated);

        return response()->json($plan);
    }

    public function recommendations(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'port_code' => 'sometimes|string',
            'gt_class' => 'sometimes|string',
            'target_commodity' => 'sometimes|string',
            'departure_date' => 'sometimes|date',
            'trip_days' => 'sometimes|integer|between:1,14',
            'vessel_readiness' => 'sometimes|in:OPTIMAL,CUKUP,TERBATAS',
            'fuel_type' => 'sometimes|in:SUBSIDIZED,NON_SUBSIDIZED',
        ]);

        [$date, $recommendations] = $this->computeTopRecommendations($validated);

        return response()->json([
            'prediction_date' => $date,
            'count' => count($recommendations),
            'estimate_source' => 'FORMULA_SCENARIO',
            'spatial_evidence_level' => 'PROXY_HSI',
            'recommendations' => $recommendations,
        ]);
    }

    public function exportRecommendationsGpx(Request $request): Response
    {
        $validated = $request->validate([
            'port_code' => 'sometimes|string',
            'gt_class' => 'sometimes|string',
            'target_commodity' => 'sometimes|string',
            'departure_date' => 'sometimes|date',
            'trip_days' => 'sometimes|integer|between:1,14',
            'vessel_readiness' => 'sometimes|in:OPTIMAL,CUKUP,TERBATAS',
            'fuel_type' => 'sometimes|in:SUBSIDIZED,NON_SUBSIDIZED',
        ]);

        [$date, $recommendations] = $this->computeTopRecommendations($validated);
        $gpx = $this->plannerService->exportWaypointsGpx($recommendations, [
            'title' => 'SEACAST Top-5 Waypoints (' . ($validated['port_code'] ?? 'PPN_PRIGI') . ')',
            'date' => $date ?? date('Y-m-d'),
        ]);

        $filename = 'seacast-top5-waypoints-' . ($date ?? date('Y-m-d')) . '.gpx';

        return response($gpx, 200, [
            'Content-Type' => 'application/gpx+xml; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'port_code' => 'required|string',
            'vessel_name' => 'required|string|max:100',
            'skipper_name' => 'required|string|max:100',
            'gt_class' => 'required|string',
            'target_commodity' => 'required|string',
            'target_lat' => 'required|numeric',
            'target_lon' => 'required|numeric',
            'cell_id' => 'nullable|string|max:100',
            'departure_date' => 'required|date',
            'hsi_score' => 'nullable|numeric|between:0,1',
            'wave_height_m' => 'nullable|numeric|min:0',
            'trip_days' => 'sometimes|integer|between:1,14',
            'vessel_readiness' => 'sometimes|in:OPTIMAL,CUKUP,TERBATAS',
            'fuel_type' => 'sometimes|in:SUBSIDIZED,NON_SUBSIDIZED',
            'notes' => 'nullable|string|max:500',
        ]);

        $calculated = $this->planWithPrediction($validated);
        if (!$calculated['prediction_available']) {
            throw \Illuminate\Validation\ValidationException::withMessages(['departure_date' => 'Data gelombang atau HSI belum tersedia untuk titik dan tanggal ini. Pilih tanggal dengan data prakiraan.']);
        }

        $trip = TripPlan::create([
            'user_id' => $request->user()?->id,
            'reference_no' => $calculated['reference_no'],
            'port_code' => $calculated['port']['code'],
            'port_name' => $calculated['port']['name'],
            'vessel_name' => $calculated['vessel_name'],
            'skipper_name' => $calculated['skipper_name'],
            'gt_class' => $calculated['gt_class'],
            'gear_code' => $calculated['gear_code'],
            'gear_name' => $calculated['gear_name'],
            'departure_date' => $calculated['departure_date'],
            'target_commodity' => $calculated['target_commodity'],
            'target_lat' => $calculated['target_coordinates']['lat_dec'],
            'target_lon' => $calculated['target_coordinates']['lon_dec'],
            'target_dms' => $calculated['target_coordinates']['dms'],
            'distance_nm' => $calculated['navigation']['distance_nm'],
            'bearing_degrees' => $calculated['navigation']['bearing_degrees'],
            'compass_direction' => $calculated['navigation']['compass_direction'],
            'base_fuel_liters' => $calculated['fuel']['base_fuel_liters'],
            'safety_reserve_liters' => $calculated['fuel']['safety_reserve_liters'],
            'total_fuel_liters' => $calculated['fuel']['total_fuel_liters'],
            'total_fuel_cost_rp' => $calculated['fuel']['total_fuel_cost_rp'],
            'projected_catch_kg' => $calculated['catch_projection']['projected_kg'],
            'gross_revenue_rp' => $calculated['catch_projection']['gross_revenue_rp'],
            'net_profit_rp' => $calculated['economics']['net_profit_rp'],
            'wave_height_m' => $calculated['wave_safety']['wave_height_m'],
            'wave_status' => $calculated['wave_safety']['status'],
            'permen_kp_status' => $calculated['permen_kp']['status'],
            'moon_phase_name' => $calculated['moon_phase']['phase_name'],
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('dashboard.trip-planner')
            ->with('success', "Rencana pelayaran berhasil disimpan dengan Nomor Referensi resmi: {$trip->reference_no}.");
    }

    public function downloadPdf(string $id)
    {
        $query = TripPlan::where('reference_no', $id);
        if (ctype_digit($id)) {
            $query->orWhere('id', (int) $id);
        }
        $trip = $query->firstOrFail();

        $user = auth()->user();
        abort_unless($user && ($user->isAdmin() || ($trip->user_id !== null && (string) $trip->user_id === (string) $user->id)), 403, 'Anda tidak memiliki akses ke dokumen rencana melaut ini.');

        $fontDir = storage_path('fonts');
        if (!is_dir($fontDir)) {
            @mkdir($fontDir, 0775, true);
        }

        $zoneScreening = app(TargetZoneLookup::class)->lookup($trip->target_lat, $trip->target_lon, $trip->departure_date?->format('Y-m-d'));
        $hsiKey = $this->hsiField($trip->target_commodity);
        $referenceHsi = $zoneScreening[$hsiKey] ?? null;
        $zoneCells = $this->mapZoneCells($trip);
        $pdf = Pdf::loadView('pdf.sailing-advisory', [
            'trip' => $trip,
            'zoneScreening' => $zoneScreening,
            'referenceHsi' => $referenceHsi,
            'routeMapDataUri' => app(SailingRouteMapSvg::class)->dataUri($trip, $zoneScreening, $zoneCells),
        ]);

        $pdf->setOption('isFontSubsettingEnabled', true);
        $pdf->setPaper('a4', 'portrait');
        $pdf->render();
        $canvas = $pdf->getDomPDF()->getCanvas();
        $font = $pdf->getDomPDF()->getFontMetrics()->getFont('DejaVu Sans', 'normal');
        $canvas->page_text(480, 818, 'Halaman {PAGE_NUM} dari {PAGE_COUNT}', $font, 7, [0.25, 0.3, 0.35]);

        $filename = "Sailing-Advisory-{$trip->reference_no}.pdf";

        return $pdf->stream($filename);
    }

    private function mapZoneCells(TripPlan $trip): array
    {
        $port = TripPlanningService::PORTS[$trip->port_code] ?? null;
        $lat = $trip->getAttributes()['target_lat'] ?? null;
        $lon = $trip->getAttributes()['target_lon'] ?? null;
        if (!$port || !is_numeric($lat) || !is_numeric($lon) || abs((float) $lat) > 90 || abs((float) $lon) > 180 || !$trip->departure_date) return [];
        $lat = (float) $lat; $lon = (float) $lon;
        [$west, $south, $east, $north] = SailingRouteMapSvg::bounds($lat, $lon, $port);
        try {
            return DB::connection('pgsql')->table('daily_predictions as dp')
                ->join('canonical_grids as cg', 'cg.cell_id', '=', 'dp.cell_id')
                ->where('dp.prediction_date', $trip->departure_date->format('Y-m-d'))
                ->where(function ($query) { $query->where('dp.dom_zone', 'like', 'Z4%')->orWhere('dp.dom_zone', 'like', 'Z5%'); })
                ->whereRaw('cg.geom && ST_MakeEnvelope(?, ?, ?, ?, 4326)', [$west, $south, $east, $north])
                ->selectRaw('dp.dom_zone, ST_AsGeoJSON(ST_Intersection(cg.geom, ST_MakeEnvelope(?, ?, ?, ?, 4326))) as geometry', [$west, $south, $east, $north])
                ->limit(200)->get()->all();
        } catch (\Throwable $exception) {
            report($exception);
            return [];
        }
    }

    private function hsiField(string $commodity): string
    {
        return match ($this->canonicalCommodity($commodity)) {
            'tuna_sirip_kuning' => 'hsi_madidihang',
            'tongkol_krai' => 'hsi_tongkol',
            default => 'hsi_cakalang',
        };
    }

    private function planWithPrediction(array $params): array
    {
        $cell = app(TargetZoneLookup::class)->lookup($params['target_lat'], $params['target_lon'], $params['departure_date']);
        $hsi = $cell[$this->hsiField((string) $params['target_commodity'])] ?? null;
        $wave = $cell['wave_height_m'] ?? null;
        $available = $hsi !== null && $wave !== null;
        $params['hsi_score'] = $hsi ?? 0;
        $params['wave_height_m'] = $wave ?? 0;
        $params['cell_id'] = $cell['cell_id'] ?? null;
        $params['wave_source'] = $wave === null ? 'UNAVAILABLE' : 'DAILY_PREDICTION_CELL';
        $plan = $this->plannerService->generateCompleteTripPlan($params);
        $plan['zone_screening'] = $cell;
        $plan['prediction_available'] = $available;
        if ($wave === null) {
            $plan['wave_safety'] = ['status' => 'UNAVAILABLE', 'status_label' => 'Belum tersedia', 'wave_height_m' => null, 'is_safe_to_sail' => false, 'advice' => 'Data prakiraan belum tersedia.'];
            $plan['readiness_status'] = 'SIAP_DENGAN_CATATAN';
        }
        if ($hsi === null) {
            foreach (['hsi_score', 'hsi_category', 'projected_kg', 'gross_revenue_rp'] as $key) $plan['catch_projection'][$key] = null;
            foreach (['gross_revenue_rp', 'net_profit_rp', 'roi_pct'] as $key) $plan['economics'][$key] = null;
        }
        return $plan;
    }

    private function withDepartureForecast(array $params): array
    {
        try {
            $date = \Carbon\Carbon::parse($params['departure_date'], 'Asia/Jakarta')->startOfDay();
            $today = now('Asia/Jakarta')->startOfDay();
            if ($date->lessThan($today) || $date->greaterThan($today->copy()->addDays(7))) {
                $params['wave_source'] = 'UNVERIFIED_INPUT';
                return $params;
            }

            $departure = $date->copy()->setTime(7, 0)->utc();
            if ($date->isSameDay($today) && $departure->lessThan(now('UTC'))) {
                $departure = now('UTC');
            }
            $forecast = $this->gridForecast->forecast(
                (float)$params['target_lat'], (float)$params['target_lon'], $departure
            );
            if ($forecast !== null && isset($forecast['wave_height_m'], $forecast['forecast_at']) &&
                \Carbon\Carbon::parse($forecast['forecast_at'])->setTimezone('Asia/Jakarta')->isSameDay($date)) {
                $params['wave_height_m'] = (float)$forecast['wave_height_m'];
                $params['wave_source'] = 'BMKG_INAWAVES_POINT_FORECAST';
                $params['weather_forecast'] = $forecast;
                return $params;
            }
        } catch (\Throwable $exception) {
            report($exception);
        }

        $params['wave_source'] = 'UNVERIFIED_INPUT';
        return $params;
    }

    private function computeTopRecommendations(array $params): array
    {
        $latestDate = null;
        $candidates = [];

        try {
            $latestDate = $params['departure_date'] ?? app(LatestPredictionDateService::class)->latest();
            if ($latestDate !== null) {
                $commKey = str_replace([' ', '-'], '_', strtolower((string) ($params['target_commodity'] ?? 'Cakalang')));
                $orderCol = match ($commKey) {
                    'tuna_sirip_kuning', 'madidihang' => 'dp.hsi_madidihang',
                    'tongkol', 'tongkol_krai', 'tongkol_lisong' => 'dp.hsi_tongkol',
                    default => 'dp.hsi_cakalang',
                };

                $candidates = DB::connection('pgsql')
                    ->table('daily_predictions as dp')
                    ->join('canonical_grids as cg', 'dp.cell_id', '=', 'cg.cell_id')
                    ->where('dp.prediction_date', $latestDate)
                    ->where('cg.depth_m', '>', 0)
                    ->orderByDesc($orderCol)
                    ->limit(250)
                    ->get([
                        'dp.cell_id',
                        'cg.center_lat',
                        'cg.center_lon',
                        'cg.depth_m',
                        'dp.hsi_cakalang',
                        'dp.hsi_madidihang',
                        'dp.hsi_tongkol',
                        'dp.wave_height_m',
                        'dp.bycatch_traffic_light',
                    ])
                    ->all();
            }
        } catch (\Throwable $e) {
            report($e);
        }

        $recommendations = $this->plannerService->recommendTopCells($params, $candidates, 5);

        return [$latestDate, $recommendations];
    }

    private function canonicalCommodity(string $species): string
    {
        return match (str_replace([' ', '-'], '_', strtolower(trim($species)))) {
            'tuna_sirip_kuning', 'madidihang' => 'tuna_sirip_kuning',
            'tongkol', 'tongkol_krai', 'tongkol_lisong' => 'tongkol_krai',
            default => 'Cakalang',
        };
    }
}
