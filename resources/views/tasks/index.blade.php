@extends('layouts.app')

@section('title', 'Tapşırıqlar')

@section('content')
    @php
        $query = request()->except(['page', 'status']);
    @endphp

    <div class="card">
        <div class="header">
            <h1>Tapşırıqlar</h1>
            <a href="{{ route('tasks.create') }}" class="btn">Yeni tapşırıq</a>
        </div>

        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        <div class="filters">
            <a href="{{ route('tasks.index', $query) }}"
               class="{{ $status === null ? 'active' : '' }}">Hamısı ({{ $counts['all'] }})</a>
            <a href="{{ route('tasks.index', $query + ['status' => 'pending']) }}"
               class="{{ $status === 'pending' ? 'active' : '' }}">Gözləyən ({{ $counts['pending'] }})</a>
            <a href="{{ route('tasks.index', $query + ['status' => 'completed']) }}"
               class="{{ $status === 'completed' ? 'active' : '' }}">Tamamlanmış ({{ $counts['completed'] }})</a>
        </div>

        <form action="{{ route('tasks.index') }}" method="GET" class="search">
            @if ($status)
                <input type="hidden" name="status" value="{{ $status }}">
            @endif

            <input type="text" name="search" value="{{ $search }}"
                   placeholder="Başlıq və ya təsvirdə axtar" maxlength="100">

            <select name="sort" onchange="this.form.submit()">
                <option value="newest" @selected($sort === 'newest')>Əvvəl yenilər</option>
                <option value="oldest" @selected($sort === 'oldest')>Əvvəl köhnələr</option>
            </select>

            <button type="submit">Axtar</button>

            @if ($search !== '')
                <a href="{{ route('tasks.index', request()->except(['page', 'search'])) }}" class="btn-small">Təmizlə</a>
            @endif
        </form>

        @if ($tasks->isEmpty())
            <p class="empty">
                @if ($search !== '')
                    "{{ $search }}" üzrə nəticə tapılmadı.
                @elseif ($status === 'completed')
                    Tamamlanmış tapşırıq yoxdur.
                @elseif ($status === 'pending')
                    Gözləyən tapşırıq yoxdur.
                @else
                    Hələ tapşırıq yoxdur. "Yeni tapşırıq" düyməsi ilə birincisini əlavə edin.
                @endif
            </p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Başlıq</th>
                        <th>Təsvir</th>
                        <th>Status</th>
                        <th>Tarix</th>
                        <th>Əməliyyatlar</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tasks as $task)
                        <tr>
                            <td>{{ $task->id }}</td>
                            <td class="{{ $task->is_completed ? 'done-text' : '' }}">{{ $task->title }}</td>
                            <td>{{ $task->description ?? '-' }}</td>
                            <td>
                                @if ($task->is_completed)
                                    <span class="badge done">Tamamlanıb</span>
                                @else
                                    <span class="badge pending">Gözləyir</span>
                                @endif
                            </td>
                            <td>{{ $task->created_at->format('d.m.Y H:i') }}</td>
                            <td class="actions">
                                <form action="{{ route('tasks.toggle', $task) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn-small">
                                        {{ $task->is_completed ? 'Geri qaytar' : 'Tamamla' }}
                                    </button>
                                </form>

                                <a href="{{ route('tasks.edit', $task) }}" class="btn-small">Redaktə</a>

                                <form action="{{ route('tasks.destroy', $task) }}" method="POST"
                                      onsubmit="return confirm('Bu tapşırığı silmək istədiyinizə əminsiniz?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-small danger">Sil</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="pager">
                <span class="total">Tapılan: {{ $tasks->total() }}</span>
                {{ $tasks->links('pagination::default') }}
            </div>
        @endif
    </div>
@endsection