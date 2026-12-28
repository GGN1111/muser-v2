<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->string('image_path')->nullable());

        Schema::create('favorite_songs', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('song_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('position');
            $table->primary(['user_id', 'song_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('favorite_songs');
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('image_path'));
    }
};
