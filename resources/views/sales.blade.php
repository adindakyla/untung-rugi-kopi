@extends('layout')
@section('content')
<h1>Penjualan Harian</h1>
<form method="post" action="/sales" class="card">@csrf
  <input type="hidden" name="form_token" value="{{ old('form_token', (string) Str::uuid()) }}">
  <input type="date" name="date" value="{{ old('date', now()->toDateString()) }}" required>
  <select name="menu_id">@foreach ($menus as $m) <option value="{{ $m->id }}">{{ $m->name }}</option> @endforeach</select>
  <input type="number" min="1" name="cups" placeholder="Jumlah gelas" required>
  <button>Simpan</button>
</form>
<div class="card"><h3>Ringkasan per hari</h3><table>
  <tr><th>Tanggal</th><th>Penjualan</th><th>Modal</th><th>Laba kotor</th></tr>
  @foreach ($days as $d)
  <tr><td>{{ $d->date }}</td><td>@rp($d->revenue)</td><td>@rp($d->total_cost)</td><td>@rp($d->revenue - $d->total_cost)</td></tr>
  @endforeach
</table></div>
<div class="card"><h3>Catatan terakhir</h3><table>
  @foreach ($sales as $s)
  <tr>
    <td>{{ $s->date }}</td><td>{{ $s->menu->name }}</td><td>{{ $s->cups }} gelas</td>
    <td><form method="post" action="/sales/{{ $s->id }}">@csrf @method('delete')<button>Hapus</button></form></td>
  </tr>
  @endforeach
</table></div>
@endsection