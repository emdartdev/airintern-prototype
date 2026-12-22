<?php

namespace App\Http\Controllers;

use App\Prototype\Content;

/** Home, information pages and forms. */
class SiteController extends Controller
{
    public function __construct(private Content $content) {}

    public function home()
    {
        $courses = $this->content->courses();

        return view('pages.home', [
            'jobs' => $this->content->jobs(),
            'courses' => $courses,
            'track' => $courses->firstWhere('category', 'track'),
            'simulators' => $this->content->simulators(),
            'services' => $this->content->services(),
            'campaign' => $this->content->campaign(),
        ]);
    }

    public function verify()
    {
        $code = strtoupper((string) request()->route('code'));
        $certificate = $code ? $this->content->certificate($code) : null;
        $status = match (true) {
            $code === '' => null,
            ! preg_match('/^AIA-[A-Z0-9]{4}-[A-Z0-9]{4}$/', $code) => 'invalid',
            ! $certificate => 'missing',
            default => $certificate['status'],
        };

        return view('pages.verify', compact('code', 'certificate', 'status'));
    }

    public function team()
    {
        return view('pages.team', ['team' => $this->content->team()->where('status', '!=', 'draft')]);
    }

    public function member()
    {
        return view('pages.member', ['person' => $this->content->team()[request()->route('person')] ?? abort(404), 'courses' => $this->content->courses()]);
    }

    public function stories()
    {
        return view('pages.stories', ['stories' => $this->content->stories()]);
    }

    public function story()
    {
        $stories = $this->content->stories();
        $slug = request()->route('story');

        return view('pages.story', ['story' => $stories[$slug] ?? abort(404), 'others' => $stories->except($slug)]);
    }

    public function blog()
    {
        $category = request()->route('category');
        abort_if($category && ! trans()->has("info.blog.cat.$category"), 404);
        $articles = $this->content->articles();

        return view('pages.blog', ['category' => $category, 'articles' => $category ? $articles->where('category', $category) : $articles]);
    }

    public function article()
    {
        $articles = $this->content->articles();
        $slug = request()->route('article');
        $article = $articles[$slug] ?? abort(404);

        return view('pages.article', ['article' => $article, 'course' => $this->content->course($article['course']), 'next' => $articles->except($slug)->take(2)]);
    }

    public function faq()
    {
        return view('pages.faq', ['groups' => $this->content->faq()]);
    }

    public function policy()
    {
        $name = route_base();

        return view('pages.policy', ['name' => $name, 'sections' => $this->content->policy($name)]);
    }

    /** Pages that only need their own view: services forms, consultation, log in and so on. */
    public function page()
    {
        return view('pages.'.route_base());
    }
}
