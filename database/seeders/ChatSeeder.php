<?php

namespace Database\Seeders;

use App\Models\Conversation;
use App\Models\User;
use Illuminate\Database\Seeder;

class ChatSeeder extends Seeder
{
    /**
     * Seed a few demo conversations for the demo member.
     */
    public function run(): void
    {
        $demo = User::query()->where('email', 'demo@jibonsongi.test')->first();

        if (! $demo) {
            return;
        }

        $threads = [
            [
                'email' => 'farhana@jibonsongi.test',
                'messages' => [
                    ['from' => 'peer', 'minutes' => 190, 'read' => true, 'body' => 'আসসালামু আলাইকুম, আপনার প্রোফাইল দেখলাম। পরিবার সম্পর্কে একটু জানতে পারি?'],
                    ['from' => 'demo', 'minutes' => 178, 'read' => true, 'body' => 'ওয়ালাইকুম আসসালাম। ধন্যবাদ। আমার পরিবার ঢাকায় থাকে, বাবা অবসরপ্রাপ্ত সরকারি কর্মচারী।'],
                    ['from' => 'peer', 'minutes' => 12, 'read' => false, 'body' => 'জাযাকাল্লাহ। আমার পরিবারের পটভূমিও প্রায় একই রকম। কবে কথা বলা সুবিধা হবে?'],
                ],
            ],
            [
                'email' => 'nusrat@jibonsongi.test',
                'messages' => [
                    ['from' => 'demo', 'minutes' => 1440, 'read' => true, 'body' => 'আপনার শিক্ষা ও কর্মজীবন সম্পর্কে পড়লাম, বেশ ভালো লাগল।'],
                    ['from' => 'peer', 'minutes' => 1425, 'read' => true, 'body' => 'ধন্যবাদ। আপনার প্রোফাইলও দেখেছি, শুভকামনা রইল।'],
                ],
            ],
        ];

        foreach ($threads as $thread) {
            $peer = User::query()->where('email', $thread['email'])->first();

            if (! $peer) {
                continue;
            }

            $conversation = Conversation::between($demo, $peer);

            if ($conversation->messages()->exists()) {
                continue;
            }

            $latestMinutes = 0;

            foreach ($thread['messages'] as $row) {
                $sender = $row['from'] === 'demo' ? $demo : $peer;
                $createdAt = now()->subMinutes($row['minutes']);

                $message = $conversation->messages()->create([
                    'sender_id' => $sender->id,
                    'body' => $row['body'],
                    'read_at' => $row['read'] ? $createdAt->copy()->addMinutes(1) : null,
                ]);

                $message->forceFill(['created_at' => $createdAt, 'updated_at' => $createdAt])->saveQuietly();
                $latestMinutes = max($latestMinutes, (int) $row['minutes']);
            }

            $conversation->forceFill([
                'last_message_at' => $latestMinutes > 0 ? now()->subMinutes($latestMinutes) : now(),
            ])->saveQuietly();
        }
    }
}
