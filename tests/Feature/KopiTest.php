<?php

namespace Tests\Feature;

use App\Models\{Ingredient, Menu, Purchase, User};
use App\Services\CostCalculator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class KopiTest extends TestCase
{
    use RefreshDatabase;

    private function cost(): float
    {
        $menu = Menu::with('items.ingredient')->where('name', 'Kopi Susu')->first();

        return app(CostCalculator::class)->menu($menu)['cost'];
    }

    private function buyBeans(): array
    {
        return [
            'form_token' => (string) Str::uuid(),
            'ingredient_id' => Ingredient::where('name', 'Biji kopi')->value('id'),
            'date' => now()->toDateString(),
            'qty' => 1000,
            'total_price' => 300000,
        ];
    }

    public function test_modal_memakai_berat_hasil_olahan(): void
    {
        $this->seed();
        $this->assertEqualsWithDelta(7559.47, $this->cost(), 0.01);
    }

    public function test_pembelian_baru_mengubah_modal_dan_tidak_dobel(): void
    {
        $this->seed();
        $this->actingAs(User::first());
        $data = $this->buyBeans();
        $before = Purchase::count();

        $this->post('/purchases', $data);
        $this->post('/purchases', $data);

        $this->assertSame($before + 1, Purchase::count());
        $this->assertEqualsWithDelta(9454.21, $this->cost(), 0.01);
    }
}