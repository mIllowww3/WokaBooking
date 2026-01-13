<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Woka Academy | Kursus Online</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom Style -->
    <style>
        body {
            background: linear-gradient(135deg, #5b1bd6, #7a2df1);
            min-height: 100vh;
            font-family: 'Segoe UI', sans-serif;
        }

        .hero {
            background: #6c2df1;
            border-radius: 24px;
            padding: 80px 60px;
            color: #fff;
            box-shadow: 0 20px 60px rgba(0, 0, 0, .3);
        }

        .hero h1 {
            font-size: 3rem;
            font-weight: 800;
        }

        .hero h1 span {
            color: #ff7a3d;
        }

        .hero p {
            color: #e0d9ff;
            max-width: 480px;
            margin-top: 20px;
        }

        .btn-start {
            background: #ff7a3d;
            border: none;
            padding: 12px 28px;
            border-radius: 30px;
            color: #fff;
            font-weight: 600;
            margin-top: 30px;
        }

        .btn-start:hover {
            background: #ff6220;
        }

        .nav-link {
            color: #fff !important;
            font-weight: 500;
            margin-left: 20px;
        }

        .illustration img {
            max-width: 100%;
        }
    </style>
</head>

<body>

    <div class="container py-5">

        <!-- NAVBAR -->
        <nav class="d-flex justify-content-between align-items-center mb-5">
            <h5 class="fw-bold text-white">— Woka Academy</h5>
            <div>
                <a href="#" class="nav-link d-inline">Home</a>
                <a href="#" class="nav-link d-inline">About</a>
                <a href="#" class="nav-link d-inline">Service</a>
                <a href="#" class="nav-link d-inline">Contact</a>
                <a href="{{ route('login') }}" class="nav-link d-inline">Login</a>
            </div>
        </nav>

        <!-- HERO -->
        <div class="hero">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1>
                        Kursus <br>
                        <span>Online</span>
                    </h1>

                    <p>
                        Belajar skill digital bersama Woka Academy secara online,
                        fleksibel, dan mudah diakses kapan saja.
                    </p>

                    <a href="{{ route('register') }}" class="btn btn-start">
                        Mulai Sekarang
                    </a>
                </div>

                <div class="col-lg-6 text-center illustration">
                    <img src="https://i.pinimg.com/1200x/b3/42/b7/b342b77ce5143f11ef0b301c770b9842.jpg"
                        alt="Kursus Online">
                </div>

            </div>
        </div>

    </div>

</body>

</html>