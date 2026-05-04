<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class FeeStructure extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'student_id',
        'academic_year',
        'total_fees',
        'fees_type',
        'frequency_count',
        'discount_amount',
        'late_fee_rule',
        'status',
    ];

    protected $casts = [
        'total_fees' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'frequency_count' => 'integer',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(FeePayment::class);
    }

    public function adjustments(): HasMany
    {
        return $this->hasMany(FeeAdjustment::class);
    }

    public function netPayable(): float
    {
        return (float) $this->total_fees - (float) $this->discount_amount;
    }
}
