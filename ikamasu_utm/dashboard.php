<?php
session_start();
include "config.php";

if (!isset($_SESSION['id_pengurus'])) {
    header("Location: login.php");
    exit;
}

$activePage = 'dashboard';
include "header.php";
?>

<style>
  body {
    background-color: #f8f9fa;
    overflow-x: hidden;
  }

  /* Hilangkan pengaruh sidebar sepenuhnya */
  .main-content, .content-wrapper, .dashboard-wrapper {
    margin: 0 !important;
    padding: 0 !important;
  }

  .dashboard-wrapper {
    display: flex;
    justify-content: center;
    align-items: flex-start;
    min-height: calc(100vh - 100px);
    width: 100%;
    padding: 40px 20px;
  }

  .dashboard-container {
    width: 100%;
    max-width: 1200px;
    text-align: center;
  }

  /* Kartu sambutan */
  .welcome-card {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 6px 14px rgba(0,0,0,0.08);
    padding: 40px 20px;
    margin-bottom: 40px;
  }

  .welcome-card h2 {
    font-weight: 800;
    margin-bottom: 10px;
  }

  .welcome-card span {
    color: #198754;
  }

  .welcome-card p {
    color: #6c757d;
  }

  /* Kartu menu */
  .dashboard-card {
    border: none;
    border-radius: 16px;
    background: #fff;
    transition: all 0.3s ease;
    box-shadow: 0 4px 10px rgba(0,0,0,0.08);
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
  }

  .dashboard-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 8px 18px rgba(0,0,0,0.15);
  }

  .dashboard-card .card-body {
    padding: 2rem 1.5rem;
    display: flex;
    flex-direction: column;
    align-items: center;
  }

  .dashboard-icon {
    font-size: 3rem;
    margin-bottom: 15px;
  }

  .dashboard-card h5 {
    font-weight: 700;
    margin-bottom: 10px;
    color: #0b3d2e;
  }

  .dashboard-card p {
    color: #6c757d;
    margin-bottom: 20px;
  }

  /* Tombol Dashboard */
  .btn-dashboard {
    background-color: #0b3d2e;
    border: none;
    border-radius: 8px;
    padding: 8px 30px;
    color: white;
    transition: 0.2s;
    text-decoration: none !important; /* hilangkan garis bawah */
    display: inline-block; /* biar tampak tombol */
  }

  .btn-dashboard:hover {
    background-color: #146c43;
    text-decoration: none !important;
    color: #fff;
  }

  /* Layout kartu biar center */
  .row.g-4 {
    justify-content: center !important;
  }

  @media (max-width: 768px) {
    .dashboard-icon {
      font-size: 2.2rem;
    }
    .welcome-card {
      padding: 30px 15px;
    }
  }
</style>

<div class="dashboard-wrapper">
  <div class="dashboard-container">
    
    <!-- Kartu Sambutan -->
    <div class="welcome-card">
      <h2>Selamat Datang, <span><?= htmlspecialchars($_SESSION['nama']); ?></span> 🎉</h2>
      <p>Silakan pilih menu di bawah untuk mengelola sistem.</p>
    </div>

    <!-- Menu Utama -->
    <div class="row g-4 justify-content-center mx-auto">
      
      <div class="col-lg-4 col-md-6 col-sm-12">
        <div class="card dashboard-card">
          <div class="card-body">
            <div class="dashboard-icon">📌</div>
            <h5>Program Kerja</h5>
            <p>Kelola dan pantau seluruh program kerja.</p>
            <a href="proker_list.php" class="btn-dashboard">Kelola</a>
          </div>
        </div>
      </div>

      <div class="col-lg-4 col-md-6 col-sm-12">
        <div class="card dashboard-card">
          <div class="card-body">
            <div class="dashboard-icon">👥</div>
            <h5>Divisi</h5>
            <p>Kelola data dan struktur divisi organisasi.</p>
            <a href="divisi.php" class="btn-dashboard">Kelola</a>
          </div>
        </div>
      </div>

      <div class="col-lg-4 col-md-6 col-sm-12">
        <div class="card dashboard-card">
          <div class="card-body">
            <div class="dashboard-icon">🧑‍💼</div>
            <h5>Pengurus</h5>
            <p>Kelola data pengurus organisasi.</p>
            <a href="pengurus.php" class="btn-dashboard">Kelola</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include "footer.php"; ?>
