<?php
require_once 'config/database.php';

// Validasi ID dari GET
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['error'] = "Akses ditolak. ID Kategori tidak valid.";
    header("Location: index.php");
    exit();
}

$id = (int)$_GET['id'];

// Cek keberadaan data sebelum dihapus
$stmt_check = $conn->prepare("SELECT id_kategori FROM kategori WHERE id_kategori = ?");
$stmt_check->bind_param("i", $id);
$stmt_check->execute();
$stmt_check->store_result();

if ($stmt_check->num_rows === 0) {
    $_SESSION['error'] = "Data tidak ditemukan.";
    $stmt_check->close();
    header("Location: index.php");
    exit();
}
$stmt_check->close();

// Proses Delete menggunakan Prepared Statement
$stmt = $conn->prepare("DELETE FROM kategori WHERE id_kategori = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    $_SESSION['success'] = "Kategori berhasil dihapus!";
} else {
    $_SESSION['error'] = "Gagal menghapus kategori: " . $conn->error;
}

$stmt->close();
header("Location: index.php");
exit();
