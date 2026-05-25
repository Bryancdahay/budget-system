<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // add role if not exists
            if (! Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('auditor')->after('password');
            }

            // OPTIONAL: ensure email exists (most important)
            if (! Schema::hasColumn('users', 'email')) {
                $table->string('email')->unique()->after('name');
            }

            // OPTIONAL: remove username if it exists (cleanup)
            if (Schema::hasColumn('users', 'username')) {
                $table->dropColumn('username');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'role')) {
                $table->dropColumn('role');
            }
        });
    }
};
