<?php

namespace App\Http\Controllers;

use App\Services\PrayerScheduleService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PrayerScheduleController extends Controller
{
    public function index(Request $request, PrayerScheduleService $prayerService): View
    {
        $now = Carbon::now('Asia/Pontianak');
        $months = $prayerService->monthsIndonesian();

        $requestedMonth = str_pad((string) $request->query('month', $now->format('m')), 2, '0', STR_PAD_LEFT);
        $month = array_key_exists($requestedMonth, $months) ? $requestedMonth : $now->format('m');

        $requestedYear = (string) $request->query('year', $now->format('Y'));
        $year = preg_match('/^\d{4}$/', $requestedYear) ? $requestedYear : $now->format('Y');

        $prayerTimes = $prayerService->getMonthlySchedule($month, $year);
        $prayerToday = $prayerService->getTodaySchedule();

        $currentYearInt = (int) $now->format('Y');
        $years = range($currentYearInt - 5, $currentYearInt + 5);

        return view('public.jadwal-solat', compact(
            'month',
            'year',
            'years',
            'months',
            'prayerTimes',
            'prayerToday'
        ));
    }
}
