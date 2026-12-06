<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\QuizAttempt;
use App\Models\NoteTranslation;
use App\Services\AiNoteService;
use App\Services\FreeTTSService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Smalot\PdfParser\Parser as PdfParser;
use PhpOffice\PhpWord\IOFactory;

class NoteController extends Controller
{
    // Paparkan senarai nota pengguna
    public function index()
    {
        $notes = auth()->user()
            ->notes()
            ->latest()
            ->get();

        return view('notes.index', compact('notes'));
    }

    // Simpan nota
    public function store(Request $request)
    {
        
$request->validate([
    'title' => 'required|string|max:255',

    'file' => [
        'nullable',
        'file',
        'mimes:pdf,docx,txt',
        'extensions:pdf,docx,txt',
        'max:10240',
    ],

    'content' => 'nullable|string',
]);


        if (!$request->hasFile('file') && !$request->filled('content')) {
            return back()->withErrors([
                'content' => 'Sila masukkan nota atau pilih fail.',
            ]);
        }

        $file = $request->file('file');

        $content = $request->input('content');
        $filePath = null;
        $originalName = null;
        $fileType = 'text';

        if ($file) {
            $originalName = $file->getClientOriginalName();
            $fileType = strtolower($file->getClientOriginalExtension());

            $filePath = $file->store(
                'notes/' . auth()->id(),
                'local'
            );

            if ($fileType === 'txt') {
                $content = file_get_contents($file->getRealPath());
            }

            if ($fileType === 'pdf') {
                $parser = new PdfParser();
                $pdf = $parser->parseFile($file->getRealPath());
                $content = $pdf->getText();
            }

            if ($fileType === 'docx') {
                $phpWord = IOFactory::load($file->getRealPath());
                $content = '';

                foreach ($phpWord->getSections() as $section) {
                    foreach ($section->getElements() as $element) {
                        $content .= $this->extractWordText($element);
                    }
                }
            }
        }

        if (blank($content)) {
            if ($filePath) {
                Storage::disk('local')->delete($filePath);
            }

            return back()->withErrors([
                'file' => 'Kandungan teks tidak dapat dibaca daripada nota ini.',
            ]);
        }

        auth()->user()->notes()->create([
            'title' => $request->title,
            'original_name' => $originalName,
            'file_path' => $filePath,
            'file_type' => $fileType,
            'content' => $content,
        ]);

        return redirect()
            ->route('notes.index')
            ->with('success', 'Nota berjaya disimpan!');
    }

    // Paparkan nota
    public function show(Note $note)
    {
        if ($note->user_id !== auth()->id()) {
            abort(403);
        }

        $language = app()->getLocale();

        $translation = NoteTranslation::where('note_id', $note->id)
            ->where('language', $language)
            ->first();

        $showTranslated = request('view') === 'translated'
            && $translation !== null;

        $displayContent = $showTranslated
            ? $translation->translated_content
            : $note->content;

        return view('notes.show', compact(
            'note',
            'translation',
            'showTranslated',
            'displayContent'
        ));
    }

