<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id_pengurus'])) {
    header("Location: login.php");
    exit;
}

if (!isset($activePage)) {
    $activePage = basename($_SERVER['PHP_SELF'], ".php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IKAMASU UTM - <?= htmlspecialchars(ucfirst($activePage)) ?></title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
        }

        /* === SIDEBAR === */
        .sidebar {
            width: 250px;
            height: 100vh;
            background-color: #0b3d2e; /* Hijau tua */
            position: fixed;
            top: 0;
            left: 0;
            color: white;
            padding-top: 30px;
            display: flex;
            flex-direction: column;
        }

        .sidebar .logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .sidebar .logo img {
            width: 70px;
            display: block;
            margin: 0 auto 10px;
        }

        .sidebar .orgname {
            font-weight: bold;
            font-size: 18px;
            letter-spacing: 0.5px;
        }

        .sidebar a {
            display: block;
            padding: 12px 25px;
            color: #dcdcdc;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .sidebar a:hover {
            background-color: #146c43;
            color: #fff;
        }

        .sidebar a.active {
            background-color: #0dcaf0;
            color: #000;
            font-weight: 600;
        }

        .sidebar a.logout {
            color: #ff6b6b;
            font-weight: bold;
            margin-top: auto;
            border-top: 1px solid rgba(255,255,255,0.2);
        }

        /* === CONTENT === */
        .content {
            margin-left: 250px;
            padding: 40px;
            transition: margin-left 0.3s ease;
        }

        /* === KECUALI DASHBOARD === */
        .content.no-sidebar {
            margin-left: 0 !important;
            padding: 40px 0 !important;
        }

        /* === NAVBAR (Dashboard) === */
        .navbar-brand img {
            height: 32px;
        }

        .navbar .btn {
            border-radius: 8px;
        }

        /* === RESPONSIVE === */
        @media (max-width: 991px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                flex-direction: row;
                flex-wrap: wrap;
                justify-content: center;
                padding: 15px;
            }

            .sidebar a {
                padding: 10px 15px;
                text-align: center;
            }

            .content {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<?php if ($activePage !== 'dashboard'): ?>
    <!-- Sidebar untuk semua halaman selain dashboard -->
    <div class="sidebar">
        <div class="logo">
            <img src="assets/img/logo.png" alt="Logo">
            <div class="orgname">IKAMASU UTM</div>
        </div>

        <a href="dashboard.php" class="<?= ($activePage === 'dashboard') ? 'active' : '' ?>">Dashboard</a>
        <a href="proker_list.php" class="<?= in_array($activePage, ['proker', 'proker_list', 'proker_add', 'proker_edit']) ? 'active' : '' ?>">Program Kerja</a>
        <a href="divisi.php" class="<?= ($activePage === 'divisi') ? 'active' : '' ?>">Divisi</a>
        <a href="pengurus.php" class="<?= ($activePage === 'pengurus') ? 'active' : '' ?>">Pengurus</a>
        <a href="logout.php" class="logout">Logout</a>
    </div>
<?php else: ?>
    <!-- Navbar khusus Dashboard -->
    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #0b3d2e;">
        <div class="container">
            <a class="navbar-brand fw-bold text-white" href="dashboard.php">
                <img src="assets/img/logo.png" alt="Logo" class="me-2">
                IKAMASU UTM
            </a>
            <a href="logout.php" class="btn btn-danger btn-sm px-3">Logout</a>
        </div>
    </nav>
<?php endif; ?>

<?php
// Tambahkan class content dinamis
$contentClass = ($activePage === 'dashboard') ? 'content no-sidebar' : 'content';
?>
<div class="<?= $contentClass ?>">
<!-- === Konten Halaman Mulai Di Sini === -->
