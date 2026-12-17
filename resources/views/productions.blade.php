@extends('layout')
@section('content')
<h1>Olahan (misalnya giling kopi)</h1>
<form method="post" action="/productions" class="card">@csrf
  <input type="hidden" name="form_token" value="{{ old('form_token', (string) Str::uuid()) }}">
  <input type="date" name="date" value="{{ old('date', now()->toDateString()) }}" required>
  <div>Bahan asal <select name="source_id">@foreach ($sources as $i) <option value="{{ $i->id }}">{{ $i->name }}</option> @endforeach</select>
  <input type="number" step="0.01" min="0.01" name="input_qty" placeholder="Berat awal" required></div>
  <div>Menjadi <select name="result_id">@foreach ($results as $i) <option value="{{ $i->id }}">{{ $i->name }}</option> @endforeach</select>
  <input type="number" step="0.01" min="0.01" name="output_qty" placeholder="Berat hasil" required></div>
  <button>Simpan</button>
</form>
<div class="card"><table>
  <tr><th>Tanggal</th><th>Olahan</th><th></th></tr>
  @foreach ($productions as $p)
  <tr>
    <td>{{ $p->date }}</td><td>{{ $p->input_qty + 0 }} {{ $p->source->unit }} {{ $p->source->name }} menjadi {{ $p->output_qty + 0 }} {{ $p->result->unit }} {{ $p->result->name }}</td>
    <td><form method="post" action="/productions/{{ $p->id }}">@csrf @method('delete')<button>Hapus</button></form></td>
  </tr>
  @endforeach
</table></div>
@endsection