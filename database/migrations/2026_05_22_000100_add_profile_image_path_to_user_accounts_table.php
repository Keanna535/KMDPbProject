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
        if (! Schema::hasColumn('user_accounts', 'profile_image_path')) {
            Schema::table('user_accounts', function (Blueprint $table): void {
                $table->string('profile_image_path')->nullable()->after('is_password_changed');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('user_accounts', 'profile_image_path')) {
            Schema::table('user_accounts', function (Blueprint $table): void {
                $table->dropColumn('profile_image_path');
            });
        }
    }
};
