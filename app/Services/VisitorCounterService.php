<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\File;

class VisitorCounterService
{
    private string $jsonPath;

    public function __construct(?string $jsonPath = null)
    {
        $this->jsonPath = $jsonPath ?? storage_path('app/data/visitor_data.json');
    }

    /**
     * Atomically increment today's visit count and return today, yesterday, and total counts.
     *
     * @return array{today: int, yesterday: int, total: int}
     */
    public function recordVisit(): array
    {
        File::ensureDirectoryExists(dirname($this->jsonPath));

        $now = Carbon::now('Asia/Pontianak');
        $todayKey = $now->format('Ymd');
        $yesterdayKey = $now->copy()->subDay()->format('Ymd');

        $handle = fopen($this->jsonPath, 'c+');
        if ($handle === false) {
            return [
                'today' => 1,
                'yesterday' => 0,
                'total' => 1,
            ];
        }

        try {
            flock($handle, LOCK_EX);

            $raw = stream_get_contents($handle);
            $data = is_string($raw) && trim($raw) !== '' ? json_decode($raw, true) : [];
            if (! is_array($data)) {
                $data = [];
            }

            $data[$todayKey] = ((int) ($data[$todayKey] ?? 0)) + 1;
            if (! array_key_exists($yesterdayKey, $data)) {
                $data[$yesterdayKey] = 0;
            }

            rewind($handle);
            ftruncate($handle, 0);
            fwrite($handle, json_encode($data, JSON_PRETTY_PRINT));
            fflush($handle);

            flock($handle, LOCK_UN);
        } finally {
            fclose($handle);
        }

        $total = 0;
        foreach ($data as $count) {
            $total += (int) $count;
        }

        return [
            'today' => (int) $data[$todayKey],
            'yesterday' => (int) $data[$yesterdayKey],
            'total' => $total,
        ];
    }
}
