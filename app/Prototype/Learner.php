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

    /** Who bought it. These details are printed on videos, ebooks and files. */
    public function buyer(): array
    {
        return ['name' => $this->name(), ...$this->file()['buyer']];
    }

    /**
     * Live classes the student may join and recordings they may watch, from courses, master classes and webinars.
     * Key "type.slug", used in the join and recording addresses.
     */
    public function sessions(): Collection
    {
        $at = fn (int $days, string $time) => \Carbon\CarbonImmutable::parse(today()->addDays($days)->format('Y-m-d').' '.$time, 'Asia/Dhaka');
        $linked = fn (array $item) => ($item['meeting_url'] ?? null) || ($item['recording_url'] ?? null);
        $courses = $this->enrolments()->reject(fn ($e) => $e['certificate'])->pluck('course')->filter(fn ($c) => ($c['live_time'] ?? null) || $linked($c))
            ->map(fn ($c) => [...$c, 'type' => 'course', 'in' => $c['live_in'] ?? 0, 'date' => ($c['live_time'] ?? null) ? $at($c['live_in'] ?? 0, $c['live_time']) : null, 'minutes' => 90]);
        $classes = $this->content->masterClasses()->only($this->file()['classes'])->map(fn ($c) => [...$c, 'type' => 'class', 'minutes' => $c['hours'] * 60, 'url' => lroute('master-classes.show', $c['slug'])]);
        $events = $this->content->events()->only($this->file()['events'])->map(fn ($e) => [...$e, 'type' => 'event', 'online' => $e['type'] === 'online', 'url' => lroute('events.show', $e['slug'])]);

        $extra = fn (string $type, Collection $items) => $items->filter($linked)->map(fn ($i) => [...$i, 'type' => $type, 'in' => 0, 'date' => null]);

        return $courses->concat($classes)->concat($events->map(fn ($e) => [...$e, 'type' => 'event']))
            ->concat($extra('ebook', $this->content->ebooks()->only(array_keys($this->file()['ebooks']))))
            ->concat($extra('resource', $this->content->resources()->only($this->file()['resources'])))
            ->map(fn ($s) => ['meeting_url' => null, 'recording_url' => null, 'recording' => false, ...$s])->keyBy(fn ($s) => $s['type'].'.'.$s['slug']);
    }

    public function notices(): Collection
    {
        $read = session('learner.read', []);

        return $this->content->studentNotices($this->enrolments()->keys()->all())->map(fn ($n) => [...$n, 'new' => ! in_array($n['id'], $read, true)]);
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
            foreach ($module['lessons'] as $lesson) {
                $n++;
                $list[$n] = ['n' => $n, 'title' => $lesson[0], 'module' => $m, 'module_title' => $module['title'], 'minutes' => 6 + $n * 7 % 11, 'video' => $lesson[2] ?? null, 'meet' => $lesson[3] ?? null, 'at' => $lesson[4] ?? null];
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
