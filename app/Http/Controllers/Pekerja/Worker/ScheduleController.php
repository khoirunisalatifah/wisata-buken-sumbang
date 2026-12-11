<?php

namespace App\Http\Controllers\Pekerja\Worker;

use App\Http\Controllers\Controller;
use App\Models\WorkSchedule;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(Request $request): View
    {
        try {
            $month = Carbon::createFromFormat('Y-m', (string) $request->query('bulan', now()->format('Y-m')))->startOfMonth();
        } catch (\Throwable) {
            $month = now()->startOfMonth();
        }

        $schedules = WorkSchedule::query()
            ->where('user_id', $request->user()->id)
            ->whereYear('date', $month->year)
            ->whereMonth('date', $month->month)
            ->orderBy('date')
            ->orderBy('start_time')
            ->get();

        return view('pekerja.jadwal.index', [
            'schedules' => $schedules->groupBy(fn (WorkSchedule $schedule) => $schedule->date->toDateString()),
            'month' => $month,
            'total' => $schedules->count(),
            'todayCount' => $schedules->filter(fn (WorkSchedule $schedule) => $schedule->date->isToday())->count(),
        ]);
    }
}
