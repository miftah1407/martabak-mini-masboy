@extends('layouts.app')
@section('title', 'Beranda')
@section('content')
<style>
    .ph.ada-gambar::after{content:none !important;display:none !important}
    .ph > img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:center;display:block}
</style>
@php $rp = fn ($n) => \App\Support\Fmt::rp($n); @endphp
@php $rp = fn ($n) => \App\Support\Fmt::rp($n); @endphp

<section class="hero">
    <h2>Martabak Mini Masboy</h2>
    <p>Sistem kasir untuk mencatat pesanan, pembayaran, dan poin loyalty pelanggan dengan cepat.</p>
    <a class="btn" href="{{ route('kasir.index') }}">Mulai Transaksi ›</a>
    <span class="chev">›</span>
</section>

<div class="cols">
    <div>
        @if ($featured)
            <div class="featured">
                <div class="ph {{ $featured->gambar_url ? 'ada-gambar' : '' }}">
                    @if ($featured->gambar_url)<img src="{{ $featured->gambar_url }}" alt="{{ $featured->nama_menu }}">@endif
                </div>
                <div>
                    <div class="date">{{ \App\Support\Fmt::tanggal() }}</div>
                    <h3>{{ $featured->nama_menu }}</h3>
                    <p>{{ $featured->deskripsi }}. Menu terlaris minggu ini, siap dipesan.</p>
                    <a class="btn btn-line btn-xs" style="padding:6px 10px" href="{{ route('kasir.index', ['add' => $featured->id]) }}">Pesan ›</a>
                </div>
            </div>
        @endif

        <div class="search">
            <input id="q" type="text" placeholder="Cari menu...">
            <select id="label">
                <option value="">Labels</option>
                <option value="fav">Favorit</option>
                <option value="low">Stok menipis</option>
            </select>
            <select id="menuSel">
                <option value="">Menu</option>
                @foreach ($menus as $m)<option value="{{ $m->id }}">{{ $m->nama_menu }}</option>@endforeach
            </select>
        </div>

        <div class="stats">
            <div class="stat"><span>Transaksi</span><b>{{ $stat['transaksi'] }}</b></div>
            <div class="stat"><span>Pendapatan</span><b>{{ $rp($stat['pendapatan']) }}</b></div>
            <div class="stat"><span>Stok &lt; {{ config('masboy.stok_menipis') }}</span><b>{{ $stat['stok_menipis'] }}</b></div>
            <div class="stat"><span>Member</span><b>{{ $stat['member'] }}</b></div>
        </div>
    </div>

    <aside class="panel">
        <div class="panel-head"><span>Menu Populer</span><span>⌕</span></div>
        <div class="pop">
            @foreach ($populer as $m)
                <div class="pop-item f-item" data-id="{{ $m->id }}" data-q="{{ strtolower($m->nama_menu) }}"
                     data-low="{{ $m->stok < config('masboy.stok_menipis') ? 1 : 0 }}">
                    <div class="ph {{ $m->gambar_url ? 'ada-gambar' : '' }}">
                        @if ($m->gambar_url)<img src="{{ $m->gambar_url }}" alt="{{ $m->nama_menu }}" loading="lazy">@endif
                    </div>
                    <div>
                        <b>{{ $m->nama_menu }}</b>
                        <span>{{ $rp($m->harga) }} · stok {{ $m->stok }}</span>
                    </div>
                    <button type="button" class="heart" aria-label="Favorit">♡</button>
                </div>
            @endforeach
        </div>
    </aside>
</div>
@endsection