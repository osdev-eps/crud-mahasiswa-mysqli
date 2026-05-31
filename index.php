<?php
/**
 * index.php — READ (menampilkan seluruh data mahasiswa).
 * Ketentuan no.2 : fitur menampilkan data.
 * Ketentuan no.3 : menampilkan pesan error jika query gagal.
 */
require 'config.php';

// Notifikasi hasil aksi (dikirim lewat query string ?status=...)
$notif = "";
if (isset($_GET['status'])) {
    if ($_GET['status'] === 'created') $notif = "Data baru berhasil ditambahkan.";
    if ($_GET['status'] === 'updated') $notif = "Data berhasil diperbarui.";
    if ($_GET['status'] === 'deleted') $notif = "Data berhasil dihapus.";
}

// Ambil semua data (READ)
$sql = "SELECT id, nama, nim, jurusan, email FROM mahasiswa ORDER BY id DESC";
$result = $conn->query($sql);

// Cek apakah query gagal
if (!$result) {
    die("Query GAGAL dijalankan: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Mahasiswa — Aplikasi CRUD mysqli</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <header>
      <h1>Data Mahasiswa</h1>
      <p>Aplikasi Mini CRUD menggunakan mysqli (OOP) + Prepared Statement</p>
    </header>

    <?php if ($notif): ?>
      <div class="alert alert-success"><?= htmlspecialchars($notif) ?></div>
    <?php endif; ?>

    <div class="toolbar">
      <span><strong><?= $result->num_rows ?></strong> data ditemukan</span>
      <a href="create.php" class="btn btn-success">+ Tambah Data</a>
    </div>

    <table>
      <thead>
        <tr>
          <th>No</th>
          <th>Nama</th>
          <th>NIM</th>
          <th>Jurusan</th>
          <th>Email</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result->num_rows > 0): $no = 1; ?>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= htmlspecialchars($row['nama']) ?></td>
              <td><?= htmlspecialchars($row['nim']) ?></td>
              <td><?= htmlspecialchars($row['jurusan']) ?></td>
              <td><?= htmlspecialchars($row['email']) ?></td>
              <td class="actions">
                <a href="update.php?id=<?= (int)$row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="delete.php?id=<?= (int)$row['id'] ?>" class="btn btn-danger btn-sm"
                   onclick="return confirm('Yakin ingin menghapus data ini?');">Hapus</a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="6" class="empty">Belum ada data. Silakan tambahkan data baru.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>

    <p class="footer-note">CRUD PHP &amp; MySQL — mysqli object-oriented style</p>
  </div>
</body>
</html>
<?php $conn->close(); ?>
