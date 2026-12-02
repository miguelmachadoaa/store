<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            $table->string('email')->nullable()->index()->after('session_id');
            $table->string('phone')->nullable()->after('email');
            $table->string('name')->nullable()->after('phone');
            $table->timestamp('contact_captured_at')->nullable()->after('name');
            $table->timestamp('last_activity_at')->nullable()->index()->after('contact_captured_at');
            $table->string('status')->default('active')->index()->after('last_activity_at');
            // status: active | converted | abandoned
        });
    }

    public function down(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            $table->dropColumn(['email', 'phone', 'name', 'contact_captured_at', 'last_activity_at', 'status']);
        });
    }
};