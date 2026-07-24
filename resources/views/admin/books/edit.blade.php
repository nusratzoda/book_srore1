@extends('layouts.app')
@section('title', 'Таҳрири китоб')
@section('content')
<span class="page-eyebrow">Феҳрист</span>
<h1>Таҳрири китоб: {{ $book->title }}</h1>
@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if($book->cover_path)
    <img src="{{ Storage::url($book->cover_path) }}" style="height:150px;" class="mb-3 rounded">
@endif

<form method="POST" action="{{ route('admin.books.update', $book) }}" enctype="multipart/form-data" class="surface-card p-4 mt-4">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Сарлавҳа</label>
        <input name="title" class="form-control" value="{{ old('title', $book->title) }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Муаллиф</label>
        <input name="author" class="form-control" value="{{ old('author', $book->author) }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label" for="category_id">Категория</label>
        <select name="category_id" id="category_id" class="form-select" required>
            <option value="" disabled>Категорияро интихоб кунед</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $book->category_id) == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Тавсиф</label>
        <textarea name="description" class="form-control" rows="4">{{ old('description', $book->description) }}</textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Нарх (сомонӣ)</label>
        <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price', $book->price) }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Сурати нав (агар хоҳед иваз кунед)</label>
        <input type="file" name="cover" class="form-control" accept="image/*">
    </div>
    <div class="mb-3">
        <label class="form-label">Файли нави PDF (агар хоҳед иваз кунед)</label>
        <input type="file" name="file" class="form-control" accept="application/pdf">
    </div>
    <div class="form-check mb-3">
        <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" {{ $book->is_active ? 'checked' : '' }}>
        <label class="form-check-label" for="is_active">Фаъол (дар феҳрист нишон дода шавад)</label>
    </div>
    <button class="btn btn-primary">Нигоҳ доштан</button>
    <a href="{{ route('admin.books.index') }}" class="btn btn-secondary">Бекор кардан</a>
</form>
@endsection
