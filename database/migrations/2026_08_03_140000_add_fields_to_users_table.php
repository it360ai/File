<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('display_name')->nullable()->after('name');
            $table->string('username', 80)->nullable()->unique()->after('display_name');
            $table->string('avatar_path')->nullable()->after('username');
            $table->string('timezone', 80)->default('UTC')->after('locale');
            $table->string('appearance_mode', 20)->default('system')->after('timezone');
            $table->string('status', 20)->default('active')->index()->after('appearance_mode');
            $table->timestamp('last_login_at')->nullable()->after('status');
            $table->foreignId('primary_group_id')
                ->nullable()
                ->after('last_login_at')
                ->constrained('user_groups')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropForeign(['primary_group_id']);
            $table->dropUnique('users_username_unique');
            $table->dropColumn([
                'display_name',
                'username',
                'avatar_path',
                'timezone',
                'appearance_mode',
                'status',
                'last_login_at',
                'primary_group_id',
            ]);
        });
    }
};
