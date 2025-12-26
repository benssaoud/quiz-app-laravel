<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Ajoutez cette ligne
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Models\Quiz;
use App\Models\Question;
use App\Models\Answer;
use App\Models\Result;

class QuizController extends Controller
{
    public function index()
    {
        $quizzes = Quiz::withCount(['questions', 'results'])
            ->where('professor_id', Auth::id())
            ->latest()
            ->get();

        $quizIds = $quizzes->pluck('id')->all();
        $totalResults = $quizzes->sum('results_count');
        $averageScore = $totalResults > 0
            ? round(Result::whereIn('quiz_id', $quizIds)->avg('score'), 1)
            : 0;

        return view('professor.dashboard', [
            'quizzes' => $quizzes,
            'totalQuizzes' => $quizzes->count(),
            'totalResults' => $totalResults,
            'averageScore' => $averageScore,
        ]);
    }

    public function create()
    {
        return view('professor.create_quiz');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'duration' => 'required|integer|min:1|max:240',
            'module' => 'required|string|max:255',
            'group' => 'required|string|max:255',
            'questions' => 'required|array|min:1',
            'questions.*.text' => 'required|string|max:2000',
            'questions.*.answers' => 'required|array|min:3|max:4',
            'questions.*.answers.*.text' => 'required|string|max:1000',
            'questions.*.correct' => 'required|integer|min:0|max:3',
        ]);

        $this->ensureCorrectIndexes($data['questions']);

        DB::transaction(function () use ($data) {
            $quiz = Quiz::create([
                'title' => $data['title'],
                'duration' => $data['duration'],
                'module' => $data['module'],
                'group' => $data['group'],
                'professor_id' => Auth::id(),
            ]);

            foreach ($data['questions'] as $qIndex => $q) {
                $question = Question::create([
                    'question' => $q['text'],
                    'quiz_id' => $quiz->id,
                ]);

                foreach ($q['answers'] as $aIndex => $a) {
                    Answer::create([
                        'answer' => $a['text'],
                        'is_correct' => (int) $q['correct'] === (int) $aIndex,
                        'question_id' => $question->id,
                    ]);
                }
            }
        });

        return redirect()->route('professor.dashboard')->with('success', 'Quiz créé avec succès.');
    }

    public function edit(Quiz $quiz)
    {
        $this->authorizeProfessor($quiz);

        $quiz->load('questions.answers');

        return view('professor.edit_quiz', compact('quiz'));
    }

    public function update(Request $request, Quiz $quiz)
    {
        $this->authorizeProfessor($quiz);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'duration' => 'required|integer|min:1|max:240',
            'module' => 'required|string|max:255',
            'group' => 'required|string|max:255',
            'questions' => 'required|array|min:1',
            'questions.*.text' => 'required|string|max:2000',
            'questions.*.answers' => 'required|array|min:3|max:4',
            'questions.*.answers.*.text' => 'required|string|max:1000',
            'questions.*.correct' => 'required|integer|min:0|max:3',
        ]);

        $this->ensureCorrectIndexes($data['questions']);

        DB::transaction(function () use ($data, $quiz) {
            $quiz->update([
                'title' => $data['title'],
                'duration' => $data['duration'],
                'module' => $data['module'],
                'group' => $data['group'],
            ]);

            $quiz->questions()->delete();

            foreach ($data['questions'] as $qIndex => $q) {
                $question = Question::create([
                    'question' => $q['text'],
                    'quiz_id' => $quiz->id,
                ]);

                foreach ($q['answers'] as $aIndex => $a) {
                    Answer::create([
                        'answer' => $a['text'],
                        'is_correct' => (int) $q['correct'] === (int) $aIndex,
                        'question_id' => $question->id,
                    ]);
                }
            }
        });

        return redirect()->route('professor.dashboard')->with('success', 'Quiz mis à jour.');
    }

    public function destroy(Quiz $quiz)
    {
        $this->authorizeProfessor($quiz);

        $quiz->delete();

        return redirect()->route('professor.dashboard')->with('success', 'Quiz supprimé.');
    }

    public function results(Quiz $quiz)
    {
        $this->authorizeProfessor($quiz);

        $results = $quiz->results()->with('user')->latest()->get();
        $averageScore = $results->count() > 0 ? round($results->avg('score'), 1) : 0;

        return view('professor.results', [
            'quiz' => $quiz,
            'results' => $results,
            'averageScore' => $averageScore,
        ]);
    }

    private function authorizeProfessor(Quiz $quiz): void
    {
        if ($quiz->professor_id !== Auth::id()) {
            abort(403);
        }
    }

    private function ensureCorrectIndexes(array $questions): void
    {
        foreach ($questions as $index => $question) {
            if (!array_key_exists($question['correct'], $question['answers'])) {
                throw ValidationException::withMessages([
                    "questions.$index.correct" => 'Veuillez choisir une bonne reponse valide.',
                ]);
            }
        }
    }
}
