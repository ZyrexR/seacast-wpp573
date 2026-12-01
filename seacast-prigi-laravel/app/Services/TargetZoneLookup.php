<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TargetZoneLookup
{
    public function lookup(mixed $lat, mixed $lon, mixed $date): array
    {
        $result = ['status' => 'unavailable', 'zone' => null, 'protection' => null, 'bycatch_traffic_light' => null, 'prediction_date' => null, 'cell_id' => null, 'match_type' => null, 'distance_km' => null, 'wave_height_m' => null, 'hsi_cakalang' => null, 'hsi_madidihang' => null, 'hsi_tongkol' => null];
        if (!is_numeric($lat) || !is_numeric($lon) || abs((float) $lat) > 90 || abs((float) $lon) > 180 || !$date) {
            return $result;
        }
        try {
            $row = DB::connection('pgsql')->table('canonical_grids as cg')
                ->leftJoin('daily_predictions as dp', function ($join) use ($date) {
                    $join->on('dp.cell_id', '=', 'cg.cell_id')->where('dp.prediction_date', '=', (string) $date);
                })
                ->where('cg.depth_m', '>', 0)
                ->whereRaw('ST_DWithin(cg.geom::geography, ST_SetSRID(ST_MakePoint(?, ?), 4326)::geography, 20000)', [(float) $lon, (float) $lat])
                ->orderByRaw('ST_Distance(cg.geom::geography, ST_SetSRID(ST_MakePoint(?, ?), 4326)::geography)', [(float) $lon, (float) $lat])
                ->orderBy('cg.cell_id')
                ->select('cg.cell_id', 'dp.dom_zone', 'dp.bycatch_traffic_light', 'dp.prediction_date', 'dp.wave_height_m', 'dp.hsi_cakalang', 'dp.hsi_madidihang', 'dp.hsi_tongkol')
                ->selectRaw('ST_Covers(cg.geom, ST_SetSRID(ST_MakePoint(?, ?), 4326)) AS covers_target', [(float) $lon, (float) $lat])
                ->selectRaw('ST_Distance(cg.geom::geography, ST_SetSRID(ST_MakePoint(?, ?), 4326)::geography) / 1000 AS distance_km', [(float) $lon, (float) $lat])
                ->first();
            if (!$row) return $result;
            $result['cell_id'] = $row->cell_id;
            $result['match_type'] = $row->covers_target ? 'inside' : 'nearest';
            $result['distance_km'] = (float) $row->distance_km;
            if (!$row->prediction_date) return $result;
            foreach (['wave_height_m', 'hsi_cakalang', 'hsi_madidihang', 'hsi_tongkol'] as $field) $result[$field] = $row->$field === null ? null : (float) $row->$field;
            $result['prediction_date'] = (string) $row->prediction_date;
            if (!$row->dom_zone) return $result;
            $zone = strtoupper((string) $row->dom_zone);
            if ($zone === 'GENERAL_OCEANIC') $zone = 'GEN';
            if (!preg_match('/^(Z[1-5]|GEN)(?:_|$)/', $zone, $match)) return $result;
            $code = $match[1];
            return array_merge($result, ['status' => 'available', 'zone' => $code, 'protection' => in_array($code, ['Z4', 'Z5'], true) ? $code : null, 'bycatch_traffic_light' => $row->bycatch_traffic_light]);
        } catch (\Throwable $exception) {
            Log::warning('Lookup zonasi target gagal', ['exception' => $exception]);
            return $result;
        }
    }
}
