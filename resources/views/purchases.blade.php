@extends('layout')
@section('content')
<h1>Pembelian Bahan</h1>
<form method="post" action="/purchases" class="card">@csrf
  <input type="hidden" name="form_token" value="{{ old('form_token', (string) Str::uuid()) }}">
  <input type="date" name="date" value="{{ old('date', now()->toDateString()) }}" required>
  <select name="ingredient_id">@foreach ($ingredients as $i) <option value="{{ $i->id }}">{{ $i->name }} ({{ $i->unit }})</option> @endforeach</select>
  <input type="number" step="0.01" min="0.01" name="qty" value="{{ old('qty') }}" placeholder="Jumlah" required>
  <input type="number" min="1" name="total_price" value="{{ old('total_price') }}" placeholder="Total harga (Rp)" required>
  <button>Simpan</button>
</form>
<div class="card"><table>
  <tr><th>Tanggal</th><th>Bahan</th><th>Jumlah</th><th>Total</th><th></th></tr>
  @foreach ($purchases as $p)
  <tr>
    <td>{{ $p->date }}</td><td>{{ $p->ingredient->name }}</td><td>{{ $p->qty + 0 }} {{ $p->ingredient->unit }}</td><td>@rp($p->total_price)</td>
    <td><form method="post" action="/purchases/{{ $p->id }}" onsubmit="return confirm('Hapus data ini?')">@csrf @method('delete')<button>Hapus</button></form></td>
  </tr>
  @endforeach
</table></div>
@endsection