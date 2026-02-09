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
        Schema::create('hoodie_orders', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('mobile_number');
            $table->foreignId('hoodie_id')->constrained()->onDelete('cascade');
            $table->decimal('custom_size_length')->nullable();
            $table->decimal('custom_size_width')->nullable();
            $table->string('printed_name')->nullable();
            $table->string('payment_proof_url')->nullable();
            $table->enum('status', ['PENDING', 'DELIVERED'])->default('PENDING');
            $table->string('qr_token')->unique()->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->foreignId('delivered_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hoodie_orders');
    }
};
