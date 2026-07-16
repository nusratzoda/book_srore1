@extends('layouts.app')
@section('title', 'Кабинети ман')
@section('content')
<span class="page-eyebrow">Фазои шахсӣ</span>
<h1 class="mb-4">Кабинети ман</h1>
<div class="card mb-4 surface-card">
    <div class="card-body">
        <p class="mb-1">Ном: <strong>{{ $user->name }}</strong></p>
        <p class="mb-1">Почта: {{ $user->email }}</p>
        <p class="mb-0">Тавозуни ҳисоб: <strong>{{ number_format($user->balance, 2) }} сомонӣ</strong></p>
    </div>
</div>

<div class="alert alert-info">
    Барои пур кардани ҳисоб ба саппорти мо дар Telegram муроҷиат кунед: <strong>@your_support_bot</strong>.
    Пас аз пардохт, маблағ аз тарафи админ ба ҳисоби шумо илова карда мешавад.
</div>

<div class="section-heading"><div><span class="page-eyebrow">Китобхонаи ман</span><h2 class="mb-0">Китобҳои харидашуда</h2></div></div>
<div class="row g-3">
    @forelse($user->purchases as $purchase)
        <div class="col-md-4">
            <div class="card surface-card h-100">
                <div class="card-body">
                    <h5>{{ $purchase->book->title }}</h5>
                    <p class="text-muted small">{{ $purchase->book->author }}</p>
                    <a href="{{ route('books.download', $purchase->book) }}" class="btn btn-success btn-sm">Боргирӣ</a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="empty-state">Шумо ҳанӯз китобе харидорӣ накардаед.</div></div>
    @endforelse
</div>
@endsection
