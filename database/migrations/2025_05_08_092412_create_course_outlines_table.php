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
        Schema::create('course_outlines', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('course_id')->unique();
            $table->foreign('course_id')
                ->references('id')
                ->on('courses')
                ->cascadeOnDelete();
            $table->json('topic')->nullable();
            $table->json('mapping_hol')->nullable();
            $table->json('note')->nullable();
            $table->date('effective_date')->nullable();
            $table->integer('revision_count')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_outlines');
    }
};
