<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\RevisionTask;
use App\Services\AiNoteService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class RevisionSchedulerController extends Controller
{
    /**
     * Paparkan jadual ulang kaji pengguna.
     */
    public function index()
    {
        $userId = auth()->id();
        $notes = Note::where('user_id', $userId)
    ->latest()
    ->get();

        $tasks = RevisionTask::with('note')
            ->where('user_id', $userId)
            ->orderByRaw("
                CASE priority
                    WHEN 'high' THEN 1
                    WHEN 'medium' THEN 2
                    WHEN 'low' THEN 3
                    ELSE 4
                END
            ")
            ->orderBy('scheduled_date')
            ->get();

        $pendingTasks = $tasks->where('status', 'pending');
        $completedTasks = $tasks->where('status', 'completed');

        $stats = [
            'total' => $tasks->count(),
            'pending' => $pendingTasks->count(),
            'completed' => $completedTasks->count(),
            'high_priority' => $pendingTasks->where('priority', 'high')->count(),
            'total_minutes' => $pendingTasks->sum('duration_minutes'),
        ];

        $tasksByDate = $pendingTasks->groupBy(function ($task) {
            return $task->scheduled_date
                ? $task->scheduled_date->format('Y-m-d')
                : 'unscheduled';
        });

        return view('revision-scheduler.index', compact(
    'tasks',
    'tasksByDate',
    'stats',
    'notes'
));
    }

    /**
     * Jana jadual ulang kaji berdasarkan prestasi kuiz sebenar.
     */
    public function generate(Note $note)
    {
        $userId = auth()->id();

        // Pastikan nota dimiliki oleh pengguna yang sedang log masuk.
        if ($note->user_id !== $userId) {
            abort(403, 'You are not authorized to access this note.');
        }

        // Analisis prestasi soalan mengikut topik.
        $topicPerformance = DB::table('quiz_question_results as q')
            ->join('quiz_attempts as a', 'a.id', '=', 'q.quiz_attempt_id')
            ->where('a.user_id', $userId)
            ->where('a.note_id', $note->id)
            ->whereNotNull('q.topic')
            ->where('q.topic', '!=', '')
            ->select('q.topic')
            ->selectRaw('COUNT(*) as total_questions')
            ->selectRaw('SUM(CASE WHEN q.is_correct = 1 THEN 1 ELSE 0 END) as correct_answers')
            ->selectRaw('SUM(CASE WHEN q.is_correct = 0 THEN 1 ELSE 0 END) as incorrect_answers')
            ->groupBy('q.topic')
            ->get();

        if ($topicPerformance->isEmpty()) {
            return back()->with(
                'error',
                'No quiz performance data found for this note. Please complete a quiz first.'
            );
        }

        $topics = [];

        foreach ($topicPerformance as $performance) {

            $total = (int) $performance->total_questions;
            $correct = (int) $performance->correct_answers;

            if ($total === 0) {
                continue;
            }

            $accuracy = round(($correct / $total) * 100);

            if ($accuracy < 60) {
                $priority = 'high';
                $duration = 45;
                $description = 'Focus on understanding this topic and correcting previous mistakes.';
            } elseif ($accuracy < 80) {
                $priority = 'medium';
                $duration = 30;
                $description = 'Strengthen your understanding through practice and revision.';
            } else {
                $priority = 'low';
                $duration = 15;
                $description = 'Maintain your knowledge with a short revision session.';
            }

            $topics[] = [
                'topic' => $performance->topic,
                'accuracy' => $accuracy,
                'priority' => $priority,
                'duration' => $duration,
                'description' => $description,
            ];
        }

        if (empty($topics)) {
            return back()->with(
                'error',
                'No valid topics were found for revision.'
            );
        }

        // Susun topik: lemah dahulu, kemudian sederhana dan dikuasai.
        $priorityOrder = [
            'high' => 1,
            'medium' => 2,
            'low' => 3,
        ];

        usort($topics, function ($a, $b) use ($priorityOrder) {
            return $priorityOrder[$a['priority']]
                <=> $priorityOrder[$b['priority']]
                ?: $a['accuracy'] <=> $b['accuracy'];
        });

        // Jika terdapat topik lemah atau sederhana,
        // utamakan topik tersebut dahulu.
        $hasTopicsToImprove = collect($topics)->contains(
            fn ($topic) => $topic['priority'] !== 'low'
        );

        if ($hasTopicsToImprove) {
            $topics = array_values(array_filter(
                $topics,
                fn ($topic) => $topic['priority'] !== 'low'
            ));
        }

        DB::transaction(function () use ($topics, $userId, $note) {

            $dayOffset = 0;

            foreach ($topics as $topic) {

                // Cari tugasan pending sedia ada supaya tidak berganda.
                $task = RevisionTask::where('user_id', $userId)
                    ->where('note_id', $note->id)
                    ->where('topic', $topic['topic'])
                    ->where('status', 'pending')
                    ->first();

                $scheduledDate = Carbon::today()->addDays($dayOffset);

                if ($task) {
                    // Kemas kini tugasan pending yang sedia ada.
                    $task->update([
                        'description' => $topic['description'],
                        'priority' => $topic['priority'],
                        'accuracy' => $topic['accuracy'],
                        'duration_minutes' => $topic['duration'],
                        'scheduled_date' => $scheduledDate,
                    ]);
                } else {
                    // Tugasan baharu.
                    RevisionTask::create([
                        'user_id' => $userId,
                        'note_id' => $note->id,
                        'topic' => $topic['topic'],
                        'description' => $topic['description'],
                        'priority' => $topic['priority'],
                        'accuracy' => $topic['accuracy'],
                        'duration_minutes' => $topic['duration'],
                        'scheduled_date' => $scheduledDate,
                        'status' => 'pending',
                    ]);
                }

                $dayOffset++;
            }
        });

        return redirect()
            ->route('revision-scheduler.index')
            ->with(
                'success',
                'Your personalized revision schedule has been generated successfully!'
            );
    }

    /**
     * Tandakan tugasan ulang kaji sebagai selesai.
     */
    public function complete(RevisionTask $task)
    {
        if ($task->user_id !== auth()->id()) {
            abort(403, 'You are not authorized to update this task.');
        }

        if ($task->status !== 'pending') {
            return back()->with(
                'error',
                'This revision task is no longer pending.'
            );
        }

        $task->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        return back()->with(
            'success',
            'Revision task completed successfully!'
        );
    }
    /**
 * Paparkan halaman Guided Revision.
 */
public function study(RevisionTask $task)
{
    if ($task->user_id !== auth()->id()) {
        abort(403, 'You are not authorized to access this task.');
    }

    $task->load('note');

    return view('revision-scheduler.study', [
        'task' => $task,
        'studyGuide' => null,
    ]);
}

/**
 * Jana bahan pembelajaran khusus menggunakan Gemini AI.
 */
public function generateStudyGuide(
    RevisionTask $task,
    AiNoteService $aiNoteService
) {
    if ($task->user_id !== auth()->id()) {
        abort(403, 'You are not authorized to access this task.');
    }

    $task->load('note');

    if (blank($task->note->content)) {
        return back()->with(
            'error',
            'Study material is empty. Please check the original note.'
        );
    }

    try {
        $studyGuide = $aiNoteService->generateTopicStudyGuide(
            $task->note->content,
            $task->topic,
            'Malay'
        );

        return view('revision-scheduler.study', [
            'task' => $task,
            'studyGuide' => $studyGuide,
        ]);

    } catch (\Throwable $e) {

        report($e);

        return back()->with(
            'error',
            'Unable to generate the study guide. Please try again.'
        );
    }
}

/**
 * Terjemahkan AI Study Guide ke bahasa pilihan pelajar.
 */
public function translateStudyGuide(
    Request $request,
    RevisionTask $task,
    AiNoteService $aiNoteService
) {
    if ($task->user_id !== auth()->id()) {
        abort(403, 'You are not authorized to access this task.');
    }

    $validated = $request->validate([
        'study_guide' => 'required|string|max:50000',
        'language' => 'required|in:ms,en,ar,zh,es,fr,ja,ko,id',
    ]);

    $languages = [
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

    $targetLanguage = $languages[$validated['language']];

    try {
        $translatedStudyGuide = $aiNoteService->translateNote(
            $validated['study_guide'],
            $targetLanguage
        );

        return view('revision-scheduler.study', [
            'task' => $task->load('note'),
            'studyGuide' => $validated['study_guide'],
            'translatedStudyGuide' => $translatedStudyGuide,
            'selectedLanguage' => $validated['language'],
            'translatedLanguage' => $targetLanguage,
        ]);

    } catch (\Throwable $e) {

        report($e);

        return view('revision-scheduler.study', [
            'task' => $task->load('note'),
            'studyGuide' => $validated['study_guide'],
            'translatedStudyGuide' => null,
            'selectedLanguage' => $validated['language'],
            'translatedLanguage' => $targetLanguage,
            'translationError' => 'Unable to translate the study guide. Please try again.',
        ]);
    }
}

}
