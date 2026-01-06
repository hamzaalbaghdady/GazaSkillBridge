<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('job_seeker_languages', function (Blueprint $table) {
            $table->foreignId('language_id')->constrained('languages')->cascadeOnDelete();
            $table->foreignId('job_seeker_profile_id')->constrained('job_seeker_profiles')->cascadeOnDelete();
            $table->string('proficiency')->default('beginner');
            $table->primary(['language_id','job_seeker_profile_id']);
            $table->index('job_seeker_profile_id');
            $table->index('language_id');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_seeker_languages');
    }
};
