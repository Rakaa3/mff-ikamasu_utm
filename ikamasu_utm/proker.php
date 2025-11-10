<?php
include "config.php";

if (isset($_POST['tambah'])) {
    mysqli_query($conn, "INSERT INTO proker (nama_proker,deskripsi,waktu_pelaksanaan,id_divisi) 
        VALUES ('".$_POST['nama']."','".$_POST['desk']."','".$_POST['waktu']."','".$_POST['divisi']."')");
    header("Location: proker.php");
}
if (isset($_GET['hapus'])) {
    mysqli_query($conn, "DELETE FROM proker WHERE id_proker='".$_GET['hapus']."'");
    header("Location: proker.php");
}
?>
<!DOCTYPE html>
<html>
<head><title>Proker</title></head>
<body>
<h2>Manajemen Proker</h2>
<form method="POST">
    <input type="text" name="nama" placeholder="Nama Proker" required>
    <input type="text" name="desk" placeholder="Deskripsi" required>
    <input type="date" name="waktu" required>
    <select name="divisi">
        <?php $d=mysqli_query($conn,"SELECT * FROM divisi"); while($v=mysqli_fetch_assoc($d)){echo "<option value='".$v['id_divisi']."'>".$v['nama_divisi']."</option>";} ?>
    </select>
    <button name="tambah">Tambah</button>
</form>
<table border="1" cellpadding="5">
<tr><th>ID</th><th>Nama</th><th>Deskripsi</th><th>Waktu</th><th>Divisi</th><th>Aksi</th></tr>
<?php
$q = mysqli_query($conn,"SELECT p.*,d.nama_divisi FROM proker p LEFT JOIN divisi d ON p.id_divisi=d.id_divisi");
while($r = mysqli_fetch_assoc($q)){
    echo "<tr>
        <td>".$r['id_proker']."</td>
        <td>".$r['nama_proker']."</td>
        <td>".$r['deskripsi']."</td>
        <td>".$r['waktu_pelaksanaan']."</td>
        <td>".$r['nama_divisi']."</td>
        <td><a href='?hapus=".$r['id_proker']."' onclick=\"return confirm('Hapus?')\">Hapus</a></td>
    </tr>";
}
?>
</table>
</body>
</html>
