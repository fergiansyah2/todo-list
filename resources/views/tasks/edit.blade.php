@extends('layouts.app')

@section('content')

<h4>Edit Tugas</h4>

<form action="{{ route('tasks.update', $task->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-2">
        <label>Judul</label>
        <input type="text" name="title" value="{{ $task->title }}" class="form-control">
        @error('title')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-2">
        <label>Deskripsi</label>
        <textarea name="description" class="form-control">{{ $task->description }}</textarea>
    </div>

    <button class="btn btn-success">Update</button>
    <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Kembali</a>
</form>

@endsection
