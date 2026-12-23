<?php

namespace App\Prototype;

/**
 * Every admin list and form that follows the standard pattern, described once.
 *
 * columns: key => how to show it (text | code | price | date | days | status | bool | plain | option:lang.key | course)
 * fields:  key => [kind, options, required]. Kinds: t4, t4long, lines, agenda, body, text, long, email, tel, number, select, day, datetime, date, time, toggle,
 *          image (upload), url, demo (YouTube, Vimeo or MP4), meeting (Zoom or Google Meet)
 * filter:  the field shown as filter buttons
 * do:      quick actions: name => [icon, values to set, when, needs confirmation]
 */
class AdminSections
{
    public const GROUPS = [
        'site' => ['notices', 'campaigns'],
        'teach' => ['courses', 'student-notices', 'reviews', 'certificates', 'master-classes', 'events', 'simulators', 'ebooks', 'bundles', 'resources'],
        'shop' => ['orders', 'coupons'],
        'protect' => ['licences', 'security'],
        'people' => ['students', 'affiliates', 'messages'],
        'content' => ['blog', 'stories', 'team', 'services', 'faq'],
    ];

    public const ICONS = [
        'notices' => 'megaphone', 'campaigns' => 'tag', 'courses' => 'book-open', 'student-notices' => 'bell', 'licences' => 'key-round', 'security' => 'shield-check', 'reviews' => 'clipboard-check', 'certificates' => 'award', 'master-classes' => 'video',
        'events' => 'calendar', 'simulators' => 'terminal', 'ebooks' => 'file-text', 'bundles' => 'package', 'resources' => 'download', 'orders' => 'shopping-cart', 'coupons' => 'ticket-percent',
        'students' => 'users', 'affiliates' => 'share-2', 'messages' => 'mail', 'blog' => 'newspaper', 'stories' => 'message-square', 'team' => 'user', 'services' => 'monitor', 'faq' => 'circle-help',
    ];

    public static function exists(string $section): bool
    {
        return isset(self::ICONS[$section]);
    }

