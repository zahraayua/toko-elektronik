@extends('layouts.app')

@section('content')

<h3 class="mb-4">
    ✨ Dashboard Toko Elektronik
</h3>

<div class="row g-4">

    <div class="col-md-4">

        <div class="dashboard-card bg1">

            <div>

                <h5>📦 Total Kategori</h5>

                <h1>
                    {{ \App\Models\Kategori::count() }}
                </h1>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="dashboard-card bg2">

            <div>

                <h5>🚚 Total Supplier</h5>

                <h1>
                    {{ \App\Models\Supplier::count() }}
                </h1>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="dashboard-card bg3">

            <div>

                <h5>💻 Total Barang</h5>

                <h1>
                    {{ \App\Models\Barang::count() }}
                </h1>

            </div>

        </div>

    </div>

</div>

@endsection