<?php

namespace App\Http\Controllers;

use App\Prototype\AdminSections;
use App\Prototype\AdminStore;
use App\Prototype\Content;
use App\Prototype\Learner;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** Standard admin lists and forms. Notices, courses and assignment review have their own form view. */
class AdminController extends Controller
{
    public function __construct(private AdminStore $store, private Content $content) {}

    private function section(): array
    {
        $name = (string) request()->route('section');
        abort_unless(AdminSections::exists($name), 404);

        return AdminSections::get($name);
    }

    private function row(array $section): array
    {
        return $this->store->find($section['name'], (string) request()->route('id')) ?? abort(404);
    }

    public function overview()
    {
        $count = fn (string $section, array $status) => $this->store->rows($section)->filter(fn ($r) => in_array($r['status'], $status, true))->count();

        return view('admin.overview', [
            'waiting' => array_filter(['reviews' => $count('reviews', ['submitted', 'review']), 'messages' => $count('messages', ['new']), 'affiliates' => $count('affiliates', ['waiting']), 'orders' => $count('orders', ['pending'])]),
            'sales' => $this->store->file('sales'), 'enrolments' => $this->store->file('enrolments'),
            'orders' => $this->store->rows('orders')->take(5),
            'live' => $this->store->rows('notices')->filter(fn ($n) => AdminSections::status('notices', $n) === 'live')->map(fn ($n) => ['notices', $n])
                ->concat($this->store->rows('campaigns')->filter(fn ($n) => AdminSections::status('campaigns', $n) === 'live')->map(fn ($n) => ['campaigns', $n])),
        ]);
    }

    public function index(Request $request)
    {
        $section = $this->section();
        $all = $request->query('state') === 'empty' ? collect() : $this->store->rows($section['name'])->map(fn ($r) => [...$r, 'status' => AdminSections::status($section['name'], $r)]);
        $filter = $section['filter'];
        $values = $filter ? $all->pluck($filter)->filter()->unique()->values() : collect();
        $rows = $all;
        if ($filter && $values->contains($request->query('show'))) {
            $rows = $rows->where($filter, $request->query('show'));
        }
        if ($q = trim((string) $request->query('q'))) {
            $rows = $rows->filter(fn ($r) => Str::contains(mb_strtolower(json_encode($r, JSON_UNESCAPED_UNICODE)), mb_strtolower($q)));
        }

        return view('admin.list', ['section' => $section, 'rows' => $rows, 'all' => $all->count(), 'values' => $values, 'q' => $q]);
    }

    public function create()
    {
        $section = $this->section();
        abort_unless($section['create'], 404);

        return $this->form($section, null);
    }

    public function edit()
    {
        $section = $this->section();
        abort_unless($section['edit'], 404);

        return $this->form($section, $this->row($section));
    }

    private function form(array $section, ?array $row)
    {
        $view = match ($section['name']) {
            'notices' => 'admin.notice', 'reviews' => 'admin.review', 'courses' => 'admin.course', 'orders' => 'admin.order', 'messages' => 'admin.message', default => 'admin.form',
        };
        $extra = match ($section['name']) {
            'courses' => ['modules' => $row ? $this->store->modules($row['id']) : [], 'tab' => request('tab', 'details')],
            'reviews' => ['next' => $this->store->rows('reviews')->first(fn ($r) => in_array($r['status'], ['submitted', 'review'], true) && $r['id'] !== $row['id'])],
            default => [],
        };

        return view($view, ['section' => $section, 'row' => $row, ...$extra]);
    }

    public function store()
    {
        $section = $this->section();
        abort_unless($section['create'], 404);
        $data = $this->input($section);
        $id = match ($section['name']) {
            'certificates' => 'TKA-'.strtr(strtoupper(Str::random(4)).'-'.strtoupper(Str::random(4)), 'IO01', 'JP23'),
            'coupons' => strtoupper($data['code']),
            default => null,
        };
        $extra = match ($section['name']) {
            'certificates' => ['status' => 'valid', 'issued' => today()->toDateString()],
            'coupons' => ['used' => 0],
            'courses' => ['status' => 'draft'],
            'students' => ['courses' => 0],
            'team' => ['teaches' => []],
            'blog' => ['days' => 0],
            default => [],
        };
        $id = $this->store->create($section['name'], [...$data, ...$extra], $id);

        return $this->done($section, 'created', $id);
    }

