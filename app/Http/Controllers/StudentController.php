<?php

namespace App\Http\Controllers;

use App\Prototype\Content;
use App\Prototype\Learner;
use App\Prototype\State;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public const WORK_STATES = ['todo', 'submitted', 'review', 'changes', 'approved'];

    public function __construct(private Content $content, private Learner $learner, private State $state) {}

    private function enrolment(): array
    {
        return $this->learner->enrolment((string) request()->route('course')) ?? abort(404);
    }

    public function dashboard()
    {
        $enrolments = $this->learner->enrolments();

        return view('student.dashboard', [
            'enrolments' => $enrolments,
            'current' => $enrolments->first(fn ($e) => ! $e['certificate']) ?? $enrolments->first(),
            'position' => $this->learner->data('position'),
            'deadlines' => $this->learner->assignments()->whereIn('status', ['todo', 'changes'])->whereNotNull('due')->sortBy('due')->take(3),
            'events' => $this->content->events()->filter(fn ($e) => $e['in'] >= 0)->take(2),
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
