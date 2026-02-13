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
        Schema::table('hoodie_orders', function (Blueprint $table) {
            $table->string('email_status')->default('pending')->after('mobile_number'); // pending, sent, failed
            $table->timestamp('email_sent_at')->nullable()->after('email_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hoodie_orders', function (Blueprint $table) {
            $table->dropColumn(['email_status', 'email_sent_at']);
        });
    }
};
