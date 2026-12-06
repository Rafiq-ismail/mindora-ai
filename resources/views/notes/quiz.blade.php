
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}"
      dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ __('messages.ai_quiz') }} - Mindora AI</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 35px 20px;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #f5f3ff, #eef2ff, #f0f9ff);
            color: #303858;
            min-height: 100vh;
        }

        .container {
            max-width: 950px;
            margin: auto;
        }

        .brand {
            font-size: 24px;
            font-weight: 800;
            background: linear-gradient(90deg, #6558d3, #8b5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 20px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        h1 {
            font-size: 32px;
            margin: 0 0 10px;
            color: #303858;
        }

        .subtitle {
            color: #858ba5;
            line-height: 1.7;
        }

        .back {
            text-decoration: none;
            color: #6558d3;
            background: white;
            padding: 13px 20px;
            border-radius: 12px;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(70,60,150,.07);
            transition: .3s;
        }

        .back:hover {
            transform: translateY(-2px);
            background: #f5f3ff;
        }

        .quiz-card {
            background: rgba(255,255,255,.96);
            border: 1px solid #eeedfa;
            border-radius: 22px;
            padding: 32px;
            box-shadow: 0 10px 35px rgba(70,60,150,.08);
        }

        .quiz-top {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            flex-wrap: wrap;
            color: #6558d3;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .progress-track {
            height: 9px;
            background: #eeecfa;
            border-radius: 20px;
            overflow: hidden;
            margin-bottom: 35px;
        }

        .progress-bar {
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, #6558d3, #a78bfa);
            transition: width .3s ease;
            border-radius: 20px;
        }

        .question {
            font-size: 22px;
            line-height: 1.6;
            margin-bottom: 25px;
            color: #303858;
        }

        .options {
            display: grid;
            gap: 14px;
        }

        .option {
            width: 100%;
            padding: 17px;
            border: 1px solid #e4e3f1;
            border-radius: 13px;
            background: #fafaff;
            color: #424b68;
            text-align: start;
            cursor: pointer;
            font-size: 15px;
            line-height: 1.6;
            transition: .2s;
        }

        .option:hover:not(:disabled) {
            border-color: #a78bfa;
            background: #f5f3ff;
            transform: translateY(-2px);
        }

        .option.selected {
            border-color: #8175e8;
            background: #ede9fe;
            color: #5145b5;
        }

        .option.correct {
            border-color: #2dd4bf;
            background: #ecfdf5;
            color: #047857;
        }

        .option.wrong {
            border-color: #fb7185;
            background: #fff1f2;
            color: #be123c;
        }

        .option:disabled {
            cursor: default;
            opacity: 1;
        }

        .feedback {
            display: none;
            margin-top: 25px;
            padding: 20px;
            border-radius: 13px;
            background: #fafaff;
            color: #424b68;
            line-height: 1.7;
        }

        .feedback.correct-feedback {
            border: 1px solid #6ee7b7;
            background: #ecfdf5;
        }

        .feedback.wrong-feedback {
            border: 1px solid #fda4af;
            background: #fff1f2;
        }

        .feedback-title {
            font-weight: 800;
            margin-bottom: 7px;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .btn {
            border: none;
            border-radius: 11px;
            padding: 14px 25px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: .3s;
        }

        .btn-primary {
            color: white;
            background: linear-gradient(100deg, #6558d3, #8175e8);
            box-shadow: 0 5px 14px rgba(101,88,211,.18);
        }

        .btn-primary:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(101,88,211,.25);
        }

        .btn-primary:disabled {
            opacity: .4;
            cursor: not-allowed;
            box-shadow: none;
        }

        .result {
            display: none;
            text-align: center;
            padding: 35px 15px;
        }

        .result-icon {
            font-size: 65px;
            margin-bottom: 15px;
        }

        .score {
            font-size: 55px;
            font-weight: 800;
            color: #6558d3;
            margin: 20px 0;
        }

        .result-message {
            color: #777f9d;
            line-height: 1.8;
            margin: 15px auto 25px;
            max-width: 550px;
        }

        .result-actions {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .footer {
            text-align: center;
            color: #9299b2;
            font-size: 12px;
            margin-top: 25px;
        }

        @media (max-width: 600px) {
            body {
                padding: 25px 14px;
            }

            .quiz-card {
                padding: 22px 17px;
            }

            h1 {
                font-size: 25px;
            }

            .question {
                font-size: 19px;
            }

            .actions .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="brand">Mindora AI</div>

    @include('partials.language-switcher')

    <div class="header">
        <div>
            <h1>🧠 {{ __('messages.ai_quiz') }}</h1>

            <div class="subtitle">
                {{ $note->title }}
                <br>
                {{ __('messages.quiz_challenge_description') }}
            </div>
        </div>

        <a href="{{ route('notes.show', $note->id) }}" class="back">
            ← {{ __('messages.back_to_note') }}
        </a>
    </div>

    <div class="quiz-card">

        <div id="quiz-area">

            <div class="quiz-top">
                <span id="question-number"></span>
                <span id="question-count"></span>
            </div>

            <div class="progress-track">
                <div class="progress-bar" id="progress-bar"></div>
            </div>

            <h2 class="question" id="question-text"></h2>

            <div class="options" id="options-container"></div>

            <div class="feedback" id="feedback">
                <div class="feedback-title" id="feedback-title"></div>
                <div id="feedback-text"></div>
            </div>

            <div class="actions">
                <button
                    class="btn btn-primary"
                    id="action-button"
                    disabled
                    onclick="handleAction()">
                    {{ __('messages.check_answer') }}
                </button>
            </div>

        </div>

        <div class="result" id="result-area">

            <div class="result-icon">🏆</div>

            <h1>{{ __('messages.quiz_completed') }}</h1>

            <p class="subtitle">
                {{ __('messages.quiz_completed_description') }}
            </p>

            <div class="score" id="final-score">0/10</div>

            <h2 id="percentage">0%</h2>

            <div class="result-message" id="result-message"></div>

            <div class="result-actions">

                <button class="btn btn-primary" onclick="restartQuiz()">
                    {{ __('messages.try_again') }}
                </button>

                <a
                    href="{{ route('notes.show', $note->id) }}"
                    class="back">
                    {{ __('messages.back_to_note') }}
                </a>

            </div>

        </div>

    </div>

    <div class="footer">
        © {{ date('Y') }} Mindora AI · {{ __('messages.tagline') }}
    </div>

</div>

<script>
    const quizTitle = @json($quiz['title']);
    const questions = @json($quiz['questions']);

    const translations = {
        question: @json(__('messages.quiz_question')),
        questions: @json(__('messages.quiz_questions')),
        checkAnswer: @json(__('messages.check_answer')),
        correct: @json(__('messages.quiz_correct')),
        incorrect: @json(__('messages.quiz_incorrect')),
        nextQuestion: @json(__('messages.quiz_next_question')),
        viewResults: @json(__('messages.quiz_view_results')),
        excellent: @json(__('messages.quiz_excellent')),
        good: @json(__('messages.quiz_good')),
        keepLearning: @json(__('messages.quiz_keep_learning')),
        saveWarning: @json(__('messages.quiz_save_warning')),
        saveError: @json(__('messages.quiz_save_error'))
    };

    let currentQuestion = 0;
    let selectedAnswer = null;
    let score = 0;
    let answered = false;
    let userAnswers = Array(questions.length).fill(null);

    const questionText = document.getElementById('question-text');
    const optionsContainer = document.getElementById('options-container');
    const actionButton = document.getElementById('action-button');
    const feedback = document.getElementById('feedback');

    function loadQuestion() {

        const question = questions[currentQuestion];

        selectedAnswer = null;
        answered = false;

        document.getElementById('question-number').textContent =
            `${translations.question} ${currentQuestion + 1}`;

        document.getElementById('question-count').textContent =
            `${questions.length} ${translations.questions}`;

        document.getElementById('progress-bar').style.width =
            `${(currentQuestion / questions.length) * 100}%`;

        questionText.textContent = question.question;

        optionsContainer.innerHTML = '';

        feedback.style.display = 'none';

        question.options.forEach((option, index) => {

            const button = document.createElement('button');

            button.className = 'option';

            button.textContent =
                `${String.fromCharCode(65 + index)}. ${option}`;

            button.onclick = () => selectAnswer(index);

            optionsContainer.appendChild(button);

        });

        actionButton.disabled = true;
        actionButton.textContent = translations.checkAnswer;
    }

    function selectAnswer(index) {

        if (answered) return;

        selectedAnswer = index;

        const buttons = optionsContainer.querySelectorAll('.option');

        buttons.forEach((button, i) => {
            button.classList.toggle('selected', i === index);
        });

        actionButton.disabled = false;
    }

    function handleAction() {

        if (!answered) {
            checkAnswer();
        } else {
            nextQuestion();
        }
    }

    
function checkAnswer() {

    if (selectedAnswer === null) return;

    const question = questions[currentQuestion];

    const correctAnswer = question.correct_answer;

    const buttons = optionsContainer.querySelectorAll('.option');

    answered = true;

    const isCorrect = selectedAnswer === correctAnswer;

    // Simpan jawapan pelajar mengikut nombor soalan.
    userAnswers[currentQuestion] = selectedAnswer;

    if (isCorrect) {
        score++;
    }

    buttons.forEach((button, index) => {

        button.disabled = true;

        if (index === correctAnswer) {
            button.classList.add('correct');
        }

        if (index === selectedAnswer && !isCorrect) {
            button.classList.add('wrong');
        }

    });

    feedback.style.display = 'block';

    feedback.className = isCorrect
        ? 'feedback correct-feedback'
        : 'feedback wrong-feedback';

    document.getElementById('feedback-title').textContent =
        isCorrect ? translations.correct : translations.incorrect;

    document.getElementById('feedback-text').textContent =
        question.explanation;

    actionButton.textContent =
        currentQuestion === questions.length - 1
            ? translations.viewResults
            : translations.nextQuestion;
}


    function nextQuestion() {

        currentQuestion++;

        if (currentQuestion < questions.length) {
            loadQuestion();
        } else {
            showResults();
        }
    }

    
async function showResults() {

    document.getElementById('quiz-area').style.display = 'none';
    document.getElementById('result-area').style.display = 'block';

    document.getElementById('progress-bar').style.width = '100%';

    document.getElementById('final-score').textContent =
        `${score}/${questions.length}`;

    const percentage = Math.round(
        (score / questions.length) * 100
    );

    document.getElementById('percentage').textContent =
        `${percentage}%`;

    let message = '';

    if (percentage >= 80) {
        message = translations.excellent;
    } else if (percentage >= 50) {
        message = translations.good;
    } else {
        message = translations.keepLearning;
    }

    document.getElementById('result-message').textContent = message;

    try {

        const response = await fetch(
            @json(route('notes.quiz.submit', $note->id)),
            {
                method: 'POST',

                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': @json(csrf_token())
                },

                body: JSON.stringify({

                    quiz_session_id: @json($quizSessionId),

                    answers: userAnswers

                })
            }
        );

        const result = await response.json();

        if (!response.ok) {
            throw new Error(
                result.message || 'Failed to save quiz result.'
            );
        }

        // Gunakan markah yang dikira oleh server.
        document.getElementById('final-score').textContent =
            `${result.score}/${result.total_questions}`;

        document.getElementById('percentage').textContent =
            `${Math.round(result.percentage)}%`;

        console.log('Quiz analytics saved successfully.');

    } catch (error) {

        console.error('Quiz result error:', error);

        document.getElementById('result-message').textContent +=
            ' ' + translations.saveWarning;
    }
}


    function restartQuiz() {
    window.location.href = @json(route('notes.quiz', $note->id));
}

    document.title = quizTitle + ' - Mindora AI';

    loadQuestion();
</script>

</body>
</html>
