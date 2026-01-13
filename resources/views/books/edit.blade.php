@extends('layouts.app')

@section('title', 'Редактировать книгу')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Редактировать книгу</div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('books.update', $book->id) }}">
                        @csrf
                        @method('PATCH')

                        <div class="mb-3">
                            <label for="name" class="form-label">Название *</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                   id="name" name="name" value="{{ old('name', $book->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Описание *</label>
                            <textarea class="form-control @error('description') is-invalid @enderror"
                                      id="description" name="description" rows="5" required>{{ old('description', $book->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="created_date" class="form-label">Дата создания *</label>
                            <input type="date" class="form-control @error('created_date') is-invalid @enderror"
                                   id="created_date" name="created_date"
                                   value="{{ old('created_date', $book->created_date->format('Y-m-d')) }}" required>
                            @error('created_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="author_id" class="form-label">Автор *</label>
                            <select class="form-select @error('author_id') is-invalid @enderror"
                                    id="author_id" name="author_id" required>
                                <option value="">Выберите автора</option>
                                @foreach($authors as $author)
                                    <option value="{{ $author->id }}"
                                            {{ old('author_id', $book->author_id) == $author->id ? 'selected' : '' }}>
                                        {{ $author->first_name }} {{ $author->last_name }} {{ $author->father_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('author_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="company_id" class="form-label">Компания *</label>
                            <select class="form-select @error('company_id') is-invalid @enderror"
                                    id="company_id" name="company_id" required>
                                <option value="">Выберите компанию</option>
                                @foreach($companies as $company)
                                    <option value="{{ $company->id }}"
                                            {{ old('company_id', $book->company_id) == $company->id ? 'selected' : '' }}>
                                        {{ $company->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('company_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Обновить</button>
                            <a href="{{ route('books.index') }}" class="btn btn-secondary">Отмена</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

