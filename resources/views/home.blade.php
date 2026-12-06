
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mindora AI | Learn Smarter, Visualize Better</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f8f9ff;
            color: #202344;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 22px 8%;
            background: white;
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
            color: #6558d3;
        }

        nav a {
            text-decoration: none;
            color: #45445b;
            margin-left: 25px;
            font-size: 14px;
        }

        .hero {
            text-align: center;
            padding: 100px 20px;
            background: linear-gradient(135deg, #eeedff, #f8f9ff);
        }

        .hero h1 {
            font-size: 48px;
            margin-bottom: 20px;
        }

        .hero h1 span {
            color: #6558d3;
        }

        .hero p {
            font-size: 17px;
            color: #66677d;
            line-height: 1.7;
            margin-bottom: 30px;
        }

        .btn {
            display: inline-block;
            background: #6558d3;
            color: white;
            padding: 14px 28px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }

        .features {
            padding: 65px 8%;
            text-align: center;
        }

        .features h2 {
            font-size: 30px;
            margin-bottom: 35px;
        }

        .feature-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .feature-card {
            background: white;
            padding: 30px 20px;
            border-radius: 14px;
            box-shadow: 0 4px 20px #20234410;
        }

        .feature-card h3 {
            margin: 15px 0 10px;
            color: #6558d3;
        }

        .feature-card p {
            color: #77788b;
            line-height: 1.6;
            font-size: 14px;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #77788b;
        }

        @media (max-width: 700px) {
            .hero h1 {
                font-size: 34px;
            }

            .feature-container {
                grid-template-columns: 1fr;
            }

            nav {
                padding: 20px 5%;
            }

            nav a {
                margin-left: 10px;
                font-size: 12px;
            }
        }
    </style>
</head>

<body>

    <nav>
        <div class="logo">Mindora AI</div>

        <div>
    <a href="{{ route('home') }}">Home</a>
    <a href="{{ route('login') }}">Login</a>
    <a href="{{ route('register') }}">Register</a>
</div>
    </nav>

    <section class="hero">
        <h1>Learn Smarter,<br><span>Visualize Better.</span></h1>

        <p>
            Transform your learning notes into interactive
            mind maps, summaries, quizzes and flashcards
            with the power of AI.
        </p>

        <a href="{{ route('register') }}" class="btn">Get Started</a>
    </section>

    <section class="features">
        <h2>Explore Mindora AI Features</h2>

        <div class="feature-container">

            <div class="feature-card">
                <div style="font-size:35px;">🧠</div>
                <h3>AI Mind Map</h3>
                <p>Visualize your learning notes using
                intelligent mind maps.</p>
            </div>

            <div class="feature-card">
                <div style="font-size:35px;">📝</div>
                <h3>AI Summary</h3>
                <p>Generate clear and organized summaries
                from your study materials.</p>
            </div>

            <div class="feature-card">
                <div style="font-size:35px;">📚</div>
                <h3>AI Quiz</h3>
                <p>Test your understanding with
                automatically generated questions.</p>
            </div>

            <div class="feature-card">
                <div style="font-size:35px;">🗂️</div>
                <h3>AI Flashcards</h3>
                <p>Memorize important information
                using interactive flashcards.</p>
            </div>

            <div class="feature-card">
                <div style="font-size:35px;">🤖</div>
                <h3>AI Assistant</h3>
                <p>Ask questions and get help
                understanding difficult topics.</p>
            </div>

            <div class="feature-card">
                <div style="font-size:35px;">📊</div>
                <h3>Learning Progress</h3>
                <p>Monitor your learning activities
                and progress.</p>
            </div>

        </div>
    </section>

    <footer>
        © 2026 Mindora AI. All Rights Reserved.
    </footer>

</body>
</html>
