@extends('layouts.app')

@section('content')

<div class="card shadow">

<div class="card-header bg-warning">

<h3>Edit Category</h3>

</div>

<div class="card-body">

<form action="{{ route('categories.update',$category->id) }}" method="POST">

@csrf
@method('PUT')

<div class="mb-3">

<label>Nama Category</label>

<input
type="text"
name="name"
class="form-control"
value="{{ old('name',$category->name) }}">

@error('name')
<div class="text-danger">{{ $message }}</div>
@enderror

</div>

<button class="btn btn-warning">
Update
</button>

<a href="{{ route('categories.index') }}" class="btn btn-secondary">
Kembali
</a>

</form>

</div>

</div>

@endsection