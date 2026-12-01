<?php

namespace App\Support;

final class SailingMapTiles
{
    public function background(float $west, float $south, float $east, float $north): ?string
    {
        if (!extension_loaded('gd') || $west < -180 || $east > 180 || $south < -85 || $north > 85) return null;
        $mercator = static fn (float $lat): float => (1 - asinh(tan(deg2rad($lat))) / M_PI) / 2;
        $left = ($west + 180) / 360; $right = ($east + 180) / 360;
        $top = $mercator($north); $bottom = $mercator($south);
        $zoom = 0;
        for ($z = 1; $z <= 14; $z++) {
            if (($right - $left) * 256 * (2 ** $z) > 1800 || ($bottom - $top) * 256 * (2 ** $z) > 900) break;
            $zoom = $z;
        }
        $n = 2 ** $zoom;
        $x0 = max(0, (int) floor($left * $n)); $x1 = min($n - 1, (int) floor($right * $n));
        $y0 = max(0, (int) floor($top * $n)); $y1 = min($n - 1, (int) floor($bottom * $n));
        if (($x1 - $x0 + 1) * ($y1 - $y0 + 1) > 36) return null;
        $canvas = imagecreatetruecolor(($x1 - $x0 + 1) * 256, ($y1 - $y0 + 1) * 256);
        if (!$canvas) return null;
        try {
            for ($x = $x0; $x <= $x1; $x++) {
                for ($y = $y0; $y <= $y1; $y++) {
                    $path = storage_path("app/cache/map-tiles/esri-topo/$zoom/$x/$y.png");
                    $bytes = is_file($path) ? @file_get_contents($path) : false;
                    $tile = $bytes === false ? false : $this->decodeTile($bytes);
                    if (!$tile) {
                        $context = stream_context_create(['http' => ['timeout' => 4, 'header' => "User-Agent: SEACAST-Prigi/1.0 PDF map\r\nAccept: image/png,image/jpeg\r\n"]]);
                        $bytes = @file_get_contents("https://server.arcgisonline.com/ArcGIS/rest/services/World_Topo_Map/MapServer/tile/$zoom/$y/$x", false, $context);
                        $status = 0; $contentType = '';
                        foreach ($http_response_header ?? [] as $header) {
                            if (preg_match('~^HTTP/\S+\s+(\d{3})~i', $header, $match)) { $status = (int) $match[1]; $contentType = ''; }
                            elseif (preg_match('~^Content-Type:\s*([^;\s]+)~i', $header, $match)) $contentType = strtolower($match[1]);
                        }
                        $tile = $bytes !== false && $status === 200 && in_array($contentType, ['image/png', 'image/jpeg'], true) ? $this->decodeTile($bytes) : false;
                        if (!$tile) return null;
                        $directory = dirname($path);
                        if ((is_dir($directory) || @mkdir($directory, 0775, true)) && is_writable($directory)) @file_put_contents($path, $bytes, LOCK_EX);
                    }
                    imagecopy($canvas, $tile, ($x - $x0) * 256, ($y - $y0) * 256, 0, 0, 256, 256);
                    imagedestroy($tile);
                }
            }
            $result = imagecreatetruecolor(1360, 660);
            if (!$result) return null;
            try {
                imagecopyresampled($result, $canvas, 0, 0, (int) round(($left * $n - $x0) * 256), (int) round(($top * $n - $y0) * 256), 1360, 660, max(1, (int) round(($right - $left) * $n * 256)), max(1, (int) round(($bottom - $top) * $n * 256)));
                ob_start(); imagejpeg($result, null, 83); $jpeg = ob_get_clean();
                return $jpeg ? 'data:image/jpeg;base64,'.base64_encode($jpeg) : null;
            } finally { imagedestroy($result); }
        } finally { imagedestroy($canvas); }
    }

    private function decodeTile(string $bytes): \GdImage|false
    {
        if (strlen($bytes) < 1500) return false;
        $info = @getimagesizefromstring($bytes);
        if (!$info || $info[0] !== 256 || $info[1] !== 256 || !in_array($info['mime'] ?? '', ['image/png', 'image/jpeg'], true)) return false;

        return @imagecreatefromstring($bytes);
    }
}
