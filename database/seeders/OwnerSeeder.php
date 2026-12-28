<?php

namespace Database\Seeders;

use App\Models\MembershipPayment;
use App\Models\User;
use Illuminate\Database\Seeder;

class OwnerSeeder extends Seeder
{
    public function run(): void
    {
        $owner = User::updateOrCreate(
            ['email' => 'owner@jibonsongi.test'],
            [
                'name' => 'সাইট মালিক',
                'password' => 'password',
                'is_admin' => true,
            ],
        );

        $demo = User::query()->where('email', 'demo@jibonsongi.test')->first();

        if ($demo && blank($demo->membership_expires_at)) {
            $demo->update([
                'membership_plan' => 'monthly',
                'membership_expires_at' => now()->addDays(18),
            ]);

            $demo->membershipPayments()->create([
                'plan' => 'monthly',
                'amount' => 200,
                'method' => 'bkash',
                'sender_number' => '01711000119',
                'transaction_id' => 'DEMO-BKASH-1001',
                'status' => MembershipPayment::STATUS_APPROVED,
                'reviewed_at' => now()->subDays(12),
                'reviewed_by' => $owner->id,
            ]);
        }

        $pending = [
            ['email' => 'farhana@jibonsongi.test', 'plan' => 'quarterly', 'method' => 'nagad', 'transaction' => 'DEMO-NAGAD-2001'],
            ['email' => 'nusrat@jibonsongi.test', 'plan' => 'monthly', 'method' => 'bkash', 'transaction' => 'DEMO-BKASH-2002'],
        ];

        foreach ($pending as $row) {
            $user = User::query()->where('email', $row['email'])->first();

            if (! $user) {
                continue;
            }

            MembershipPayment::query()->firstOrCreate(
                ['transaction_id' => $row['transaction']],
                [
                    'user_id' => $user->id,
                    'plan' => $row['plan'],
                    'amount' => (int) config('matrimony.membership_plans.'.$row['plan'].'.amount'),
                    'method' => $row['method'],
                    'sender_number' => $user->profile?->phone ?? '01711000101',
                    'status' => MembershipPayment::STATUS_PENDING,
                ],
            );
        }
    }
}
