<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('course_department_employees', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('course_department_id');
            $table->foreign('course_department_id')
                ->references('id')
                ->on('course_departments')
                ->cascadeOnDelete();
            $table->string('lecturer_code');
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone_number')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_department_employees');
    }
};
