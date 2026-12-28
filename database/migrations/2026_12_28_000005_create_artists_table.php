<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Turn the artist text on albums and songs into artist records.
     */
    public function up(): void
    {
        Schema::create('artists', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        $ids = [];

        foreach (['albums', 'songs'] as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->foreignId('artist_id')->nullable()->constrained()->restrictOnDelete();
            });

            foreach (DB::table($name)->orderBy('id')->get(['id', 'artist']) as $row) {
                // "NIKI" and "Niki" are the same artist. The first spelling wins.
                $artist = trim($row->artist) ?: 'Unknown artist';
                $ids[mb_strtolower($artist)] ??= DB::table('artists')->insertGetId([
                    'name' => $artist,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                DB::table($name)->where('id', $row->id)->update(['artist_id' => $ids[mb_strtolower($artist)]]);
            }

            Schema::table($name, function (Blueprint $table) {
                $table->dropColumn('artist');
            });
        }
    }

    public function down(): void
    {
        foreach (['albums', 'songs'] as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->string('artist')->default('');
            });

            foreach (DB::table('artists')->get(['id', 'name']) as $artist) {
                DB::table($name)->where('artist_id', $artist->id)->update(['artist' => $artist->name]);
            }

            Schema::table($name, function (Blueprint $table) {
                $table->dropForeign(['artist_id']);
                $table->dropColumn('artist_id');
            });
        }

        Schema::dropIfExists('artists');
    }
};
