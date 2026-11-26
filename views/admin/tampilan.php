<div class="u-container">
  <div class="u-page-head">
    <div>
      <div class="u-breadcrumb"><a href="<?= e(url('/admin')) ?>">Dashboard</a> / Pengaturan Tampilan &amp; Sistem</div>
      <h1 class="u-page-title">Pengaturan Tampilan &amp; Sistem</h1>
      <p class="u-page-subtitle">Atur identitas toko, katalog layanan, banner beranda 11:3, kode promo, dan subdomain portal.</p>
    </div>
  </div>

  <?php require BASE_PATH . '/views/partials/user_flash.php'; ?>

  <!-- Identitas Toko & Pintasan Katalog -->
  <div class="u-panel" style="margin-bottom:24px;">
    <div class="u-panel-header">
      <h2 class="u-panel-title" style="font-size:22px;">Identitas Toko &amp; Manajemen Konten</h2>
    </div>
    <div class="p-table-wrap">
      <table class="p-table">
        <tbody>
          <?php if ($profil !== null): ?>
            <?php
              $fields = [
                  'nama_web' => ['label' => 'Nama Web / Toko', 'value' => $profil->nama_web, 'type' => 'text', 'hint' => 'Nama yang tampil di header, footer, dan nota pesanan.'],
                  'url' => ['label' => 'Website / URL Toko', 'value' => $profil->url, 'type' => 'text', 'hint' => 'Alamat website utama toko.'],
                  'telepon' => ['label' => 'Telepon / WhatsApp', 'value' => $profil->telepon, 'type' => 'text', 'hint' => 'Digunakan untuk tombol Hubungi Kami (WhatsApp) di halaman User.'],
                  'alamat' => ['label' => 'Alamat Toko', 'value' => $profil->alamat, 'type' => 'text', 'hint' => 'Tampil di footer halaman User dan header Nota.'],
              ];
            ?>
            <?php foreach ($fields as $key => $info): ?>
              <tr>
                <td style="width:260px;"><b><?= e($info['label']) ?></b></td>
                <td><?= e($info['value']) ?></td>
                <td style="width:130px; text-align:right;">
                  <button type="button" class="p-btn-sm p-btn-primary btn-edit-tampilan"
                    data-modal-open="modalEditTampilan"
                    data-id="<?= (int) $profil->id ?>"
                    data-field="<?= e($key) ?>"
                    data-label="<?= e($info['label']) ?>"
                    data-type="<?= e($info['type']) ?>"
                    data-hint="<?= e($info['hint']) ?>"
                    data-value="<?= e($info['value']) ?>">Edit</button>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
          <tr>
            <td><b>Daftar Sparepart / Hardware</b></td>
            <td>Kelola katalog sparepart (foto, deskripsi, estimasi, harga)</td>
            <td style="text-align:right;"><a class="p-btn-sm p-btn-dark" href="<?= e(url('/admin/daftar')) ?>">Ke Menu</a></td>
          </tr>
          <tr>
            <td><b>Daftar Jasa Service</b></td>
            <td>Kelola katalog jasa service (deskripsi, estimasi, harga)</td>
            <td style="text-align:right;"><a class="p-btn-sm p-btn-dark" href="<?= e(url('/admin/daftar-service')) ?>">Ke Menu</a></td>
          </tr>
          <tr>
            <td><b>Pengaturan Gambar Carousel</b></td>
            <td>Kelola banner beranda User (standar rasio 11:3)</td>
            <td style="text-align:right;"><a class="p-btn-sm p-btn-dark" href="<?= e(url('/admin/gambar')) ?>">Atur</a></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Pengaturan Tambahan: Promo Diskon & Subdomain Portal -->
  <?php if ($profil !== null): ?>
    <div class="u-panel" style="margin-bottom:44px;">
      <div class="u-panel-header">
        <h2 class="u-panel-title" style="font-size:22px;">Pengaturan Tambahan: Promo Diskon &amp; Subdomain Portal</h2>
      </div>
      <div class="p-table-wrap">
        <table class="p-table">
          <tbody>
            <?php
              $systemFields = [
                  'kode_diskon' => [
                      'label' => 'Kode Promo / Diskon',
                      'value' => $profil->kode_diskon ?? 'WEBPOKE20',
                      'type' => 'text',
                      'hint' => 'Kode promo aktif pada form Reservasi Service pelanggan (kosongkan untuk menonaktifkan).',
                  ],
                  'diskon_persen' => [
                      'label' => 'Besaran Diskon (%)',
                      'value' => (string) ($profil->diskon_persen ?? 20),
                      'type' => 'number',
                      'hint' => 'Persentase potongan harga (0–100) saat kode promo dimasukkan.',
                  ],
                  'portal_host' => [
                      'label' => 'Subdomain Portal Admin/Staff',
                      'value' => $profil->portal_host ?? '',
                      'type' => 'text',
                      'hint' => 'Contoh: admin.domainanda.com (tanpa https://). Jika diakses lewat host ini, "/" otomatis menuju Login Admin/Staff.',
                  ],
              ];
            ?>
            <?php foreach ($systemFields as $key => $info): ?>
              <tr>
                <td style="width:260px;"><b><?= e($info['label']) ?></b></td>
                <td>
                  <div><b><?= $info['value'] !== '' ? e($info['value']) . ($key === 'diskon_persen' ? '%' : '') : '(Belum diatur / default)' ?></b></div>
                  <small style="color:var(--u-muted);"><?= e($info['hint']) ?></small>
                </td>
                <td style="width:130px; text-align:right;">
                  <button type="button" class="p-btn-sm p-btn-primary btn-edit-tampilan"
                    data-modal-open="modalEditTampilan"
                    data-id="<?= (int) $profil->id ?>"
                    data-field="<?= e($key) ?>"
                    data-label="<?= e($info['label']) ?>"
                    data-type="<?= e($info['type']) ?>"
                    data-hint="<?= e($info['hint']) ?>"
                    data-value="<?= e($info['value']) ?>">Edit</button>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  <?php endif; ?>
