<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fee_structures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->string('academic_year', 9);
            $table->decimal('total_fees', 12, 2);
            $table->enum('fees_type', ['monthly', 'quarterly', 'yearly', 'one_time'])->default('yearly');
            $table->unsignedInteger('frequency_count')->default(1);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->string('late_fee_rule')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->softDeletes();
            $table->timestamps();

            $table->index(['student_id', 'academic_year']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fee_structures');
    }
};
