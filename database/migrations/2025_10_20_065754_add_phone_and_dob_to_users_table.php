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
            if (!Schema::hasColumn('users', 'phone_number')) {
                $table->string('phone_number')->nullable()->after('email');
            }
            if (!Schema::hasColumn('users', 'date_of_birth')) {
                $table->date('date_of_birth')->nullable()->after('phone_number');
            }
            if (!Schema::hasColumn('users', 'address')) {
                $table->string('address')->nullable()->after('date_of_birth');
            }
            if (!Schema::hasColumn('users', 'whislist')) {
                $table->string('whislist')->nullable()->after('address');
            }
            if (!Schema::hasColumn('users', 'user_photos')) {
                $table->string('user_photos')->nullable()->after('whislist');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $columns = ['phone_number', 'date_of_birth', 'address', 'whislist', 'user_photos'];
            foreach ($columns as $col) {
                if (Schema::hasColumn('users', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
