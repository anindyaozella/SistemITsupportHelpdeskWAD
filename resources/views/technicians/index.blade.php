@extends('layouts.app')
@section('content')
<section class="page">
    <div class="header">
        <div><h2>Dashboard</h2><p>Ringkasan Modul Teknisi / Support Staff</p></div>
        <a class="button" href="#form-teknisi">+ Tambah Teknisi</a>
    </div>
    <div class="stats">
        <div class="card"><span>👨‍💻 Total Teknisi</span><b>{{ $total }}</b></div>
        <div class="card"><span>✓ Teknisi Aktif</span><b>{{ $aktif }}</b></div>
        <div class="card"><span>◆ Jenis Keahlian</span><b>{{ $keahlian }}</b></div>
        <div class="card"><span>⌁ Support Network</span><b>{{ $network }}</b></div>
    </div>
    <div class="box">
        <h3>Tentang Modul Teknisi</h3>
        <p>Modul Teknisi / Support Staff digunakan untuk mengelola data teknisi IT, keahlian khusus, serta kontak internal.</p>
        <h4>Keahlian yang tersedia</h4>
        <div class="skills"><span>Network</span><span>Database</span><span>Hardware</span><span>Software</span></div>
    </div>
</section>

<section class="page" id="data-teknisi">
    <div class="header"><div><h2>Data Teknisi</h2><p>Pengelolaan teknisi IT dan support staff.</p></div></div>
    <div class="box" id="form-teknisi">
        <h3>Tambah Teknisi</h3>
        <form method="POST" action="{{ route('technicians.store') }}" class="tech-form">
            @csrf
            <label>Kode Teknisi</label><input name="kode" placeholder="Contoh: IT-004" required>
            <label>Nama</label><input name="nama" placeholder="Nama teknisi" required>
            <label>Departemen</label><input name="departemen" placeholder="Departemen" required>
            <label>Keahlian</label><select name="keahlian"><option>Network</option><option>Database</option><option>Hardware</option><option>Software</option></select>
            <label>Telepon</label><input name="telepon" placeholder="Nomor telepon" required>
            <label>Status</label><select name="status"><option>Aktif</option><option>Tidak Aktif</option></select>
            <button type="submit">Simpan Teknisi</button>
        </form>
    </div>
    <div class="box">
        <h3>Daftar Teknisi</h3>
        <form method="GET" action="{{ route('technicians.index') }}">
            <input id="search" name="cari" value="{{ request('cari') }}" placeholder="Cari teknisi...">
            <button type="submit">Cari</button>
        </form>
        <div class="table-wrap"><table>
            <thead><tr><th>ID</th><th>Teknisi</th><th>Departemen</th><th>Keahlian</th><th>Kontak</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($teknisi as $item)
                <tr>
                    <td>{{ $item->kode }}</td><td>{{ $item->nama }}</td><td>{{ $item->departemen }}</td>
                    <td>{{ $item->keahlian }}</td><td>{{ $item->telepon }}</td>
                    <td><span class="badge {{ $item->status == 'Aktif' ? '' : 'inactive' }}">{{ $item->status }}</span></td>
                    <td class="actions">
                        <details><summary class="button small">Edit</summary>
                            <form method="POST" action="{{ route('technicians.update', $item) }}" class="tech-form edit-form">
                                @csrf @method('PUT')
                                <input name="kode" value="{{ $item->kode }}" required>
                                <input name="nama" value="{{ $item->nama }}" required>
                                <input name="departemen" value="{{ $item->departemen }}" required>
                                <select name="keahlian">@foreach(['Network','Database','Hardware','Software'] as $skill)<option @selected($item->keahlian == $skill)>{{ $skill }}</option>@endforeach</select>
                                <input name="telepon" value="{{ $item->telepon }}" required>
                                <select name="status"><option @selected($item->status=='Aktif')>Aktif</option><option @selected($item->status=='Tidak Aktif')>Tidak Aktif</option></select>
                                <button>Simpan</button>
                            </form>
                        </details>
                        <form method="POST" action="{{ route('technicians.destroy', $item) }}" onsubmit="return confirm('Hapus data teknisi ini?')">
                            @csrf @method('DELETE')<button class="delete small">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">Data teknisi belum tersedia.</td></tr>
            @endforelse
            </tbody>
        </table></div>
    </div>
</section>
@endsection
