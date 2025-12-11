<?php
session_start();
include '../database/connection.php';

// Menghapus menu
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $q = mysqli_query($conn, "SELECT gambar FROM product WHERE id = '$id'");
    $data = mysqli_fetch_assoc($q);
    $path = "../assets/img_uploads/" . $data['gambar'];

    if (file_exists($path)) {
        unlink($path);
    }

    $delete = mysqli_query($conn, "DELETE FROM product WHERE id = '$id'");

    if ($delete) {
        $_SESSION['notifikasi'] = "Data berhasil dihapus!";
        $_SESSION['tipe_notif'] = "success";
    } else {
        $_SESSION['notifikasi'] = "Gagal menghapus data!";
        $_SESSION['tipe_notif'] = "error";
    }
}

header("Location: admin.php");
exit;
