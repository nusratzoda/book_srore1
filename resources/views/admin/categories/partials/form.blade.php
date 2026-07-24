@if($errors->any())
    <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif
<form method="POST" action="{{ $action }}" class="surface-card p-4 mt-4 form-card">
    @csrf
    @if($method !== 'POST') @method($method) @endif
    <div class="mb-3">
        <label class="form-label" for="name">Номи категория</label>
        <input name="name" id="name" class="form-control" value="{{ old('name', $category->name ?? '') }}" required autofocus>
    </div>
    <button class="btn btn-primary">Нигоҳ доштан</button>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Бекор кардан</a>
</form>
