@extends('layouts.app')

@section('content')

<h3>Tambah Kategori</h3>

<form action="/kategori" method="POST">

    @csrf

    <div class="mb-3">

        <label>Nama Kategori</label>

        <input type="text"
               name="nama_kategori"
               class="form-control">

    </div>

    <button class="btn btn-primary">

        Simpan

    </button>

</form>

@endsection