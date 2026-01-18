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
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            $table->string('first_name');
            $table->string('last_name');
            $table->date('date_of_birth');
            $table->enum('gender', ['male','female']);

            // May have a relationship to countries & cities tables
            $table->foreignId('country_id')->constrained('countries')->cascadeOnDelete();
            $table->string('city')->nullable();

            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();

            $table->string('phone')->unique();
            $table->timestamp('phone_verified_at')->nullable();

            $table->string('image_url')->nullable();

            $table->string('role', 32)->default('job_seeker')->index();
            $table->string('status', 32)->default('pending')->index();

            // For suspension
            $table->timestamp('suspended_until')->nullable();
            $table->text('status_reason')->nullable();

            // Polymorphic profile
            $table->nullableMorphs('profile');

            // Socialite
            $table->string('provider', 50)->nullable();
            $table->string('provider_id')->nullable();

            $table->string('password')->nullable();
            $table->rememberToken();

            $table->timestamps();

            $table->softDeletes();

            // OAuth unique constraint
            $table->unique(['provider', 'provider_id']);
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
