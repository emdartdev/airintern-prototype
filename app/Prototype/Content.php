<?php

namespace App\Prototype;

use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/**
 * The only door to sample content. Files live in resources/prototype and hold
 * structure (codes, prices, dates); words live in lang/. To go live, replace
 * the body of each method with an Eloquent query that returns the same keys.
 */
class Content
{
    /** @var array<string, array> */
    private array $files = [];

    private function file(string $name): array
    {
        $rows = $this->files[$name] ??= require resource_path("prototype/$name.php");
        if ($name === 'notices') {
            $rows = collect($rows)->keyBy('id')->all();
        }

        return in_array($name, AdminStore::PUBLIC, true) ? AdminStore::overlay($name, $rows) : $rows;
    }

    /** Drafts stay out of public lists. */
    private function published(Collection $items): Collection
    {
        return $items->reject(fn ($item) => ($item['status'] ?? null) === 'draft');
    }

    /** Picks the current language from every t4() text inside a value. English is the fallback. */
    public static function localize(mixed $value): mixed
    {
        if (! is_array($value)) {
            return $value;
        }

        return isset($value['en']) && is_string($value['en'])
            ? $value[app()->getLocale()] ?? $value['en']
            : array_map(self::localize(...), $value);
    }

    /** A sample file as a list of localised items, each with its slug and price. */
    private function items(string $file): Collection
    {
        $prices = $this->file('prices')[$file] ?? [];

        return $this->published(collect($this->file($file))->map(fn (array $item, string $slug) => [
            'price' => $prices[$slug] ?? null, ...self::localize($item), 'slug' => $slug, ...$this->media($file, $slug, $item),
        ]));
    }

    /** Thumbnail and demo video. Both have a sample until the admin adds the real one. */
    private function media(string $section, string $slug, array $item): array
    {
        [$art, $tone, $sample] = $this->file('art')[$section][$slug] ?? ['ticket', 'sign', false];

        return [
            'thumb' => ['image' => $item['image'] ?? null, 'art' => $art, 'tone' => $tone, 'code' => $item['code'] ?? null],
            'demo' => ($item['demo_url'] ?? null) || $sample ? ['embed' => embed($item['demo_url'] ?? null), 'poster' => $item['demo_image'] ?? null] : null,
        ];
    }

    /** Notices for signed-in students: for everyone, or for a course they have. Newest first. */
    public function studentNotices(array $courses): Collection
    {
        return collect($this->file('student-notices'))
            ->filter(fn ($n) => $n['enabled'] && $n['in'] <= 0 && (! $n['course'] || in_array($n['course'], $courses, true)))
            ->map(fn ($n, $id) => [...self::localize($n), 'id' => (string) $id, 'date' => today()->addDays($n['in']), 'course' => $n['course'] ? $this->course($n['course']) : null])
            ->sortByDesc('date');
    }

    /** @return Collection<string, array> */
    public function courses(): Collection
    {
        $prices = $this->file('prices')['courses'];

        return collect($this->file('courses'))->reject(fn ($c) => isset($c['added']))->map(fn (array $course, string $slug) => [
            ...$course,
            'slug' => $slug,
            'price' => $course['price'] ?? $prices[$slug] ?? 0,
            'taught' => $course['taught'] ?? 'bn',
            'lessons' => $this->lessonCount($slug) ?? $course['lessons'],
            'title' => isset($course['title']) ? self::localize($course['title']) : __("courses.$slug.title"),
            'summary' => isset($course['summary']) ? self::localize($course['summary']) : __("courses.$slug.summary"),
            ...$this->media('courses', $slug, $course),
            'url' => lroute($course['category'] === 'track' ? 'tracks.show' : 'courses.show', $slug),
        ]);
    }

    public function course(string $slug): ?array
    {
        return $this->courses()->get($slug);
    }

    private function lessonCount(string $slug): ?int
    {
        if ($saved = session("admin.modules.$slug")) {
            return array_sum(array_map(fn ($m) => count($m['lessons']), $saved));
        }
        $modules = $this->file('course-details')[$slug]['modules'] ?? null;

        return $modules ? array_sum(array_map(fn ($m) => count($m[1]), $modules)) : null;
    }

