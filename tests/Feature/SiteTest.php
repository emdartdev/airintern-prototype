<?php

namespace Tests\Feature;

use App\Prototype\State;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SiteTest extends TestCase
{
    public static function locales(): array
    {
        return [['en'], ['bn'], ['ar'], ['zh']];
    }

    /** Every public page opens in every language and prints no raw language key. */
    #[DataProvider('locales')]
    public function test_pages_open(string $locale): void
    {
        $sample = ['course' => 'visa-processing', 'service' => 'web-development', 'class' => 'group-booking', 'event' => 'visa-mistakes', 'ebook' => 'travel-english', 'person' => 'instructor-1', 'story' => 'visa-files', 'category' => 'gds', 'article' => 'what-is-a-pnr', 'status' => 'failed', 'code' => 'AIA-7K2M-94QX', 'lesson' => 2, 'assignment' => 'visa-processing-1'];
        $this->withSession(['cart' => ['course:sabre-master-class', 'sim:sabre:standard'], 'prototype' => ['role' => str_contains($locale, 'x') ? 'guest' : 'completed']]);
        $count = 0;

        foreach (Route::getRoutes() as $route) {
            $name = $route->getName();
            $prefix = preg_match('/^(bn|ar|zh)\./', (string) $name, $m) ? $m[1] : 'en';
            if (! $name || $prefix !== $locale || ! in_array('GET', $route->methods()) || str_starts_with($route->getActionName(), 'Closure') || str_starts_with($name, 'storage')) {
                continue;
            }
            $html = $this->get(route($name, [...Arr::only($sample, $route->parameterNames()), ...(str_ends_with($name, 'tracks.show') ? ['course' => 'air-ticketing-visa-specialization'] : []), ...(str_contains($name, 'admin.') ? ['as' => 'admin'] : [])]))->assertOk()->getContent();
            $this->assertDoesNotMatchRegularExpression('/>\s*(ui|home|course|courses|pages|catalog|info|shop|forms|student|admin)\.[a-z_.-]+\s*</', $html, $name);
            $count++;
        }
        $this->assertGreaterThan(30, $count);
    }

    /** All languages have the same keys as English. */
    #[DataProvider('locales')]
    public function test_language_files_match(string $locale): void
    {
        foreach (glob(lang_path('en/*.php')) as $file) {
            $this->assertSame(
                array_keys(Arr::dot(require $file)),
                array_keys(Arr::dot(require lang_path("$locale/".basename($file)))),
                "$locale/".basename($file),
            );
        }
    }

    public function test_every_role_opens_home_and_course(): void
    {
        foreach (State::OPTIONS['role'] as $role) {
            $this->withSession(['prototype.role' => $role])->get('/')->assertOk();
            $this->get('/courses/sabre-master-class')->assertOk();
        }
    }

    public function test_notice_and_campaign_disappear_when_off(): void
    {
        $this->get('/')->assertSee('Year-end offer')->assertSee('Every course, one payment');
        $this->withSession(['prototype' => ['notices' => 'off', 'campaign' => 'off']])->get('/')
            ->assertDontSee('Year-end offer')->assertDontSee('Every course, one payment');
    }

    public function test_campaign_shows_ended_state_after_its_date(): void
    {
        $this->travelTo('2027-02-01 00:01');
        $this->get('/')->assertSee('The All-Access offer has ended')->assertDontSee('Year-end offer');
    }

    public function test_every_course_has_a_full_page_in_every_language(): void
    {
        foreach (['', '/bn', '/ar', '/zh'] as $prefix) {
            foreach (array_keys(require resource_path('prototype/course-details.php')) as $slug) {
                $this->get("$prefix/courses/$slug")->assertOk();
            }
        }
    }

    public function test_certificate_results(): void
    {
        $this->get('/verify/AIA-7K2M-94QX')->assertSee('This certificate is real');
        $this->get('/verify/AIA-9RVK-22DN')->assertSee('was cancelled');
        $this->get('/verify/AIA-0000-0000')->assertSee('no certificate with this code');
        $this->get('/verify/hello')->assertSee('not a certificate code');
    }

    public function test_cart_and_coupon(): void
    {
        $this->get('/cart?add=course:sabre-master-class')->assertRedirect('/cart');
        $this->post('/cart/coupon', ['coupon' => 'welcome10'])->assertRedirect('/cart');
        $this->get('/cart')->assertSee('8,550');
        $this->post('/cart/coupon', ['coupon' => 'OLD5']);
        $this->get('/cart')->assertSee('has expired');
        $this->get('/order/success')->assertSee('Sabre Master Class');
        $this->get('/cart')->assertSee('Your cart is empty');
    }

    public function test_guests_are_sent_to_log_in(): void
    {
        $this->get('/student')->assertRedirect('/login');
        $this->get('/bn/student/orders')->assertRedirect('/bn/login');
    }

    public function test_every_student_state_opens(): void
    {
        foreach (['student', 'completed', 'affiliate'] as $role) {
            foreach (['', '/learning', '/certificates', '/affiliate', '/assignments', '/learning/sabre-master-class/certificate'] as $page) {
                $this->get("/student$page?as=$role")->assertOk();
            }
        }
        foreach (['todo', 'submitted', 'review', 'changes', 'approved'] as $state) {
            $this->get("/student/assignments/sabre-master-class-2?as=student&state=$state")->assertOk();
        }
    }

    public function test_watching_and_submitting_move_progress(): void
    {
        $this->get('/student/learning/visa-processing/certificate?as=student')->assertSee('Watch 10 more lessons');
        $this->post('/student/learning/visa-processing/3/watched')->assertRedirect('/student/learning/visa-processing/4');
        $this->get('/student/learning/visa-processing/certificate')->assertSee('Watch 9 more lessons');
        $this->post('/student/assignments/visa-processing-2')->assertRedirect();
        $this->get('/student/assignments/visa-processing-2')->assertSee('We received your file');
    }

    public function test_unknown_page_is_translated(): void
    {
        $this->get('/bn/nope')->assertNotFound()->assertSee('পেজটি খুঁজে পাওয়া যায়নি');
    }
}
