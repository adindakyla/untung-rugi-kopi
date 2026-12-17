
@extends('layout')

@section('content')

<div class="page-header">
    <div>
        <h1>{{ $menu->name }}</h1>
    </div>
</div>

<div class="panel">
    <div class="panel-header">
        <div>
            <h3 class="panel-title">Komposisi Bahan</h3>
            <p class="panel-description">Daftar bahan yang digunakan dalam menu.</p>
        </div>
    </div>

    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Bahan</th>
                    <th>Takaran</th>
                    <th>Biaya</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($lines as $l)
                    <tr>
                        <td>{{ $l['item']->ingredient->name }}</td>
                        <td>{{ $l['item']->qty + 0 }} {{ $l['item']->ingredient->unit }}</td>
                        <td>
                            @if ($l['cost'] !== null)
                                @rp($l['cost'])
                            @else
                                <span class="badge badge-warning">Belum ada data</span>
                            @endif
                        </td>
                        <td>
                            <form method="post"
                                action="/menus/{{ $menu->id }}/items/{{ $l['item']->id }}"
                                onsubmit="return confirm('Hapus bahan ini?')">
                                @csrf
                                @method('delete')
                                <button class="btn btn-danger" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="empty-state">
                            Belum ada bahan dalam resep ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($cost !== null)
        <div class="panel" style="margin-top: 20px;">
            <h3>Ringkasan Keuntungan</h3>

            <p>Total modal: <strong>@rp($cost)</strong></p>
            <p>Harga jual: <strong>@rp($menu->price)</strong></p>

            <p class="{{ $profit < 0 ? 'loss' : 'gain' }}">
                {{ $profit < 0 ? 'RUGI' : 'UNTUNG' }}
                @rp(abs($profit))
                ({{ number_format($percent, 1, ',', '.') }}%)
            </p>
        </div>
    @else
        <p class="alert alert-warning">
            Modal belum bisa dihitung. Lengkapi resep, pembelian, atau olahan.
        </p>
    @endif
</div>

<div class="panel">
    <h3 class="panel-title">Tambah atau Ubah Bahan</h3>

    <form method="post" action="/menus/{{ $menu->id }}/items">
        @csrf

        <div class="form-group">
            <label>Bahan</label>
            <select name="ingredient_id" required>
                @foreach ($ingredients as $i)
                    <option value="{{ $i->id }}">
                        {{ $i->name }} ({{ $i->unit }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Takaran</label>
            <input type="number" step="0.01" min="0.01"
                name="qty" placeholder="Masukkan takaran" required>
        </div>

        <button type="submit" class="btn btn-primary">Simpan Bahan</button>
    </form>
</div>

<div class="panel">
    <h3 class="panel-title">Ubah Harga Jual</h3>

    <form method="post" action="/menus/{{ $menu->id }}">
        @csrf
        @method('put')

        <div class="form-group">
            <label>Harga Jual</label>
            <input type="number" name="price"
                value="{{ $menu->price }}" min="1" required>
        </div>

        <button type="submit" class="btn btn-primary">Simpan Harga</button>
    </form>
</div>

<div class="panel">
    <h3 class="panel-title">Saran Harga Jual</h3>

    <form method="get">
        <div class="form-group">
            <label>Target Keuntungan (%)</label>
            <input type="number" name="target"
                value="{{ $target }}" min="0" max="95" required>
        </div>

        <button type="submit" class="btn btn-secondary">Hitung Harga</button>
    </form>

    @if ($suggest)
        <div class="alert alert-success" style="margin-top: 15px;">
            Harga yang disarankan:
            <strong>@rp($suggest)</strong>
        </div>
    @endif
</div>

@endsection
