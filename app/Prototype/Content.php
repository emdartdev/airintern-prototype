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

    /** @return Collection<string, array> */
    public function courses(): Collection
    {
        $prices = $this->file('prices')['courses'];

        return collect($this->file('courses'))->map(fn (array $course, string $slug) => [
            ...$course,
            'slug' => $slug,
            'price' => $prices[$slug],
            'title' => __("courses.$slug.title"),
            'summary' => __("courses.$slug.summary"),
            'url' => lroute($course['category'] === 'track' ? 'tracks.show' : 'courses.show', $slug),
        ]);
    }

    public function course(string $slug): ?array
    {
        return $this->courses()->get($slug);
    }

    /** Full page content for one course, or null when it is not written yet. */
    public function courseDetail(string $slug): ?array
    {
        $key = "course-$slug";

        return trans()->has("$key.outcome") ? trans($key) : null;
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
