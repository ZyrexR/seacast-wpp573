<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\CanonicalGrid;
use App\Models\DailyPrediction;

class PublicPageController extends Controller
{
    public function about()
    {
        $totalCells = CanonicalGrid::count() ?: 8129;
        $latestDate = DailyPrediction::max('prediction_date');
        $hotspotsCount = $latestDate
            ? (DailyPrediction::where('prediction_date', $latestDate)->where('is_hotspot', true)->count() ?: 468)
            : 468;

        return view('public.about', [
            'totalCells' => $totalCells,
            'hotspotsCount' => $hotspotsCount,
            'fleetCount' => '2.087+',
            'portsCount' => 2,
        ]);
    }

    public function science()
    {
        $latestDate = DailyPrediction::max('prediction_date');
        $baseQuery = $latestDate ? DailyPrediction::where('prediction_date', $latestDate) : DailyPrediction::query();

        $hotspotsCount = (clone $baseQuery)->where('is_hotspot', true)->count() ?: 468;
        $avgTongkolHsi = round((clone $baseQuery)->avg('hsi_tongkol') ?? 0.62, 3);
        $avgCakalangHsi = round((clone $baseQuery)->avg('hsi_cakalang') ?? 0.58, 3);
        $avgMadidihangHsi = round((clone $baseQuery)->avg('hsi_madidihang') ?? 0.54, 3);

        return view('public.science', [
            'hotspotsCount' => $hotspotsCount,
            'avgTongkolHsi' => $avgTongkolHsi,
            'avgCakalangHsi' => $avgCakalangHsi,
            'avgMadidihangHsi' => $avgMadidihangHsi,
        ]);
    }

    public function documentation()
    {
        return view('public.documentation');
    }

    public function designSystem()
    {
        return view('public.design-system');
    }

    public function oceanData()
    {
        $totalCells = CanonicalGrid::count() ?: 8129;
        $latestDate = DailyPrediction::max('prediction_date');
        $baseQuery = $latestDate ? DailyPrediction::where('prediction_date', $latestDate) : DailyPrediction::query();

        $avgSst = round((clone $baseQuery)->avg('sst_c') ?? 28.4, 2);
        $avgChla = round((clone $baseQuery)->avg('chla_mg_m3') ?? 0.18, 3);
        $avgWave = round((clone $baseQuery)->avg('wave_height_m') ?? 1.6, 2);
        $avgCurrent = round((clone $baseQuery)->avg('current_velocity_ms') ?? 0.28, 2);
        $latestDate = $latestDate ?? now()->toDateString();

        return view('public.ocean-data', [
            'totalCells' => $totalCells,
            'avgSst' => $avgSst,
            'avgChla' => $avgChla,
            'avgWave' => $avgWave,
            'avgCurrent' => $avgCurrent,
            'latestDate' => $latestDate,
        ]);
    }

    public function platform()
    {
        return view('public.platform.index');
    }

    public function platformDataSources()
    {
        return view('public.platform.data-sources');
    }

    public function platformFeatures()
    {
        return view('public.platform.features');
    }

    public function scienceDom()
    {
        return view('public.science.dom');
    }

    public function scienceMethodology()
    {
        return view('public.science.methodology');
    }

    public function scienceModels()
    {
        return view('public.science.models');
    }
}

