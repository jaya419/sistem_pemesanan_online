<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('table_id')->constrained()->onDelete('cascade');
            $table->string('session_id')->nullable();
            $table->string('customer_name')->nullable();
            $table->decimal('total_price', 10, 2);     
            $table->enum('status_bayar', ['belum_bayar','sudah_bayar'])->default('belum_bayar');
            $table->enum('status_pesanan', ['menunggu', 'selesai'])->default('menunggu');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('orders');
    }
};