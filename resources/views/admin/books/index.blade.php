@extends('layouts.app')
@section('title', 'Китобҳо (Админ)')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div><span class="page-eyebrow">Феҳрист</span><h1 class="mb-0">Китобҳо</h1></div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-primary">Категорияҳо</a>
        <a href="{{ route('admin.books.create') }}" class="btn btn-success">+ Иловаи китоби нав</a>
    </div>
</div>
<div class="table-responsive"><table class="table bg-white align-middle mb-0">
    <thead>
        <tr>
            <th>Сарлавҳа</th>
            <th>Муаллиф</th>
            <th>Категория</th>
            <th>Нарх</th>
            <th>Фаъол</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
    @foreach($books as $book)
        <tr>
            <td>{{ $book->title }}</td>
            <td>{{ $book->author }}</td>
            <td>{{ $book->category?->name ?? 'Интихоб нашудааст' }}</td>
            <td>{{ number_format($book->price, 2) }}</td>
            <td>{{ $book->is_active ? 'Ҳа' : 'Не' }}</td>
            <td class="d-flex gap-2">
                <a href="{{ route('admin.books.edit', $book) }}" class="btn btn-sm btn-warning">Тағйир</a>
                <form action="{{ route('admin.books.destroy', $book) }}" method="POST" onsubmit="return confirm('Мутмаин ҳастед?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Нест кардан</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table></div>
<div class="mt-4 pagination-wrap">{{ $books->links('pagination::bootstrap-5') }}</div>
@endsection
