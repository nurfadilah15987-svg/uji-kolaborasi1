<?php
include 'config.php';

$message = '';
$type = $_GET['type'] ?? '';
$id = $_GET['id'] ?? '';

if (!$type || !$id) {
    header("Location: index.php");
    exit();
}

$data = null;
$table = '';
$primary_key = '';
$fields = [];

switch ($type) {
    case 'user':
        $table = 'users';
        $primary_key = 'id_user';
        $fields = ['nama_user', 'username'];
        $sql = "SELECT * FROM users WHERE id_user = ?";
        break;
    case 'pelanggan':
        $table = 'pelanggan';
        $primary_key = 'id_pelanggan';
        $fields = ['nama_pelanggan', 'alamat', 'telepon'];
        $sql = "SELECT * FROM pelanggan WHERE id_pelanggan = ?";
        break;
    case 'transaksi':
        $table = 'transaksi';
        $primary_key = 'id_transaksi';
        $fields = ['kode_transaksi', 'id_user', 'id_pelanggan', 'total', 'bayar'];
        $sql = "SELECT * FROM transaksi WHERE id_transaksi = ?";
        break;
    default:
        header("Location: index.php");
        exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $update_fields = [];
    $params = [];
    $types = '';

    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            $update_fields[] = "$field = ?";
            $params[] = $_POST[$field];
            $types .= 's';
        }
    }

    if (!empty($update_fields)) {
        $sql_update = "UPDATE $table SET " . implode(', ', $update_fields) . " WHERE $primary_key = ?";
        $params[] = $id;
        $types .= 'i';

        $stmt = $conn->prepare($sql_update);
        $stmt->bind_param($types, ...$params);

        if ($stmt->execute()) {
            $message = ucfirst($type) . " berhasil diupdate!";
        } else {
            $message = "Error: " . $stmt->error;
        }
        $stmt->close();
    }
}

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
$stmt->close();

if (!$data) {
    header("Location: index.php");
    exit();
}

$title = 'Edit ' . ucfirst($type);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?> - Aplikasi Kasir</title>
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
            color: #ff6b9d;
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
                <span class="ms-3 fw-bold"><?php echo $title; ?></span>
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
                <i class="fas fa-edit me-3"></i><?php echo $title; ?>
            </h1>
            <p class="mb-0">Edit data <?php echo $type; ?> dengan mudah</p>
        </div>

        <!-- Form Edit -->
        <div class="form-card">
            <form method="post" action="">
                <?php if ($type == 'user'): ?>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nama_user" class="form-label">
                                <i class="fas fa-user me-1"></i>Nama User
                            </label>
                            <input type="text" class="form-control" id="nama_user" name="nama_user" value="<?php echo htmlspecialchars($data['nama_user']); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="username" class="form-label">
                                <i class="fas fa-at me-1"></i>Username
                            </label>
                            <input type="text" class="form-control" id="username" name="username" value="<?php echo htmlspecialchars($data['username']); ?>" required>
                        </div>
                    </div>
                <?php elseif ($type == 'pelanggan'): ?>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="nama_pelanggan" class="form-label">
                                <i class="fas fa-user me-1"></i>Nama Pelanggan
                            </label>
                            <input type="text" class="form-control" id="nama_pelanggan" name="nama_pelanggan" value="<?php echo htmlspecialchars($data['nama_pelanggan']); ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="alamat" class="form-label">
                                <i class="fas fa-map-marker-alt me-1"></i>Alamat
                            </label>
                            <input type="text" class="form-control" id="alamat" name="alamat" value="<?php echo htmlspecialchars($data['alamat']); ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="telepon" class="form-label">
                                <i class="fas fa-phone me-1"></i>Telepon
                            </label>
                            <input type="text" class="form-control" id="telepon" name="telepon" value="<?php echo htmlspecialchars($data['telepon']); ?>">
                        </div>
                    </div>
                <?php elseif ($type == 'transaksi'): ?>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="kode_transaksi" class="form-label">
                                <i class="fas fa-code me-1"></i>Kode Transaksi
                            </label>
                            <input type="text" class="form-control" id="kode_transaksi" name="kode_transaksi" value="<?php echo htmlspecialchars($data['kode_transaksi']); ?>" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="total" class="form-label">
                                <i class="fas fa-money-bill me-1"></i>Total
                            </label>
                            <input type="number" step="0.01" class="form-control" id="total" name="total" value="<?php echo htmlspecialchars($data['total']); ?>" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="bayar" class="form-label">
                                <i class="fas fa-credit-card me-1"></i>Bayar
                            </label>
                            <input type="number" step="0.01" class="form-control" id="bayar" name="bayar" value="<?php echo htmlspecialchars($data['bayar']); ?>" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="id_user" class="form-label">
                                <i class="fas fa-user me-1"></i>User
                            </label>
                            <select class="form-control" id="id_user" name="id_user" required>
                                <?php
                                $users = $conn->query("SELECT id_user, nama_user FROM users ORDER BY nama_user");
                                while ($user = $users->fetch_assoc()) {
                                    $selected = $user['id_user'] == $data['id_user'] ? 'selected' : '';
                                    echo "<option value='{$user['id_user']}' $selected>{$user['nama_user']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="id_pelanggan" class="form-label">
                                <i class="fas fa-user-friends me-1"></i>Pelanggan
                            </label>
                            <select class="form-control" id="id_pelanggan" name="id_pelanggan">
                                <option value="">Pelanggan Umum</option>
                                <?php
                                $pelanggan = $conn->query("SELECT id_pelanggan, nama_pelanggan FROM pelanggan ORDER BY nama_pelanggan");
                                while ($cust = $pelanggan->fetch_assoc()) {
                                    $selected = $cust['id_pelanggan'] == $data['id_pelanggan'] ? 'selected' : '';
                                    echo "<option value='{$cust['id_pelanggan']}' $selected>{$cust['nama_pelanggan']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                <?php endif; ?>
                <button type="submit" class="btn btn-custom">
                    <i class="fas fa-save me-2"></i>Update
                </button>
                <a href="javascript:history.back()" class="btn btn-secondary ms-2">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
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
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('show');
        }
    </script>
</body>
</html>
