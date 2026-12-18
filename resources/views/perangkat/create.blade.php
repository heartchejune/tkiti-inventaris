@extends('layouts.app')

@section('title', 'Tambah Perangkat TI')
@section('header', 'Tambah Perangkat TI Baru')
@section('subheader', 'Modul 2 — Daftarkan PC Klien, Server, Jaringan, CCTV, Kabel, atau UPS Ruang CBT')

@section('content')
    <div class="max-w-4xl bg-[#FFFDFB] rounded-3xl border border-[#ECD6DF] p-6 shadow-xs">
        <form action="{{ route('perangkat.store') }}" method="POST">
            @csrf
            @include('perangkat._form')
        </form>
    </div>
@endsection
