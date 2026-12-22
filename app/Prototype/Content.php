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
        return $this->files[$name] ??= require resource_path("prototype/$name.php");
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

        return collect($this->file($file))->map(fn (array $item, string $slug) => [
            'price' => $prices[$slug] ?? null, ...self::localize($item), 'slug' => $slug,
        ]);
    }

    /** @return Collection<string, array> */
    public function courses(): Collection
    {
        $prices = $this->file('prices')['courses'];

        return collect($this->file('courses'))->map(fn (array $course, string $slug) => [
            ...$course,
            'slug' => $slug,
            'price' => $prices[$slug],
            'taught' => $course['taught'] ?? 'bn',
            'lessons' => $this->lessonCount($slug) ?? $course['lessons'],
            'title' => __("courses.$slug.title"),
            'summary' => __("courses.$slug.summary"),
            'url' => lroute($course['category'] === 'track' ? 'tracks.show' : 'courses.show', $slug),
        ]);
    }

    public function course(string $slug): ?array
    {
        return $this->courses()->get($slug);
    }

    private function lessonCount(string $slug): ?int
    {
        $modules = $this->file('course-details')[$slug]['modules'] ?? null;

        return $modules ? array_sum(array_map(fn ($m) => count($m[1]), $modules)) : null;
    }

    /** Full page content for one course. */
    public function courseDetail(string $slug): ?array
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
        return $this->items('team');
    }

    public function stories(): Collection
    {
        return $this->items('stories')->map(fn ($s) => [...$s, ...trans('home.stories.items.'.$s['item']), 'course' => $this->course($s['course'])]);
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
        return $this->file('prices')[$group];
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

        $campaign = $this->file('campaigns')['all-access'];
        $ends = CarbonImmutable::parse($campaign['ends_at'], 'Asia/Dhaka');

        return [
            ...$campaign,
            'ends' => $ends,
            'active' => now()->between(CarbonImmutable::parse($campaign['starts_at'], 'Asia/Dhaka'), $ends),
            'prices' => $this->file('prices')['all-access'],
        ];
    }

    /** First notice of a type ("bar" or "popup") that should show right now. */
    public function notice(string $type): ?array
    {
        if (! app(State::class)->showsNotice($type)) {
            return null;
        }

        $closed = explode('.', (string) request()->cookie('aia_closed_notices'));

        return collect($this->file('notices'))->first(fn (array $n) => $n['type'] === $type
            && $n['enabled']
            && now()->between($n['starts_at'], $n['ends_at'])
            && ! ($n['closable'] && in_array((string) $n['id'], $closed, true)));
    }
}
