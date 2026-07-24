@extends('layouts.app')
@section('title', 'Панели админ')
@section('content')
<span class="page-eyebrow">Идоракунӣ</span>
<h1 class="mb-4">Панели идоракунӣ</h1>
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card stat-card text-center p-3 h-100">
            <div class="stat-number">{{ $stats['books'] }}</div>
            <small class="text-muted">Ҳамаи китобҳо</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card text-center p-3 h-100">
            <div class="stat-number">{{ $stats['users'] }}</div>
            <small class="text-muted">Корбарон</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card text-center p-3 h-100">
            <div class="stat-number">{{ $stats['purchases'] }}</div>
            <small class="text-muted">Харидҳо</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card text-center p-3 h-100">
            <div class="stat-number">{{ number_format($stats['revenue'], 2) }}</div>
            <small class="text-muted">Даромад (сомонӣ)</small>
        </div>
    </div>
</div>
<div class="d-flex gap-2">
    <a href="{{ route('admin.books.index') }}" class="btn btn-primary">Идоракунии китобҳо</a>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-primary">Идоракунии категорияҳо</a>
    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Идоракунии корбарон / пуркунии ҳисоб</a>
</div>
@endsection
