<?php

namespace App\Models;

use Database\Factories\MarkFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Mark extends Model
{
    /** @use HasFactory<MarkFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'student_id',
        'class_id',
        'subject_id',
        'exam_id',
        'teacher_id',
        'marks_obtained',
        'total_marks',
        'grade',
        'remark',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'marks_obtained' => 'decimal:2',
            'total_marks' => 'decimal:2',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    /**
     * The mark as a percentage of the total possible marks.
     */
    public function percentage(): float
    {
        if ((float) $this->total_marks <= 0) {
            return 0.0;
        }

        return ((float) $this->marks_obtained / (float) $this->total_marks) * 100;
    }

    /**
     * Resolve the letter grade for a given percentage.
     */
    public static function gradeForPercentage(float $percentage): string
    {
        return match (true) {
            $percentage >= 80 => 'A',
            $percentage >= 70 => 'B',
            $percentage >= 60 => 'C',
            $percentage >= 50 => 'D',
            default => 'F',
        };
    }

    /**
     * Resolve the descriptive remark for a given percentage.
     */
    public static function remarkForPercentage(float $percentage): string
    {
        return match (true) {
            $percentage >= 80 => 'Excellent',
            $percentage >= 70 => 'Very Good',
            $percentage >= 60 => 'Good',
            $percentage >= 50 => 'Pass',
            default => 'Fail',
        };
    }
}
