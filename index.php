<?php
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Aplikasi Kasir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 250px;
            background: linear-gradient(135deg, #ff6b9d 0%, #c44569 100%);
            color: white;
            z-index: 1000;
            overflow-y: auto;
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 12px 20px;
            margin: 5px 10px;
            border-radius: 8px;
            transition: all 0.3s;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: white;
            background-color: rgba(255, 255, 255, 0.2);
        }
        .sidebar .nav-link i {
            margin-right: 10px;
            width: 20px;
        }
        .main-content {
            margin-left: 250px;
            padding: 20px;
        }
        .top-navbar {
            background: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            padding: 15px 30px;
            margin-left: 250px;
        }
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .welcome-section {
            background: linear-gradient(135deg, #ff6b9d 0%, #c44569 100%);
            color: white;
            padding: 2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
        }
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s;
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-content,
            .top-navbar {
                margin-left: 0;
            }
            .mobile-menu-btn {
                display: block !important;
            }
        }
        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            color: #ff6b9d;
            font-size: 20px;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <nav class="sidebar">
        <div class="p-3">
            <h4 class="text-center mb-4">
                <i class="fas fa-cash-register"></i> Kasir App
            </h4>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link active" href="index.php">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="tambah_transaksi.php">
                        <i class="fas fa-plus-circle"></i> Tambah Transaksi
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="lihat_transaksi.php">
                        <i class="fas fa-list"></i> Lihat Transaksi
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="kelola_pelanggan.php">
                        <i class="fas fa-users"></i> Kelola Pelanggan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="kelola_user.php">
                        <i class="fas fa-user-cog"></i> Kelola User
                    </a>
                </li>
                <li class="nav-item mt-3">
                    <a class="nav-link" href="logout.php">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Top Navbar -->
    <nav class="top-navbar">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <button class="mobile-menu-btn" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>
                <span class="ms-3 fw-bold">Dashboard</span>
            </div>
            <div class="d-flex align-items-center">
                <span class="me-3">
                    <i class="fas fa-user"></i> <?php echo $_SESSION['user_name']; ?>
                </span>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <div class="welcome-section">
            <h1 class="display-5 mb-2">Selamat Datang di Aplikasi Kasir</h1>
            <p class="mb-0">Kelola transaksi, pelanggan, dan user dengan mudah</p>
        </div>

        <div class="row">
            <div class="col-md-3 mb-4">
                <div class="card text-center h-100">
                    <div class="card-body d-flex flex-column">
                        <div class="mb-3">
                            <i class="fas fa-plus-circle fa-3x text-primary"></i>
                        </div>
                        <h5 class="card-title">Tambah Transaksi</h5>
                        <p class="card-text flex-grow-1">Buat transaksi baru untuk pelanggan</p>
                        <a href="tambah_transaksi.php" class="btn btn-primary mt-auto">Akses</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card text-center h-100">
                    <div class="card-body d-flex flex-column">
                        <div class="mb-3">
                            <i class="fas fa-list fa-3x text-success"></i>
                        </div>
                        <h5 class="card-title">Lihat Transaksi</h5>
                        <p class="card-text flex-grow-1">Lihat semua transaksi yang telah dibuat</p>
                        <a href="lihat_transaksi.php" class="btn btn-success mt-auto">Akses</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card text-center h-100">
                    <div class="card-body d-flex flex-column">
                        <div class="mb-3">
                            <i class="fas fa-users fa-3x text-warning"></i>
                        </div>
                        <h5 class="card-title">Kelola Pelanggan</h5>
                        <p class="card-text flex-grow-1">Tambah dan kelola data pelanggan</p>
                        <a href="kelola_pelanggan.php" class="btn btn-warning mt-auto">Akses</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card text-center h-100">
                    <div class="card-body d-flex flex-column">
                        <div class="mb-3">
                            <i class="fas fa-user-cog fa-3x text-info"></i>
                        </div>
                        <h5 class="card-title">Kelola User</h5>
                        <p class="card-text flex-grow-1">Kelola pengguna sistem</p>
                        <a href="kelola_user.php" class="btn btn-info mt-auto">Akses</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('show');
        }
    </script>
</body>
</html>
