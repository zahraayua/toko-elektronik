@extends('layouts.app')

@section('content')

<h3>Edit Barang</h3>

<form action="/barang/{{ $barang->id }}"
      method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">

        <label>Kategori</label>

        <select name="kategori_id" class="form-control">

            @foreach($kategori as $item)

            <option value="{{ $item->id }}"
                {{ $barang->kategori_id == $item->id ? 'selected' : '' }}>

                {{ $item->nama_kategori }}

            </option>

            @endforeach

        </select>

    </div>

    <div class="mb-3">

        <label>Supplier</label>

        <select name="supplier_id" class="form-control">

            @foreach($supplier as $item)

            <option value="{{ $item->id }}"
                {{ $barang->supplier_id == $item->id ? 'selected' : '' }}>

                {{ $item->nama_supplier }}

            </option>

            @endforeach

        </select>

    </div>

    <div class="mb-3">

        <label>Nama Barang</label>

        <input type="text"
               name="nama_barang"
               class="form-control"
               value="{{ $barang->nama_barang }}">

    </div>

    <div class="mb-3">

        <label>Merk</label>

        <input type="text"
               name="merk"
               class="form-control"
               value="{{ $barang->merk }}">

    </div>

    <div class="mb-3">

        <label>Harga</label>

        <input type="number"
               name="harga"
               class="form-control"
               value="{{ $barang->harga }}">

    </div>

    <div class="mb-3">

        <label>Stok</label>

        <input type="number"
               name="stok"
               class="form-control"
               value="{{ $barang->stok }}">

    </div>

    <button class="btn btn-primary">

        Update

    </button>

</form>

@endsection