    public function update()
    {
        $section = $this->section();
        $row = $this->row($section);
        $this->store->save($section['name'], $row['id'], $this->input($section));

        return $this->done($section, 'saved', $row['id']);
    }

    public function destroy()
    {
        $section = $this->section();
        $row = $this->row($section);
        abort_unless($section['delete'] && (! $section['linked'] || isset($row['added'])), 403);
        $this->store->delete($section['name'], $row['id']);

        return redirect(lroute('admin.section', $section['name']))->with('done', __('admin.deleted'));
    }

    public function action()
    {
        $section = $this->section();
        $row = $this->row($section);
        $action = $section['do'][request()->route('action')] ?? abort(404);
        abort_unless($action[2]($row), 409);
        $this->store->save($section['name'], $row['id'], [...$action[1], ...(($action[1]['status'] ?? '') === 'revoked' ? ['revoked' => today()->toDateString()] : [])]);

        return $this->done($section, 'saved', $row['id'], back());
    }

    private function done(array $section, string $message, string $id, $redirect = null)
    {
        $redirect ??= redirect(lroute('admin.section', $section['name']));
        $public = $section['public'];
        $link = match (true) {
            ! $public || ($section['name'] === 'courses' && ($this->store->find('courses', $id)['added'] ?? false)) => null,
            in_array($public, ['courses.show', 'master-classes.show', 'events.show', 'ebooks.show', 'blog.show', 'stories.show', 'team.show', 'verify'], true) => lroute($public, $id),
            $section['name'] === 'student-notices' => lroute($public, ['as' => 'student']),
            default => lroute($public),
        };
        if ($section['name'] === 'notices') { // show the change even if this browser closed the notice before
            $redirect->withoutCookie('tka_closed_notices');
            $row = $this->store->find('notices', $id);
            if ($row['enabled'] && $row['type'] === 'popup') {
                session(['prototype.notices' => ($row['format'] ?? 'text') === 'image' ? 'image' : 'popup']);
            } elseif ($row['enabled'] && session('prototype.notices') === 'off') {
                session(['prototype.notices' => 'bar']);
            }
        }

        return $redirect->with('done', __("admin.$message"))->with('see', $link);
    }