    /** Full page content for one course, with the curriculum the admin may have edited. */
    public function courseDetail(string $slug): ?array
    {
        $detail = $this->detail($slug);
        if ($detail && $saved = session("admin.modules.$slug")) {
            $detail['modules'] = array_map(fn ($m) => [
                'title' => $m['title'], 'assignment' => $m['assignment'], 'lessons' => array_map(fn ($l) => [$l['title'], $l['free'], $l['video'] ?? null, $l['meet'] ?? null, $l['at'] ?? null], $m['lessons']),
            ], self::localize($saved));
        }

        return $detail;
    }

    private function detail(string $slug): ?array
    {
        if (trans()->has("course-$slug.outcome")) {
            $detail = trans("course-$slug");
            $detail['command']['text'] = '115JANDACDXB';

            return [...$detail, 'english' => false];
        }
        if (! $raw = $this->file('course-details')[$slug] ?? null) {
            return null;
        }

        $detail = self::localize($raw);
        $requirements = trans('course-sabre-master-class.requirements');
        $faq = $this->faq();

        return [
            ...$detail,
            'english' => in_array(app()->getLocale(), ['ar', 'zh'], true),
            'jobs' => array_map(fn ($job) => __("home.jobs.$job"), $detail['jobs']),
            'command' => $detail['command'] ? ['text' => $detail['command'], 'title' => __('home.simulators.task'), 'body' => null] : null,
            'modules' => array_map(fn ($m, $n) => [
                'title' => $m[0],
                'lessons' => array_map(fn ($title, $i) => [$title, $n === 0 && $i < 2], $m[1], array_keys($m[1])),
                'assignment' => $m[2],
            ], $detail['modules'], array_keys($detail['modules'])),
            'requirements' => $detail['command'] ? $requirements : [$requirements[0], $requirements[2]],
            'reviews' => [
                ['text' => __('catalog.review.0'), 'name' => __('home.stories.items.0.name')],
                ['text' => __('catalog.review.1'), 'name' => __('home.stories.items.1.name')],
            ],
            'faq' => [$faq[0]['items'][1], $faq[0]['items'][2], $faq[1]['items'][1], $faq[2]['items'][0]],
        ];
    }

    /** The career track with its courses in order. */
    public function track(string $slug): ?array
    {
        $track = $this->course($slug);
        if (! $track || $track['category'] !== 'track') {
            return null;
        }
        $stops = array_map(fn ($stop) => [...$this->course($stop), 'outcome' => $this->courseDetail($stop)['outcome']], $track['stops']);

        return [...$track, 'courses' => $stops, 'separate' => array_sum(array_column($stops, 'price'))];
    }

    private function dated(string $file): Collection
    {
        return $this->items($file)->map(fn ($item) => [
            ...$item,
            'date' => CarbonImmutable::parse(today()->addDays($item['in'])->format('Y-m-d').' '.$item['time'], 'Asia/Dhaka'),
            'team' => $this->team()[$item['team']],
        ])->sortBy('date');
    }

    public function masterClasses(): Collection
    {
        return $this->dated('master-classes');
    }

    public function events(): Collection
    {
        return $this->dated('events');
    }

    public function ebooks(): Collection
    {
        return $this->items('ebooks');
    }

    public function resources(): Collection
    {
        return $this->items('resources');
    }

    public function team(): Collection
    {
        // Drafts stay in: a class still needs its instructor. The team page leaves them out.
        return collect($this->file('team'))->map(fn ($p, $slug) => [...self::localize($p), 'slug' => $slug]);
    }

    public function stories(): Collection
    {
        return $this->items('stories')->map(fn ($s) => [...trans('home.stories.items.'.$s['item']), ...$s, 'course' => $this->course($s['course'])]);
    }

    public function articles(): Collection
    {
        return $this->items('blog')->map(fn ($a) => [...$a, 'date' => today()->subDays($a['days'])]);
    }

    public function faq(): array
    {
        return self::localize($this->file('faq'));
    }

    public function policy(string $name): array
    {
        return $this->file('policies')[$name];
    }

    public function serviceDetail(string $slug): ?array
    {
        return self::localize($this->file('services-details')[$slug] ?? null);
    }

