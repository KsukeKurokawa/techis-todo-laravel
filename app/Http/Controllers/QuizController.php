<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quiz;

class QuizController extends Controller
{
    public function show()
    {
        $quizzes = \App\Models\Quiz::get();
        return view('question.quiz3', compact('quizzes'));
    }
}