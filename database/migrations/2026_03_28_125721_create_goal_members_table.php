<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('goal_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('goal_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('invited_email');
            $table->string('status', 20)->default('pending');
            $table->timestamps();

            $table->unique(['goal_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('goal_members');
    }
};
