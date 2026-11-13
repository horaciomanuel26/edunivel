<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $courses = Course::query()
            ->active()
            ->withCount('lessons')
            ->orderBy('id')
            ->take(3)
            ->get();

        return view('home', compact('courses'));
    }
}
