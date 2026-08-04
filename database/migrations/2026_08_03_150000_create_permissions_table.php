<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permissions', function (Blueprint $table): void {
            $table->id();
            $table->string('category', 80)->index();
            $table->string('key', 160)->unique();
            $table->string('title_ar');
            $table->string('title_en');
            $table->text('description_ar')->nullable();
            $table->text('description_en')->nullable();
            $table->string('value_type', 20)->default('boolean');
            $table->boolean('is_system')->default(false);
            $table->timestamps();
        });

        Schema::create('group_permissions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_group_id')->constrained('user_groups')->cascadeOnDelete();
            $table->foreignId('permission_id')->constrained('permissions')->cascadeOnDelete();
            $table->string('state', 20)->default('inherit');
            $table->integer('value_integer')->nullable();
            $table->string('value_string')->nullable();
            $table->timestamps();

            $table->unique(['user_group_id', 'permission_id']);
            $table->index(['permission_id', 'state']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('group_permissions');
        Schema::dropIfExists('permissions');
    }
};
