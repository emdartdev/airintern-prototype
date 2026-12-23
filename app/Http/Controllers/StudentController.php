<?php

namespace App\Http\Controllers;

use App\Prototype\AdminStore;
use App\Prototype\Content;
use App\Prototype\Learner;
use App\Prototype\State;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public const WORK_STATES = ['todo', 'submitted', 'review', 'changes', 'approved'];

    public function __construct(private Content $content, private Learner $learner, private State $state) {}

    private function enrolment(): array
    {
        return $this->learner->enrolment((string) request()->route('course')) ?? abort(404);
    }

    /** Sends the student to their licences when the admin has blocked this product. */
    private function licensed(string $item): void
    {
        $blocked = app(AdminStore::class)->rows('licences')->contains(fn ($l) => isset($l['own']) && $l['item'] === $item && $l['status'] === 'blocked');
        abort_if($blocked, redirect(lroute('student.licences')));
    }

    public function dashboard()
    {
        $enrolments = $this->learner->enrolments();

        return view('student.dashboard', [
            'enrolments' => $enrolments,
            'current' => $enrolments->first(fn ($e) => ! $e['certificate']) ?? $enrolments->first(),
            'position' => $this->learner->data('position'),
            'notices' => $this->learner->notices(),
            'sessions' => $this->learner->sessions()->filter(fn ($s) => ($s['date'] || $s['meeting_url']) && $s['in'] >= 0)->sortBy(fn ($s) => $s['date'] ?? '9999')->take(3),
            'deadlines' => $this->learner->assignments()->whereIn('status', ['todo', 'changes'])->whereNotNull('due')->sortBy('due')->take(3),
        ]);
    }

    public function learning()
    {
        return view('student.learning', ['enrolments' => $this->learner->enrolments()]);
    }

    public function player()
    {
        $enrolment = $this->enrolment();
        $n = (int) (request()->route('lesson') ?? $enrolment['next']['n']);
        $lesson = $enrolment['lessons'][$n] ?? abort(404);
        $this->licensed('course:'.$enrolment['slug']);

        return view('student.player', [
            'enrolment' => $enrolment, 'lesson' => $lesson,
            'modules' => $enrolment['lessons']->groupBy('module'),
            'assignment' => $enrolment['work']->firstWhere('module', $lesson['module']),
            'position' => $n === $enrolment['next']['n'] && ! $enrolment['certificate'] ? $this->learner->data('position') : 0,
        ]);
    }

    public function watched()
    {
        $enrolment = $this->enrolment();
        $n = (int) request()->route('lesson');
        abort_unless(isset($enrolment['lessons'][$n]), 404);
        $this->learner->markWatched($enrolment['slug'], $n);

        return redirect(lroute('student.player', [$enrolment['slug'], min($n + 1, $enrolment['total'])]));
    }

    public function requirements()
    {
        return view('student.requirements', ['enrolment' => $this->enrolment()]);
    }

    public function assignments()
    {
        return view('student.assignments', ['assignments' => request('state') === 'empty' ? collect() : $this->learner->assignments()]);
    }

    public function assignment(Request $request)
    {
        $assignment = $this->learner->assignments()->firstWhere('id', $request->route('assignment')) ?? abort(404);
        if (in_array($request->query('state'), self::WORK_STATES, true)) { // lets /prototype open each state
            $assignment['status'] = $request->query('state');
        }

        return view('student.assignment', ['assignment' => $assignment]);
    }

    /** The file never arrives here. Only the state changes. */
    public function submit(Request $request)
    {
        $id = (string) $request->route('assignment');
        abort_unless($this->learner->assignments()->contains('id', $id), 404);
        $this->learner->setAssignment($id, 'submitted');

        return redirect(lroute('student.assignment', $id));
    }

    public function library()
    {
        return view('student.library', [
            'ebooks' => $this->content->ebooks()->only(array_keys($this->learner->data('ebooks'))), 'pages' => $this->learner->data('ebooks'),
            'resources' => $this->content->resources()->only($this->learner->data('resources')),
        ]);
    }

    public function notices()
    {
        $notices = request('state') === 'empty' ? collect() : $this->learner->notices();
        session(['learner.read' => array_values(array_unique([...session('learner.read', []), ...$notices->pluck('id')]))]);

        return view('student.notices', ['notices' => $notices]);
    }

    public function live()
    {
        $sessions = $this->learner->sessions();

        return view('student.live', [
            'upcoming' => $sessions->filter(fn ($s) => ($s['date'] || $s['meeting_url']) && $s['in'] >= 0)->sortBy(fn ($s) => $s['date'] ?? '9999'),
            'recordings' => $sessions->filter(fn ($s) => $s['recording_url'] || $s['recording']),
        ]);
    }

    /** Only the owner of the licence reaches these. The meeting link is not printed anywhere else. */
    private function owned(): array
    {
        $type = request()->route('type');
        $session = $this->learner->sessions()->get($type.'.'.request()->route('item')) ?? abort(404);
        $this->licensed((['class' => 'mc'][$type] ?? $type).':'.$session['slug']);

        return $session;
    }

    public function join()
    {
        return view('student.join', ['session' => $this->owned()]);
    }

    public function recording()
    {
        $session = $this->owned();
        abort_unless($session['recording_url'] || $session['recording'], 404);

        return view('student.recording', ['session' => $session]);
    }

    public function reader()
    {
        $slug = (string) request()->route('ebook');
        $ebook = $this->content->ebooks()->only(array_keys($this->learner->data('ebooks')))->get($slug) ?? abort(404);
        $this->licensed("ebook:$slug");
        $sheets = [['licence', null], ['contents', null], ...array_map(fn ($p) => ['text', $p], $ebook['preview'])];
        $page = (int) (request()->route('page') ?? 1);
        abort_unless(isset($sheets[$page - 1]), 404);

        return view('student.reader', ['ebook' => $ebook, 'page' => $page, 'last' => count($sheets), 'sheet' => $sheets[$page - 1]]);
    }

    public function licences(AdminStore $store)
    {
        return view('student.licences', [
            'licences' => $store->rows('licences')->filter(fn ($l) => isset($l['own']))->map(fn ($l) => [...$l, 'product' => $this->content->product($l['item'])]),
            'devices' => $this->learner->data('devices'),
        ]);
    }

    /** A copying attempt seen by the page. In production also store the user, device and IP address, and lock after repeated attempts. */
    public function guard(Request $request, AdminStore $store)
    {
        $data = $request->validate(['type' => ['required', Rule::in(['screenshot', 'record', 'print', 'save', 'copy', 'inspect'])], 'item' => ['required', 'string', 'max:100']]);
        abort_unless($this->content->product($data['item']), 422);
        $store->create('security', ['name' => AdminStore::fromLang('ui.account.sample'), 'item' => $data['item'], 'guard' => $data['type'], 'days' => 0, 'status' => 'new'], 'n'.Str::lower(Str::random(8)));

        return response()->noContent();
    }

    public function simulators()
    {
        return view('student.simulators', ['systems' => $this->content->simulators(), 'mine' => $this->learner->data('simulators')]);
    }

    public function assistant()
    {
        return view('student.assistant');
    }

    public function certificates()
    {
        return view('student.certificates', [
            'certificates' => $this->learner->enrolments()->pluck('certificate')->filter()->map(fn ($code) => $this->content->certificate($code)),
            'open' => $this->learner->enrolments()->reject(fn ($e) => $e['certificate']),
        ]);
    }

    public function certificate()
    {
        $code = (string) request()->route('code');
        abort_unless($this->learner->enrolments()->contains('certificate', $code), 404);

        return view('student.certificate', ['certificate' => $this->content->certificate($code)]);
    }

    public function orders()
    {
        return view('student.orders', ['orders' => collect($this->learner->data('orders'))->map(fn ($o) => [...$o, 'product' => $this->content->product($o['item'])])]);
    }

    public function subscriptions()
    {
        return view('student.subscriptions', ['subscriptions' => collect($this->learner->data('subscriptions'))->map(fn ($s) => [...$s, 'product' => $this->content->product($s['item'])])]);
    }

    public function affiliate()
    {
        $data = $this->learner->data('affiliate');
        $data['recent'] = array_map(fn ($r) => [...$r, 'product' => $this->content->product($r['item'])], $data['recent']);

        return view('student.affiliate', [
            'status' => $this->state->role() === 'affiliate' ? 'active' : ($this->learner->hasCompleted() ? 'open' : 'locked'),
            'data' => $data, 'closest' => $this->learner->enrolments()->reject(fn ($e) => $e['certificate'])->sortByDesc('percent')->first(),
        ]);
    }

    public function profile()
    {
        return view('student.profile');
    }

    public function logout()
    {
        session()->forget(['prototype.role', 'learner']);

        return redirect(lroute('home'));
    }
}
