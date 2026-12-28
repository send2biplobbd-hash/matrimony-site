<?php

namespace App\Models;

use Database\Factories\CallFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'conversation_id',
    'caller_id',
    'receiver_id',
    'type',
    'status',
    'answered_at',
    'ended_at',
])]
class Call extends Model
{
    /** @use HasFactory<CallFactory> */
    use HasFactory;

    public const TYPE_AUDIO = 'audio';

    public const TYPE_VIDEO = 'video';

    public const STATUS_RINGING = 'ringing';

    public const STATUS_ACTIVE = 'active';

    public const STATUS_ENDED = 'ended';

    public const STATUS_DECLINED = 'declined';

    public const STATUS_MISSED = 'missed';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'answered_at' => 'datetime',
            'ended_at' => 'datetime',
        ];
    }

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }

    public function caller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'caller_id');
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    public function signals(): HasMany
    {
        return $this->hasMany(CallSignal::class);
    }

    public function scopeOngoing(Builder $query): void
    {
        $query->whereIn('status', [self::STATUS_RINGING, self::STATUS_ACTIVE]);
    }

    public function hasParticipant(User $user): bool
    {
        return $user->id === $this->caller_id || $user->id === $this->receiver_id;
    }

    public function typeLabel(): string
    {
        return $this->type === self::TYPE_VIDEO ? 'ভিডিও কল' : 'অডিও কল';
    }

    public function isFinished(): bool
    {
        return in_array($this->status, [self::STATUS_ENDED, self::STATUS_DECLINED, self::STATUS_MISSED], true);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_RINGING => 'রিং হচ্ছে',
            self::STATUS_ACTIVE => 'চলছে',
            self::STATUS_DECLINED => 'প্রত্যাখ্যাত',
            self::STATUS_MISSED => 'মিসড',
            default => 'শেষ হয়েছে',
        };
    }
}
