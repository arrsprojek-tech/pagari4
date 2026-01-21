<?php
require_once "../inc/config.php";
require_once "../inc/auth.php";

/* Wajib POST */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  die("Error: Request bukan POST.");
}

/* Debug: pastikan data masuk */
if (empty($_POST)) {
  die("Error: POST kosong. Form tidak mengirim data.");
}

/* Ambil data */
$nama     = trim($_POST['nama'] ?? '');
$gula     = (int)($_POST['gula'] ?? 0);
$protein  = (int)($_POST['protein'] ?? 0);
$serat    = (int)($_POST['serat'] ?? 0);
$karbo    = (int)($_POST['karbo'] ?? 0);
$kategori = trim($_POST['kategori'] ?? '');
$gambar   = trim($_POST['gambar'] ?? '');

/* Debug: cek minimal */
if ($nama === '') {
  die("Error: nama kosong. Pastikan input name='nama'");
}

/* Prepare */
$stmt = $conn->prepare("
  INSERT INTO foods (nama, gula, protein, serat, karbo, kategori, gambar)
  VALUES (?, ?, ?, ?, ?, ?, ?)
");

if (!$stmt) {
  die("Prepare gagal: " . $conn->error);
}

/* Bind: 7 parameter = 7 tipe */
$ok = $stmt->bind_param(
  "siiiiss",
  $nama,
  $gula,
  $protein,
  $serat,
  $karbo,
  $kategori,
  $gambar
);

if (!$ok) {
  die("Bind param gagal: " . $stmt->error);
}

/* Execute */
$run = $stmt->execute();

if (!$run) {
  die("Execute gagal: " . $stmt->error);
}

$stmt->close();

/* Kalau sukses */
$_SESSION['success'] = "Makanan berhasil ditambahkan.";
header("Location: " . url("nutrisi.php"));
exit;
