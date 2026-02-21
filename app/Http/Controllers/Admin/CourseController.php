<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::query()
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'location',
                'holes_count',
                'par_total',
                'is_active',
            ]);

        return Inertia::render('Admin/Courses/Index', [
            'courses' => $courses,
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Courses/Form', [
            'course' => null,
            'holes' => $this->defaultHoles(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateCourse($request);

        DB::transaction(function () use ($data, $request) {
            $holes = $this->normalizeHoles($data['holes']);
            $course = Course::create([
                'name' => $data['name'],
                'location' => $data['location'] ?? null,
                'description' => $data['description'] ?? null,
                'holes_count' => count($holes),
                'par_total' => collect($holes)->sum('par'),
                'is_active' => $data['is_active'],
                'created_by' => $request->user()->id,
            ]);

            $course->holes()->createMany($holes);
        });

        return redirect()->route('admin.courses.index');
    }

    public function edit(Course $course)
    {
        $course->load(['holes' => fn ($query) => $query->orderBy('number')]);

        return Inertia::render('Admin/Courses/Form', [
            'course' => $course,
            'holes' => $course->holes,
        ]);
    }

    public function update(Request $request, Course $course)
    {
        $data = $this->validateCourse($request);

        DB::transaction(function () use ($data, $course) {
            $holes = $this->normalizeHoles($data['holes']);
            $course->update([
                'name' => $data['name'],
                'location' => $data['location'] ?? null,
                'description' => $data['description'] ?? null,
                'holes_count' => count($holes),
                'par_total' => collect($holes)->sum('par'),
                'is_active' => $data['is_active'],
            ]);

            $course->holes()->delete();
            $course->holes()->createMany($holes);
        });

        return redirect()->route('admin.courses.index');
    }

    public function destroy(Course $course)
    {
        $course->delete();

        return redirect()->route('admin.courses.index');
    }

    private function validateCourse(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
            'holes' => ['required', 'array', 'min:1'],
            'holes.*.number' => ['required', 'integer', 'min:1'],
            'holes.*.par' => ['required', 'integer', 'min:1', 'max:10'],
            'holes.*.distance_meters' => ['nullable', 'integer', 'min:1'],
            'holes.*.label' => ['nullable', 'string', 'max:255'],
        ]);
    }

    private function normalizeHoles(array $holes): array
    {
        $sorted = collect($holes)
            ->map(fn ($hole) => [
                'number' => (int) $hole['number'],
                'par' => (int) $hole['par'],
                'distance_meters' => $hole['distance_meters'] !== null && $hole['distance_meters'] !== ''
                    ? (int) $hole['distance_meters']
                    : null,
                'label' => $hole['label'] ?? null,
            ])
            ->sortBy('number')
            ->values();

        return $sorted->all();
    }

    private function defaultHoles(): array
    {
        return collect(range(1, 9))->map(fn ($number) => [
            'number' => $number,
            'par' => 3,
            'distance_meters' => null,
            'label' => null,
        ])->all();
    }
}
