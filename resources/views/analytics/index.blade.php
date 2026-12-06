
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}"
      dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ __('messages.analytics_page_title') }} | Mindora AI</title>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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
            flex-shrink: 0;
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

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 12px;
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
            box-shadow: 0 7px 16px #6558d333;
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
            max-width: 650px;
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
            position: relative;
            overflow: hidden;
            padding: 23px;
            min-height: 155px;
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
            flex-shrink: 0;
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
            background: rgba(255,255,255,.85);
            backdrop-filter: blur(12px);
            box-shadow: 0 8px 25px rgba(70,57,130,.07);
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 11px;
            margin-bottom: 23px;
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

        .chart-container {
            position: relative;
            width: 100%;
            height: 340px;
        }

        .chart-empty {
            min-height: 220px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #9690ac;
            text-align: center;
            line-height: 1.8;
        }

        .chart-empty span {
            font-size: 38px;
            margin-bottom: 12px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 570px;
            border-collapse: collapse;
        }

        th {
            padding: 14px 16px;
            text-align: start;
            color: #8980ba;
            background: #f5f2ff;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .7px;
        }

        th:first-child {
            border-start-start-radius: 10px;
            border-end-start-radius: 10px;
        }

        th:last-child {
            border-start-end-radius: 10px;
            border-end-end-radius: 10px;
        }

        td {
            padding: 17px 16px;
            border-bottom: 1px solid #f0edf8;
            color: #66617f;
            font-size: 12px;
            text-align: start;
        }

        tbody tr:hover {
            background: #faf9ff;
        }

        .note-title {
            color: #39335f;
            font-weight: 700;
        }

        .score {
            color: #299d80;
            font-weight: 800;
        }

        .score-badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 30px;
            background: #e4f8ee;
            color: #26966f;
            font-size: 11px;
            font-weight: 800;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #9690ac;
        }


/* KNOWLEDGE GAP DETECTOR */

.gap-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 25px;
}

.gap-stat {
    padding: 19px;
    border-radius: 15px;
    background: #faf9ff;
    border: 1px solid #eeeaf9;
}

.gap-stat span {
    display: block;
    color: #89839f;
    font-size: 12px;
    font-weight: 700;
}

.gap-stat strong {
    display: block;
    margin-top: 9px;
    font-size: 27px;
    font-weight: 800;
}

