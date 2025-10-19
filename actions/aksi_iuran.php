<?php
session_start();
require '../config/database.php';
require '../helpers/tanggal_helper.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php?error=access_denied');
    exit();
}

$action = $_REQUEST['action'] ?? '';
$redirect_page = 'iuran'; // Default redirect

try {
    $conn->begin_transaction();

    if ($action == 'bayar') {
        $id_warga = intval($_POST['id_warga']);
        $bulan = $_POST['bulan'];
        $tahun = $_POST['tahun'];
        $tanggal_bayar = $_POST['tanggal_bayar'];
        $jumlah_bayar = $_POST['jumlah_bayar'];
        
        $id_kas_utama = 1;
        $id_kategori_iuran = 1;

        $stmt_warga = $conn->prepare("SELECT nama_warga FROM warga WHERE id = ?");
        $stmt_warga->bind_param("i", $id_warga);
        $stmt_warga->execute();
        $nama_warga = $stmt_warga->get_result()->fetch_assoc()['nama_warga'];
        
        $nama_bulan = get_nama_bulan_indonesia($bulan);
        $keterangan = "Iuran Warga - $nama_warga - $nama_bulan $tahun";

        $stmt_trans = $conn->prepare("INSERT INTO transaksi (id_kas, id_kategori, tanggal, keterangan, jenis, jumlah) VALUES (?, ?, ?, ?, 'debit', ?)");
        $stmt_trans->bind_param("iisss", $id_kas_utama, $id_kategori_iuran, $tanggal_bayar, $keterangan, $jumlah_bayar);
        $stmt_trans->execute();
        $id_transaksi_baru = $conn->insert_id;

        $stmt_iuran = $conn->prepare("INSERT INTO iuran (id_warga, id_transaksi, bulan, tahun, jumlah_bayar, tanggal_bayar) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt_iuran->bind_param("iisiss", $id_warga, $id_transaksi_baru, $bulan, $tahun, $jumlah_bayar, $tanggal_bayar);
        $stmt_iuran->execute();

    } else if ($action == 'koreksi') {
        $id_iuran = intval($_POST['id_iuran']);
        $id_transaksi = intval($_POST['id_transaksi']);
        $tanggal_bayar = $_POST['tanggal_bayar'];
        $jumlah_bayar = $_POST['jumlah_bayar'];

        $stmt_trans = $conn->prepare("UPDATE transaksi SET tanggal = ?, jumlah = ? WHERE id = ?");
        $stmt_trans->bind_param("sdi", $tanggal_bayar, $jumlah_bayar, $id_transaksi);
        $stmt_trans->execute();

        $stmt_iuran = $conn->prepare("UPDATE iuran SET tanggal_bayar = ?, jumlah_bayar = ? WHERE id = ?");
        $stmt_iuran->bind_param("sdi", $tanggal_bayar, $jumlah_bayar, $id_iuran);
        $stmt_iuran->execute();
        
        // Respons untuk AJAX dari modal detail
        $is_ajax_request = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
        if ($is_ajax_request) {
            $conn->commit();
            header('Content-Type: application/json');
            echo json_encode(['status' => 'sukses', 'message' => 'Data berhasil dikoreksi.']);
            exit();
        }
        
    } else if ($action == 'hapus') {
        $id_iuran = intval($_GET['id_iuran']);
        $id_transaksi = intval($_GET['id_transaksi']);

        $stmt_iuran = $conn->prepare("DELETE FROM iuran WHERE id = ?");
        $stmt_iuran->bind_param("i", $id_iuran);
        $stmt_iuran->execute();

        $stmt_trans = $conn->prepare("DELETE FROM transaksi WHERE id = ?");
        $stmt_trans->bind_param("i", $id_transaksi);
        $stmt_trans->execute();

    } else if ($action == 'bayar_tahunan') {
        $id_warga = intval($_GET['id_warga']);
        $tahun = $_GET['tahun'];
        $tanggal_bayar = date('Y-m-d');
        
        $id_kas_utama = 1;
        $id_kategori_iuran = 1;

        $stmt_warga = $conn->prepare("SELECT nama_warga, nominal_iuran FROM warga WHERE id = ?");
        $stmt_warga->bind_param("i", $id_warga);
        $stmt_warga->execute();
        $warga_data = $stmt_warga->get_result()->fetch_assoc();
        $nama_warga = $warga_data['nama_warga'];
        $nominal_iuran = $warga_data['nominal_iuran'];

        $stmt_lunas = $conn->prepare("SELECT bulan FROM iuran WHERE id_warga = ? AND tahun = ?");
        $stmt_lunas->bind_param("is", $id_warga, $tahun);
        $stmt_lunas->execute();
        $result_lunas = $stmt_lunas->get_result();
        $bulan_lunas = [];
        while($row = $result_lunas->fetch_assoc()){
            $bulan_lunas[] = $row['bulan'];
        }

        for ($i = 1; $i <= 12; $i++) {
            $bulan = str_pad($i, 2, '0', STR_PAD_LEFT);
            
            if (!in_array($bulan, $bulan_lunas)) {
                $nama_bulan_lengkap = get_nama_bulan_indonesia($i);
                $keterangan = "Iuran Warga - $nama_warga - $nama_bulan_lengkap $tahun";
                
                $stmt_trans = $conn->prepare("INSERT INTO transaksi (id_kas, id_kategori, tanggal, keterangan, jenis, jumlah) VALUES (?, ?, ?, ?, 'debit', ?)");
                $stmt_trans->bind_param("iisss", $id_kas_utama, $id_kategori_iuran, $tanggal_bayar, $keterangan, $nominal_iuran);
                $stmt_trans->execute();
                $id_transaksi_baru = $conn->insert_id;

                $stmt_iuran = $conn->prepare("INSERT INTO iuran (id_warga, id_transaksi, bulan, tahun, jumlah_bayar, tanggal_bayar) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt_iuran->bind_param("iisiss", $id_warga, $id_transaksi_baru, $bulan, $tahun, $nominal_iuran, $tanggal_bayar);
                $stmt_iuran->execute();
            }
        }
    } 
    else if ($action == 'bayar_multi') {
        $id_warga = intval($_POST['id_warga']);
        $tahun = $_POST['tahun'];
        $tanggal_bayar = $_POST['tanggal_bayar'];
        $bulan_yang_dibayar = $_POST['bulan_bayar'] ?? [];
        
        if (empty($bulan_yang_dibayar)) {
            throw new Exception("Tidak ada bulan yang dipilih untuk dibayar.");
        }

        $stmt_warga = $conn->prepare("SELECT nama_warga, nominal_iuran FROM warga WHERE id = ?");
        $stmt_warga->bind_param("i", $id_warga);
        $stmt_warga->execute();
        $warga_data = $stmt_warga->get_result()->fetch_assoc();
        $nama_warga = $warga_data['nama_warga'];
        $nominal_iuran = $warga_data['nominal_iuran'];

        $id_kas_utama = 1;
        $id_kategori_iuran = 1;

        foreach ($bulan_yang_dibayar as $bulan) {
            $nama_bulan_lengkap = get_nama_bulan_indonesia($bulan);
            $keterangan = "Iuran Warga - $nama_warga - $nama_bulan_lengkap $tahun";
            
            $stmt_trans = $conn->prepare("INSERT INTO transaksi (id_kas, id_kategori, tanggal, keterangan, jenis, jumlah) VALUES (?, ?, ?, ?, 'debit', ?)");
            $stmt_trans->bind_param("iisss", $id_kas_utama, $id_kategori_iuran, $tanggal_bayar, $keterangan, $nominal_iuran);
            $stmt_trans->execute();
            $id_transaksi_baru = $conn->insert_id;

            $stmt_iuran = $conn->prepare("INSERT INTO iuran (id_warga, id_transaksi, bulan, tahun, jumlah_bayar, tanggal_bayar) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt_iuran->bind_param("iisiss", $id_warga, $id_transaksi_baru, $bulan, $tahun, $nominal_iuran, $tanggal_bayar);
            $stmt_iuran->execute();
        }
        
        $redirect_page = 'iuran&tahun=' . $tahun . '&payment_status=success';
    }
    
    $conn->commit();
    header("Location: ../index.php?page={$redirect_page}&status=sukses");

} catch (mysqli_sql_exception $exception) {
    $conn->rollback();
    
    $redirect_on_fail = 'iuran';
    if(isset($_POST['tahun'])) {
        $redirect_on_fail .= '&tahun='.$_POST['tahun'];
    }
    if(isset($_POST['id_warga'])) {
         $stmt_warga_fail = $conn->prepare("SELECT nama_warga FROM warga WHERE id=?");
         $stmt_warga_fail->bind_param("i", $_POST['id_warga']);
         $stmt_warga_fail->execute();
         $nama_warga_fail = $stmt_warga_fail->get_result()->fetch_assoc()['nama_warga'];
         $redirect_on_fail .= '&nama_warga_fokus='.urlencode($nama_warga_fail);
    }
    header("Location: ../index.php?page={$redirect_on_fail}&status=gagal&pesan=" . urlencode($exception->getMessage()));
}

exit();