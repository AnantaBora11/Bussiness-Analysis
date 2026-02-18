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
        Schema::table('analysis_logs', function (Blueprint $table) {
            $table->string('email')->nullable()->after('user_name');
            $table->string('phone')->nullable()->after('email');
            $table->string('company')->nullable()->after('phone');
            $table->string('role')->nullable()->after('company');
            $table->string('product_name')->nullable()->after('role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('analysis_logs', function (Blueprint $table) {
            $table->dropColumn(['email', 'phone', 'company', 'role', 'product_name']);
        });
    }
};
