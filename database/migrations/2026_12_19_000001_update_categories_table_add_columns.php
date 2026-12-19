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
        Schema::table('categories', function (Blueprint $table): void {
            $table->string('name', 100)->unique()->after('id');
            $table->string('slug', 120)->unique()->after('name');
            $table->text('description')->nullable()->after('slug');
            $table->string('icon', 50)->default('bi-tag')->after('description');
            $table->string('color', 30)->default('primary')->after('icon');
            $table->boolean('is_active')->default(true)->after('color');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table): void {
            $table->dropColumn(['name', 'slug', 'description', 'icon', 'color', 'is_active']);
        });
    }
};
