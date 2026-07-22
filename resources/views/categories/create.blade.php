@extends('layouts.app')

@section('content')

<div class="card shadow">

<div class="card-header bg-success text-white">

<h3>Tambah Category</h3>

</div>

<div class="card-body">

<form action="{{ route('categories.store') }}" method="POST">

@csrf

<div class="mb-3">

<label>Nama Category</label>

<input type="text" name="name" class="form-control" value="{{ old('name') }}">

@error('name')
<div class="text-danger">{{ $message }}</div>
@enderror

</div>

<button class="btn btn-primary">
Simpan
</button>

<a href="{{ route('categories.index') }}" class="btn btn-secondary">
Kembali
</a>

</form>

</div>

</div>

@endsection