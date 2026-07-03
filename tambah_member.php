<?php
include "config/koneksi.php";

if(isset($_POST['simpan'])){

    $nama = $_POST['nama'];
    $paket = $_POST['paket'];
    $tanggal_join = $_POST['tanggal_join'];
    $status = $_POST['status'];
    $berat_badan = $_POST['berat_badan'];
    $tinggi_badan = $_POST['tinggi_badan'];
    $pelatih = $_POST['pelatih'];

    $foto = "";

    if(isset($_FILES['foto']) && $_FILES['foto']['error']==0){

        $foto = time()."_".$_FILES['foto']['name'];

        move_uploaded_file(
            $_FILES['foto']['tmp_name'],
            "assets/img/".$foto
        );
    }

    $simpan = mysqli_query($conn,"INSERT INTO member
    (
        nama,
        paket,
        tanggal_join,
        status,
        berat_badan,
        tinggi_badan,
        pelatih,
        foto
    )
    VALUES
    (
        '$nama',
        '$paket',
        '$tanggal_join',
        '$status',
        '$berat_badan',
        '$tinggi_badan',
        '$pelatih',
        '$foto'
    )");

    if($simpan){

        echo "<script>
        alert('Data berhasil ditambahkan');
        window.location='list_member.php';
        </script>";

    }else{

        echo "<script>
        alert('Gagal menyimpan data');
        </script>";

    }

}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Tambah Member</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{

background:#f4f6f9;

}

.card{

margin-top:40px;

border:none;

border-radius:15px;

box-shadow:0 5px 15px rgba(0,0,0,.1);

}

</style>

</head>

<body>

<div class="container">

<div class="card">

<div class="card-header bg-success text-white">

<h3>Tambah Member Gym</h3>

</div>

<div class="card-body">

<form method="POST" enctype="multipart/form-data">

<div class="row">

<div class="col-md-6 mb-3">

<label>Nama</label>

<input type="text" name="nama" class="form-control" required>

</div>

<div class="col-md-6 mb-3">

<label>Paket</label>

<select name="paket" class="form-control">

<option>Gold</option>

<option>Silver</option>

<option>Platinum</option>

</select>

</div>

<div class="col-md-6 mb-3">

<label>Tanggal Join</label>

<input type="date" name="tanggal_join" class="form-control" required>

</div>

<div class="col-md-6 mb-3">

<label>Status</label>

<select name="status" class="form-control">

<option>Aktif</option>

<option>Expired</option>

</select>

</div>

<div class="col-md-6 mb-3">

    <label>Berat Badan (Kg)</label>

    <input type="number" name="berat_badan" class="form-control" required>

</div>

<div class="col-md-6 mb-3">

    <label>Tinggi Badan (Cm)</label>

    <input type="number" name="tinggi_badan" class="form-control" required>

</div>

<div class="col-md-6 mb-3">

    <label>Pelatih</label>

    <input type="text" name="pelatih" class="form-control" required>

</div>

<div class="col-md-6 mb-3">

    <label>Foto Member</label>

    <input type="file" name="foto" class="form-control">

</div>

<div class="col-12">

    <button type="submit" name="simpan" class="btn btn-success">
        Simpan
    </button>

    <a href="list_member.php" class="btn btn-secondary">
        Kembali
    </a>

</div>

</div>

</form>

</div>

</div>

</div>

</body>

</html>

