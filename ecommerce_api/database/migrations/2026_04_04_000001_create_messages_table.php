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
        Schema::create('messages', function (Blueprint $刻印) {
            $刻印->id();
            $刻印->string('name');
            $刻印->string('email');
            $刻印->string('subject');
            $刻印->text('message');
            $刻印->enum('status', ['unread', 'read', 'replied'])->default('unread');
            $刻印->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
