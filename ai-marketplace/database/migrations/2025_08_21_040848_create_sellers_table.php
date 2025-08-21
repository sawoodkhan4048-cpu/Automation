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
        Schema::create('sellers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->text('bio')->nullable();
            $table->string('address');
            $table->string('city');
            $table->string('country');
            $table->string('phone')->nullable();
            $table->json('software_expertise'); // n8n, make.com, ai_agents, coding
            $table->text('experience');
            $table->string('available_time_start')->nullable(); // Format: HH:MM
            $table->string('available_time_end')->nullable(); // Format: HH:MM
            $table->string('timezone')->default('UTC');
            $table->decimal('hourly_rate', 8, 2)->nullable();
            $table->boolean('is_available')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sellers');
    }
};
