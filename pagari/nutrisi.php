<?php
include "inc/config.php";
include "inc/auth.php";
include "inc/header.php";
include "inc/sidebar.php";

$foods = mysqli_query($conn, "SELECT * FROM foods ORDER BY id DESC");
?>

<div class="section space-y-6">

  <!-- Header -->
  <div>
    <h2 class="text-xl font-semibold">Nutrisi</h2>
    <p class="text-sm text-gray-500">
      Tambah dan kelola makanan untuk memantau asupan gula harian.
    </p>
  </div>

  <!-- Search + Filter -->
  <div class="flex flex-wrap gap-2 items-center">
    <input
      id="foodSearch"
      type="text"
      placeholder="Cari makanan"
      class="px-3 py-2 border rounded w-full md:w-64"
    />

    <button class="filter-chip active" data-filter="ALL">Semua</button>
    <button class="filter-chip" data-filter="Rendah_Gula">Rendah Gula</button>
    <button class="filter-chip" data-filter="Tinggi_Protein">Tinggi Protein</button>
    <button class="filter-chip" data-filter="Tinggi_Serat">Tinggi Serat</button>
    <button class="filter-chip" data-filter="Rendah_Karbo">Rendah Karbo</button>
  </div>

  <!-- Notifikasi -->
  <?php if (!empty($_SESSION['success'])): ?>
    <div class="card" style="border:1px solid #22c55e;padding:10px;margin-bottom:10px;">
      <?= $_SESSION['success']; ?>
    </div>
    <?php unset($_SESSION['success']); ?>
  <?php endif; ?>

  <?php if (!empty($_SESSION['error'])): ?>
    <div class="card" style="border:1px solid #ef4444;padding:10px;margin-bottom:10px;">
      <?= $_SESSION['error']; ?>
    </div>
    <?php unset($_SESSION['error']); ?>
  <?php endif; ?>

  <!-- Tambah Makanan -->
  <div class="card p-4">
    <h3 class="font-semibold mb-3">Tambah Makanan</h3>

    <form method="POST" action="<?= url('process/food_store.php'); ?>" class="grid grid-cols-1 md:grid-cols-2 gap-3">
      <input name="nama" class="input" placeholder="Nama makanan" required>
      <input name="gula" class="input" placeholder="Gula (gram)" type="number">
      <input name="protein" class="input" placeholder="Protein (gram)" type="number">
      <input name="serat" class="input" placeholder="Serat (gram)" type="number">
      <input name="karbo" class="input" placeholder="Karbohidrat (gram)" type="number">

      <select name="kategori" class="input">
        <option value="Rendah_Gula">Rendah Gula</option>
        <option value="Tinggi_Protein">Tinggi Protein</option>
        <option value="Tinggi_Serat">Tinggi Serat</option>
        <option value="Rendah_Karbo">Rendah Karbo</option>
      </select>

      <input name="gambar" class="input md:col-span-2" placeholder="URL gambar (opsional)">

      <button type="submit" class="btn-primary md:col-span-2">
        Simpan Makanan
      </button>
    </form>
  </div>

  <!-- Daftar Makanan -->
  <div>
    <h3 class="font-semibold mb-3">Daftar Makanan</h3>

    <div class="space-y-3">
      <?php while ($f = mysqli_fetch_assoc($foods)): ?>
        <?php
          $id       = (int)($f['id'] ?? 0);
          $nama     = htmlspecialchars($f['nama'] ?? '');
          $kategori = htmlspecialchars($f['kategori'] ?? '');
          $gambar   = htmlspecialchars($f['gambar'] ?? '');

          $gula    = (int)($f['gula'] ?? 0);
          $protein = (int)($f['protein'] ?? 0);
          $serat   = (int)($f['serat'] ?? 0);
          $karbo   = (int)($f['karbo'] ?? 0);
        ?>

        <!-- CARD -->
        <div
          class="card p-3 food-card"
          data-name="<?= strtolower($nama); ?>"
          data-category="<?= $kategori; ?>"
        >
          <div style="display:grid; grid-template-columns:120px 1fr; gap:12px; align-items:start;">

            <!-- Gambar -->
            <div style="width:120px; height:120px; border-radius:12px; overflow:hidden; background:#f3f4f6;">
              <img
                src="<?= $gambar ?>"
                alt="<?= $nama ?>"
                style="width:100%; height:100%; object-fit:cover; display:block;"
                onerror="this.onerror=null; this.src='assets/img/default-food.png';"
              >
            </div>

            <!-- Konten -->
            <div style="display:flex; flex-direction:column; gap:10px;">

              <div style="display:flex; justify-content:space-between; gap:10px; align-items:flex-start;">
                <div style="font-weight:600; line-height:1.2;">
                  <?= $nama ?>
                </div>

                <span class="badge" style="white-space:nowrap;">
                  <?= $kategori ?>
                </span>
              </div>

              <!-- Nutrisi 2x2 -->
              <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px; font-size:13px;">
                <div style="background:#f9fafb; border:1px solid #e5e7eb; padding:8px; border-radius:10px;">
                  <div style="font-size:11px; color:#6b7280;">Gula</div>
                  <div style="font-weight:600; color:#111827;"><?= $gula ?> g</div>
                </div>

                <div style="background:#f9fafb; border:1px solid #e5e7eb; padding:8px; border-radius:10px;">
                  <div style="font-size:11px; color:#6b7280;">Protein</div>
                  <div style="font-weight:600; color:#111827;"><?= $protein ?> g</div>
                </div>

                <div style="background:#f9fafb; border:1px solid #e5e7eb; padding:8px; border-radius:10px;">
                  <div style="font-size:11px; color:#6b7280;">Serat</div>
                  <div style="font-weight:600; color:#111827;"><?= $serat ?> g</div>
                </div>

                <div style="background:#f9fafb; border:1px solid #e5e7eb; padding:8px; border-radius:10px;">
                  <div style="font-size:11px; color:#6b7280;">Karbo</div>
                  <div style="font-weight:600; color:#111827;"><?= $karbo ?> g</div>
                </div>
              </div>

              <!-- Tombol Simpan ke Diary -->
              <a
                href="<?= url('process/food_save.php?id=' . $id); ?>"
                class="btn-primary text-center block"
                style="width:160px;"
              >
                Simpan
              </a>

            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  </div>

</div>

<!-- Script Search + Filter -->
<script>
  const searchInput = document.getElementById("foodSearch");
  const filterChips = document.querySelectorAll(".filter-chip");
  const foodCards = document.querySelectorAll(".food-card");

  let activeFilter = "ALL";

  function applyFilter() {
    const query = (searchInput.value || "").toLowerCase().trim();

    foodCards.forEach(card => {
      const name = (card.getAttribute("data-name") || "").toLowerCase();
      const category = (card.getAttribute("data-category") || "");

      const matchSearch = name.includes(query);
      const matchFilter = (activeFilter === "ALL") || (category === activeFilter);

      card.style.display = (matchSearch && matchFilter) ? "" : "none";
    });
  }

  searchInput.addEventListener("input", applyFilter);

  filterChips.forEach(btn => {
    btn.addEventListener("click", () => {
      filterChips.forEach(b => b.classList.remove("active"));
      btn.classList.add("active");

      activeFilter = btn.getAttribute("data-filter") || "ALL";
      applyFilter();
    });
  });
</script>

<?php include "inc/footer.php"; ?>
