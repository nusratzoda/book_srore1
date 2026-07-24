@extends('layouts.app')
@section('title', $book->title)
@section('content')
<div class="row g-4 align-items-start">
    <div class="col-md-5 col-lg-4">
        @if($book->cover_path)
            <img src="{{ Storage::url($book->cover_path) }}" class="detail-cover" alt="{{ $book->title }}">
        @else
            <div class="detail-placeholder d-flex align-items-center justify-content-center">Бе сурат</div>
        @endif
    </div>
    <div class="col-md-7 col-lg-8"><div class="surface-card detail-panel">
        <span class="page-eyebrow">Китоби электронӣ</span>
        <h1 class="mt-1">{{ $book->title }}</h1>
        <p class="book-author mb-4">Муаллиф: {{ $book->author }}</p>
        @if($book->category)
            <p class="book-category mb-3">Категория: <a href="{{ route('books.index', ['category' => $book->category->id]) }}#books">{{ $book->category->name }}</a></p>
        @endif
        <p class="detail-description">{{ $book->description }}</p>
        <div class="price-display mb-4">{{ number_format($book->price, 2) }} сомонӣ</div>

        @if($hasPurchased)
            <div class="alert alert-success">Шумо ин китобро харидаед.</div>
            <a href="{{ route('books.download', $book) }}" class="btn btn-success">⬇ Боргирии китоб (PDF)</a>
        @else
            @auth
                <form method="POST" action="{{ route('books.buy', $book) }}">
                    @csrf
                    <button class="btn btn-primary">Харидан аз ҳисоб</button>
                </form>
                <p class="small text-muted mt-2">
                    Агар маблағи ҳисоби шумо кофӣ набошад, барои пур кардани он ба саппорти мо
                    дар Telegram муроҷиат кунед: <strong>@your_support_bot</strong>.
                    Пас аз тасдиқи пардохт, админ маблағро ба ҳисоби шумо илова мекунад.
                </p>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-primary">Барои харид аввал ворид шавед</a>
            @endauth
        @endif
    </div></div>
</div>
@endsection
