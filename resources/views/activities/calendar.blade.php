
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskVibe - Kalender Aktivitas</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background:
                radial-gradient(900px 500px at 90% -10%, rgba(212,175,55,.18), transparent 60%),
                radial-gradient(1000px 600px at 5% 105%, rgba(20,184,166,.15), transparent 60%),
                #050a14;
            color: #f1f5f9;
            min-height: 100vh;
            padding: 35px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
        }

        .logo {
            color: #22d3ee;
            font-size: 25px;
            font-weight: 800;
        }

        .logo span {
            color: #d4af37;
        }

        .back {
            text-decoration: none;
            background: #0e7490;
            color: white;
            padding: 11px 18px;
            border-radius: 9px;
        }

        .card {
            background: rgba(12, 24, 42, .92);
            border: 1px solid rgba(34,211,238,.2);
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 10px 35px rgba(0,0,0,.25);
        }

        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .calendar-header h2 {
            font-size: 23px;
            color: #22d3ee;
        }

        .navigation {
            display: flex;
            gap: 10px;
        }

        .navigation a {
            text-decoration: none;
            color: white;
            background: #123047;
            border: 1px solid #164e63;
            padding: 9px 14px;
            border-radius: 8px;
        }

        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
            gap: 8px;
        }

        .weekday {
            text-align: center;
            color: #22d3ee;
            font-weight: bold;
            padding: 12px 3px;
        }

        .day {
            min-height: 115px;
            background: rgba(255,255,255,.035);
            border: 1px solid rgba(148,163,184,.13);
            border-radius: 10px;
            padding: 9px;
        }

        .day.today {
            border: 1px solid #22d3ee;
            background: rgba(34,211,238,.09);
        }

        .day-number {
            font-weight: bold;
            margin-bottom: 8px;
        }

        .empty {
            opacity: .25;
        }

        .event {
            display: block;
            font-size: 11px;
            padding: 5px;
            margin-top: 5px;
            border-radius: 5px;
            overflow-wrap: anywhere;
        }

        .high {
            background: rgba(239,68,68,.2);
            border-left: 3px solid #ef4444;
        }

        .medium {
            background: rgba(234,179,8,.2);
            border-left: 3px solid #eab308;
        }

        .low {
            background: rgba(34,197,94,.2);
            border-left: 3px solid #22c55e;
        }

        .completed {
            opacity: .5;
            text-decoration: line-through;
        }

        .legend {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
            margin-top: 22px;
            color: #cbd5e1;
            font-size: 13px;
        }

        .legend span {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
        }

        @media(max-width: 650px) {
            body {
                padding: 15px;
            }

            .card {
                padding: 12px;
            }

            .day {
                min-height: 85px;
                padding: 5px;
            }

            .event {
                font-size: 9px;
            }

            .calendar-header h2 {
                font-size: 17px;
            }

            .weekday {
                font-size: 11px;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <div class="header">
        <div class="logo">TASK<span>VIBE.</span></div>

        <a href="{{ route('activities.index') }}" class="back">
            ← Kembali
        </a>
    </div>

    <div class="card">

        <div class="calendar-header">
            <h2>📅 Kalender Aktivitas</h2>

            <div class="navigation">
                <a href="{{ route('activities.calendar', ['month' => $date->copy()->subMonth()->format('Y-m')]) }}">
                    ←
                </a>

                <a href="{{ route('activities.calendar', ['month' => now()->format('Y-m')]) }}">
                    Hari Ini
                </a>

                <a href="{{ route('activities.calendar', ['month' => $date->copy()->addMonth()->format('Y-m')]) }}">
                    →
                </a>
            </div>
        </div>

        <h3 style="margin-bottom:20px; color:#d4af37;">
            {{ $date->translatedFormat('F Y') }}
        </h3>

        @php
            $calendarStart = $date->copy()
                ->startOfMonth()
                ->startOfWeek(\Carbon\Carbon::MONDAY);

            $calendarEnd = $date->copy()
                ->endOfMonth()
                ->endOfWeek(\Carbon\Carbon::SUNDAY);
        @endphp

        <div class="calendar-grid">

            @foreach(['Sen','Sel','Rab','Kam','Jum','Sab','Min'] as $weekday)
                <div class="weekday">{{ $weekday }}</div>
            @endforeach

            @for($day = $calendarStart->copy(); $day->lte($calendarEnd); $day->addDay())

                @php
                    $dateKey = $day->format('Y-m-d');
                    $events = $calendarActivities->get($dateKey, collect());
                    $isCurrentMonth = $day->month === $date->month;
                    $isToday = $day->isToday();
                @endphp

                <div class="day {{ $isToday ? 'today' : '' }}">

                    <div class="day-number {{ !$isCurrentMonth ? 'empty' : '' }}">
                        {{ $day->day }}
                    </div>

                    @if($isCurrentMonth)
                        @foreach($events as $activity)

                            @php
                                $priorityClass = match($activity->priority) {
                                    'high' => 'high',
                                    'medium' => 'medium',
                                    'low' => 'low',
                                    default => 'medium',
                                };
                            @endphp

                            <a href="{{ route('activities.edit', $activity->id) }}"
                               style="text-decoration:none; color:white;">

                                <div class="event {{ $priorityClass }} {{ $activity->is_done ? 'completed' : '' }}">

                                    {{ $activity->name }}

                                    <br>

                                    {{ $activity->remind_at }}

                                </div>

                            </a>

                        @endforeach
                    @endif

                </div>

            @endfor

        </div>

        <div class="legend">
            <span><i class="dot" style="background:#ef4444"></i> Prioritas Tinggi</span>
            <span><i class="dot" style="background:#eab308"></i> Prioritas Sedang</span>
            <span><i class="dot" style="background:#22c55e"></i> Prioritas Rendah</span>
            <span>✓ Aktivitas selesai dicoret</span>
        </div>

        <p style="color:#94a3b8; margin-top:20px; font-size:13px;">
            Klik aktivitas pada kalender untuk melihat dan mengedit pengingat.
        </p>

    </div>
</div>
</body>
</html>
