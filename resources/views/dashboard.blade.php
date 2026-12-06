
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}"
      dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ __('messages.dashboard') }} | Mindora AI</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            color: #29264b;
            background:
                radial-gradient(circle at 10% 15%, #dcd5ff 0, transparent 28%),
                radial-gradient(circle at 90% 20%, #d4e5ff 0, transparent 30%),
                radial-gradient(circle at 50% 100%, #eadcff 0, transparent 35%),
                linear-gradient(135deg, #f8f7ff, #f0efff 55%, #f7f5ff);
            overflow-x: hidden;
        }

        body::before,
        body::after {
            content: "";
            position: fixed;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            filter: blur(85px);
            opacity: .35;
            pointer-events: none;
            z-index: -1;
        }

        body::before {
            background: #a78bfa;
            top: 180px;
            left: -140px;
        }

        body::after {
            background: #60a5fa;
            bottom: -100px;
            right: -100px;
        }

        header {
            position: sticky;
            top: 0;
            z-index: 10;
            padding: 17px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            background: rgba(255, 255, 255, .78);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border-bottom: 1px solid rgba(255,255,255,.8);
            box-shadow: 0 5px 25px rgba(68, 52, 130, .06);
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
            background: linear-gradient(135deg, #7957e8, #4f46c8);
            box-shadow: 0 6px 15px #6558d344;
        }

        header h2 {
            margin: 0;
            font-size: 23px;
            font-weight: 800;
            letter-spacing: -.6px;
            color: #5142b5;
        }

        .brand small {
            display: block;
            margin-top: 2px;
            color: #8883a9;
            font-size: 10px;
            letter-spacing: 1.7px;
            font-weight: 700;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .logout-btn {
            padding: 11px 20px;
            border: 1px solid #e4defb;
            border-radius: 11px;
            background: white;
            color: #6554c7;
            font-weight: 700;
            cursor: pointer;
            transition: .25s;
        }

        .logout-btn:hover {
            background: #6554c7;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 7px 16px #6558d333;
        }

        .language-switcher {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 11px;
            border: 1px solid #e4defb;
            border-radius: 11px;
            background: white;
            color: #6554c7;
            font-size: 13px;
            font-weight: 600;
        }

        .language-switcher select {
            max-width: 145px;
            padding: 5px;
            border: none;
            outline: none;
            background: transparent;
            color: #5142b5;
            font-weight: 600;
            cursor: pointer;
        }

        main {
            max-width: 1400px;
            margin: auto;
            padding: 45px 7% 70px;
        }

        .welcome {
            position: relative;
            overflow: hidden;
            padding: 42px;
            border-radius: 25px;
            color: white;
            background: linear-gradient(120deg, #4936a8 0%, #7255df 55%, #8d79ed 100%);
            box-shadow: 0 18px 40px rgba(85, 65, 180, .2);
        }

        .welcome::before {
            content: "";
            position: absolute;
            width: 280px;
            height: 280px;
            border: 1px solid rgba(255,255,255,.18);
            border-radius: 50%;
            right: -50px;
            top: -120px;
            box-shadow:
                0 0 0 35px rgba(255,255,255,.04),
                0 0 0 75px rgba(255,255,255,.035);
        }

        .welcome::after {
            content: "✦";
            position: absolute;
            right: 13%;
            bottom: 22px;
            font-size: 75px;
            color: rgba(255,255,255,.15);
        }

        .welcome-content {
            position: relative;
            z-index: 1;
            max-width: 700px;
        }

        .welcome-label {
            display: inline-block;
            padding: 7px 13px;
            margin-bottom: 12px;
            border: 1px solid rgba(255,255,255,.3);
            border-radius: 30px;
            background: rgba(255,255,255,.13);
            font-size: 11px;
            letter-spacing: 1.5px;
            font-weight: 700;
        }

        .welcome h1 {
            margin: 8px 0 12px;
            font-size: clamp(27px, 4vw, 39px);
            letter-spacing: -.8px;
        }

        .welcome p {
            margin: 0;
            max-width: 600px;
            color: #eeeaff;
            font-size: 15px;
            line-height: 1.8;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: end;
            margin: 42px 0 20px;
            gap: 15px;
        }

        .section-heading h2 {
            margin: 0 0 6px;
            color: #37305f;
            font-size: 23px;
        }

        .section-heading p {
            margin: 0;
            color: #85809e;
            font-size: 13px;
        }

        .section-tag {
            color: #7563ca;
            background: #ebe7ff;
            border: 1px solid #ddd5ff;
            padding: 7px 13px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }

        .card {
            position: relative;
            display: flex;
            flex-direction: column;
            min-height: 225px;
            padding: 25px;
            overflow: hidden;
            border-radius: 20px;
            text-decoration: none;
            color: inherit;
            background: rgba(255,255,255,.82);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,.95);
            box-shadow: 0 8px 25px rgba(70, 57, 130, .07);
            transition: .3s ease;
        }

        .card::after {
            content: "";
            position: absolute;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            right: -55px;
            top: -55px;
            background: var(--soft);
            opacity: .8;
            transition: .3s;
        }

        .card:hover {
            transform: translateY(-7px);
            box-shadow: 0 17px 35px rgba(70, 57, 130, .13);
            border-color: var(--accent);
        }

        .card:hover::after {
            transform: scale(1.5);
        }

        .card-icon {
            position: relative;
            z-index: 1;
            width: 49px;
            height: 49px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 19px;
            border-radius: 15px;
            background: var(--soft);
            color: var(--accent);
            font-size: 25px;
        }

        .card h3 {
            position: relative;
            z-index: 1;
            margin: 0 0 10px;
            color: #39335f;
            font-size: 17px;
        }

        .card p {
            position: relative;
            z-index: 1;
            margin: 0;
            color: #85809e;
            font-size: 13px;
            line-height: 1.75;
        }

        .card-link {
            position: relative;
            z-index: 1;
            display: inline-block;
            margin-top: auto;
            padding-top: 18px;
            color: var(--accent);
            font-size: 12px;
            font-weight: 800;
        }

        .card-link span {
            display: inline-block;
            transition: .2s;
        }

        .card:hover .card-link span {
            transform: translateX(5px);
        }

        .purple { --accent: #7654d8; --soft: #eee8ff; }
        .blue { --accent: #3979d8; --soft: #e5efff; }
        .pink { --accent: #d052a0; --soft: #ffe8f5; }
        .orange { --accent: #d88a36; --soft: #fff1df; }
        .teal { --accent: #299d99; --soft: #e1f7f3; }
        .indigo { --accent: #5559c9; --soft: #e9eaff; }
        .green { --accent: #329b70; --soft: #e3f7ec; }

        footer {
            padding: 25px 7%;
            text-align: center;
            color: #9993b0;
            font-size: 12px;
        }

        html[dir="rtl"] .brand,
        html[dir="rtl"] .header-actions {
            flex-direction: row-reverse;
        }

        html[dir="rtl"] .welcome,
        html[dir="rtl"] .section-heading,
        html[dir="rtl"] .card {
            text-align: right;
        }

        @media(max-width: 950px) {
            .cards {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media(max-width: 600px) {
            header {
                padding: 14px 5%;
            }

            header h2 {
                font-size: 19px;
            }

            .brand-icon {
                width: 38px;
                height: 38px;
            }

            .logout-btn {
                padding: 9px 13px;
            }

            main {
                padding: 28px 5% 45px;
            }

            .welcome {
                padding: 29px 23px;
                border-radius: 20px;
            }

            .welcome p {
                font-size: 13px;
            }

            .cards {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .card {
                min-height: 205px;
            }

            .section-heading {
                align-items: start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="brand">
        <div class="brand-icon">✦</div>
        <div>
            <h2>Mindora AI</h2>
            <small>{{ __('messages.tagline') }}</small>
        </div>
    </div>

    <div class="header-actions">

        @include('partials.language-switcher')

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-btn">
                ↗ {{ __('messages.logout') }}
            </button>
        </form>

    </div>
</header>

<main>

    <section class="welcome">
        <div class="welcome-content">
            <span class="welcome-label">
                ✦ {{ __('messages.welcome') }}
            </span>

            <h1>{{ __('messages.welcome') }}, {{ Auth::user()->name }}!</h1>

            <p>
                {{ __('messages.dashboard_intro') }}
            </p>
        </div>
    </section>

    <section class="section-heading">
        <div>
            <h2>{{ __('messages.explore_tools') }}</h2>
            <p>{{ __('messages.choose_tool') }}</p>
        </div>

        <span class="section-tag">8 {{ __('messages.learning_tools') }}</span>
    </section>

    <section class="cards">

        <a href="{{ route('notes.index', ['feature' => 'mindmap']) }}"
           class="card purple">
            <div class="card-icon">🧠</div>
            <h3>{{ __('messages.ai_mind_map') }}</h3>
            <p>{{ __('messages.mindmap_description') }}</p>
            <span class="card-link">{{ __('messages.explore_mindmap') }} <span>→</span></span>
        </a>

        <a href="{{ route('notes.index', ['feature' => 'summary']) }}"
           class="card blue">
            <div class="card-icon">📝</div>
            <h3>{{ __('messages.ai_summary') }}</h3>
            <p>{{ __('messages.summary_description') }}</p>
            <span class="card-link">{{ __('messages.generate_summary') }} <span>→</span></span>
        </a>

        <a href="{{ route('notes.index', ['feature' => 'quiz']) }}"
           class="card pink">
            <div class="card-icon">📚</div>
            <h3>{{ __('messages.ai_quiz') }}</h3>
            <p>{{ __('messages.quiz_description') }}</p>
            <span class="card-link">{{ __('messages.start_quiz') }} <span>→</span></span>
        </a>

        <a href="{{ route('notes.index', ['feature' => 'flashcards']) }}"
           class="card orange">
            <div class="card-icon">🗂️</div>
            <h3>{{ __('messages.ai_flashcards') }}</h3>
            <p>{{ __('messages.flashcards_description') }}</p>
            <span class="card-link">{{ __('messages.study_flashcards') }} <span>→</span></span>
        </a>

        <a href="{{ route('notes.index', ['feature' => 'assistant']) }}"
           class="card teal">
            <div class="card-icon">🤖</div>
            <h3>{{ __('messages.learning_assistant') }}</h3>
            <p>{{ __('messages.assistant_description') }}</p>
            <span class="card-link">{{ __('messages.ask_ai') }} <span>→</span></span>
        </a>

        <a href="{{ route('analytics.index') }}"
           class="card indigo">
            <div class="card-icon">📊</div>
            <h3>{{ __('messages.learning_analytics') }}</h3>
            <p>{{ __('messages.analytics_description') }}</p>
            <span class="card-link">{{ __('messages.view_analytics') }} <span>→</span></span>
        </a>

        <a href="{{ route('revision-scheduler.index') }}"
   class="card green">
    <div class="card-icon">📅</div>
    <h3>Smart Revision Scheduler</h3>
    <p>Generate personalized revision schedules based on your quiz performance and weak topics.</p>
    <span class="card-link">View Revision Plan <span>→</span></span>
</a>

        <a href="{{ route('notes.index') }}"
           class="card green">
            <div class="card-icon">📄</div>
            <h3>{{ __('messages.my_notes') }}</h3>
            <p>{{ __('messages.notes_description') }}</p>
            <span class="card-link">{{ __('messages.manage_notes') }} <span>→</span></span>
        </a>

    </section>

</main>

<footer>
    © {{ date('Y') }} Mindora AI. {{ __('messages.tagline') }}.
</footer>

</body>
</html>
