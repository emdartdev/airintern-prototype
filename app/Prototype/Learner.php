<?php

namespace App\Prototype;

use Illuminate\Support\Collection;

/**
 * The signed-in student: courses, progress, assignments and certificates.
 * Changes made while clicking around are kept in the session under "learner".
 */
class Learner
{
    public const PASS = 95; // percent of videos needed for a certificate

    public function __construct(private Content $content, private State $state) {}

    public function data(string $key): mixed
    {
        return $this->file()[$key];
    }

    private function file(): array
    {
        return require resource_path('prototype/student.php');
    }

    public function name(): string
    {
        return __('ui.account.sample');
    }

    /** @return Collection<string, array> */
    public function enrolments(?string $role = null): Collection
    {
        return collect($this->file()['enrolments'][$role ?? $this->state->role()] ?? [])->map(function (array $row, string $slug) {
            $lessons = $this->lessons($slug);
            $extra = session("learner.watched.$slug", []);
            $watched = $lessons->keys()->filter(fn ($i) => $i <= $row['watched'] || in_array($i, $extra, true));
            $work = $this->assignmentsFor($slug, $row);
            $percent = (int) floor($watched->count() / $lessons->count() * 100);
            $needed = (int) ceil($lessons->count() * self::PASS / 100);

            return [
                'slug' => $slug,
                'course' => $this->content->course($slug),
                'lessons' => $lessons,
                'watched' => $watched->values()->all(),
                'total' => $lessons->count(),
                'percent' => $percent,
                'next' => $lessons->first(fn ($l) => ! $watched->contains($l['n'])) ?? $lessons->last(),
                'work' => $work,
                'lessons_left' => max(0, $needed - $watched->count()),
                'submitted' => $work->where('status', '!=', 'todo')->count(),
                'approved' => $work->where('status', 'approved')->count(),
                'certificate' => $row['certificate'] ?? null,
            ];
        });
    }

    public function enrolment(string $slug): ?array
    {
        return $this->enrolments()->get($slug);
    }

    public function hasCompleted(): bool
    {
        return $this->enrolments()->contains(fn ($e) => $e['certificate']);
    }

    /** All lessons of a course in one numbered list, starting at 1. */
    private function lessons(string $slug): Collection
    {
        $n = 0;
        $list = [];
        foreach ($this->content->courseDetail($slug)['modules'] as $m => $module) {
            foreach ($module['lessons'] as [$title]) {
                $n++;
                $list[$n] = ['n' => $n, 'title' => $title, 'module' => $m, 'module_title' => $module['title'], 'minutes' => 6 + $n * 7 % 11];
            }
        }

        return collect($list);
    }

    private function assignmentsFor(string $slug, array $row): Collection
    {
        $i = -1;

        return collect($this->content->courseDetail($slug)['modules'])->filter(fn ($m) => $m['assignment'])->map(function ($module, $m) use (&$i, $slug, $row) {
            $i++;
            $id = "$slug-".($i + 1);

            return [
                'id' => $id,
                'title' => $module['assignment'],
                'module' => $m,
                'course' => $this->content->course($slug),
                'status' => session("learner.work.$id.status", $row['work'][$i] ?? 'todo'),
                'feedback' => session("learner.work.$id.feedback"),
                'due' => $row['due'][$i] ?? null,
            ];
        })->values();
    }

    /** @return Collection<int, array> */
    public function assignments(): Collection
    {
        return $this->enrolments()->flatMap(fn ($e) => $e['work'])->values();
    }

    public function setAssignment(string $id, string $status, ?string $feedback = null): void
    {
        session(["learner.work.$id" => ['status' => $status, 'feedback' => $feedback]]);
    }

    public function markWatched(string $slug, int $lesson): void
    {
        session(["learner.watched.$slug" => array_values(array_unique([...session("learner.watched.$slug", []), $lesson]))]);
    }
}
