<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\PrototypeController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\StudentController;
use App\Http\Middleware\RequireRole;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

/*
| Public pages. Registered once per language: "courses.show" is English at
| /courses/{course}; "bn.courses.show" is Bangla at /bn/courses/{course}.
| Always link with lroute('courses.show', ...), never route().
*/
$pages = function () {
    Route::get('/', [SiteController::class, 'home'])->name('home');

    Route::controller(CatalogController::class)->group(function () {
        Route::get('/courses', 'courses')->name('courses.index');
        Route::get('/courses/{course}', 'course')->name('courses.show');
        Route::get('/tracks/{course}', 'track')->name('tracks.show');
        Route::get('/master-classes', 'masterClasses')->name('master-classes.index');
        Route::get('/master-classes/{class}', 'masterClass')->name('master-classes.show');
        Route::get('/webinars-seminars', 'events')->name('events.index');
        Route::get('/webinars-seminars/{event}', 'event')->name('events.show');
        Route::get('/simulators', 'simulators')->name('simulators');
        Route::get('/ebooks', 'ebooks')->name('ebooks.index');
        Route::get('/ebooks/{ebook}', 'ebook')->name('ebooks.show');
        Route::get('/resources', 'resources')->name('resources.index');
        Route::get('/all-access', 'allAccess')->name('all-access');
        Route::get('/services', 'services')->name('services.index');
        Route::get('/services/{service}', 'service')->name('services.show');
    });

    Route::controller(SiteController::class)->group(function () {
        Route::get('/verify/{code?}', 'verify')->name('verify');
        Route::get('/team', 'team')->name('team.index');
        Route::get('/team/{person}', 'member')->name('team.show');
        Route::get('/success-stories', 'stories')->name('stories.index');
        Route::get('/success-stories/{story}', 'story')->name('stories.show');
        Route::get('/blog', 'blog')->name('blog.index');
        Route::get('/blog/category/{category}', 'blog')->name('blog.category');
        Route::get('/blog/{article}', 'article')->name('blog.show');
        Route::get('/faq', 'faq')->name('faq');
        Route::get('/privacy', 'policy')->name('privacy');
        Route::get('/terms', 'policy')->name('terms');
        Route::get('/refund-policy', 'policy')->name('refunds');
        Route::get('/study-abroad', 'page')->name('study-abroad');
        Route::get('/career-consultation', 'page')->name('consultation');
        Route::get('/affiliate-program', 'page')->name('affiliate');
        Route::get('/contact', 'page')->name('contact');
        Route::get('/login', 'page')->name('login');
        Route::get('/sign-up', 'page')->name('register');
        Route::get('/forgot-password', 'page')->name('forgot');
        Route::get('/maintenance', 'page')->name('maintenance');
    });

    Route::controller(ShopController::class)->group(function () {
        Route::get('/cart', 'cart')->name('cart');
        Route::post('/cart/remove', 'remove')->name('cart.remove');
        Route::post('/cart/coupon', 'coupon')->name('cart.coupon');
        Route::get('/checkout', 'checkout')->name('checkout');
        Route::get('/order/{status}', 'result')->whereIn('status', ['success', 'failed', 'pending'])->name('order.result');
    });

    Route::controller(StudentController::class)->prefix('student')->name('student.')->middleware(RequireRole::class.':student')->group(function () {
        Route::get('/', 'dashboard')->name('dashboard');
        Route::get('/learning', 'learning')->name('learning');
        Route::get('/learning/{course}/certificate', 'requirements')->name('requirements');
        Route::get('/learning/{course}/{lesson?}', 'player')->whereNumber('lesson')->name('player');
        Route::post('/learning/{course}/{lesson}/watched', 'watched')->whereNumber('lesson')->name('watched');
        Route::get('/assignments', 'assignments')->name('assignments');
        Route::get('/assignments/{assignment}', 'assignment')->name('assignment');
        Route::post('/assignments/{assignment}', 'submit')->name('assignment.submit');
        Route::get('/notices', 'notices')->name('notices');
        Route::get('/live', 'live')->name('live');
        Route::get('/live/{type}/{item}', 'join')->whereIn('type', ['course', 'class', 'event', 'ebook', 'resource'])->name('join');
        Route::get('/recordings/{type}/{item}', 'recording')->whereIn('type', ['course', 'class', 'event', 'ebook', 'resource'])->name('recording');
        Route::get('/library', 'library')->name('library');
        Route::get('/library/{ebook}/{page?}', 'reader')->whereNumber('page')->name('reader');
        Route::get('/licences', 'licences')->name('licences');
        Route::post('/guard', 'guard')->middleware('throttle:30,1')->name('guard');
        Route::get('/simulators', 'simulators')->name('simulators');
        Route::get('/assistant', 'assistant')->name('assistant');
        Route::get('/certificates', 'certificates')->name('certificates');
        Route::get('/certificates/{code}', 'certificate')->name('certificate');
        Route::get('/orders', 'orders')->name('orders');
        Route::get('/subscriptions', 'subscriptions')->name('subscriptions');
        Route::get('/affiliate', 'affiliate')->name('affiliate');
        Route::get('/profile', 'profile')->name('profile');
    });
    Route::post('/logout', [StudentController::class, 'logout'])->name('logout');

    Route::controller(AdminController::class)->prefix('admin')->name('admin.')->middleware(RequireRole::class.':admin')->group(function () {
        Route::get('/', 'overview')->name('overview');
        Route::get('/settings', 'settings')->name('settings');
        Route::post('/settings', 'saveSettings')->name('settings.save');
        Route::post('/reset', 'reset')->name('reset');
        Route::post('/courses/{course}/curriculum', 'curriculum')->name('curriculum');
        Route::post('/reviews/{review}/decision', 'decide')->name('decide');
        Route::get('/{section}', 'index')->name('section');
        Route::post('/{section}', 'store')->name('store');
        Route::get('/{section}/new', 'create')->name('create');
        Route::get('/{section}/{id}', 'edit')->name('edit');
        Route::put('/{section}/{id}', 'update')->name('update');
        Route::delete('/{section}/{id}', 'destroy')->name('delete');
        Route::post('/{section}/{id}/{action}', 'action')->name('action');
    });
};

foreach (array_keys(config('academy.locales')) as $locale) {
    $locale === 'en'
        ? Route::middleware(SetLocale::class.':en')->group($pages)
        : Route::middleware(SetLocale::class.":$locale")->prefix($locale)->name("$locale.")->group($pages);
}

// PROTOTYPE ONLY. Delete with PrototypeController, views/prototype and views/components/prototype.
Route::middleware(SetLocale::class.':en')->group(function () {
    Route::get('/prototype', [PrototypeController::class, 'index'])->name('prototype.index');
    Route::get('/design-system', [PrototypeController::class, 'design'])->name('prototype.design');
});
Route::post('/prototype/state', [PrototypeController::class, 'update'])->name('prototype.state');
