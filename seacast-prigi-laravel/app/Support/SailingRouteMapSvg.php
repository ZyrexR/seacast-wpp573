<?php

namespace App\Support;

use App\Domain\Trip\Services\TripPlanningService;
use App\Models\TripPlan;

final class SailingRouteMapSvg
{
    public static function bounds(float $lat, float $lon, array $port): array
    {
        $aspect = 680 / 330;
        $latitudeScale = max(0.1, cos(deg2rad(($lat + $port['lat']) / 2)));
        $latSpan = max(0.25, abs($lat - $port['lat']) * 1.8, abs($lon - $port['lon']) * 1.8 * $latitudeScale / $aspect);
        $lonSpan = $latSpan * $aspect / $latitudeScale;
        $west = ($lon + $port['lon']) / 2 - $lonSpan / 2;
        $south = ($lat + $port['lat']) / 2 - $latSpan / 2;

        return [$west, $south, $west + $lonSpan, $south + $latSpan];
    }

    public function dataUri(TripPlan $trip, ?array $zoneScreening = null, array $zoneCells = []): ?string
    {
        $svg = $this->svg($trip, $zoneScreening, $zoneCells);

        return $svg === null ? null : 'data:image/svg+xml;base64,'.base64_encode($svg);
    }

    public function svg(TripPlan $trip, ?array $zoneScreening = null, array $zoneCells = []): ?string
    {
        $port = TripPlanningService::PORTS[$trip->port_code] ?? null;
        $lat = $trip->getAttributes()['target_lat'] ?? null;
        $lon = $trip->getAttributes()['target_lon'] ?? null;
        if (!$port || !is_numeric($lat) || !is_numeric($lon) || !is_finite((float) $lat) || !is_finite((float) $lon)
            || abs((float) $lat) > 90 || abs((float) $lon) > 180) {
            return null;
        }

        $lat = (float) $lat;
        $lon = (float) $lon;
        [$west, $south, $east, $north] = self::bounds($lat, $lon, $port);
        $lonSpan = $east - $west; $latSpan = $north - $south;
        $x = static fn (float $longitude): float => 60 + ($longitude - $west) / $lonSpan * 680;
        $background = app(SailingMapTiles::class)->background($west, $south, $east, $north);
        $mercator = static fn (float $latitude): float => log(tan(M_PI / 4 + deg2rad(max(-85, min(85, $latitude))) / 2));
        $northY = $mercator($north); $southY = $mercator($south);
        $y = $background
            ? static fn (float $latitude): float => 20 + ($northY - $mercator($latitude)) / ($northY - $southY) * 330
            : static fn (float $latitude): float => 20 + ($north - $latitude) / $latSpan * 330;
        $f = static fn (float $value): string => number_format($value, 2, '.', '');
        $escape = static fn (string $text): string => htmlspecialchars($text, ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $longitudeLabel = static fn (float $value): string => SeacastFormat::decimal(abs($value), 2).'°'.($value < 0 ? 'BB' : 'BT');
        $latitudeLabel = static fn (float $value): string => SeacastFormat::decimal(abs($value), 2).'°'.($value < 0 ? 'LS' : 'LU');

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="760" height="430" viewBox="0 0 760 430">';
        $svg .= '<rect width="760" height="430" fill="#ffffff"/><rect x="60" y="20" width="680" height="330" fill="#eaf4f7" stroke="#1e293b"/>';
        if ($background) $svg .= '<image x="60" y="20" width="680" height="330" href="'.$background.'"/>';

        if (!$background) {
            $data = @file_get_contents(resource_path('data/south-java-coastline.json'));
            $coast = $data === false ? [] : (json_decode($data, true)['coordinates'] ?? []);
            foreach ($coast as $line) {
                for ($i = 1; $i < count($line); $i++) {
                    [$a, $b] = [$line[$i - 1], $line[$i]];
                    $dx = $b[0] - $a[0]; $dy = $b[1] - $a[1]; $lo = 0.0; $hi = 1.0;
                    foreach ([[-$dx, $a[0] - $west], [$dx, $east - $a[0]], [-$dy, $a[1] - $south], [$dy, $north - $a[1]]] as [$p, $q]) {
                        if ($p == 0.0) { if ($q < 0) { $lo = 2; break; } continue; }
                        $r = $q / $p;
                        if ($p < 0) $lo = max($lo, $r); else $hi = min($hi, $r);
                    }
                    if ($lo <= $hi) $svg .= '<line x1="'.$f($x($a[0] + $lo * $dx)).'" y1="'.$f($y($a[1] + $lo * $dy)).'" x2="'.$f($x($a[0] + $hi * $dx)).'" y2="'.$f($y($a[1] + $hi * $dy)).'" stroke="#333333" stroke-width="1.5"/>';
                }
            }
        }

        foreach ($zoneCells as $cell) {
            $geom = json_decode($cell->geometry ?? '', true);
            $polygons = ($geom['type'] ?? '') === 'Polygon' ? [$geom['coordinates']] : (($geom['type'] ?? '') === 'MultiPolygon' ? $geom['coordinates'] : []);
            foreach ($polygons as $polygon) {
                $points = [];
                foreach ($polygon[0] ?? [] as $point) $points[] = $f($x((float) $point[0])).','.$f($y((float) $point[1]));
                if (count($points) >= 3) {
                    $isZ4 = str_starts_with((string) $cell->dom_zone, 'Z4');
                    $svg .= '<polygon points="'.implode(' ', $points).'" fill="'.($isZ4 ? '#e11d48' : '#f59e0b').'" fill-opacity="0.3" stroke="#111111" stroke-width="1" stroke-dasharray="'.($isZ4 ? '2 2' : '6 3').'"/>';
                }
            }
        }
        for ($i = 0; $i <= 2; $i++) {
            $gx = 60 + 680 * $i / 2;
            $gy = 20 + 330 * $i / 2;
            $svg .= '<line x1="'.$f($gx).'" y1="20" x2="'.$f($gx).'" y2="350" stroke="#aabac0" stroke-width="0.5"/>';
            $svg .= '<line x1="60" y1="'.$f($gy).'" x2="740" y2="'.$f($gy).'" stroke="#aabac0" stroke-width="0.5"/>';
            $anchor = $i === 0 ? 'start' : ($i === 2 ? 'end' : 'middle');
            $svg .= '<text x="'.$f($gx).'" y="368" text-anchor="'.$anchor.'" font-size="11">'.$escape($longitudeLabel($west + $lonSpan * $i / 2)).'</text>';
            $gridLat = $background ? rad2deg(2 * atan(exp($northY - ($northY - $southY) * $i / 2)) - M_PI / 2) : $north - $latSpan * $i / 2;
            $svg .= '<text x="55" y="'.$f(max(30, min(347, $gy + 3))).'" text-anchor="end" font-size="10">'.$escape($latitudeLabel($gridLat)).'</text>';
        }

        foreach (['PPN_PRIGI' => 'Prigi', 'PPS_CILACAP' => 'Cilacap'] as $code => $name) {
            $reference = TripPlanningService::PORTS[$code];
            if ($reference['lon'] >= $west && $reference['lon'] <= $east && $reference['lat'] >= $south && $reference['lat'] <= $north) {
                $svg .= '<circle cx="'.$f($x($reference['lon'])).'" cy="'.$f($y($reference['lat'])).'" r="2" fill="#222222"/>';
                $svg .= '<text x="'.$f(max(63, min(690, $x($reference['lon']) + 7))).'" y="'.$f(max(32, min(344, $y($reference['lat']) - 7))).'" font-size="11">'.$name.'</text>';
            }
        }

        $zone = strtoupper((string) ($zoneScreening['zone'] ?? ''));
        $wave = strtoupper((string) ($trip->wave_status ?? ''));
        $risk = str_starts_with($zone, 'Z4') ? 'ZONA Z4' : (str_starts_with($zone, 'Z5') ? 'Z5 BYCATCH' : (in_array($wave, ['CAUTION', 'WASPADA'], true) ? 'GELOMBANG WASPADA' : (in_array($wave, ['DANGER', 'BAHAYA', 'BAHAYA GELOMBANG EKSTREM'], true) ? 'GELOMBANG BAHAYA' : '')));
        $px = $x($port['lon']); $py = $y($port['lat']); $tx = $x($lon); $ty = $y($lat);
        $angle = atan2($ty - $py, $tx - $px);
        $ax = $px + ($tx - $px) * 0.65; $ay = $py + ($ty - $py) * 0.65;
        $arrow = $f($ax).','.$f($ay).' '.$f($ax - 9 * cos($angle - 0.45)).','.$f($ay - 9 * sin($angle - 0.45)).' '.$f($ax - 9 * cos($angle + 0.45)).','.$f($ay - 9 * sin($angle + 0.45));
        $svg .= '<line x1="'.$f($px).'" y1="'.$f($py).'" x2="'.$f($tx).'" y2="'.$f($ty).'" stroke="#111111" stroke-width="'.($risk ? '3' : '2').'" stroke-dasharray="'.($risk ? '7 4' : '3 2').'"/>';
        $svg .= '<polygon points="'.$arrow.'" fill="#111111"/><rect x="'.$f($px - 4).'" y="'.$f($py - 4).'" width="8" height="8" fill="#ffffff" stroke="#111111" stroke-width="2"/>';
        $svg .= '<circle cx="'.$f($tx).'" cy="'.$f($ty).'" r="6" fill="#ffffff" stroke="#111111" stroke-width="2"/><line x1="'.$f($tx - 9).'" y1="'.$f($ty).'" x2="'.$f($tx + 9).'" y2="'.$f($ty).'" stroke="#111111"/><line x1="'.$f($tx).'" y1="'.$f($ty - 9).'" x2="'.$f($tx).'" y2="'.$f($ty + 9).'" stroke="#111111"/>';
        $svg .= '<rect x="704" y="27" width="25" height="32" fill="#ffffff"/><text x="711" y="40" font-size="13" font-weight="bold">U</text><line x1="715" y1="53" x2="715" y2="42" stroke="#111111" stroke-width="2"/>';
        $scaleNm = $lonSpan * cos(deg2rad(($north + $south) / 2)) * 60 * 100 / 680;
        $svg .= '<rect x="65" y="327" width="120" height="19" fill="#ffffff"/><line x1="72" y1="340" x2="172" y2="340" stroke="#111111" stroke-width="2"/><line x1="72" y1="337" x2="72" y2="343" stroke="#111111"/><line x1="172" y1="337" x2="172" y2="343" stroke="#111111"/><text x="122" y="336" text-anchor="middle" font-size="10">'.$escape(SeacastFormat::decimal($scaleNm, 1).' NM').'</text>';
        $zoneLabel = ($zoneScreening['status'] ?? '') === 'available' ? 'ZONA TARGET '.$zone : 'ZONA TARGET BELUM TERSEDIA';
        $svg .= '<rect x="60" y="379" width="8" height="8" fill="#fff" stroke="#111"/><text x="73" y="387" font-size="10">Pelabuhan</text><circle cx="154" cy="383" r="4" fill="#fff" stroke="#111"/><text x="163" y="387" font-size="10">Target</text>';
        $svg .= '<line x1="215" y1="383" x2="235" y2="383" stroke="#111" stroke-width="2" stroke-dasharray="2 2"/><text x="240" y="387" font-size="10">Z4</text><line x1="270" y1="383" x2="290" y2="383" stroke="#111" stroke-width="2" stroke-dasharray="6 3"/><text x="295" y="387" font-size="10">Z5</text>';
        $svg .= '<rect x="330" y="374" width="215" height="19" fill="#ffffff" stroke="#333333"/><text x="337" y="387" font-size="10" font-weight="bold">'.$escape($zoneLabel).'</text><text x="550" y="387" font-size="10" font-weight="bold">'.$escape($risk).'</text>';
        $svg .= '<text x="60" y="410" font-size="10">'.($background ? 'Basemap: Esri, USGS, NOAA, Garmin, OpenStreetMap; bukan peta navigasi.' : 'Garis pantai Natural Earth 1:10m; bukan peta navigasi.').'</text></svg>';

        return $svg;
    }
}
