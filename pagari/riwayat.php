<?php
include "inc/config.php";
include "inc/auth.php";
include "inc/header.php";
include "inc/sidebar.php";

$user_id = (int) ($_SESSION['user_id'] ?? 0);

if ($user_id <= 0) {
  die("Session user tidak valid. Silakan login ulang.");
}

/*
  RIWAYAT GULA KESELURUHAN:
  - food_diary: hanya ada tanggal (tanpa created_at)
  - blood_sugar: ada created_at
*/

$q = mysqli_query($conn, "
  (
    SELECT 
      id,
      user_id,
      tanggal AS tgl,
      CONCAT(tanggal, ' 00:00:00') AS waktu,
      'food' AS tipe,
      item AS detail,
      gula AS angka,
      'g' AS satuan
    FROM food_diary
    WHERE user_id = $user_id
  )
  UNION ALL
  (
    SELECT
      id,
      user_id,
      tanggal AS tgl,
      created_at AS waktu,
      'cek' AS tipe,
      'Cek Gula Darah' AS detail,
      nilai AS angka,
      'mg/dL' AS satuan
    FROM blood_sugar
    WHERE user_id = $user_id
  )
  ORDER BY tgl DESC, waktu DESC, id DESC
");

if (!$q) {
  die("DB Error: " . mysqli_error($conn));
}
?>

<div class="section">
  <h2>Riwayat Keseluruhan Gula</h2>

  <div class="card">
    <table class="gula-table">
      <thead>
        <tr>
          <th>Tanggal</th>
          <th>Tipe</th>
          <th>Detail</th>
          <th>Nilai</th>
        </tr>
      </thead>
      <tbody>

        <?php if (mysqli_num_rows($q) > 0): ?>
          <?php while ($r = mysqli_fetch_assoc($q)): ?>
            <tr>
              <td><?= htmlspecialchars($r['tgl']); ?></td>

              <td>
                <?= ($r['tipe'] == 'food') ? 'Food Diary' : 'Cek Gula'; ?>
              </td>

              <td><?= htmlspecialchars($r['detail']); ?></td>

              <td>
                <?= (int)$r['angka']; ?> <?= htmlspecialchars($r['satuan']); ?>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="4" style="text-align:center;color:#6b7280;">
              Belum ada riwayat gula.
            </td>
          </tr>
        <?php endif; ?>

      </tbody>
    </table>
  </div>
</div>

<?php include "inc/footer.php"; ?>
