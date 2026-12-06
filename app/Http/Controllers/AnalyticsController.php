<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\QuizAttempt;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        // BASIC STATISTICS
        $totalNotes = Note::where('user_id', $userId)->count();

        $totalQuizzes = QuizAttempt::where('user_id', $userId)->count();

        $averageScore = QuizAttempt::where('user_id', $userId)
            ->avg('percentage');

        $bestScore = QuizAttempt::where('user_id', $userId)
            ->max('percentage');

        // RECENT QUIZ ATTEMPTS
        $quizAttempts = QuizAttempt::with('note')
            ->where('user_id', $userId)
            ->latest()
            ->take(10)
            ->get();

        // PERFORMANCE CHART
        $chartAttempts = QuizAttempt::where('user_id', $userId)
            ->orderBy('created_at', 'asc')
            ->get();

        $chartLabels = $chartAttempts->map(function ($attempt) {
            return $attempt->created_at->format('d M Y, h:i A');
        })->values();

        $chartScores = $chartAttempts->map(function ($attempt) {
            return (float) $attempt->percentage;
        })->values();

        // KNOWLEDGE GAP DETECTOR 2.0
        $topicPerformance = DB::table('quiz_question_results as q')
            ->join('quiz_attempts as a', 'a.id', '=', 'q.quiz_attempt_id')
            ->where('a.user_id', $userId)
            ->select('q.topic')
            ->selectRaw('COUNT(*) as total_questions')
            ->selectRaw('SUM(CASE WHEN q.is_correct = 1 THEN 1 ELSE 0 END) as correct_answers')
            ->selectRaw('SUM(CASE WHEN q.is_correct = 0 THEN 1 ELSE 0 END) as incorrect_answers')
            ->selectRaw('COUNT(DISTINCT CASE WHEN q.is_correct = 0 THEN a.id END) as incorrect_attempts')
            ->selectRaw('MAX(CASE WHEN q.is_correct = 0 THEN q.created_at ELSE NULL END) as last_incorrect_at')
            ->groupBy('q.topic')
            ->get()
            ->map(function ($topic) {

                $total = (int) $topic->total_questions;
                $correct = (int) $topic->correct_answers;
                $incorrect = (int) $topic->incorrect_answers;
                $incorrectAttempts = (int) $topic->incorrect_attempts;

                $accuracy = $total > 0
                    ? round(($correct / $total) * 100, 2)
                    : 0;

                if ($accuracy < 60) {
                    $status = 'weak';
                } elseif ($accuracy < 80) {
                    $status = 'developing';
                } else {
                    $status = 'mastered';
                }

                if ($accuracy < 60 && $incorrectAttempts >= 2) {
                    $priority = 'high';
                } elseif ($accuracy < 80 || $incorrectAttempts >= 2) {
                    $priority = 'medium';
                } else {
                    $priority = 'low';
                }

                return [
                    'topic' => $topic->topic,
                    'total_questions' => $total,
                    'correct_answers' => $correct,
                    'incorrect_answers' => $incorrect,
                    'incorrect_attempts' => $incorrectAttempts,
                    'accuracy' => $accuracy,
                    'status' => $status,
                    'priority' => $priority,
                    'last_incorrect_at' => $topic->last_incorrect_at,
                ];
            })
            ->sortBy(function ($topic) {
                return match ($topic['priority']) {
                    'high' => 1,
                    'medium' => 2,
                    default => 3,
                };
            })
            ->values();

        // KNOWLEDGE GAP STATISTICS
        $weakTopics = $topicPerformance
            ->where('status', 'weak')->count();

        $developingTopics = $topicPerformance
            ->where('status', 'developing')->count();

        $masteredTopics = $topicPerformance
            ->where('status', 'mastered')->count();

        $totalAnalyzedTopics = $topicPerformance->count();

        $totalCorrectAnswers = $topicPerformance->sum('correct_answers');

        $totalIncorrectAnswers = $topicPerformance->sum('incorrect_answers');

        $repeatedErrorTopics = $topicPerformance
            ->where('incorrect_attempts', '>=', 2)->count();

        $highPriorityTopics = $topicPerformance
            ->where('priority', 'high')->count();

        $mediumPriorityTopics = $topicPerformance
            ->where('priority', 'medium')->count();

        // AI REVISION RECOMMENDATIONS
        $revisionRecommendations = $topicPerformance
            ->filter(function ($topic) {
                return $topic['priority'] !== 'low';
            })
            ->sortBy('accuracy')
            ->take(5)
            ->map(function ($topic) {

                if ($topic['priority'] === 'high') {
                    $recommendation = $topic['incorrect_attempts'] >= 2
                        ? 'Repeated errors detected. Review this topic carefully and practise more questions.'
                        : 'Low accuracy detected. Review the fundamentals of this topic.';
                } else {
                    $recommendation = 'Revise the key concepts and practise additional questions.';
                }

                return [
                    'topic' => $topic['topic'],
                    'accuracy' => $topic['accuracy'],
                    'priority' => $topic['priority'],
                    'incorrect_attempts' => $topic['incorrect_attempts'],
                    'recommendation' => $recommendation,
                ];
            })
            ->values();

        // ==========================================
        // AI LEARNING DNA
        // ==========================================

        $totalAnalyzedQuestions = $totalCorrectAnswers
            + $totalIncorrectAnswers;

        $overallAccuracy = $totalAnalyzedQuestions > 0
            ? round(($totalCorrectAnswers / $totalAnalyzedQuestions) * 100, 2)
            : 0;

        // Learning profile confidence based on data volume
        if ($totalAnalyzedQuestions >= 30) {
            $profileConfidence = 'high';
        } elseif ($totalAnalyzedQuestions >= 10) {
            $profileConfidence = 'moderate';
        } else {
            $profileConfidence = 'limited';
        }

        // Learner profile
        if ($totalAnalyzedQuestions === 0) {
            $learnerType = 'Profile Building';
            $learnerDescription = 'Complete quizzes to help Mindora AI understand your learning performance.';
        } elseif ($totalAnalyzedQuestions < 10) {
            $learnerType = 'Emerging Learner';
            $learnerDescription = 'Your learning profile is still developing. More quiz results are needed for deeper insights.';
        } elseif ($overallAccuracy >= 80) {
            $learnerType = 'High Mastery Learner';
            $learnerDescription = 'You demonstrate strong understanding across the topics you have attempted.';
        } elseif ($overallAccuracy >= 60) {
            $learnerType = 'Developing Learner';
            $learnerDescription = 'You show a developing understanding and can improve through focused revision.';
        } else {
            $learnerType = 'Growth Focused Learner';
            $learnerDescription = 'Your results suggest that strengthening fundamental concepts should be your current priority.';
        }

        // Learning strengths
        $learningStrengths = $topicPerformance
            ->filter(function ($topic) {
                return $topic['accuracy'] >= 80;
            })
            ->sortByDesc('accuracy')
            ->take(3)
            ->values();

        // Learning challenges
        $learningChallenges = $topicPerformance
            ->filter(function ($topic) {
                return $topic['accuracy'] < 80;
            })
            ->sortBy('accuracy')
            ->take(3)
            ->values();

        // Performance consistency
        $scoreValues = $chartAttempts
            ->pluck('percentage')
            ->map(function ($score) {
                return (float) $score;
            })
            ->values();

        $scoreCount = $scoreValues->count();

        $scoreAverage = $scoreCount > 0
            ? $scoreValues->avg()
            : 0;

        $scoreVariance = $scoreCount > 1
            ? $scoreValues->map(function ($score) use ($scoreAverage) {
                return pow($score - $scoreAverage, 2);
            })->avg()
            : null;

        $scoreStandardDeviation = $scoreVariance !== null
            ? round(sqrt($scoreVariance), 2)
            : null;

        if ($scoreCount < 2) {
            $performanceConsistency = 'Insufficient Data';
            $consistencyDescription = 'Complete more quizzes to measure your performance consistency.';
        } elseif ($scoreStandardDeviation <= 10) {
            $performanceConsistency = 'Very Consistent';
            $consistencyDescription = 'Your quiz results show relatively stable performance.';
        } elseif ($scoreStandardDeviation <= 20) {
            $performanceConsistency = 'Moderately Consistent';
            $consistencyDescription = 'Your performance varies moderately between quiz attempts.';
        } else {
            $performanceConsistency = 'Variable Performance';
            $consistencyDescription = 'Your results fluctuate between attempts. Regular revision may help improve stability.';
        }

        // Personalised learning insight
        if ($totalAnalyzedQuestions === 0) {
            $learningInsight = 'Complete your first quiz to begin building your Learning DNA.';
        } elseif ($overallAccuracy >= 80 && $weakTopics === 0 && $developingTopics === 0) {
            $learningInsight = 'Your current results show strong topic mastery. Challenge yourself with new topics and more advanced questions.';
        } elseif ($weakTopics > 0) {
            $learningInsight = 'Your results identify '.$weakTopics.' weak topic(s). Prioritise these areas before moving to more advanced concepts.';
        } elseif ($developingTopics > 0) {
            $learningInsight = 'You have '.$developingTopics.' developing topic(s). Focused practice can help strengthen your understanding.';
        } else {
            $learningInsight = 'Continue practising across different topics to build a more complete learning profile.';
        }

        // Personalised study strategy
        if ($weakTopics > 0) {
            $studyStrategy = 'Start with fundamental concepts in your weak topics. Review your notes, study worked examples and attempt short practice quizzes.';
        } elseif ($developingTopics > 0) {
            $studyStrategy = 'Use targeted revision for developing topics. Summarise key concepts and practise questions before attempting a full quiz.';
        } elseif ($totalAnalyzedQuestions > 0) {
            $studyStrategy = 'Maintain your progress through spaced revision, active recall and more challenging practice questions.';
        } else {
            $studyStrategy = 'Start by reading your notes, generating an AI summary and completing your first quiz.';
        }

        // Complete Learning DNA profile
        $learningDNA = [
            'learner_type' => $learnerType,
            'learner_description' => $learnerDescription,
            'overall_accuracy' => $overallAccuracy,
            'total_questions' => $totalAnalyzedQuestions,
            'total_topics' => $totalAnalyzedTopics,
            'profile_confidence' => $profileConfidence,
            'learning_strengths' => $learningStrengths,
            'learning_challenges' => $learningChallenges,
            'performance_consistency' => $performanceConsistency,
            'consistency_description' => $consistencyDescription,
            'score_standard_deviation' => $scoreStandardDeviation,
            'learning_insight' => $learningInsight,
            'study_strategy' => $studyStrategy,
        ];


        // ==========================================
        // AI EXAM READINESS PREDICTOR
        // ==========================================

        // 1. Overall knowledge accuracy
        $readinessOverallScore = $totalAnalyzedQuestions > 0
            ? $overallAccuracy
            : null;

        // 2. Average topic mastery
        $readinessTopicScore = $totalAnalyzedTopics > 0
            ? round($topicPerformance->avg('accuracy'), 2)
            : null;

        // 3. Performance consistency
        $readinessConsistencyScore = $scoreCount >= 2
            ? round(max(0, 100 - min(100, $scoreStandardDeviation * 2)), 2)
            : null;

        // 4. Recent quiz performance (latest 3 attempts)
        $recentReadinessAttempts = $quizAttempts->take(3);

        $readinessRecentScore = $recentReadinessAttempts->isNotEmpty()
            ? round($recentReadinessAttempts->avg('percentage'), 2)
            : null;

        // Weighted readiness calculation
        $readinessComponents = [
            [
                'name' => 'Overall Accuracy',
                'score' => $readinessOverallScore,
                'weight' => 40,
            ],
            [
                'name' => 'Topic Mastery',
                'score' => $readinessTopicScore,
                'weight' => 30,
            ],
            [
                'name' => 'Performance Consistency',
                'score' => $readinessConsistencyScore,
                'weight' => 20,
            ],
            [
                'name' => 'Recent Quiz Performance',
                'score' => $readinessRecentScore,
                'weight' => 10,
            ],
        ];

        $availableReadinessComponents = collect($readinessComponents)
            ->filter(function ($component) {
                return $component['score'] !== null;
            });

        $availableWeight = $availableReadinessComponents->sum('weight');

        $examReadinessScore = $availableWeight > 0
            ? round(
                $availableReadinessComponents->sum(function ($component) {
                    return $component['score'] * $component['weight'];
                }) / $availableWeight,
                1
            )
            : null;

        // Readiness classification
        if ($examReadinessScore === null) {
            $examReadinessLevel = 'insufficient_data';
            $examReadinessDescription = 'Complete quizzes to generate your exam readiness assessment.';
        } elseif ($examReadinessScore >= 85) {
            $examReadinessLevel = 'excellent';
            $examReadinessDescription = 'You demonstrate strong preparation based on your current learning performance.';
        } elseif ($examReadinessScore >= 70) {
            $examReadinessLevel = 'good';
            $examReadinessDescription = 'You are making good progress, but some areas may still need revision.';
        } elseif ($examReadinessScore >= 50) {
            $examReadinessLevel = 'moderate';
            $examReadinessDescription = 'Your preparation is developing. Focused revision can improve your readiness.';
        } else {
            $examReadinessLevel = 'at_risk';
            $examReadinessDescription = 'Your current results indicate that more focused preparation is recommended before the examination.';
        }

        // Data confidence
        if ($totalAnalyzedQuestions >= 30 && $totalQuizzes >= 5) {
            $examReadinessConfidence = 'high';
        } elseif ($totalAnalyzedQuestions >= 10 && $totalQuizzes >= 2) {
            $examReadinessConfidence = 'moderate';
        } else {
            $examReadinessConfidence = 'limited';
        }

        // Identify topics that may affect exam performance
        $examRiskTopics = $topicPerformance
            ->filter(function ($topic) {
                return $topic['accuracy'] < 80;
            })
            ->sortBy('accuracy')
            ->take(5)
            ->values();

        // Personalised exam action plan
        if ($totalAnalyzedQuestions === 0) {
            $examActionPlan = 'Complete your first AI Quiz so Mindora AI can begin assessing your exam readiness.';
        } elseif ($weakTopics > 0) {
            $examActionPlan = 'Prioritise your '.$weakTopics.' weak topic(s). Review the fundamentals, study worked examples and practise more questions.';
        } elseif ($developingTopics > 0) {
            $examActionPlan = 'Focus on your '.$developingTopics.' developing topic(s). Strengthen your understanding through active recall and targeted practice.';
        } elseif ($examReadinessScore !== null && $examReadinessScore >= 85) {
            $examActionPlan = 'Maintain your strong performance through spaced revision, timed practice and challenging questions.';
        } else {
            $examActionPlan = 'Continue revising your notes, practise quizzes regularly and monitor your performance progress.';
        }

        if ($performanceConsistency === 'Variable Performance') {
            $examActionPlan .= ' Your quiz scores also fluctuate, so try following a consistent daily revision schedule.';
        }

        // Complete Exam Readiness profile
        $examReadiness = [
            'score' => $examReadinessScore,
            'level' => $examReadinessLevel,
            'description' => $examReadinessDescription,
            'confidence' => $examReadinessConfidence,
            'total_questions' => $totalAnalyzedQuestions,
            'total_quizzes' => $totalQuizzes,
            'available_weight' => $availableWeight,
            'components' => $readinessComponents,
            'risk_topics' => $examRiskTopics,
            'action_plan' => $examActionPlan,
        ];


        return view('analytics.index', compact(
            'examReadiness',
            'revisionRecommendations',
            'learningDNA',
            'totalNotes',
            'totalQuizzes',
            'averageScore',
            'bestScore',
            'quizAttempts',
            'chartLabels',
            'chartScores',
            'topicPerformance',
            'weakTopics',
            'developingTopics',
            'masteredTopics',
            'totalAnalyzedTopics',
            'totalCorrectAnswers',
            'totalIncorrectAnswers',
            'repeatedErrorTopics',
            'highPriorityTopics',
            'mediumPriorityTopics'
        ));
    }
}
