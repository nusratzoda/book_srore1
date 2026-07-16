@extends('layouts.app')
@section('title', 'Корбарон')
@section('content')
<span class="page-eyebrow">Идоракунӣ</span>
<h1>Корбарон</h1>

<form method="GET" class="mb-3 d-flex gap-2" style="max-width:400px;">
    <input type="text" name="q" class="form-control" placeholder="Ҷустуҷӯ бо ном ё почта" value="{{ request('q') }}">
    <button class="btn btn-secondary">Ҷустуҷӯ</button>
</form>

<div class="table-responsive"><table class="table bg-white align-middle mb-0">
    <thead>
        <tr>
            <th>Ном</th>
            <th>Почта</th>
            <th>Тавозуни ҳисоб</th>
            <th>Пур кардани ҳисоб</th>
        </tr>
    </thead>
    <tbody>
    @foreach($users as $user)
        <tr>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>{{ number_format($user->balance, 2) }} сомонӣ</td>
            <td>
                <form action="{{ route('admin.users.topUp', $user) }}" method="POST" class="d-flex gap-2">
                    @csrf
                    <input type="number" step="0.01" min="0.01" name="amount" class="form-control form-control-sm" placeholder="Маблағ" required style="width:130px">
                    <button class="btn btn-sm btn-success">Илова кардан</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table></div>
<div class="mt-4 pagination-wrap">{{ $users->links('pagination::bootstrap-5') }}</div>
@endsection
