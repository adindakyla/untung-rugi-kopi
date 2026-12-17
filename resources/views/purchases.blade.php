
@extends('layout')

@section('content')

<div class="page-header">
    <div>
        <h1>Pembelian Bahan</h1>
       
    </div>
</div>

<div class="panel">
    <div class="panel-header">
        <div>
            <h3 class="panel-title">Tambah Pembelian</h3>
            <p class="panel-description">
                Masukkan informasi bahan yang dibeli.
            </p>
        </div>
    </div>

    <form method="post" action="/purchases">
        @csrf

        <input type="hidden" name="form_token"
            value="{{ old('form_token', (string) Str::uuid()) }}">

        <div class="form-grid">
            <div class="form-group">
                <label>Tanggal Pembelian</label>
                <input type="date" name="date"
                    value="{{ old('date', now()->toDateString()) }}" required>
            </div>

            <div class="form-group">
                <label>Pilih Bahan</label>
                <select name="ingredient_id" required>
                    @foreach ($ingredients as $i)
                        <option value="{{ $i->id }}"
                            @selected(old('ingredient_id') == $i->id)>
                            {{ $i->name }} ({{ $i->unit }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Jumlah Pembelian</label>
                <input type="number" step="0.01" min="0.01"
                    name="qty" value="{{ old('qty') }}"
                    placeholder="Masukkan jumlah" required>
            </div>

            <div class="form-group">
                <label>Total Harga (Rp)</label>
                <input type="number" min="1" name="total_price"
                    value="{{ old('total_price') }}"
                    placeholder="Masukkan total harga" required>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">
            Simpan Pembelian
        </button>
    </form>
</div>

<div class="panel">
    <div class="panel-header">
        <div>
            <h3 class="panel-title">Riwayat Pembelian</h3>
            <p class="panel-description">
                Daftar seluruh transaksi pembelian bahan.
            </p>
        </div>
    </div>

    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Bahan</th>
                    <th>Jumlah</th>
                    <th>Total Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($purchases as $p)
                    <tr>
                        <td>{{ $p->date }}</td>
                        <td>{{ $p->ingredient->name }}</td>
                        <td>
                            {{ $p->qty + 0 }}
                            {{ $p->ingredient->unit }}
                        </td>
                        <td>@rp($p->total_price)</td>
                        <td>
                            <form method="post"
                                action="/purchases/{{ $p->id }}"
                                onsubmit="return confirm('Hapus data ini?')">
                                @csrf
                                @method('delete')

                                <button type="submit" class="btn btn-danger">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty-state">
                            Belum ada riwayat pembelian bahan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
