
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('messages.my_notes') }} | Mindora AI</title>

    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Arial, sans-serif; }

        body {
            margin: 0;
            min-height: 100vh;
            color: #29254b;
            background:
                radial-gradient(ellipse at 10% 10%, #ded7ff 0%, transparent 35%),
                radial-gradient(ellipse at 90% 20%, #d5e5ff 0%, transparent 32%),
                radial-gradient(ellipse at 70% 90%, #eadcff 0%, transparent 35%),
                linear-gradient(135deg, #f8f7ff, #f1f3ff 55%, #faf7ff);
            background-attachment: fixed;
            overflow-x: hidden;
        }

        body::before, body::after {
            content: "";
            position: fixed;
            width: 350px;
            height: 350px;
            border-radius: 50%;
            filter: blur(90px);
            opacity: .35;
            z-index: -1;
            pointer-events: none;
        }

        body::before { background: #a78bfa; top: 15%; left: -180px; }
        body::after { background: #60a5fa; bottom: 0; right: -180px; }

        header {
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            background: rgba(255,255,255,.78);
            backdrop-filter: blur(18px);
            border-bottom: 1px solid rgba(255,255,255,.8);
            box-shadow: 0 5px 25px rgba(66,52,130,.06);
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .header-right {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
        }

        .brand {
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -.8px;
            background: linear-gradient(100deg, #5741c8, #8b5cf6, #4389e9);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        header a {
            color: #6654c9;
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
        }

        header a:hover { color: #3825a8; }

        main { max-width: 1120px; margin: 45px auto; padding: 0 22px 60px; }

        .hero {
            position: relative;
            overflow: hidden;
            padding: 42px;
            border-radius: 24px;
            color: white;
            background: linear-gradient(120deg, #4534a5, #7052d9 52%, #4389e9);
            box-shadow: 0 18px 45px rgba(83,65,180,.22);
            margin-bottom: 35px;
        }

        .hero::before {
            content: "";
            position: absolute;
            width: 280px;
            height: 280px;
            border: 1px solid rgba(255,255,255,.17);
            border-radius: 50%;
            right: -55px;
            top: -140px;
            box-shadow: 0 0 0 35px rgba(255,255,255,.04), 0 0 0 70px rgba(255,255,255,.035);
        }

        .hero::after {
            content: "✦";
            position: absolute;
            right: 12%;
            bottom: 15px;
            font-size: 65px;
            color: rgba(255,255,255,.16);
        }

        .hero-content { position: relative; z-index: 1; }

        .eyebrow {
            display: inline-block;
            padding: 7px 13px;
            border: 1px solid rgba(255,255,255,.28);
            background: rgba(255,255,255,.13);
            border-radius: 30px;
            font-size: 11px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 14px;
        }

        .hero h1 { margin: 0 0 12px; font-size: 34px; letter-spacing: -.8px; }
        .hero p { margin: 0; line-height: 1.8; color: #e8e5ff; max-width: 620px; }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin: 35px 0 18px;
        }

        .section-heading h2 { font-size: 22px; margin: 0; color: #30285f; }
        .section-heading span { color: #827ba4; font-size: 13px; }

        .upload-box, .note-card {
            background: rgba(255,255,255,.82);
            backdrop-filter: blur(14px);
            border: 1px solid rgba(255,255,255,.95);
            border-radius: 19px;
            padding: 27px;
            margin-bottom: 22px;
            box-shadow: 0 8px 30px rgba(62,49,130,.07);
            transition: .25s ease;
        }

        .upload-box:hover, .note-card:hover {
            box-shadow: 0 14px 35px rgba(86,68,170,.12);
            transform: translateY(-2px);
        }

        .upload-box h2 { color: #5140b3; margin: 0 0 22px; font-size: 20px; }

        label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #514b76;
            margin-bottom: 8px;
        }

        input, textarea {
            width: 100%;
            padding: 14px 15px;
            margin: 0 0 20px;
            border: 1px solid #e3e0f2;
            border-radius: 11px;
            background: #fbfaff;
            color: #29254b;
            font-size: 14px;
            outline: none;
            transition: .2s;
        }

        input:focus, textarea:focus {
            border-color: #8b72ed;
            box-shadow: 0 0 0 4px rgba(139,114,237,.12);
        }

        textarea { min-height: 140px; resize: vertical; }

        .upload-divider {
            text-align: center;
            color: #938ba9;
            font-size: 12px;
            margin: 0 0 17px;
        }

        button, .action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            border: none;
            padding: 11px 17px;
            border-radius: 10px;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            transition: .2s;
        }

        .primary-btn {
            color: white;
            background: linear-gradient(110deg, #5c45c9, #8764ed);
            box-shadow: 0 5px 14px rgba(104,78,210,.2);
        }

        .primary-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(104,78,210,.3); }

        .note-card { padding: 25px; }

        .note-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
        }

        .note-card h3 { margin: 0 0 12px; color: #39306e; font-size: 19px; overflow-wrap: anywhere; }

        .note-meta { display: flex; flex-wrap: wrap; gap: 15px; color: #8983a2; font-size: 12px; }

        .type-pill {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            color: #6651c6;
            background: #eeeaff;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .6px;
            white-space: nowrap;
        }

        .note-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 9px;
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid #f0eef8;
        }

        .ai-action { color: white; background: linear-gradient(110deg, #5b43c4, #8261e9); box-shadow: 0 4px 12px rgba(91,67,196,.16); }
        .ai-action:hover { transform: translateY(-2px); box-shadow: 0 7px 17px rgba(91,67,196,.25); }
        .view { color: #5e4cc0; background: #eeeaff; }
        .download { color: #16845a; background: #e5f7ee; }
        .delete { color: #d34459; background: #fff0f1; }

        .view:hover, .download:hover, .delete:hover { filter: brightness(.96); transform: translateY(-1px); }

        .delete-form { margin: 0; }

        .message {
            padding: 14px 17px;
            border-radius: 11px;
            color: #16754c;
            background: #e7f8ef;
            border: 1px solid #c7efd9;
            margin-bottom: 20px;
        }

        .error {
            padding: 12px 17px;
            border-radius: 11px;
            color: #c12e45;
            background: #fff0f2;
            border: 1px solid #ffd6dc;
            margin-bottom: 20px;
        }

        .empty-state {
            text-align: center;
            padding: 42px 20px;
            border: 1px dashed #c9c0ee;
            background: rgba(255,255,255,.55);
            border-radius: 18px;
            color: #77708f;
        }

        .empty-icon { font-size: 38px; margin-bottom: 12px; }

        footer { text-align: center; color: #9992b0; font-size: 12px; padding: 10px 20px 25px; }

        [dir="rtl"] body { text-align: right; }
        [dir="rtl"] .hero::before { right: auto; left: -55px; }
        [dir="rtl"] .hero::after { right: auto; left: 12%; }
        [dir="rtl"] .note-actions { direction: rtl; }

        @media(max-width: 650px) {
            header { padding: 17px 5%; }
            main { margin-top: 25px; padding: 0 15px 40px; }
            .hero { padding: 29px 23px; }
            .hero h1 { font-size: 27px; }
            .upload-box, .note-card { padding: 21px; }
            .note-top { flex-direction: column; }
            .section-heading { align-items: flex-start; flex-direction: column; }
            .note-actions { align-items: stretch; }
            .note-actions .action-btn, .note-actions button { flex: 1; }
            .delete-form { display: flex; flex: 1; }
            .delete-form button { width: 100%; }
        }
    </style>
</head>

<body>

@php
    $featureRoutes = [
        'mindmap' => 'notes.mindmap',
        'summary' => 'notes.summary',
        'quiz' => 'notes.quiz',
        'flashcards' => 'notes.flashcards',
        'assistant' => 'notes.learning-assistant',
    ];

    $featureDetails = [
        'mindmap' => [
            'title' => __('messages.ai_mind_map'),
            'description' => __('messages.mindmap_description'),
            'button' => __('messages.explore_mindmap'),
        ],
        'summary' => [
            'title' => __('messages.ai_summary'),
            'description' => __('messages.summary_description'),
            'button' => __('messages.generate_summary'),
        ],
        'quiz' => [
            'title' => __('messages.ai_quiz'),
            'description' => __('messages.quiz_description'),
            'button' => __('messages.start_quiz'),
        ],
        'flashcards' => [
            'title' => __('messages.ai_flashcards'),
            'description' => __('messages.flashcards_description'),
            'button' => __('messages.study_flashcards'),
        ],
        'assistant' => [
            'title' => __('messages.learning_assistant'),
            'description' => __('messages.assistant_description'),
            'button' => __('messages.ask_ai'),
        ],
    ];

    $selectedFeature = request()->query('feature');

    if (!array_key_exists($selectedFeature, $featureRoutes)) {
        $selectedFeature = null;
    }
@endphp

<header>
    <div class="brand">✦ Mindora AI</div>

    <div class="header-right">
        @include('partials.language-switcher')

        <a href="{{ route('dashboard') }}">
            ← {{ __('messages.back') }} {{ __('messages.dashboard') }}
        </a>
    </div>
</header>

<main>

    <section class="hero">
        <div class="hero-content">
            <span class="eyebrow">{{ __('messages.my_notes') }}</span>

            @if($selectedFeature)
                <h1>{{ $featureDetails[$selectedFeature]['title'] }}</h1>
                <p>{{ $featureDetails[$selectedFeature]['description'] }}</p>
            @else
                <h1>{{ __('messages.my_notes') }}</h1>
                <p>{{ __('messages.notes_description') }}</p>
            @endif
        </div>
    </section>

    @if(session('success'))
        <div class="message">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <section class="upload-box">
        <h2>＋ {{ __('messages.upload_note') }}</h2>

        <form action="{{ route('notes.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <label>{{ __('messages.note_title') }}</label>
            <input type="text"
                   name="title"
                   placeholder="{{ __('messages.enter_note_title') }}"
                   value="{{ old('title') }}"
                   required>

            <label>{{ __('messages.upload_material') }}</label>
            <input type="file" name="file" accept=".pdf,.docx,.txt">

            <p class="upload-divider">— {{ __('messages.or_write_manually') }} —</p>

            <label>{{ __('messages.note_content') }}</label>
            <textarea name="content"
                      placeholder="{{ __('messages.write_notes_here') }}">{{ old('content') }}</textarea>

            <button type="submit" class="primary-btn">
                {{ __('messages.save_note') }} →
            </button>
        </form>
    </section>

    <div class="section-heading">
        <h2>{{ __('messages.my_notes') }}</h2>
        <span>{{ __('messages.learning_materials') }}</span>
    </div>

    @forelse($notes as $note)
        <article class="note-card">
            <div class="note-top">
                <div>
                    <h3>{{ $note->title }}</h3>

                    <div class="note-meta">
                        <span>📅 {{ $note->created_at->format('d M Y, h:i A') }}</span>
                        <span>📄 {{ strtoupper($note->file_type ?? 'TEXT') }}</span>
                    </div>
                </div>

                <span class="type-pill">
                    {{ strtoupper($note->file_type ?? 'TEXT') }} {{ __('messages.note_label') }}
                </span>
            </div>

            <div class="note-actions">
                @if($selectedFeature)
                    <a href="{{ route($featureRoutes[$selectedFeature], $note->id) }}"
                       class="action-btn ai-action">
                        ✦ {{ $featureDetails[$selectedFeature]['button'] }}
                    </a>
                @else
                    <a href="{{ route('notes.show', $note->id) }}" class="action-btn view">
                        {{ __('messages.view') }} {{ __('messages.note_label') }}
                    </a>
                @endif

                @if($note->file_path)
                    <a href="{{ route('notes.download', $note->id) }}" class="action-btn download">
                        ↓ {{ __('messages.download') }} {{ __('messages.file') }}
                    </a>
                @endif

                <form action="{{ route('notes.destroy', $note->id) }}"
                      method="POST"
                      class="delete-form"
                      onsubmit="return confirm(@js(__('messages.confirm_delete_note')))">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="delete">
                        {{ __('messages.delete') }} {{ __('messages.note_label') }}
                    </button>
                </form>
            </div>
        </article>
    @empty
        <div class="empty-state">
            <div class="empty-icon">📚</div>
            <h3>{{ __('messages.no_notes') }}</h3>
            <p>{{ __('messages.upload_first_note') }}</p>
        </div>
    @endforelse

</main>

<footer>
    © {{ date('Y') }} Mindora AI · {{ __('messages.tagline') }}
</footer>

</body>
</html>
