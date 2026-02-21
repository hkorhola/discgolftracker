<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Inertia\Inertia;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'location',
                'holes_count',
                'par_total',
            ]);

        return Inertia::render('Courses/Index', [
            'courses' => $courses,
        ]);
    }

    public function show(Course $course)
    {
        $course->load([
            'holes' => fn ($query) => $query->orderBy('number'),
        ]);

        return Inertia::render('Courses/Show', [
            'course' => $course,
        ]);
    }
}