    // FreeTTS: Jana audio nota
    public function speak(
        Note $note,
        FreeTTSService $ttsService
    ) {
        if ($note->user_id !== auth()->id()) {
            abort(403);
        }

        $language = app()->getLocale();

        $translation = NoteTranslation::where('note_id', $note->id)
            ->where('language', $language)
            ->first();

        $showTranslated = request()->boolean('translated')
            && $translation !== null;

        $content = $showTranslated
            ? $translation->translated_content
            : $note->content;

        if (blank($content)) {
            return response()->json([
                'message' => 'Nota ini tiada kandungan untuk dibacakan.',
            ], 422);
        }

        if (mb_strlen($content) > 5000) {
            return response()->json([
                'message' => 'Nota melebihi had 5,000 aksara FreeTTS. Sila gunakan nota yang lebih pendek buat masa ini.',
            ], 422);
        }

        try {
            $audio = $ttsService->generate($content, $language);

            return response($audio, 200)
                ->header('Content-Type', 'audio/mpeg')
                ->header('Content-Disposition', 'inline; filename="mindora-note.mp3"')
                ->header('Cache-Control', 'no-store');

        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'message' => 'Maaf, audio gagal dijana. Sila cuba lagi.',
            ], 500);
        }
    }

  
    // AI Summary
    public function summarize(Note $note, AiNoteService $aiService)
    {
        if ($note->user_id !== auth()->id()) {
            abort(403);
        }

        if (blank($note->content)) {
            return back()->with(
                'error',
                'Nota ini tiada kandungan untuk diringkaskan.'
            );
        }

        $language = match (app()->getLocale()) {
            'ms' => 'Malay',
            'en' => 'English',
            'ar' => 'Arabic',
            'zh' => 'Chinese',
            'es' => 'Spanish',
            'fr' => 'French',
            'ja' => 'Japanese',
            'ko' => 'Korean',
            'id' => 'Indonesian',
            default => 'Malay',
        };

        try {
            $summary = $aiService->summarize(
                $note->content,
                $language
            );

            return view('notes.summary', compact('note', 'summary'));

        } catch (\Throwable $e) {
            report($e);

            return back()->with(
                'error',
                'Maaf, AI Summary gagal dijana. Sila cuba lagi.'
            );
        }
    }


    
// AI Mind Map
public function mindmap(Note $note, AiNoteService $aiService)
{
    if ($note->user_id !== auth()->id()) {
        abort(403);
    }

    if (blank($note->content)) {
        return back()->with(
            'error',
            'Nota ini tiada kandungan untuk menghasilkan mind map.'
        );
    }

    $language = match (app()->getLocale()) {
        'ms' => 'Malay',
        'en' => 'English',
        'ar' => 'Arabic',
        'zh' => 'Chinese',
        'es' => 'Spanish',
        'fr' => 'French',
        'ja' => 'Japanese',
        'ko' => 'Korean',
        'id' => 'Indonesian',
        default => 'Malay',
    };

    try {
        $mindMap = $aiService->generateMindMap(
            $note->content,
            $language
        );

        return view('notes.mindmap', compact('note', 'mindMap'));

    } catch (\Throwable $e) {
        report($e);

        return back()->with(
            'error',
            'Maaf, AI Mind Map gagal dijana. Sila cuba lagi.'
        );
    }
}


    

