<?php

namespace App\Services;

use App\Models\StoreSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

class DeliveryFee
{
    public const LAT = -1.6416138;
    public const LNG = 103.614928;
    public const MAX_KM = 8;

    /** @return array{km: float, fee: int} */
    public function quote(float $lat, float $lng): array
    {
        $url = sprintf('https://router.project-osrm.org/route/v1/driving/%F,%F;%F,%F', self::LNG, self::LAT, $lng, $lat);
        try {
            $meters = Http::timeout(8)->get($url, ['overview' => 'false'])->json('routes.0.distance');
        } catch (\Throwable $e) {
            $meters = null;
        }
        if ($meters === null) {
            $this->fail('Jarak belum bisa dihitung. Coba lagi atau pilih ambil sendiri.');
        }

        $km = round($meters / 1000, 1);
        if ($km > self::MAX_KM) {
            $this->fail("Jarak {$km} km, melebihi batas ".self::MAX_KM.' km. Silakan ambil sendiri.');
        }

        $fee = 8000 + (int) ceil(max(0, $km - 2)) * 2500;
        $hour = now('Asia/Jakarta')->hour;
        if (($hour >= 11 && $hour < 13) || ($hour >= 17 && $hour < 20)) {
            $fee += 3000; // jam sibuk
        }
        if (StoreSetting::get('is_raining', '0') === '1') {
            $fee += 3000;
        }

        return ['km' => $km, 'fee' => $fee];
    }

    private function fail(string $message): never
    {
        throw ValidationException::withMessages(['location' => $message]);
    }
}
