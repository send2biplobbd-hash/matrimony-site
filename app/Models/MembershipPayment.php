<?php

namespace App\Models;

use Database\Factories\MembershipPaymentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'plan',
    'amount',
    'method',
    'sender_number',
    'transaction_id',
    'status',
    'admin_note',
    'reviewed_at',
    'reviewed_by',
])]
class MembershipPayment extends Model
{
    /** @use HasFactory<MembershipPaymentFactory> */
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'reviewed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function scopePending(Builder $query): void
    {
        $query->where('status', self::STATUS_PENDING);
    }

    public function planName(): string
    {
        return config('matrimony.membership_plans.'.$this->plan.'.name', $this->plan);
    }

    public function methodLabel(): string
    {
        return config('matrimony.membership_payment.methods.'.$this->method, $this->method);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_APPROVED => 'অনুমোদিত',
            self::STATUS_REJECTED => 'বাতিল',
            default => 'যাচাইয়ের অপেক্ষায়',
        };
    }

    public function statusBadge(): string
    {
        return match ($this->status) {
            self::STATUS_APPROVED => 'badge--verified',
            self::STATUS_REJECTED => 'badge--danger',
            default => 'badge--pending',
        };
    }
}
