
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}"
      dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ __('messages.learning_assistant_title') }} - Mindora AI</title>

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

        .container { max-width: 950px; margin: auto; }

        .language-area {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 20px;
        }

       .header {
    text-align: center;
    margin-bottom: 38px;
    padding: 15px 10px 5px;
}

.logo {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 10px 22px;
    border-radius: 30px;
    color: #fff;
    background: linear-gradient(135deg, #8b5cf6, #6366f1);
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 2px;
    margin-bottom: 20px;
    box-shadow: 0 8px 22px rgba(99, 102, 241, .22);
}

.header h1 {
    font-size: 36px;
    font-weight: 800;
    margin: 0 0 14px;
    background: linear-gradient(90deg, #7c3aed, #4f46e5, #3b82f6);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    letter-spacing: -.8px;
    line-height: 1.3;
}

.header p {
    color: #77749b;
    font-size: 15px;
    line-height: 1.9;
    max-width: 600px;
    margin: 0 auto;
}

        .note-info {
    display: flex;
    align-items: center;
    gap: 14px;
    background: linear-gradient(135deg, #ffffff, #f5f3ff);
    border: 1px solid #ddd6fe;
    padding: 20px 24px;
    border-radius: 18px;
    margin-bottom: 24px;
    color: #625b91;
    box-shadow: 0 8px 25px rgba(99, 102, 241, .08);
    overflow-wrap: anywhere;
    transition: all .25s ease;
}

.note-info:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 30px rgba(99, 102, 241, .12);
}

.note-info strong {
    color: #7c3aed;
    font-weight: 800;
}

        .chat-container {
    background: rgba(255, 255, 255, .92);
    border: 1px solid rgba(196, 181, 253, .65);
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 18px 50px rgba(99, 102, 241, .12);
    min-width: 0;
}

.chat-header {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 22px 26px;
    background: linear-gradient(120deg, #7c3aed, #6366f1, #3b82f6);
    color: white;
    font-weight: 800;
    font-size: 16px;
    letter-spacing: .3px;
    box-shadow: 0 5px 18px rgba(99, 102, 241, .12);
}

        .chat-body {
            min-height: 300px;
            max-height: 500px;
            overflow-y: auto;
            padding: 28px;
            background: linear-gradient(180deg, #ffffff, #faf9ff);
        }

        .welcome {
    text-align: center;
    color: #8580a8;
    padding: 65px 20px;
    line-height: 1.9;
    max-width: 620px;
    margin: auto;
}

.welcome-icon {
    width: 88px;
    height: 88px;
    display: flex;
    justify-content: center;
    align-items: center;
    margin: 0 auto 24px;
    border-radius: 28px;
    font-size: 40px;
    background: linear-gradient(135deg, #ede9fe, #dbeafe);
    box-shadow: 0 12px 30px rgba(99, 102, 241, .14);
}

.welcome h2 {
    color: #6250b5;
    font-size: 24px;
    font-weight: 800;
    margin-bottom: 14px;
}

.welcome p {
    margin: 12px 0;
    font-size: 14px;
}

        .message {
            margin-bottom: 24px;
            display: flex;
            flex-direction: column;
        }

        .message.user { align-items: flex-end; }
        .message.ai { align-items: flex-start; }

        .message-label {
            color: #8b5cf6;
            font-size: 12px;
            margin-bottom: 8px;
            font-weight: bold;
            letter-spacing: .8px;
        }

        .message-content {
    max-width: 88%;
    padding: 17px 21px;
    border-radius: 18px;
    line-height: 1.9;
    overflow-wrap: anywhere;
    white-space: pre-wrap;
    font-size: 14px;
    box-shadow: 0 5px 16px rgba(99, 102, 241, .06);
}

.user .message-content {
    color: white;
    background: linear-gradient(135deg, #7c3aed, #6366f1, #3b82f6);
    border-bottom-right-radius: 5px;
    box-shadow: 0 7px 20px rgba(99, 102, 241, .18);
}

.ai .message-content {
    color: #403b65;
    background: linear-gradient(135deg, #f7f4ff, #eef3ff);
    border: 1px solid #e0d9fb;
    border-bottom-left-radius: 5px;
}

/* AI Typing Animation */

.typing-cursor {
    display: inline-block;
    width: 7px;
    height: 16px;
    margin-left: 3px;
    vertical-align: middle;
    border-radius: 2px;
    background: #8b5cf6;
    animation: typingBlink 0.8s infinite;
}

@keyframes typingBlink {
    0%, 100% {
        opacity: 1;
    }

    50% {
        opacity: 0;
    }
}

/* AI Thinking Indicator */

.thinking-indicator {
    display: none;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
    padding: 15px 20px;
    width: fit-content;
    background: linear-gradient(135deg, #f7f4ff, #eef3ff);
    border: 1px solid #e0d9fb;
    border-radius: 16px;
    color: #6d5bb5;
    font-size: 13px;
    font-weight: 700;
}

.thinking-indicator.show {
    display: flex;
}

.thinking-dots {
    display: flex;
    gap: 5px;
}

.thinking-dots span {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #8b5cf6;
    animation: thinkingBounce 1.2s infinite ease-in-out;
}

.thinking-dots span:nth-child(2) {
    animation-delay: .2s;
}

.thinking-dots span:nth-child(3) {
    animation-delay: .4s;
}

@keyframes thinkingBounce {
    0%, 60%, 100% {
        transform: translateY(0);
        opacity: .45;
    }

    30% {
        transform: translateY(-7px);
        opacity: 1;
    }
}

.message-actions {
    display: flex;
    align-items: center;
    gap: 9px;
    margin-top: 10px;
}

.message-action-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 8px 13px;
    border: 1px solid #e0d9fb;
    border-radius: 10px;
    background: #ffffff;
    color: #6d5bb5;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: all .2s ease;
}

.message-action-btn:hover {
    background: #f0ebff;
    border-color: #a78bfa;
    transform: translateY(-2px);
}

.message-action-btn:active {
    transform: translateY(0);
}

        .error-message {
            margin: 15px 22px;
            padding: 13px 16px;
            border-radius: 12px;
            background: #fff1f2;
            border: 1px solid #fecdd3;
            color: #be123c;
            line-height: 1.6;
        }

      .input-area {
    padding: 25px;
    background: linear-gradient(180deg, #faf9ff, #f4f1ff);
    border-top: 1px solid #e5defa;
}

.input-area textarea {
    width: 100%;
    min-height: 115px;
    resize: vertical;
    padding: 18px 20px;
    border-radius: 16px;
    border: 1px solid #d8d1f0;
    background: #ffffff;
    color: #37316d;
    font-size: 15px;
    outline: none;
    font-family: Arial, sans-serif;
    line-height: 1.8;
    transition: all .25s ease;
    box-shadow: 0 4px 14px rgba(99, 102, 241, .04);
}

.input-area textarea:focus {
    border-color: #8b5cf6;
    box-shadow: 0 0 0 4px rgba(139, 92, 246, .10),
                0 8px 20px rgba(99, 102, 241, .07);
}

        .input-area textarea::placeholder { color: #aaa4c3; }

        .input-area textarea:focus {
            border-color: #8b5cf6;
            box-shadow: 0 0 0 4px rgba(139, 92, 246, .1);
        }

        .input-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 14px;
        }

        .input-footer small { color: #918bab; line-height: 1.6; }

        
.send-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    min-height: 49px;
    border: none;
    padding: 14px 28px;
    border-radius: 14px;
    color: white;
    font-size: 14px;
    font-weight: 800;
    cursor: pointer;
    background: linear-gradient(135deg, #7c3aed, #6366f1, #3b82f6);
    box-shadow: 0 7px 20px rgba(99, 102, 241, .22);
    transition: all .25s ease;
}

.send-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 11px 26px rgba(99, 102, 241, .30);
}

.send-btn:active {
    transform: translateY(0);
}

.send-btn:disabled {
    opacity: .65;
    cursor: not-allowed;
    transform: none;
}

        
.back-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    margin-top: 30px;
    padding: 14px 28px;
    border-radius: 14px;
    color: white;
    text-decoration: none;
    font-weight: 800;
    font-size: 14px;
    background: linear-gradient(135deg, #7c3aed, #6366f1, #3b82f6);
    box-shadow: 0 7px 20px rgba(99, 102, 241, .20);
    transition: all .25s ease;
}

.back-link:hover {
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 11px 26px rgba(99, 102, 241, .28);
}

.back-link:active {
    transform: translateY(0);
}


        [dir="rtl"] .message.user { align-items: flex-start; }
        [dir="rtl"] .message.ai { align-items: flex-end; }

        [dir="rtl"] .user .message-content {
            border-bottom-right-radius: 16px;
            border-bottom-left-radius: 4px;
        }

        [dir="rtl"] .ai .message-content {
            border-bottom-left-radius: 16px;
            border-bottom-right-radius: 4px;
        }

        @media (max-width: 600px) {
    body {
        padding: 22px 12px;
    }

    .header {
        margin-bottom: 25px;
    }

    .header h1 {
        font-size: 26px;
    }

    .header p {
        font-size: 13px;
    }

    .note-info {
        padding: 16px;
        font-size: 13px;
    }

    .assistant-layout {
        margin-top: 20px;
    }

    .history-sidebar {
        padding: 16px;
    }

    .chat-body {
        padding: 17px;
        min-height: 280px;
    }

    .chat-header {
        padding: 18px;
        font-size: 14px;
    }

    .message-content {
        max-width: 95%;
        padding: 14px 16px;
        font-size: 13px;
    }

    .welcome {
        padding: 45px 10px;
    }

    .welcome h2 {
        font-size: 21px;
    }

    .input-area {
        padding: 15px;
    }

    .input-area textarea {
        min-height: 105px;
        font-size: 14px;
    }

    .input-footer {
        align-items: stretch;
    }

    .send-btn {
        width: 100%;
    }

    .back-link {
        width: 100%;
    }
}

/* AI Learning Assistant - Chat History Layout */

.assistant-layout {
    display: grid;
    grid-template-columns: 280px minmax(0, 1fr);
    gap: 20px;
    align-items: stretch;
    max-width: 1400px;
    margin: 30px auto;
}

.history-sidebar {
    background: linear-gradient(160deg, #ffffff, #f8f7ff);
    border: 1px solid rgba(196, 181, 253, .65);
    border-radius: 22px;
    padding: 22px;
    box-shadow: 0 15px 45px rgba(99, 102, 241, .10);
    min-width: 0;
    align-self: start;
    position: sticky;
    top: 20px;
}

.history-title {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 16px;
    font-weight: 800;
    color: #3730a3;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 1px solid #ede9fe;
}


.history-new-chat {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    width: 100%;
    padding: 13px 20px;
    border: none;
    border-radius: 13px;
    color: white;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
    background: linear-gradient(135deg, #6366f1, #8b5cf6);
    box-shadow: 0 6px 18px rgba(99, 102, 241, .20);
    transition: all .25s ease;
    margin-bottom: 22px;
}

.history-new-chat:hover {
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 10px 24px rgba(99, 102, 241, .28);
}

.history-new-chat:active {
    transform: translateY(0);
}

.history-list {
    display: flex;
    flex-direction: column;
    gap: 9px;
}

.history-item {
    display: block;
    padding: 14px;
    border-radius: 13px;
    text-decoration: none;
    color: #55516f;
    font-size: 13px;
    line-height: 1.6;
    background: #f8f7ff;
    border: 1px solid #eeeafd;
    transition: all .25s ease;
    overflow-wrap: anywhere;
}

.history-item:hover {
    background: #f0ebff;
    border-color: #c4b5fd;
    color: #6d28d9;
    transform: translateX(3px);
}

.history-item.active {
    background: linear-gradient(135deg, #ede9fe, #e0e7ff);
    border-color: #a78bfa;
    color: #4338ca;
    font-weight: 800;
    box-shadow: 0 5px 14px rgba(99, 102, 241, .08);
}

[dir="rtl"] .history-item:hover {
    transform: translateX(-3px);
}

.history-empty {
    color: #9ca3af;
    font-size: 13px;
    text-align: center;
    padding: 20px 8px;
}

@media (max-width: 850px) {
    .assistant-layout {
        grid-template-columns: 1fr;
        gap: 15px;
    }

    .history-sidebar {
        padding: 16px;
    }

    .history-list {
        max-height: 220px;
        overflow-y: auto;
    }
}

/* =================================
   MODERN DELETE CONFIRMATION MODAL
================================= */

.delete-modal-overlay {
    position: fixed;
    inset: 0;
    z-index: 99999;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(15, 23, 42, 0.55);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
}

.delete-modal-overlay.show {
    display: flex;
    animation: deleteFadeIn .25s ease;
}

.delete-modal {
    width: 100%;
    max-width: 420px;
    padding: 32px;
    border-radius: 26px;
    background: rgba(255, 255, 255, .97);
    border: 1px solid rgba(255, 255, 255, .8);
    box-shadow: 0 30px 100px rgba(15, 23, 42, .25);
    text-align: center;
    animation: deleteScaleIn .3s cubic-bezier(.2, .8, .2, 1);
}

.delete-modal-icon {
    display: flex;
    justify-content: center;
    margin-bottom: 22px;
}

.delete-icon-circle {
    width: 76px;
    height: 76px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 24px;
    background: linear-gradient(145deg, #fff1f2, #ffe4e6);
    box-shadow: 0 8px 25px rgba(244, 63, 94, .12);
}

.delete-icon-circle span {
    font-size: 30px;
}

.delete-modal-label {
    display: inline-block;
    margin-bottom: 10px;
    color: #8b5cf6;
    font-size: 10px;
    font-weight: 900;
    letter-spacing: 2px;
}

.delete-modal-content h2 {
    margin: 0 0 12px;
    color: #1e1b4b;
    font-size: 23px;
    font-weight: 800;
    letter-spacing: -.6px;
}

.delete-modal-content p {
    margin: 0;
    color: #64748b;
    font-size: 13px;
    line-height: 1.8;
}

.delete-modal-actions {
    display: flex;
    gap: 12px;
    margin-top: 28px;
}

.delete-modal-actions button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    flex: 1;
    min-height: 48px;
    padding: 13px 20px;
    border-radius: 13px;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
    transition: all .25s ease;
}

.delete-cancel-btn {
    color: #475569;
    background: #f1f5f9;
    border: 1px solid #e2e8f0;
}

.delete-cancel-btn:hover {
    background: #e2e8f0;
    transform: translateY(-2px);
}

.delete-confirm-btn {
    color: white;
    background: linear-gradient(135deg, #ef4444, #e11d48);
    border: none;
    box-shadow: 0 6px 18px rgba(225, 29, 72, .20);
}

.delete-confirm-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 24px rgba(225, 29, 72, .28);
}

.delete-confirm-btn:active,
.delete-cancel-btn:active {
    transform: translateY(0);
}

.delete-confirm-btn:disabled {
    opacity: .65;
    cursor: not-allowed;
    transform: none;
}

@keyframes deleteFadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes deleteScaleIn {
    from {
        opacity: 0;
        transform: scale(.92) translateY(12px);
    }
    to {
        opacity: 1;
        transform: scale(1) translateY(0);
    }
}

@media (max-width: 480px) {
    .delete-modal {
        padding: 25px 20px;
        border-radius: 22px;
    }

    .delete-modal-content h2 {
        font-size: 20px;
    }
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

    <h1>🤖 {{ __('messages.learning_assistant_title') }}</h1>

    <p>
        {{ __('messages.learning_assistant_description') }}
        <br>
        {{ __('messages.learning_assistant_subtitle') }}
    </p>

   
</div>


    <div class="note-info">
        <strong>📚 {{ __('messages.current_note') }}:</strong>
        {{ $note->title }}
    </div>

    
<div class="assistant-layout">

    <!-- CHAT HISTORY SIDEBAR -->
    <aside class="history-sidebar">

        <div class="history-title">
    💬 {{ __('messages.chat_history') }}
</div>

        <form
            action="{{ route('notes.learning-assistant.new', $note->id) }}"
            method="POST"
        >
            @csrf

            <button
    type="submit"
    class="history-new-chat"
>
    <span>＋</span>
    {{ __('messages.new_chat') }}
</button>
        </form>

        <div class="history-list">

           
@forelse($conversations as $item)

    <div style="
        display: flex;
        align-items: center;
        gap: 5px;
    ">

        <a
            href="{{ route('notes.learning-assistant', [
                'note' => $note->id,
                'conversation' => $item->id
            ]) }}"
            class="history-item {{ $conversation?->id === $item->id ? 'active' : '' }}"
            style="flex: 1; min-width: 0;"
        >
            💬 {{ $item->title }}
        </a>

       
<form
    action="{{ route('notes.learning-assistant.delete', ['note' => $note->id, 'conversation' => $item->id]) }}"
    method="POST"
    onsubmit="openDeleteModal(this); return false;"
>
    @csrf
    @method('DELETE')

    <button
        type="submit"
        title="Delete conversation"
        style="
            background: #fff1f2;
            border: 1px solid #ffe4e6;
            color: #e11d48;
            cursor: pointer;
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            font-size: 15px;
            transition: all .2s ease;
        "
    >
        🗑️
    </button>
</form>


    </div>

@empty

    <div class="history-empty">
    {{ __('messages.no_conversations') }}
</div>

@endforelse


        </div>

    </aside>


    <!-- MAIN CHAT AREA -->
    <div class="chat-container">

        <div class="chat-header">
            💬 {{ __('messages.assistant_chat_title') }}
        </div>

        <div class="chat-body" id="chatBody">

       

            @forelse($messages as $message)

                @if($message->role === 'user')

                    <div class="message user">
                        <div class="message-label">
                            {{ __('messages.you') }}
                        </div>

                        <div
    class="message-content"
    @if(session('animate_latest_answer') && $loop->last)
        data-animate="true"
    @endif
>{{ $message->content }}</div>
                    </div>

                @else

    <div class="message ai">
        <div class="message-label">MINDORA AI</div>

        <div
            class="message-content"
            @if(session('animate_latest_answer') && $loop->last)
                data-animate="true"
            @endif
        >{{ $message->content }}</div>

    <div class="message-actions">

        <div class="message-actions">

    <button
        type="button"
        class="message-action-btn copy-answer-btn"
    >
        📋 {{ __('messages.copy_answer') }}
    </button>

    <button
        type="button"
        class="message-action-btn share-answer-btn"
    >
        ↗ {{ __('messages.share_answer') }}
    </button>

    <form
        action="{{ route('notes.learning-assistant.regenerate', [
            'note' => $note->id,
            'conversation' => $conversation->id,
            'message' => $message->id
        ]) }}"
        method="POST"
    >
        @csrf

        <button
            type="submit"
            class="message-action-btn"
        >
            🔄 {{ __('messages.regenerate_answer') }}
        </button>
    </form>

</div>

    </div>
</div>

                @endif

            @empty

                <div class="welcome" id="welcomeMessage">

                    <div class="welcome-icon">🤖</div>

                    <h2>{{ __('messages.hello_student') }}</h2>

                    <p>
                        {{ __('messages.welcome_assistant') }}
                        <br>
                        {{ __('messages.ask_about_notes') }}
                    </p>

                    <p>
                        {{ __('messages.example_question') }}
                    </p>

                </div>

            @endforelse

            <!-- AI THINKING INDICATOR -->
            <div class="thinking-indicator" id="thinkingIndicator">

                <div class="thinking-dots">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>

                <span>{{ __('messages.ai_thinking') }}</span>

            </div>

        </div>

        @if(session('error'))
            <div class="error-message">
                ⚠️ {{ session('error') }}
            </div>
        @endif

        <form
            action="{{ route('notes.ask-assistant', $note->id) }}"
            method="POST"
            class="input-area"
        >

            @csrf

            <input
                type="hidden"
                name="conversation_id"
                value="{{ $conversation?->id }}"
            >

            <textarea
                name="question"
                id="question"
                placeholder="{{ __('messages.question_placeholder') }}"
                maxlength="2000"
                required
            >{{ old('question') }}</textarea>

            @error('question')
                <small style="color:#e11d48; display:block; margin-top:8px;">
                    {{ $message }}
                </small>
            @enderror

            <div class="input-footer">

                <small>
                    ✨ {{ __('messages.answers_from_notes') }}
                    <br>
                    {{ __('messages.enter_to_send') }} ·
                    {{ __('messages.shift_enter_newline') }}
                </small>

                <button type="submit" class="send-btn" id="sendBtn">
                    {{ __('messages.send_question') }} ➤
                </button>

            </div>

        </form>

    </div>

</div>


    <div style="text-align:center;">
        <a
            href="{{ route('notes.show', $note->id) }}"
            class="back-link"
        >
            ← {{ __('messages.back_to_note') }}
        </a>
    </div>

</div>

<script>
const chatBody = document.getElementById('chatBody');
const questionInput = document.getElementById('question');
const sendBtn = document.getElementById('sendBtn');
const chatForm = document.querySelector('.input-area');
const thinkingIndicator = document.getElementById('thinkingIndicator');

    const aiThinkingText = @json(__('messages.ai_thinking'));
    const deletingText = @json(__('messages.deleting'));

    // =================================
// AI TYPEWRITER ANIMATION
// =================================

function typeWriter(element, text, speed = 15) {

    element.innerHTML = '';

    const textNode = document.createTextNode('');
    const cursor = document.createElement('span');

    cursor.className = 'typing-cursor';

    element.appendChild(textNode);
    element.appendChild(cursor);

    let index = 0;

    function typeNextCharacter() {

        if (index < text.length) {

            textNode.textContent += text.charAt(index);

            index++;

            chatBody.scrollTop = chatBody.scrollHeight;

            setTimeout(typeNextCharacter, speed);

        } else {

            cursor.remove();

        }
    }

    typeNextCharacter();
}

// =================================
// ANIMATE LATEST AI ANSWER
// =================================

const animatedAnswer = document.querySelector(
    '.message.ai .message-content[data-animate="true"]'
);

if (animatedAnswer) {
    const answerText = animatedAnswer.textContent.trim();

    if (answerText.length > 0) {
        typeWriter(animatedAnswer, answerText, 15);
    }
}

    chatBody.scrollTop = chatBody.scrollHeight;

    chatForm.addEventListener('submit', function () {

    if (questionInput.value.trim() === '') {
        return;
    }

    // Paparkan AI Thinking Indicator
    if (thinkingIndicator) {
        thinkingIndicator.classList.add('show');
    }

    // Auto scroll ke bawah
    chatBody.scrollTop = chatBody.scrollHeight;

    // Disable butang Send
    sendBtn.disabled = true;
    sendBtn.textContent = aiThinkingText + '...';

});

    questionInput.addEventListener('keydown', function (event) {
        if (event.key === 'Enter' && !event.shiftKey) {
            event.preventDefault();

            if (questionInput.value.trim() !== '') {
                chatForm.requestSubmit();
            }
        }
    });

/* =================================
   DELETE CONVERSATION MODAL
================================= */

let deleteFormToSubmit = null;

function openDeleteModal(form) {
    deleteFormToSubmit = form;

    const modal = document.getElementById('deleteModal');

    if (modal) {
        modal.classList.add('show');
    }
}

function closeDeleteModal() {
    const modal = document.getElementById('deleteModal');

    if (modal) {
        modal.classList.remove('show');
    }

    deleteFormToSubmit = null;
}

document.addEventListener('DOMContentLoaded', function () {

    const confirmButton = document.getElementById('confirmDeleteBtn');
    const modal = document.getElementById('deleteModal');

    if (confirmButton) {
        confirmButton.addEventListener('click', function () {

            if (!deleteFormToSubmit) {
                return;
            }

            confirmButton.disabled = true;
            confirmButton.innerHTML = deletingText;

            deleteFormToSubmit.submit();
        });
    }

    // Tutup modal apabila klik kawasan luar
    if (modal) {
        modal.addEventListener('click', function (event) {

            if (event.target === modal) {
                closeDeleteModal();
            }

        });
    }

    // Tutup modal menggunakan butang Escape
    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {
            closeDeleteModal();
        }

    });

});

// =================================
// COPY AND SHARE AI ANSWERS
// =================================

document.addEventListener('click', async function (event) {

    const copyButton = event.target.closest('.copy-answer-btn');
    const shareButton = event.target.closest('.share-answer-btn');

    if (!copyButton && !shareButton) {
        return;
    }

    const message = event.target.closest('.message.ai');

    if (!message) {
        return;
    }

    const answerElement = message.querySelector('.message-content');

    if (!answerElement) {
        return;
    }

    const answerText = answerElement.innerText.trim();

    if (!answerText) {
        return;
    }

    const activeButton = copyButton || shareButton;
    const originalText = activeButton.innerHTML;

    async function copyToClipboard(text) {

        if (navigator.clipboard && window.isSecureContext) {
            await navigator.clipboard.writeText(text);
            return;
        }

        const textarea = document.createElement('textarea');

        textarea.value = text;
        textarea.style.position = 'fixed';
        textarea.style.opacity = '0';

        document.body.appendChild(textarea);

        textarea.select();

        const successful = document.execCommand('copy');

        textarea.remove();

        if (!successful) {
            throw new Error('Copy failed');
        }
    }

    try {

        if (copyButton) {

            await copyToClipboard(answerText);

        } else if (shareButton) {

            if (navigator.share) {

                await navigator.share({
                    title: 'MINDORA AI',
                    text: answerText
                });

            } else {

                await copyToClipboard(answerText);

            }

        }

        activeButton.innerHTML = '✓';

        setTimeout(function () {
            activeButton.innerHTML = originalText;
        }, 1800);

    } catch (error) {

        if (error.name !== 'AbortError') {
            console.error('Copy/Share error:', error);
        }

    }

});

</script>

<!-- Modern Delete Confirmation Modal -->
<div class="delete-modal-overlay" id="deleteModal">

    <div class="delete-modal">

        <div class="delete-modal-icon">
            <div class="delete-icon-circle">
                <span>🗑️</span>
            </div>
        </div>

        <div class="delete-modal-content">

            <span class="delete-modal-label">
    MINDORA AI
</span>

<h2>{{ __('messages.delete_modal_title') }}</h2>

<p>
    {{ __('messages.delete_modal_description') }}
</p>

        </div>

        <div class="delete-modal-actions">

            <button
                type="button"
                class="delete-cancel-btn"
                onclick="closeDeleteModal()"
            >
                {{ __('messages.cancel') }}
            </button>

            <button
                type="button"
                class="delete-confirm-btn"
                id="confirmDeleteBtn"
            >
                <span>{{ __('messages.delete_chat') }}</span>
                <span>→</span>
            </button>

        </div>

    </div>

</div>

</body>
</html>
