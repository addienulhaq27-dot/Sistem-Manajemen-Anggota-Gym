<?php
include "config/koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM member WHERE id='$id'");
$d = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Detail Member</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f4f6f9;
}

.container{
    margin-top:40px;
}

.card{
    border:none;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

.profile-img{
    width:150px;
    height:150px;
    border-radius:50%;
    object-fit:cover;
    border:4px solid #ddd;
}

.badge-aktif{
    background:#d4edda;
    color:#155724;
    padding:6px 12px;
    border-radius:20px;
}

.badge-expired{
    background:#f8d7da;
    color:#721c24;
    padding:6px 12px;
    border-radius:20px;
}
</style>

</head>

<body>

<div class="container">

<div class="card p-4">

<h3>Detail Member Gym</h3>
<hr>

<div class="row">

<div class="col-md-4 text-center">

<?php if($d['foto'] != "") { ?>
    <img src="assets/img/member/<?= $d['foto']; ?>" class="profile-img">
<?php } else { ?>
    <img src="assets/img/default.png" class="profile-img">
<?php } ?>

<h4 class="mt-3"><?= $d['nama']; ?></h4>
<p>ID: <?= $d['id']; ?></p>

<?php if($d['status']=="Aktif") { ?>
    <span class="badge-aktif">Aktif</span>
<?php } else { ?>
    <span class="badge-expired">Expired</span>
<?php } ?>

</div>

<div class="col-md-8">

<div class="card p-3 mb-3">
<h5>Data Member</h5>
<p><b>Paket:</b> <?= $d['paket']; ?></p>
<p><b>Tanggal Join:</b> <?= $d['tanggal_join']; ?></p>
<p><b>Pelatih:</b> <?= $d['pelatih']; ?></p>
</div>

<div class="card p-3">
<h5>Data Fisik</h5>
<p><b>Berat Badan:</b> <?= $d['berat_badan']; ?> Kg</p>
<p><b>Tinggi Badan:</b> <?= $d['tinggi_badan']; ?> Cm</p>
</div>

<a href="list_member.php" class="btn btn-secondary mt-3">Kembali</a>

</div>

</div>

</div>

</div>

</body>
</html>