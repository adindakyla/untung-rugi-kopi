@extends('layout')
@section('content')
<h1>Untung Rugi per Gelas</h1>
<div class="card"><table>
  <tr><th>Menu</th><th>Modal</th><th>Jual</th><th>Hasil</th></tr>
  @forelse ($rows as $r)
  <tr>
    <td><a href="/menus/{{ $r['menu']->id }}">{{ $r['menu']->name }}</a></td>
    <td>@if ($r['cost'] !== null) @rp($r['cost']) @else - @endif</td>
    <td>@rp($r['menu']->price)</td>
    <td>
      @if ($r['profit'] === null) Belum lengkap
      @elseif ($r['profit'] < 0) <span class="loss">RUGI @rp(abs($r['profit'])) ({{ number_format($r['percent'], 1, ',', '.') }}%)</span>
      @else <span class="gain">Untung @rp($r['profit']) ({{ number_format($r['percent'], 1, ',', '.') }}%)</span>
      @endif
    </td>
  </tr>
  @empty
  <tr><td colspan="4">Belum ada menu.</td></tr>
  @endforelse
</table></div>
<form method="post" action="/menus" class="card">@csrf
  <h3>Tambah menu</h3>
  <input name="name" placeholder="Nama menu" required>
  <input type="number" name="price" placeholder="Harga jual (Rp)" min="1" required>
  <button>Simpan</button>
</form>
@endsection