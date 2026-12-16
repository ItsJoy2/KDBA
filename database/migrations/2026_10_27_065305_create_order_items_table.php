
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {

            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->unsignedInteger('quantity');
            $table->enum('sale_unit', ['unit', 'book', 'page'])->default('unit');
            $table->unsignedInteger('pages_per_book')->nullable();
            $table->decimal('price', 12, 2);
            $table->decimal('buy_price', 12, 2)->nullable();
            $table->timestamps();
            $table->index('product_id');
            $table->index('sale_unit');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
