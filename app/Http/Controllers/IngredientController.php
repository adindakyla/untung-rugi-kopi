<?php

namespace App\Http\Controllers;


use App\Models\{Ingredient, Menu, Production, Purchase, RecipeItem, Sale};
use App\Services\CostCalculator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class IngredientController extends Controller
{
    use SavesOnce;

    public function index(CostCalculator $calc)
    {
        return view('ingredients', ['ingredients' => Ingredient::orderBy('name')->get(), 'calc' => $calc]);
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'name' => 'required|string|max:100|unique:ingredients,name',
            'unit' => 'required|in:gram,ml,pcs',
            'is_processed' => 'required|boolean',
        ]);

        return $this->saveOnce(fn () => Ingredient::create($data));
    }
}
