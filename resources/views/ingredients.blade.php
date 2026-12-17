@extends('layout')
@section('content')
<h1>Bahan</h1>
<form method="post" action="/ingredients" class="card">@csrf
  <input name="name" placeholder="Nama bahan" required>
  <select name="unit"><option>gram</option><option>ml</option><option>pcs</option></select>
  <select name="is_processed"><option value="0">Bahan dibeli</option><option value="1">Bahan olahan</option></select>
  <button>Simpan</button>
</form>
<div class="card"><table>
  <tr><th>Nama</th><th>Jenis</th><th>Biaya per satuan</th></tr>
  @foreach ($ingredients as $i)
  @php $unit = $calc->unitCost($i); @endphp
  <tr>
    <td>{{ $i->name }}</td><td>{{ $i->is_processed ? 'Olahan' : 'Dibeli' }}</td>
    <td>{{ $unit === null ? 'Belum ada data' : 'Rp'.number_format($unit, 2, ',', '.').' / '.$i->unit }}</td>
  </tr>
  @endforeach
</table></div>
@endsection