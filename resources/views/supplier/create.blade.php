@extends('layouts.app')

@section('content')

<h3>Tambah Supplier</h3>

<form action="/supplier" method="POST">

    @csrf

    <div class="mb-3">

        <label>Nama Supplier</label>

        <input type="text"
               name="nama_supplier"
               class="form-control">

    </div>

    <div class="mb-3">

        <label>Alamat</label>

        <textarea name="alamat"
                  class="form-control"></textarea>

    </div>

    <div class="mb-3">

        <label>No HP</label>

        <input type="text"
               name="no_hp"
               class="form-control">

    </div>

    <button class="btn btn-primary">

        Simpan

    </button>

</form>

@endsection