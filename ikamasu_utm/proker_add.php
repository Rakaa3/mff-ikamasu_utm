<?php
// proker_add.php

// koneksi
require_once __DIR__ . '/config.php';
if (!isset($koneksi)) {
    die("Gagal: file config.php tidak memuat variabel \$koneksi. Cek kembali config.php");
}

// ambil daftar kolom tabel proker
$columns = [];
$res = mysqli_query($koneksi, "SHOW COLUMNS FROM proker");
if ($res) {
    while ($r = mysqli_fetch_assoc($res)) {
        $columns[] = $r['Field'];
    }
}

function generateNewKodeProker($koneksi) {
    $r = mysqli_query($koneksi, "SELECT MAX(kode_proker) AS kodeTerbesar FROM proker");
    $d = mysqli_fetch_assoc($r);
    $max = $d['kodeTerbesar'] ?? null;

    if ($max && preg_match('/^0*(\d+)$/', $max, $m)) {
        $num = intval($m[1]) + 1;
    } else {
        $num = 10001;
    }

    return str_pad($num, 5, "0", STR_PAD_LEFT);
}

// proses simpan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fields = [];
    $values = [];

    if (in_array('kode_proker', $columns)) {
        $newKode = generateNewKodeProker($koneksi);
        $fields[] = 'kode_proker';
        $values[] = "'" . mysqli_real_escape_string($koneksi, $newKode) . "'";
    }

    if (in_array('nama_proker', $columns)) {
        $fields[] = 'nama_proker';
        $values[] = "'" . mysqli_real_escape_string($koneksi, $_POST['nama_proker'] ?? '') . "'";
    }

    if (in_array('deskripsi', $columns)) {
        $fields[] = 'deskripsi';
        $values[] = "'" . mysqli_real_escape_string($koneksi, $_POST['deskripsi'] ?? '') . "'";
    }

    if (in_array('waktu_pelaksanaan', $columns)) {
        $fields[] = 'waktu_pelaksanaan';
        $values[] = "'" . mysqli_real_escape_string($koneksi, $_POST['waktu_pelaksanaan'] ?? '') . "'";
    }

    if (in_array('status', $columns)) {
        $fields[] = 'status';
        $values[] = "'" . mysqli_real_escape_string($koneksi, $_POST['status'] ?? '') . "'";
    }

    if (in_array('kode_divisi', $columns)) {
        $fields[] = 'kode_divisi';
        $values[] = "'" . mysqli_real_escape_string($koneksi, $_POST['kode_divisi'] ?? '') . "'";
    }

    if (!empty($fields)) {
        $sql = "INSERT INTO proker (" . implode(',', $fields) . ") VALUES (" . implode(',', $values) . ")";
        if (mysqli_query($koneksi, $sql)) {
            header("Location: proker_list.php");
            exit;
        } else {
            $errorMsg = "Gagal menyimpan: " . mysqli_error($koneksi) . " (SQL: $sql)";
        }
    }
}

// next kode
$nextKode = in_array('kode_proker', $columns) ? generateNewKodeProker($koneksi) : null;

// ambil daftar divisi
$divisiList = [];
$qd = mysqli_query($koneksi, "SELECT kode_divisi, nama_divisi FROM divisi ORDER BY nama_divisi ASC");
if ($qd) {
    while ($vd = mysqli_fetch_assoc($qd)) $divisiList[] = $vd;
}
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Program Kerja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <div class="card shadow mb-5">
      <div class="card-body">
        <h3 class="card-title mb-4">➕ Tambah Program Kerja</h3>

        <?php if (!empty($errorMsg)): ?>
          <div class="alert alert-danger"><?= htmlspecialchars($errorMsg) ?></div>
        <?php endif; ?>

        <form method="post" class="row g-3">
          <?php if ($nextKode !== null): ?>
            <div class="col-md-4">
              <label class="form-label">Kode Proker (otomatis)</label>
              <input type="text" class="form-control" value="<?= htmlspecialchars($nextKode) ?>" disabled>
            </div>
          <?php endif; ?>

          <div class="col-12">
            <label class="form-label">Nama Proker</label>
            <input type="text" name="nama_proker" class="form-control" required>
          </div>

          <div class="col-12">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="3"></textarea>
          </div>

          <div class="col-md-6">
            <label class="form-label">Waktu Pelaksanaan</label>
            <input type="date" name="waktu_pelaksanaan" class="form-control">
          </div>

          <div class="col-md-6">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
              <option value="">-- Pilih Status --</option>
              <option value="Perencanaan">Perencanaan</option>
              <option value="Selesai">Selesai</option>
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label">Divisi (Penanggung Jawab)</label>
            <select name="kode_divisi" class="form-select" required>
              <option value="">-- Pilih Divisi --</option>
              <?php foreach ($divisiList as $dv): ?>
                <option value="<?= htmlspecialchars($dv['kode_divisi']) ?>">
                  <?= htmlspecialchars($dv['nama_divisi']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-12 d-flex justify-content-between mt-3">
            <div>
              <button type="submit" class="btn btn-success">💾 Simpan</button>
              <a href="proker_list.php" class="btn btn-secondary ms-2">Kembali</a>
            </div>
          </div>
        </form>
      </div>
    </div>
</div>
</body>
</html>
