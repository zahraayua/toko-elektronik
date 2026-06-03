@extends('layouts.app')

@section('content')

<h3>Data Supplier</h3>

<a href="/supplier/create"
   class="btn btn-primary mb-3">

   Tambah Supplier

</a>

@if(session('success'))

<div class="alert alert-success">
    {{ session('success') }}
</div>

@endif

<table class="table table-bordered">

    <tr>
        <th>No</th>
        <th>Nama Supplier</th>
        <th>Alamat</th>
        <th>No HP</th>
        <th>Aksi</th>
    </tr>

    @foreach($supplier as $item)

    <tr>

        <td>{{ $loop->iteration }}</td>

        <td>{{ $item->nama_supplier }}</td>

        <td>{{ $item->alamat }}</td>

        <td>{{ $item->no_hp }}</td>

        <td>

    <a href="/supplier/{{ $item->id }}/edit"
       class="btn-edit">

       ✏ Edit

    </a>

    <form action="/supplier/{{ $item->id }}"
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