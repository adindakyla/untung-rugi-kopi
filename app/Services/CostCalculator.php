<?php

namespace App\Services;

use App\Models\{Ingredient, Menu, Production, Purchase};

class CostCalculator
{
    // Biaya per gram/ml/pcs. null = datanya belum ada.
    public function unitCost(Ingredient $i): ?float
    {
        if ($i->is_processed) {
            $p = Production::where('result_id', $i->id)->latest('date')->latest('id')->first();
            if (! $p) return null;
            $source = $this->unitCost($p->source);

            return $source === null ? null : $source * $p->input_qty / $p->output_qty;
        }

        $rows = Purchase::where('ingredient_id', $i->id)
            ->latest('date')->latest('id')
            ->limit(config('kopi.purchase_window'))->get();

        return $rows->isEmpty() ? null : $rows->sum('total_price') / $rows->sum('qty');
    }

    public function menu(Menu $menu): array
    {
        $lines = $menu->items->map(function ($item) {
            $unit = $this->unitCost($item->ingredient);

            return ['item' => $item, 'unit' => $unit, 'cost' => $unit === null ? null : $unit * $item->qty];
        });
        $complete = $lines->isNotEmpty() && $lines->every(fn ($l) => $l['cost'] !== null);
        $cost = $complete ? $lines->sum('cost') : null;
        $profit = $complete ? $menu->price - $cost : null;
        $percent = $complete ? $profit / $menu->price * 100 : null;

        return compact('lines', 'cost', 'profit', 'percent');
    }
}