<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('role', 50)->default('health_planner')->after('email')->index();
            $table->string('health_planner_id', 100)->nullable()->after('role');
            $table->string('whatsapp_number', 30)->nullable()->after('health_planner_id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn(['role', 'health_planner_id', 'whatsapp_number']);
        });
    }
};
