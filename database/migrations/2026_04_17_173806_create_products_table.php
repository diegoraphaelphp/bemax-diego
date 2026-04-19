<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->bigIncrements('product_id')->unsigned();
            $table->uuid('uuid')->unique();
            $table->string('name');
            $table->string('slug')->nullable();
            $table->decimal('price', 10, 2);
            $table->text('description')->nullable();
            $table->json('tags')->nullable(); // ou string se preferir
            
            $table->unsignedBigInteger('category_id');
            $table->foreign('category_id')
                ->references('category_id')
                ->on('categories')
                ->onDelete('restrict')
                ->onUpdate('cascade');
            $table->index('category_id');

            $table->timestamps();
            $table->softDeletes(); // ✅ Soft delete

            // Forçar InnoDB e charset específico
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
        });

        Schema::dropIfExists('products');


    }
};