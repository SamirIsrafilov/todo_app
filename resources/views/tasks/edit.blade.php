@extends('layouts.app')

@section('title', 'Tapşırığı redaktə et')

@section('content')
    <div class="card">
        <h1>Tapşırığı redaktə et</h1>

        <p><a href="{{ route('tasks.index') }}">← Siyahıya qayıt</a></p>

        <form action="{{ route('tasks.update', $task) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="field">
                <label for="title">Başlıq</label>
                <input type="text" id="title" name="title" value="{{ old('title', $task->title) }}">
                @error('title')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="description">Təsvir</label>
                <textarea id="description" name="description" rows="4">{{ old('description', $task->description) }}</textarea>
                @error('description')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit">Yadda saxla</button>
        </form>
    </div>
@endsection