
@extends('layout')

@section('content')

<div class="page-header">
    <div>
        <h1>Olahan Bahan</h1>
        
    </div>
</div>

<div class="panel">
    <div class="panel-header">
        <div>
            <h3 class="panel-title">Tambah Produksi</h3>
            <p class="panel-description">Masukkan bahan awal dan hasil pengolahan.</p>
        </div>
    </div>

    <form method="post" action="/productions">
        @csrf

        <input type="hidden" name="form_token"
            value="{{ old('form_token', (string) Str::uuid()) }}">

        <div class="form-grid">
            <div class="form-group">
                <label>Tanggal Produksi</label>
                <input type="date" name="date"
                    value="{{ old('date', now()->toDateString()) }}" required>
            </div>

            <div class="form-group">
                <label>Bahan Asal</label>
                <select name="source_id" required>
                    @foreach ($sources as $i)
                        <option value="{{ $i->id }}"
                            @selected(old('source_id') == $i->id)>
                            {{ $i->name }} ({{ $i->unit }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Berat Awal</label>
                <input type="number" step="0.01" min="0.01"
                    name="input_qty" value="{{ old('input_qty') }}"
                    placeholder="Masukkan berat awal" required>
            </div>

            <div class="form-group">
                <label>Bahan Hasil</label>
                <select name="result_id" required>
                    @foreach ($results as $i)
                        <option value="{{ $i->id }}"
                            @selected(old('result_id') == $i->id)>
                            {{ $i->name }} ({{ $i->unit }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Berat Hasil</label>
                <input type="number" step="0.01" min="0.01"
                    name="output_qty" value="{{ old('output_qty') }}"
                    placeholder="Masukkan berat hasil" required>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">
            Simpan Produksi
        </button>
    </form>
</div>

<div class="panel">
    <div class="panel-header">
        <div>
            <h3 class="panel-title">Riwayat Produksi</h3>
            <p class="panel-description">Daftar seluruh proses pengolahan bahan.</p>
        </div>
    </div>

    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Proses Pengolahan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($productions as $p)
                    <tr>
                        <td>{{ $p->date }}</td>

                        <td>
                            {{ $p->input_qty + 0 }}
                            {{ $p->source->unit }}
                            {{ $p->source->name }}

                            <span style="color: var(--muted);">→</span>

                            {{ $p->output_qty + 0 }}
                            {{ $p->result->unit }}
                            {{ $p->result->name }}
                        </td>

                        <td>
                            <form method="post"
                                action="/productions/{{ $p->id }}"
                                onsubmit="return confirm('Yakin ingin menghapus produksi ini?')">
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
                        <td colspan="3" class="empty-state">
                            Belum ada riwayat produksi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
