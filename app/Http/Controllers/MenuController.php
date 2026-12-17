<?php

namespace App\Http\Controllers;


use App\Models\{Ingredient, Menu, Production, Purchase, RecipeItem, Sale};
use App\Services\CostCalculator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class MenuController extends Controller
{
    use SavesOnce;

    public function index(CostCalculator $calc)
    {
        $rows = Menu::with('items.ingredient')->orderBy('name')->get()
            ->map(fn ($m) => ['menu' => $m] + $calc->menu($m));

        return view('menus', compact('rows'));
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'name' => 'required|string|max:100|unique:menus,name',
            'price' => 'required|integer|min:1|max:10000000',
        ]);

        return $this->saveOnce(fn () => Menu::create($data));
    }

    public function show(Request $r, Menu $menu, CostCalculator $calc)
    {
        $result = $calc->menu($menu->load('items.ingredient'));
        $target = min(95, max(0, (int) $r->query('target', 60)));
        // harga = modal / (1 - target), dibulatkan ke atas per Rp500
        $suggest = $result['cost'] === null ? null : ceil($result['cost'] / (1 - $target / 100) / 500) * 500;
        $ingredients = Ingredient::orderBy('name')->get();

        return view('menu', compact('menu', 'target', 'suggest', 'ingredients') + $result);
    }

    public function update(Request $r, Menu $menu)
    {
        $menu->update($r->validate(['price' => 'required|integer|min:1|max:10000000']));

        return back()->with('ok', 'Harga jual diperbarui.');
    }

    public function addItem(Request $r, Menu $menu)
    {
        $data = $r->validate([
            'ingredient_id' => 'required|exists:ingredients,id',
            'qty' => 'required|numeric|gt:0|max:999999',
        ]);

        return $this->saveOnce(fn () => $menu->items()->updateOrCreate(
            ['ingredient_id' => $data['ingredient_id']], ['qty' => $data['qty']]
        ));
    }

    public function removeItem(Menu $menu, int $item)
    {
        $menu->items()->whereKey($item)->delete();

        return back()->with('ok', 'Bahan dihapus dari resep.');
    }
}
