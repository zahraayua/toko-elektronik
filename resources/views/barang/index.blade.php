@extends('layouts.app')

@section('content')

<h3>Data Barang Elektronik</h3>

<a href="/barang/create"
   class="btn btn-primary mb-3">

   Tambah Barang

</a>

@if(session('success'))

<div class="alert alert-success">
    {{ session('success') }}
</div>

@endif

<table class="table table-bordered">

    <tr>
        <th>No</th>
        <th>Kategori</th>
        <th>Supplier</th>
        <th>Nama Barang</th>
        <th>Merk</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>

    @foreach($barang as $item)

    <tr>

        <td>{{ $loop->iteration }}</td>

        <td>{{ $item->kategori->nama_kategori }}</td>

        <td>{{ $item->supplier->nama_supplier }}</td>

        <td>{{ $item->nama_barang }}</td>

        <td>{{ $item->merk }}</td>

        <td>Rp {{ number_format($item->harga) }}</td>

        <td>{{ $item->stok }}</td>

        <td>

    <a href="/barang/{{ $item->id }}/edit"
       class="btn-edit">

       ✏ Edit

    </a>

    <form action="/barang/{{ $item->id }}"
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