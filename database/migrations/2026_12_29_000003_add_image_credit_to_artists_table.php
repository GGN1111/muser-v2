<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Photos from Wikimedia Commons must name their photographer and license.
        Schema::table('artists', fn (Blueprint $table) => $table->text('image_credit')->nullable());
    }

    public function down(): void
    {
        Schema::table('artists', fn (Blueprint $table) => $table->dropColumn('image_credit'));
    }
};