    public function prices(string $group): array
    {
        $prices = $this->file('prices')[$group];
        $edits = fn (string $section) => array_map(fn ($row) => $row['price'], session("admin.$section.changed", []));

        return match ($group) {
            'ebook-bundle' => array_replace($prices, $edits('bundles')),
            'simulators' => array_replace_recursive($prices, collect($edits('simulators'))->mapToGroups(fn ($p, $id) => [explode('-', $id)[0] => [explode('-', $id)[1], $p]])->map(fn ($g) => $g->mapWithKeys(fn ($x) => [$x[0] => $x[1]]))->toArray()),
            'all-access' => collect($prices)->map(fn ($p, $plan) => $this->file('campaigns')['all-access']["price_$plan"] ?? $p)->all(),
            default => $prices,
        };
    }

    public function certificate(string $code): ?array
    {
        $certificate = $this->file('certificates')[$code] ?? null;

        return $certificate ? [...self::localize($certificate), 'code' => $code, 'course' => $this->course($certificate['course'])] : null;
    }

    /**
     * Anything that can be bought, from its cart key:
     * course:slug, ebook:slug, resource:slug, mc:slug, bundle:plan, access:plan, sim:system:plan
     */
    public function product(string $key): ?array
    {
        [$type, $slug, $plan] = array_pad(explode(':', $key), 3, null);
        $item = match ($type) {
            'course' => $this->course((string) $slug),
            'ebook' => $this->ebooks()->get($slug),
            'resource' => $this->resources()->get($slug),
            'mc' => $this->masterClasses()->get($slug),
            'event' => $this->events()->get($slug),
            'bundle' => isset($this->prices('ebook-bundle')[$slug]) ? ['title' => __('catalog.ebooks.bundle').': '.__("catalog.ebooks.plan.$slug"), 'price' => $this->prices('ebook-bundle')[$slug]] : null,
            'access' => isset($this->prices('all-access')[$slug]) ? ['title' => 'All-Access: '.__("home.campaign.plans.$slug"), 'price' => $this->prices('all-access')[$slug]] : null,
            'sim' => isset($this->prices('simulators')[$slug][$plan]) ? ['title' => __('catalog.sims.item', ['name' => ucfirst($slug), 'plan' => __("catalog.sims.plan.$plan")]), 'price' => $this->prices('simulators')[$slug][$plan], 'code' => $this->file('simulators')[$slug]['code']] : null,
            default => null,
        };

        return $item ? ['key' => $key, 'title' => $item['title'], 'price' => $item['price'], 'code' => $item['code'] ?? null] : null;
    }

    /** Rows for the careers board on the home page. */
    public function jobs(): Collection
    {
        $courses = $this->courses();

        return collect($this->file('jobs'))->map(fn (string $slug, string $job) => [
            'title' => __("home.jobs.$job"),
            'course' => $courses[$slug],
        ]);
    }

    public function services(): array
    {
        return $this->file('services');
    }

    public function simulators(): array
    {
        return $this->file('simulators');
    }

    /** The current campaign, with 'active' worked out from its real dates. */
    public function campaign(): ?array
    {
        if (! app(State::class)->campaignOn()) {
            return null;
        }

        $campaign = $this->file('campaigns')['all-access'] ?? null;
        if (! $campaign || ! ($campaign['enabled'] ?? true)) {
            return null;
        }
        $ends = CarbonImmutable::parse($campaign['ends_at'], 'Asia/Dhaka');

        return [
            ...$campaign,
            'ends' => $ends,
            'active' => now()->between(CarbonImmutable::parse($campaign['starts_at'], 'Asia/Dhaka'), $ends),
            'prices' => $this->prices('all-access'),
        ];
    }

    /** Ids of notices this visitor closed. */
    public static function closedNotices(): array
    {
        return explode('.', (string) request()->cookie('tka_closed_notices'));
    }

    /** First notice of a type ("bar" or "popup") that should show right now. */
    public function notice(string $type): ?array
    {
        if (! app(State::class)->showsNotice($type)) {
            return null;
        }

        $closed = self::closedNotices();
        $format = app(State::class)->get('notices') === 'popup' ? 'text' : 'image';

        $notice = collect($this->file('notices'))->first(fn (array $n) => $n['type'] === $type
            && ($type === 'bar' || ($n['format'] ?? 'text') === $format) // PROTOTYPE ONLY: the bar picks which popup to show
            && $n['enabled']
            && now()->between(CarbonImmutable::parse($n['starts_at'], 'Asia/Dhaka'), CarbonImmutable::parse($n['ends_at'], 'Asia/Dhaka'))
            && ! ($n['closable'] && in_array((string) $n['id'], $closed, true)));

        return $notice ? self::localize($notice) : null;
    }
}
