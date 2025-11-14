<?php
include 'config.php';

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kode_transaksi = $_POST['kode_transaksi'];
    $id_user = $_POST['id_user'];
    $id_pelanggan = $_POST['id_pelanggan'];
    $total = $_POST['total'];
    $bayar = $_POST['bayar'];
    $ken = $bayar - $total;

    if ($ken < 0) {
        $message = "Pembayaran kurang!";
    } else {
        $sql = "INSERT INTO transaksi (kode_transaksi, id_user, id_pelanggan, total, bayar, ken) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("siiddd", $kode_transaksi, $id_user, $id_pelanggan, $total, $bayar, $ken);

        if ($stmt->execute()) {
            $message = "Transaksi berhasil ditambahkan!";
        } else {
            $message = "Error: " . $stmt->error;
        }
        $stmt->close();
    }
}

// Fetch users
$users = $conn->query("SELECT id_user, nama_user FROM users");

// Fetch pelanggan
$pelanggan = $conn->query("SELECT id_pelanggan, nama_pelanggan FROM pelanggan");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Transaksi</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        form { max-width: 400px; }
        label { display: block; margin-top: 10px; }
        input, select { width: 100%; padding: 8px; margin-top: 5px; }
        button { margin-top: 20px; padding: 10px; background-color: #4CAF50; color: white; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background-color: #45a049; }
        .message { margin-top: 20px; color: green; }
        .error { color: red; }
    </style>
    <script>
        function calculateKembalian() {
            var total = parseFloat(document.getElementById('total').value) || 0;
            var bayar = parseFloat(document.getElementById('bayar').value) || 0;
            var ken = bayar - total;
            document.getElementById('ken').value = ken.toFixed(2);
        }
    </script>
</head>
<body>
    <h1>Tambah Transaksi</h1>
    <a href="index.php">Kembali ke Dashboard</a>
    <form method="post" action="">
        <label for="kode_transaksi">Kode Transaksi:</label>
        <input type="text" id="kode_transaksi" name="kode_transaksi" required>

        <label for="id_user">User:</label>
        <select id="id_user" name="id_user" required>
            <?php while($row = $users->fetch_assoc()): ?>
                <option value="<?php echo $row['id_user']; ?>"><?php echo $row['nama_user']; ?></option>
            <?php endwhile; ?>
        </select>

        <label for="id_pelanggan">Pelanggan:</label>
        <select id="id_pelanggan" name="id_pelanggan" required>
            <?php while($row = $pelanggan->fetch_assoc()): ?>
                <option value="<?php echo $row['id_pelanggan']; ?>"><?php echo $row['nama_pelanggan']; ?></option>
            <?php endwhile; ?>
        </select>

        <label for="total">Total:</label>
        <input type="number" id="total" name="total" step="0.01" required oninput="calculateKembalian()">

        <label for="bayar">Bayar:</label>
        <input type="number" id="bayar" name="bayar" step="0.01" required oninput="calculateKembalian()">

        <label for="ken">Kembalian:</label>
        <input type="number" id="ken" name="ken" step="0.01" readonly>

        <button type="submit">Simpan Transaksi</button>
    </form>
    <?php if ($message): ?>
        <div class="message <?php echo strpos($message, 'Error') !== false ? 'error' : ''; ?>"><?php echo $message; ?></div>
    <?php endif; ?>
</body>
</html>
