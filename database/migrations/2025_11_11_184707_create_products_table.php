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

            $table->id(); // Primary key
            $table->string('name');
            $table->string('barcode')->nullable()->unique();
            $table->unsignedBigInteger('category_id'); // Foreign key to categories table
            $table->unsignedBigInteger('brand_id')->nullable(); // Foreign key to brands table
            $table->string('unit')->comment('Strip / Bottle / Box / Tablet / ml etc.');
            $table->decimal('mrp', 10, 2);
            $table->decimal('cost_price', 10, 2);
            $table->decimal('selling_price', 10, 2);
            $table->decimal('tax_rate', 5, 2)->comment('GST % total (ex: 12 => 6% SGST + 6% CGST)');
            $table->integer('min_stock')->default(0)->comment('Low stock alert');
            $table->text('description')->nullable();
            $table->boolean('status')->default(1)->comment('1 = Active, 0 = Inactive');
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
