
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ __('messages.ai_summary') }} - Mindora AI</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #f5f3ff, #eef2ff, #f0f9ff);
            color: #27304f;
            padding: 35px 20px;
        }

        .container {
            max-width: 1050px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .logo {
            font-size: 25px;
            font-weight: 800;
            background: linear-gradient(90deg, #6558d3, #8b5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .back-link {
            text-decoration: none;
            color: #6558d3;
            font-weight: 600;
            background: white;
            padding: 11px 20px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(70, 60, 150, 0.07);
            transition: 0.3s;
        }

        .back-link:hover {
            transform: translateY(-2px);
            background: #f5f3ff;
        }

        .hero {
            background: linear-gradient(120deg, #6558d3, #818cf8, #6366f1);
            color: white;
            padding: 35px;
            border-radius: 22px;
            margin-bottom: 25px;
            box-shadow: 0 12px 30px rgba(101, 88, 211, 0.18);
        }

        .hero-label {
            display: inline-block;
            background: rgba(255,255,255,0.18);
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 15px;
        }

        .hero h1 {
            font-size: 30px;
            margin-bottom: 10px;
        }

        .hero p {
            font-size: 15px;
            line-height: 1.7;
            opacity: 0.92;
        }

        .card {
            background: rgba(255,255,255,0.94);
            padding: 35px;
            border-radius: 22px;
            box-shadow: 0 8px 30px rgba(50, 60, 120, 0.07);
            border: 1px solid rgba(255,255,255,0.8);
        }

        .section-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }

        .icon {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ede9fe;
            color: #6558d3;
            border-radius: 13px;
            font-size: 21px;
            flex-shrink: 0;
        }

        .section-heading h2 {
            font-size: 21px;
            color: #30385b;
        }

        .note-title {
            color: #7b82a0;
            font-size: 14px;
            margin-bottom: 25px;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .divider {
            border: none;
            height: 1px;
            background: #ececf5;
            margin-bottom: 25px;
        }

        .summary-content {
            white-space: pre-wrap;
            overflow-wrap: anywhere;
            line-height: 1.9;
            font-size: 16px;
            color: #424b68;
            padding: 25px;
            background: #fafaff;
            border: 1px solid #eeedfa;
            border-radius: 16px;
        }

        .button-group {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 28px;
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 13px 22px;
            background: linear-gradient(100deg, #6558d3, #8175e8);
            color: white;
            text-decoration: none;
            border-radius: 11px;
            font-size: 14px;
            font-weight: 600;
            transition: 0.3s;
            box-shadow: 0 5px 13px rgba(101, 88, 211, 0.16);
        }

        .button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(101, 88, 211, 0.25);
        }

        .button.secondary {
            background: white;
            color: #6558d3;
            border: 1px solid #dedafa;
            box-shadow: none;
        }

        .footer {
            text-align: center;
            margin-top: 25px;
            color: #9299b2;
            font-size: 12px;
        }

        [dir="rtl"] body {
            text-align: right;
        }

        @media (max-width: 600px) {
            body {
                padding: 20px 14px;
            }

            .hero {
                padding: 25px;
            }

            .hero h1 {
                font-size: 24px;
            }

            .card {
                padding: 22px;
            }

            .summary-content {
                padding: 18px;
                font-size: 15px;
            }

            .button {
                width: 100%;
            }

            .button-group {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div class="logo">Mindora AI</div>

        @include('partials.language-switcher')

        <a href="{{ route('dashboard') }}" class="back-link">
            ← {{ __('messages.dashboard') }}
        </a>
    </div>

    <div class="hero">
        <span class="hero-label">
            ✦ {{ __('messages.ai_powered_learning') }}
        </span>

        <h1>{{ __('messages.ai_summary') }}</h1>

        <p>
            {{ __('messages.summary_description') }}
        </p>
    </div>

    <div class="card">

        <div class="section-heading">
            <div class="icon">✧</div>
            <h2>{{ __('messages.your_ai_summary') }}</h2>
        </div>

        <p class="note-title">
            {{ __('messages.based_on_note') }}:
            <strong>{{ $note->title }}</strong>
        </p>

        <hr class="divider">

        <div class="summary-content">{{ $summary }}</div>

        <div class="button-group">

            <a href="{{ route('notes.show', $note->id) }}" class="button">
                ← {{ __('messages.back_to_note') }}
            </a>

            <a href="{{ route('notes.index') }}" class="button secondary">
                {{ __('messages.my_notes') }}
            </a>

        </div>

    </div>

    <div class="footer">
        © {{ date('Y') }} Mindora AI · {{ __('messages.tagline') }}
    </div>

</div>

</body>
</html>
