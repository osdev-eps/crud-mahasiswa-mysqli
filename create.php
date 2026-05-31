<?php
/**
 * create.php — CREATE (menambah data baru).
 * Ketentuan no.2 : fitur menambahkan data baru.
 * Ketentuan no.4 : input data menggunakan PREPARED STATEMENT untuk keamanan.
 */
require 'config.php';

$error = "";
$nama = $nim = $jurusan = $email = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil & bersihkan input
    $nama    = trim($_POST['nama'] ?? '');
    $nim     = trim($_POST['nim'] ?? '');
    $jurusan = trim($_POST['jurusan'] ?? '');
    $email   = trim($_POST['email'] ?? '');

    // Validasi sederhana
    if ($nama === '' || $nim === '' || $jurusan === '' || $email === '') {
        $error = "Semua kolom wajib diisi.";
    } else {
        // PREPARED STATEMENT (mencegah SQL Injection)
        $stmt = $conn->prepare(
            "INSERT INTO mahasiswa (nama, nim, jurusan, email) VALUES (?, ?, ?, ?)"
        );

        if (!$stmt) {
            $error = "Gagal menyiapkan query: " . $conn->error;
        } else {
            // Ikat parameter: 4 buah string ("ssss")
            $stmt->bind_param("ssss", $nama, $nim, $jurusan, $email);

            if ($stmt->execute()) {
                $stmt->close();
                $conn->close();
                // Redirect ke halaman utama dengan notifikasi
                header("Location: index.php?status=created");
                exit;
            } else {
                $error = "Gagal menyimpan data: " . $stmt->error;
            }
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Data Mahasiswa</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <header>
      <h1>Tambah Data Mahasiswa</h1>
      <p>Isi formulir di bawah lalu klik Simpan</p>
    </header>

    <?php if ($error): ?>
      <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form class="card" method="POST" action="create.php">
      <div class="form-group">
        <label for="nama">Nama Lengkap</label>
        <input type="text" id="nama" name="nama" value="<?= htmlspecialchars($nama) ?>" required>
      </div>
      <div class="form-group">
        <label for="nim">NIM</label>
        <input type="text" id="nim" name="nim" value="<?= htmlspecialchars($nim) ?>" required>
      </div>
      <div class="form-group">
        <label for="jurusan">Jurusan</label>
        <input type="text" id="jurusan" name="jurusan" value="<?= htmlspecialchars($jurusan) ?>" required>
      </div>
      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
      </div>
      <button type="submit" class="btn btn-success">Simpan</button>
      <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
  </div>
</body>
</html>
