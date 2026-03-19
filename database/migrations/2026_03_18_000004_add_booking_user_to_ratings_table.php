<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ratings', function (Blueprint $table) {
            if (!Schema::hasColumn('ratings', 'booking_id')) {
                $table->foreignId('booking_id')->nullable()->constrained()->cascadeOnDelete();
            }
            if (!Schema::hasColumn('ratings', 'user_id')) {
                $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            }
            if (!Schema::hasColumn('ratings', 'rating')) {
                $table->unsignedTinyInteger('rating')->nullable();
            }
            if (!Schema::hasColumn('ratings', 'comment')) {
                $table->string('comment')->nullable();
            }
            if (!Schema::hasColumn('ratings', 'created_at')) {
                $table->timestamps();
            }
        });
    }

    public function down(): void
    {
        Schema::table('ratings', function (Blueprint $table) {
            if (Schema::hasColumn('ratings', 'booking_id')) {
                $table->dropConstrainedForeignId('booking_id');
            }
            if (Schema::hasColumn('ratings', 'user_id')) {
                $table->dropConstrainedForeignId('user_id');
            }
            if (Schema::hasColumn('ratings', 'rating')) {
                $table->dropColumn('rating');
            }
            if (Schema::hasColumn('ratings', 'comment')) {
                $table->dropColumn('comment');
            }
            if (Schema::hasColumn('ratings', 'created_at')) {
                $table->dropTimestamps();
            }
        });
    }
};
