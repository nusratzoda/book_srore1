<!DOCTYPE html>
<html lang="tg">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Мағозаи китобҳо')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/storefront.css') }}" rel="stylesheet">
</head>
<body>
<div class="announcement-bar">
    <div class="container announcement-content">
        <span><span class="announcement-dot"></span> Китобҳои электронӣ — ҳамеша дар китобхонаи шумо</span>
        <span class="announcement-support">Савол доред? <strong>@your_support_bot</strong></span>
    </div>
</div>
<nav class="navbar navbar-expand-lg navbar-dark site-nav">
    <div class="container">
        <a class="navbar-brand" href="{{ route('books.index') }}">📚 Мағозаи китобҳо</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavigation" aria-controls="mainNavigation" aria-expanded="false" aria-label="Навигатсия">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="mainNavigation">
        <div class="navbar-links">
            <a class="{{ request()->routeIs('books.index') ? 'is-active' : '' }}" href="{{ route('books.index') }}">Асосӣ</a>
            <a href="{{ route('books.index') }}#books">Китобҳо</a>
            @auth
                <a class="{{ request()->routeIs('cabinet.*') ? 'is-active' : '' }}" href="{{ route('cabinet.index') }}">Китобхонаи ман</a>
            @endauth
        </div>
        <div class="d-flex align-items-center nav-actions">
            @auth
                <span class="navbar-text text-white me-3">
                    Ҳисоб: {{ number_format(auth()->user()->balance, 2) }} сомонӣ
                </span>
                <a href="{{ route('cabinet.index') }}" class="btn btn-outline-light btn-sm me-2">Кабинети ман</a>
                @if(auth()->user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-warning btn-sm me-2">Админка</a>
                @endif
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button class="btn btn-outline-danger btn-sm">Баромад</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm me-2">Воридшавӣ</a>
                <a href="{{ route('register') }}" class="btn btn-light btn-sm">Сабти ном</a>
            @endauth
        </div>
        </div>
    </div>
</nav>
<div class="category-bar">
    <div class="container category-list" aria-label="Навъҳои китоб">
        <a class="{{ !request('category') ? 'is-active' : '' }}" href="{{ route('books.index') }}#books">Ҳамаи категорияҳо</a>
        @foreach($navigationCategories as $category)
            <a class="{{ (int) request('category') === $category->id ? 'is-active' : '' }}" href="{{ route('books.index', ['category' => $category->id]) }}#books">{{ $category->name }}</a>
        @endforeach
    </div>
</div>

<main class="container main-shell">
    @if(session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @yield('content')
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
