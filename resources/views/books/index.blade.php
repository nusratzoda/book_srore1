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
<section class="genre-row" aria-label="Навъҳои китоб">
    <div class="genre-item"><span class="genre-icon icon-fiction">✦</span><div><strong>Адабиёт</strong><small>Ҳикоя ва романҳо</small></div></div>
    <div class="genre-item"><span class="genre-icon icon-edu">⌁</span><div><strong>Омӯзиш</strong><small>Дониш барои ҳар рӯз</small></div></div>
    <div class="genre-item"><span class="genre-icon icon-kids">☼</span><div><strong>Барои кӯдакон</strong><small>Кашфиёти нав</small></div></div>
    <div class="genre-item"><span class="genre-icon icon-life">♡</span><div><strong>Рушди шахсӣ</strong><small>Илҳом ва таҷриба</small></div></div>
</section>
<div class="section-heading">
    <div><span class="page-eyebrow">Интихоби мо</span><h2 class="mb-0" id="books">Китобҳои тоза</h2></div>
    <span class="section-note">Барои хонандагони кунҷков</span>
</div>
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
