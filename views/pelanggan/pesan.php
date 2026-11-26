<div class="u-container">
  <div class="u-page-head">
    <div>
      <div class="u-breadcrumb"><a href="<?= e(url('/')) ?>">Beranda</a> / Reservasi Service</div>
      <h1 class="u-page-title">Reservasi Service</h1>
      <p class="u-page-subtitle">Isi detail perangkat dan layanan yang Anda butuhkan untuk membuat reservasi servis.</p>
    </div>
  </div>

  <div class="u-form-panel">
    <div class="u-panel-header">
      <h2 class="u-panel-title">Formulir Reservasi</h2>
      <span class="u-info-label" style="margin:0;">Estimasi biaya dihitung otomatis</span>
    </div>

    <?php require BASE_PATH . '/views/partials/user_flash.php'; ?>

    <form method="post" action="<?= e(url('/pelanggan/pesan')) ?>" autocomplete="off" id="uReservasiForm">
      <?= csrf_field() ?>

      <div class="u-form-grid">
        <div class="u-form-group">
          <label for="nama_barang" class="u-form-label">Perangkat / Nama Barang</label>
          <select id="nama_barang" name="nama_barang" class="u-form-control" required>
            <option value="Laptop">Laptop</option>
            <option value="PC">PC</option>
          </select>
        </div>

        <div class="u-form-group">
          <label for="jenis_layanan" class="u-form-label">Jenis Layanan</label>
          <select id="jenis_layanan" name="jenis_layanan" class="u-form-control" required>
            <option value="" data-price="0">-- Pilih Jenis Layanan --</option>
            <?php foreach ($serviceList as $svc): ?>
              <option value="<?= (int) $svc->id ?>" data-price="<?= (int) $svc->harga_jasa ?>" <?= ((int) ($selectedService ?? 0) === (int) $svc->id) ? 'selected' : '' ?>>
                <?= e($svc->keterangan) ?> (Rp<?= number_format((int) $svc->harga_jasa, 0, ',', '.') ?>)
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="u-form-group">
          <label for="pilih_sparepart" class="u-form-label">Pilih Sparepart (Opsional)</label>
          <select id="pilih_sparepart" name="pilih_sparepart" class="u-form-control">
            <option value="" data-price="0">-- Tanpa Sparepart --</option>
            <?php foreach ($sparepartList as $sp): ?>
              <option value="<?= (int) $sp->id ?>" data-price="<?= (int) $sp->harga ?>" <?= ((int) ($selectedSparepart ?? 0) === (int) $sp->id) ? 'selected' : '' ?>>
                <?= e($sp->nama) ?> (Rp<?= number_format((int) $sp->harga, 0, ',', '.') ?>)
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="u-form-group">
          <label for="kode_diskon" class="u-form-label">Kode Promo / Diskon (Opsional)</label>
          <input id="kode_diskon" type="text" name="kode_diskon" class="u-form-control" placeholder="Masukkan kode promo jika ada">
        </div>

        <div class="u-form-group">
          <label for="keluhan" class="u-form-label">Keluhan Utama</label>
          <input id="keluhan" type="text" name="keluhan" class="u-form-control" placeholder="Contoh: Mati total, layar bergaris, cepat panas" required>
        </div>

        <div class="u-form-group">
          <label for="kelengkapan" class="u-form-label">Kelengkapan yang Disertakan</label>
          <input id="kelengkapan" type="text" name="kelengkapan" class="u-form-control" placeholder="Contoh: Unit laptop, charger, dan tas" required>
        </div>

        <div class="u-form-group u-form-group--full">
          <label for="keterangan" class="u-form-label">Keterangan Tambahan</label>
          <textarea id="keterangan" name="keterangan" class="u-form-control" placeholder="Jelaskan kronologi kerusakan atau catatan khusus untuk teknisi..." required></textarea>
        </div>

        <div class="u-form-group u-form-group--full">
          <div class="u-price-box">
            <div>
              <span class="u-price-box-label">Estimasi Awal Biaya</span>
              <span class="u-price-box-value" id="uEstTotal">Rp0</span>
            </div>
            <span style="font-size:14px; opacity:0.8;">* Biaya akhir dikonfirmasi setelah pemeriksaan teknisi</span>
          </div>
        </div>
      </div>

      <div class="u-form-actions">
        <a href="<?= e(url('/')) ?>" class="u-btn u-btn-outline">Batal</a>
        <button type="submit" class="u-btn u-btn-primary">Kirim Reservasi</button>
      </div>
    </form>
  </div>
</div>

<script>
(function() {
  var svc = document.getElementById('jenis_layanan');
  var sp = document.getElementById('pilih_sparepart');
  var out = document.getElementById('uEstTotal');
  if (!svc || !sp || !out) return;

  function recalc() {
    var p1 = parseInt(svc.options[svc.selectedIndex].getAttribute('data-price') || '0', 10);
    var p2 = parseInt(sp.options[sp.selectedIndex].getAttribute('data-price') || '0', 10);
    out.textContent = 'Rp' + (p1 + p2).toLocaleString('id-ID');
  }
  svc.addEventListener('change', recalc);
  sp.addEventListener('change', recalc);
  recalc();
})();
</script>
