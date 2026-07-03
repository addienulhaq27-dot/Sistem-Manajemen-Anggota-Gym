<?php
include "config/koneksi.php";

$data = mysqli_query($conn, "SELECT * FROM member ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>List Member Gym</title>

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

.table th{
    background:black;
    color:white;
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

<h3 class="mb-3">Data Member Gym</h3>

<a href="tambah_member.php" class="btn btn-primary mb-3">+ Tambah Member</a>

<table class="table table-striped table-hover">

<thead>
<tr>
    <th>ID</th>
    <th>Nama</th>
    <th>Paket</th>
    <th>Tanggal Join</th>
    <th>Status</th>
    <th>Foto</th>
</tr>
</thead>

<tbody>

<?php while($d = mysqli_fetch_array($data)) { ?>

<tr>
    <td><?= $d['id']; ?></td>
    <td><?= $d['nama']; ?></td>
    <td><?= $d['paket']; ?></td>
    <td><?= $d['tanggal_join']; ?></td>

    <td>
        <?php if($d['status'] == "Aktif") { ?>
            <span class="badge-aktif">Aktif</span>
        <?php } else { ?>
            <span class="badge-expired">Expired</span>
        <?php } ?>
    </td>

    <td>
        <?php if($d['foto'] != "") { ?>
            <img src="assets/img/member/<?= $d['foto']; ?>" width="60">
        <?php } else { ?>
            Tidak ada foto
        <?php } ?>
    </td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</body>
</html>