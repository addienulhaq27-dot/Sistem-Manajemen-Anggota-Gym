<?php
include "config/koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM member WHERE id_member='$id'");
$d = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

    $id_member      = $_POST['id_member'];
    $nama           = $_POST['nama'];
    $paket          = $_POST['paket'];
    $tanggal_join   = $_POST['tanggal_join'];
    $status         = $_POST['status'];
    $berat_badan    = $_POST['berat_badan'];
    $tinggi_badan   = $_POST['tinggi_badan'];
    $trainer        = $_POST['trainer'];

    $foto = $d['foto'];

    if($_FILES['foto']['name'] != ""){

        $foto = time()."_".$_FILES['foto']['name'];

        move_uploaded_file(
            $_FILES['foto']['tmp_name'],
            "assets/img/".$foto
        );
    }

    $update = mysqli_query($conn,"UPDATE member SET

        nama='$nama',
        paket='$paket',
        tanggal_join='$tanggal_join',
        status='$status',
        foto='$foto',
        berat_badan='$berat_badan',
        tinggi_badan='$tinggi_badan',
        trainer='$trainer'

        WHERE id_member='$id_member'
    ");

    if($update){

        echo "<script>
        alert('Data berhasil diupdate');
        window.location='list_member.php';
        </script>";

    }else{

        echo "<script>
        alert('".mysqli_error($conn)."');
        </script>";

    }

}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Member</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f6f9;
    font-family:Segoe UI;
}

.card{
    border:none;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,.1);
}

img{
    border-radius:50%;
    object-fit:cover;
}

</style>

</head>

<body>

<div class="container mt-5">

<div class="card">

<div class="card-header bg-warning">

<h3>Edit Data Member</h3>

</div>

<div class="card-body">

<form method="POST" enctype="multipart/form-data">

<div class="row">

<div class="col-md-6 mb-3">

<label>ID Member</label>

<input
type="text"
name="id_member"
class="form-control"
value="<?= $d['id_member']; ?>"
readonly>

</div>

<div class="col-md-6 mb-3">

<label>Nama</label>

<input
type="text"
name="nama"
class="form-control"
value="<?= $d['nama']; ?>"
required>

</div>

<div class="col-md-6 mb-3">

<label>Paket</label>

<select name="paket" class="form-control">

<option <?= $d['paket']=="Gold"?"selected":""; ?>>Gold</option>

<option <?= $d['paket']=="Silver"?"selected":""; ?>>Silver</option>

<option <?= $d['paket']=="Platinum"?"selected":""; ?>>Platinum</option>

</select>

</div>

<div class="col-md-6 mb-3">

<label>Tanggal Join</label>

<input
type="date"
name="tanggal_join"
class="form-control"
value="<?= $d['tanggal_join']; ?>">

</div>

<div class="col-md-6 mb-3">

<label>Status</label>

<select name="status" class="form-control">

<option <?= $d['status']=="Aktif"?"selected":""; ?>>Aktif</option>

<option <?= $d['status']=="Expired"?"selected":""; ?>>Expired</option>

</select>

</div>

<div class="col-md-6 mb-3">

<label>Trainer</label>

<input
type="text"
name="trainer"
class="form-control"
value="<?= $d['trainer']; ?>">

</div>

<div class="col-md-6 mb-3">

<label>Berat Badan</label>

<input
type="number"
name="berat_badan"
class="form-control"
value="<?= $d['berat_badan']; ?>">

</div>

<div class="col-md-6 mb-3">

<label>Tinggi Badan</label>

<input
type="number"
name="tinggi_badan"
class="form-control"
value="<?= $d['tinggi_badan']; ?>">

</div>

<div class="col-md-6 mb-3">

<label>Foto Lama</label><br>

<?php
if($d['foto']!=""){
?>

<img
src="assets/img/<?= $d['foto']; ?>"
width="120"
height="120">

<?php
}else{
echo "Belum ada foto";
}
?>

</div>

<div class="col-md-6 mb-3">

<label>Ganti Foto</label>

<input
type="file"
name="foto"
class="form-control">

</div>

<div class="col-12">

<button
type="submit"
name="update"
class="btn btn-warning">

Update Data

</button>

<a
href="list_member.php"
class="btn btn-secondary">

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