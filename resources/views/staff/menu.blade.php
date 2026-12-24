@extends('layouts.app')
@section('title', 'Kelola Menu')
@section('content')
@include('partials.judul', ['judul' => 'Kelola Menu'])

<div class="bar">
    <div class="search"><input type="text" placeholder="Cari Menu..." data-filter="#tbl"></div>
    <button type="button" class="btn" data-modal="m-menu" data-action="{{ route('menus.store') }}" data-title="Tambah Menu" data-btn="Simpan">+ Tambah</button>
</div>

<div class="tbl-wrap">
<table class="tbl" id="tbl">
    <thead><tr><th>#</th><th>Gambar</th><th>Nama Menu</th><th>Deskripsi</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse ($menus as $m)
        <tr>
            <td style="width:80px">
    @if ($m->gambar_url)
        <img src="{{ $m->gambar_url }}" alt="{{ $m->nama_menu }}"
             style="width:56px;height:56px;max-width:56px;object-fit:cover;border-radius:8px;display:block;border:1px solid #e5d3b8">
    @else
        <div style="width:56px;height:56px;border-radius:8px;display:flex;align-items:center;justify-content:center;background:#fff1c2;font-size:22px">🥞</div>
    @endif
</td>
            <td>{{ $m->nama_menu }}</td>
            <td>{{ $m->deskripsi }}</td>
            <td>{{ \App\Support\Fmt::rp($m->harga) }}</td>
            <td>{{ $m->stok }}</td>
            <td class="aksi">
                <button type="button" class="btn-xs" data-modal="m-menu" data-action="{{ route('menus.update', $m) }}" data-method="PUT"
                        data-title="Edit Menu" data-btn="Simpan Perubahan"
                        data-json="{{ json_encode(['nama_menu' => $m->nama_menu, 'deskripsi' => $m->deskripsi, 'harga' => $m->harga, 'stok' => $m->stok, 'gambar_url' => $m->gambar_url]) }}">Edit</button>
                <button type="button" class="btn-xs" data-modal="m-hapus" data-action="{{ route('menus.destroy', $m) }}" data-method="DELETE"
                        data-title="Hapus data?" data-pesan="Data yang dihapus tidak bisa dikembalikan.">Hapus</button>
            </td>
        </tr>
    @empty
        <tr><td colspan="7" class="muted">Belum ada menu.</td></tr>
    @endforelse
    </tbody>
</table>
</div>

<div class="modal" id="m-menu">
    <div class="modal-box">
        <h3 data-judul>Tambah Menu</h3>
        <form method="POST" action="#" enctype="multipart/form-data">
            @csrf
            <label class="lbl">Nama Menu</label>
            <input class="inp" name="nama_menu" maxlength="100" required>
            <label class="lbl">Deskripsi</label>
            <input class="inp" name="deskripsi" maxlength="255">
            <label class="lbl">Gambar Menu</label>
            <div class="gambar-prev" id="gambarPrev"><span>Belum ada gambar</span></div>
            <input class="inp" type="file" name="gambar" id="gambarInput" accept="image/png,image/jpeg,image/webp">
            <small class="muted">JPG, PNG, atau WEBP. Maksimal 2 MB.</small>
            <label class="cek-hapus" id="hapusWrap" style="display:none">
                <input type="checkbox" name="hapus_gambar" value="1"> Hapus gambar saat ini
            </label>
            <label class="lbl">Harga</label>
            <input class="inp" type="number" name="harga" min="0" required>
            <label class="lbl">Stok</label>
            <input class="inp" type="number" name="stok" min="0" required>
            <div class="modal-actions">
                <button type="button" class="btn btn-line" data-close>Batal</button>
                <button type="submit" class="btn" data-btn>Simpan</button>
            </div>
        </form>
    </div>
</div>
@include('partials.modal_hapus')

<script>
(function () {
    const prev = document.getElementById('gambarPrev');
    const input = document.getElementById('gambarInput');
    const hapusWrap = document.getElementById('hapusWrap');
    const kosong = '<span>Belum ada gambar</span>';
    const tampil = url => { prev.innerHTML = url ? '<img src="' + url + '" alt="Pratinjau">' : kosong; };

    document.addEventListener('click', e => {
        const t = e.target.closest('[data-modal="m-menu"]');
        if (!t) return;
        const j = t.dataset.json ? JSON.parse(t.dataset.json) : {};
        tampil(j.gambar_url || null);
        hapusWrap.style.display = j.gambar_url ? '' : 'none';
    });

    input.addEventListener('change', () => {
        const f = input.files[0];
        if (f) tampil(URL.createObjectURL(f));
    });
})();
</script>
@endsection