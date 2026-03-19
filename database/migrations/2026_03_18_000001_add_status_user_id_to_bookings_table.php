<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'status')) {
                $table->enum('status', ['pending', 'confirmed', 'cancelled'])->default('pending');
            }
            if (!Schema::hasColumn('bookings', 'user_id')) {
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlsrv' && Schema::hasColumn('bookings', 'status')) {
            $checks = DB::select(
                "SELECT cc.name
                 FROM sys.check_constraints cc
                 JOIN sys.columns col
                   ON cc.parent_object_id = col.object_id
                  AND col.column_id = cc.parent_column_id
                 WHERE col.object_id = OBJECT_ID('bookings')
                   AND col.name = 'status'"
            );

            foreach ($checks as $check) {
                DB::statement("ALTER TABLE bookings DROP CONSTRAINT {$check->name}");
            }
        }

        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'user_id')) {
                $table->dropConstrainedForeignId('user_id');
            }
            if (Schema::hasColumn('bookings', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};
