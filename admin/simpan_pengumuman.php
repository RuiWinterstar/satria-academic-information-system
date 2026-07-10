<?php

include "../config/database.php";

$judul = $_POST['judul'];
$kategori = $_POST['kategori'];
$target = $_POST['target'];
$isi = $_POST['isi'];

$tanggal = date('Y-m-d');

$query = mysqli_query($conn,
"INSERT INTO pengumuman
(judul, isi, kategori, target, tanggal)
VALUES
('$judul','$isi','$kategori','$target','$tanggal')"
);

if($query){
    header("Location: pengumuman.php");
}else{
    echo "Gagal menyimpan pengumuman";
}

?>