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
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('size_label');
            $table->string('badge')->nullable();
            $table->unsignedInteger('price');
            $table->unsignedInteger('production_cost')->default(9000);
            $table->text('short_description');
            $table->json('features');
            $table->string('image_path');
            $table->boolean('is_featured')->default(false);
            $table->unsignedInteger('stock')->default(50);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
