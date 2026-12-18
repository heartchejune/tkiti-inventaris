@extends('layouts.app')

@section('title', 'Tambah Ruangan CBT')
@section('header', 'Tambah Ruangan Baru')
@section('subheader', 'Modul 1 — Tambahkan ruangan baru beserta jumlah meja dan kapasitas bilik komputer')

@section('content')
    <div class="max-w-3xl bg-[#FFFDFB] rounded-3xl border border-[#ECD6DF] p-6 shadow-xs">
        <form action="{{ route('ruangan.store') }}" method="POST">
            @csrf
            @include('ruangan._form')
        </form>
    </div>
@endsection
