<?php

namespace App\Prototype;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * What the admin changes while clicking around. Kept in the session only.
 * Content reads public files through overlay(), so an edit shows on the site at once.
 * In production, delete this class and let each section save to its own model.
 */
class AdminStore
{
    /** Sections whose rows are files the public site also reads. */
    public const PUBLIC = ['notices', 'student-notices', 'campaigns', 'courses', 'master-classes', 'events', 'ebooks', 'resources', 'team', 'stories', 'blog', 'certificates'];

    /** Applies this session's changes to the rows of one section. */
    public static function overlay(string $section, array $rows): array
    {
        $edits = session("admin.$section", []);
        foreach ($edits['changed'] ?? [] as $id => $data) {
            if (isset($rows[$id])) {
                $rows[$id] = array_replace($rows[$id], $data);
            }
        }

        return array_diff_key(($edits['added'] ?? []) + $rows, array_flip($edits['deleted'] ?? []));
    }

    /** @return Collection<string, array> Raw rows (all languages) keyed by id. */
    public function rows(string $section): Collection
    {
        return collect(self::overlay($section, $this->seed($section)))->map(fn ($row, $id) => [...$row, 'id' => (string) $id]);
    }

    public function find(string $section, string $id): ?array
    {
        return $this->rows($section)->get($id);
    }

    public function save(string $section, string $id, array $data): void
    {
        if (isset(session("admin.$section.added", [])[$id])) {
            $added = session("admin.$section.added");
            $added[$id] = array_replace($added[$id], $data);
            session(["admin.$section.added" => $added]);
        } else {
            $changed = session("admin.$section.changed", []);
            $changed[$id] = array_replace($changed[$id] ?? [], $data);
            session(["admin.$section.changed" => $changed]);
        }
    }

    /** New rows start from the first sample row, so every key a page needs is there. */
    public function create(string $section, array $data, ?string $id = null): string
    {
        $rows = $this->seed($section);
        $title = $data['title']['en'] ?? $data['name']['en'] ?? $data['question']['en'] ?? 'item';
        $id ??= $section === 'notices' ? (string) ($this->rows($section)->keys()->map(fn ($k) => (int) $k)->max() + 1) : (Str::slug($title) ?: 'item');
        while ($this->rows($section)->has($id)) {
            $id .= '-2';
        }
        $row = [...(array_values($rows)[0] ?? []), ...$data, 'added' => true];
        session(["admin.$section.added" => [$id => $section === 'notices' ? [...$row, 'id' => (int) $id] : $row] + session("admin.$section.added", [])]);

        return $id;
    }

    public function delete(string $section, string $id): void
    {
        $added = session("admin.$section.added", []);
        unset($added[$id]);
        session(["admin.$section.added" => $added, "admin.$section.deleted" => [...session("admin.$section.deleted", []), $id]]);
    }

