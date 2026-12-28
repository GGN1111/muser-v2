<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 30)->nullable();
            $table->string('bio', 500)->nullable();
        });

        // Accounts made before usernames existed get one from their name.
        foreach (DB::table('users')->orderBy('id')->get(['id', 'name']) as $user) {
            DB::table('users')->where('id', $user->id)->update(['username' => User::freeUsername($user->name)]);
        }

        Schema::table('users', fn (Blueprint $table) => $table->unique('username'));
    }

    public function down(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->dropUnique(['username']));
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn(['username', 'bio']));
    }
};
