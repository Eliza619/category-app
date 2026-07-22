@extends('layouts.app')

@section('content')

<div class="card shadow">

    <div class="card-header bg-primary text-white d-flex justify-content-between">

        <h3>Data Category</h3>

        <a href="{{ route('categories.create') }}" class="btn btn-light">
            + Tambah Category
        </a>

    </div>

    <div class="card-body">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table table-bordered table-striped">

            <thead class="table-dark">

            <tr>

                <th width="10%">No</th>

                <th>Nama</th>

                <th width="30%">Aksi</th>

            </tr>

            </thead>

            <tbody>

            @forelse($categories as $category)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $category->name }}</td>

                    <td>

                        <a href="{{ route('categories.show',$category->id) }}" class="btn btn-success btn-sm">
                            Detail
                        </a>

                        <a href="{{ route('categories.edit',$category->id) }}" class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('categories.destroy',$category->id) }}" method="POST" class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button onclick="return confirm('Yakin ingin menghapus?')" class="btn btn-danger btn-sm">
                                Hapus
                            </button>

                        </form>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="3" class="text-center">
                        Belum ada data
                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection