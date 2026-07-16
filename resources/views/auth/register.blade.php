@extends('layouts.app')
@section('title', 'Сабти ном')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card form-card">
            <div class="card-body">
                <span class="page-eyebrow">Оғози саёҳат</span>
                <h2 class="mb-4">Сабти номи корбари нав</h2>
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Ном</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Почтаи электронӣ</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Парол</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Такрори парол</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                    <button class="btn btn-primary w-100">Сабти ном</button>
                </form>
                <p class="mt-3 mb-0">Аллакай аккаунт доред? <a href="{{ route('login') }}">Воридшавӣ</a></p>
            </div>
        </div>
    </div>
</div>
@endsection
