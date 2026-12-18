@extends('layouts.app')

@section('title', 'Akses Ditolak')
@section('header', '403 — Akses Ditolak')

@section('content')
    <div class="max-w-lg mx-auto my-12 bg-[#FFFDFB] rounded-3xl border border-[#F1D5DF] p-8 text-center shadow-sm">
        <div class="w-14 h-14 mx-auto rounded-2xl bg-[#FCE2EA] text-[#C84573] flex items-center justify-center mb-4 border border-[#F3B5C8]">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
            </svg>
        </div>
        <h2 class="font-serif italic text-xl font-bold text-[#2F3A26]">Anda Tidak Memiliki Hak Akses</h2>
        <p class="text-sm text-[#6E7D5E] mt-2">
            {{ $exception->getMessage() ?: 'Halaman atau tindakan ini hanya diperbolehkan untuk peran yang berwenang.' }}
        </p>
        <div class="mt-6">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center px-5 py-2.5 rounded-full bg-[#E15888] hover:bg-[#CD4575] text-white text-xs font-semibold shadow-sm transition">
                Kembali ke Dashboard
            </a>
        </div>
    </div>
@endsection
