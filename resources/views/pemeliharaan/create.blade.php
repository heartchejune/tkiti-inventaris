@extends('layouts.app')

@section('title', 'Catat Pengecekan / Lapor Kerusakan')
@section('header', 'Catat Pengecekan & Laporan Kerusakan')
@section('subheader', 'Modul 3 — Catat kondisi perangkat sebelum/sesudah ujian atau buat laporan kendala baru')

@section('content')
    <div class="max-w-4xl bg-[#FFFDFB] rounded-3xl border border-[#ECD6DF] p-6 shadow-xs">
        <form action="{{ route('pemeliharaan.store') }}" method="POST">
            @csrf
            @include('pemeliharaan._form')
        </form>
    </div>
@endsection
