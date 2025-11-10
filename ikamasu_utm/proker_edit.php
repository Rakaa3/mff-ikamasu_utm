<?php
require_once __DIR__ . '/config.php';

// ambil kode_proker dari URL
if (!isset($_GET['kode'])) {
    die("Parameter kode_proker tidak ditemukan.");
}
$kode = mysqli_real_escape_string($koneksi, $_GET['kode']);

// ambil data proker berdasarkan kode_proker
$q = mysqli_query($koneksi, "
    SELECT p.*, d.nama_divisi 
    FROM proker p 
    LEFT JOIN divisi d ON p.kode_divisi = d.kode_divisi
    WHERE p.kode_proker = '$kode'
");
$proker = mysqli_fetch_assoc($q);
if (!$proker) {
    die("Program kerja dengan kode $kode tidak ditemukan.");
}

// ambil daftar divisi untuk dropdown
$divisiList = [];
$qd = mysqli_query($koneksi, "SELECT kode_divisi, nama_divisi FROM divisi ORDER BY nama_divisi ASC");
if ($qd) {
    while ($d = mysqli_fetch_assoc($qd)) $divisiList[] = $d;
}

// proses update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_proker       = mysqli_real_escape_string($koneksi, $_POST['nama_proker']);
    $deskripsi         = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $waktu_pelaksanaan = mysqli_real_escape_string($koneksi, $_POST['waktu_pelaksanaan']);
    $kode_divisi       = mysqli_real_escape_string($koneksi, $_POST['kode_divisi']);
    $status            = mysqli_real_escape_string($koneksi, $_POST['status']);

    $sql = "
        UPDATE proker SET 
            nama_proker='$nama_proker',
            deskripsi='$deskripsi',
            waktu_pelaksanaan='$waktu_pelaksanaan',
            kode_divisi='$kode_divisi',
            status='$status'
        WHERE kode_proker='$kode'
    ";

    if (mysqli_query($koneksi, $sql)) {
        header("Location: proker_list.php?msg=updated");
        exit;
    } else {
        $errorMsg = "Gagal mengupdate: " . mysqli_error($koneksi);
    }
}

include("header.php");
?>

<div class="container mt-5">
    <h2 class="mb-4">✏️ Edit Program Kerja</h2>

    <div class="card shadow">
        <div class="card-body">
            <?php if (!empty($errorMsg)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($errorMsg) ?></div>
            <?php endif; ?>

            <form method="post" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Kode Proker</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars($proker['kode_proker']) ?>" disabled>
                </div>

                <div class="col-12">
                    <label class="form-label">Nama Proker</label>
                    <input type="text" name="nama_proker" class="form-control" 
                           value="<?= htmlspecialchars($proker['nama_proker']) ?>" required>
                </div>

                <div class="col-12">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="4"><?= htmlspecialchars($proker['deskripsi']) ?></textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Waktu Pelaksanaan</label>
                    <input type="date" name="waktu_pelaksanaan" class="form-control" 
                           value="<?= htmlspecialchars($proker['waktu_pelaksanaan']) ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Divisi Penanggung Jawab</label>
                    <select name="kode_divisi" class="form-select" required>
                        <option value="">-- Pilih Divisi --</option>
                        <?php foreach ($divisiList as $dv): ?>
                            <option value="<?= htmlspecialchars($dv['kode_divisi']) ?>" 
                                <?= ($proker['kode_divisi'] == $dv['kode_divisi']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($dv['nama_divisi']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="Belum Dilaksanakan" <?= ($proker['status'] == 'Belum Dilaksanakan') ? 'selected' : '' ?>>Perencanaan</option>
                        <option value="Selesai" <?= ($proker['status'] == 'Selesai') ? 'selected' : '' ?>>Selesai</option>
                    </select>
                </div>

                <div class="col-12 d-flex justify-content-between mt-3">
                    <div>
                        <button type="submit" class="btn btn-success">💾 Simpan Perubahan</button>
                        <a href="proker_list.php" class="btn btn-secondary ms-2">Kembali</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include("footer.php"); ?>
