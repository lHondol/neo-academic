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
        Schema::create('course_details', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('course_id');
            $table->foreign('course_id')
                ->references('id')
                ->on('courses')
                ->cascadeOnDelete();
            $table->uuid('course_group_id')->nullable();
            $table->foreign('course_group_id')
                ->references('id')
                ->on('course_groups')
                ->cascadeOnDelete();
            $table->uuid('course_department_id')->nullable();
            $table->foreign('course_department_id')
                ->references('id')
                ->on('course_departments')
                ->cascadeOnDelete();
            $table->uuid('subdev_id')->nullable();
            $table->foreign('subdev_id')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();
            $table->integer('credit')->nullable();
            $table->string('instructor')->nullable();
            $table->string('weight_status')->nullable();
            $table->float('weight')->nullable();
            $table->integer('student_ratio')->nullable();
            $table->uuid('scs_department_employee_id')->nullable();
            $table->foreign('scs_department_employee_id')
                ->references('id')
                ->on('course_department_employees')
                ->cascadeOnDelete();
            $table->uuid('scc_department_employee_id')->nullable();
            $table->foreign('scc_department_employee_id')
                ->references('id')
                ->on('course_department_employees')
                ->cascadeOnDelete();
            $table->uuid('ccc_department_employee_id')->nullable();
            $table->foreign('ccc_department_employee_id')
                ->references('id')
                ->on('course_department_employees')
                ->cascadeOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_details');
    }
};
