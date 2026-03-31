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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('code');
            $table->string('name');
            $table->foreignId('category_id')->constrained();
            $table->foreignId('supplier_id')->constrained();
            $table->string('unit_size');
            $table->decimal('unit_price', 10, 2);
            $table->string('account_code', 4)->default('');
            $table->string('supplier_code')->default('');
            $table->string('supplier_size')->default('');
            $table->integer('stock_level')->default(0);
            $table->integer('reorder_level')->default(0);
            $table->boolean('is_discontinued')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
