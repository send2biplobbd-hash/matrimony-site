<?php

namespace App\Models;

use Database\Factories\ProfileFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'name',
    'gender',
    'date_of_birth',
    'marital_status',
    'religion',
    'education_level',
    'education',
    'occupation',
    'monthly_income',
    'height_cm',
    'district',
    'division',
    'about',
    'family_details',
    'father_occupation',
    'mother_occupation',
    'siblings',
    'partner_age_min',
    'partner_age_max',
    'partner_education',
    'partner_expectations',
    'phone',
    'is_featured',
    'is_verified',
])]
class Profile extends Model
{
    /** @use HasFactory<ProfileFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'is_featured' => 'boolean',
            'is_verified' => 'boolean',
            'views' => 'integer',
            'monthly_income' => 'integer',
            'siblings' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::created(function (Profile $profile): void {
            if (blank($profile->profile_code)) {
                $profile->forceFill([
                    'profile_code' => sprintf(
                        '%s-%04d',
                        config('matrimony.profile_code_prefix', 'JB'),
                        1000 + $profile->id,
                    ),
                ])->saveQuietly();
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function interests(): HasMany
    {
        return $this->hasMany(Interest::class);
    }

    protected function age(): Attribute
    {
        return Attribute::get(fn (): int => $this->date_of_birth->age);
    }

    protected function initial(): Attribute
    {
        return Attribute::get(fn (): string => mb_substr($this->name, 0, 1));
    }

    protected function tone(): Attribute
    {
        return Attribute::get(fn (): int => ($this->id ?? 0) % 6);
    }

    protected function genderLabel(): Attribute
    {
        return Attribute::get(fn (): string => config('matrimony.genders.'.$this->gender, ''));
    }

    protected function maritalLabel(): Attribute
    {
        return Attribute::get(
            fn (): string => config('matrimony.marital_statuses.'.$this->marital_status, 'অবিবাহিত'),
        );
    }

    public function completeness(): int
    {
        $fields = [
            'name', 'date_of_birth', 'marital_status', 'religion', 'education_level',
            'education', 'occupation', 'height_cm', 'district', 'phone', 'about',
            'family_details', 'father_occupation', 'partner_expectations',
        ];

        $filled = collect($fields)->filter(fn (string $field): bool => filled($this->{$field}))->count();

        return (int) round($filled / count($fields) * 100);
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function scopeFilter(Builder $query, array $filters): void
    {
        $query
            ->when($filters['gender'] ?? null, fn (Builder $query, string $gender) => $query->where('gender', $gender))
            ->when($filters['religion'] ?? null, fn (Builder $query, string $religion) => $query->where('religion', $religion))
            ->when($filters['marital_status'] ?? null, fn (Builder $query, string $status) => $query->where('marital_status', $status))
            ->when($filters['education_level'] ?? null, fn (Builder $query, string $level) => $query->where('education_level', $level))
            ->when($filters['district'] ?? null, fn (Builder $query, string $district) => $query->where('district', $district))
            ->when($filters['height_min'] ?? null, fn (Builder $query, string $min) => $query->where('height_cm', '>=', (int) $min))
            ->when($filters['height_max'] ?? null, fn (Builder $query, string $max) => $query->where('height_cm', '<=', (int) $max))
            ->when($filters['age_min'] ?? null, fn (Builder $query, string $min) => $query->whereDate(
                'date_of_birth',
                '<=',
                now()->subYears((int) $min)->toDateString(),
            ))
            ->when($filters['age_max'] ?? null, fn (Builder $query, string $max) => $query->whereDate(
                'date_of_birth',
                '>=',
                now()->subYears((int) $max + 1)->addDay()->toDateString(),
            ))
            ->when($filters['q'] ?? null, function (Builder $query, string $term): void {
                $term = trim($term);

                if ($term === '') {
                    return;
                }

                $query->where(function (Builder $query) use ($term): void {
                    $query->where('name', 'like', "%{$term}%")
                        ->orWhere('occupation', 'like', "%{$term}%")
                        ->orWhere('district', 'like', "%{$term}%");
                });
            });
    }

    public static function divisionForDistrict(string $district): string
    {
        foreach (config('matrimony.divisions') as $division => $districts) {
            if (in_array($district, $districts, true)) {
                return $division;
            }
        }

        return 'ঢাকা';
    }
}
