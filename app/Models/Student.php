<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'admission_no',
        'name',
        'father_name',
        'mobile_number',
        'class_name',
        'section',
        'academic_year',
        'status',
    ];

    public function feeStructures(): HasMany
    {
        return $this->hasMany(FeeStructure::class);
    }

    public function activeFeeStructure(): ?FeeStructure
    {
        return $this->feeStructures()
            ->where('status', 'active')
            ->where('academic_year', $this->academic_year)
            ->latest('id')
            ->first();
    }

    public function feePayments(): HasMany
    {
        return $this->hasMany(FeePayment::class);
    }

    public function postedPayments(): HasMany
    {
        return $this->feePayments()->where('status', 'posted');
    }

    public function feeAdjustments(): HasMany
    {
        return $this->hasMany(FeeAdjustment::class);
    }
}
