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
        Schema::create('followings', function (Blueprint $table) {
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // who follows
        $table->foreignId('following_id')->constrained('users')->onDelete('cascade'); // who is being followed
        $table->timestamps();

        $table->primary(['user_id', 'following_id']); // composite key
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('following');
    }
};
