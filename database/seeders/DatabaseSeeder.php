<?php

namespace Database\Seeders;

use App\Models\{Ingredient, Menu, Production, Purchase, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'Dimas', 'email' => 'dimas@kopi.test', 'password' => 'password']);

        $ing = fn ($name, $unit, $processed = false) => Ingredient::create(['name' => $name, 'unit' => $unit, 'is_processed' => $processed]);
        $beans = $ing('Biji kopi', 'gram');
        $powder = $ing('Bubuk kopi', 'gram', true);
        $milk = $ing('Susu', 'ml');
        $sugar = $ing('Gula', 'gram');
        $cup = $ing('Gelas plastik', 'pcs');

        foreach ([[$beans, 1000, 200000], [$milk, 1000, 20000], [$sugar, 1000, 18000], [$cup, 50, 25000]] as [$i, $qty, $total]) {
            Purchase::create(['form_token' => (string) Str::uuid(), 'ingredient_id' => $i->id, 'date' => now()->toDateString(), 'qty' => $qty, 'total_price' => $total]);
        }
        Production::create(['form_token' => (string) Str::uuid(), 'source_id' => $beans->id, 'result_id' => $powder->id, 'date' => now()->toDateString(), 'input_qty' => 1000, 'output_qty' => 950]);

        $menu = function ($name, $price, array $recipe) {
            $m = Menu::create(compact('name', 'price'));
            foreach ($recipe as [$i, $qty]) {
                $m->items()->create(['ingredient_id' => $i->id, 'qty' => $qty]);
            }
        };
        $menu('Kopi Susu', 18000, [[$powder, 18], [$milk, 150], [$sugar, 15], [$cup, 1]]);
        $menu('Es Susu Jumbo', 8000, [[$milk, 400], [$sugar, 30], [$cup, 1]]);
    }
}