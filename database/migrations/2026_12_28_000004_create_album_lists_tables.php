<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('album_lists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('album_list_items', function (Blueprint $table) {
            $table->foreignId('album_list_id')->constrained()->cascadeOnDelete();
            $table->foreignId('album_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('position');
            $table->primary(['album_list_id', 'album_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('album_list_items');
        Schema::dropIfExists('album_lists');
    }
};
