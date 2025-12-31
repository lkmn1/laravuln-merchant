<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();

            // Relasi ke merchant
            $table->unsignedBigInteger('merchant_id');

            // Data transaksi
            $table->string('rrn', 32);                // Retrieval Reference Number
            $table->decimal('amount', 12, 2);         // nominal transaksi
            $table->string('card_mask', 20);          // 4111-****-****-1234
            $table->timestamp('transaction_time');   // waktu transaksi
            $table->string('status', 20)->default('SETTLED');
            $table->text('note')->nullable();

            $table->timestamps();

            // Foreign key
            $table->foreign('merchant_id')
                  ->references('id')
                  ->on('merchants')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
