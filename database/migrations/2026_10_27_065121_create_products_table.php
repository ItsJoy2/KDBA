
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {

            $table->id();
            $table->string('name', 150);
            $table->string('slug', 180)->unique();
            $table->text('description')->nullable();
            $table->decimal('buy_price', 12, 2)->default(0);
            $table->decimal('selling_price', 12, 2)->default(0);
            $table->boolean('has_pages')->default(false);
            $table->unsignedInteger('pages_per_book')->nullable();
            $table->enum('stock_type', ['limited', 'unlimited'])->default('limited');
            $table->unsignedInteger('stock_quantity')->default(0);
            $table->boolean('has_serial')->default(false);
            $table->boolean('track_serials')->default(false);
            $table->unsignedBigInteger('serial_start')->nullable();
            $table->unsignedBigInteger('serial_end')->nullable();
            $table->unsignedBigInteger('current_serial')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['status', 'name']);
            $table->index(['status', 'created_at']);
            $table->index('has_serial');
            $table->index('track_serials');
            $table->index('has_pages');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