    /** The unchanged rows of a section. */
    private function seed(string $section): array
    {
        $prices = require resource_path('prototype/prices.php');
        if ($section === 'courses') {
            return collect(require resource_path('prototype/courses.php'))->map(fn ($c, $slug) => [
                ...$c, 'taught' => $c['taught'] ?? 'bn', 'price' => $prices['courses'][$slug], 'status' => 'published',
                'title' => self::fromLang("courses.$slug.title"), 'summary' => self::fromLang("courses.$slug.summary"),
            ])->all();
        }
        if ($section === 'notices') {
            return collect(require resource_path('prototype/notices.php'))->keyBy('id')->all();
        }
        if ($section === 'campaigns') {
            return collect(require resource_path('prototype/campaigns.php'))->map(fn ($c) => [
                'title' => self::fromLang('home.campaign.title'), 'enabled' => true, ...$c,
                'price_6m' => $prices['all-access']['6m'], 'price_1y' => $prices['all-access']['1y'], 'price_2y' => $prices['all-access']['2y'],
            ])->all();
        }
        if (in_array($section, self::PUBLIC, true)) {
            return collect(require resource_path("prototype/$section.php"))
                ->when($section === 'stories', fn ($c) => $c->map(fn ($s) => ['quote' => self::fromLang("home.stories.items.{$s['item']}.quote"), ...$s]))
                ->map(fn ($row, $slug) => ['status' => 'published', ...(isset($prices[$section][$slug]) ? ['price' => $prices[$section][$slug]] : []), ...$row])->all();
        }

        return match ($section) {
            'bundles' => collect($prices['ebook-bundle'])->map(fn ($p, $plan) => ['title' => self::fromLang("catalog.ebooks.plan.$plan"), 'price' => $p])->all(),
            'simulators' => collect($prices['simulators'])->flatMap(fn ($plans, $system) => collect($plans)->mapWithKeys(fn ($p, $plan) => ["$system-$plan" => ['system' => ucfirst($system), 'title' => self::fromLang("catalog.sims.plan.$plan"), 'price' => $p]]))->all(),
            'services' => collect(require resource_path('prototype/services.php'))->mapWithKeys(fn ($s) => [$s => ['title' => self::fromLang("home.services.items.$s.title"), 'summary' => self::fromLang("home.services.items.$s.body"), 'status' => 'published']])->all(),
            'faq' => collect(require resource_path('prototype/faq.php'))->flatMap(fn ($g) => collect($g['items'])->mapWithKeys(fn ($i, $n) => [$g['id'].'-'.($n + 1) => ['question' => $i[0], 'answer' => $i[1], 'group' => $g['id']]]))->all(),
            'reviews' => $this->ownWork() + $this->file('reviews'),
            default => $this->file($section),
        };
    }

    public function file(string $key): array
    {
        return (require resource_path('prototype/admin.php'))[$key];
    }

    /** Work handed in by the sample student, so a decision here shows in the student area. */
    private function ownWork(): array
    {
        return app(Learner::class)->enrolments('student')->flatMap(fn ($e) => $e['work'])->where('status', '!=', 'todo')->mapWithKeys(fn ($w) => [$w['id'] => [
            'name' => self::fromLang('ui.account.sample'), 'course' => $w['course']['slug'], 'assignment' => $w['title'], 'days' => 1, 'status' => $w['status'], 'feedback' => $w['feedback'], 'own' => true,
        ]])->all();
    }

    /** One text in every language, taken from the lang files. */
    public static function fromLang(string $key): array
    {
        return collect(array_keys(config('academy.locales')))->mapWithKeys(fn ($l) => [$l => __($key, [], $l)])->all();
    }

    /** Full curriculum with all languages, for the builder. */
    public function modules(string $slug): array
    {
        if ($saved = session("admin.modules.$slug")) {
            return $saved;
        }
        $raw = (require resource_path('prototype/course-details.php'))[$slug]['modules'] ?? null;
        if ($raw) {
            return array_map(fn ($m, $n) => [
                'title' => $m[0], 'assignment' => $m[2],
                'lessons' => array_map(fn ($t, $i) => ['title' => $t, 'free' => $n === 0 && $i < 2], $m[1], array_keys($m[1])),
            ], $raw, array_keys($raw));
        }
        if (! trans()->has("course-$slug.modules")) {
            return [];
        }
        $all = collect(array_keys(config('academy.locales')))->mapWithKeys(fn ($l) => [$l => trans("course-$slug.modules", [], $l)]);

        return array_map(fn ($m) => [
            'title' => $all->map(fn ($x) => $x[$m]['title'])->all(),
            'assignment' => $all['en'][$m]['assignment'] ? $all->map(fn ($x) => $x[$m]['assignment'])->all() : null,
            'lessons' => array_map(fn ($i) => ['title' => $all->map(fn ($x) => $x[$m]['lessons'][$i][0])->all(), 'free' => $all['en'][$m]['lessons'][$i][1]], array_keys($all['en'][$m]['lessons'])),
        ], array_keys($all['en']));
    }
}
