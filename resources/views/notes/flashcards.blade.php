
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}"
      dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ __('messages.ai_flashcards') }} - Mindora AI</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            color: #312e5c;
            background:
                radial-gradient(circle at top left, #e9ddff, transparent 42%),
                radial-gradient(circle at bottom right, #dceaff, transparent 42%),
                #f8f7ff;
            padding: 40px 20px;
        }

        .container { max-width: 850px; margin: auto; }

        .language-area {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 20px;
        }

        .language-area form {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .language-area select {
            padding: 9px 13px;
            border: 1px solid #d8ccff;
            border-radius: 10px;
            background: white;
            color: #51458c;
            font-size: 13px;
            outline: none;
        }

        .header {
            text-align: center;
            margin-bottom: 35px;
        }

        .logo {
            display: inline-block;
            padding: 9px 18px;
            border-radius: 30px;
            color: #fff;
            background: linear-gradient(135deg, #8b5cf6, #6366f1);
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 1px;
            margin-bottom: 18px;
            box-shadow: 0 6px 18px rgba(99, 102, 241, .2);
        }

        .header h1 {
            font-size: 34px;
            margin: 0 0 12px;
            background: linear-gradient(90deg, #7c3aed, #4f46e5);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .header p {
            color: #77749b;
            line-height: 1.7;
            margin: 0;
        }

        .study-panel {
            background: rgba(255, 255, 255, .8);
            border: 1px solid rgba(196, 181, 253, .5);
            border-radius: 24px;
            padding: 25px;
            box-shadow: 0 12px 35px rgba(99, 102, 241, .09);
        }

        .progress-info {
            display: flex;
            justify-content: space-between;
            color: #625b91;
            margin-bottom: 12px;
            font-size: 14px;
            font-weight: bold;
        }

        .progress-track {
            width: 100%;
            height: 10px;
            background: #ece9fa;
            border-radius: 20px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            width: 10%;
            background: linear-gradient(90deg, #a855f7, #6366f1, #3b82f6);
            border-radius: 20px;
            transition: width .3s;
        }

        .flashcard-area {
            perspective: 1200px;
            margin: 30px auto;
            max-width: 650px;
            height: 350px;
        }

        .flashcard {
            width: 100%;
            height: 100%;
            position: relative;
            transform-style: preserve-3d;
            transition: transform .6s;
            cursor: pointer;
        }

        .flashcard.flipped { transform: rotateY(180deg); }

        .card-face {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 35px;
            text-align: center;
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, .35);
            background:
                radial-gradient(circle at top right, rgba(255,255,255,.22), transparent 45%),
                linear-gradient(135deg, #7c3aed, #6366f1, #2563eb);
            box-shadow: 0 18px 45px rgba(99, 102, 241, .27);
            backface-visibility: hidden;
            -webkit-backface-visibility: hidden;
            overflow: hidden;
        }

        .card-back {
            transform: rotateY(180deg);
            background:
                radial-gradient(circle at top right, rgba(255,255,255,.25), transparent 45%),
                linear-gradient(135deg, #ec4899, #e879a9, #f97316);
            box-shadow: 0 18px 45px rgba(236, 72, 153, .27);
        }

        .card-label {
            color: #ffffff;
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 25px;
            padding: 10px 22px;
            border-radius: 30px;
            background: rgba(255, 255, 255, .2);
            border: 1px solid rgba(255, 255, 255, .4);
            box-shadow: 0 5px 15px rgba(0, 0, 0, .08);
        }

        .card-text {
            font-size: 24px;
            line-height: 1.6;
            color: #ffffff;
            font-weight: 600;
            overflow-wrap: anywhere;
            text-shadow: 0 2px 8px rgba(0, 0, 0, .12);
        }

        .hint {
            color: rgba(255, 255, 255, .85);
            font-size: 13px;
            margin-top: 30px;
        }

        .controls {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 25px;
        }

        .btn {
            border: none;
            padding: 13px 25px;
            border-radius: 12px;
            color: white;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: .2s;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 18px rgba(99, 102, 241, .2);
        }

        .btn-purple {
            background: linear-gradient(135deg, #8b5cf6, #6366f1);
        }

        .btn-blue {
            background: linear-gradient(135deg, #6366f1, #3b82f6);
        }

        .btn-gray {
            color: #625b91;
            background: #eeebfa;
        }

        .btn:disabled {
            opacity: .4;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .completion {
            display: none;
            text-align: center;
            margin-top: 30px;
            padding: 35px 25px;
            border-radius: 22px;
            background: linear-gradient(135deg, #fff, #f0ebff);
            border: 1px solid #d8ccff;
            box-shadow: 0 12px 30px rgba(99, 102, 241, .1);
        }

        .completion h2 { color: #7c3aed; margin-top: 0; }

        .completion p {
            color: #77749b;
            line-height: 1.7;
        }

        .back-link {
            display: inline-block;
            margin-top: 28px;
            color: #7060c8;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
        }

        .back-link:hover { color: #8b5cf6; }

        @media (max-width: 600px) {
            body { padding: 25px 15px; }
            .header h1 { font-size: 27px; }
            .study-panel { padding: 17px; }
            .flashcard-area { height: 320px; }
            .card-face { padding: 22px; }
            .card-text { font-size: 20px; }
            .btn { padding: 12px 17px; }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="language-area">
        @include('partials.language-switcher')
    </div>

    <div class="header">
        <div class="logo">MINDORA AI</div>

        <h1>🧠 {{ __('messages.ai_flashcards') }}</h1>

        <p>
            <strong>{{ $flashcards['title'] }}</strong>
            <br>
            {{ __('messages.flashcards_description') }}
        </p>
    </div>

    <div class="study-panel">

        <div class="progress-info">
            <span id="cardCounter"></span>
            <span id="progressPercentage">10%</span>
        </div>

        <div class="progress-track">
            <div class="progress-fill" id="progressFill"></div>
        </div>

        <div class="flashcard-area" id="flashcardArea">

            <div class="flashcard" id="flashcard">

                <div class="card-face card-front">
                    <div class="card-label">
                        ✦ {{ __('messages.question') }}
                    </div>

                    <div class="card-text" id="questionText"></div>

                    <div class="hint">
                        {{ __('messages.click_reveal') }}
                    </div>
                </div>

                <div class="card-face card-back">
                    <div class="card-label">
                        ✦ {{ __('messages.answer') }}
                    </div>

                    <div class="card-text" id="answerText"></div>

                    <div class="hint">
                        {{ __('messages.click_return') }}
                    </div>
                </div>

            </div>

        </div>

        <div class="controls" id="controls">

            <button class="btn btn-gray" id="previousBtn"
                    onclick="previousCard()">
                ← {{ __('messages.previous') }}
            </button>

            <button class="btn btn-purple" onclick="flipCard()">
                ✨ {{ __('messages.flip_card') }}
            </button>

            <button class="btn btn-blue" id="nextBtn"
                    onclick="nextCard()">
            </button>

        </div>

        <div class="completion" id="completion">

            <h2>🎉 {{ __('messages.flashcards_completed') }}</h2>

            <p>
                {{ __('messages.congratulations') }}
                <strong id="totalCards"></strong>
                {{ __('messages.flashcards') }}
            </p>

            <button class="btn btn-purple" onclick="restartCards()">
                {{ __('messages.study_again') }}
            </button>

        </div>

    </div>

    <div style="text-align:center;">
        <a href="{{ route('notes.show', $note->id) }}" class="back-link">
            ← {{ __('messages.back_to_note') }}
        </a>
    </div>

</div>

<script>
    const flashcards = @json($flashcards['flashcards']);

    const translations = {
        card: @json(__('messages.card')),
        previous: @json(__('messages.previous')),
        next: @json(__('messages.next')),
        finish: @json(__('messages.finish'))
    };

    let currentCard = 0;

    const flashcard = document.getElementById('flashcard');
    const questionText = document.getElementById('questionText');
    const answerText = document.getElementById('answerText');

    const cardCounter = document.getElementById('cardCounter');
    const progressPercentage = document.getElementById('progressPercentage');
    const progressFill = document.getElementById('progressFill');

    const previousBtn = document.getElementById('previousBtn');
    const nextBtn = document.getElementById('nextBtn');

    function displayCard() {

        const card = flashcards[currentCard];

        questionText.textContent = card.question;
        answerText.textContent = card.answer;

        flashcard.classList.remove('flipped');

        const total = flashcards.length;
        const percentage = Math.round(((currentCard + 1) / total) * 100);

        cardCounter.textContent =
            `${translations.card} ${currentCard + 1} / ${total}`;

        progressPercentage.textContent = percentage + '%';

        progressFill.style.width = percentage + '%';

        previousBtn.disabled = currentCard === 0;

        nextBtn.textContent =
            currentCard === total - 1
                ? `${translations.finish} ✓`
                : `${translations.next} →`;
    }

    function flipCard() {
        flashcard.classList.toggle('flipped');
    }

    function nextCard() {

        if (currentCard < flashcards.length - 1) {

            currentCard++;

            displayCard();

        } else {

            document.getElementById('flashcardArea').style.display = 'none';
            document.getElementById('controls').style.display = 'none';
            document.getElementById('completion').style.display = 'block';

            document.getElementById('totalCards').textContent =
                flashcards.length;
        }
    }

    function previousCard() {

        if (currentCard > 0) {

            currentCard--;

            displayCard();
        }
    }

    function restartCards() {

        currentCard = 0;

        document.getElementById('flashcardArea').style.display = 'block';
        document.getElementById('controls').style.display = 'flex';
        document.getElementById('completion').style.display = 'none';

        displayCard();
    }

    flashcard.addEventListener('click', flipCard);

    displayCard();
</script>

</body>
</html>
