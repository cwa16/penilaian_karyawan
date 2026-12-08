<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_evaluators', function (Blueprint $table) {
            $table->id();
            $table->string('user_nik')->unique(); // NIK Karyawan yang dinilai
            $table->string('evaluator_1_nik')->nullable();
            $table->string('evaluator_2_nik')->nullable();
            $table->string('evaluator_3_nik')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_evaluators');
    }
};
