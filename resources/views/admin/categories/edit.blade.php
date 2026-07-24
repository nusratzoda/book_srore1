@extends('layouts.app')
@section('title', 'Таҳрири категория')
@section('content')
<span class="page-eyebrow">Феҳрист</span>
<h1>Таҳрири категория: {{ $category->name }}</h1>
@include('admin.categories.partials.form', ['action' => route('admin.categories.update', $category), 'method' => 'PUT'])
@endsection
