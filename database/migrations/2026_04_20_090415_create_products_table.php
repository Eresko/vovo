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
            $table->string('name')->comment('Название продукта');
            $table->decimal('price', 10, 2)->index()->comment('Цена');
            $table->boolean('in_stock')->index()->comment('В налииции');
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade')->comment('ID категории');
            $table->float('rating')->default(0)->index()->comment('Рейтинг');
            $table->timestamps();

            $table->fulltext('name');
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
