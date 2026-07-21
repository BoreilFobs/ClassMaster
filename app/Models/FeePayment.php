<?php

namespace App\Models;

use Database\Factories\FeePaymentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeePayment extends Model
{
    /** @use HasFactory<FeePaymentFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'student_id',
        'fee_category_id',
        'amount_paid',
        'payment_method',
        'transaction_reference',
        'payment_date',
        'received_by',
        'receipt_number',
        'remarks',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount_paid' => 'decimal:2',
            'payment_date' => 'date',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function feeCategory(): BelongsTo
    {
        return $this->belongsTo(FeeCategory::class);
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    /**
     * Generate the next sequential receipt number: REC-YYYYMMDD-0001
     */
    public static function generateReceiptNumber(): string
    {
        $date = now()->format('Ymd');
        $prefix = "REC-{$date}-";

        $lastToday = static::where('receipt_number', 'like', $prefix.'%')
            ->orderByDesc('receipt_number')
            ->first();

        $sequence = 1;

        if ($lastToday) {
            $sequence = (int) substr($lastToday->receipt_number, -4) + 1;
        }

        return $prefix.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
    }
}
