<?php
require_once __DIR__ . '/config.php';

// pastikan ada parameter kode
if (!isset($_GET['kode'])) {
    die("Parameter kode_proker tidak ditemukan.");
}

$kode = mysqli_real_escape_string($koneksi, $_GET['kode']);

// jalankan query delete
$sql = "DELETE FROM proker WHERE kode_proker = '$kode'";
if (mysqli_query($koneksi, $sql)) {
    // setelah delete, redirect ke list
    header("Location: proker_list.php?msg=deleted");
    exit;
} else {
    die("Gagal menghapus data: " . mysqli_error($koneksi));
}
