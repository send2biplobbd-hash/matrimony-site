<?php

namespace App\Http\Controllers;

use App\Models\Call;
use App\Models\Conversation;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CallController extends Controller
{
    public function store(Request $request, User $user): RedirectResponse
    {
        $caller = $request->user();

        abort_if($caller->id === $user->id, 403);

        $data = $request->validate([
            'type' => ['required', Rule::in([Call::TYPE_AUDIO, Call::TYPE_VIDEO])],
        ]);

        $conversation = Conversation::between($caller, $user);

        $existing = Call::query()
            ->where('conversation_id', $conversation->id)
            ->ongoing()
            ->latest('id')
            ->first();

        if ($existing) {
            return redirect()->route('calls.show', $existing);
        }

        $call = Call::query()->create([
            'conversation_id' => $conversation->id,
            'caller_id' => $caller->id,
            'receiver_id' => $user->id,
            'type' => $data['type'],
            'status' => Call::STATUS_RINGING,
        ]);

        return redirect()->route('calls.show', $call);
    }

    public function show(Request $request, Call $call): View|RedirectResponse
    {
        $user = $request->user();

        abort_unless($call->hasParticipant($user), 403);

        if ($call->isFinished()) {
            return redirect()
                ->route('messages.show', $call->conversation_id)
                ->with('error', __('এই কলটি ইতিমধ্যে শেষ হয়েছে।'));
        }

        $peer = $call->caller_id === $user->id ? $call->receiver : $call->caller;
        $peer->loadMissing('profile');

        return view('calls.show', [
            'call' => $call,
            'peer' => $peer,
            'isCaller' => $call->caller_id === $user->id,
        ]);
    }

    public function incoming(Request $request): JsonResponse
    {
        $user = $request->user();

        Call::query()
            ->where('status', Call::STATUS_RINGING)
            ->where('created_at', '<', now()->subMinute())
            ->update(['status' => Call::STATUS_MISSED, 'ended_at' => now()]);

        $calls = Call::query()
            ->where('receiver_id', $user->id)
            ->where('status', Call::STATUS_RINGING)
            ->with('caller.profile')
            ->latest('id')
            ->take(3)
            ->get()
            ->map(fn (Call $call): array => [
                'id' => $call->id,
                'type' => $call->type,
                'type_label' => __($call->typeLabel()),
                'caller_name' => $call->caller->name,
                'caller_code' => $call->caller->profile?->profile_code,
                'accept_url' => route('calls.show', $call),
                'decline_url' => route('calls.decline', $call),
            ]);

        return response()->json([
            'calls' => $calls,
            'csrf' => csrf_token(),
        ]);
    }

    public function signal(Request $request, Call $call): JsonResponse
    {
        $user = $request->user();

        abort_unless($call->hasParticipant($user), 403);
        abort_if($call->isFinished(), 422);

        $data = $request->validate([
            'type' => ['required', Rule::in(['offer', 'answer', 'candidate'])],
            'payload' => ['required', 'array'],
        ]);

        if ($data['type'] === 'offer') {
            abort_unless($call->caller_id === $user->id, 403);
        }

        if ($data['type'] === 'answer') {
            abort_unless($call->receiver_id === $user->id, 403);

            if (! $call->answered_at) {
                $call->forceFill([
                    'status' => Call::STATUS_ACTIVE,
                    'answered_at' => now(),
                ])->save();
            }
        }

        $signal = $call->signals()->create([
            'sender_id' => $user->id,
            'type' => $data['type'],
            'payload' => $data['payload'],
        ]);

        return response()->json([
            'ok' => true,
            'id' => $signal->id,
            'status' => $call->status,
        ]);
    }

    public function poll(Request $request, Call $call): JsonResponse
    {
        $user = $request->user();

        abort_unless($call->hasParticipant($user), 403);

        $after = max(0, (int) $request->query('after', 0));

        $call->refresh();

        $signals = $call->signals()
            ->where('id', '>', $after)
            ->where('sender_id', '!=', $user->id)
            ->orderBy('id')
            ->get(['id', 'type', 'payload']);

        return response()->json([
            'status' => $call->status,
            'answered_at' => $call->answered_at?->toIso8601String(),
            'signals' => $signals,
        ]);
    }

    public function decline(Request $request, Call $call): JsonResponse|RedirectResponse
    {
        abort_unless($call->receiver_id === $request->user()->id, 403);

        if ($call->status === Call::STATUS_RINGING) {
            $call->forceFill([
                'status' => Call::STATUS_DECLINED,
                'ended_at' => now(),
            ])->save();
        }

        return $request->wantsJson()
            ? response()->json(['ok' => true])
            : back()->with('status', __('কলটি প্রত্যাখ্যান করা হয়েছে।'));
    }

    public function end(Request $request, Call $call): JsonResponse|RedirectResponse
    {
        abort_unless($call->hasParticipant($request->user()), 403);

        if (! $call->isFinished()) {
            $call->forceFill([
                'status' => $call->status === Call::STATUS_RINGING ? Call::STATUS_MISSED : Call::STATUS_ENDED,
                'ended_at' => now(),
            ])->save();
        }

        return $request->wantsJson()
            ? response()->json(['ok' => true, 'status' => $call->status])
            : redirect()
                ->route('messages.show', $call->conversation_id)
                ->with('status', __('কলটি শেষ হয়েছে।'));
    }
}
