<?php
session_start();
require '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php?error=access_denied');
    exit();
}

$action = $_REQUEST['action'] ?? '';

try {
    if ($action == 'tambah') {
        $password = $_POST['password'];
        if (empty($password) || $password !== $_POST['konfirmasi_password']) {
            throw new Exception("Password tidak valid atau tidak cocok.");
        }
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $conn->prepare("INSERT INTO users (username, nama_lengkap, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $_POST['username'], $_POST['nama_lengkap'], $hashed_password);
        $stmt->execute();

    } else if ($action == 'ubah') {
        $id = intval($_POST['id_user']);
        $username = $_POST['username'];
        $nama_lengkap = $_POST['nama_lengkap'];
        $password = $_POST['password'];

        if (!empty($password)) {
            if ($password !== $_POST['konfirmasi_password']) {
                throw new Exception("Password baru tidak cocok.");
            }
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET username = ?, nama_lengkap = ?, password = ? WHERE id = ?");
            $stmt->bind_param("sssi", $username, $nama_lengkap, $hashed_password, $id);
        } else {
            // If password is empty, do not update it
            $stmt = $conn->prepare("UPDATE users SET username = ?, nama_lengkap = ? WHERE id = ?");
            $stmt->bind_param("ssi", $username, $nama_lengkap, $id);
        }
        $stmt->execute();

        // If a user updates their own info, update the session variable immediately
        if ($id == $_SESSION['user_id']) {
            $_SESSION['nama_lengkap'] = $nama_lengkap;
            $_SESSION['username'] = $username;
        }

    } else if ($action == 'hapus') {
        $id = intval($_GET['id']);
        if ($id == $_SESSION['user_id']) {
            throw new Exception("Anda tidak dapat menghapus akun Anda sendiri.");
        }
        
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
    
    header('Location: ../index.php?page=user&status=sukses');

} catch (Exception $e) {
    header('Location: ../index.php?page=user&status=gagal&pesan=' . urlencode($e->getMessage()));
}

exit();