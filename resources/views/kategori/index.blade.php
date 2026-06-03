@extends('layouts.app')

@section('content')

<h3>Data Kategori</h3>

<a href="/kategori/create"
   class="btn btn-primary mb-3">

   Tambah Kategori

</a>

@if(session('success'))

<div class="alert alert-success">
    {{ session('success') }}
</div>

@endif

<table class="table table-bordered">

    <tr>
        <th>No</th>
        <th>Nama Kategori</th>
        <th>Aksi</th>
    </tr>

    @foreach($kategori as $item)

    <tr>

        <td>{{ $loop->iteration }}</td>

        <td>{{ $item->nama_kategori }}</td>

        <td>

    <a href="/kategori/{{ $item->id }}/edit"
       class="btn-edit">

       ✏ Edit

    </a>

    <form action="/kategori/{{ $item->id }}"
          method="POST"
          class="d-inline">

        @csrf
        @method('DELETE')

        <button class="btn-delete">

            🗑 Hapus

        </button>

    </form>

</td>
    </tr>

    @endforeach

</table>

@endsection