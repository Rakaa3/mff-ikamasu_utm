<?php
session_start();
include "config.php";
$activePage = 'divisi'; 
include 'header.php';


// Tambah divisi
if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_divisi']);
    mysqli_query($koneksi, "INSERT INTO divisi (nama_divisi) VALUES ('$nama')");
    header("Location: divisi.php");
    exit;
}

// Hapus divisi
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    mysqli_query($koneksi, "DELETE FROM divisi WHERE id_divisi='$id'");
    header("Location: divisi.php");
    exit;
}

// ambil semua data divisi
$q = mysqli_query($koneksi, "SELECT * FROM divisi ORDER BY kode_divisi ASC");
?>

<div class="container mt-5">
    <h2 class="mb-4">👥 Manajemen Divisi</h2>

    <!-- Form Tambah Divisi -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="POST" class="row g-3">
                <div class="col-md-8">
                    <input type="text" name="nama_divisi" class="form-control" placeholder="Nama Divisi" required>
                </div>
                <div class="col-md-4">
                    <button type="submit" name="tambah" class="btn btn-success w-100">+ Tambah Divisi</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Divisi -->
    <div class="card shadow">
        <div class="card-body">
            <table class="table table-striped table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th style="width:70px;">ID</th>
                        <th>Nama Divisi</th>
                        <th style="width:120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($q) > 0): ?>
                        <?php while($d = mysqli_fetch_assoc($q)): ?>
                            <tr>
                                <td><?= $d['kode_divisi']; ?></td>
                                <td><?= htmlspecialchars($d['nama_divisi']); ?></td>
                                <td>
                                    <a href="?hapus=<?= $d['kode_divisi']; ?>" 
                                       onclick="return confirm('Yakin ingin menghapus divisi ini?');" 
                                       class="btn btn-sm btn-danger">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="text-center text-muted">Belum ada divisi</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>