.gap-stat.weak strong { color: #e05c70; }
.gap-stat.developing strong { color: #d69a36; }
.gap-stat.mastered strong { color: #299d80; }
.gap-stat.total strong { color: #7654d8; }

.topic-list {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.topic-card {
    padding: 19px;
    border: 1px solid #efedf7;
    border-radius: 15px;
    background: #fff;
}

.topic-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 13px;
}

.topic-name {
    color: #39335f;
    font-size: 14px;
    font-weight: 800;
}

.topic-accuracy {
    font-size: 15px;
    font-weight: 800;
}

.topic-progress {
    height: 9px;
    overflow: hidden;
    border-radius: 20px;
    background: #efedf6;
}

.topic-progress-fill {
    height: 100%;
    border-radius: 20px;
    transition: width .5s ease;
}

.topic-meta {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 11px;
    color: #918ba7;
    font-size: 11px;
}

.topic-status {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 800;
}

.status-weak {
    color: #d94e67;
    background: #ffedf0;
}

.status-developing {
    color: #b47b1f;
    background: #fff5df;
}

.status-mastered {
    color: #238b70;
    background: #e6f8f1;
}

.priority-badge {
    display: inline-block;
    padding: 5px 10px;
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

.recommendation-list {
    display: flex;
    flex-direction: column;
    gap: 14px;
}

.recommendation-card {
    padding: 20px;
    border: 1px solid #eeeaf8;
    border-radius: 15px;
    background: #faf9ff;
}

.recommendation-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 10px;
}

.recommendation-topic {
    color: #39335f;
    font-size: 15px;
    font-weight: 800;
}

.recommendation-details {
    color: #85809e;
    font-size: 12px;
    line-height: 1.8;
}

.recommendation-text {
    margin-top: 10px;
    padding: 12px 14px;
    border-radius: 10px;
    background: white;
    color: #5d5680;
    font-size: 12px;
    line-height: 1.8;
}

.recommendation-empty {
    padding: 25px;
    text-align: center;
    color: #85809e;
    line-height: 1.8;
}

.gap-empty {
    padding: 35px 20px;
    text-align: center;
    color: #9690ac;
    line-height: 1.9;
}

.gap-empty span {
    display: block;
    margin-bottom: 10px;
    font-size: 38px;
}

@media(max-width:950px) {
    .gap-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media(max-width:500px) {
    .gap-stats {
        grid-template-columns: 1fr 1fr;
        gap: 9px;
    }

    .gap-stat {
        padding: 14px;
    }

    .gap-stat strong {
        font-size: 23px;
    }

    .topic-card {
        padding: 15px;
    }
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

        @media(max-width:600px) {
            .topbar {
                padding: 14px 5%;
                flex-wrap: wrap;
            }

            .brand h2 {
                font-size: 19px;
            }

            .brand-icon {
                width: 38px;
                height: 38px;
            }

            .topbar-actions {
                gap: 8px;
                flex-wrap: wrap;
            }

            .back {
                padding: 9px 12px;
                font-size: 11px;
            }

            .container {
                width: 90%;
                padding-top: 25px;
            }

            .hero {
                padding: 28px 23px;
                border-radius: 20px;
            }

            .hero p {
                font-size: 12px;
            }

            .stats {
                grid-template-columns: 1fr;
                gap: 13px;
            }

            .stat-card {
                min-height: 140px;
            }

            .section {
                padding: 19px;
            }

            .chart-container {
                height: 280px;
            }
        }

/* =====================================
   AI LEARNING DNA
===================================== */

.dna-profile {
    padding: 25px;
    border-radius: 18px;
    background: linear-gradient(135deg, #f7f4ff, #ffffff);
    border: 1px solid #e9e2fa;
    margin-bottom: 20px;
}

.dna-profile-header {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 22px;
}

.dna-icon {
    width: 58px;
    height: 58px;
    min-width: 58px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 27px;
    background: linear-gradient(135deg, #8064dc, #a78bfa);
    color: white;
}

.dna-profile-header h3 {
    color: #39335f;
    font-size: 19px;
    font-weight: 800;
    margin: 0 0 6px;
}

.dna-profile-header p {
    color: #85809e;
    font-size: 12px;
    margin: 0;
    line-height: 1.7;
}

.dna-learner-type {
    font-size: 25px;
    font-weight: 800;
    color: #7255c7;
    margin-bottom: 8px;
}

.dna-description {
    color: #77718f;
    font-size: 13px;
    line-height: 1.8;
}

.dna-stat-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 14px;
    margin-top: 22px;
}

.dna-stat {
    background: #ffffff;
    padding: 17px;
    border: 1px solid #eeeaf8;
    border-radius: 13px;
}

.dna-stat-label {
    color: #85809e;
    font-size: 11px;
    margin-bottom: 8px;
}

.dna-stat-value {
    color: #493d78;
    font-size: 20px;
    font-weight: 800;
}

.dna-confidence {
    display: inline-block;
    padding: 6px 11px;
    border-radius: 20px;
    background: #eee9ff;
    color: #7255c7;
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
}

.dna-insight-card {
    padding: 20px;
    border: 1px solid #eeeaf8;
    border-radius: 14px;
    background: #faf9ff;
    margin-top: 16px;
}

.dna-insight-card h3 {
    font-size: 14px;
    color: #493d78;
    margin: 0 0 10px;
    font-weight: 800;
}

.dna-insight-card p {
    font-size: 12px;
    color: #77718f;
    line-height: 1.9;
    margin: 0;
}

.dna-topic-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.dna-topic-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    padding: 13px 15px;
    background: #ffffff;
    border: 1px solid #eeeaf8;
    border-radius: 11px;
}

.dna-topic-name {
    font-size: 12px;
    font-weight: 700;
    color: #493d78;
}

.dna-topic-score {
    font-size: 12px;
    font-weight: 800;
    color: #39a98d;
}

.dna-empty {
    font-size: 12px;
    color: #9993ad;
    padding: 12px 0;
    line-height: 1.8;
}

.dna-consistency {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
}

.dna-consistency strong {
    color: #7255c7;
    font-size: 15px;
}

@media (max-width: 650px) {
    .dna-stat-grid {
        grid-template-columns: 1fr;
    }

    .dna-profile {
        padding: 18px;
    }

    .dna-learner-type {
        font-size: 21px;
    }
}

/* =====================================
   AI EXAM READINESS PREDICTOR
===================================== */

.exam-readiness-card {
    padding: 25px;
    border: 1px solid #e9e2fa;
    border-radius: 18px;
    background: linear-gradient(135deg, #f7f4ff, #ffffff);
}

.exam-readiness-main {
    display: grid;
    grid-template-columns: 220px 1fr;
    align-items: center;
    gap: 30px;
}

.readiness-gauge {
    width: 190px;
    height: 190px;
    margin: auto;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: conic-gradient(
        #8064dc var(--readiness-progress),
        #eeeaf8 0
    );
    position: relative;
}

.readiness-gauge::before {
    content: "";
    position: absolute;
    width: 155px;
    height: 155px;
    border-radius: 50%;
    background: white;
}

.readiness-gauge-content {
    position: relative;
    z-index: 1;
    text-align: center;
}

.readiness-gauge-score {
    display: block;
    color: #493d78;
    font-size: 38px;
    font-weight: 800;
}

.readiness-gauge-label {
    color: #9993ad;
    font-size: 11px;
    font-weight: 700;
}

.readiness-level {
    display: inline-block;
    padding: 8px 14px;
    border-radius: 20px;
    margin-bottom: 12px;
    font-size: 12px;
    font-weight: 800;
}

.readiness-excellent {
    color: #238b70;
    background: #e6f8f1;
}

.readiness-good {
    color: #3979d8;
    background: #e5efff;
}

.readiness-moderate {
    color: #b47b1f;
    background: #fff5df;
}

.readiness-at-risk {
    color: #d94e67;
    background: #ffedf0;
}

.readiness-insufficient {
    color: #7255c7;
    background: #eee9ff;
}

.readiness-description {
    color: #77718f;
    font-size: 13px;
    line-height: 1.9;
}

.readiness-confidence {
    margin-top: 14px;
    color: #85809e;
    font-size: 11px;
}

.readiness-components {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 13px;
    margin-top: 25px;
}

.readiness-component {
    padding: 16px;
    border: 1px solid #eeeaf8;
    border-radius: 13px;
    background: white;
}

.readiness-component-header {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    color: #77718f;
    font-size: 11px;
    margin-bottom: 10px;
}

.readiness-component-header strong {
    color: #493d78;
}

.readiness-progress {
    height: 8px;
    border-radius: 20px;
    background: #efedf6;
    overflow: hidden;
}

.readiness-progress-fill {
    height: 100%;
    border-radius: 20px;
    background: linear-gradient(90deg, #8064dc, #a78bfa);
}

.exam-risk-list {
    display: flex;
    flex-direction: column;
    gap: 11px;
    margin-top: 15px;
}

.exam-risk-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    padding: 14px 16px;
    border: 1px solid #eeeaf8;
    border-radius: 12px;
    background: white;
}

.exam-risk-topic {
    color: #493d78;
    font-size: 12px;
    font-weight: 800;
}

.exam-risk-score {
    color: #d94e67;
    font-size: 12px;
    font-weight: 800;
}

.exam-action-plan {
    margin-top: 20px;
    padding: 20px;
    border: 1px solid #e9e2fa;
    border-radius: 14px;
    background: #faf9ff;
}

.exam-action-plan h3 {
    margin: 0 0 10px;
    color: #493d78;
    font-size: 14px;
}

.exam-action-plan p {
    margin: 0;
    color: #77718f;
    font-size: 12px;
    line-height: 1.9;
}

.exam-readiness-empty {
    padding: 25px;
    text-align: center;
    color: #85809e;
    font-size: 13px;
    line-height: 1.9;
}

@media(max-width:650px) {
    .exam-readiness-main {
        grid-template-columns: 1fr;
        text-align: center;
    }

    .readiness-components {
        grid-template-columns: 1fr;
    }

    .exam-readiness-card {
        padding: 18px;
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

    <div class="topbar-actions">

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
                ✦ {{ __('messages.analytics_label') }}
            </span>

            <h1>📊 {{ __('messages.analytics_page_title') }}</h1>

            <p>
                {{ __('messages.analytics_page_description') }}
            </p>

        </div>
    </section>

    <div class="section-heading">
        <h2>{{ __('messages.learning_overview') }}</h2>
        <p>{{ __('messages.learning_overview_description') }}</p>
    </div>

    <section class="stats">

        <div class="stat-card purple">
            <div class="stat-top">
                <div class="stat-label">
                    {{ __('messages.total_notes') }}
                </div>
                <div class="stat-icon">📄</div>
            </div>

            <div class="stat-value">{{ $totalNotes }}</div>

            <div class="stat-description">
                {{ __('messages.learning_materials_saved') }}
            </div>
        </div>

        <div class="stat-card blue">
            <div class="stat-top">
                <div class="stat-label">
                    {{ __('messages.total_quizzes') }}
                </div>
                <div class="stat-icon">📚</div>
            </div>

            <div class="stat-value">{{ $totalQuizzes }}</div>

            <div class="stat-description">
                {{ __('messages.total_quiz_attempts') }}
            </div>
        </div>

        <div class="stat-card pink">
            <div class="stat-top">
                <div class="stat-label">
                    {{ __('messages.average_score') }}
                </div>
                <div class="stat-icon">🎯</div>
            </div>

            <div class="stat-value">
                {{ number_format($averageScore ?? 0, 1) }}%
            </div>

            <div class="stat-description">
                {{ __('messages.average_quiz_performance') }}
            </div>
        </div>

        <div class="stat-card teal">
            <div class="stat-top">
                <div class="stat-label">
                    {{ __('messages.best_score') }}
                </div>
                <div class="stat-icon">🏆</div>
            </div>

            <div class="stat-value">
                {{ number_format($bestScore ?? 0, 1) }}%
            </div>

            <div class="stat-description">
                {{ __('messages.highest_quiz_result') }}
            </div>
        </div>

    </section>

    <div class="section-heading">
        <h2>{{ __('messages.performance_activity') }}</h2>
        <p>{{ __('messages.performance_activity_description') }}</p>
    </div>

    <section class="section">

        <div class="section-title">
            <div class="section-icon">📈</div>

            <div>
                <h2>{{ __('messages.quiz_performance_progress') }}</h2>
                <p>{{ __('messages.track_quiz_scores') }}</p>
            </div>
        </div>

        @if($totalQuizzes > 0)

            <div class="chart-container">
                <canvas id="performanceChart"></canvas>
            </div>

        @else

            <div class="chart-empty">
                <span>📊</span>

                {{ __('messages.no_quiz_results') }}

                {{ __('messages.complete_quiz_progress') }}
            </div>

        @endif

    </section>

    
    <!-- KNOWLEDGE GAP DETECTOR -->

    <div class="section-heading">
        <h2>🧠 Knowledge Gap Detector</h2>
        <p>Discover your strengths, identify weak topics and track your knowledge mastery.</p>
    </div>

    <section class="section">

        <div class="section-title">
            <div class="section-icon">🔍</div>
            <div>
                <h2>Topic Mastery Analysis</h2>
                <p>Based on your actual quiz answers and performance.</p>
            </div>
        </div>

        <div class="gap-stats">

            <div class="gap-stat total">
                <span>Topics Analysed</span>
                <strong>{{ $totalAnalyzedTopics }}</strong>
            </div>

            <div class="gap-stat weak">
                <span>Weak Topics</span>
                <strong>{{ $weakTopics }}</strong>
            </div>

            <div class="gap-stat developing">
                <span>Developing</span>
                <strong>{{ $developingTopics }}</strong>
            </div>

            <div class="gap-stat mastered">
                <span>Mastered</span>
                <strong>{{ $masteredTopics }}</strong>
            </div>

        </div>

        
        <div class="gap-stats">

            <div class="gap-stat mastered">
                <span>Correct Answers</span>
                <strong>{{ $totalCorrectAnswers }}</strong>
            </div>

            <div class="gap-stat weak">
                <span>Incorrect Answers</span>
                <strong>{{ $totalIncorrectAnswers }}</strong>
            </div>

            <div class="gap-stat weak">
                <span>Repeated Error Topics</span>
                <strong>{{ $repeatedErrorTopics }}</strong>
            </div>

            <div class="gap-stat weak">
                <span>High Priority Topics</span>
                <strong>{{ $highPriorityTopics }}</strong>
            </div>

            <div class="gap-stat developing">
                <span>Medium Priority Topics</span>
                <strong>{{ $mediumPriorityTopics }}</strong>
            </div>

        </div>


        @if($topicPerformance->isNotEmpty())

            <div class="topic-list">

                @foreach($topicPerformance as $topic)

                    @php
                        $statusLabels = [
                            'weak' => 'Needs Improvement',
                            'developing' => 'Developing',
                            'mastered' => 'Mastered',
                        ];

                        $statusColors = [
                            'weak' => '#e05c70',
                            'developing' => '#d69a36',
                            'mastered' => '#299d80',
                        ];
                    @endphp

                    <div class="topic-card">

                        <div class="topic-header">

                            <div class="topic-name">
                                {{ $topic['topic'] }}
                            </div>

                            <div class="topic-accuracy"
                                 style="color: {{ $statusColors[$topic['status']] }}">
                                {{ number_format($topic['accuracy'], 1) }}%
                            </div>

                        </div>

                        <div class="topic-progress">
                            <div class="topic-progress-fill"
                                 style="
                                    width: {{ $topic['accuracy'] }}%;
                                    background: {{ $statusColors[$topic['status']] }};
                                 ">
                            </div>
                        </div>

                        <div class="topic-meta">

                            <span>
                                {{ $topic['correct_answers'] }}/{{ $topic['total_questions'] }} correct
                            </span>

                            <span>
                                {{ $topic['incorrect_answers'] }} incorrect
                            </span>

                                                        <span>
                                Errors across {{ $topic['incorrect_attempts'] }} quiz attempts
                            </span>

                                                        <span class="topic-status status-{{ $topic['status'] }}">
                                {{ $statusLabels[$topic['status']] }}
                            </span>

                            <span class="priority-badge priority-{{ $topic['priority'] }}">
                                {{ strtoupper($topic['priority']) }} PRIORITY
                            </span>

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="gap-empty">
                <span>🧠</span>
                No topic analysis available yet.<br>
                Complete an AI Quiz to discover your learning gaps.
            </div>

        @endif

    
    </section>

    <!-- AI REVISION RECOMMENDATIONS -->

    <div class="section-heading">
        <h2>💡 AI Revision Recommendations</h2>
        <p>Personalised revision suggestions based on your quiz performance.</p>
    </div>

    <section class="section">

        <div class="section-title">
            <div class="section-icon">🎯</div>
            <div>
                <h2>Your Recommended Learning Priorities</h2>
                <p>Focus on the topics that need the most improvement.</p>
            </div>
        </div>

        @if($revisionRecommendations->isNotEmpty())

            <div class="recommendation-list">

                @foreach($revisionRecommendations as $recommendation)

                    <div class="recommendation-card">

                        <div class="recommendation-header">

                            <div class="recommendation-topic">
                                {{ $recommendation['topic'] }}
                            </div>

                            <span class="priority-badge priority-{{ $recommendation['priority'] }}">
                                {{ strtoupper($recommendation['priority']) }} PRIORITY
                            </span>

                        </div>

                        <div class="recommendation-details">
                            Accuracy: {{ number_format($recommendation['accuracy'], 1) }}%
                            &nbsp; | &nbsp;
                            Errors across {{ $recommendation['incorrect_attempts'] }} quiz attempts
                        </div>

                        <div class="recommendation-text">
                            💡 {{ $recommendation['recommendation'] }}
                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="recommendation-empty">
                🎉 Great job! No urgent revision topics have been identified yet.
                <br>
                Continue completing quizzes to improve your learning profile.
            </div>

        @endif

    </section>


<!-- AI LEARNING DNA -->

<div class="section-heading">
    <h2>🧬 AI Learning DNA</h2>
    <p>Discover your unique learning profile through your actual quiz performance.</p>
</div>

<section class="section">

    <div class="section-title">
        <div class="section-icon">🧠</div>
        <div>
            <h2>Your Personal Learning DNA</h2>
            <p>An intelligent profile generated from your learning activity.</p>
        </div>
    </div>

    <div class="dna-profile">

        <div class="dna-profile-header">
            <div class="dna-icon">🧬</div>

            <div>
                <h3>YOUR LEARNER IDENTITY</h3>

                <p>
                    AI-generated learning profile based on your quiz results.
                </p>
            </div>
        </div>

        <div class="dna-learner-type">
            {{ $learningDNA['learner_type'] }}
        </div>

        <div class="dna-description">
            {{ $learningDNA['learner_description'] }}
        </div>

        <div style="margin-top: 16px;">
            <span class="dna-confidence">
                {{ $learningDNA['profile_confidence'] }} confidence
            </span>
        </div>

        <div class="dna-stat-grid">

            <div class="dna-stat">
                <div class="dna-stat-label">Overall Accuracy</div>
                <div class="dna-stat-value">
                    {{ number_format($learningDNA['overall_accuracy'], 1) }}%
                </div>
            </div>

            <div class="dna-stat">
                <div class="dna-stat-label">Questions Analysed</div>
                <div class="dna-stat-value">
                    {{ $learningDNA['total_questions'] }}
                </div>
            </div>

            <div class="dna-stat">
                <div class="dna-stat-label">Topics Analysed</div>
                <div class="dna-stat-value">
                    {{ $learningDNA['total_topics'] }}
                </div>
            </div>

        </div>

    </div>

    <!-- LEARNING STRENGTHS -->

    <div class="dna-insight-card">

        <h3>💪 Your Learning Strengths</h3>

        @if($learningDNA['learning_strengths']->isNotEmpty())

            <div class="dna-topic-list">

                @foreach($learningDNA['learning_strengths'] as $topic)

                    <div class="dna-topic-item">

                        <span class="dna-topic-name">
                            {{ $topic['topic'] }}
                        </span>

                        <span class="dna-topic-score">
                            {{ number_format($topic['accuracy'], 1) }}% mastery
                        </span>

                    </div>

                @endforeach

            </div>

        @else

            <div class="dna-empty">
                More quiz results are needed to identify your strongest topics.
            </div>

        @endif

    </div>

    <!-- LEARNING CHALLENGES -->

    <div class="dna-insight-card">

        <h3>🎯 Areas for Improvement</h3>

        @if($learningDNA['learning_challenges']->isNotEmpty())

            <div class="dna-topic-list">

                @foreach($learningDNA['learning_challenges'] as $topic)

                    <div class="dna-topic-item">

                        <span class="dna-topic-name">
                            {{ $topic['topic'] }}
                        </span>

                        <span style="color: #d68b45; font-size: 12px; font-weight: 800;">
                            {{ number_format($topic['accuracy'], 1) }}% accuracy
                        </span>

                    </div>

                @endforeach

            </div>

        @else

            <div class="dna-empty">
                🎉 No significant learning challenges have been identified from your current quiz results.
            </div>

        @endif

    </div>

    <!-- PERFORMANCE CONSISTENCY -->

    <div class="dna-insight-card">

        <h3>📊 Performance Consistency</h3>

        <div class="dna-consistency">

            <strong>
                {{ $learningDNA['performance_consistency'] }}
            </strong>

            @if($learningDNA['score_standard_deviation'] !== null)

                <span class="dna-topic-score">
                    Score variation:
                    {{ $learningDNA['score_standard_deviation'] }}
                </span>

            @endif

        </div>

        <p style="margin-top: 12px;">
            {{ $learningDNA['consistency_description'] }}
        </p>

    </div>

    <!-- AI LEARNING INSIGHT -->

    <div class="dna-insight-card">

        <h3>💡 AI Learning Insights</h3>

        <p>
            {{ $learningDNA['learning_insight'] }}
        </p>

    </div>

    <!-- PERSONALISED STUDY STRATEGY -->

    <div class="dna-insight-card">

        <h3>🚀 Your Personalised Study Strategy</h3>

        <p>
            {{ $learningDNA['study_strategy'] }}
        </p>

    </div>

</section>

<!-- END AI LEARNING DNA -->


<!-- AI EXAM READINESS PREDICTOR -->
<div class="analytics-section">
    <div class="section-header">
        <div>
            <h2>🎓 AI Exam Readiness Predictor</h2>
            <p>Understand your preparation level based on your learning performance.</p>
        </div>
    </div>

    <div class="exam-readiness-card">

        <div class="exam-readiness-main">

            <div class="readiness-gauge"
                 style="--readiness-progress: {{ $examReadiness['score'] ?? 0 }}%;">
                <div class="readiness-gauge-content">
                    <span class="readiness-gauge-score">
                        {{ $examReadiness['score'] !== null ? $examReadiness['score'] : '--' }}
                    </span>
                    <span class="readiness-gauge-label">READINESS SCORE</span>
                </div>
            </div>

            <div>
                @php
                    $readinessLevelLabels = [
                        'excellent' => 'Excellent Readiness',
                        'good' => 'Good Readiness',
                        'moderate' => 'Moderate Readiness',
                        'at_risk' => 'Needs Improvement',
                        'insufficient_data' => 'Insufficient Data',
                    ];

                    $readinessLevelClasses = [
                        'excellent' => 'readiness-excellent',
                        'good' => 'readiness-good',
                        'moderate' => 'readiness-moderate',
                        'at_risk' => 'readiness-at-risk',
                        'insufficient_data' => 'readiness-insufficient',
                    ];
                @endphp

                <span class="readiness-level {{ $readinessLevelClasses[$examReadiness['level']] ?? 'readiness-insufficient' }}">
                    {{ $readinessLevelLabels[$examReadiness['level']] ?? 'Not Available' }}
                </span>

                <p class="readiness-description">
                    {{ $examReadiness['description'] }}
                </p>

                <div class="readiness-confidence">
                    <strong>Data Confidence:</strong>
                    {{ ucfirst($examReadiness['confidence']) }}
                    <br>
                    <strong>Based on:</strong>
                    {{ $examReadiness['total_quizzes'] }} quizzes and
                    {{ $examReadiness['total_questions'] }} analyzed questions
                </div>
            </div>

        </div>

        <div class="readiness-components">
            @foreach($examReadiness['components'] as $component)
                <div class="readiness-component">

                    <div class="readiness-component-header">
                        <strong>{{ $component['name'] }}</strong>
                        <span>{{ $component['weight'] }}% weight</span>
                    </div>

                    @if($component['score'] !== null)
                        <div class="readiness-component-header">
                            <span>Performance</span>
                            <strong>{{ number_format($component['score'], 1) }}%</strong>
                        </div>

                        <div class="readiness-progress">
                            <div class="readiness-progress-fill"
                                 style="width: {{ min(100, max(0, $component['score'])) }}%;">
                            </div>
                        </div>
                    @else
                        <span style="font-size: 11px; color: #aaa;">
                            Insufficient data
                        </span>
                    @endif

                </div>
            @endforeach
        </div>

        <div style="margin-top: 28px;">
            <h3 style="color: #493d78; font-size: 15px; font-weight: 800;">
                ⚠️ Topics That Need Attention
            </h3>

            @if($examReadiness['risk_topics']->isNotEmpty())
                <div class="exam-risk-list">
                    @foreach($examReadiness['risk_topics'] as $topic)
                        <div class="exam-risk-item">
                            <span class="exam-risk-topic">
                                {{ $topic['topic'] }}
                            </span>

                            <span class="exam-risk-score">
                                {{ number_format($topic['accuracy'], 1) }}%
                            </span>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="exam-readiness-empty">
                    No significant topic risks detected from your analyzed quiz performance.
                </div>
            @endif
        </div>

        <div class="exam-action-plan">
            <h3>💡 Your Personalised Exam Preparation Plan</h3>
            <p>{{ $examReadiness['action_plan'] }}</p>
        </div>

        <p style="margin: 16px 0 0; color: #9993ad; font-size: 10px; line-height: 1.7;">
            This readiness score is an estimate based on your recorded learning
            performance. It is not a guarantee of actual examination results.
        </p>

    </div>
</div>
<!-- END AI EXAM READINESS PREDICTOR -->


    <!-- RECENT QUIZ ATTEMPTS -->


    <div class="section-heading">
        <h2>{{ __('messages.recent_quiz_attempts') }}</h2>
        <p>{{ __('messages.latest_quiz_results') }}</p>
    </div>

    <section class="section">

        <div class="section-title">
            <div class="section-icon">📝</div>
            <div>
                <h2>{{ __('messages.recent_quiz_attempts') }}</h2>
                <p>{{ __('messages.latest_quiz_results') }}</p>
            </div>
        </div>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>{{ __('messages.note') }}</th>
                        <th>{{ __('messages.score') }}</th>
                        <th>{{ __('messages.percentage') }}</th>
                        <th>{{ __('messages.date') }}</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($quizAttempts as $attempt)

                        <tr>

                            <td class="note-title">
                                {{ $attempt->note->title ?? __('messages.deleted_note') }}
                            </td>

                            <td>
                                {{ $attempt->score }}/{{ $attempt->total_questions }}
                            </td>

                            <td>
                                <span class="score-badge">
                                    {{ number_format($attempt->percentage, 1) }}%
                                </span>
                            </td>

                            <td>
                                {{ $attempt->created_at->format('d/m/Y, h:i A') }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="empty">
                                {{ __('messages.no_quiz_attempts') }}
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>


    <footer class="footer">
        © {{ date('Y') }} Mindora AI — {{ __('messages.analytics_footer') }}
    </footer>

</main>

@if($totalQuizzes > 0)

<script>
    const chartLabels = @json($chartLabels);
    const chartScores = @json($chartScores);

    const chartTitle = @json(__('messages.quiz_score_chart'));
    const scoreLabel = @json(__('messages.score_label'));
    const currentLocale = @json(app()->getLocale());

    const isRTL = currentLocale === 'ar';

    const ctx = document.getElementById('performanceChart');

    new Chart(ctx, {
        type: 'line',

        data: {
            labels: chartLabels,

            datasets: [{
                label: chartTitle,
                data: chartScores,

                borderColor: '#8064dc',
                backgroundColor: 'rgba(128, 100, 220, 0.12)',

                borderWidth: 3,

                pointBackgroundColor: '#39b99a',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2,
                pointRadius: 6,
                pointHoverRadius: 9,

                fill: true,
                tension: 0.4
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            locale: currentLocale,

            interaction: {
                intersect: false,
                mode: 'index'
            },

            plugins: {
                legend: {
                    rtl: isRTL,
                    textDirection: isRTL ? 'rtl' : 'ltr',

                    labels: {
                        color: '#77718f',
                        font: {
                            family: 'Segoe UI',
                            size: 12
                        }
                    }
                },

                tooltip: {
                    backgroundColor: '#40366f',
                    padding: 12,
                    cornerRadius: 9,
                    rtl: isRTL,
                    textDirection: isRTL ? 'rtl' : 'ltr',

                    callbacks: {
                        label: function(context) {
                            return scoreLabel + context.parsed.y + '%';
                        }
                    }
                }
            },

            scales: {
                x: {
                    ticks: {
                        color: '#9993ad',
                        maxRotation: 45,
                        minRotation: 0
                    },

                    grid: {
                        color: 'rgba(148, 139, 180, 0.10)'
                    }
                },

                y: {
                    min: 0,
                    max: 100,

                    ticks: {
                        color: '#9993ad',

                        callback: function(value) {
                            return value + '%';
                        }
                    },

                    grid: {
                        color: 'rgba(148, 139, 180, 0.12)'
                    }
                }
            }
        }
    });
</script>

@endif

</body>
</html>
