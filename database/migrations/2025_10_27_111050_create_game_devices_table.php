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
        Schema::create('game_devices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_id')->constrained('games')->cascadeOnDelete();
            $table->foreignId('device_id')->constrained('devices')->cascadeOnDelete();

            // ویژگی‌های مستقل
            $table->unsignedInteger('price_per_hour')->nullable();
            $table->string('installed_version')->nullable();
            $table->enum('status', ['active','maintenance','disabled'])->default('active');
            $table->timestamp('last_updated_at')->nullable();
            $table->json('config')->nullable(); // تنظیمات خاص هر بازی روی اون دستگاه

            $table->timestamps();
            $table->unique(['device_id','game_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('game_devices');
    }
};
