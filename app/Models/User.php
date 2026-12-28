<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'is_admin', 'membership_plan', 'membership_expires_at'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'membership_expires_at' => 'datetime',
        ];
    }

    public function profile(): HasOne
    {
        return $this->hasOne(Profile::class);
    }

    public function sentInterests(): HasMany
    {
        return $this->hasMany(Interest::class, 'sender_id');
    }

    public function membershipPayments(): HasMany
    {
        return $this->hasMany(MembershipPayment::class);
    }

    public function unreadMessageCount(): int
    {
        return Message::query()
            ->whereNull('read_at')
            ->where('sender_id', '!=', $this->id)
            ->whereHas('conversation', fn (Builder $query) => $query->forUser($this->id))
            ->count();
    }

    public function isAdmin(): bool
    {
        return (bool) $this->is_admin;
    }

    public function hasActiveMembership(): bool
    {
        return $this->membership_expires_at?->isFuture() ?? false;
    }

    public function membershipPlanName(): ?string
    {
        if (! $this->hasActiveMembership()) {
            return null;
        }

        return config('matrimony.membership_plans.'.$this->membership_plan.'.name');
    }

    public function membershipDaysLeft(): int
    {
        if (! $this->hasActiveMembership()) {
            return 0;
        }

        return max(0, (int) ceil(now()->diffInDays($this->membership_expires_at, false)));
    }
}
