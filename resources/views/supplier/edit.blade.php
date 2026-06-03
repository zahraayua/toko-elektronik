@extends('layouts.app')

@section('content')

<h3>Edit Supplier</h3>

<form action="/supplier/{{ $supplier->id }}"
      method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">

        <label>Nama Supplier</label>

        <input type="text"
               name="nama_supplier"
               class="form-control"
               value="{{ $supplier->nama_supplier }}">

    </div>

    <div class="mb-3">

        <label>Alamat</label>

        <textarea name="alamat"
                  class="form-control">{{ $supplier->alamat }}</textarea>

    </div>

    <div class="mb-3">

        <label>No HP</label>

        <input type="text"
               name="no_hp"
               class="form-control"
               value="{{ $supplier->no_hp }}">

    </div>

    <button class="btn btn-primary">

        Update

    </button>

</form>

@endsection