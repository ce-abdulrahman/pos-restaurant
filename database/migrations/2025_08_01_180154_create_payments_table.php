<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentsTable extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            // Associate to an order
            $table->foreignId('order_id')
                  ->constrained()
                  ->onDelete('cascade');
            // Payment details
            $table->decimal('amount', 10, 2);
            $table->enum('method', ['cash', 'card'])->default('cash');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
}
