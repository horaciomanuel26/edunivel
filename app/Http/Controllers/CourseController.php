<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));
        $category = (string) $request->query('category', 'Todos');

        $courses = Course::query()
            ->active()
            ->withCount('lessons')
            ->when($q !== '', function ($query) use ($q) {
                $term = '%'.str_replace(['%', '_'], ['\%', '\_'], $q).'%';
                $query->where(function ($where) use ($term) {
                    $where->where('title', 'like', $term)
                        ->orWhere('category', 'like', $term)
                        ->orWhere('instructor', 'like', $term);
                });
            })
            ->when($category !== '' && $category !== 'Todos', fn ($query) => $query->where('category', $category))
            ->orderBy('id')
            ->paginate(9)
            ->withQueryString();

        $categories = Course::query()->active()->distinct()->orderBy('category')->pluck('category');

        return view('courses.index', compact('courses', 'categories', 'q', 'category'));
    }

    public function show(Course $course): View
    {
        abort_unless($course->active, 404);

        $course->load(['lessons']);

        $enrollment = null;
        $percent = 0;

        if (auth()->check()) {
            $enrollment = Enrollment::query()
                ->where('user_id', auth()->id())
                ->where('course_id', $course->id)
                ->first();

            $percent = $enrollment?->progressPercent() ?? 0;
        }

        $related = Course::query()
            ->active()
            ->where('id', '!=', $course->id)
            ->withCount('lessons')
            ->take(2)
            ->get();

        return view('courses.show', compact('course', 'enrollment', 'percent', 'related'));
    }
}
