@extends('layouts.app')

@section('title', 'Edit ' . $pemeliharaan->kode_log)
@section('header', auth()->user()->isAdmin() ? 'Tangani / Perbarui Log Pemeliharaan' : 'Edit Laporan Pengecekan')
@section('subheader', $pemeliharaan->kode_log . ' — ' . $pemeliharaan->perangkat->nama_perangkat)

@section('content')
    <div class="max-w-4xl bg-[#FFFDFB] rounded-3xl border border-[#ECD6DF] p-6 shadow-xs">
        <form action="{{ route('pemeliharaan.update', $pemeliharaan) }}" method="POST">
            @csrf
            @method('PUT')
            @include('pemeliharaan._form')
        </form>
    </div>
@endsection
