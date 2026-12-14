@extends('layouts.app')

@section('title', 'Pengumuman PPDB')

@use('App\Enums\KategoriPengumuman')

@php
    $filterAktif = $filterPencarian !== null || $filterKategori !== null;

    $labelKategori = fn (?string $kategori): string => KategoriPengumuman::tryFrom((string) $kategori)?->label() ?? 'Umum';

    // Pengumuman dapat dibaca publik. Bila yang membuka adalah calon siswa yang
    // login, halaman memakai kerangka dashboard (sidebar + topbar). Admin dan
    // panitia hanya diberi tautan kembali ke dashboard-nya.
    $pengguna = auth()->user();
    $sebagaiSiswa = $pengguna !== null && $pengguna->hasRole(\App\Enums\UserRole::CalonSiswa);
    $tautanDashboard = match (true) {
        $pengguna === null => null,
        $pengguna->hasRole(\App\Enums\UserRole::Admin) => route('admin.dashboard'),
        $pengguna->hasRole(\App\Enums\UserRole::Panitia) => route('panitia.dashboard'),
        default => route('siswa.dashboard'),
    };
    $namaSiswa = $pengguna?->calonSiswa?->nama_lengkap ?? $pengguna?->name ?? 'Calon Siswa';
@endphp

@section('content')
    @if ($sebagaiSiswa)
        {{-- Kerangka dashboard Calon Siswa --}}
        <div class="min-h-screen flex bg-[#F8FAFC] text-[#0F2942]">
            @include('siswa.partials.sidebar')

            <div class="flex-1 flex flex-col min-w-0">
                @include('siswa.partials.topbar', [
                    'kategoriTopbar' => 'Pengumuman PPDB',
                    'judulTopbar' => 'Pengumuman PPDB',
                ])

                <div class="flex-1 flex flex-col">
                    @include('pengumuman.partials.konten-index')
                </div>
            </div>
        </div>
    @else
        {{-- Kerangka publik: pengunjung belum login, Admin, dan Panitia --}}
        <div class="min-h-screen flex flex-col bg-[#F8FAFC] text-[#0F2942]">
            @include('pengumuman.partials.navbar-publik', ['tautanDashboard' => $tautanDashboard])

            <main class="flex-1 bg-[#F8FAFC]">
                @include('pengumuman.partials.konten-index')
            </main>

            <footer class="bg-[#0B2C59] text-blue-100">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <p class="text-sm font-semibold text-white">SIPADU &mdash; Sistem Informasi Penerimaan Peserta Didik Baru</p>
                    <a href="{{ route('beranda') }}" class="text-sm font-semibold text-blue-200 hover:text-white transition-colors">
                        Kembali ke Beranda
                    </a>
                </div>
            </footer>
        </div>
    @endif
@endsection

@if ($sebagaiSiswa)
    @include('siswa.partials.scripts')
@endif