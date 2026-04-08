<?php
require_once 'core.php';

$database = new Database();
$db = $database->getConnection();

$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $action == 'login') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        responseJson('error', 'Username dan password harus diisi');
    }

    $query = "SELECT * FROM users WHERE username = :username LIMIT 1";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':username', $username);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Verifikasi password_hash
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['nama'] = $row['nama'];
            $_SESSION['role'] = $row['role'];
            
            responseJson('success', 'Login berhasil', [
                'nama' => $row['nama'],
                'role' => $row['role']
            ]);
        } else {
            responseJson('error', 'Password salah');
        }
    } else {
        responseJson('error', 'Username tidak ditemukan');
    }
}

elseif ($action == 'logout') {
    session_destroy();
    responseJson('success', 'Logout berhasil');
}

elseif ($action == 'check_session') {
    if (isset($_SESSION['user_id'])) {
        responseJson('success', 'Sesi aktif', [
            'nama' => $_SESSION['nama'],
            'role' => $_SESSION['role']
        ]);
    } else {
        responseJson('error', 'Tidak ada sesi');
    }
}
?>
