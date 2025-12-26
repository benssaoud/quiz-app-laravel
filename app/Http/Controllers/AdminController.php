<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Quiz;

class AdminController extends Controller
{
    public function index()
    {
        $studentsCount = User::where('role', 'student')->count();
        $professorsCount = User::where('role', 'professor')->count();
        $quizzesCount = Quiz::count();
        $latestQuizzes = Quiz::with('professor')->latest()->take(8)->get();

        return view('admin.dashboard', compact(
            'studentsCount',
            'professorsCount',
            'quizzesCount',
            'latestQuizzes'
        ));
    }
}
