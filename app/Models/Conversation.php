<?php

namespace App\Models;

use Database\Factories\ConversationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['user_one_id', 'user_two_id', 'last_message_at'])]
class Conversation extends Model
{
    /** @use HasFactory<ConversationFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'last_message_at' => 'datetime',
        ];
    }

    public function userOne(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_one_id');
    }

    public function userTwo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_two_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    public function latestMessage(): HasOne
    {
        return $this->hasOne(Message::class)->latestOfMany();
    }

    public function scopeForUser(Builder $query, int $userId): void
    {
        $query->where(function (Builder $query) use ($userId): void {
            $query->where('user_one_id', $userId)
                ->orWhere('user_two_id', $userId);
        });
    }

    public static function between(User $first, User $second): self
    {
        $ids = [$first->id, $second->id];
        sort($ids);

        return static::query()->firstOrCreate([
            'user_one_id' => $ids[0],
            'user_two_id' => $ids[1],
        ]);
    }

    public function hasParticipant(User $user): bool
    {
        return $user->id === $this->user_one_id || $user->id === $this->user_two_id;
    }

    public function otherUser(User $user): User
    {
        return $user->id === $this->user_one_id ? $this->userTwo : $this->userOne;
    }

    public function touchLastMessage(): void
    {
        $this->forceFill(['last_message_at' => now()])->saveQuietly();
    }
}
