<?php

namespace App\Http\Controllers;


use App\Models\{Ingredient, Menu, Production, Purchase, RecipeItem, Sale};
use App\Services\CostCalculator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PurchaseController extends Controller
{
    use SavesOnce;

    public function index()
    {
        return view('purchases', [
            'ingredients' => Ingredient::where('is_processed', false)->orderBy('name')->get(),
            'purchases' => Purchase::with('ingredient')->latest('date')->latest('id')->get(),
        ]);
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'form_token' => 'required|uuid',
            'date' => 'required|date_format:Y-m-d|before_or_equal:today',
            'ingredient_id' => ['required', Rule::exists('ingredients', 'id')->where('is_processed', false)],
            'qty' => 'required|numeric|gt:0|max:9999999',
            'total_price' => 'required|integer|min:1',
        ]);

        return $this->saveOnce(fn () => Purchase::create($data));
    }

    public function destroy(int $id)
    {
        Purchase::destroy($id);

        return back()->with('ok', 'Data dihapus.');
    }
}
