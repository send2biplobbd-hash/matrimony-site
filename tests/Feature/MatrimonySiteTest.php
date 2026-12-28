<?php

namespace Tests\Feature;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MatrimonySiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_lists_featured_profiles_and_stats(): void
    {
        $profiles = Profile::factory()->count(7)->create();

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee(config('matrimony.brand'));
        $response->assertSee($profiles->first()->name);
    }

    public function test_profiles_page_can_filter_by_gender_and_district(): void
    {
        $bride = Profile::factory()->create([
            'name' => 'সাদিয়া আফরিন',
            'gender' => 'female',
            'district' => 'ঢাকা',
            'division' => 'ঢাকা',
        ]);

        $groom = Profile::factory()->create([
            'name' => 'রাকিব হাসান',
            'gender' => 'male',
            'district' => 'চট্টগ্রাম',
            'division' => 'চট্টগ্রাম',
        ]);

        $response = $this->get(route('profiles.index', [
            'gender' => 'female',
            'district' => 'ঢাকা',
        ]));

        $response->assertOk();
        $response->assertSee($bride->name);
        $response->assertDontSee($groom->name);
    }

    public function test_profile_page_increments_views_and_shows_details(): void
    {
        $profile = Profile::factory()->create(['views' => 4]);

        $response = $this->get(route('profiles.show', $profile));

        $response->assertOk();
        $response->assertSee($profile->name);
        $this->assertSame(5, $profile->refresh()->views);
    }

    public function test_guest_is_redirected_from_dashboard(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_user_can_register_and_receives_a_profile(): void
    {
        $response = $this->post(route('register'), [
            'name' => 'নওশাদ আহমেদ',
            'email' => 'nowshad@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'gender' => 'male',
            'date_of_birth' => now()->subYears(28)->format('Y-m-d'),
            'marital_status' => 'unmarried',
            'religion' => 'ইসলাম',
            'height_cm' => 175,
            'district' => 'ঢাকা',
            'phone' => '01712345678',
            'education_level' => 'স্নাতকোত্তর',
            'education' => 'এমবিএ, ঢাকা বিশ্ববিদ্যালয়',
            'occupation' => 'ব্যাংক কর্মকর্তা',
            'monthly_income' => 60000,
            'about' => 'পরিবারপ্রেমী ও কর্মঠ।',
            'terms' => '1',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();

        $this->assertDatabaseHas('users', ['email' => 'nowshad@example.com']);
        $this->assertDatabaseHas('profiles', [
            'name' => 'নওশাদ আহমেদ',
            'district' => 'ঢাকা',
            'division' => 'ঢাকা',
            'phone' => '01712345678',
        ]);
    }

    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create(['email' => 'member@example.com']);

        $response = $this->post(route('login'), [
            'email' => 'member@example.com',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_interest_can_be_sent_and_withdrawn(): void
    {
        $sender = User::factory()->create();
        $sender->profile()->create(Profile::factory()->make()->toArray());

        $target = Profile::factory()->create();

        $this->actingAs($sender)
            ->post(route('profiles.interest', $target))
            ->assertRedirect();

        $this->assertDatabaseHas('interests', [
            'sender_id' => $sender->id,
            'profile_id' => $target->id,
        ]);

        $this->actingAs($sender)
            ->post(route('profiles.interest', $target))
            ->assertRedirect();

        $this->assertDatabaseMissing('interests', [
            'sender_id' => $sender->id,
            'profile_id' => $target->id,
        ]);
    }

    public function test_user_cannot_send_interest_to_own_profile(): void
    {
        $user = User::factory()->create();
        $profile = $user->profile()->create(Profile::factory()->make()->toArray());

        $this->actingAs($user)
            ->post(route('profiles.interest', $profile))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('interests', 0);
    }

    public function test_dashboard_shows_profile_summary(): void
    {
        $user = User::factory()->create(['name' => 'ফারহানা ইয়াসমিন']);
        $user->profile()->create(Profile::factory()->make(['name' => 'ফারহানা ইয়াসমিন'])->toArray());

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('ফারহানা');
    }

    public function test_user_can_update_their_profile(): void
    {
        $user = User::factory()->create(['name' => 'পুরনো নাম']);
        $profile = $user->profile()->create(Profile::factory()->make(['name' => 'পুরনো নাম'])->toArray());

        $response = $this->actingAs($user)->patch(route('dashboard.profile.update'), [
            'name' => 'নতুন নাম',
            'gender' => 'female',
            'date_of_birth' => now()->subYears(29)->format('Y-m-d'),
            'marital_status' => 'unmarried',
            'religion' => 'ইসলাম',
            'height_cm' => 162,
            'district' => 'চট্টগ্রাম',
            'phone' => '01898765432',
            'education_level' => 'স্নাতকোত্তর',
            'education' => 'এমএসএস, চট্টগ্রাম বিশ্ববিদ্যালয়',
            'occupation' => 'শিক্ষক',
            'monthly_income' => 45000,
            'about' => 'পরিবার ও কর্মজীবনে ভারসাম্যপূর্ণ।',
            'father_occupation' => 'অবসরপ্রাপ্ত সরকারি কর্মচারী',
            'mother_occupation' => 'গৃহিণী',
            'siblings' => 2,
            'partner_age_min' => 28,
            'partner_age_max' => 36,
            'partner_education' => 'স্নাতক',
            'partner_expectations' => 'দায়িত্বশীল ও পরিবারমুখী জীবনসঙ্গী।',
        ]);

        $response->assertRedirect(route('dashboard.profile.edit'));
        $response->assertSessionHas('status');

        $profile->refresh();
        $this->assertSame('নতুন নাম', $profile->name);
        $this->assertSame('চট্টগ্রাম', $profile->division);
        $this->assertSame('01898765432', $profile->phone);
        $this->assertSame('নতুন নাম', $user->refresh()->name);
    }

    public function test_profile_update_rejects_underage_member(): void
    {
        $user = User::factory()->create();
        $user->profile()->create(Profile::factory()->make()->toArray());

        $this->actingAs($user)
            ->patch(route('dashboard.profile.update'), [
                'name' => $user->name,
                'gender' => 'male',
                'date_of_birth' => now()->subYears(16)->format('Y-m-d'),
                'marital_status' => 'unmarried',
                'religion' => 'ইসলাম',
                'height_cm' => 170,
                'district' => 'ঢাকা',
                'phone' => '01712345678',
                'education_level' => 'স্নাতক',
                'education' => 'ঢাকা বিশ্ববিদ্যালয়',
                'occupation' => 'শিক্ষার্থী',
            ])
            ->assertSessionHasErrors('date_of_birth');
    }

    public function test_contact_message_is_stored(): void
    {
        $response = $this->post(route('contact.store'), [
            'name' => 'মেহেদী হাসান',
            'email' => 'mehedi@example.com',
            'phone' => '01812345678',
            'subject' => 'সদস্যপদ সম্পর্কে প্রশ্ন',
            'message' => 'প্রিমিয়াম সদস্যপদের বিস্তারিত জানতে চাই।',
        ]);

        $response->assertRedirect(route('contact'));

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'mehedi@example.com',
            'subject' => 'সদস্যপদ সম্পর্কে প্রশ্ন',
        ]);
    }

    public function test_static_pages_are_reachable(): void
    {
        foreach (['about', 'membership', 'contact', 'terms', 'privacy'] as $page) {
            $this->get("/{$page}")->assertOk();
        }
    }
}
