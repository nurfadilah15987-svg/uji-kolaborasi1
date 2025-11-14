<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "kasir_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if not exists
$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
if ($conn->query($sql) === TRUE) {
    // Database created or already exists
} else {
    echo "Error creating database: " . $conn->error;
}

// Select database
$conn->select_db($dbname);

// Create tables if not exist
$createTables = "
CREATE TABLE IF NOT EXISTS users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    nama_user VARCHAR(100) NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS pelanggan (
    id_pelanggan INT AUTO_INCREMENT PRIMARY KEY,
    nama_pelanggan VARCHAR(100) NOT NULL,
    alamat VARCHAR(255),
    telepon VARCHAR(20)     
);

CREATE TABLE IF NOT EXISTS transaksi (
    id_transaksi INT AUTO_INCREMENT PRIMARY KEY,
    kode_transaksi VARCHAR(20) UNIQUE NOT NULL,
    tgl_transaksi DATETIME DEFAULT CURRENT_TIMESTAMP,
    id_user INT,
    id_pelanggan INT,
    total DECIMAL(10,2) NOT NULL,
    bayar DECIMAL(10,2) NOT NULL,
    ken DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (id_user) REFERENCES users(id_user),
    FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id_pelanggan)
);
";

if ($conn->multi_query($createTables)) {
    do {
        // Store first result set
        if ($result = $conn->store_result()) {
            $result->free();
        }
    } while ($conn->more_results() && $conn->next_result());
} else {
    echo "Error creating tables: " . $conn->error;
}

// Insert dummy data if tables are empty
$checkUsers = $conn->query("SELECT COUNT(*) as count FROM users");
$userCount = $checkUsers->fetch_assoc()['count'];

if ($userCount == 0) {
    $conn->query("INSERT INTO users (nama_user, username, password) VALUES ('Admin', 'admin', 'admin123')");
    $conn->query("INSERT INTO users (nama_user, username, password) VALUES ('Kasir1', 'kasir1', 'kasir123')");
}

$checkPelanggan = $conn->query("SELECT COUNT(*) as count FROM pelanggan");
$pelangganCount = $checkPelanggan->fetch_assoc()['count'];

if ($pelangganCount == 0) {
    $conn->query("INSERT INTO pelanggan (nama_pelanggan, alamat, telepon) VALUES ('Pelanggan Umum', 'Alamat Umum', '08123456789')");
    $conn->query("INSERT INTO pelanggan (nama_pelanggan, alamat, telepon) VALUES ('John Doe', 'Jl. Contoh 123', '08198765432')");
}
?>
