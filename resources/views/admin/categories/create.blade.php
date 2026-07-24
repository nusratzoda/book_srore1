@extends('layouts.app')
@section('title', 'Иловаи категория')
@section('content')
<span class="page-eyebrow">Феҳрист</span>
<h1>Иловаи категорияи нав</h1>
@include('admin.categories.partials.form', ['action' => route('admin.categories.store'), 'method' => 'POST'])
@endsection
