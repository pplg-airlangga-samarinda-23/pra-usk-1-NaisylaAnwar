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
    $query = "SELECT p.id, p.tanggal_penjualan, p.total_harga, p.nama_pelanggan, u.nama as nama_kasir 
              FROM penjualan p 
              LEFT JOIN users u ON p.id_user = u.id 
              ORDER BY p.id DESC";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $data = $stmt->fetchAll();
    responseJson('success', 'Data penjualan berhasil diambil', $data);
}

elseif ($action == 'create' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    // get JSON input
    $json = file_get_contents('php://input');
    $post_data = json_decode($json, true);

    if (!$post_data || !isset($post_data['items']) || empty($post_data['items'])) {
        responseJson('error', 'Data keranjang kosong');
    }

    $nama_pelanggan = $post_data['nama_pelanggan'] ?? 'Umum';
    $total_harga = $post_data['total_harga'] ?? 0;
    $id_user = $_SESSION['user_id'];
    $items = $post_data['items'];

    try {
        // Begin Transaction
        $db->beginTransaction();

        // 1. Insert into penjualan table
        $queryPenjualan = "INSERT INTO penjualan (total_harga, nama_pelanggan, id_user) VALUES (:total, :pelanggan, :user_id)";
        $stmtPenjualan = $db->prepare($queryPenjualan);
        $stmtPenjualan->execute([
            ':total' => $total_harga,
            ':pelanggan' => $nama_pelanggan,
            ':user_id' => $id_user
        ]);

        $id_penjualan = $db->lastInsertId();

        // 2. Insert detail_penjualan and update stok
        $queryDetail = "INSERT INTO detail_penjualan (id_penjualan, id_barang, jumlah_produk, subtotal) VALUES (:id_penjualan, :id_barang, :jumlah, :subtotal)";
        $stmtDetail = $db->prepare($queryDetail);

        $queryStok = "UPDATE barang SET stok = stok - :jumlah WHERE id = :id_barang";
        $stmtStok = $db->prepare($queryStok);

        foreach ($items as $item) {
            $stmtDetail->execute([
                ':id_penjualan' => $id_penjualan,
                ':id_barang' => $item['id'],
                ':jumlah' => $item['qty'],
                ':subtotal' => $item['subtotal']
            ]);

            $stmtStok->execute([
                ':jumlah' => $item['qty'],
                ':id_barang' => $item['id']
            ]);
        }

        // Commit transaction
        $db->commit();
        responseJson('success', 'Transaksi berhasil disimpan!');

    } catch (Exception $e) {
        $db->rollBack();
        responseJson('error', 'Gagal memproses transaksi: ' . $e->getMessage());
    }
}
?>
