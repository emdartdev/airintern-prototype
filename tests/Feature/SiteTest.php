<?php

namespace Tests\Feature;

use App\Prototype\AdminSections;
use App\Prototype\AdminStore;
use App\Prototype\State;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SiteTest extends TestCase
{
    /** Files uploaded by a test are removed again. */
    protected function tearDown(): void
    {
        foreach (glob(public_path('uploads/*')) as $file) {
            if (filemtime($file) >= $_SERVER['REQUEST_TIME']) {
                unlink($file);
            }
        }
        parent::tearDown();
    }

    public static function locales(): array
    {
        return [['en'], ['bn'], ['ar'], ['zh']];
    }

    /** Every public page opens in every language and prints no raw language key. */
    #[DataProvider('locales')]
    public function test_pages_open(string $locale): void
    {
        $sample = ['course' => 'visa-processing', 'service' => 'web-development', 'class' => 'group-booking', 'event' => 'visa-mistakes', 'ebook' => 'travel-english', 'person' => 'instructor-1', 'story' => 'visa-files', 'category' => 'gds', 'article' => 'what-is-a-pnr', 'status' => 'failed', 'code' => 'TKA-7K2M-94QX', 'lesson' => 2, 'assignment' => 'visa-processing-1', 'section' => 'notices', 'id' => '1', 'type' => 'course', 'item' => 'sabre-master-class'];
        $this->withSession(['cart' => ['course:sabre-master-class', 'sim:sabre:standard'], 'prototype' => ['role' => str_contains($locale, 'x') ? 'guest' : 'completed']]);
        $count = 0;

        foreach (Route::getRoutes() as $route) {
            $name = $route->getName();
            $prefix = preg_match('/^(bn|ar|zh)\./', (string) $name, $m) ? $m[1] : 'en';
            if (! $name || $prefix !== $locale || ! in_array('GET', $route->methods()) || str_starts_with($route->getActionName(), 'Closure') || str_starts_with($name, 'storage')) {
                continue;
            }
            $change = match (true) { // these need something the sample student owns
                str_ends_with($name, 'student.recording') => ['type' => 'event', 'item' => 'sabre-or-amadeus'], str_ends_with($name, 'student.reader') => ['ebook' => 'gds-command-handbook'], default => [],
            };
            $html = $this->get(route($name, [...Arr::only($sample, $route->parameterNames()), ...$change, ...(str_ends_with($name, 'tracks.show') ? ['course' => 'air-ticketing-visa-specialization'] : []), ...(str_contains($name, 'admin.') ? ['as' => 'admin'] : []), ...(str_contains($name, 'student.') ? ['as' => preg_match('/(join|reader|recording)$/', $name) ? 'student' : 'completed'] : [])]))->assertOk()->getContent();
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
        $this->get('/')->assertSee('Year-end offer:')->assertSee('Every course, one payment');
        $this->withSession(['prototype' => ['notices' => 'off', 'campaign' => 'off']])->get('/')
            ->assertDontSee('Year-end offer:')->assertDontSee('Every course, one payment');
    }

    public function test_campaign_shows_ended_state_after_its_date(): void
    {
        $this->travelTo('2027-02-01 00:01');
        $this->get('/')->assertSee('The All-Access offer has ended')->assertDontSee('Year-end offer:');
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
        $this->get('/verify/TKA-7K2M-94QX')->assertSee('This certificate is real');
        $this->get('/verify/TKA-9RVK-22DN')->assertSee('was cancelled');
        $this->get('/verify/TKA-0000-0000')->assertSee('no certificate with this code');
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

    /** Every admin section lists, opens its forms and survives an empty list. */
    #[DataProvider('locales')]
    public function test_admin_sections_open(string $locale): void
    {
        $this->withSession(['prototype' => ['role' => 'admin']]);
        $p = $locale === 'en' ? '' : "/$locale";
        foreach (array_keys(AdminSections::ICONS) as $name) {
            $section = AdminSections::get($name);
            $urls = ["$p/admin/$name", "$p/admin/$name?state=empty", "$p/admin/$name?q=zzzz"];
            if ($section['create']) {
                $urls[] = "$p/admin/$name/new";
            }
            if ($section['edit'] && ($section['fields'] || in_array($name, ['notices', 'reviews', 'orders', 'messages']))) {
                $urls[] = "$p/admin/$name/".app(AdminStore::class)->rows($name)->keys()->first();
            }
            foreach ($urls as $url) {
                $html = $this->get($url)->assertOk()->getContent();
                $this->assertDoesNotMatchRegularExpression('/[>"]\s*(ui|admin|catalog|info|forms)\.[a-z_.-]+\s*[<"]/', $html, $url);
            }
        }
    }

    public function test_only_admin_opens_admin(): void
    {
        $this->get('/admin/notices')->assertRedirect('/login');
        $this->withSession(['prototype.role' => 'student'])->get('/admin/notices')->assertRedirect('/student');
    }

    private function admin(): static
    {
        return $this->withSession(['prototype' => ['role' => 'admin']]);
    }

    public function test_admin_notice_reaches_the_public_site(): void
    {
        $data = ['format' => 'text', 'type' => 'bar', 'style' => 'urgent', 'text' => ['en' => 'Office closed on Friday', 'bn' => 'শুক্রবার অফিস বন্ধ'], 'starts_at' => '2026-01-01T00:00', 'ends_at' => '2099-01-01T00:00', 'enabled' => 1, 'closable' => 1];
        $this->admin()->post('/admin/notices', [...$data, 'text' => ['en' => '']])->assertSessionHasErrors('text.en');
        $this->post('/admin/notices', [...$data, 'ends_at' => '2025-01-01T00:00'])->assertSessionHasErrors('ends_at');
        $this->post('/admin/notices', $data)->assertSessionHasNoErrors()->assertRedirect('/admin/notices');
        $this->get('/')->assertSee('Office closed on Friday')->assertDontSee('Year-end offer:');
        $this->get('/bn')->assertSee('শুক্রবার অফিস বন্ধ');
        $this->get('/zh')->assertSee('Office closed on Friday');
        $this->put('/admin/notices/4', [...$data, 'text' => ['en' => 'Open again']]);
        $this->get('/')->assertSee('Open again');
        $this->post('/admin/notices/4/off');
        $this->get('/')->assertDontSee('Open again')->assertSee('Year-end offer:');
        $this->delete('/admin/notices/1');
        $this->get('/')->assertDontSee('Year-end offer:');
    }

    /** Saving each form unchanged is valid and keeps the public pages working. */
    public function test_admin_saves_every_form_and_deletes_everything(): void
    {
        $this->admin();
        $public = ['/', '/courses', '/courses/visa-processing', '/master-classes', '/webinars-seminars', '/simulators', '/ebooks', '/resources', '/team', '/success-stories', '/blog', '/all-access', '/faq'];
        foreach (array_keys(AdminSections::ICONS) as $name) {
            $section = AdminSections::get($name);
            foreach (['store', 'update'] as $step) {
                if (! $section['fields'] || ! ($step === 'store' ? $section['create'] : $section['edit'])) {
                    continue;
                }
                $row = app(AdminStore::class)->rows($name)->first();
                $data = [];
                foreach ($section['fields'] as $key => $f) {
                    $options = value($f[1] ?? null);
                    $data[$key] = match ($f[0]) {
                        't4', 't4long', 'lines' => ['en' => 'Test text'], 'agenda' => ['en' => "10:00 One\n11:00 Two"], 'body' => "## Head\nOne\n\nTwo",
                        'select' => array_key_first($options), 'number' => 5, 'toggle' => 1, 'day', 'date' => today()->addDay()->toDateString(), 'time' => '10:00', 'email' => 'a@b.co', 'image' => \Illuminate\Http\UploadedFile::fake()->image('t.png'), 'url' => 'https://example.com/x', 'demo' => 'https://youtu.be/abcdefghijk', 'meeting' => 'https://zoom.us/j/1',
                        'datetime' => $key === 'starts_at' ? '2026-01-01T00:00' : '2099-01-01T00:00', default => 'TEST',
                    };
                }
                $this->{$step === 'store' ? 'post' : 'put'}("/admin/$name".($step === 'store' ? '' : '/'.$row['id']), $data)->assertSessionHasNoErrors()->assertRedirect("/admin/$name");
                if ($see = session('see')) {
                    $this->get($see)->assertOk();
                    $this->get('/admin?as=admin')->assertOk();
                }
            }
        }
        foreach ($public as $url) {
            $this->get($url)->assertOk();
        }
        foreach (array_keys(AdminSections::ICONS) as $name) {
            $section = AdminSections::get($name);
            foreach (app(AdminStore::class)->rows($name) as $row) {
                if ($section['delete'] && ! ($section['linked'] && ! isset($row['added']))) {
                    $this->delete("/admin/$name/".$row['id'])->assertRedirect();
                }
            }
        }
        foreach ([...$public, '/admin', '/student?as=student', '/student/library', '/student?as=completed'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_admin_decisions_reach_student_and_verify_page(): void
    {
        $this->admin()->post('/admin/certificates/TKA-7K2M-94QX/revoke')->assertRedirect();
        $this->get('/verify/TKA-7K2M-94QX')->assertSee(__('info.verify.revoked'));
        $this->post('/admin/reviews/sabre-master-class-3/decision', ['decision' => 'changes'])->assertSessionHasErrors('feedback');
        $this->post('/admin/reviews/sabre-master-class-3/decision', ['decision' => 'changes', 'feedback' => 'Fix the tax line'])->assertRedirect('/admin/reviews');
        $this->get('/student/assignments/sabre-master-class-3?as=student')->assertSee('Fix the tax line');
        $modules = [['title' => ['en' => 'Only module'], 'assignment' => null, 'lessons' => [['title' => ['en' => 'Only lesson'], 'free' => true]]]];
        $this->admin()->post('/admin/courses/visa-processing/curriculum', ['modules' => json_encode($modules)])->assertSessionHasNoErrors();
        $this->get('/courses/visa-processing')->assertSee('Only module')->assertSee('Only lesson');
    }

    public function test_language_follows_the_country_until_the_visitor_chooses(): void
    {
        $this->get('/courses?country=BD')->assertRedirect('/bn/courses')->assertCookie('tka_language', 'bn');
        $this->get('/?country=SA')->assertRedirect('/ar');
        $this->get('/?country=GB')->assertOk();
        $this->withHeaders(['CF-IPCountry' => 'BD'])->get('/ebooks')->assertRedirect('/bn/ebooks');
        $this->get('/ar/ebooks')->assertOk(); // a shared link keeps its language
        $this->get('/prototype')->assertOk();
        $this->withHeaders(['CF-IPCountry' => 'BD', 'referer' => url('/bn/ebooks')])->get('/ebooks')->assertOk()->assertCookie('tka_language', 'en');
        $this->withCookie('tka_language', 'en')->withHeaders(['CF-IPCountry' => 'BD', 'referer' => ''])->get('/ebooks')->assertOk();
    }

    public function test_image_notice_and_uploaded_thumbnail(): void
    {
        $this->get('/')->assertSee('demo/offer-en.webp');
        $this->get('/bn')->assertSee('demo/offer-bn.webp');
        $data = ['format' => 'image', 'type' => 'popup', 'style' => 'info', 'text' => ['en' => 'New batch poster'], 'starts_at' => '2026-01-01T00:00', 'ends_at' => '2099-01-01T00:00', 'enabled' => 1];
        $this->admin()->post('/admin/notices', $data)->assertSessionHasErrors('image');
        $this->post('/admin/notices', [...$data, 'image' => \Illuminate\Http\UploadedFile::fake()->create('x.svg', 5, 'image/svg+xml')])->assertSessionHasErrors('image');
        $this->post('/admin/notices', [...$data, 'image' => \Illuminate\Http\UploadedFile::fake()->image('poster.png')])->assertSessionHasNoErrors();
        $this->get('/')->assertSee('New batch poster')->assertSee('uploads/');
    }

    public function test_links_and_recordings_reach_buyers_only(): void
    {
        foreach (['/courses/sabre-master-class', '/master-classes/reissue-refund-day', '/webinars-seminars/first-job-in-ticketing'] as $url) {
            $this->get($url)->assertOk()->assertDontSee('zoom.us')->assertDontSee('meet.google.com');
        }
        $this->get('/student/live/course/sabre-master-class')->assertRedirect('/login');
        $this->get('/student/live/course/sabre-master-class?as=student')->assertSee('zoom.us');
        $this->get('/student/live/class/group-booking')->assertNotFound();
        $this->get('/student/library/visa-file-guide/3')->assertSee('student@example.com')->assertSee('01700000000');
        $this->get('/student/library/travel-english')->assertNotFound();
        $this->get('/student/live/ebook/visa-file-guide')->assertNotFound(); // no link yet
        $this->withSession(['admin' => ['ebooks' => ['changed' => ['visa-file-guide' => ['meeting_url' => 'https://zoom.us/j/77']]]]])->get('/student/live/ebook/visa-file-guide?as=student')->assertSee('zoom.us/j/77');
    }

    public function test_copying_attempt_is_saved_and_access_can_be_blocked(): void
    {
        $this->withSession(['prototype' => ['role' => 'student']])->postJson('/student/guard', ['type' => 'screenshot', 'item' => 'course:visa-processing'])->assertNoContent();
        $this->postJson('/student/guard', ['type' => 'other', 'item' => 'x'])->assertUnprocessable();
        $this->admin()->get('/admin/security')->assertSee('Sample student');
        $this->post('/admin/licences/L-4F7Q-VSA/block')->assertRedirect();
        $this->get('/student/learning/visa-processing?as=student')->assertRedirect('/student/licences');
    }

    public function test_student_notice_goes_to_students_of_that_course(): void
    {
        $this->admin()->post('/admin/student-notices', ['title' => ['en' => 'Lesson nine is open'], 'text' => ['en' => 'Watch it today'], 'kind' => 'lesson', 'course' => 'travel-accounting', 'in' => today()->toDateString(), 'enabled' => 1])->assertSessionHasNoErrors();
        $this->get('/student/notices?as=completed')->assertSee('Lesson nine is open');
        $this->get('/student/notices?as=student')->assertDontSee('Lesson nine is open');
        $this->get('/?as=guest')->assertDontSee('Lesson nine is open');
    }

    /** Every link on /prototype opens in English and Arabic. */
    #[DataProvider('halves')]
    public function test_prototype_links_open(string $query, int $half): void
    {
        $this->get('/design-system')->assertOk();
        preg_match_all('/href="([^"]+as=[^"]+)"/', $this->get('/prototype'.$query)->assertOk()->getContent(), $found);
        $links = array_values(array_unique(array_map('html_entity_decode', $found[1])));
        $this->assertGreaterThan(120, count($links));
        foreach ($links as $i => $url) {
            if ($i % 2 === $half) {
                $this->followingRedirects()->get($url)->assertOk();
                $this->assertStringEndsNotWith('/login', str_contains($url, 'login') ? '' : request()->path());
            }
        }
    }

    public static function halves(): array
    {
        return [['', 0], ['', 1], ['?lang=ar', 0], ['?lang=ar', 1]];
    }
}
