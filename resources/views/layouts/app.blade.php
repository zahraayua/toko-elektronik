<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Elektronik Zahra</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>

        body{
            background: #f5f7ff;
            font-family: 'Poppins', sans-serif;
        }

        .navbar-custom{
            background: linear-gradient(
                90deg,
                #c9d6ff,
                #e2e2ff
            );
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .navbar-brand{
            font-weight: 600;
            color: #4b4b7c !important;
        }

        .menu-btn{
            background: white;
            border-radius: 15px;
            padding: 6px 14px;
            border: none;
            margin-left: 5px;
            color: #5b5b8a;
            font-weight: 500;
            transition: 0.3s;
        }

        .menu-btn:hover{
            background: #dfe7fd;
            transform: translateY(-2px);
        }

        .card-custom{
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        .table{
            border-radius: 15px;
            overflow: hidden;
        }

        .table thead{
    background: #dfe7fd;
    color: #5b5b8a;
}

.table{
    background: white;
    border-radius: 20px;
    overflow: hidden;
}

.table tr:hover{
    background: #f8f9ff;
}

        .btn-primary{
            background: #b8c0ff;
            border: none;
            border-radius: 12px;
        }

        .btn-primary:hover{
            background: #9fa8ff;
        }

        .btn-warning{
            border-radius: 10px;
        }

        .btn-danger{
            border-radius: 10px;
        }

        h3{
            color: #5b5b8a;
            font-weight: 600;
            margin-bottom: 20px;
        }
        .btn-edit,
.btn-delete{

    display: inline-block;
    padding: 6px 14px;
    border-radius: 12px;
    text-decoration: none;
    border: none;
    font-size: 14px;
    transition: 0.3s;
}

.btn-edit{
    background: #c8b6ff;
    color: white;
}

.btn-edit:hover{
    background: #b197fc;
    color: white;
    transform: translateY(-2px);
}

.btn-delete{
    background: #ffcad4;
    color: #6d6875;
}

.btn-delete:hover{
    background: #f4acb7;
    color: white;
    transform: translateY(-2px);
}
    </style>

</head>
<body>

<nav class="navbar navbar-expand-lg navbar-custom">

    <div class="container">

        <a class="navbar-brand" href="/dashboard">

            💻 Toko Elektronik Zahra

        </a>

        <div>

            <a href="/kategori" class="menu-btn text-decoration-none">
                Kategori
            </a>

            <a href="/supplier" class="menu-btn text-decoration-none">
                Supplier
            </a>

            <a href="/barang" class="menu-btn text-decoration-none">
                Barang
            </a>

            <form action="{{ route('logout') }}"
                  method="POST"
                  class="d-inline">

                @csrf

                <button class="menu-btn">
                    Logout
                </button>

            </form>

        </div>

    </div>

</nav>

<div class="container mt-5">

    <div class="card-custom">

        @yield('content')

    </div>

</div>

</body>
</html>