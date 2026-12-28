<?php

namespace Tests\Feature;

use App\Models\MembershipPayment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MembershipPaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_membership_and_admin_pages(): void
    {
        $this->get(route('dashboard.membership'))->assertRedirect(route('login'));
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.payments.index'))->assertRedirect(route('login'));
        $this->get(route('admin.members.index'))->assertRedirect(route('login'));
    }

    public function test_membership_page_lists_paid_plans(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('dashboard.membership'))
            ->assertOk()
            ->assertSee('মাসিক সদস্যপদ')
            ->assertSee('ত্রৈমাসিক সদস্যপদ')
            ->assertSee('২০০')
            ->assertSee('৫০০')
            ->assertDontSee('চিরকালের জন্য');
    }

    public function test_user_can_submit_monthly_payment_and_amount_is_computed_server_side(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('dashboard.membership.store'), [
            'plan' => 'monthly',
            'method' => 'bkash',
            'sender_number' => '01712345678',
            'transaction_id' => 'TXN-TEST-1001',
            'amount' => 1,
        ]);

        $response->assertRedirect(route('dashboard.membership'));
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('membership_payments', [
            'user_id' => $user->id,
            'plan' => 'monthly',
            'amount' => 200,
            'status' => MembershipPayment::STATUS_PENDING,
            'transaction_id' => 'TXN-TEST-1001',
        ]);
    }

    public function test_quarterly_payment_costs_five_hundred_taka(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('dashboard.membership.store'), [
            'plan' => 'quarterly',
            'method' => 'nagad',
            'sender_number' => '01812345678',
            'transaction_id' => 'TXN-TEST-2001',
        ])->assertRedirect(route('dashboard.membership'));

        $this->assertDatabaseHas('membership_payments', [
            'user_id' => $user->id,
            'plan' => 'quarterly',
            'amount' => 500,
        ]);
    }

    public function test_user_cannot_submit_a_second_payment_while_one_is_pending(): void
    {
        $user = User::factory()->create();
        MembershipPayment::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)
            ->post(route('dashboard.membership.store'), [
                'plan' => 'monthly',
                'method' => 'bkash',
                'sender_number' => '01712345678',
                'transaction_id' => 'TXN-TEST-3001',
            ])
            ->assertSessionHas('error');

        $this->assertDatabaseCount('membership_payments', 1);
    }

    public function test_payment_requires_a_valid_mobile_number_and_unique_transaction(): void
    {
        $user = User::factory()->create();
        MembershipPayment::factory()->create(['transaction_id' => 'TXN-DUPLICATE']);

        $this->actingAs($user)
            ->post(route('dashboard.membership.store'), [
                'plan' => 'monthly',
                'method' => 'bkash',
                'sender_number' => '12345',
                'transaction_id' => 'TXN-DUPLICATE',
            ])
            ->assertSessionHasErrors(['sender_number', 'transaction_id']);
    }

    public function test_bank_transfer_accepts_an_account_number_as_sender(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('dashboard.membership.store'), [
                'plan' => 'monthly',
                'method' => 'bank',
                'sender_number' => '1234567890123',
                'transaction_id' => 'TXN-BANK-4001',
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('membership_payments', ['transaction_id' => 'TXN-BANK-4001']);
    }

    public function test_regular_member_cannot_access_the_admin_panel(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.payments.index'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.members.index'))->assertForbidden();
    }

    public function test_owner_can_open_admin_pages(): void
    {
        $owner = User::factory()->admin()->create();
        $member = User::factory()->create(['name' => 'রুমানা আক্তার']);
        $payment = MembershipPayment::factory()->create(['user_id' => $member->id]);

        $this->actingAs($owner)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('অ্যাডমিন প্যানেল')
            ->assertSee($member->name);

        $this->actingAs($owner)
            ->get(route('admin.payments.index'))
            ->assertOk()
            ->assertSee($payment->transaction_id);

        $this->actingAs($owner)
            ->get(route('admin.members.index'))
            ->assertOk()
            ->assertSee($member->name);
    }

    public function test_owner_login_redirects_to_the_admin_panel(): void
    {
        $owner = User::factory()->admin()->create(['email' => 'owner@example.com']);

        $this->post(route('login'), [
            'email' => 'owner@example.com',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($owner);
    }

    public function test_member_is_sent_to_their_dashboard_instead_of_the_blocked_admin_intended_url(): void
    {
        User::factory()->create(['email' => 'member@example.com']);

        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));

        $this->post(route('login'), [
            'email' => 'member@example.com',
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));
    }

    public function test_admin_can_approve_a_payment_and_activate_membership(): void
    {
        $owner = User::factory()->admin()->create();
        $member = User::factory()->create();
        $payment = MembershipPayment::factory()->create([
            'user_id' => $member->id,
            'plan' => 'quarterly',
            'amount' => 500,
        ]);

        $this->actingAs($owner)
            ->patch(route('admin.payments.approve', $payment))
            ->assertRedirect()
            ->assertSessionHas('status');

        $payment->refresh();
        $member->refresh();

        $this->assertSame(MembershipPayment::STATUS_APPROVED, $payment->status);
        $this->assertSame($owner->id, $payment->reviewed_by);
        $this->assertNotNull($payment->reviewed_at);
        $this->assertSame('quarterly', $member->membership_plan);
        $this->assertTrue($member->hasActiveMembership());
        $this->assertEqualsWithDelta(
            now()->addMonths(3)->timestamp,
            $member->membership_expires_at->timestamp,
            5,
        );
    }

    public function test_approving_extends_an_existing_membership_instead_of_resetting_it(): void
    {
        $owner = User::factory()->admin()->create();
        $member = User::factory()->create([
            'membership_plan' => 'monthly',
            'membership_expires_at' => now()->addDays(10),
        ]);
        $payment = MembershipPayment::factory()->create(['user_id' => $member->id, 'plan' => 'monthly']);

        $this->actingAs($owner)->patch(route('admin.payments.approve', $payment));

        $this->assertTrue($member->refresh()->membership_expires_at->greaterThan(now()->addMonths(1)));
    }

    public function test_admin_can_reject_a_payment_with_a_note(): void
    {
        $owner = User::factory()->admin()->create();
        $member = User::factory()->create();
        $payment = MembershipPayment::factory()->create(['user_id' => $member->id]);

        $this->actingAs($owner)
            ->patch(route('admin.payments.reject', $payment), [
                'admin_note' => 'ট্রানজেকশন আইডি মেলেনি।',
            ])
            ->assertRedirect()
            ->assertSessionHas('status');

        $payment->refresh();
        $member->refresh();

        $this->assertSame(MembershipPayment::STATUS_REJECTED, $payment->status);
        $this->assertSame('ট্রানজেকশন আইডি মেলেনি।', $payment->admin_note);
        $this->assertFalse($member->hasActiveMembership());
    }

    public function test_processed_payment_cannot_be_approved_twice(): void
    {
        $owner = User::factory()->admin()->create();
        $payment = MembershipPayment::factory()->approved()->create();

        $this->actingAs($owner)
            ->patch(route('admin.payments.approve', $payment))
            ->assertSessionHas('error');

        $this->assertSame(MembershipPayment::STATUS_APPROVED, $payment->refresh()->status);
    }
}
