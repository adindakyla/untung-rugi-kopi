
@extends('layout')

@section('content')

<div class="page-container">

    <div class="page-header">
        <h1>Bahan</h1>
    </div>

    <div class="panel">

        <div class="panel-header">
            <div class="panel-icon">
                <i data-lucide="package-plus"></i>
            </div>

            <div>
                <h2 class="panel-title">Tambah Bahan</h2>
                <p class="panel-description">
                    Masukkan informasi bahan baru.
                </p>
            </div>
        </div>

        <form method="POST" action="/ingredients">
            @csrf

            <div class="form-grid">

                <div class="form-group">
                    <label>Nama Bahan</label>
                    <input name="name" placeholder="Nama bahan" required>
                </div>

                <div class="form-group">
                    <label>Satuan</label>
                    <select name="unit">
                        <option value="gram">Gram</option>
                        <option value="ml">Mililiter</option>
                        <option value="pcs">Pieces</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Jenis Bahan</label>
                    <select name="is_processed">
                        <option value="0">Bahan dibeli</option>
                        <option value="1">Bahan olahan</option>
                    </select>
                </div>

            </div>

            <button class="btn btn-primary" type="submit">
                <i data-lucide="plus"></i>
                Simpan Bahan
            </button>
        </form>

    </div>

    <div class="panel">

        <div class="panel-header">
            <div>
                <h2 class="panel-title">Daftar Bahan</h2>
                <p class="panel-description">
                    Informasi seluruh bahan terdaftar.
                </p>
            </div>
        </div>

        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Jenis</th>
                        <th>Biaya per Satuan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($ingredients as $i)
                        @php
                            $unit = $calc->unitCost($i);
                        @endphp

                        <tr>
                            <td>{{ $i->name }}</td>

                            <td>
                                @if($i->is_processed)
                                    <span class="badge badge-neutral">Olahan</span>
                                @else
                                    <span class="badge badge-success">Dibeli</span>
                                @endif
                            </td>

                            <td>
                                {{ $unit === null
                                    ? 'Belum ada data'
                                    : 'Rp'.number_format($unit, 2, ',', '.').' / '.$i->unit
                                }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="empty-state">
                                Belum ada bahan terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>

@endsection
