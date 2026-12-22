<?php

use App\Http\Controllers\PrototypeController;
use App\Http\Controllers\SiteController;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

/*
| Public pages. Registered once per language: "courses.show" is English at
| /courses/{course}; "bn.courses.show" is Bangla at /bn/courses/{course}.
| Always link with lroute('courses.show', ...), never route().
*/
$pages = function () {
    Route::get('/', [SiteController::class, 'home'])->name('home');
    Route::get('/courses/{course}', [SiteController::class, 'course'])->name('courses.show');

    // Pages planned for later phases. Move each one up when it is built.
    foreach ([
        'courses.index' => '/courses',
        'tracks.show' => '/tracks/{course}',
        'master-classes.index' => '/master-classes',
        'events.index' => '/webinars-seminars',
        'simulators' => '/simulators',
        'ebooks.index' => '/ebooks',
        'resources.index' => '/resources',
        'all-access' => '/all-access',
        'services.index' => '/services',
        'services.show' => '/services/{service}',
        'study-abroad' => '/study-abroad',
        'consultation' => '/career-consultation',
        'verify' => '/verify/{code?}',
        'affiliate' => '/affiliate-program',
        'team.index' => '/team',
        'stories.index' => '/success-stories',
        'blog.index' => '/blog',
        'contact' => '/contact',
        'faq' => '/faq',
        'privacy' => '/privacy',
        'terms' => '/terms',
        'refunds' => '/refund-policy',
        'cart' => '/cart',
        'checkout' => '/checkout',
        'login' => '/login',
        'register' => '/sign-up',
        'student.dashboard' => '/student',
        'student.learning' => '/student/learning',
        'student.certificates' => '/student/certificates',
        'student.affiliate' => '/student/affiliate',
        'student.profile' => '/student/profile',
        'admin.overview' => '/admin',
    ] as $name => $uri) {
        Route::get($uri, [SiteController::class, 'planned'])->name($name);
    }
};

foreach (array_keys(config('academy.locales')) as $locale) {
    $locale === 'en'
        ? Route::middleware(SetLocale::class.':en')->group($pages)
        : Route::middleware(SetLocale::class.":$locale")->prefix($locale)->name("$locale.")->group($pages);
}

// Prototype control bar. Delete together with resources/views/components/prototype.
Route::post('/prototype/state', [PrototypeController::class, 'update'])->name('prototype.state');
