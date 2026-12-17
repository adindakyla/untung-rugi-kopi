<?php

namespace App\Http\Controllers;

use App\Models\{Ingredient, Menu, Production, Purchase, RecipeItem, Sale};
use App\Services\CostCalculator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class SaleController extends Controller
{
    use SavesOnce;

    public function index()
    {
        return view('sales', [
            'menus' => Menu::orderBy('name')->get(),
            'days' => Sale::selectRaw('date, SUM(cups * price) as revenue, SUM(cups * cost) as total_cost')
                ->groupBy('date')->orderByDesc('date')->get(),
            'sales' => Sale::with('menu')->latest('date')->latest('id')->limit(50)->get(),
        ]);
    }

    public function store(Request $r, CostCalculator $calc)
    {
        $data = $r->validate([
            'form_token' => 'required|uuid',
            'date' => 'required|date_format:Y-m-d|before_or_equal:today',
            'menu_id' => 'required|exists:menus,id',
            'cups' => 'required|integer|min:1|max:10000',
        ]);
        $menu = Menu::with('items.ingredient')->findOrFail($data['menu_id']);
        $cost = $calc->menu($menu)['cost'];
        if ($cost === null) {
            return back()->withInput()->withErrors(['menu_id' => 'Modal menu ini belum lengkap. Lengkapi resep dan pembelian dulu.']);
        }

        return $this->saveOnce(fn () => Sale::create($data + ['price' => $menu->price, 'cost' => $cost]));
    }

    public function destroy(int $id)
    {
        Sale::destroy($id);

        return back()->with('ok', 'Data dihapus.');
    }
}
