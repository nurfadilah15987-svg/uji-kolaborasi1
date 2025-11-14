<?php
include 'config.php';

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_pelanggan = $_POST['nama_pelanggan'];
    $alamat = $_POST['alamat'];
    $telepon = $_POST['telepon'];

    $sql = "INSERT INTO pelanggan (nama_pelanggan, alamat, telepon) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $nama_pelanggan, $alamat, $telepon);

    if ($stmt->execute()) {
        $message = "Pelanggan berhasil ditambahkan!";
    } else {
        $message = "Error: " . $stmt->error;
    }
    $stmt->close();
}

$pelanggan = $conn->query("SELECT * FROM pelanggan ORDER BY nama_pelanggan");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pelanggan - Aplikasi Kasir</title>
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
        }
        .table-responsive {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .table thead th {
            background: linear-gradient(135deg, #ff6b9d 0%, #c44569 100%);
            color: white;
            border: none;
            font-weight: 600;
        }
        .table tbody tr:hover {
            background-color: #090909ff;
        }
        .page-header {
            background: linear-gradient(135deg, #ff6b9d 0%, #c44569 100%);
            color: white;
            padding: 2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
        }
        .form-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            margin-bottom: 2rem;
        }
        .btn-custom {
            background: linear-gradient(135deg, #ff6b9d 0%, #c44569 100%);
            border: none;
            color: white;
        }
        .btn-custom:hover {
            background: linear-gradient(135deg, #e0558a 0%, #b83b5d 100%);
            color: white;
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
            color: #667eea;
            font-size: 20px;
        }
        .alert-custom {
            border-radius: 10px;
            border: none;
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
                    <a class="nav-link" href="index.php">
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
                    <a class="nav-link active" href="kelola_pelanggan.php">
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
                <span class="ms-3 fw-bold">Kelola Pelanggan</span>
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
        <div class="page-header">
            <h1 class="display-5 mb-2">
                <i class="fas fa-users me-3"></i>Kelola Pelanggan
            </h1>
            <p class="mb-0">Tambah dan kelola data pelanggan dengan mudah</p>
        </div>

        <!-- Form Tambah Pelanggan -->
        <div class="form-card">
            <h4 class="mb-4">
                <i class="fas fa-user-plus me-2"></i>Tambah Pelanggan Baru
            </h4>
            <form method="post" action="">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="nama_pelanggan" class="form-label">
                            <i class="fas fa-user me-1"></i>Nama Pelanggan
                        </label>
                        <input type="text" class="form-control" id="nama_pelanggan" name="nama_pelanggan" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="alamat" class="form-label">
                            <i class="fas fa-map-marker-alt me-1"></i>Alamat
                        </label>
                        <input type="text" class="form-control" id="alamat" name="alamat">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="telepon" class="form-label">
                            <i class="fas fa-phone me-1"></i>Telepon
                        </label>
                        <input type="text" class="form-control" id="telepon" name="telepon">
                    </div>
                </div>
                <button type="submit" class="btn btn-custom">
                    <i class="fas fa-save me-2"></i>Tambah Pelanggan
                </button>
            </form>
        </div>

        <!-- Alert Messages -->
        <?php if ($message): ?>
            <div class="alert alert-custom <?php echo strpos($message, 'Error') !== false ? 'alert-danger' : 'alert-success'; ?> alert-dismissible fade show" role="alert">
                <i class="fas <?php echo strpos($message, 'Error') !== false ? 'fa-exclamation-triangle' : 'fa-check-circle'; ?> me-2"></i>
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Tabel Daftar Pelanggan -->
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th><i class="fas fa-hashtag me-2"></i>ID</th>
                        <th><i class="fas fa-user me-2"></i>Nama Pelanggan</th>
                        <th><i class="fas fa-map-marker-alt me-2"></i>Alamat</th>
                        <th><i class="fas fa-phone me-2"></i>Telepon</th>
                        <th><i class="fas fa-cogs me-2"></i>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($pelanggan->num_rows > 0): ?>
                        <?php while($row = $pelanggan->fetch_assoc()): ?>
                            <tr>
                                <td><span class="badge bg-primary"><?php echo $row['id_pelanggan']; ?></span></td>
                                <td><strong><?php echo $row['nama_pelanggan']; ?></strong></td>
                                <td><?php echo $row['alamat'] ?: '<span class="text-muted">-</span>'; ?></td>
                                <td><?php echo $row['telepon'] ?: '<span class="text-muted">-</span>'; ?></td>
                                <td>
                                    <a href="edit.php?type=pelanggan&id=<?php echo $row['id_pelanggan']; ?>" class="btn btn-sm btn-warning me-1">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="hapus.php?type=pelanggan&id=<?php echo $row['id_pelanggan']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus pelanggan ini?')">
                                        <i class="fas fa-trash"></i> Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Belum ada data pelanggan</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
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
