
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guided Revision | Mindora AI</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6fb;
            color: #263247;
        }

        .navbar {
            background: white;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e8eaf0;
            gap: 15px;
            flex-wrap: wrap;
        }

        .brand {
            font-size: 23px;
            font-weight: bold;
            color: #6254d9;
        }

        .back-link {
            color: #6254d9;
            text-decoration: none;
            font-weight: bold;
        }

        .container {
            max-width: 1050px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .hero {
            background: linear-gradient(135deg, #6254d9, #8879ed);
            color: white;
            padding: 35px;
            border-radius: 18px;
            margin-bottom: 25px;
        }

        .hero h1 { margin-top: 0; font-size: 30px; }
        .hero p { line-height: 1.7; margin-bottom: 0; }

        .card {
            background: white;
            padding: 28px;
            border-radius: 16px;
            margin-bottom: 25px;
            box-shadow: 0 4px 18px rgba(0,0,0,0.04);
        }

        .card h2 { margin-top: 0; color: #303b55; }

        .topic {
            font-size: 23px;
            font-weight: bold;
            color: #6254d9;
            margin-bottom: 15px;
        }

        .meta {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 15px;
        }

        .meta span {
            background: #f0efff;
            color: #6254d9;
            padding: 8px 13px;
            border-radius: 20px;
            font-size: 13px;
        }

        .primary-btn {
            display: inline-block;
            background: #6254d9;
            color: white;
            border: none;
            padding: 13px 22px;
            border-radius: 9px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
        }

        .primary-btn:hover { background: #5143c4; }

        .secondary-btn {
            display: inline-block;
            background: #eef0f7;
            color: #39445b;
            padding: 12px 20px;
            border-radius: 9px;
            text-decoration: none;
            font-weight: bold;
            margin-left: 8px;
        }

        .study-guide {
            line-height: 1.8;
            color: #374151;
            overflow-wrap: anywhere;
        }

        .study-guide h1,
        .study-guide h2,
        .study-guide h3 {
            color: #5143c4;
            margin-top: 25px;
        }

        .study-guide ul,
        .study-guide ol { padding-left: 25px; }

        .study-guide li { margin-bottom: 8px; }
        .study-guide p { margin-bottom: 14px; }

        .alert {
            padding: 14px 18px;
            border-radius: 9px;
            margin-bottom: 20px;
        }

        .alert-error {
            background: #feecec;
            color: #a52d2d;
        }

        .alert-success {
            background: #e8f8ee;
            color: #247344;
        }

        .empty-state {
            text-align: center;
            padding: 35px 15px;
            color: #697386;
        }

        .empty-state p { line-height: 1.7; }

        .language-select {
            width: 100%;
            max-width: 400px;
            padding: 13px;
            border: 1px solid #d8dce8;
            border-radius: 9px;
            font-size: 15px;
            margin: 10px 0 18px;
            background: white;
        }

        .translation-label {
            color: #6254d9;
            font-weight: bold;
            margin-bottom: 15px;
        }

        @media (max-width: 600px) {
            .navbar { padding: 16px 5%; }
            .hero { padding: 25px; }
            .hero h1 { font-size: 25px; }
            .card { padding: 20px; }
            .secondary-btn { margin: 10px 0 0; }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <div class="brand">Mindora AI</div>

    <a href="{{ route('revision-scheduler.index') }}" class="back-link">
        ← Back to Revision Scheduler
    </a>
</nav>

<div class="container">

    <section class="hero">
        <h1>Guided Revision</h1>
        <p>
            Learn at your own pace with AI-powered study materials
            tailored to your quiz performance.
        </p>
    </section>

    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(!empty($translationError))
        <div class="alert alert-error">{{ $translationError }}</div>
    @endif

    <section class="card">
        <h2>Your Revision Task</h2>

        <div class="topic">{{ $task->topic }}</div>

        <p>
            <strong>Study Material:</strong>
            {{ $task->note->title }}
        </p>

        <p>{{ $task->description }}</p>

        <div class="meta">
            <span>Priority: {{ ucfirst($task->priority) }}</span>
            <span>Quiz Accuracy: {{ $task->accuracy ?? 0 }}%</span>
            <span>Duration: {{ $task->duration_minutes }} minutes</span>
        </div>
    </section>

    <section class="card">
        <h2>AI-Powered Study Guide</h2>

        <p>
            Generate a personalized study guide that explains
            <strong>{{ $task->topic }}</strong> using your original study notes.
        </p>

        <form method="POST"
              action="{{ route('revision-tasks.study-guide', $task) }}">
            @csrf

            <button type="submit" class="primary-btn">
                Generate AI Study Guide
            </button>
        </form>
    </section>

    @if(!empty($studyGuide))

        <section class="card">
            <h2>Your Learning Material</h2>

            <div class="study-guide">
                {!! \Illuminate\Support\Str::markdown($studyGuide) !!}
            </div>
        </section>

        <section class="card">
            <h2>🌐 Translate Study Guide</h2>

            <p>
                Choose your preferred language to translate this
                learning material.
            </p>

            <form method="POST"
                  action="{{ route('revision-tasks.translate', $task) }}">
                @csrf

                <input type="hidden"
                       name="study_guide"
                       value="{{ $studyGuide }}">

                <select name="language" class="language-select" required>
                    <option value="ms" {{ ($selectedLanguage ?? '') == 'ms' ? 'selected' : '' }}>Malay</option>
                    <option value="en" {{ ($selectedLanguage ?? '') == 'en' ? 'selected' : '' }}>English</option>
                    <option value="ar" {{ ($selectedLanguage ?? '') == 'ar' ? 'selected' : '' }}>Arabic</option>
                    <option value="zh" {{ ($selectedLanguage ?? '') == 'zh' ? 'selected' : '' }}>Chinese</option>
                    <option value="es" {{ ($selectedLanguage ?? '') == 'es' ? 'selected' : '' }}>Spanish</option>
                    <option value="fr" {{ ($selectedLanguage ?? '') == 'fr' ? 'selected' : '' }}>French</option>
                    <option value="ja" {{ ($selectedLanguage ?? '') == 'ja' ? 'selected' : '' }}>Japanese</option>
                    <option value="ko" {{ ($selectedLanguage ?? '') == 'ko' ? 'selected' : '' }}>Korean</option>
                    <option value="id" {{ ($selectedLanguage ?? '') == 'id' ? 'selected' : '' }}>Indonesian</option>
                </select>

                <br>

                <button type="submit" class="primary-btn">
                    Translate Study Guide
                </button>
            </form>
        </section>

    @else

        <section class="card empty-state">
            <h2>Ready to Start Learning?</h2>

            <p>
                Click Generate AI Study Guide to receive a detailed
                explanation, important concepts, examples and a quick
                revision summary for this topic.
            </p>
        </section>

    @endif

    @if(!empty($translatedStudyGuide))

        <section class="card">
            <h2>Translated Learning Material</h2>

            <div class="translation-label">
                Language: {{ $translatedLanguage }}
            </div>

            <div class="study-guide">
                {!! \Illuminate\Support\Str::markdown($translatedStudyGuide) !!}
            </div>
        </section>

    @endif

    <div style="margin-bottom: 40px;">
        <a href="{{ route('revision-scheduler.index') }}" class="secondary-btn">
            Back to Revision Schedule
        </a>
    </div>

</div>

</body>
</html>
