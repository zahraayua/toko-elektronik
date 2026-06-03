@extends('layouts.app')

@section('content')

<h3>Edit Kategori</h3>

<form action="/kategori/{{ $kategori->id }}"
      method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">

        <label>Nama Kategori</label>

        <input type="text"
               name="nama_kategori"
               class="form-control"
               value="{{ $kategori->nama_kategori }}">

    </div>

    <button class="btn btn-primary">

        Update

    </button>

</form>

@endsection