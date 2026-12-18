@extends('layouts.app')

@section('title', 'Edit Perangkat TI')
@section('header', 'Edit Data Perangkat TI')
@section('subheader', $perangkat->kode_aset . ' — ' . $perangkat->nama_perangkat)

@section('content')
    <div class="max-w-4xl bg-[#FFFDFB] rounded-3xl border border-[#ECD6DF] p-6 shadow-xs">
        <form action="{{ route('perangkat.update', $perangkat) }}" method="POST">
            @csrf
            @method('PUT')
            @include('perangkat._form')
        </form>
    </div>
@endsection
