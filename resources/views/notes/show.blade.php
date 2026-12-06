
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ __('messages.view_note') }} - Mindora AI</title>

    <style>
        * {
            box-sizing: border-box;
        }

        :root {
            --primary: #6854d9;
            --primary-dark: #5142b5;
            --text: #302b55;
            --muted: #8b87a5;
            --border: #eceaf7;
            --surface: #ffffff;
            --background: #f6f5ff;
        }

        body {
            margin: 0;
            min-height: 100vh;
            padding: 35px 24px 60px;
            font-family: 'Segoe UI', Arial, sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at 8% 8%, rgba(190, 178, 255, .30), transparent 27%),
                radial-gradient(circle at 92% 90%, rgba(173, 210, 255, .32), transparent 30%),
                linear-gradient(135deg, #f8f7ff, #f0f2ff, #f8faff);
        }

        a {
            text-decoration: none;
        }

        .container {
            width: 100%;
            max-width: 1160px;
            margin: auto;
        }

        /* Top navigation */

        .top-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 25px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            color: var(--primary-dark);
            font-size: 19px;
            font-weight: 800;
            letter-spacing: -.4px;
        }

        .brand-icon {
            width: 39px;
            height: 39px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            color: white;
            font-size: 21px;
            background: linear-gradient(135deg, #7957e8, #4f46c8);
            box-shadow: 0 5px 14px rgba(101, 88, 211, .25);
        }

        /* Main card */

        .note-card {
            padding: 38px;
            border: 1px solid rgba(255,255,255,.9);
            border-radius: 25px;
            background: rgba(255,255,255,.94);
            box-shadow: 0 18px 55px rgba(76, 60, 150, .09);
            animation: fadeIn .5s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(12px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .note-heading {
            display: flex;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 28px;
        }

        .document-icon {
            width: 66px;
            height: 66px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 19px;
            font-size: 31px;
            color: white;
            background: linear-gradient(135deg, #8067e8, #5142b5);
            box-shadow: 0 9px 20px rgba(101, 88, 211, .22);
        }

        .heading-content {
            flex: 1;
            min-width: 0;
        }

        .eyebrow {
            margin: 1px 0 8px;
            color: #8b80c9;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        h1 {
            margin: 0;
            color: #342c70;
            font-size: clamp(23px, 3vw, 31px);
            font-weight: 800;
            line-height: 1.35;
            overflow-wrap: anywhere;
        }

        .heading-subtitle {
            margin: 9px 0 0;
            color: var(--muted);
            font-size: 13px;
        }

        /* Metadata */

        .metadata {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 30px;
        }

        .meta-item {
            min-width: 0;
            padding: 17px;
            border: 1px solid #eeecfa;
            border-radius: 15px;
            background: linear-gradient(145deg, #fbfaff, #f6f5ff);
        }

        .meta-label {
            display: block;
            margin-bottom: 8px;
            color: #9791b0;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .7px;
        }

        .meta-value {
            display: block;
            color: #5142a8;
            font-size: 13px;
            font-weight: 700;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .file-type {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 6px 11px;
            border-radius: 8px;
            color: #5142b5;
            background: #eae7ff;
            font-size: 12px;
            font-weight: 800;
        }

        /* Note content */

        .section-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }

        .section-icon {
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            background: #eeebff;
            font-size: 19px;
        }

        .section-heading h2 {
            margin: 0;
            color: #39316f;
            font-size: 19px;
            font-weight: 800;
        }

        .section-description {
            margin: 5px 0 0;
            color: #9994ad;
            font-size: 12px;
        }

        .content {
            min-height: 180px;
            max-height: 650px;
            overflow-y: auto;
            padding: 26px;
            border: 1px solid #eae8f6;
            border-radius: 17px;
            background: linear-gradient(145deg, #fbfaff, #f7f7ff);
            color: #41405c;
            font-size: 15px;
            line-height: 1.95;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .content::-webkit-scrollbar {
            width: 7px;
        }

        .content::-webkit-scrollbar-thumb {
            border-radius: 10px;
            background: #d6d0f2;
        }


/* Translation Tools */

.translation-panel {
    margin-bottom: 28px;
    padding: 20px;
    border: 1px solid #e8e3ff;
    border-radius: 17px;
    background: linear-gradient(135deg, #faf8ff, #f1efff);
}

.translation-description {
    margin: 0 0 15px;
    color: #85809f;
    font-size: 13px;
    line-height: 1.7;
}

.translation-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.translation-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 10px 17px;
    border: 0;
    border-radius: 10px;
    font-size: 12px;
    font-weight: 800;
    cursor: pointer;
    transition: .2s;
}

.translation-button:hover {
    transform: translateY(-2px);
}

.translate-button {
    color: white;
    background: linear-gradient(120deg, #8067e8, #5142b5);
}

.original-button {
    color: #5142b5;
    background: #eae7ff;
}

.translated-button {
    color: white;
    background: linear-gradient(120deg, #7455dc, #5142b5);
}

.translation-status {
    margin-top: 14px;
    padding: 11px 14px;
    border-radius: 9px;
    font-size: 12px;
    font-weight: 700;
}

.translation-success {
    color: #16734a;
    background: #e8f8ef;
}

.translation-error {
    color: #b42318;
    background: #fff0ee;
}

.translation-label {
    display: inline-block;
    margin-bottom: 12px;
    padding: 6px 11px;
    border-radius: 8px;
    color: #5142b5;
    background: #eae7ff;
    font-size: 11px;
    font-weight: 800;
}
/* Text-to-Speech */
.tts-panel {
    background: linear-gradient(135deg, #f3e8ff, #eef2ff);
    border: 1px solid #ddd6fe;
    border-radius: 18px;
    padding: 22px;
    margin-bottom: 20px;
}

.tts-header h3 {
    color: #5b21b6;
    font-size: 18px;
    font-weight: 700;
    margin: 0 0 6px;
}

.tts-header p {
    color: #64748b;
    font-size: 13px;
    margin: 0 0 16px;
}

.tts-controls {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.tts-button {
    border: none;
    border-radius: 10px;
    padding: 11px 18px;
    background: #ffffff;
    color: #5b21b6;
    font-weight: 600;
    cursor: pointer;
    transition: 0.2s ease;
    box-shadow: 0 2px 6px rgba(91, 33, 182, 0.08);
}

.tts-button:hover {
    background: #5b21b6;
    color: #ffffff;
    transform: translateY(-2px);
}

.tts-status {
    color: #6d28d9;
    font-size: 13px;
    margin: 14px 0 0;
}

@media (max-width: 600px) {
    .tts-button {
        flex: 1 1 calc(50% - 10px);
    }
}

        /* AI Tools */

        .tools-section {
            margin-top: 38px;
        }

        .tools-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .tools-heading .section-icon {
            background: #f0eaff;
        }

        .tools-heading h2 {
            margin: 0;
            color: #39316f;
            font-size: 20px;
            font-weight: 800;
        }

        .tools-heading p {
            margin: 5px 0 0;
            color: #9994ad;
            font-size: 12px;
        }

        .tools-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
        }

        .tool-card {
            position: relative;
            display: flex;
            align-items: center;
            gap: 13px;
            min-height: 100px;
            padding: 18px;
            overflow: hidden;
            border: 1px solid #eeecf8;
            border-radius: 17px;
            background: white;
            color: var(--text);
            transition: transform .25s, box-shadow .25s, border-color .25s;
        }

        .tool-card::after {
            content: "";
            position: absolute;
            width: 85px;
            height: 85px;
            right: -35px;
            bottom: -43px;
            border-radius: 50%;
            background: var(--glow);
            opacity: .45;
        }

        .tool-card:hover {
            transform: translateY(-4px);
            border-color: var(--accent);
            box-shadow: 0 12px 25px rgba(76, 60, 150, .10);
        }

        .tool-icon {
            width: 49px;
            height: 49px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            background: var(--soft);
            color: var(--accent);
            font-size: 23px;
        }

        .tool-text {
            position: relative;
            z-index: 1;
            min-width: 0;
        }

        .tool-title {
            display: block;
            color: #39335f;
            font-size: 13px;
            font-weight: 800;
            line-height: 1.5;
        }

        .tool-subtitle {
            display: block;
            margin-top: 5px;
            color: #9994ad;
            font-size: 11px;
            line-height: 1.4;
        }

        .summary-tool {
            --accent: #7455dc;
            --soft: #f0eaff;
            --glow: #c4b5fd;
        }

        .mindmap-tool {
            --accent: #0d9488;
            --soft: #dcf7f1;
            --glow: #5eead4;
        }

        .quiz-tool {
            --accent: #5365dc;
            --soft: #e9edff;
            --glow: #93a5ff;
        }

        .flashcards-tool {
            --accent: #a044c5;
            --soft: #f8e9ff;
            --glow: #e9a8ff;
        }

        .assistant-tool {
            --accent: #098f9c;
            --soft: #e0f7fa;
            --glow: #67e8f9;
        }

        /* Bottom actions */

        .bottom-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
            margin-top: 30px;
            padding-top: 23px;
            border-top: 1px solid #efedf7;
        }

        .action-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 12px 19px;
            border-radius: 11px;
            color: white;
            font-size: 13px;
            font-weight: 800;
            transition: .2s;
        }

        .action-button:hover {
            transform: translateY(-2px);
            filter: brightness(1.05);
            box-shadow: 0 7px 16px rgba(76, 60, 150, .16);
        }

        .download {
            background: linear-gradient(120deg, #3679e8, #5142c8);
        }

        .back {
            background: #64748b;
        }

        /* RTL */

        [dir="rtl"] .note-heading,
        [dir="rtl"] .section-heading,
        [dir="rtl"] .tools-heading,
        [dir="rtl"] .tool-card,
        [dir="rtl"] .bottom-actions {
            direction: rtl;
        }

        [dir="rtl"] .content {
            text-align: right;
        }

        /* Responsive */

        @media (max-width: 850px) {
            .tools-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .metadata {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            body {
                padding: 20px 12px 35px;
            }

            .note-card {
                padding: 22px 17px;
                border-radius: 19px;
            }

            .top-bar {
                margin-bottom: 18px;
            }

            .brand {
                font-size: 16px;
            }

            .brand-icon {
                width: 34px;
                height: 34px;
            }

            .note-heading {
                gap: 13px;
            }

            .document-icon {
                width: 51px;
                height: 51px;
                border-radius: 15px;
                font-size: 24px;
            }

            .metadata {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .meta-item {
                padding: 14px;
            }

            .content {
                padding: 18px;
                font-size: 14px;
                max-height: 500px;
            }

            .tools-grid {
                grid-template-columns: 1fr;
                gap: 11px;
            }

            .tool-card {
                min-height: 82px;
                padding: 15px;
            }

            .bottom-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .action-button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="top-bar">
        <div class="brand">
            <div class="brand-icon">✦</div>
            <span>Mindora AI</span>
        </div>

        @include('partials.language-switcher')
    </div>

    <main class="note-card">

        <!-- Note Header -->

        <div class="note-heading">

            <div class="document-icon">📄</div>

            <div class="heading-content">
                <p class="eyebrow">MINDORA AI / MY NOTES</p>

                <h1>{{ $note->title }}</h1>

                <p class="heading-subtitle">
                    {{ __('messages.view_note') }}
                </p>
            </div>

        </div>

        <!-- Note Metadata -->

        <div class="metadata">

            <div class="meta-item">
                <span class="meta-label">
                    {{ __('messages.file_type') }}
                </span>

                <span class="file-type">
                    📁 {{ strtoupper($note->file_type ?? 'TEXT') }}
                </span>
            </div>

            <div class="meta-item">
                <span class="meta-label">
                    {{ __('messages.original_file') }}
                </span>

                <span class="meta-value">
                    {{ $note->original_name ?? __('messages.manual_note') }}
                </span>
            </div>

            <div class="meta-item">
                <span class="meta-label">
                    {{ __('messages.created') }}
                </span>

                <span class="meta-value">
                    🗓️ {{ $note->created_at->format('d M Y, h:i A') }}
                </span>
            </div>

        </div>

      
        <!-- Note Content -->

        <section>

            <div class="section-heading">
                <div class="section-icon">📖</div>

                <div>
                    <h2>{{ __('messages.note_content') }}</h2>
                    <p class="section-description">
                        Your uploaded study material
                    </p>
                </div>
            </div>

            <!-- Translation Controls -->

            <div class="translation-panel">

                <p class="translation-description">
                    ✨ Translate your study notes into your selected application language.
                    Your original note will always be preserved.
                </p>

                <div class="translation-actions">

                    @if ($translation)

                        <a href="{{ route('notes.show', ['note' => $note->id, 'view' => 'original']) }}"
                           class="translation-button {{ !$showTranslated ? 'translated-button' : 'original-button' }}">
                            📄 Original
                        </a>

                        <a href="{{ route('notes.show', ['note' => $note->id, 'view' => 'translated']) }}"
                           class="translation-button {{ $showTranslated ? 'translated-button' : 'original-button' }}">
                            🌐 Translated
                        </a>

                    @else

                        <form action="{{ route('notes.translate', $note->id) }}"
                              method="POST">
                            @csrf

                            <button type="submit" class="translation-button translate-button">
                                🌐 Translate Note
                            </button>
                        </form>

                    @endif

                </div>

                @if (session('success'))
                    <div class="translation-status translation-success">
                        ✓ {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="translation-status translation-error">
                        ⚠ {{ session('error') }}
                    </div>
                @endif

                @if ($showTranslated)
                    <div style="margin-top: 14px;">
                        <span class="translation-label">
                            🌐 Translated Version — {{ strtoupper(app()->getLocale()) }}
                        </span>
                    </div>
                @endif

            </div>

           <!-- Text-to-Speech Controls -->
<div class="tts-panel">
    <div class="tts-header">
        <div>
            <h3>🔊 Read Aloud</h3>
            <p>Listen to your study notes.</p>
        </div>
    </div>

    <div class="tts-controls">
        <select id="ttsLanguage" class="tts-button">
    <option value="ms-MY">🇲🇾 Bahasa Melayu</option>
    <option value="en-US">🇬🇧 English</option>
    <option value="ar-SA">🇸🇦 العربية (السعودية)</option>
    <option value="zh-CN">🇨🇳 中文</option>
    <option value="es-ES">🇪🇸 Español</option>
    <option value="fr-FR">🇫🇷 Français</option>
    <option value="ja-JP">🇯🇵 日本語</option>
    <option value="ko-KR">🇰🇷 한국어</option>
    <option value="id-ID">🇮🇩 Bahasa Indonesia</option>
</select>
        <button type="button" id="ttsPlay" class="tts-button">
            ▶ Play
        </button>

        <button type="button" id="ttsPause" class="tts-button">
            ⏸ Pause
        </button>

        <button type="button" id="ttsResume" class="tts-button">
            ▶ Resume
        </button>

        <button type="button" id="ttsStop" class="tts-button">
            ⏹ Stop
        </button>
    </div>

    <p id="ttsStatus" class="tts-status">
        Ready to read your note.
    </p>
</div>

<!-- Display Note Content -->
<div id="noteContent"
     class="content"
     dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">{{ $displayContent }}</div>

        </section>



        <!-- AI Tools -->

        <section class="tools-section">

            <div class="tools-heading">
                <div class="section-icon">✨</div>

                <div>
                    <h2>AI Learning Tools</h2>
                    <p>Transform your notes into smarter learning experiences</p>
                </div>
            </div>

            <div class="tools-grid">

                <a href="{{ route('notes.summary', $note->id) }}"
                   class="tool-card summary-tool">

                    <div class="tool-icon">✨</div>

                    <div class="tool-text">
                        <span class="tool-title">
                            {{ __('messages.generate_ai_summary') }}
                        </span>
                        <span class="tool-subtitle">
                            Get key points and explanations
                        </span>
                    </div>

                </a>

                <a href="{{ route('notes.mindmap', $note->id) }}"
                   class="tool-card mindmap-tool">

                    <div class="tool-icon">🧠</div>

                    <div class="tool-text">
                        <span class="tool-title">
                            {{ __('messages.generate_ai_mind_map') }}
                        </span>
                        <span class="tool-subtitle">
                            Visualize ideas and connections
                        </span>
                    </div>

                </a>

                <a href="{{ route('notes.quiz', $note->id) }}"
                   class="tool-card quiz-tool">

                    <div class="tool-icon">🎯</div>

                    <div class="tool-text">
                        <span class="tool-title">
                            {{ __('messages.generate_ai_quiz') }}
                        </span>
                        <span class="tool-subtitle">
                            Test your knowledge
                        </span>
                    </div>

                </a>

                <a href="{{ route('notes.flashcards', $note->id) }}"
                   class="tool-card flashcards-tool">

                    <div class="tool-icon">🗂️</div>

                    <div class="tool-text">
                        <span class="tool-title">
                            {{ __('messages.generate_ai_flashcards') }}
                        </span>
                        <span class="tool-subtitle">
                            Practise active recall
                        </span>
                    </div>

                </a>

                <a href="{{ route('notes.learning-assistant', $note->id) }}"
                   class="tool-card assistant-tool">

                    <div class="tool-icon">🤖</div>

                    <div class="tool-text">
                        <span class="tool-title">
                            {{ __('messages.ai_learning_assistant') }}
                        </span>
                        <span class="tool-subtitle">
                            Ask AI about your notes
                        </span>
                    </div>

                </a>

            </div>

        </section>

        <!-- Bottom Actions -->

        <div class="bottom-actions">

            @if ($note->file_path)
                <a href="{{ route('notes.download', $note->id) }}"
                   class="action-button download">
                    ⬇️ {{ __('messages.download_file') }}
                </a>
            @endif

            <a href="{{ route('notes.index') }}"
               class="action-button back">
                ← {{ __('messages.back_to_my_notes') }}
            </a>

        </div>

    </main>

</div>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const playButton = document.getElementById('ttsPlay');
    const pauseButton = document.getElementById('ttsPause');
    const resumeButton = document.getElementById('ttsResume');
    const stopButton = document.getElementById('ttsStop');
    const status = document.getElementById('ttsStatus');
    const noteContent = document.getElementById('noteContent');

    if (!window.speechSynthesis) {
        status.textContent = 'Sorry, your browser does not support Text-to-Speech.';
        playButton.disabled = true;
        return;
    }

    let speech = null;

    const languageMap = {
    ms: 'ms-MY',
    en: 'en-US',
    ar: 'ar-EG',
    zh: 'zh-CN',
    es: 'es-ES',
    fr: 'fr-FR',
    ja: 'ja-JP',
    ko: 'ko-KR',
    id: 'id-ID'
};

    const languageSelect = document.getElementById('ttsLanguage');

    function updateStatus(message) {
        status.textContent = message;
    }

    playButton.addEventListener('click', function () {

        const text = noteContent.innerText.trim();

        if (!text) {
            updateStatus('There is no note content to read.');
            return;
        }

        window.speechSynthesis.cancel();

        speech = new SpeechSynthesisUtterance(text);
        const selectedLanguage = languageSelect.value;

const voices = window.speechSynthesis.getVoices();

const selectedVoice = voices.find(voice =>
    voice.lang.toLowerCase().replace('_', '-') === selectedLanguage.toLowerCase()
);
speech.lang = selectedLanguage;

if (selectedVoice) {
    speech.voice = selectedVoice;
}

speech.rate = 1;
speech.pitch = 1;

        speech.onstart = function () {
            updateStatus('🔊 Reading your note...');
        };

        speech.onend = function () {
            updateStatus('✓ Reading completed.');
        };

        speech.onerror = function (event) {

    if (
        event.error === 'interrupted' ||
        event.error === 'canceled'
    ) {
        return;
    }

    updateStatus('Unable to read the note: ' + event.error);
};

        window.speechSynthesis.speak(speech);
    });

    pauseButton.addEventListener('click', function () {
        if (window.speechSynthesis.speaking &&
            !window.speechSynthesis.paused) {
            window.speechSynthesis.pause();
            updateStatus('⏸ Reading paused.');
        }
    });

    resumeButton.addEventListener('click', function () {
        if (window.speechSynthesis.paused) {
            window.speechSynthesis.resume();
            updateStatus('▶ Reading resumed.');
        }
    });

    stopButton.addEventListener('click', function () {
        window.speechSynthesis.cancel();
        updateStatus('⏹ Reading stopped.');
    });

});
</script>
</body>
</html>
