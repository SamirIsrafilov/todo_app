@extends('layouts.app')

@section('title', 'Yeni tapşırıq')

@section('content')
    <div class="card">
        <h1>Yeni tapşırıq</h1>
        <p><a href="{{ route('tasks.index') }}">← Siyahıya qayıt</a></p>

        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        <form action="{{ route('tasks.store') }}" method="POST">
            @csrf

            <div class="field">
                <label for="title">Başlıq</label>
                <input type="text" id="title" name="title" value="{{ old('title') }}">
                @error('title')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="description">Təsvir</label>
                <textarea id="description" name="description" rows="4">{{ old('description') }}</textarea>
                @error('description')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit">Əlavə et</button>
        </form>
    </div>
@endsection
