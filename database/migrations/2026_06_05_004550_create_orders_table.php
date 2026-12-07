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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique(); // ORD-20240101-0001
            $table->foreignId('table_id')->constrained()->onDelete('restrict');
            $table->string('customer_name')->nullable();
            $table->string('notes')->nullable();
            $table->enum('status', [
                'pending',      // baru masuk, belum diproses
                'confirmed',    // dikonfirmasi admin/kasir
                'processing',   // sedang dimasak
                'ready',        // siap disajikan
                'served',       // sudah disajikan
                'completed',    // selesai
                'cancelled'     // dibatalkan
            ])->default('pending');
            $table->decimal('subtotal', 10, 2);
            $table->decimal('tax', 10, 2)->default(0);
            $table->decimal('total', 10, 2);
            $table->enum('payment_method', ['cash', 'ewallet', 'qris'])->nullable();
            $table->enum('payment_status', ['unpaid', 'paid', 'refunded'])->default('unpaid');
            $table->string('payment_token')->nullable();     // Midtrans snap token
            $table->string('payment_transaction_id')->nullable(); // dari Midtrans
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        
            // Index penting untuk performa
            $table->index('status');
            $table->index('payment_status');
            $table->index(['table_id', 'status']);
            $table->index('created_at');
            $table->index('order_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
