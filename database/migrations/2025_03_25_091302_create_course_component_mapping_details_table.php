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
        Schema::create('course_component_mapping_details', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('course_component_mapping_id');
            $table->foreign('course_component_mapping_id')
                ->references('id')
                ->on('course_component_mapping')
                ->cascadeOnDelete();
            $table->string('name');
            $table->integer('meeting_day')->nullable();
            $table->text('file_extensions')->nullable();
            $table->text('notes')->nullable();
            $table->unique(['course_component_mapping_id', 'name']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_sub_components');
    }
};
