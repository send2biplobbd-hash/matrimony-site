<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $conversations = Conversation::query()
            ->forUser($user->id)
            ->with(['userOne', 'userTwo', 'latestMessage'])
            ->withCount(['messages as unread_count' => fn ($query) => $query
                ->where('sender_id', '!=', $user->id)
                ->whereNull('read_at')])
            ->orderByRaw('COALESCE(last_message_at, created_at) DESC')
            ->get();

        return view('messages.index', compact('conversations'));
    }

    public function start(Request $request, User $user): RedirectResponse
    {
        abort_if($request->user()->id === $user->id, 403);

        $conversation = Conversation::between($request->user(), $user);

        return redirect()->route('messages.show', $conversation);
    }

    public function show(Request $request, Conversation $conversation): View
    {
        $user = $request->user();

        abort_unless($conversation->hasParticipant($user), 403);

        $conversation->load(['userOne', 'userTwo']);

        $this->markRead($conversation, $user);

        $messages = $conversation->messages()
            ->with('sender')
            ->latest('id')
            ->limit(200)
            ->get()
            ->reverse()
            ->values();

        $peer = $conversation->otherUser($user);
        $peer->loadMissing('profile');

        return view('messages.show', compact('conversation', 'messages', 'peer'));
    }

    public function store(Request $request, Conversation $conversation): RedirectResponse|JsonResponse
    {
        $user = $request->user();

        abort_unless($conversation->hasParticipant($user), 403);

        $data = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ], [
            'body.required' => __('বার্তা লিখুন।'),
            'body.max' => __('বার্তা ২০০০ অক্ষরের বেশি হতে পারবে না।'),
        ]);

        $message = $conversation->messages()->create([
            'sender_id' => $user->id,
            'body' => $data['body'],
        ]);

        $conversation->touchLastMessage();

        if ($request->wantsJson()) {
            return response()->json(['message' => $message->chatPayload()]);
        }

        return redirect()->route('messages.show', $conversation);
    }

    public function poll(Request $request, Conversation $conversation): JsonResponse
    {
        $user = $request->user();

        abort_unless($conversation->hasParticipant($user), 403);

        $after = max(0, (int) $request->query('after', 0));

        $messages = $conversation->messages()
            ->where('id', '>', $after)
            ->orderBy('id')
            ->limit(50)
            ->get()
            ->map(fn (Message $message): array => $message->chatPayload());

        $this->markRead($conversation, $user);

        return response()->json(['messages' => $messages]);
    }

    private function markRead(Conversation $conversation, User $user): void
    {
        $conversation->messages()
            ->where('sender_id', '!=', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }
}
