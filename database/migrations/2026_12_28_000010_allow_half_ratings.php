<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['reviews', 'song_ratings'] as $name) {
            Schema::table($name, fn (Blueprint $table) => $table->decimal('rating', 2, 1)->change());
        }
    }

    public function down(): void
    {
        foreach (['reviews', 'song_ratings'] as $name) {
            Schema::table($name, fn (Blueprint $table) => $table->integer('rating')->change());
        }
    }
};
