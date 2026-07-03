<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Anggota Gym</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f4f6f9;
        }

        .hero{
            margin-top:80px;
            padding:60px;
            background:#0d6efd;
            color:white;
            border-radius:20px;
            text-align:center;
        }

        .hero h1{
            font-size:45px;
            font-weight:bold;
        }

        .hero p{
            font-size:18px;
        }

        .menu{
            margin-top:40px;
        }

        .card{
            border:none;
            border-radius:15px;
            box-shadow:0 5px 15px rgba(0,0,0,.1);
        }
    </style>

</head>
<body>

<div class="container">

    <div class="hero">

        <h1>Sistem Manajemen Anggota Gym</h1>

        <p>
            Aplikasi sederhana untuk mengelola data member Gym.
        </p>

        <a href="list_member.php" class="btn btn-light btn-lg mt-3">
            Masuk
        </a>

    </div>

    <div class="row menu">

        <div class="col-md-4">

            <div class="card p-4 text-center">

                <h3>Data Member</h3>

                <p>Melihat seluruh data member.</p>

                <a href="list_member.php" class="btn btn-primary">
                    Buka
                </a>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card p-4 text-center">

                <h3>Tambah Member</h3>

                <p>Menambahkan data member baru.</p>

                <a href="tambah_member.php" class="btn btn-success">
                    Tambah
                </a>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card p-4 text-center">

                <h3>Membership</h3>

                <p>Status Membership Member.</p>

                <a href="list_member.php" class="btn btn-dark">
                    Lihat
                </a>

            </div>

        </div>

    </div>

</div>

</body>
</html>