<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Ajoutez cette ligne
use App\Models\Quiz;
use App\Models\Result;

class StudentController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if (!$user->module || !$user->group) {
            $allQuizzes = collect();
        } else {
            $quizQuery = Quiz::with([
                'professor',
                'results' => fn ($query) => $query->where('user_id', $user->id),
            ])
                ->where('module', $user->module)
                ->where('group', $user->group)
                ->latest();

            $allQuizzes = $quizQuery->get();
        }
        $quizIds = $allQuizzes->pluck('id')->all();
        $results = empty($quizIds)
            ? collect()
            : Result::where('user_id', $user->id)->whereIn('quiz_id', $quizIds)->get()->keyBy('quiz_id');

        $completedQuizIds = $results->keys()->all();
        $availableQuizzes = $allQuizzes->whereNotIn('id', $completedQuizIds);
        $completedQuizzes = $allQuizzes->whereIn('id', $completedQuizIds);

        $averageScore = $results->count() > 0 ? round($results->avg('score'), 1) : 0;

        return view('student.dashboard', [
            'availableQuizzes' => $availableQuizzes,
            'completedQuizzes' => $completedQuizzes,
            'availableQuizzesCount' => $availableQuizzes->count(),
            'completedQuizzesCount' => $completedQuizzes->count(),
            'averageScore' => $averageScore,
            'moduleLabel' => $user->module,
            'groupLabel' => $user->group,
        ]);
    }

    public function takeQuiz(Quiz $quiz)
    {
        $user = Auth::user();

        if (!$user->module || !$user->group ||
            $quiz->module !== $user->module ||
            $quiz->group !== $user->group) {
            abort(403);
        }

        $quiz->load('questions.answers');

        return view('student.take_quiz', compact('quiz'));
    }

    public function submitQuiz(Request $request, Quiz $quiz)
    {
        $user = Auth::user();

        if (!$user->module || !$user->group ||
            $quiz->module !== $user->module ||
            $quiz->group !== $user->group) {
            abort(403);
        }

        $quiz->load('questions.answers');

        $answers = $request->input('answers', []);
        $correctCount = 0;
        $totalQuestions = $quiz->questions->count();
        $details = [];

        foreach ($quiz->questions as $question) {
            $selectedAnswerId = $answers[$question->id] ?? null;
            $selectedAnswer = $selectedAnswerId ? $question->answers->firstWhere('id', (int) $selectedAnswerId) : null;
            $correctAnswer = $question->answers->firstWhere('is_correct', true);

            if ($selectedAnswer && $correctAnswer && $selectedAnswer->id === $correctAnswer->id) {
                $correctCount++;
            }

            $details[] = [
                'question' => $question,
                'selected' => $selectedAnswer,
                'correct' => $correctAnswer,
            ];
        }

        $scorePercent = $totalQuestions > 0 ? round(($correctCount / $totalQuestions) * 100) : 0;

        Result::updateOrCreate(
            [
                'user_id' => $user->id,
                'quiz_id' => $quiz->id,
            ],
            ['score' => $scorePercent]
        );

        return view('student.result', [
            'quiz' => $quiz,
            'score' => $scorePercent,
            'correctCount' => $correctCount,
            'totalQuestions' => $totalQuestions,
            'details' => $details,
        ]);
    }
}
