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
        if (! Schema::hasTable('waste_transaction_items')) {
            Schema::create('waste_transaction_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('waste_transaction_id')->constrained('waste_transactions')->cascadeOnDelete();
                $table->foreignId('waste_type_id')->constrained('waste_types')->restrictOnDelete();
                $table->decimal('weight', 12, 2);
                $table->unsignedInteger('unit_price');
                $table->unsignedBigInteger('subtotal');
                $table->timestamps();

                $table->index(['waste_transaction_id', 'waste_type_id']);
            });

            return;
        }

        Schema::table('waste_transaction_items', function (Blueprint $table): void {
            $table->foreign('waste_transaction_id')->references('id')->on('waste_transactions')->cascadeOnDelete();
            $table->foreign('waste_type_id')->references('id')->on('waste_types')->restrictOnDelete();
            $table->index(['waste_transaction_id', 'waste_type_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('waste_transaction_items');
    }
};
