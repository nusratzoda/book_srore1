@extends('layouts.app')
@section('title', 'Китобҳо')
@section('content')
<section class="hero hero-home">
    <div class="hero-copy">
        <div class="hero-kicker"><span></span> Китобхона дар дасти шумо</div>
        <h1>Ҳар китоб дареро ба ҷаҳони нав мекушояд.</h1>
        <p>Китобҳои дӯстдоштаатонро интихоб кунед, харед ва ҳар вақте хоҳед мутолиа намоед.</p>
        <a href="#books" class="btn btn-hero">Китобҳоро бинед <span aria-hidden="true">→</span></a>
    </div>
    <div class="hero-art" aria-hidden="true">
        <div class="moon"></div>
        <div class="shelf shelf-one"></div><div class="shelf shelf-two"></div><div class="shelf shelf-three"></div>
        <div class="floating-book book-a"></div><div class="floating-book book-b"></div><div class="floating-book book-c"></div>
        <div class="plant"><i></i><i></i><i></i></div>
    </div>
</section>
<div class="section-heading">
    <div><span class="page-eyebrow">Интихоби мо</span><h2 class="mb-0" id="books">{{ $categoryId ? 'Китобҳои категория' : 'Китобҳои тоза' }}</h2></div>
    <span class="section-note">Барои хонандагони кунҷков</span>
</div>
<form method="GET" action="{{ route('books.index') }}" class="surface-card p-3 mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-md-6">
            <label class="form-label" for="search">Ҷустуҷӯ</label>
            <input type="search" name="search" id="search" value="{{ $search }}" class="form-control" placeholder="Номи китоб, муаллиф ё тавсиф...">
        </div>
        <div class="col-md-4">
            <label class="form-label" for="category">Категория</label>
            <select name="category" id="category" class="form-select">
                <option value="">Ҳамаи категорияҳо</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected($categoryId === $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-grid"><button class="btn btn-primary">Ҷустуҷӯ</button></div>
    </div>
    @if($search !== '' || $categoryId)
        <div class="mt-2"><a href="{{ route('books.index') }}#books" class="small">Тоза кардани филтрҳо</a></div>
    @endif
</form>
<div class="row g-4">
    @forelse($books as $book)
        <div class="col-sm-6 col-lg-3">
            <div class="card book-card h-100">
                @if($book->cover_path)
                    <img src="{{ Storage::url($book->cover_path) }}" class="book-cover" alt="{{ $book->title }}">
                @else
                    <div class="cover-placeholder d-flex align-items-center justify-content-center">Бе сурат</div>
                @endif
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">{{ $book->title }}</h5>
                    <p class="book-author mb-3">{{ $book->author }}</p>
                    @if($book->category)
                        <p class="book-category">{{ $book->category->name }}</p>
                    @endif
                    <p class="book-price">{{ number_format($book->price, 2) }} сомонӣ</p>
                    <a href="{{ route('books.show', $book) }}" class="btn btn-primary mt-auto">Дидан</a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="empty-state">Ҳоло дар мағоза китобе нест.</div></div>
    @endforelse
</div>
<div class="mt-4 pagination-wrap">{{ $books->links('pagination::bootstrap-5') }}</div>
<section class="reading-promise">
    <div class="promise-mark">“</div>
    <div><span class="page-eyebrow">Ҳамеша бо шумо</span><h2>Хонданро ба як одати дӯстдошта табдил диҳед.</h2></div>
    <div class="promise-points"><span>✓ Хариди осон</span><span>✓ Дастрасии фаврӣ</span><span>✓ Китобхонаи шахсӣ</span></div>
</section>
@endsection
