<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Lists held albums. Now they hold songs, so each album becomes its songs, in track order.
     */
    public function up(): void
    {
        $this->createLists('song');
        DB::table('song_lists')->insertUsing($columns = ['id', 'user_id', 'title', 'description', 'created_at', 'updated_at'], DB::table('album_lists')->select($columns));

        $position = [];
        $items = DB::table('album_list_items')->join('songs', 'songs.album_id', '=', 'album_list_items.album_id')
            ->orderBy('album_list_id')->orderBy('position')
            ->orderByRaw('track_number is null')->orderBy('track_number')->orderBy('songs.id')
            ->get(['album_list_id', 'songs.id']);
        foreach ($items as $item) {
            DB::table('song_list_items')->insert([
                'song_list_id' => $item->album_list_id,
                'song_id' => $item->id,
                'position' => $position[$item->album_list_id] = ($position[$item->album_list_id] ?? 0) + 1,
            ]);
        }

        Schema::drop('album_list_items');
        Schema::drop('album_lists');
    }

    /**
     * Brings back the old tables. Songs cannot be turned back into albums, so the lists are empty.
     */
    public function down(): void
    {
        $this->createLists('album');
        DB::table('album_lists')->insertUsing($columns = ['id', 'user_id', 'title', 'description', 'created_at', 'updated_at'], DB::table('song_lists')->select($columns));
        Schema::drop('song_list_items');
        Schema::drop('song_lists');
    }

    private function createLists(string $kind): void
    {
        Schema::create("{$kind}_lists", function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create("{$kind}_list_items", function (Blueprint $table) use ($kind) {
            $table->foreignId("{$kind}_list_id")->constrained()->cascadeOnDelete();
            $table->foreignId("{$kind}_id")->constrained()->cascadeOnDelete();
            $table->unsignedInteger('position');
            $table->primary(["{$kind}_list_id", "{$kind}_id"]);
        });
    }
};
