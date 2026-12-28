<?php

namespace Tests\Feature;

use App\Models\Call;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MessageCallTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_messages_and_calls(): void
    {
        $this->get(route('messages.index'))->assertRedirect(route('login'));
        $this->get(route('calls.incoming'))->assertRedirect(route('login'));
    }

    public function test_starting_a_conversation_is_idempotent(): void
    {
        $first = User::factory()->create();
        $second = User::factory()->create();

        $this->actingAs($first)
            ->post(route('messages.start', $second))
            ->assertRedirect();

        $this->actingAs($second)
            ->post(route('messages.start', $first))
            ->assertRedirect();

        $this->assertDatabaseCount('conversations', 1);
        $this->assertSame($first->id, Conversation::query()->firstOrFail()->user_one_id);
    }

    public function test_user_cannot_start_a_conversation_with_themselves(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('messages.start', $user))
            ->assertForbidden();
    }

    public function test_participant_can_send_messages_and_poll_new_ones(): void
    {
        $sender = User::factory()->create();
        $receiver = User::factory()->create();
        $conversation = Conversation::between($sender, $receiver);

        $this->actingAs($sender)
            ->postJson(route('messages.store', $conversation), ['body' => 'আসসালামু আলাইকুম'])
            ->assertOk()
            ->assertJsonPath('message.body', 'আসসালামু আলাইকুম');

        $conversation->refresh();
        $this->assertNotNull($conversation->last_message_at);

        $firstId = $conversation->messages()->value('id');

        $this->actingAs($receiver)
            ->postJson(route('messages.store', $conversation), ['body' => 'ওয়ালাইকুম সালাম'])
            ->assertOk();

        $this->actingAs($sender)
            ->getJson(route('messages.poll', ['conversation' => $conversation, 'after' => $firstId]))
            ->assertOk()
            ->assertJsonCount(1, 'messages')
            ->assertJsonPath('messages.0.body', 'ওয়ালাইকুম সালাম');
    }

    public function test_outside_users_cannot_read_or_write_a_conversation(): void
    {
        $conversation = Conversation::factory()->create();
        $outsider = User::factory()->create();

        $this->actingAs($outsider)->get(route('messages.show', $conversation))->assertForbidden();
        $this->actingAs($outsider)->getJson(route('messages.poll', $conversation))->assertForbidden();
        $this->actingAs($outsider)
            ->postJson(route('messages.store', $conversation), ['body' => 'অনুপ্রবেশ'])
            ->assertForbidden();
    }

    public function test_opening_a_thread_marks_incoming_messages_as_read(): void
    {
        $user = User::factory()->create();
        $peer = User::factory()->create();
        $conversation = Conversation::between($user, $peer);
        $message = Message::factory()->for($conversation)->create(['sender_id' => $peer->id]);
        $ownMessage = Message::factory()->for($conversation)->create(['sender_id' => $user->id]);

        $this->actingAs($user)
            ->get(route('messages.show', $conversation))
            ->assertOk();

        $this->assertNotNull($message->fresh()->read_at);
        $this->assertNull($ownMessage->fresh()->read_at);
    }

    public function test_inbox_counts_unread_messages_from_the_peer(): void
    {
        $user = User::factory()->create();
        $peer = User::factory()->create();
        $conversation = Conversation::between($user, $peer);
        Message::factory()->count(2)->for($conversation)->create(['sender_id' => $peer->id]);
        Message::factory()->for($conversation)->create(['sender_id' => $user->id]);

        $this->assertSame(2, $user->unreadMessageCount());

        $response = $this->actingAs($user)
            ->get(route('messages.index'))
            ->assertOk()
            ->assertSee($peer->name);

        $this->assertSame(2, $response->viewData('conversations')->first()->unread_count);
    }

    public function test_starting_a_call_creates_a_ringing_call_and_reuses_an_ongoing_one(): void
    {
        $caller = User::factory()->create();
        $receiver = User::factory()->create();

        $response = $this->actingAs($caller)->post(route('calls.start', $receiver), ['type' => 'audio']);

        $this->assertDatabaseHas('calls', [
            'caller_id' => $caller->id,
            'receiver_id' => $receiver->id,
            'type' => 'audio',
            'status' => Call::STATUS_RINGING,
        ]);

        $call = Call::query()->firstOrFail();
        $response->assertRedirect(route('calls.show', $call));

        $this->actingAs($caller)
            ->post(route('calls.start', $receiver), ['type' => 'video'])
            ->assertRedirect(route('calls.show', $call));

        $this->assertDatabaseCount('calls', 1);
    }

    public function test_call_type_must_be_audio_or_video(): void
    {
        $caller = User::factory()->create();
        $receiver = User::factory()->create();

        $this->actingAs($caller)
            ->post(route('calls.start', $receiver), ['type' => 'telepathy'])
            ->assertSessionHasErrors('type');

        $this->assertDatabaseCount('calls', 0);
    }

    public function test_incoming_calls_only_list_ringing_calls_for_the_receiver_and_expire_stale_ones(): void
    {
        $receiver = User::factory()->create();
        $other = User::factory()->create();
        $caller = User::factory()->create();

        $fresh = Call::factory()->create(['receiver_id' => $receiver->id, 'caller_id' => $caller->id]);
        $stale = Call::factory()->create([
            'receiver_id' => $receiver->id,
            'caller_id' => $caller->id,
            'created_at' => now()->subMinutes(2),
        ]);
        Call::factory()->create(['receiver_id' => $other->id, 'caller_id' => $caller->id]);

        $this->actingAs($receiver)
            ->getJson(route('calls.incoming'))
            ->assertOk()
            ->assertJsonCount(1, 'calls')
            ->assertJsonPath('calls.0.id', $fresh->id)
            ->assertJsonPath('calls.0.type_label', $fresh->typeLabel());

        $this->assertSame(Call::STATUS_MISSED, $stale->fresh()->status);
    }

    public function test_receiver_answer_activates_the_call_but_caller_cannot_answer(): void
    {
        $call = Call::factory()->create();

        $this->actingAs($call->caller)
            ->postJson(route('calls.signal', $call), [
                'type' => 'answer',
                'payload' => ['type' => 'answer', 'sdp' => 'v=0'],
            ])
            ->assertForbidden();

        $this->actingAs($call->receiver)
            ->postJson(route('calls.signal', $call), [
                'type' => 'answer',
                'payload' => ['type' => 'answer', 'sdp' => 'v=0'],
            ])
            ->assertOk()
            ->assertJsonPath('status', Call::STATUS_ACTIVE);

        $call->refresh();
        $this->assertSame(Call::STATUS_ACTIVE, $call->status);
        $this->assertNotNull($call->answered_at);

        $this->assertDatabaseHas('call_signals', [
            'call_id' => $call->id,
            'sender_id' => $call->receiver_id,
            'type' => 'answer',
        ]);
    }

    public function test_only_the_caller_may_send_an_offer(): void
    {
        $call = Call::factory()->create();

        $this->actingAs($call->receiver)
            ->postJson(route('calls.signal', $call), [
                'type' => 'offer',
                'payload' => ['type' => 'offer', 'sdp' => 'v=0'],
            ])
            ->assertForbidden();

        $this->actingAs($call->caller)
            ->postJson(route('calls.signal', $call), [
                'type' => 'offer',
                'payload' => ['type' => 'offer', 'sdp' => 'v=0'],
            ])
            ->assertOk();
    }

    public function test_call_poll_returns_signals_from_the_peer_only(): void
    {
        $call = Call::factory()->create();
        $call->signals()->create([
            'sender_id' => $call->caller_id,
            'type' => 'offer',
            'payload' => ['type' => 'offer', 'sdp' => 'v=0'],
        ]);
        $call->signals()->create([
            'sender_id' => $call->receiver_id,
            'type' => 'candidate',
            'payload' => ['candidate' => 'abc'],
        ]);

        $this->actingAs($call->receiver)
            ->getJson(route('calls.poll', $call))
            ->assertOk()
            ->assertJsonCount(1, 'signals')
            ->assertJsonPath('signals.0.type', 'offer');

        $outsider = User::factory()->create();
        $this->actingAs($outsider)->getJson(route('calls.poll', $call))->assertForbidden();
    }

    public function test_receiver_can_decline_a_ringing_call(): void
    {
        $call = Call::factory()->create();
        $outsider = User::factory()->create();

        $this->actingAs($outsider)
            ->postJson(route('calls.decline', $call))
            ->assertForbidden();

        $this->actingAs($call->receiver)
            ->postJson(route('calls.decline', $call))
            ->assertOk();

        $call->refresh();
        $this->assertSame(Call::STATUS_DECLINED, $call->status);
        $this->assertNotNull($call->ended_at);
    }

    public function test_ending_a_call_marks_ringing_as_missed_and_active_as_ended(): void
    {
        $ringing = Call::factory()->create();
        $active = Call::factory()->active()->create();

        $this->actingAs($ringing->caller)
            ->postJson(route('calls.end', $ringing))
            ->assertOk()
            ->assertJsonPath('status', Call::STATUS_MISSED);

        $this->actingAs($active->receiver)
            ->postJson(route('calls.end', $active))
            ->assertOk()
            ->assertJsonPath('status', Call::STATUS_ENDED);

        $this->assertNotNull($ringing->fresh()->ended_at);
        $this->assertNotNull($active->fresh()->ended_at);
    }

    public function test_finished_call_screen_redirects_to_the_conversation(): void
    {
        $call = Call::factory()->ended()->create();

        $this->actingAs($call->caller)
            ->get(route('calls.show', $call))
            ->assertRedirect(route('messages.show', $call->conversation_id));
    }

    public function test_call_screen_is_visible_to_participants_only(): void
    {
        $call = Call::factory()->create();
        $outsider = User::factory()->create();

        $this->actingAs($call->caller)->get(route('calls.show', $call))->assertOk();
        $this->actingAs($outsider)->get(route('calls.show', $call))->assertForbidden();
    }

    public function test_profile_page_offers_message_and_call_actions_to_members(): void
    {
        $viewer = User::factory()->create();
        $profileOwner = User::factory()->create();
        $profile = Profile::factory()->create(['user_id' => $profileOwner->id]);

        $response = $this->actingAs($viewer)->get(route('profiles.show', $profile));

        $response->assertOk()
            ->assertSee('বার্তা পাঠান')
            ->assertSee('অডিও কল')
            ->assertSee('ভিডিও কল')
            ->assertSee(route('messages.start', $profile->user), false);
    }
}
