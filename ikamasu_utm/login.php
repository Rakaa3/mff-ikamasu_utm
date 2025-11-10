<?php
session_start();
include "config.php";

$errorMsg = "";

if (isset($_POST['login'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $id_pengurus = mysqli_real_escape_string($koneksi, $_POST['id_pengurus']);

    // cek di tabel pengurus
    $q = mysqli_query($koneksi, "SELECT * FROM pengurus WHERE nama='$nama' AND id_pengurus='$id_pengurus'");
    $cek = mysqli_fetch_assoc($q);

    if ($cek) {
        // simpan data ke session
        $_SESSION['id_pengurus'] = $cek['id_pengurus'];
        $_SESSION['nama'] = $cek['nama'];
        header("Location: dashboard.php");
        exit;
    } else {
        $errorMsg = "Login gagal, cek Nama atau Password!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pengurus - Ikamasu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    body {
        min-height: 100vh;
        margin: 0;
        background: #ffffff; /* putih biasa */
        display: flex;
        flex-direction: column;
    }

    @keyframes gradientMove {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .login-card {
        width: 400px;
        border-radius: 20px;
        background: linear-gradient(135deg, #1e3c72, #2a5298, #6a11cb, #2575fc);
        background-size: 300% 300%;
        animation: gradientMove 15s ease infinite;
        color: white; /* biar teks kontras */
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        padding: 2rem;
    }

    .login-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 30px rgba(0,0,0,0.2);
    }

    .btn-success {
        border-radius: 10px;
        font-weight: bold;
    }

    .form-label {
        color: #fff;       /* jadi putih */
        font-weight: bold; /* jadi tebal */
    }

</style>

</head>
<body>

<nav class="navbar navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center fw-bold" href="#">
      <img src="assets/img/logo.png" alt="Logo" height="30" class="me-2">
      <span>IKAMASU UTM</span>
    </a>
  </div>
</nav>

<div class="container d-flex align-items-center justify-content-center flex-grow-1">
  <div class="card login-card p-4">
    <h3 class="text-center mb-4">🔑 Login Pengurus</h3>

    <?php if ($errorMsg): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($errorMsg) ?></div>
    <?php endif; ?>

    <form method="post">
      <div class="mb-3">
        <label class="form-label">Nama</label>
        <input type="text" name="nama" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="id_pengurus" class="form-control" required>
      </div>

      <button type="submit" name="login" class="btn btn-success w-100">Login</button>
    </form>
  </div>
</div>

</body>
</html>
