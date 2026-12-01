<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
{
    protected $fillable = [
        'name',
        'guard_name',
        'description',
        'icon',
        'color',
        'position',
    ];

    // Background color
    public function getBgColorAttribute(): string
    {
        return preg_match('/^#[0-9a-fA-F]{6}$/', (string) $this->color)
            ? strtolower($this->color)
            : '#e2e8e5';
    }

    // Foreground color
    public function getFgColorAttribute(): string
    {
        [$r, $g, $b] = sscanf($this->bg_color, '#%02x%02x%02x');

        $luminance = (0.299 * $r + 0.587 * $g + 0.114 * $b) / 255;

        if ($luminance < 0.5) {
            return '#ffffff';
        }

        [$h, $s] = self::rgbToHsl($r, $g, $b);

        return self::hslToHex($h, $s, 0.22);
    }

    // CSS color variables
    public function getColorStyleAttribute(): string
    {
        return "--u-bg: {$this->bg_color}; --u-fg: {$this->fg_color};";
    }

    // RGB to HSL
    private static function rgbToHsl(int $r, int $g, int $b): array
    {
        $r /= 255;
        $g /= 255;
        $b /= 255;

        $max = max($r, $g, $b);
        $min = min($r, $g, $b);
        $l = ($max + $min) / 2;

        if ($max == $min) {
            return [0.0, 0.0, $l];
        }

        $d = $max - $min;

        $s = $l > 0.5
            ? $d / (2 - $max - $min)
            : $d / ($max + $min);

        $h = match (true) {
            $max == $r => ($g - $b) / $d + ($g < $b ? 6 : 0),
            $max == $g => ($b - $r) / $d + 2,
            default => ($r - $g) / $d + 4,
        } / 6;

        return [$h, $s, $l];
    }

    // HSL to HEX
    private static function hslToHex(float $h, float $s, float $l): string
    {
        $q = $l < 0.5
            ? $l * (1 + $s)
            : $l + $s - $l * $s;

        $p = 2 * $l - $q;

        $f = function (float $t) use ($p, $q) {
            if ($t < 0) {
                $t += 1;
            }

            if ($t > 1) {
                $t -= 1;
            }

            if ($t < 1 / 6) {
                return $p + ($q - $p) * 6 * $t;
            }

            if ($t < 1 / 2) {
                return $q;
            }

            if ($t < 2 / 3) {
                return $p + ($q - $p) * (2 / 3 - $t) * 6;
            }

            return $p;
        };

        return sprintf(
            '#%02x%02x%02x',
            round($f($h + 1 / 3) * 255),
            round($f($h) * 255),
            round($f($h - 1 / 3) * 255)
        );
    }
}