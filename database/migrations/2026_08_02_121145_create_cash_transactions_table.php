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
        Schema::create('cash_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_code', 30)->unique();
            $table->string('description', 160);
            $table->string('category', 80)->index();
            $table->string('type', 20)->index();
            $table->unsignedBigInteger('amount');
            $table->date('transaction_date')->index();
            $table->foreignId('waste_transaction_id')->nullable()->unique()->constrained('waste_transactions')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cash_transactions');
    }
};
