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
        Schema::create('education', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_seeker_profile_id')->constrained()->cascadeOnDelete();
            $table->string('institution');
            $table->string('degree')->index();
            $table->string('field_of_study')->index();
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->decimal('grade', 4, 2); // up to 99.99
            $table->enum('status', ['active','finished'])->default('active');
            $table->text('description')->nullable();

            $table->string('certificate_url')->nullable();
            $table->string('script_url')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('education');
    }
};
