<?php

namespace App\Http\Controllers;

use App\Prototype\Content;
use Illuminate\Http\Request;

/** Everything that can be learned, joined or bought. */
class CatalogController extends Controller
{
    public function __construct(private Content $content) {}

    private function param(string $name): string
    {
        return (string) request()->route($name);
    }

    public function courses(Request $request)
    {
        return view('pages.courses', ['courses' => $this->content->courses()->where('status', '!=', 'draft'), 'loading' => $request->query('state') === 'loading']);
    }

    public function course()
    {
        $slug = $this->param('course');
        $course = $this->content->course($slug) ?? abort(404);
        if ($course['category'] === 'track') {
            return redirect(lroute('tracks.show', $slug));
        }

        return view('pages.course', [
            'course' => $course,
            'detail' => $this->content->courseDetail($slug),
            'instructor' => $this->content->team()->first(fn ($t) => in_array($slug, $t['teaches'], true)),
            'related' => $this->content->courses()->only($course['related']),
        ]);
    }

    public function track()
    {
        return view('pages.track', ['track' => $this->content->track($this->param('course')) ?? abort(404)]);
    }

    public function masterClasses()
    {
        return view('pages.master-classes', ['classes' => $this->content->masterClasses(), 'gds' => $this->content->courses()->only(['sabre-master-class', 'amadeus-master-class', 'galileo-master-class'])]);
    }

    public function masterClass()
    {
        return view('pages.master-class', ['class' => $this->content->masterClasses()[$this->param('class')] ?? abort(404)]);
    }

    public function events(Request $request)
    {
        [$upcoming, $past] = $this->content->events()->partition(fn ($e) => $e['in'] >= 0);
        $tab = $request->query('show') === 'past' ? 'past' : 'upcoming';

        return view('pages.events', ['tab' => $tab, 'events' => $request->query('state') === 'empty' ? collect() : ($tab === 'past' ? $past->reverse() : $upcoming)]);
    }

    public function event()
    {
        return view('pages.event', ['event' => $this->content->events()[$this->param('event')] ?? abort(404)]);
    }

    public function simulators(Request $request)
    {
        $systems = $this->content->simulators();

        return view('pages.simulators', ['systems' => $systems, 'prices' => $this->content->prices('simulators'), 'current' => isset($systems[$request->query('system')]) ? $request->query('system') : 'sabre']);
    }

    public function ebooks()
    {
        return view('pages.ebooks', ['ebooks' => $this->content->ebooks(), 'bundle' => $this->content->prices('ebook-bundle')]);
    }

    public function ebook()
    {
        $ebooks = $this->content->ebooks();
        $slug = $this->param('ebook');

        return view('pages.ebook', ['ebook' => $ebooks[$slug] ?? abort(404), 'others' => $ebooks->except($slug), 'bundle' => $this->content->prices('ebook-bundle')]);
    }

    public function resources()
    {
        return view('pages.resources', ['resources' => $this->content->resources()]);
    }

    public function allAccess()
    {
        return view('pages.all-access', ['campaign' => $this->content->campaign(), 'courses' => $this->content->courses()->where('category', '!=', 'track')]);
    }

    public function services()
    {
        return view('pages.services', ['services' => $this->content->services()]);
    }

    public function service()
    {
        $slug = $this->param('service');

        return view('pages.service', ['service' => $slug, 'includes' => $this->content->serviceDetail($slug) ?? abort(404), 'services' => $this->content->services()]);
    }
}
