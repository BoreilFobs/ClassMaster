<?php

namespace App\Models;

use Database\Factories\StudentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    /** @use HasFactory<StudentFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'admission_number',
        'first_name',
        'last_name',
        'gender',
        'date_of_birth',
        'place_of_birth',
        'class_id',
        'parent_name',
        'parent_phone',
        'address',
        'admission_date',
        'status',
        'photo',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'admission_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function feePayments(): HasMany
    {
        return $this->hasMany(FeePayment::class);
    }

    public function marks(): HasMany
    {
        return $this->hasMany(Mark::class);
    }

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    /**
     * Total fees required for this student based on applicable fee categories
     * (categories with no class are global, plus categories for the student's class).
     */
    public function totalFeesRequired(): float
    {
        return (float) FeeCategory::query()
            ->where(function ($query) {
                $query->whereNull('class_id')
                    ->orWhere('class_id', $this->class_id);
            })
            ->sum('amount');
    }

    public function totalFeesPaid(): float
    {
        return (float) $this->feePayments()->sum('amount_paid');
    }

    public function feeBalance(): float
    {
        return $this->totalFeesRequired() - $this->totalFeesPaid();
    }
}
