@extends('layouts.app')

@section('content')

<h3>Tambah Barang</h3>

<form action="/barang" method="POST">

    @csrf

    <div class="mb-3">

        <label>Kategori</label>

        <select name="kategori_id" class="form-control">

            <option value="">-- Pilih Kategori --</option>

            @foreach($kategori as $item)

            <option value="{{ $item->id }}"
                @if(old('kategori_id') == $item->id) selected @endif>
                {{ $item->nama_kategori }}
            </option>

            @endforeach

        </select>

        @if ($errors->has('kategori_id'))
            <span class="text-danger">
                {{ $errors->first('kategori_id') }}
            </span>
        @endif

    </div>

    <div class="mb-3">

        <label>Supplier</label>

        <select name="supplier_id" class="form-control">

            <option value="">-- Pilih Supplier --</option>

            @foreach($supplier as $item)

            <option value="{{ $item->id }}"
                @if(old('supplier_id') == $item->id) selected @endif>
                {{ $item->nama_supplier }}
            </option>

            @endforeach

        </select>

        @if ($errors->has('supplier_id'))
            <span class="text-danger">
                {{ $errors->first('supplier_id') }}
            </span>
        @endif

    </div>

    <div class="mb-3">

        <label>Nama Barang</label>

        <input type="text"
               name="nama_barang"
               class="form-control"
               value="{{ old('nama_barang') }}">

        @if ($errors->has('nama_barang'))
            <span class="text-danger">
                {{ $errors->first('nama_barang') }}
            </span>
        @endif

    </div>

    <div class="mb-3">

        <label>Merk</label>

        <input type="text"
               name="merk"
               class="form-control"
               value="{{ old('merk') }}">

        @if ($errors->has('merk'))
            <span class="text-danger">
                {{ $errors->first('merk') }}
            </span>
        @endif

    </div>

    <div class="mb-3">

        <label>Harga</label>

        <input type="number"
               name="harga"
               class="form-control"
               value="{{ old('harga') }}">

        @if ($errors->has('harga'))
            <span class="text-danger">
                {{ $errors->first('harga') }}
            </span>
        @endif

    </div>

    <div class="mb-3">

        <label>Stok</label>

        <input type="number"
               name="stok"
               class="form-control"
               value="{{ old('stok') }}">

        @if ($errors->has('stok'))
            <span class="text-danger">
                {{ $errors->first('stok') }}
            </span>
        @endif

    </div>

    <button class="btn btn-primary">
        Simpan
    </button>

</form>

@endsection