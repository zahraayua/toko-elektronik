<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Toko Elektronik Zahra</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>

        body{
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;

            background: linear-gradient(
                135deg,
                #f6f0ff,
                #edf4ff
            );

            min-height: 100vh;
        }

        .navbar-custom{
            padding: 20px 0;
        }

        .brand{
            font-size: 28px;
            font-weight: 700;
            color: #6c63ff;
        }

        .btn-login{
            background: white;
            border: none;
            padding: 10px 20px;
            border-radius: 15px;
            color: #6c63ff;
            font-weight: 500;
            margin-right: 10px;
            transition: 0.3s;
        }

        .btn-login:hover{
            transform: translateY(-2px);
            background: #ece9ff;
        }

        .btn-register{
            background: #c8b6ff;
            border: none;
            padding: 10px 20px;
            border-radius: 15px;
            color: white;
            font-weight: 500;
            transition: 0.3s;
        }

        .btn-register:hover{
            background: #b197fc;
            transform: translateY(-2px);
        }

        .hero{
            padding-top: 80px;
        }

        .hero-title{
            font-size: 55px;
            font-weight: 700;
            color: #5b5b8a;
            line-height: 1.2;
        }

        .hero-text{
            margin-top: 20px;
            font-size: 18px;
            color: #777;
        }

        .hero-btn{
            margin-top: 30px;
            background: linear-gradient(
                90deg,
                #c8b6ff,
                #b8c0ff
            );

            border: none;
            padding: 14px 28px;
            border-radius: 18px;
            color: white;
            font-weight: 600;
            transition: 0.3s;
        }

        .hero-btn:hover{
            transform: translateY(-3px);
        }

        .hero-image{
            width: 100%;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float{

            0%{
                transform: translateY(0px);
            }

            50%{
                transform: translateY(-10px);
            }

            100%{
                transform: translateY(0px);
            }

        }

        .glass-card{
            background: rgba(255,255,255,0.6);
            backdrop-filter: blur(10px);
            border-radius: 30px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }

    </style>

</head>
<body>

<div class="container">

    <nav class="d-flex justify-content-between align-items-center navbar-custom">

        <div class="brand">

            💻 ZahraTech

        </div>

        <div>

            <a href="/login" class="text-decoration-none">

                <button class="btn-login">

                    Login

                </button>

            </a>

            <a href="/register" class="text-decoration-none">

                <button class="btn-register">

                    Register

                </button>

            </a>

        </div>

    </nav>

    <div class="row align-items-center hero">

        <div class="col-md-6">

            <div class="glass-card">

                <h1 class="hero-title">

                    Toko Elektronik
                    Modern & Aesthetic ✨

                </h1>

                <p class="hero-text">

                    Sistem manajemen toko elektronik
                    modern dengan desain pastel aesthetic,
                    mudah digunakan, dan responsive.

                </p>

                <a href="/login">

                    <button class="hero-btn">

                        Mulai Sekarang

                    </button>

                </a>

            </div>

        </div>

        <div class="col-md-6 text-center">

            <img
                src="https://cdn-icons-png.flaticon.com/512/1055/1055687.png"
                class="hero-image">

        </div>

    </div>

</div>

</body>
</html>