</div>

<!-- Modal Edit Pengaturan -->
<div id="modalEditTampilan" class="p-modal-backdrop" role="dialog" aria-modal="true">
  <div class="p-modal">
    <div class="p-modal-head">
      <h3 id="tpl_title">Edit Pengaturan</h3>
      <button type="button" class="p-modal-close" data-modal-close>&times;</button>
    </div>
    <form method="post" action="<?= e(url('/admin/tampilan/update')) ?>">
      <?= csrf_field() ?>
      <input type="hidden" name="id" id="tpl_id">
      <input type="hidden" name="field" id="tpl_field">
      <div class="p-modal-body">
        <div class="u-form-group">
          <label class="u-form-label" id="tpl_label">Nilai</label>
          <input type="text" name="value" id="tpl_value" class="u-form-control">
          <span class="u-form-hint" id="tpl_hint"></span>
        </div>
      </div>
      <div class="p-modal-foot">
        <button type="button" class="u-btn u-btn-outline" data-modal-close>Batal</button>
        <button type="submit" class="u-btn u-btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>

<script>
document.addEventListener('click', function(e) {
  var btn = e.target.closest('.btn-edit-tampilan');
  if (!btn) return;
  var field = btn.getAttribute('data-field') || '';
  var type = btn.getAttribute('data-type') || 'text';
  document.getElementById('tpl_id').value = btn.getAttribute('data-id') || '';
  document.getElementById('tpl_field').value = field;
  document.getElementById('tpl_label').textContent = btn.getAttribute('data-label') || 'Nilai';
  document.getElementById('tpl_title').textContent = 'Edit ' + (btn.getAttribute('data-label') || 'Pengaturan');
  document.getElementById('tpl_hint').textContent = btn.getAttribute('data-hint') || '';
  var input = document.getElementById('tpl_value');
  input.type = type;
  input.value = btn.getAttribute('data-value') || '';
  input.required = !(field === 'portal_host' || field === 'kode_diskon');
});
</script>
