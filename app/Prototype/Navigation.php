<?php

namespace App\Prototype;

/** Site navigation in one place: header, mobile menu and footer read this. */
class Navigation
{
    private static function link(string $route, ?string $label = null, mixed $params = []): array
    {
        return ['label' => $label ? __($label) : __("pages.$route"), 'url' => lroute($route, $params), 'route' => $route];
    }

    public static function main(): array
    {
        $track = self::link('tracks.show', 'ui.nav.track', 'air-ticketing-visa-specialization');

        return [
            ['label' => __('ui.nav.courses'), 'children' => [self::link('courses.index', 'ui.nav.all_courses'), $track, self::link('master-classes.index'), self::link('events.index')]],
            self::link('simulators'),
            ['label' => __('ui.nav.resources'), 'children' => [self::link('ebooks.index'), self::link('resources.index', 'ui.nav.downloads')]],
            self::link('services.index'),
            ['label' => __('ui.nav.more'), 'children' => [self::link('team.index'), self::link('stories.index'), self::link('blog.index'), self::link('study-abroad'), self::link('contact')]],
        ];
    }

    public static function footer(): array
    {
        return [
            __('ui.footer.learn') => [self::link('courses.index', 'ui.nav.all_courses'), self::link('tracks.show', 'ui.nav.track', 'air-ticketing-visa-specialization'), self::link('master-classes.index'), self::link('events.index'), self::link('simulators'), self::link('ebooks.index'), self::link('resources.index')],
            __('ui.footer.academy') => [self::link('team.index'), self::link('stories.index'), self::link('blog.index'), self::link('services.index'), self::link('affiliate'), self::link('study-abroad')],
            __('ui.footer.help') => [self::link('consultation'), self::link('verify'), self::link('faq'), self::link('contact')],
        ];
    }

    public static function policies(): array
    {
        return [self::link('privacy'), self::link('terms'), self::link('refunds')];
    }

    /** Account menu for the current role. */
    public static function account(string $role): array
    {
        if ($role === 'admin') {
            return [self::link('admin.overview', 'ui.account.admin')];
        }

        return [self::link('student.dashboard'), self::link('student.learning'), self::link('student.certificates'), self::link('student.profile')];
    }

    /** Side menu of the student area: [icon, route]. */
    public static function student(): array
    {
        $icons = [
            'dashboard' => 'layout-dashboard', 'notices' => 'bell', 'learning' => 'monitor-play', 'live' => 'video', 'assignments' => 'clipboard-check', 'certificates' => 'award',
            'assistant' => 'sparkles', 'library' => 'book-open', 'licences' => 'key-round', 'simulators' => 'terminal', 'orders' => 'file-text',
            'subscriptions' => 'calendar', 'affiliate' => 'share-2', 'profile' => 'user',
        ];

        return array_map(fn ($name, $icon) => [...self::link("student.$name", "student.nav.$name"), 'icon' => $icon], array_keys($icons), $icons);
    }
}
