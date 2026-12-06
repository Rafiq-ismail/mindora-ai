
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ __('messages.register') }} | Mindora AI</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px;
            color: #302b55;
            background:
                radial-gradient(circle at 10% 15%, #dcd5ff, transparent 30%),
                radial-gradient(circle at 90% 85%, #d4e5ff, transparent 32%),
                linear-gradient(135deg, #f8f7ff, #efedff);
        }

        .container {
            width: 100%;
            max-width: 480px;
            padding: 38px 42px;
            border: 1px solid rgba(255,255,255,.9);
            border-radius: 25px;
            background: rgba(255,255,255,.88);
            backdrop-filter: blur(15px);
            box-shadow: 0 20px 55px rgba(76, 60, 150, .13);
        }

        .language {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 18px;
        }

        .language select {
            padding: 9px 12px;
            border: 1px solid #e4e0f2;
            border-radius: 9px;
            background: #faf9ff;
            color: #5142b5;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            outline: none;
        }

        .brand {
            text-align: center;
            margin-bottom: 25px;
        }

        .brand-icon {
            width: 60px;
            height: 60px;
            margin: 0 auto 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 19px;
            color: white;
            font-size: 32px;
            background: linear-gradient(135deg, #7957e8, #4f46c8);
            box-shadow: 0 9px 22px #6558d344;
        }

        h1 {
            margin: 0;
            color: #5142b5;
            font-size: 28px;
            font-weight: 800;
        }

        .tagline {
            margin: 7px 0 0;
            color: #9690b0;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
        }

        .welcome {
            text-align: center;
            margin-bottom: 23px;
        }

        .welcome h2 {
            margin: 0 0 7px;
            color: #39335f;
            font-size: 21px;
        }

        .welcome p {
            margin: 0;
            color: #89849f;
            font-size: 13px;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #4c466e;
            font-size: 13px;
            font-weight: 700;
        }

        input {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #e4e0f2;
            border-radius: 11px;
            outline: none;
            background: #faf9ff;
            color: #39335f;
            font-size: 14px;
            transition: .25s;
        }

        input:focus {
            border-color: #8067df;
            background: white;
            box-shadow: 0 0 0 4px rgba(128,103,223,.11);
        }

        input::placeholder {
            color: #aaa5bd;
        }

        .error-box {
            padding: 11px 15px;
            margin-bottom: 18px;
            border: 1px solid #fecaca;
            border-radius: 11px;
            background: #fff1f2;
        }

        .error {
            margin: 4px 0;
            color: #dc2626;
            font-size: 12px;
            line-height: 1.5;
        }

        button {
            width: 100%;
            margin-top: 8px;
            padding: 15px;
            border: none;
            border-radius: 11px;
            color: white;
            background: linear-gradient(120deg, #7255df, #5142b5);
            box-shadow: 0 8px 18px rgba(101,88,211,.23);
            font-size: 14px;
            font-weight: 800;
            cursor: pointer;
            transition: .25s;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 23px rgba(101,88,211,.32);
        }

        .login {
            margin: 22px 0 0;
            text-align: center;
            color: #89849f;
            font-size: 13px;
            line-height: 1.7;
        }

        a {
            color: #6554c7;
            font-weight: 800;
            text-decoration: none;
        }

        a:hover {
            color: #4033a8;
            text-decoration: underline;
        }

        .footer {
            margin-top: 23px;
            text-align: center;
            color: #aaa5bd;
            font-size: 11px;
        }

        html[dir="rtl"] .language {
            justify-content: flex-start;
        }

        html[dir="rtl"] label,
        html[dir="rtl"] input {
            text-align: right;
        }

        @media(max-width: 480px) {
            .container {
                padding: 30px 23px;
                border-radius: 20px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="language">
        <form action="{{ route('language.update') }}" method="POST">
            @csrf
            <select name="language" onchange="this.form.submit()" aria-label="Select language">
                <option value="ms" {{ app()->getLocale() === 'ms' ? 'selected' : '' }}>🇲🇾 Bahasa Melayu</option>
                <option value="en" {{ app()->getLocale() === 'en' ? 'selected' : '' }}>🇬🇧 English</option>
                <option value="ar" {{ app()->getLocale() === 'ar' ? 'selected' : '' }}>🇸🇦 العربية</option>
                <option value="zh" {{ app()->getLocale() === 'zh' ? 'selected' : '' }}>🇨🇳 中文</option>
                <option value="es" {{ app()->getLocale() === 'es' ? 'selected' : '' }}>🇪🇸 Español</option>
                <option value="fr" {{ app()->getLocale() === 'fr' ? 'selected' : '' }}>🇫🇷 Français</option>
                <option value="ja" {{ app()->getLocale() === 'ja' ? 'selected' : '' }}>🇯🇵 日本語</option>
                <option value="ko" {{ app()->getLocale() === 'ko' ? 'selected' : '' }}>🇰🇷 한국어</option>
                <option value="id" {{ app()->getLocale() === 'id' ? 'selected' : '' }}>🇮🇩 Bahasa Indonesia</option>
            </select>
        </form>
    </div>

    <div class="brand">
        <div class="brand-icon">✦</div>
        <h1>Mindora AI</h1>
        <p class="tagline">LEARN SMARTER. VISUALIZE BETTER.</p>
    </div>

    <div class="welcome">
        <h2>{{ __('messages.create_account') }}</h2>
        <p>{{ __('messages.register_description') }}</p>
    </div>

    @if ($errors->any())
        <div class="error-box">
            @foreach ($errors->all() as $error)
                <p class="error">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('register.submit') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="name">{{ __('messages.full_name') }}</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                placeholder="{{ __('messages.enter_full_name') }}"
                autocomplete="name"
                required
            >
        </div>

        <div class="form-group">
            <label for="email">{{ __('messages.email_address') }}</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="{{ __('messages.enter_email') }}"
                autocomplete="email"
                required
            >
        </div>

        <div class="form-group">
            <label for="password">{{ __('messages.password') }}</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="{{ __('messages.create_password') }}"
                autocomplete="new-password"
                required
            >
        </div>

        <div class="form-group">
            <label for="password_confirmation">{{ __('messages.confirm_password') }}</label>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                placeholder="{{ __('messages.enter_confirm_password') }}"
                autocomplete="new-password"
                required
            >
        </div>

        <button type="submit">{{ __('messages.create_my_account') }} →</button>
    </form>

    <p class="login">
        {{ __('messages.already_account') }}
        <a href="{{ route('login') }}">{{ __('messages.login_here') }}</a>
    </p>

    <div class="footer">
        © {{ date('Y') }} Mindora AI. {{ __('messages.all_rights_reserved') }}
    </div>

</div>

</body>
</html>
