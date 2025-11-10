<?php
session_start();
include "config.php";
$activePage = 'pengurus';
include 'header.php';

if (!isset($_SESSION['id_pengurus'])) {
    header("Location: login.php");
    exit;
}

$activePage = 'pengurus';
include "config.php";
include "header.php";

// Tambah pengurus
if (isset($_POST['tambah'])) {
    $nama    = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $jabatan = mysqli_real_escape_string($koneksi, $_POST['jabatan']);
    $divisi  = mysqli_real_escape_string($koneksi, $_POST['divisi']);

    mysqli_query($koneksi, "INSERT INTO pengurus (nama, jabatan, kode_divisi) 
                            VALUES ('$nama','$jabatan','$divisi')");
    header("Location: pengurus.php");
    exit;
}

// Hapus pengurus
if (isset($_GET['hapus'])) {
    $hapus = intval($_GET['hapus']);
    mysqli_query($koneksi, "DELETE FROM pengurus WHERE id_pengurus='$hapus'");
    header("Location: pengurus.php");
    exit;
}
?>

<div class="container mt-5">
  <h2 class="mb-4">👥 Manajemen Pengurus</h2>

  <!-- Form Tambah Pengurus -->
  <div class="card shadow mb-4">
    <div class="card-body">
      <form method="POST" class="row g-3">
        <div class="col-md-4">
          <input type="text" name="nama" class="form-control" placeholder="Nama" required>
        </div>
        <div class="col-md-4">
          <input type="text" name="jabatan" class="form-control" placeholder="Jabatan" required>
        </div>
        <div class="col-md-4">
          <select name="divisi" class="form-select" required>
            <option value="">-- Pilih Divisi --</option>
            <?php
            $d = mysqli_query($koneksi, "SELECT * FROM divisi ORDER BY nama_divisi ASC");
            while ($v = mysqli_fetch_assoc($d)) {
                echo "<option value='".$v['kode_divisi']."'>".$v['nama_divisi']."</option>";
            }
            ?>
          </select>
        </div>
        <div class="col-12">
          <button type="submit" name="tambah" class="btn btn-success">➕ Tambah Pengurus</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Tabel Pengurus -->
  <div class="card shadow">
    <div class="card-body">
      <table class="table table-striped table-bordered align-middle">
        <thead class="table-dark">
          <tr>
            <th style="width:70px;">ID</th>
            <th>Nama</th>
            <th>Jabatan</th>
            <th>Divisi</th>
            <th style="width:120px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $q = mysqli_query($koneksi,"SELECT p.id_pengurus, p.nama, p.jabatan, d.nama_divisi 
                                      FROM pengurus p 
                                      LEFT JOIN divisi d ON p.kode_divisi = d.kode_divisi
                                      ORDER BY p.id_pengurus ASC");
          if (mysqli_num_rows($q) > 0):
              while ($r = mysqli_fetch_assoc($q)):
          ?>
            <tr>
              <td><?= $r['id_pengurus']; ?></td>
              <td><?= htmlspecialchars($r['nama']); ?></td>
              <td><?= htmlspecialchars($r['jabatan']); ?></td>
              <td><?= htmlspecialchars($r['nama_divisi']); ?></td>
              <td>
                <a href="?hapus=<?= $r['id_pengurus']; ?>" 
                   class="btn btn-sm btn-danger"
                   onclick="return confirm('Yakin ingin menghapus pengurus ini?')">🗑️ Hapus</a>
              </td>
            </tr>
          <?php
              endwhile;
          else:
          ?>
            <tr>
              <td colspan="5" class="text-center text-muted">Belum ada data pengurus</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include "footer.php"; ?>
