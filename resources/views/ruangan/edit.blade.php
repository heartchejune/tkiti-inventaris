@extends('layouts.app')

@section('title', 'Edit Ruangan CBT')
@section('header', 'Edit Data Ruangan')
@section('subheader', $ruangan->kode_ruang . ' — ' . $ruangan->nama_ruang)

@section('content')
    <div class="max-w-3xl bg-[#FFFDFB] rounded-3xl border border-[#ECD6DF] p-6 shadow-xs">
        <form action="{{ route('ruangan.update', $ruangan) }}" method="POST">
            @csrf
            @method('PUT')
            @include('ruangan._form')
        </form>
    </div>
@endsection
