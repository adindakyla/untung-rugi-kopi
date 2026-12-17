@extends('layout')
@section('content')
<h1>{{ $menu->name }}</h1>
<div class="card"><table>
  <tr><th>Bahan</th><th>Takaran</th><th>Biaya</th><th></th></tr>
  @foreach ($lines as $l)
  <tr>
    <td>{{ $l['item']->ingredient->name }}</td>
    <td>{{ $l['item']->qty + 0 }} {{ $l['item']->ingredient->unit }}</td>
    <td>@if ($l['cost'] !== null) @rp($l['cost']) @else Belum ada data @endif</td>
    <td><form method="post" action="/menus/{{ $menu->id }}/items/{{ $l['item']->id }}">@csrf @method('delete')<button>Hapus</button></form></td>
  </tr>
  @endforeach
</table>
@if ($cost !== null)
  <p>Total modal: <b>@rp($cost)</b><br>Harga jual: <b>@rp($menu->price)</b></p>
  <p class="{{ $profit < 0 ? 'loss' : 'gain' }}">{{ $profit < 0 ? 'RUGI' : 'Untung' }} @rp(abs($profit)) ({{ number_format($percent, 1, ',', '.') }}%)</p>
@else
  <p>Modal belum bisa dihitung. Lengkapi resep, pembelian, atau olahan.</p>
@endif
</div>
<form method="post" action="/menus/{{ $menu->id }}/items" class="card">@csrf
  <h3>Tambah atau ubah bahan</h3>
  <select name="ingredient_id">@foreach ($ingredients as $i) <option value="{{ $i->id }}">{{ $i->name }} ({{ $i->unit }})</option> @endforeach</select>
  <input type="number" step="0.01" min="0.01" name="qty" placeholder="Takaran" required>
  <button>Simpan</button>
</form>
<form method="post" action="/menus/{{ $menu->id }}" class="card">@csrf @method('put')
  <h3>Ubah harga jual</h3>
  <input type="number" name="price" value="{{ $menu->price }}" min="1" required> <button>Simpan</button>
</form>
<form class="card">
  <h3>Saran harga</h3>
  Target untung <input type="number" name="target" value="{{ $target }}" min="0" max="95">% <button>Hitung</button>
  @if ($suggest) <p>Harga yang disarankan: <b>@rp($suggest)</b></p> @endif
</form>
@endsection