@extends('layouts.worker')

@section('title', 'Jadwal Saya')

@section('content')
    <h1>Jadwal Saya</h1>

    <p>
        <a href="{{ route('pekerja.jadwal.index', ['bulan' => $month->copy()->subMonth()->format('Y-m')]) }}">&laquo; Bulan sebelumnya</a>
        |
        <strong>{{ $month->format('F Y') }}</strong>
        |
        <a href="{{ route('pekerja.jadwal.index', ['bulan' => $month->copy()->addMonth()->format('Y-m')]) }}">Bulan berikutnya &raquo;</a>
    </p>

    <ul>
        <li>Total shift bulan ini: <strong>{{ $total }}</strong></li>
        <li>Shift hari ini: <strong>{{ $todayCount }}</strong></li>
    </ul>

    @if ($schedules->isEmpty())
        <p>Belum ada jadwal di bulan ini.</p>
    @else
        @foreach ($schedules as $date => $items)
            <h2>{{ \Illuminate\Support\Carbon::parse($date)->format('d M Y') }}</h2>
            <table border="1" cellpadding="6" cellspacing="0">
                <thead>
                    <tr>
                        <th>Shift</th>
                        <th>Jam</th>
                        <th>Area</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $schedule)
                        <tr>
                            <td>{{ $schedule->shiftLabel() }}</td>
                            <td>{{ $schedule->timeRange() }}</td>
                            <td>{{ $schedule->area ?: '-' }}</td>
                            <td>{{ $schedule->notes ?: '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endforeach
    @endif
@endsection
