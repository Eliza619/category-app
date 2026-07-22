@extends('layouts.app')

@section('content')

<div class="card shadow">

<div class="card-header bg-info text-white">

<h3>Detail Category</h3>

</div>

<div class="card-body">

<h4>{{ $category->name }}</h4>

<a href="{{ route('categories.index') }}" class="btn btn-secondary">
Kembali
</a>

</div>

</div>

@endsection