// AI Quiz - Adaptive Quiz Intelligence
public function quiz(Note $note, AiNoteService $aiService)
{
    if ($note->user_id !== auth()->id()) {
        abort(403);
    }

    if (blank($note->content)) {
        return back()->with(
            'error',
            'Nota ini tiada kandungan untuk menghasilkan kuiz.'
        );
    }

    $language = match (app()->getLocale()) {
        'ms' => 'Malay',
        'en' => 'English',
        'ar' => 'Arabic',
        'zh' => 'Chinese',
        'es' => 'Spanish',
        'fr' => 'French',
        'ja' => 'Japanese',
        'ko' => 'Korean',
        'id' => 'Indonesian',
        default => 'Malay',
    };

    try {
        // Dapatkan 3 percubaan kuiz terkini untuk nota yang sama.
        $recentAttempts = \Illuminate\Support\Facades\DB::table('quiz_attempts')
            ->where('user_id', auth()->id())
            ->where('note_id', $note->id)
            ->orderByDesc('created_at')
            ->limit(3)
            ->get(['percentage']);

        // Pelajar baharu bermula dengan tahap Medium.
        $difficultyLevel = 'medium';

        if ($recentAttempts->isNotEmpty()) {
            $averageScore = $recentAttempts->avg('percentage');

            if ($averageScore >= 80) {
                $difficultyLevel = 'hard';
            } elseif ($averageScore >= 60) {
                $difficultyLevel = 'medium';
            } else {
                $difficultyLevel = 'easy';
            }
        }

        // Jana kuiz berdasarkan tahap kesukaran adaptif.
        $quiz = $aiService->generateQuiz(
            $note->content,
            $language,
            $difficultyLevel
        );

        // Cipta ID unik untuk sesi kuiz.
        $quizSessionId = (string) \Illuminate\Support\Str::uuid();

        // Simpan soalan dan maklumat sesi di server.
        \Illuminate\Support\Facades\Cache::put(
            'quiz_session_' . $quizSessionId,
            [
                'user_id' => auth()->id(),
                'note_id' => $note->id,
                'questions' => $quiz['questions'],
                'difficulty_level' => $difficultyLevel,
            ],
            now()->addHours(2)
        );

        return view(
            'notes.quiz',
            compact('note', 'quiz', 'quizSessionId', 'difficultyLevel')
        );

    } catch (\Throwable $e) {
        report($e);

        return back()->with(
            'error',
            'Maaf, AI Quiz gagal dijana. Sila cuba lagi.'
        );
    }
}


    
// Simpan keputusan kuiz dan analisis setiap soalan
public function submitQuiz(Request $request, Note $note)
{
    if ($note->user_id !== auth()->id()) {
        abort(403);
    }

    $validated = $request->validate([
        'quiz_session_id' => 'required|string|uuid',
        'answers' => 'required|array|size:10',
        'answers.*' => 'nullable|integer|min:0|max:3',
    ]);

    // Ambil set kuiz yang disimpan di server.
    $cacheKey = 'quiz_session_' . $validated['quiz_session_id'];

    $quizSession = \Illuminate\Support\Facades\Cache::get($cacheKey);

    if (
        !$quizSession ||
        $quizSession['user_id'] !== auth()->id() ||
        $quizSession['note_id'] !== $note->id
    ) {
        return response()->json([
            'message' => 'Quiz session is invalid or expired. Please generate a new quiz.',
        ], 422);
    }

    $questions = $quizSession['questions'];

    if (count($questions) !== 10) {
        return response()->json([
            'message' => 'Invalid quiz question data.',
        ], 422);
    }

    // Kira markah berdasarkan jawapan sebenar di server.
    $score = 0;
    $questionResults = [];

    foreach ($questions as $index => $question) {

        $selectedAnswer = $validated['answers'][$index] ?? null;
        $correctAnswer = $question['correct_answer'];

        $isCorrect = (
            $selectedAnswer !== null &&
            $selectedAnswer === $correctAnswer
        );

        if ($isCorrect) {
            $score++;
        }

        $questionResults[] = [
            'question' => $question['question'],
            'topic' => $question['topic'],
            'difficulty' => $question['difficulty'],
            'selected_answer' => $selectedAnswer,
            'correct_answer' => $correctAnswer,
            'is_correct' => $isCorrect,
        ];
    }

    $totalQuestions = count($questions);

    $percentage = round(
        ($score / $totalQuestions) * 100,
        2
    );

    // Simpan keputusan dan rekod setiap soalan.
    $attempt = \Illuminate\Support\Facades\DB::transaction(
        function () use (
            $score,
            $totalQuestions,
            $percentage,
            $questionResults,
            $note
        ) {

            $attempt = QuizAttempt::create([
                'user_id' => auth()->id(),
                'note_id' => $note->id,
                'score' => $score,
                'total_questions' => $totalQuestions,
                'percentage' => $percentage,
            ]);

            $now = now();

            $rows = [];

            foreach ($questionResults as $result) {
                $rows[] = [
                    'quiz_attempt_id' => $attempt->id,
                    'question' => $result['question'],
                    'topic' => $result['topic'],
                    'difficulty' => $result['difficulty'],
                    'selected_answer' => $result['selected_answer'],
                    'correct_answer' => $result['correct_answer'],
                    'is_correct' => $result['is_correct'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            \Illuminate\Support\Facades\DB::table(
                'quiz_question_results'
            )->insert($rows);

            return $attempt;
        }
    );

    // Padam sesi supaya keputusan kuiz yang sama tidak boleh dihantar semula.
    \Illuminate\Support\Facades\Cache::forget($cacheKey);

    return response()->json([
        'success' => true,
        'message' => 'Quiz result saved successfully.',
        'score' => $score,
        'total_questions' => $totalQuestions,
        'percentage' => $percentage,
    ]);
}

    // AI Flashcards
    public function flashcards(Note $note, AiNoteService $aiService)
    {
        if ($note->user_id !== auth()->id()) {
            abort(403);
        }

        if (blank($note->content)) {
            return back()->with(
                'error',
                'Nota ini tiada kandungan untuk menghasilkan flashcards.'
            );
        }

        $language = match (app()->getLocale()) {
            'ms' => 'Malay',
            'en' => 'English',
            'ar' => 'Arabic',
            'zh' => 'Chinese',
            'es' => 'Spanish',
            'fr' => 'French',
            'ja' => 'Japanese',
            'ko' => 'Korean',
            'id' => 'Indonesian',
            default => 'Malay',
        };

        try {
            $flashcards = $aiService->generateFlashcards(
                $note->content,
                $language
            );

            return view(
                'notes.flashcards',
                compact('note', 'flashcards')
            );

        } catch (\Throwable $e) {
            report($e);

            return back()->with(
                'error',
                'Maaf, AI Flashcards gagal dijana. Sila cuba lagi.'
            );
        }
    }

    

// AI Learning Assistant
public function learningAssistant(Request $request, Note $note)
{
    if ($note->user_id !== auth()->id()) {
        abort(403);
    }

    if (blank($note->content)) {
        return back()->with(
            'error',
            'Nota ini tiada kandungan untuk AI Learning Assistant.'
        );
    }

    // Dapatkan semua perbualan untuk nota ini
    $conversations = \App\Models\AssistantConversation::where(
        'user_id',
        auth()->id()
    )
        ->where('note_id', $note->id)
        ->latest('updated_at')
        ->get();

    // Tentukan perbualan yang sedang dibuka
    if ($request->filled('conversation')) {
        $conversation = $conversations
            ->firstWhere('id', $request->integer('conversation'));

        if (!$conversation) {
            abort(404);
        }
    } else {
        $conversation = $conversations->first();
    }

    // Dapatkan mesej perbualan
    $messages = $conversation
        ? $conversation->messages()->orderBy('id')->get()
        : collect();

    return view(
        'notes.learning-assistant',
        compact('note', 'conversation', 'messages', 'conversations')
    );
}

// Mulakan perbualan baharu AI Learning Assistant
public function newAssistantChat(Note $note)
{
    if ($note->user_id !== auth()->id()) {
        abort(403);
    }

    if (blank($note->content)) {
        return back()->with(
            'error',
            'Nota ini tiada kandungan untuk AI Learning Assistant.'
        );
    }

    $conversation = \App\Models\AssistantConversation::create([
        'user_id' => auth()->id(),
        'note_id' => $note->id,
        'title' => 'New Conversation',
    ]);

    return redirect()->route(
        'notes.learning-assistant',
        ['note' => $note->id, 'conversation' => $conversation->id]
    );
}
    

// Padam perbualan AI Learning Assistant
public function deleteAssistantChat(
    Note $note,
    \App\Models\AssistantConversation $conversation
) {
    if ($note->user_id !== auth()->id()) {
        abort(403);
    }

    if (
        $conversation->user_id !== auth()->id() ||
        $conversation->note_id !== $note->id
    ) {
        abort(403);
    }

    $conversation->delete();

    return redirect()->route(
        'notes.learning-assistant',
        ['note' => $note->id]
    )->with('success', 'Perbualan berjaya dipadam.');
}

// Hantar soalan kepada AI Learning Assistant
public function askAssistant(
    Request $request,
    Note $note,
    AiNoteService $aiService
) {
    if ($note->user_id !== auth()->id()) {
        abort(403);
    }

    $validated = $request->validate([
        'question' => 'required|string|max:2000',
        'conversation_id' => 'nullable|integer',
    ]);

    if (blank($note->content)) {
        return back()->with(
            'error',
            'Nota ini tiada kandungan untuk menjawab soalan.'
        );
    }

    $language = match (app()->getLocale()) {
        'ms' => 'Malay',
        'en' => 'English',
        'ar' => 'Arabic',
        'zh' => 'Chinese',
        'es' => 'Spanish',
        'fr' => 'French',
        'ja' => 'Japanese',
        'ko' => 'Korean',
        'id' => 'Indonesian',
        default => 'Malay',
    };

    try {
        $conversation = null;

        if (!empty($validated['conversation_id'])) {
            $conversation = \App\Models\AssistantConversation::where(
                'user_id',
                auth()->id()
            )
                ->where('note_id', $note->id)
                ->where('id', $validated['conversation_id'])
                ->firstOrFail();
        } else {
            $conversation = \App\Models\AssistantConversation::where(
                'user_id',
                auth()->id()
            )
                ->where('note_id', $note->id)
                ->latest('updated_at')
                ->first();
        }

        $history = $conversation
            ? $conversation->messages()
                ->orderBy('id')
                ->get()
                ->map(fn ($message) => [
                    'role' => $message->role,
                    'content' => $message->content,
                ])
                ->toArray()
            : [];

        $answer = $aiService->askQuestion(
            $note->content,
            $validated['question'],
            $language,
            $history
        );

        if (!$conversation) {
            $conversation = \App\Models\AssistantConversation::create([
                'user_id' => auth()->id(),
                'note_id' => $note->id,
                'title' => \Illuminate\Support\Str::limit(
                    $validated['question'],
                    60
                ),
            ]);
        }

        // Tetapkan tajuk berdasarkan soalan pertama
if (
    $conversation->title === 'New Conversation' &&
    $conversation->messages()->count() === 0
) {
    $conversation->title = \Illuminate\Support\Str::limit(
        $validated['question'],
        60
    );

    $conversation->save();
}

        $conversation->messages()->create([
            'role' => 'user',
            'content' => $validated['question'],
        ]);

        $conversation->messages()->create([
            'role' => 'assistant',
            'content' => $answer,
        ]);

        $conversation->touch();

        return redirect()->route(
    'notes.learning-assistant',
    [
        'note' => $note->id,
        'conversation' => $conversation->id,
    ]
)->with('animate_latest_answer', true);

    } catch (\Throwable $e) {
        report($e);

        return back()->withInput()->with(
            'error',
            'Maaf, AI Learning Assistant gagal menjawab. Sila cuba lagi.'
        );
    }
}

// Jana semula jawapan AI Learning Assistant
public function regenerateAssistantAnswer(
    Note $note,
    \App\Models\AssistantConversation $conversation,
    \App\Models\AssistantMessage $message,
    AiNoteService $aiService
) {
    if ($note->user_id !== auth()->id()) {
        abort(403);
    }

    if (
        $conversation->user_id !== auth()->id() ||
        $conversation->note_id !== $note->id
    ) {
        abort(403);
    }

    if (
        $message->conversation_id !== $conversation->id ||
        $message->role !== 'assistant'
    ) {
        abort(404);
    }

    $previousQuestion = $conversation->messages()
        ->where('role', 'user')
        ->where('id', '<', $message->id)
        ->latest('id')
        ->first();

    if (!$previousQuestion || blank($note->content)) {
        return back()->with(
            'error',
            'Soalan asal atau kandungan nota tidak dijumpai.'
        );
    }

    $language = match (app()->getLocale()) {
        'ms' => 'Malay',
        'en' => 'English',
        'ar' => 'Arabic',
        'zh' => 'Chinese',
        'es' => 'Spanish',
        'fr' => 'French',
        'ja' => 'Japanese',
        'ko' => 'Korean',
        'id' => 'Indonesian',
        default => 'Malay',
    };

    try {
        $history = $conversation->messages()
            ->where('id', '<', $previousQuestion->id)
            ->orderBy('id')
            ->get()
            ->map(fn ($item) => [
                'role' => $item->role,
                'content' => $item->content,
            ])
            ->toArray();

        $newAnswer = $aiService->askQuestion(
            $note->content,
            $previousQuestion->content,
            $language,
            $history
        );

        $message->update([
            'content' => $newAnswer,
        ]);

        $conversation->touch();

        return redirect()->route(
    'notes.learning-assistant',
    [
        'note' => $note->id,
        'conversation' => $conversation->id,
    ]
)->with('success', 'Jawapan AI berjaya dijana semula.')
 ->with('animate_latest_answer', true);

    } catch (\Throwable $e) {
        report($e);

        return back()->with(
            'error',
            'Maaf, jawapan baharu gagal dijana. Sila cuba lagi.'
        );
    }
}

    // Muat turun fail asal
    public function download(Note $note)
    {
        if ($note->user_id !== auth()->id()) {
            abort(403);
        }

        if (!$note->file_path || !Storage::disk('local')->exists($note->file_path)) {
            abort(404, 'Fail asal tidak dijumpai.');
        }

        return response()->streamDownload(function () use ($note) {
            echo Storage::disk('local')->get($note->file_path);
        }, $note->original_name);
    }

    // Padam nota
    public function destroy(Note $note)
    {
        if ($note->user_id !== auth()->id()) {
            abort(403);
        }

        if ($note->file_path) {
            Storage::disk('local')->delete($note->file_path);
        }

        $note->delete();

        return redirect()
            ->route('notes.index')
            ->with('success', 'Nota berjaya dipadam!');
    }

    // Ekstrak teks daripada DOCX
    private function extractWordText($element): string
    {
        $text = '';

        if (method_exists($element, 'getElements')) {
            foreach ($element->getElements() as $child) {
                $text .= $this->extractWordText($child);
            }
        } elseif (method_exists($element, 'getText')) {
            $text .= $element->getText() . "\n";
        }

        return $text;
    }

    // Terjemah nota
    public function translateNote(
        Note $note,
        AiNoteService $aiService
    ) {
        if ($note->user_id !== auth()->id()) {
            abort(403);
        }

        if (blank($note->content)) {
            return back()->with(
                'error',
                'Nota ini tiada kandungan untuk diterjemahkan.'
            );
        }

        $language = app()->getLocale();

        $languageNames = [
            'ms' => 'Malay',
            'en' => 'English',
            'ar' => 'Arabic',
            'zh' => 'Chinese',
            'es' => 'Spanish',
            'fr' => 'French',
            'ja' => 'Japanese',
            'ko' => 'Korean',
            'id' => 'Indonesian',
        ];

        $targetLanguage = $languageNames[$language] ?? 'Malay';

        try {
            $translation = NoteTranslation::where('note_id', $note->id)
                ->where('language', $language)
                ->first();

            if (!$translation) {
                $translatedContent = $aiService->translateNote(
                    $note->content,
                    $targetLanguage
                );

                $translation = NoteTranslation::create([
                    'note_id' => $note->id,
                    'language' => $language,
                    'translated_content' => $translatedContent,
                ]);
            }

            return redirect()
                ->route('notes.show', [
                    'note' => $note->id,
                    'view' => 'translated',
                ])
                ->with('success', 'Nota berjaya diterjemahkan.');

        } catch (\Throwable $e) {
            report($e);

            return back()->with(
                'error',
                'Maaf, terjemahan nota gagal dijana. Sila cuba lagi.'
            );
        }
    }
}
