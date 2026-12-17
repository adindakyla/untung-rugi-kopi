
@extends('layout')

@section('content')

<div class="page-header">
    <div>
        <h1>Penjualan Harian</h1>
       
    </div>
</div>

{{-- Form Tambah Penjualan --}}
<div class="panel">
    <div class="panel-header">
        <div>
            <h3 class="panel-title">Tambah Penjualan</h3>
            <p class="panel-description">
                Masukkan tanggal, menu, dan jumlah gelas yang terjual.
            </p>
        </div>
    </div>

    <form method="post" action="/sales">
        @csrf

        <input type="hidden" name="form_token"
            value="{{ old('form_token', (string) Str::uuid()) }}">

        <div class="form-grid">
            <div class="form-group">
                <label>Tanggal Penjualan</label>
                <input type="date" name="date"
                    value="{{ old('date', now()->toDateString()) }}" required>
            </div>

            <div class="form-group">
                <label>Pilih Menu</label>
                <select name="menu_id" required>
                    @foreach ($menus as $m)
                        <option value="{{ $m->id }}"
                            @selected(old('menu_id') == $m->id)>
                            {{ $m->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Jumlah Gelas</label>
                <input type="number" min="1" name="cups"
                    value="{{ old('cups') }}"
                    placeholder="Masukkan jumlah gelas" required>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">
            Simpan Penjualan
        </button>
    </form>
</div>

{{-- Ringkasan Penjualan --}}
<div class="panel">
    <div class="panel-header">
        <div>
            <h3 class="panel-title">Ringkasan per Hari</h3>
            <p class="panel-description">
                Informasi pendapatan, modal, dan laba kotor.
            </p>
        </div>
    </div>

    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Penjualan</th>
                    <th>Modal</th>
                    <th>Laba Kotor</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($days as $d)
                    @php
                        $profit = $d->revenue - $d->total_cost;
                    @endphp

                    <tr>
                        <td>{{ $d->date }}</td>
                        <td>@rp($d->revenue)</td>
                        <td>@rp($d->total_cost)</td>
                        <td>
                            <span class="{{ $profit < 0 ? 'loss' : 'gain' }}">
                                @rp($profit)
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="empty-state">
                            Belum ada data penjualan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Riwayat Penjualan --}}
<div class="panel">
    <div class="panel-header">
        <div>
            <h3 class="panel-title">Catatan Terakhir</h3>
            <p class="panel-description">
                Daftar transaksi penjualan yang telah dicatat.
            </p>
        </div>
    </div>

    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Nama Menu</th>
                    <th>Jumlah</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($sales as $s)
                    <tr>
                        <td>{{ $s->date }}</td>
                        <td>{{ $s->menu->name }}</td>
                        <td>{{ $s->cups }} gelas</td>
                        <td>
                            <form method="post"
                                action="/sales/{{ $s->id }}"
                                onsubmit="return confirm('Yakin ingin menghapus penjualan ini?')">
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
                        <td colspan="4" class="empty-state">
                            Belum ada catatan penjualan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