    public static function get(string $section): array
    {
        $options = fn (string $group, array $keys) => collect($keys)->mapWithKeys(fn ($k) => [$k => __("admin.o.$group.$k")])->all();
        $publish = ['select', $options('status', ['published', 'draft']), true];
        $team = fn () => app(Content::class)->team()->map(fn ($p) => $p['name'])->all();
        $courses = fn () => app(Content::class)->courses()->map(fn ($c) => $c['title'])->all();
        $lang = fn (string $key) => fn () => __($key);

        $all = [
            'notices' => ['columns' => ['text' => 'text', 'type' => 'option:admin.o.type', 'style' => 'option:admin.o.style', 'ends_at' => 'date', 'status' => 'status'], 'filter' => 'status', 'public' => 'home',
                'do' => ['off' => ['eye', ['enabled' => false], fn ($r) => $r['enabled'], false], 'on' => ['eye', ['enabled' => true], fn ($r) => ! $r['enabled'], false]]],
            'campaigns' => ['columns' => ['title' => 'text', 'starts_at' => 'date', 'ends_at' => 'date', 'price_1y' => 'price', 'status' => 'status'], 'public' => 'all-access',
                'fields' => ['title' => ['t4', null, true], 'starts_at' => ['datetime', null, true], 'ends_at' => ['datetime', null, true], 'price_6m' => ['number', null, true], 'price_1y' => ['number', null, true], 'price_2y' => ['number', null, true], 'enabled' => ['toggle']],
                'do' => ['off' => ['eye', ['enabled' => false], fn ($r) => $r['enabled'], false], 'on' => ['eye', ['enabled' => true], fn ($r) => ! $r['enabled'], false]]],
            'courses' => ['columns' => ['code' => 'code', 'title' => 'text', 'format' => 'option:ui.format', 'price' => 'price', 'status' => 'status'], 'filter' => 'category', 'filter_labels' => 'catalog.category', 'public' => 'courses.show', 'linked' => true,
                'fields' => ['title' => ['t4', null, true], 'summary' => ['t4long', null, true], 'code' => ['text', null, true], 'price' => ['number', null, true], 'category' => ['select', $lang('catalog.category'), true], 'level' => ['select', $lang('ui.level'), true], 'format' => ['select', $lang('ui.format'), true], 'taught' => ['select', $lang('catalog.taught'), true], 'weeks' => ['number', null, true], 'status' => $publish, 'image' => ['image'], 'demo_url' => ['demo'], 'demo_image' => ['image'], 'live_in' => ['day'], 'live_time' => ['time'], 'meeting_url' => ['meeting'], 'recording_url' => ['url']]],
            'student-notices' => ['columns' => ['title' => 'text', 'kind' => 'option:admin.o.kind', 'course' => 'course', 'in' => 'in', 'status' => 'status'], 'filter' => 'status', 'public' => 'student.notices',
                'fields' => ['title' => ['t4', null, true], 'text' => ['t4long', null, true], 'image' => ['image'], 'kind' => ['select', $options('kind', ['module', 'lesson', 'live', 'info']), true], 'course' => ['select', $courses, false, 'for_course'], 'in' => ['day', null, true, 'show_from'], 'link' => ['url', null, false, 'link_url'], 'popup' => ['toggle', null, false, 'popup'], 'enabled' => ['toggle']],
                'do' => ['off' => ['eye', ['enabled' => false], fn ($r) => $r['enabled'], false], 'on' => ['eye', ['enabled' => true], fn ($r) => ! $r['enabled'], false]]],
            'licences' => ['columns' => ['id' => 'code', 'name' => 'text', 'item' => 'product', 'devices' => 'plain', 'status' => 'status'], 'filter' => 'status', 'create' => false, 'edit' => false, 'delete' => false,
                'do' => ['block' => ['lock', ['status' => 'blocked'], fn ($r) => $r['status'] === 'active', true], 'unblock' => ['rotate-ccw', ['status' => 'active'], fn ($r) => $r['status'] === 'blocked', false]]],
            'security' => ['columns' => ['name' => 'text', 'guard' => 'option:admin.o.guard', 'item' => 'product', 'days' => 'days', 'status' => 'status'], 'filter' => 'status', 'create' => false, 'edit' => false, 'delete' => false,
                'do' => ['warn' => ['mail', ['status' => 'warned'], fn ($r) => $r['status'] === 'new', false], 'block' => ['lock', ['status' => 'blocked'], fn ($r) => $r['status'] !== 'blocked', true]]],
            'reviews' => ['columns' => ['assignment' => 'text', 'name' => 'text', 'course' => 'course', 'days' => 'days', 'status' => 'status'], 'filter' => 'status', 'create' => false, 'delete' => false],
            'certificates' => ['columns' => ['id' => 'code', 'name' => 'text', 'course' => 'course', 'issued' => 'date', 'status' => 'status'], 'filter' => 'status', 'public' => 'verify', 'edit' => false, 'delete' => false,
                'fields' => ['name' => ['text', null, true], 'course' => ['select', $courses, true], 'completed' => ['date', null, true]],
                'do' => ['revoke' => ['circle-x', ['status' => 'revoked'], fn ($r) => $r['status'] === 'valid', true], 'restore' => ['rotate-ccw', ['status' => 'valid'], fn ($r) => $r['status'] === 'revoked', false]]],
            'master-classes' => ['columns' => ['code' => 'code', 'title' => 'text', 'in' => 'in', 'seats' => 'plain', 'price' => 'price'], 'public' => 'master-classes.show',
                'fields' => ['title' => ['t4', null, true], 'summary' => ['t4long', null, true], 'code' => ['text', null, true], 'in' => ['day', null, true], 'time' => ['time', null, true], 'hours' => ['number', null, true], 'seats' => ['number', null, true], 'price' => ['number', null, true], 'team' => ['select', $team, true, 'instructor'], 'know' => ['t4long'], 'agenda' => ['agenda'], 'image' => ['image'], 'demo_url' => ['demo'], 'demo_image' => ['image'], 'meeting_url' => ['meeting'], 'recording_url' => ['url']]],
            'events' => ['columns' => ['title' => 'text', 'type' => 'option:admin.o.type', 'in' => 'in', 'seats' => 'plain', 'price' => 'price'], 'filter' => 'type', 'public' => 'events.show',
                'fields' => ['title' => ['t4', null, true], 'summary' => ['t4long', null, true], 'type' => ['select', $options('type', ['online', 'in_person']), true], 'in' => ['day', null, true], 'time' => ['time', null, true], 'minutes' => ['number', null, true], 'seats' => ['number', null, true], 'price' => ['number', null, true], 'team' => ['select', $team, true, 'instructor'], 'points' => ['lines'], 'image' => ['image'], 'demo_url' => ['demo'], 'demo_image' => ['image'], 'meeting_url' => ['meeting'], 'recording_url' => ['url']]],
            'simulators' => ['columns' => ['system' => 'plain', 'title' => 'text', 'price' => 'price'], 'filter' => 'system', 'create' => false, 'delete' => false, 'public' => 'simulators', 'fields' => ['price' => ['number', null, true]]],
            'ebooks' => ['columns' => ['title' => 'text', 'pages' => 'plain', 'price' => 'price', 'status' => 'status'], 'public' => 'ebooks.show',
                'fields' => ['title' => ['t4', null, true], 'summary' => ['t4long', null, true], 'pages' => ['number', null, true], 'price' => ['number', null, true], 'inside' => ['lines'], 'status' => $publish, 'image' => ['image'], 'demo_url' => ['demo'], 'demo_image' => ['image'], 'meeting_url' => ['meeting'], 'recording_url' => ['url']]],
            'bundles' => ['columns' => ['title' => 'text', 'price' => 'price'], 'create' => false, 'delete' => false, 'public' => 'ebooks.index', 'fields' => ['price' => ['number', null, true]]],
            'resources' => ['columns' => ['file' => 'code', 'title' => 'text', 'kind' => 'option:catalog.resources.kind', 'price' => 'price'], 'filter' => 'kind', 'filter_labels' => 'catalog.resources.kind', 'public' => 'resources.index',
                'fields' => ['title' => ['t4', null, true], 'summary' => ['t4long', null, true], 'kind' => ['select', $lang('catalog.resources.kind'), true], 'file' => ['select', ['PDF' => 'PDF', 'DOCX' => 'DOCX', 'XLSX' => 'XLSX'], true], 'price' => ['number', null, true], 'image' => ['image'], 'demo_url' => ['demo'], 'demo_image' => ['image'], 'meeting_url' => ['meeting'], 'recording_url' => ['url']]],
            'orders' => ['columns' => ['id' => 'code', 'name' => 'text', 'item' => 'product', 'days' => 'days', 'status' => 'status'], 'filter' => 'status', 'create' => false, 'delete' => false,
                'do' => ['paid' => ['check', ['status' => 'paid'], fn ($r) => $r['status'] === 'pending', false], 'refund' => ['rotate-ccw', ['status' => 'refunded'], fn ($r) => $r['status'] === 'paid', true]]],
            'coupons' => ['columns' => ['id' => 'code', 'percent' => 'plain', 'in' => 'in', 'used' => 'plain', 'status' => 'status'],
                'fields' => ['code' => ['text', null, true], 'percent' => ['number', null, true], 'in' => ['day', null, true, 'expires'], 'enabled' => ['toggle']],
                'do' => ['off' => ['eye', ['enabled' => false], fn ($r) => $r['enabled'], false], 'on' => ['eye', ['enabled' => true], fn ($r) => ! $r['enabled'], false]]],
            'students' => ['columns' => ['name' => 'text', 'email' => 'plain', 'courses' => 'plain', 'status' => 'status'], 'filter' => 'status',
                'fields' => ['name' => ['t4', null, true], 'email' => ['email', null, true], 'phone' => ['tel'], 'status' => ['select', $options('status', ['active', 'blocked']), true]]],
            'affiliates' => ['columns' => ['name' => 'text', 'rate' => 'plain', 'owed' => 'price', 'method' => 'plain', 'status' => 'status'], 'filter' => 'status', 'create' => false, 'delete' => false,
                'fields' => ['rate' => ['number', null, true], 'method' => ['select', ['bKash' => 'bKash', 'Nagad' => 'Nagad', 'Bank' => 'Bank'], true], 'status' => ['select', $options('status', ['active', 'waiting', 'paused']), true]],
                'do' => ['approve' => ['check', ['status' => 'active'], fn ($r) => $r['status'] === 'waiting', false], 'pay' => ['wallet', ['owed' => 0], fn ($r) => $r['owed'] > 0, false]]],
            'messages' => ['columns' => ['name' => 'text', 'message' => 'text', 'type' => 'option:admin.o.type', 'days' => 'days', 'status' => 'status'], 'filter' => 'type', 'create' => false,
                'do' => ['answered' => ['check', ['status' => 'answered'], fn ($r) => $r['status'] === 'new', false]]],
            'blog' => ['columns' => ['title' => 'text', 'category' => 'option:info.blog.cat', 'days' => 'days', 'status' => 'status'], 'filter' => 'category', 'filter_labels' => 'info.blog.cat', 'public' => 'blog.show',
                'fields' => ['title' => ['t4', null, true], 'summary' => ['t4long', null, true], 'category' => ['select', $lang('info.blog.cat'), true], 'body' => ['body', null, true], 'status' => $publish]],
            'stories' => ['columns' => ['quote' => 'text', 'course' => 'course', 'status' => 'status'], 'public' => 'stories.show',
                'fields' => ['quote' => ['t4long', null, true], 'before' => ['t4'], 'after' => ['t4'], 'course' => ['select', $courses, true], 'body' => ['body', null, true], 'status' => $publish]],
            'team' => ['columns' => ['name' => 'text', 'role' => 'text', 'status' => 'status'], 'public' => 'team.show', 'linked' => true,
                'fields' => ['name' => ['t4', null, true], 'role' => ['t4', null, true], 'expert' => ['lines'], 'status' => $publish]],
            'services' => ['columns' => ['title' => 'text', 'status' => 'status'], 'fields' => ['title' => ['t4', null, true], 'summary' => ['t4long', null, true], 'status' => $publish]],
            'faq' => ['columns' => ['question' => 'text', 'group' => 'plain'], 'filter' => 'group',
                'fields' => ['question' => ['t4', null, true], 'answer' => ['t4long', null, true], 'group' => ['select', ['courses' => __('admin.s.courses'), 'payment' => __('shop.checkout.pay'), 'certificates' => __('admin.s.certificates')], true]]],
        ];

        return ['name' => $section, 'filter' => null, 'filter_labels' => null, 'create' => true, 'edit' => true, 'delete' => true, 'fields' => [], 'do' => [], 'public' => null, 'linked' => false, ...$all[$section]];
    }

    /** The state shown in the status column. Notices, campaigns and coupons work it out from their dates. */
    public static function status(string $section, array $row): ?string
    {
        if (in_array($section, ['notices', 'campaigns'], true)) {
            $now = now('Asia/Dhaka')->format('Y-m-d H:i:s');

            return match (true) {
                ! $row['enabled'] => 'off',
                $now < $row['starts_at'] => 'scheduled',
                $now > $row['ends_at'] => 'ended',
                default => 'live',
            };
        }
        if ($section === 'student-notices') {
            return ! $row['enabled'] ? 'off' : ($row['in'] > 0 ? 'scheduled' : 'live');
        }
        if ($section === 'coupons') {
            return ! $row['enabled'] ? 'off' : ($row['in'] < 0 ? 'ended' : 'active');
        }

        return $row['status'] ?? null;
    }

    public static function tone(string $status): string
    {
        return match ($status) {
            'live', 'published', 'valid', 'paid', 'active', 'approved', 'answered' => 'success',
            'pending', 'waiting', 'new', 'submitted', 'changes', 'warned' => 'warning',
            'scheduled', 'review' => 'info',
            'revoked', 'failed', 'blocked' => 'error',
            default => 'neutral',
        };
    }
}