    /** Validates the form and turns it into the shape of the content files. */
    private function input(array $section): array
    {
        $id = request()->route('id');
        $fields = $section['name'] === 'notices' ? [
            'format' => ['select', ['text' => 1, 'image' => 1], true], 'image' => ['image', null, request('format') === 'image' && ! ($id && ($this->store->find('notices', $id)['image'] ?? null))], 'image_bn' => ['image'],
            'type' => ['select', ['bar' => 1, 'popup' => 1], true], 'style' => ['select', ['info' => 1, 'offer' => 1, 'urgent' => 1], true], 'title' => ['t4', null, request('type') === 'popup' && request('format') !== 'image'], 'text' => ['t4long', null, true],
            'link' => ['t4'], 'route' => ['text'], 'starts_at' => ['datetime', null, true], 'ends_at' => ['datetime', null, true], 'enabled' => ['toggle'], 'closable' => ['toggle'],
        ] : $section['fields'];
        $rules = [];
        foreach ($fields as $key => $field) {
            $need = ($field[2] ?? false) ? 'required' : 'nullable';
            $options = value($field[1] ?? null);
            $rules[in_array($field[0], ['t4', 't4long', 'lines', 'agenda'], true) ? "$key.en" : $key] = match ($field[0]) {
                'number' => [$need, 'numeric', 'min:0'], 'email' => [$need, 'email'], 'select' => [$need, Rule::in(array_keys($options))],
                'image' => [$need, 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'], 'url' => [$need, 'url:https', 'max:500'],
                'demo' => [$need, 'url:https', 'max:500', fn ($k, $v, $fail) => embed($v) || $fail(__('admin.err.demo'))],
                'meeting' => [$need, 'url:https', 'max:500', fn ($k, $v, $fail) => meeting_name($v) || $fail(__('admin.err.meeting'))],
                'day', 'date', 'datetime' => [$need, 'date', ...($key === 'ends_at' ? ['after:starts_at'] : [])], default => [$need, 'string', 'max:20000'],
            };
            if (str_starts_with($field[0], 't4') || in_array($field[0], ['lines', 'agenda'], true)) {
                $rules["$key.*"] ??= ['nullable', 'string', 'max:5000'];
            }
        }
        foreach ($fields as $key => $field) {
            if ($field[0] === 'toggle') {
                unset($rules[$key]);
            }
        }
        $data = request()->validate($rules, [
            'required' => __('forms.err.required'), 'email' => __('forms.err.email'), 'numeric' => __('admin.err.number'), 'min' => __('admin.err.number'), 'in' => __('forms.err.pick'), 'after' => __('admin.notice.end_first'), 'url' => __('admin.err.url'), 'image' => __('admin.err.image'), 'mimes' => __('admin.err.image'), 'max' => __('admin.err.max'), 'uploaded' => __('admin.err.image'),
        ]);

        return collect($fields)->mapWithKeys(fn ($field, $key) => [$key => match ($field[0]) {
            't4', 't4long' => array_filter(array_map('trim', $data[$key] ?? [])) + ['en' => ''],
            'lines', 'agenda' => $this->lines($data[$key] ?? [], $field[0] === 'agenda'),
            'body' => $this->blocks($data[$key] ?? ''),
            'number' => (int) ($data[$key] ?? 0),
            'image' => $this->image($key, $id !== null),
            'day' => empty($data[$key]) ? null : (int) today()->diffInDays(CarbonImmutable::parse($data[$key]), false),
            'datetime' => str_replace('T', ' ', $data[$key]).(strlen($data[$key]) === 16 ? ':00' : ''),
            'toggle' => request()->boolean($key),
            default => $data[$key] ?? null,
        }])->reject(fn ($value) => $value === self::KEEP)->all();
    }

    private const KEEP = "\0keep";

    /** Saves an uploaded image in public/uploads under a random name. In production use a storage disk. */
    private function image(string $key, bool $editing): ?string
    {
        if ($file = request()->file($key)) {
            return 'uploads/'.$file->move(public_path('uploads'), $file->hashName())->getFilename();
        }

        return $editing && ! request()->boolean("{$key}_remove") ? self::KEEP : null;
    }

    private function lines(array $texts, bool $agenda): array
    {
        $split = array_map(fn ($t) => array_values(array_filter(array_map('trim', explode("\n", (string) $t)))), $texts);

        return array_map(function ($line, $i) use ($split, $agenda) {
            $all = array_filter(array_map(fn ($lines) => $lines[$i] ?? null, $split));
            if (! $agenda) {
                return $all;
            }

            return [strtok($line, ' '), array_map(fn ($t) => preg_replace('/^\S*\d\S*\s+/u', '', $t), $all)];
        }, $split['en'] ?? [], array_keys($split['en'] ?? []));
    }

    private function blocks(string $text): array
    {
        return collect(preg_split('/^##\s*/m', trim($text), -1, PREG_SPLIT_NO_EMPTY))->map(function ($part) {
            [$heading, $rest] = array_pad(preg_split('/\R/', trim($part), 2), 2, '');
            $paragraphs = array_values(array_filter(array_map('trim', preg_split('/\R\s*\R/', trim($rest)))));

            return request()->route('section') === 'blog' ? [$heading, $paragraphs] : [$heading, implode(' ', $paragraphs)];
        })->values()->all();
    }

    /** Curriculum builder: the whole tree arrives as JSON. */
    public function curriculum(Request $request)
    {
        $course = $this->store->find('courses', (string) $request->route('course')) ?? abort(404);
        $text = ['array'];
        $modules = validator(['modules' => json_decode((string) $request->input('modules'), true)], [
            'modules' => ['required', 'array', 'max:60'], 'modules.*.title' => $text, 'modules.*.title.*' => ['nullable', 'string', 'max:300'], 'modules.*.assignment' => ['nullable', 'array'], 'modules.*.assignment.*' => ['nullable', 'string', 'max:300'],
            'modules.*.lessons' => ['array', 'max:100'], 'modules.*.lessons.*.title' => $text, 'modules.*.lessons.*.title.*' => ['nullable', 'string', 'max:300'], 'modules.*.lessons.*.free' => ['boolean'],
            'modules.*.lessons.*.video' => ['nullable', 'url:https', 'max:500'], 'modules.*.lessons.*.meet' => ['nullable', 'url:https', 'max:500'], 'modules.*.lessons.*.at' => ['nullable', 'date'],
        ], ['url' => __('admin.err.url')])->validate()['modules'];
        $clean = fn (array $t) => array_filter($t) + ['en' => array_values(array_filter($t))[0] ?? '–'];
        session(["admin.modules.{$course['id']}" => array_map(fn ($m) => [
            'title' => $clean($m['title']), 'assignment' => empty($m['assignment']) ? null : $clean($m['assignment']),
            'lessons' => array_map(fn ($l) => ['title' => $clean($l['title']), 'free' => (bool) ($l['free'] ?? false), 'video' => $l['video'] ?? null, 'meet' => $l['meet'] ?? null, 'at' => $l['at'] ?? null], $m['lessons'] ?? []),
        ], $modules)]);

        return redirect(lroute('admin.edit', ['courses', $course['id'], 'tab' => 'curriculum']))->with('done', __('admin.saved'))->with('see', isset($course['added']) ? null : lroute('courses.show', $course['id']).'#curriculum');
    }

    public function decide(Request $request, Learner $learner)
    {
        $row = $this->store->find('reviews', (string) $request->route('review')) ?? abort(404);
        $data = $request->validate(['decision' => ['required', Rule::in(['approved', 'changes'])], 'feedback' => ['required_if:decision,changes', 'nullable', 'string', 'max:2000']], ['feedback.required_if' => __('admin.review.need_feedback')]);
        isset($row['own'])
            ? $learner->setAssignment($row['id'], $data['decision'], $data['feedback'] ?? null)
            : $this->store->save('reviews', $row['id'], ['status' => $data['decision'], 'feedback' => $data['feedback'] ?? null]);

        return redirect(lroute('admin.section', 'reviews'))->with('done', __('admin.saved'));
    }

    public function settings()
    {
        return view('admin.settings', ['contact' => config('academy.contact'), 'simulators' => config('academy.simulators'), 'hidden' => session('admin.settings.hidden', []), 'protect' => config('academy.protect'), 'auto' => config('academy.auto_language')]);
    }

    public function saveSettings(Request $request)
    {
        $url = ['required', 'url:https'];
        $data = $request->validate([
            'contact.phone' => ['required', 'string', 'max:100'], 'contact.email' => ['required', 'string', 'max:200'], 'contact.address' => ['required', 'string', 'max:300'], 'contact.whatsapp' => $url, 'contact.messenger' => $url,
            'simulators.*.url' => $url, 'protect.devices' => ['required', 'integer', 'between:1,5'], 'protect.seconds' => ['required', 'integer', 'between:2,30'], 'languages' => ['array'], 'languages.*' => [Rule::in(array_keys(config('academy.locales')))],
        ], ['required' => __('forms.err.required'), 'url' => __('admin.err.url'), 'integer' => __('admin.err.number'), 'between' => __('admin.err.between')]);
        session(['admin.settings' => [
            'contact' => $data['contact'], 'protect' => array_map('intval', $data['protect']), 'auto' => $request->boolean('auto'),
            'simulators' => collect($data['simulators'])->map(fn ($s, $k) => [...$s, 'live' => $request->boolean("simulators.$k.live")])->all(),
            'hidden' => array_values(array_diff(array_keys(config('academy.locales')), ['en', ...($data['languages'] ?? [])])),
        ]]);

        return back()->with('done', __('admin.saved'))->with('see', lroute('contact'));
    }

    public function reset()
    {
        session()->forget(['admin', 'learner']);

        return redirect(lroute('admin.overview'))->withoutCookie('tka_closed_notices');
    }
}
