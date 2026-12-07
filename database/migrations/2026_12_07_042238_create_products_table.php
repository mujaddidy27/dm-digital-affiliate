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

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('name');
            $table->string('platform')->nullable();
            $table->string('category')->nullable();

            $table->decimal('price', 15, 2)->default(0);
            $table->decimal('commission_rate', 8, 2)->default(0);

            $table->text('affiliate_url')->nullable();
            $table->text('image_url')->nullable();

            $table->string('status')->default('draft');
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
