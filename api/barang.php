<?php
require_once 'core.php';

$database = new Database();
$db = $database->getConnection();

// Check authentication
if (!isset($_SESSION['user_id'])) {
    responseJson('error', 'Unauthorized access');
}

$action = isset($_GET['action']) ? $_GET['action'] : 'read';

if ($action == 'read') {
    $query = "SELECT * FROM barang ORDER BY id DESC";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $data = $stmt->fetchAll();
    responseJson('success', 'Data barang berhasil diambil', $data);
}

elseif ($action == 'create' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode_barang = $_POST['kode_barang'] ?? '';
    $nama_barang = $_POST['nama_barang'] ?? '';
    $harga = $_POST['harga'] ?? 0;
    $stok = $_POST['stok'] ?? 0;

    $query = "INSERT INTO barang (kode_barang, nama_barang, harga, stok) VALUES (:kode, :nama, :harga, :stok)";
    $stmt = $db->prepare($query);
    
    try {
        if ($stmt->execute([
            ':kode' => $kode_barang,
            ':nama' => $nama_barang,
            ':harga' => $harga,
            ':stok' => $stok
        ])) {
            responseJson('success', 'Barang berhasil ditambahkan');
        }
    } catch(PDOException $e) {
        responseJson('error', 'Gagal menambah barang: ' . $e->getMessage());
    }
}

elseif ($action == 'update' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'] ?? 0;
    $kode_barang = $_POST['kode_barang'] ?? '';
    $nama_barang = $_POST['nama_barang'] ?? '';
    $harga = $_POST['harga'] ?? 0;
    $stok = $_POST['stok'] ?? 0;

    $query = "UPDATE barang SET kode_barang = :kode, nama_barang = :nama, harga = :harga, stok = :stok WHERE id = :id";
    $stmt = $db->prepare($query);
    
    try {
        if ($stmt->execute([
            ':kode' => $kode_barang,
            ':nama' => $nama_barang,
            ':harga' => $harga,
            ':stok' => $stok,
            ':id' => $id
        ])) {
            responseJson('success', 'Barang berhasil diupdate');
        }
    } catch(PDOException $e) {
        responseJson('error', 'Gagal update barang: ' . $e->getMessage());
    }
}

elseif ($action == 'delete' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'] ?? 0;
    
    $query = "DELETE FROM barang WHERE id = :id";
    $stmt = $db->prepare($query);
    
    try {
        if ($stmt->execute([':id' => $id])) {
            responseJson('success', 'Barang berhasil dihapus');
        }
    } catch(PDOException $e) {
        responseJson('error', 'Gagal menghapus barang: ' . $e->getMessage());
    }
}
?>
