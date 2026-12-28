<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('albums', fn (Blueprint $table) => $table->string('image_path')->nullable());
        Schema::table('artists', fn (Blueprint $table) => $table->string('image_path')->nullable());
        Schema::table('users', fn (Blueprint $table) => $table->timestamp('disabled_at')->nullable());
    }

    public function down(): void
    {
        Schema::table('albums', fn (Blueprint $table) => $table->dropColumn('image_path'));
        Schema::table('artists', fn (Blueprint $table) => $table->dropColumn('image_path'));
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('disabled_at'));
    }
};
