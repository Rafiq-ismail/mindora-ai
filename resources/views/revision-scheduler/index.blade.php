
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}"
      dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Smart Revision Scheduler | Mindora AI</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            color: #302b55;
            background:
                radial-gradient(circle at 10% 15%, #dcd5ff 0, transparent 28%),
                radial-gradient(circle at 90% 20%, #d4e5ff 0, transparent 30%),
                radial-gradient(circle at 50% 100%, #eadcff 0, transparent 35%),
                linear-gradient(135deg, #f8f7ff, #f0efff 55%, #f7f5ff);
        }

        .topbar {
            position: sticky;
            top: 0;
            z-index: 10;
            padding: 17px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            background: rgba(255,255,255,.8);
            backdrop-filter: blur(18px);
            border-bottom: 1px solid rgba(255,255,255,.8);
            box-shadow: 0 5px 25px rgba(68,52,130,.06);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            color: white;
            font-size: 23px;
            background: linear-gradient(135deg,#7957e8,#4f46c8);
            box-shadow: 0 6px 15px #6558d344;
        }

        .brand h2 {
            margin: 0;
            color: #5142b5;
            font-size: 22px;
            font-weight: 800;
        }

        .brand small {
            display: block;
            margin-top: 2px;
            color: #8883a9;
            font-size: 10px;
            letter-spacing: 1.5px;
            font-weight: 700;
        }

        .back {
            padding: 11px 19px;
            border: 1px solid #e4defb;
            border-radius: 11px;
            background: white;
            color: #6554c7;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: .25s;
            white-space: nowrap;
        }

        .back:hover {
            color: white;
            background: #6554c7;
            transform: translateY(-2px);
        }

        .container {
            width: 86%;
            max-width: 1300px;
            margin: auto;
            padding: 40px 0 25px;
        }

        .hero {
            position: relative;
            overflow: hidden;
            padding: 35px 38px;
            border-radius: 24px;
            color: white;
            background: linear-gradient(120deg,#4936a8,#7255df 55%,#8d79ed);
            box-shadow: 0 18px 40px rgba(85,65,180,.2);
            margin-bottom: 28px;
        }

        .hero::after {
            content: "✦";
            position: absolute;
            right: 9%;
            bottom: -25px;
            color: rgba(255,255,255,.14);
            font-size: 130px;
        }

        html[dir="rtl"] .hero::after {
            right: auto;
            left: 9%;
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .hero-label {
            display: inline-block;
            padding: 7px 13px;
            margin-bottom: 12px;
            border: 1px solid rgba(255,255,255,.3);
            border-radius: 30px;
            background: rgba(255,255,255,.13);
            font-size: 10px;
            letter-spacing: 1.5px;
            font-weight: 700;
        }

        .hero h1 {
            margin: 5px 0 10px;
            font-size: clamp(25px,4vw,35px);
        }

        .hero p {
            margin: 0;
            max-width: 680px;
            color: #eeeaff;
            font-size: 14px;
            line-height: 1.8;
        }

        .section-heading {
            margin: 32px 0 18px;
        }

        .section-heading h2 {
            margin: 0 0 5px;
            color: #37305f;
            font-size: 21px;
        }

        .section-heading p {
            margin: 0;
            color: #85809e;
            font-size: 13px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4,minmax(0,1fr));
            gap: 18px;
        }

        .stat-card {
            padding: 23px;
            min-height: 145px;
            border: 1px solid rgba(255,255,255,.95);
            border-radius: 19px;
            background: rgba(255,255,255,.85);
            box-shadow: 0 8px 25px rgba(70,57,130,.07);
            transition: .3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(70,57,130,.12);
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            margin-bottom: 17px;
        }

        .stat-label {
            color: #85809e;
            font-size: 12px;
            font-weight: 700;
        }

        .stat-icon {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 21px;
        }

        .stat-value {
            color: var(--accent);
            font-size: 31px;
            font-weight: 800;
        }

        .stat-description {
            margin-top: 5px;
            color: #aaa5bd;
            font-size: 11px;
        }

        .purple {--accent:#7654d8;--soft:#eee8ff;}
        .blue {--accent:#3979d8;--soft:#e5efff;}
        .pink {--accent:#d052a0;--soft:#ffe8f5;}
        .teal {--accent:#299d99;--soft:#e1f7f3;}

        .stat-icon {
            color: var(--accent);
            background: var(--soft);
        }

        .section {
            padding: 27px;
            margin-bottom: 23px;
            border: 1px solid rgba(255,255,255,.95);
            border-radius: 20px;
            background: rgba(255,255,255,.88);
            box-shadow: 0 8px 25px rgba(70,57,130,.07);
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 11px;
            margin-bottom: 20px;
        }

        .section-icon {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: #eee8ff;
            color: #7654d8;
            font-size: 20px;
            flex-shrink: 0;
        }

        .section-title h2 {
            margin: 0;
            color: #39335f;
            font-size: 18px;
        }

        .section-title p {
            margin: 4px 0 0;
            color: #9993ad;
            font-size: 11px;
        }

        .alert {
            padding: 15px 18px;
            margin-bottom: 20px;
            border-radius: 12px;
            font-size: 13px;
            line-height: 1.7;
        }

        .alert-success {
            background: #e5f8ef;
            border: 1px solid #c6eed9;
            color: #23865f;
        }

        .alert-error {
            background: #fff0f1;
            border: 1px solid #f5d1d5;
            color: #c54b60;
        }

        .note-grid {
            display: grid;
            grid-template-columns: repeat(2,minmax(0,1fr));
            gap: 15px;
        }

        .note-card {
            padding: 19px;
            border: 1px solid #eeeaf8;
            border-radius: 15px;
            background: #faf9ff;
        }

        .note-card h3 {
            margin: 0 0 8px;
            color: #39335f;
            font-size: 15px;
        }

        .note-card p {
            margin: 0 0 15px;
            color: #918ba7;
            font-size: 11px;
        }

        .primary-btn {
            display: inline-block;
            padding: 11px 17px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg,#7654d8,#5944c4);
            color: white;
            font-size: 12px;
            font-weight: 800;
            text-decoration: none;
            cursor: pointer;
            transition: .25s;
        }

        .primary-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 17px #6558d344;
        }

        .complete-btn {
            padding: 9px 13px;
            border: 1px solid #ccebdc;
            border-radius: 9px;
            background: #e8f8ef;
            color: #24865f;
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
            transition: .2s;
        }

        .complete-btn:hover {
            background: #d2f1e1;
        }

        .task-list {
            display: flex;
            flex-direction: column;
            gap: 13px;
        }

        .task-card {
            padding: 19px;
            border: 1px solid #eeeaf8;
            border-radius: 15px;
            background: #fff;
        }

        .task-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 10px;
        }

        .task-name {
            color: #39335f;
            font-size: 14px;
            font-weight: 800;
        }

        .task-note {
            margin-top: 5px;
            color: #9993ad;
            font-size: 11px;
        }

        .task-description {
            margin: 10px 0;
            color: #77718f;
            font-size: 12px;
            line-height: 1.8;
        }

        .task-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 13px;
        }

        .task-info {
            color: #918ba7;
            font-size: 11px;
        }

        .priority-badge,
        .status-badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 800;
        }

        .priority-high {
            color: #d94e67;
            background: #ffedf0;
        }

        .priority-medium {
            color: #b47b1f;
            background: #fff5df;
        }

        .priority-low {
            color: #238b70;
            background: #e6f8f1;
        }

        .status-completed {
            color: #238b70;
            background: #e6f8f1;
        }

        .status-skipped {
            color: #77718f;
            background: #efedf6;
        }

        .day-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin: 25px 0 13px;
            padding-bottom: 12px;
            border-bottom: 1px solid #eeeaf8;
        }

        .day-heading h3 {
            margin: 0;
            color: #5142a5;
            font-size: 15px;
        }

        .day-count {
            color: #9993ad;
            font-size: 11px;
        }

        .empty {
            padding: 35px 20px;
            text-align: center;
            color: #9690ac;
            line-height: 1.9;
        }

        .empty span {
            display: block;
            margin-bottom: 10px;
            font-size: 38px;
        }

        .footer {
            padding: 22px 0;
            text-align: center;
            color: #9993b0;
            font-size: 11px;
        }

        @media(max-width:950px) {
            .stats {
                grid-template-columns: repeat(2,minmax(0,1fr));
            }

            .container {
                width: 90%;
            }
        }

        @media(max-width:650px) {
            .topbar {
                padding: 14px 5%;
                flex-wrap: wrap;
            }

            .brand h2 {
                font-size: 19px;
            }

            .container {
                width: 90%;
                padding-top: 25px;
            }

            .hero {
                padding: 28px 23px;
            }

            .hero p {
                font-size: 12px;
            }

            .stats {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }

            .stat-card {
                padding: 16px;
                min-height: 130px;
            }

            .stat-value {
                font-size: 25px;
            }

            .section {
                padding: 19px;
            }

            .note-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<header class="topbar">

    <div class="brand">
        <div class="brand-icon">✦</div>

        <div>
            <h2>Mindora AI</h2>
            <small>{{ __('messages.tagline') }}</small>
        </div>
    </div>

    <div>
        @include('partials.language-switcher')

        <a href="{{ route('dashboard') }}" class="back">
            ← {{ __('messages.dashboard') }}
        </a>
    </div>

</header>

<main class="container">

    <section class="hero">
        <div class="hero-content">

            <span class="hero-label">
                ✦ INTELLIGENT STUDY PLANNING
            </span>

            <h1>🗓️ Smart Revision Scheduler</h1>

            <p>
                Turn your quiz performance into a personalised revision
                schedule. Mindora AI identifies topics that need attention
                and helps you organise your study sessions.
            </p>

        </div>
    </section>

    @if(session('success'))
        <div class="alert alert-success">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            ⚠ {{ session('error') }}
        </div>
    @endif

    <div class="section-heading">
        <h2>📊 Your Revision Overview</h2>
        <p>Track your revision progress and upcoming study workload.</p>
    </div>

    <section class="stats">

        <div class="stat-card purple">
            <div class="stat-top">
                <div class="stat-label">Total Tasks</div>
                <div class="stat-icon">📚</div>
            </div>

            <div class="stat-value">{{ $stats['total'] }}</div>

            <div class="stat-description">All revision tasks created</div>
        </div>

        <div class="stat-card blue">
            <div class="stat-top">
                <div class="stat-label">Pending Tasks</div>
                <div class="stat-icon">⏳</div>
            </div>

            <div class="stat-value">{{ $stats['pending'] }}</div>

            <div class="stat-description">Tasks waiting for completion</div>
        </div>

        <div class="stat-card teal">
            <div class="stat-top">
                <div class="stat-label">Completed Tasks</div>
                <div class="stat-icon">✅</div>
            </div>

            <div class="stat-value">{{ $stats['completed'] }}</div>

            <div class="stat-description">Revision sessions completed</div>
        </div>

        <div class="stat-card pink">
            <div class="stat-top">
                <div class="stat-label">Study Duration</div>
                <div class="stat-icon">⏱️</div>
            </div>

            <div class="stat-value">{{ $stats['total_minutes'] }}</div>

            <div class="stat-description">Estimated minutes of revision</div>
        </div>

    </section>

    <!-- GENERATE REVISION PLAN -->

    <div class="section-heading">
        <h2>✨ Generate Your Revision Plan</h2>
        <p>Select a learning note to generate a revision plan based on your quiz performance.</p>
    </div>

    <section class="section">

        <div class="section-title">
            <div class="section-icon">🧠</div>

            <div>
                <h2>Your Learning Materials</h2>
                <p>Choose a note to analyse its topic performance.</p>
            </div>
        </div>

        @if($notes->isNotEmpty())

            <div class="note-grid">

                @foreach($notes as $note)

                    <div class="note-card">

                        <h3>📄 {{ $note->title }}</h3>

                        <p>
                            Added {{ $note->created_at->format('d M Y') }}
                        </p>

                        <form method="POST"
                              action="{{ route('revision-scheduler.generate', $note) }}">

                            @csrf

                            <button type="submit" class="primary-btn">
                                ✨ Generate Revision Plan
                            </button>

                        </form>

                    </div>

                @endforeach

            </div>

        @else

            <div class="empty">
                <span>📄</span>

                You have not uploaded any learning notes yet.

                <br>

                Add a note first before generating your revision plan.
            </div>

        @endif

    </section>

    <!-- UPCOMING REVISION TASKS -->

    <div class="section-heading">
        <h2>📅 Your Revision Schedule</h2>
        <p>Your pending revision tasks organised by scheduled date.</p>
    </div>

    <section class="section">

        <div class="section-title">
            <div class="section-icon">📅</div>

            <div>
                <h2>Upcoming Study Sessions</h2>
                <p>Complete each session to track your revision progress.</p>
            </div>
        </div>

        @if($tasksByDate->isNotEmpty())

            @foreach($tasksByDate as $date => $dailyTasks)

                <div class="day-heading">

                    <h3>
                        📆

                        @if($date === 'Unscheduled')
                            Unscheduled Tasks
                        @else
                            {{ \Carbon\Carbon::parse($date)->format('l, d F Y') }}
                        @endif
                    </h3>

                    <span class="day-count">
                        {{ $dailyTasks->count() }}
                        {{ $dailyTasks->count() === 1 ? 'task' : 'tasks' }}
                    </span>

                </div>

                <div class="task-list">

                    @foreach($dailyTasks as $task)

                        <div class="task-card">

                            <div class="task-header">

                                <div>
                                    <div class="task-name">
                                        {{ $task->topic }}
                                    </div>

                                    <div class="task-note">
                                        📄 {{ $task->note->title ?? 'Learning Note' }}
                                    </div>
                                </div>

                                <span class="priority-badge priority-{{ $task->priority }}">
                                    {{ strtoupper($task->priority) }} PRIORITY
                                </span>

                            </div>

                            @if($task->description)
                                <div class="task-description">
                                    {{ $task->description }}
                                </div>
                            @endif

                            <div class="task-meta">

    <div class="task-info">
        {{ $task->duration_minutes }} minutes

        @if($task->accuracy !== null)
            &nbsp; | &nbsp;
            {{ $task->accuracy }}% accuracy
        @endif
    </div>

    <div style="display: flex; gap: 10px; flex-wrap: wrap;">

        <a href="{{ route('revision-tasks.study', $task) }}"
           class="primary-btn">
            ▶ Start Studying
        </a>

        <form method="POST"
              action="{{ route('revision-tasks.complete', $task) }}">

            @csrf
            @method('PATCH')

            <button type="submit" class="complete-btn">
                ✓ Mark as Completed
            </button>

        </form>

    </div>

</div>

                        </div>

                    @endforeach

                </div>

            @endforeach

        @else

            <div class="empty">
                <span>🗓️</span>

                No revision tasks available yet.

                <br>

                Generate a revision plan from one of your learning notes
                to get started.
            </div>

        @endif

    </section>

    <!-- COMPLETED TASKS -->

    <div class="section-heading">
        <h2>🏆 Revision History</h2>
        <p>Review the study sessions you have successfully completed.</p>
    </div>

    <section class="section">

        <div class="section-title">
            <div class="section-icon">🏆</div>

            <div>
                <h2>Completed Revision Tasks</h2>
                <p>Your completed learning activities.</p>
            </div>
        </div>

        @php
            $completedTasks = $tasks->where('status', 'completed');
        @endphp

        @if($completedTasks->isNotEmpty())

            <div class="task-list">

                @foreach($completedTasks as $task)

                    <div class="task-card">

                        <div class="task-header">

                            <div>
                                <div class="task-name">
                                    {{ $task->topic }}
                                </div>

                                <div class="task-note">
                                    📄 {{ $task->note->title ?? 'Learning Note' }}
                                </div>
                            </div>

                            <span class="status-badge status-completed">
                                ✓ COMPLETED
                            </span>

                        </div>

                        <div class="task-meta">

                            <div class="task-info">
                                ⏱️ {{ $task->duration_minutes }} minutes

                                @if($task->accuracy !== null)
                                    &nbsp; | &nbsp;
                                    🎯 {{ $task->accuracy }}% accuracy
                                @endif
                            </div>

                            <div class="task-info">
                                Completed:
                                {{ $task->completed_at?->format('d M Y, h:i A') ?? 'N/A' }}
                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="empty">
                <span>🌱</span>
                Your completed revision sessions will appear here.
            </div>

        @endif

    </section>

    <footer class="footer">
        © {{ date('Y') }} Mindora AI — Intelligent Learning Platform
    </footer>

</main>

</body>
</html>
