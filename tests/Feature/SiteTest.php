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
        $sample = ['course' => 'sabre-master-class', 'service' => 'web-development'];
        $count = 0;

        foreach (Route::getRoutes() as $route) {
            $name = $route->getName();
            $prefix = preg_match('/^(bn|ar|zh)\./', (string) $name, $m) ? $m[1] : 'en';
            if (! $name || $prefix !== $locale || ! in_array('GET', $route->methods()) || str_starts_with($route->getActionName(), 'Closure') || str_starts_with($name, 'storage')) {
                continue;
            }
            $html = $this->get(route($name, Arr::only($sample, $route->parameterNames())))->assertOk()->getContent();
            $this->assertDoesNotMatchRegularExpression('/>\s*(ui|home|course|courses|pages)\.[a-z_.-]+\s*</', $html, $name);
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

    public function test_unknown_page_is_translated(): void
    {
        $this->get('/bn/nope')->assertNotFound()->assertSee('পেজটি খুঁজে পাওয়া যায়নি');
    }
}
