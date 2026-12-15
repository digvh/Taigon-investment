<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('order_status_histories', 'changed_by')) {
            return;
        }

        $driver = DB::getDriverName();

        // Clear any non-numeric legacy strings before converting column to bigint
        $rows = DB::table('order_status_histories')->whereNotNull('changed_by')->get(['id', 'changed_by']);
        foreach ($rows as $row) {
            if (!preg_match('/^\d+$/', (string) $row->changed_by)) {
                DB::table('order_status_histories')->where('id', $row->id)->update(['changed_by' => null]);
            }
        }

        if ($driver === 'pgsql') {
            DB::statement('ALTER TABLE order_status_histories ALTER COLUMN changed_by TYPE BIGINT USING NULLIF(changed_by, \'\')::BIGINT');
        } else {
            Schema::table('order_status_histories', function (Blueprint $table) {
                $table->unsignedBigInteger('changed_by')->nullable()->change();
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasColumn('order_status_histories', 'changed_by')) {
            return;
        }

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE order_status_histories ALTER COLUMN changed_by TYPE VARCHAR(255) USING changed_by::VARCHAR');
        } else {
            Schema::table('order_status_histories', function (Blueprint $table) {
                $table->string('changed_by')->nullable()->change();
            });
        }
    }
};
