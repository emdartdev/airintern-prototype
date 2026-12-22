<?php

namespace App\Http\Controllers;

use App\Prototype\Content;
use Illuminate\Support\Facades\Route;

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

    public function course()
    {
        $slug = Route::current()->parameter('course');
        $course = $this->content->course($slug) ?? abort(404);
        $detail = $this->content->courseDetail($slug);

        // Only one course has its full page in phase 1.
        if (! $detail) {
            return view('pages.planned', ['heading' => $course['title'], 'note' => $course['summary']]);
        }

        return view('pages.course', [
            'course' => $course,
            'detail' => $detail,
            'related' => $this->content->courses()->only($course['related']),
        ]);
    }

    /** Any page that has a route but is not designed yet. */
    public function planned()
    {
        $base = route_base();
        $heading = Route::current()->parameter('course');

        return view('pages.planned', [
            'heading' => $heading && ($c = $this->content->course($heading)) ? $c['title'] : __("pages.$base"),
            'note' => null,
        ]);
    }
}
