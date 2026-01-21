<?php
require_once "../inc/config.php";
require_once "../inc/auth.php";

$user_id = (int) ($_SESSION['user_id'] ?? 0);
if ($user_id <= 0) {
  die("Session user tidak valid. Silakan login ulang.");
}

/*
|--------------------------------------------------------------------------
| MODE 1: Simpan dari Nutrisi (klik tombol Simpan)
| URL: process/food_save.php?id=XX
|--------------------------------------------------------------------------
*/
if (isset($_GET['id'])) {

  $food_id = (int) ($_GET['id'] ?? 0);

  if ($food_id <= 0) {
    $_SESSION['error'] = "ID makanan tidak valid.";
    header("Location: " . url("nutrisi.php"));
    exit;
  }

  // Ambil data makanan dari tabel foods
  $stmt = $conn->prepare("SELECT nama, gula FROM foods WHERE id = ?");
  if (!$stmt) {
    $_SESSION['error'] = "Prepare gagal: " . $conn->error;
    header("Location: " . url("nutrisi.php"));
    exit;
  }

  $stmt->bind_param("i", $food_id);
  $stmt->execute();
  $res = $stmt->get_result();
  $food = $res->fetch_assoc();
  $stmt->close();

  if (!$food) {
    $_SESSION['error'] = "Makanan tidak ditemukan.";
    header("Location: " . url("nutrisi.php"));
    exit;
  }

  $item    = $food['nama'];
  $gula    = (int) $food['gula'];
  $tanggal = date("Y-m-d");

  // Simpan ke food_diary
  $stmt2 = $conn->prepare("
    INSERT INTO food_diary (user_id, item, gula, tanggal)
    VALUES (?, ?, ?, ?)
  ");

  if (!$stmt2) {
    $_SESSION['error'] = "Prepare insert gagal: " . $conn->error;
    header("Location: " . url("nutrisi.php"));
    exit;
  }

  $stmt2->bind_param("isis", $user_id, $item, $gula, $tanggal);

  if ($stmt2->execute()) {
    $_SESSION['success'] = "Makanan berhasil disimpan ke riwayat hari ini.";
  } else {
    $_SESSION['error'] = "Gagal menyimpan ke riwayat: " . $stmt2->error;
  }

  $stmt2->close();

  header("Location: " . url("nutrisi.php"));
  exit;
}

/*
|--------------------------------------------------------------------------
| MODE 2: Simpan dari gula_riwayat (input manual)
| FORM POST: item, gula, tanggal
|--------------------------------------------------------------------------
*/
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $item    = trim($_POST['item'] ?? '');
  $gula_in = $_POST['gula'] ?? '';
  $tanggal = $_POST['tanggal'] ?? date("Y-m-d");

  if ($item === '') {
    die("Error: item kosong. Pastikan input name='item'");
  }

  if ($gula_in === '' || !is_numeric($gula_in)) {
    die("Error: gula kosong / bukan angka. Pastikan input name='gula'");
  }

  $gula = (int) $gula_in;
  if ($gula < 0) {
    die("Error: gula tidak boleh negatif.");
  }

  $stmt = $conn->prepare("
    INSERT INTO food_diary (user_id, item, gula, tanggal)
    VALUES (?, ?, ?, ?)
  ");

  if (!$stmt) {
    die("Prepare error: " . $conn->error);
  }

  $stmt->bind_param("isis", $user_id, $item, $gula, $tanggal);

  if (!$stmt->execute()) {
    die("Execute error: " . $stmt->error);
  }

  $stmt->close();

  header("Location: ../gula_riwayat.php?msg=sukses");
  exit;
}

/* Kalau bukan GET id dan bukan POST */
header("Location: " . url("nutrisi.php"));
exit;
