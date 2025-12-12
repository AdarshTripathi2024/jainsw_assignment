<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('salary_detail', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('report_to')->nullable();
            $table->enum('salary_type', ['fixed', 'timebased'])->default('fixed');
            $table->decimal('monthly_salary', 10, 2)->nullable();
            $table->decimal('report_frequency', 10, 2)->nullable();
            $table->boolean('email_notification')->default(false);
            $table->string('employment_type')->nullable();
            $table->string('department')->nullable();
            $table->string('designation')->nullable();
            $table->string('allowed_leave')->nullable();
            $table->enum('duty_shift', ['general', 'night'])->default('general');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salary_detail');
    }
};
