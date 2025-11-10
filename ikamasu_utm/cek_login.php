<?php
session_start();
include "config.php";

$id_pengurus = $_POST['id_pengurus'];
$nama = $_POST['nama'];

$q = mysqli_query($koneksi, "SELECT * FROM pengurus WHERE id_pengurus='$id_pengurus' AND nama='$nama'");

if (mysqli_num_rows($q) > 0) {
    $data = mysqli_fetch_array($q);
    $_SESSION['id_pengurus'] = $data['id_pengurus'];
    $_SESSION['nama'] = $data['nama'];
    header("Location: dashboard.php");
} else {
    echo "Login gagal. <a href='login.php'>Coba lagi</a>";
}
?>
