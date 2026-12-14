<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // 1. Add username column if missing
        if (!Schema::hasColumn('users', 'username')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('username')->nullable()->unique()->after('id');
            });

            // Assign usernames to existing users
            $users = DB::table('users')->whereNull('username')->get();
            foreach ($users as $user) {
                $base = $user->email ? explode('@', $user->email)[0] : 'user' . $user->id;
                $username = $base;
                $counter = 1;
                while (DB::table('users')->where('username', $username)->exists()) {
                    $username = $base . $counter;
                    $counter++;
                }
                DB::table('users')->where('id', $user->id)->update(['username' => $username]);
            }
        }

        // 2. Add google_id if missing
        if (!Schema::hasColumn('users', 'google_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('google_id')->nullable()->unique()->after('email');
            });
        }

        // 3. Make email nullable if it's not already (only if column exists)
        if (Schema::hasColumn('users', 'email') && DB::getDriverName() !== 'sqlite') {
            // Check if the column is currently NOT nullable (works on MySQL & PostgreSQL)
            $columnInfo = DB::select("SELECT is_nullable FROM information_schema.columns WHERE table_name = 'users' AND column_name = 'email'");
            $isNullable = $columnInfo[0]->IS_NULLABLE ?? $columnInfo[0]->is_nullable ?? null;
            if ($isNullable !== null && strtolower($isNullable) === 'no') {
                Schema::table('users', function (Blueprint $table) {
                    $table->string('email')->nullable()->change();
                });
            }
        }
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'username')) {
                $table->dropColumn('username');
            }
            if (Schema::hasColumn('users', 'google_id')) {
                $table->dropColumn('google_id');
            }
            // Optionally revert email to not nullable, but we'll skip to avoid data loss
        });
    }
};
