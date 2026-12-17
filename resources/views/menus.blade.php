
@extends('layout')

@section('content')

<div class="page-header">
    <div>
        <h1>Analisis Untung Rugi</h1>
    </div>
</div>

<div class="panel">
    <div class="panel-header">
        <div>
            <h3 class="panel-title">Analisis Keuntungan Menu</h3>
            <p class="panel-description">
                Perbandingan biaya modal dengan harga jual setiap menu.
            </p>
        </div>
    </div>

    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nama Menu</th>
                    <th>Modal</th>
                    <th>Harga Jual</th>
                    <th>Hasil</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($rows as $r)
                    <tr>
                        <td>
                            <a href="/menus/{{ $r['menu']->id }}">
                                {{ $r['menu']->name }}
                            </a>
                        </td>

                        <td>
                            @if ($r['cost'] !== null)
                                @rp($r['cost'])
                            @else
                                <span class="badge badge-warning">
                                    Belum lengkap
                                </span>
                            @endif
                        </td>

                        <td>@rp($r['menu']->price)</td>

                        <td>
                            @if ($r['profit'] === null)
                                <span class="badge badge-warning">
                                    Belum lengkap
                                </span>

                            @elseif ($r['profit'] < 0)
                                <span class="loss">
                                    RUGI @rp(abs($r['profit']))
                                    ({{ number_format($r['percent'], 1, ',', '.') }}%)
                                </span>

                            @else
                                <span class="gain">
                                    UNTUNG @rp($r['profit'])
                                    ({{ number_format($r['percent'], 1, ',', '.') }}%)
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="empty-state">
                            Belum ada menu yang tersedia.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="panel">
    <div class="panel-header">
        <div>
            <h3 class="panel-title">Tambah Menu Baru</h3>
            <p class="panel-description">
                Tambahkan menu beserta harga jualnya.
            </p>
        </div>
    </div>

    <form method="post" action="/menus">
        @csrf

        <div class="form-grid">
            <div class="form-group">
                <label>Nama Menu</label>
                <input name="name" value="{{ old('name') }}"
                    placeholder="Contoh: Es Kopi Susu" required>
            </div>

            <div class="form-group">
                <label>Harga Jual (Rp)</label>
                <input type="number" name="price"
                    value="{{ old('price') }}"
                    placeholder="Masukkan harga jual" min="1" required>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">
            Tambah Menu
        </button>
    </form>
</div>

@endsection
