@extends('layouts.app')

@section('content')

<h4>Tambah Tugas</h4>

<form action="{{ route('tasks.store') }}" method="POST">
    @csrf

    <div class="mb-2">
        <label>Judul</label>
        <input type="text" name="title" class="form-control">
        @error('title')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-2">
        <label>Deskripsi</label>
        <textarea name="description" class="form-control"></textarea>
    </div>

    <button class="btn btn-success">Simpan</button>
    <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Kembali</a>
</form>

@endsection
