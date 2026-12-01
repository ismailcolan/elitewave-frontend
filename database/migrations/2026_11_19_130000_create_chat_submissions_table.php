<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chat_submissions', function (Blueprint $table) {
            $table->id();
            $table->string('client_token', 64)->unique();
            $table->string('type', 20);
            $table->string('status', 20);
            $table->json('result')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_submissions');
    }
};
