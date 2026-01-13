@extends('layouts.app')

@section('title', 'Книги')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Книги</h1>
        <a href="{{ route('books.create') }}" class="btn btn-primary">Добавить книгу</a>
    </div>

    <form method="GET" action="{{ route('books.index') }}" class="mb-4">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Поиск по названию..."
                   value="{{ request()->input('search') }}">
            <button type="submit" class="btn btn-outline-secondary">Поиск</button>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Название</th>
                    <th>Автор</th>
                    <th>Компания</th>
                    <th>Дата создания</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @forelse($books as $book)
                    <tr>
                        <td>{{ $book->id }}</td>
                        <td>{{ $book->name }}</td>
                        <td>{{ $book->author->first_name }} {{ $book->author->last_name }}</td>
                        <td>{{ $book->company->name }}</td>
                        <td>{{ $book->created_date->format('d.m.Y') }}</td>
                        <td>
                            <a href="{{ route('books.edit', $book->id) }}" class="btn btn-sm btn-warning">Редактировать</a>
                            <form action="{{ route('books.destroy', $book->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Вы уверены?')">Удалить</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">Книги не найдены</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $books->appends(request()->input())->links() }}
</div>
@endsection

