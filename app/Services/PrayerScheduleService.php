<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Throwable;

class PrayerScheduleService
{
    public const DEFAULT_CITY = 'Pontianak';

    public const DEFAULT_COUNTRY = 'Indonesia';

    private string $dataDirectory;

    public function __construct(?string $dataDirectory = null)
    {
        $this->dataDirectory = $dataDirectory ?? storage_path('app/data');
    }

    /**
     * @return array<string, string>
     */
    public function monthsIndonesian(): array
    {
        return [
            '01' => 'Januari',
            '02' => 'Februari',
            '03' => 'Maret',
            '04' => 'April',
            '05' => 'Mei',
            '06' => 'Juni',
            '07' => 'Juli',
            '08' => 'Agustus',
            '09' => 'September',
            '10' => 'Oktober',
            '11' => 'November',
            '12' => 'Desember',
        ];
    }

    /**
     * Retrieve monthly prayer schedule from local JSON cache or Aladhan API.
     *
     * @return array<int, array<string, string>>
     */
    public function getMonthlySchedule(
        string $month,
        string $year,
        string $city = self::DEFAULT_CITY,
        string $country = self::DEFAULT_COUNTRY,
    ): array {
        $month = str_pad($month, 2, '0', STR_PAD_LEFT);
        $cacheFile = $this->dataDirectory.DIRECTORY_SEPARATOR."prayer_times_{$year}{$month}.json";

        if (File::exists($cacheFile)) {
            $decoded = json_decode((string) File::get($cacheFile), true);
            if (is_array($decoded) && count($decoded) > 0) {
                return Cache::remember(
                    "prayer_times_{$year}_{$month}_".md5($cacheFile),
                    now()->addMinutes(10),
                    fn () => $decoded
                );
            }
        }

        return $this->fetchAndCacheFromApi($city, $country, $month, $year, $cacheFile);
    }

    /**
     * Retrieve today's prayer schedule for Asia/Pontianak.
     *
     * @return array<string, string>
     */
    public function getTodaySchedule(
        string $city = self::DEFAULT_CITY,
        string $country = self::DEFAULT_COUNTRY,
    ): array {
        $now = Carbon::now('Asia/Pontianak');
        $monthly = $this->getMonthlySchedule($now->format('m'), $now->format('Y'), $city, $country);
        $todayFormatted = $now->format('d-m-Y');

        foreach ($monthly as $entry) {
            if (($entry['date'] ?? '') === $todayFormatted) {
                return $entry;
            }
        }

        return [];
    }

    /**
     * @return array<int, array<string, string>>
     */
    private function fetchAndCacheFromApi(
        string $city,
        string $country,
        string $month,
        string $year,
        string $cacheFile,
    ): array {
        try {
            $response = Http::timeout(10)->get(
                "https://api.aladhan.com/v1/calendarByCity/{$year}/{$month}",
                [
                    'city' => $city,
                    'country' => $country,
                    'method' => 20,
                    'school' => 0,
                    'month' => $month,
                    'year' => $year,
                ]
            );

            if (! $response->successful()) {
                return [];
            }

            $payload = $response->json();
            $days = $payload['data'] ?? null;

            if (! is_array($days) || empty($days)) {
                return [];
            }

            $prayerTimes = [];
            foreach ($days as $day) {
                $gregorianDate = $day['date']['gregorian']['date'] ?? null;
                $timings = $day['timings'] ?? null;

                if (! is_string($gregorianDate) || ! is_array($timings)) {
                    continue;
                }

                $timestamp = strtotime($gregorianDate);
                $dayName = $timestamp !== false ? date('l', $timestamp) : '';

                $prayerTimes[] = [
                    'date' => $gregorianDate,
                    'day' => $this->translateDayToIndonesian($dayName),
                    'imsak' => (string) ($timings['Imsak'] ?? ''),
                    'subuh' => (string) ($timings['Fajr'] ?? ''),
                    'dzhuhur' => (string) ($timings['Dhuhr'] ?? ''),
                    'ashar' => (string) ($timings['Asr'] ?? ''),
                    'maghrib' => (string) ($timings['Maghrib'] ?? ''),
                    'isya' => (string) ($timings['Isha'] ?? ''),
                    'location' => $city,
                ];
            }

            if ($prayerTimes !== []) {
                File::ensureDirectoryExists(dirname($cacheFile));
                File::put($cacheFile, json_encode($prayerTimes));
            }

            return $prayerTimes;
        } catch (Throwable) {
            return [];
        }
    }

    private function translateDayToIndonesian(string $englishDay): string
    {
        return match ($englishDay) {
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu',
            default => $englishDay,
        };
    }
}
