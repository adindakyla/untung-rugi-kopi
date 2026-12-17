<?php

namespace App\Http\Controllers;


use App\Models\{Ingredient, Menu, Production, Purchase, RecipeItem, Sale};
use App\Services\CostCalculator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProductionController extends Controller
{
    use SavesOnce;

    public function index()
    {
        return view('productions', [
            'sources' => Ingredient::where('is_processed', false)->orderBy('name')->get(),
            'results' => Ingredient::where('is_processed', true)->orderBy('name')->get(),
            'productions' => Production::with('source', 'result')->latest('date')->latest('id')->get(),
        ]);
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'form_token' => 'required|uuid',
            'date' => 'required|date_format:Y-m-d|before_or_equal:today',
            'source_id' => ['required', Rule::exists('ingredients', 'id')->where('is_processed', false)],
            'result_id' => ['required', Rule::exists('ingredients', 'id')->where('is_processed', true)],
            'input_qty' => 'required|numeric|gt:0|max:9999999',
            'output_qty' => 'required|numeric|gt:0|max:9999999',
        ]);

        return $this->saveOnce(fn () => Production::create($data));
    }

    public function destroy(int $id)
    {
        Production::destroy($id);

        return back()->with('ok', 'Data dihapus.');
    }
}
