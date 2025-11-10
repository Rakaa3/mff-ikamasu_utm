<?php
$activePage = 'proker';
include 'header.php';
require_once __DIR__ . '/config.php';

// Tangkap input pencarian
$search = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, $_GET['search']) : '';

// Query ambil data proker + filter pencarian
$sql = "
    SELECT p.kode_proker, p.nama_proker, p.deskripsi, p.waktu_pelaksanaan,
           p.status, 
           d.nama_divisi AS penanggung_jawab
    FROM proker p
    LEFT JOIN divisi d ON p.kode_divisi = d.kode_divisi
";

if (!empty($search)) {
    $sql .= " WHERE 
                p.kode_proker LIKE '%$search%' OR 
                p.nama_proker LIKE '%$search%' OR 
                p.deskripsi LIKE '%$search%' OR 
                d.nama_divisi LIKE '%$search%' OR
                p.status LIKE '%$search%'";
}

$sql .= " ORDER BY p.kode_proker DESC";
$result = mysqli_query($koneksi, $sql);
?>

<div class="container mt-5">
    <h2 class="mb-4">Daftar Program Kerja</h2>

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <a href="proker_add.php" class="btn btn-primary mb-2">+ Tambah Proker</a>

        <!-- Form Pencarian -->
        <form method="get" class="d-flex align-items-center mb-2" style="gap: 6px;">
            <div class="input-group input-group-sm">
                <input type="text" 
                       name="search" 
                       class="form-control" 
                       placeholder="Cari proker, status, atau penanggung jawab..." 
                       value="<?= htmlspecialchars($search) ?>"
                       style="min-width: 250px;">
                <button type="submit" class="btn btn-success">CARI</button>
            </div>
            <?php if (!empty($search)): ?>
                <a href="proker_list.php" class="btn btn-outline-secondary btn-sm">Reset</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="card shadow">
        <div class="card-body">
            <table class="table table-striped table-bordered table-hover align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th>No</th>
                        <th>Kode Proker</th>
                        <th>Nama Proker</th>
                        <th>Deskripsi</th>
                        <th>Waktu Pelaksanaan</th>
                        <th>Status</th>
                        <th>Penanggung Jawab(Divisi)</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && mysqli_num_rows($result) > 0): ?>
                        <?php $no = 1; ?>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td><?= htmlspecialchars($row['kode_proker']) ?></td>
                                <td><?= htmlspecialchars($row['nama_proker']) ?></td>
                                <td><?= htmlspecialchars($row['deskripsi']) ?></td>
                                <td class="text-center"><?= htmlspecialchars($row['waktu_pelaksanaan']) ?></td>
                                <td><?= htmlspecialchars($row['status']) ?></td>
                                <td class="text-center"><?= htmlspecialchars($row['penanggung_jawab'] ?? '-') ?></td>
                                <td class="text-center">
                                    <a href="proker_edit.php?kode=<?= urlencode($row['kode_proker']) ?>" class="btn btn-sm btn-warning">Edit</a>
                                    <a href="proker_delete.php?kode=<?= urlencode($row['kode_proker']) ?>" 
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Yakin ingin menghapus proker ini?')">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted">
                                Tidak ada data program kerja<?= $search ? " yang cocok dengan '<b>$search</b>'" : "" ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include("footer.php"); ?>
