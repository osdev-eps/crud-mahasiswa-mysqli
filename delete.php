<?php
/**
 * delete.php — DELETE (menghapus data).
 * Ketentuan no.2 : fitur menghapus data.
 * Ketentuan no.4 : menggunakan PREPARED STATEMENT.
 */
require 'config.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    die("ID tidak valid.");
}

// PREPARED STATEMENT untuk DELETE
$stmt = $conn->prepare("DELETE FROM mahasiswa WHERE id = ?");
if (!$stmt) {
    die("Gagal menyiapkan query: " . $conn->error);
}
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    $stmt->close();
    $conn->close();
    header("Location: index.php?status=deleted");
    exit;
} else {
    die("Gagal menghapus data: " . $stmt->error);
}
