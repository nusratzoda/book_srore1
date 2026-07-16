@extends('layouts.app')
@section('title', 'Воридшавӣ')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card form-card">
            <div class="card-body">
                <span class="page-eyebrow">Хуш омадед</span>
                <h2 class="mb-4">Воридшавӣ</h2>
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Почтаи электронӣ</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Парол</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="form-check mb-3">
                        <input type="checkbox" name="remember" class="form-check-input" id="remember">
                        <label class="form-check-label" for="remember">Маро дар хотир нигоҳ дор</label>
                    </div>
                    <button class="btn btn-primary w-100">Ворид шудан</button>
                </form>
                <p class="mt-3 mb-0">Ҳанӯз аккаунт надоред? <a href="{{ route('register') }}">Сабти ном</a></p>
            </div>
        </div>
    </div>
</div>
@endsection
