<?php
/**
 * update.php — UPDATE (mengedit data yang sudah ada).
 * Ketentuan no.2 : fitur mengedit data.
 * Ketentuan no.4 : menggunakan PREPARED STATEMENT.
 */
require 'config.php';

$error = "";

// Pastikan ada id yang valid
$id = isset($_GET['id']) ? (int) $_GET['id'] : (isset($_POST['id']) ? (int) $_POST['id'] : 0);
if ($id <= 0) {
    die("ID tidak valid.");
}

// --- Proses simpan perubahan saat form dikirim ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama    = trim($_POST['nama'] ?? '');
    $nim     = trim($_POST['nim'] ?? '');
    $jurusan = trim($_POST['jurusan'] ?? '');
    $email   = trim($_POST['email'] ?? '');

    if ($nama === '' || $nim === '' || $jurusan === '' || $email === '') {
        $error = "Semua kolom wajib diisi.";
    } else {
        // PREPARED STATEMENT untuk UPDATE
        $stmt = $conn->prepare(
            "UPDATE mahasiswa SET nama = ?, nim = ?, jurusan = ?, email = ? WHERE id = ?"
        );
        if (!$stmt) {
            $error = "Gagal menyiapkan query: " . $conn->error;
        } else {
            // 4 string + 1 integer => "ssssi"
            $stmt->bind_param("ssssi", $nama, $nim, $jurusan, $email, $id);
            if ($stmt->execute()) {
                $stmt->close();
                $conn->close();
                header("Location: index.php?status=updated");
                exit;
            } else {
                $error = "Gagal memperbarui data: " . $stmt->error;
            }
            $stmt->close();
        }
    }
}

// --- Ambil data lama untuk ditampilkan di form (juga pakai prepared statement) ---
$stmt = $conn->prepare("SELECT nama, nim, jurusan, email FROM mahasiswa WHERE id = ?");
if (!$stmt) {
    die("Gagal menyiapkan query: " . $conn->error);
}
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$data = $res->fetch_assoc();
$stmt->close();

if (!$data) {
    die("Data dengan ID tersebut tidak ditemukan.");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Data Mahasiswa</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <header>
      <h1>Edit Data Mahasiswa</h1>
      <p>Ubah data di bawah lalu klik Perbarui</p>
    </header>

    <?php if ($error): ?>
      <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form class="card" method="POST" action="update.php">
      <input type="hidden" name="id" value="<?= (int)$id ?>">
      <div class="form-group">
        <label for="nama">Nama Lengkap</label>
        <input type="text" id="nama" name="nama" value="<?= htmlspecialchars($data['nama']) ?>" required>
      </div>
      <div class="form-group">
        <label for="nim">NIM</label>
        <input type="text" id="nim" name="nim" value="<?= htmlspecialchars($data['nim']) ?>" required>
      </div>
      <div class="form-group">
        <label for="jurusan">Jurusan</label>
        <input type="text" id="jurusan" name="jurusan" value="<?= htmlspecialchars($data['jurusan']) ?>" required>
      </div>
      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($data['email']) ?>" required>
      </div>
      <button type="submit" class="btn btn-primary">Perbarui</button>
      <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
  </div>
</body>
</html>
