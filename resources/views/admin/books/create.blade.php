@extends('layouts.app')
@section('title', 'Иловаи китоб')
@section('content')
<span class="page-eyebrow">Феҳрист</span>
<h1>Иловаи китоби нав</h1>
@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
        </ul>
    </div>
@endif
<form method="POST" action="{{ route('admin.books.store') }}" enctype="multipart/form-data" class="surface-card p-4 mt-4">
    @csrf
    <div class="mb-3">
        <label class="form-label">Сарлавҳа</label>
        <input name="title" class="form-control" value="{{ old('title') }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Муаллиф</label>
        <input name="author" class="form-control" value="{{ old('author') }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label" for="category_id">Категория</label>
        <select name="category_id" id="category_id" class="form-select" required>
            <option value="" disabled {{ old('category_id') ? '' : 'selected' }}>Категорияро интихоб кунед</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        @if($categories->isEmpty())
            <div class="form-text text-danger">Пеш аз иловаи китоб, аввал <a href="{{ route('admin.categories.create') }}">категория созед</a>.</div>
        @endif
    </div>
    <div class="mb-3">
        <label class="form-label">Тавсиф</label>
        <textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Нарх (сомонӣ)</label>
        <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price') }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Сурати муқова</label>
        <input type="file" name="cover" class="form-control" accept="image/*" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Файли китоб (PDF)</label>
        <input type="file" name="file" class="form-control" accept="application/pdf" required>
    </div>
    <button class="btn btn-primary">Илова кардан</button>
    <a href="{{ route('admin.books.index') }}" class="btn btn-secondary">Бекор кардан</a>
</form>
@endsection
