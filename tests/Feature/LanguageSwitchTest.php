<?php

namespace Tests\Feature;

use App\Models\Profile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LanguageSwitchTest extends TestCase
{
    use RefreshDatabase;

    public function test_bangla_is_the_default_language(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('বিশ্বস্ত ম্যাট্রিমনি');
        $response->assertSee('১০,০০০');
        $this->assertSame('bn', app()->getLocale());
    }

    public function test_user_can_switch_the_whole_site_to_english(): void
    {
        $this->from('/')
            ->get(route('language.switch', 'en'))
            ->assertRedirect('/');

        $this->assertSame('en', session('locale'));

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Trusted matrimony');
        $response->assertSee('Find your');
        $response->assertSee('10,000');
        $response->assertDontSee('বিশ্বস্ত ম্যাট্রিমনি');
    }

    public function test_english_locale_translates_config_labels_and_currency(): void
    {
        Profile::factory()->create(['district' => 'ঢাকা', 'division' => 'ঢাকা']);

        $this->withSession(['locale' => 'en']);

        $this->get(route('profiles.index'))
            ->assertOk()
            ->assertSee('Dhaka')
            ->assertSee('Groom')
            ->assertSee('Bride');

        $this->get(route('membership'))
            ->assertOk()
            ->assertSee('Tk 200')
            ->assertSee('Tk 500');
    }

    public function test_bangla_labels_and_currency_are_used_by_default(): void
    {
        $this->get(route('membership'))
            ->assertOk()
            ->assertSee('২০০ টাকা')
            ->assertSee('৫০০ টাকা');
    }

    public function test_english_validation_messages_are_returned(): void
    {
        $this->withSession(['locale' => 'en']);

        $this->from(route('login'))
            ->post(route('login'), [
                'email' => 'nobody@example.com',
                'password' => 'wrong-password',
            ])
            ->assertSessionHasErrors([
                'email' => 'The provided email and password are incorrect.',
            ]);
    }

    public function test_dates_are_localized(): void
    {
        $this->get(route('privacy'))
            ->assertOk()
            ->assertSee('১ অক্টোবর ২০২৬');

        $this->withSession(['locale' => 'en'])
            ->get(route('privacy'))
            ->assertOk()
            ->assertSee('1 Oct 2026');
    }

    public function test_unsupported_locale_is_rejected(): void
    {
        $this->get(route('language.switch', 'fr'))->assertNotFound();

        $this->assertNull(session('locale'));
    }
}
