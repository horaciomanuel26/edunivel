<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $cursos = Course::query()
            ->active()
            ->withCount('lessons')
            ->orderBy('id')
            ->take(10)
            ->get();

        return view('home', compact('cursos'));
    }
}
