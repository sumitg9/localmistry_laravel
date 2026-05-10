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
            $table->string('category', 60);
            $table->text('description');
            $table->unsignedInteger('price');
            $table->unsignedTinyInteger('rating')->default(5);
            $table->string('badge', 60)->default('New');
            $table->string('badge_class', 100)->default('bg-gold/90 text-white');
            $table->string('action', 60)->default('Get a Quote');
            $table->text('svg')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
