<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Round;
use App\Models\RoundScore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class RoundController extends Controller
{
    public function index(Request $request)
    {
        $rounds = Round::query()
            ->where('user_id', $request->user()->id)
            ->with('course:id,name')
            ->orderByDesc('started_at')
            ->get();

        return Inertia::render('Rounds/Index', [
            'rounds' => $rounds,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
        ]);

        $round = DB::transaction(function () use ($data, $request) {
            $course = Course::with(['holes' => fn ($query) => $query->orderBy('number')])
                ->findOrFail($data['course_id']);

            $round = Round::create([
                'user_id' => $request->user()->id,
                'course_id' => $course->id,
                'total_par' => $course->holes->sum('par'),
                'total_strokes' => 0,
                'status' => 'in_progress',
            ]);

            $scores = $course->holes->map(fn ($hole) => [
                'hole_id' => $hole->id,
                'strokes' => null,
            ]);

            $round->scores()->createMany($scores->all());

            return $round;
        });

        return redirect()->route('rounds.edit', $round);
    }

    public function edit(Round $round, Request $request)
    {
        $this->ensureOwner($round, $request);

        $round->load([
            'course',
            'scores.hole' => fn ($query) => $query->orderBy('number'),
        ]);

        $scores = $round->scores->sortBy('hole.number')->values();

        return Inertia::render('Rounds/Edit', [
            'round' => $round,
            'course' => $round->course,
            'scores' => $scores,
        ]);
    }

    public function update(Round $round, Request $request)
    {
        $this->ensureOwner($round, $request);

        $payload = $request->all();
        $payload['scores'] = collect($payload['scores'] ?? [])->map(function ($score) {
            if (array_key_exists('strokes', $score) && $score['strokes'] === '') {
                $score['strokes'] = null;
            }
            return $score;
        })->all();
        $request->merge($payload);

        $data = $request->validate([
            'scores' => ['required', 'array'],
            'scores.*.id' => ['required', 'exists:round_scores,id'],
            'scores.*.strokes' => ['nullable', 'integer', 'min:1', 'max:20'],
            'complete' => ['nullable', 'boolean'],
        ]);

        $round = DB::transaction(function () use ($data, $round) {
            foreach ($data['scores'] as $scoreData) {
                RoundScore::whereKey($scoreData['id'])
                    ->where('round_id', $round->id)
                    ->update([
                        'strokes' => $scoreData['strokes'] ?? null,
                    ]);
            }

            $round->load(['scores', 'course.holes']);

            $totalStrokes = $round->scores->sum(fn ($score) => $score->strokes ?? 0);
            $totalPar = $round->course->holes->sum('par');

            $isComplete = ($data['complete'] ?? false)
                || $round->scores->every(fn ($score) => $score->strokes !== null);

            $round->update([
                'total_strokes' => $totalStrokes,
                'total_par' => $totalPar,
                'status' => $isComplete ? 'completed' : 'in_progress',
                'completed_at' => $isComplete ? now() : null,
            ]);

            return $round;
        });

        return redirect()->route('rounds.show', $round);
    }

    public function show(Round $round, Request $request)
    {
        $this->ensureOwner($round, $request);

        $round->load([
            'course',
            'scores.hole' => fn ($query) => $query->orderBy('number'),
        ]);

        return Inertia::render('Rounds/Show', [
            'round' => $round,
        ]);
    }

    private function ensureOwner(Round $round, Request $request): void
    {
        if ($round->user_id !== $request->user()->id) {
            abort(403);
        }
    }
}
