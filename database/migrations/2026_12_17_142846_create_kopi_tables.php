<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ingredients', function (Blueprint $t) {
            $t->id();
            $t->string('name')->unique();
            $t->string('unit', 3);
            $t->boolean('is_processed')->default(false);
            $t->timestamps();
        });
        Schema::create('purchases', function (Blueprint $t) {
            $t->id();
            $t->uuid('form_token')->unique();
            $t->foreignId('ingredient_id')->constrained();
            $t->date('date');
            $t->decimal('qty', 12, 2);
            $t->unsignedBigInteger('total_price');
            $t->timestamps();
        });
        Schema::create('productions', function (Blueprint $t) {
            $t->id();
            $t->uuid('form_token')->unique();
            $t->foreignId('source_id')->constrained('ingredients');
            $t->foreignId('result_id')->constrained('ingredients');
            $t->date('date');
            $t->decimal('input_qty', 12, 2);
            $t->decimal('output_qty', 12, 2);
            $t->timestamps();
        });
        Schema::create('menus', function (Blueprint $t) {
            $t->id();
            $t->string('name')->unique();
            $t->unsignedInteger('price');
            $t->timestamps();
        });
        Schema::create('recipe_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('menu_id')->constrained()->cascadeOnDelete();
            $t->foreignId('ingredient_id')->constrained();
            $t->decimal('qty', 12, 2);
            $t->timestamps();
            $t->unique(['menu_id', 'ingredient_id']);
        });
        Schema::create('sales', function (Blueprint $t) {
            $t->id();
            $t->uuid('form_token')->unique();
            $t->foreignId('menu_id')->constrained();
            $t->date('date');
            $t->unsignedInteger('cups');
            $t->unsignedInteger('price');
            $t->decimal('cost', 14, 4); // modal per gelas saat dicatat
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['sales', 'recipe_items', 'menus', 'productions', 'purchases', 'ingredients'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};