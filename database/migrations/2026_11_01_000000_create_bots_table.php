<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bots', function (Blueprint $table) {
            $table->id();
            $table->string('public_key', 32)->unique(); // widget ko yahi ID di jati hai
            $table->string('url');
            $table->string('name');
            $table->string('theme_color', 9)->default('#2563eb');
            $table->longText('content'); // site ka saaf text (knowledge)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bots');
    }
};
