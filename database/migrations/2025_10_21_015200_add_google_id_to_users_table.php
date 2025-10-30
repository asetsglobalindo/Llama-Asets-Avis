<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Tambahkan kolom google_id kalau belum ada
            if (!Schema::hasColumn('users', 'google_id')) {
                $table->string('google_id')->nullable()->after('facebook_id');
            }

            // Pastikan kolom phone_number bisa null
            if (Schema::hasColumn('users', 'phone_number')) {
                $table->string('phone_number')->nullable()->change();
            }

            // Pastikan kolom date_of_birth bisa null juga
            if (Schema::hasColumn('users', 'date_of_birth')) {
                $table->date('date_of_birth')->nullable()->change();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'google_id')) {
                $table->dropColumn('google_id');
            }
        });
    }
};
