@extends('layouts.app')
@section('title', 'Категорияҳо (Админ)')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div><span class="page-eyebrow">Феҳрист</span><h1 class="mb-0">Категорияҳо</h1></div>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-success">+ Иловаи категория</a>
</div>
<div class="table-responsive"><table class="table bg-white align-middle mb-0">
    <thead><tr><th>Ном</th><th>Шумораи китобҳо</th><th></th></tr></thead>
    <tbody>
    @forelse($categories as $category)
        <tr>
            <td>{{ $category->name }}</td>
            <td>{{ $category->books_count }}</td>
            <td class="d-flex gap-2">
                <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-warning">Тағйир</a>
                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Мутмаин ҳастед?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger" {{ $category->books_count ? 'disabled' : '' }}>Нест кардан</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="3" class="text-center text-muted py-4">Ҳоло категорияе нест.</td></tr>
    @endforelse
    </tbody>
</table></div>
<div class="mt-4 pagination-wrap">{{ $categories->links('pagination::bootstrap-5') }}</div>
@endsection
