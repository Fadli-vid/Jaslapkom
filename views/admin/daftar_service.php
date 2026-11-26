<div class="u-container">
  <div class="u-page-head">
    <div>
      <div class="u-breadcrumb"><a href="<?= e(url('/admin')) ?>">Dashboard</a> / <a href="<?= e(url('/admin/tampilan')) ?>">Pengaturan</a> / Daftar Jasa Service</div>
      <h1 class="u-page-title">Daftar Jasa Service</h1>
      <p class="u-page-subtitle">Kelola nama jasa, deskripsi detail, estimasi, tarif, serta urutan tampil di beranda pelanggan.</p>
    </div>
    <div class="u-section-actions">
      <a class="u-btn u-btn-outline" href="<?= e(url('/admin/tampilan')) ?>">&larr; Kembali</a>
      <button type="button" class="u-btn u-btn-primary" data-modal-open="modalTambahService">+ Tambah Jasa Service</button>
    </div>
  </div>

  <?php require BASE_PATH . '/views/partials/user_flash.php'; ?>

  <div class="u-panel" style="margin-bottom:44px;">
    <div class="p-toolbar">
      <h2 class="u-panel-title" style="font-size:22px;">Katalog Layanan (<?= count($items) ?> layanan)</h2>
      <div style="display:flex; gap:12px; flex-wrap:wrap; align-items:center;">
        <div class="p-search-box" style="min-width:220px;">
          <input type="search" class="p-search-input" placeholder="Cari layanan..." data-table-search="tblService">
        </div>
      </div>
    </div>

<?php
$iconPresets = $iconPresets ?? \App\Models\DaftarServiceModel::ICON_PRESETS;
?>
    <div class="p-table-wrap">
      <table id="tblService" class="p-table">
        <thead>
          <tr>
            <th style="width:60px;">Urut</th>
            <th style="width:64px;">Icon</th>
            <th>Nama Jasa / Keterangan</th>
            <th>Deskripsi</th>
            <th>Estimasi Pengerjaan</th>
            <th>Harga Jasa</th>
            <th style="width:150px;">Pilihan</th>
          </tr>
        </thead>
        <tbody data-reorder-url="<?= e(url('/admin/daftar-service/urut')) ?>" data-csrf="<?= e(csrf_token()) ?>">
          <?php foreach ($items as $row): ?>
            <?php $rowIcon = service_icon_class($row->icon ?? null); ?>
            <tr draggable="true" data-reorder-id="<?= (int) $row->id ?>">
              <td>
                <span class="p-drag-handle" title="Seret untuk mengubah urutan">⋮⋮</span>
              </td>
              <td>
                <span class="p-service-icon-sm" title="<?= e($rowIcon) ?>">
                  <i class="<?= e($rowIcon) ?>"></i>
                </span>
              </td>
              <td><b><?= e($row->keterangan) ?></b></td>
              <td style="max-width:340px;"><?= e($row->deskripsi ?? '-') ?></td>
              <td><?= e($row->estimasi_pengerjaan ?? '-') ?></td>
              <td style="white-space:nowrap;"><b>Rp<?= number_format((int) $row->harga_jasa, 0, ',', '.') ?></b></td>
              <td>
                <div class="p-actions">
                  <button type="button" class="p-btn-sm p-btn-primary btn-edit-service"
                    data-modal-open="modalEditService"
                    data-id="<?= (int) $row->id ?>"
                    data-keterangan="<?= e($row->keterangan) ?>"
                    data-icon="<?= e($rowIcon) ?>"
                    data-deskripsi="<?= e($row->deskripsi ?? '') ?>"
                    data-estimasi="<?= e($row->estimasi_pengerjaan ?? '') ?>"
                    data-harga="<?= (int) $row->harga_jasa ?>">Edit</button>
                  <form method="post" action="<?= e(url('/admin/daftar-service/hapus')) ?>" style="display:inline;" onsubmit="return confirm('Yakin hapus jasa service ini?')">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int) $row->id ?>">
                    <button type="submit" class="p-btn-sm p-btn-danger">Hapus</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal Tambah Service -->
<div id="modalTambahService" class="p-modal-backdrop" role="dialog" aria-modal="true">
  <div class="p-modal p-modal--lg">
    <div class="p-modal-head">
      <h3>Tambah Jasa Service</h3>
      <button type="button" class="p-modal-close" data-modal-close>&times;</button>
    </div>
    <form method="post" action="<?= e(url('/admin/daftar-service/tambah')) ?>">
      <?= csrf_field() ?>
      <div class="p-modal-body">
        <div class="u-form-group"><label class="u-form-label">Nama Jasa / Keterangan</label><input type="text" name="keterangan" class="u-form-control" required></div>
        <div class="u-form-group">
          <label class="u-form-label">Icon Layanan (Remix Icon)</label>
          <div class="p-icon-input-row">
            <span class="p-icon-preview"><i id="add_svc_icon_preview" class="ri-tools-line"></i></span>
            <input type="text" name="icon" id="add_svc_icon" class="u-form-control" value="ri-tools-line" placeholder="Contoh: ri-windows-line" required>
          </div>
          <div class="p-icon-picker" data-icon-target="add_svc_icon" data-preview-target="add_svc_icon_preview">
            <?php foreach ($iconPresets as $iconClass => $iconLabel): ?>
              <button type="button" class="p-icon-option <?= $iconClass === 'ri-tools-line' ? 'is-selected' : '' ?>" data-icon-val="<?= e($iconClass) ?>" title="<?= e($iconLabel) ?> (<?= e($iconClass) ?>)">
                <i class="<?= e($iconClass) ?>"></i>
              </button>
            <?php endforeach; ?>
          </div>
          <span class="u-form-hint">Pilih dari daftar icon di atas atau ketik nama class Remix Icon lain (contoh: <code>ri-macbook-line</code>, <code>ri-cpu-line</code>).</span>
        </div>
        <div class="u-form-group"><label class="u-form-label">Deskripsi Layanan</label><textarea name="deskripsi" class="u-form-control" rows="3" placeholder="Jelaskan detail pengerjaan yang didapat pelanggan..." required></textarea></div>
        <div class="u-form-grid">
          <div class="u-form-group"><label class="u-form-label">Estimasi Pengerjaan</label><input type="text" name="estimasi_pengerjaan" class="u-form-control" placeholder="Contoh: 1–2 hari kerja" required></div>
          <div class="u-form-group"><label class="u-form-label">Harga Jasa (Rp)</label><input type="number" name="harga_jasa" class="u-form-control" min="0" required></div>
        </div>
      </div>
      <div class="p-modal-foot">
        <button type="button" class="u-btn u-btn-outline" data-modal-close>Batal</button>
        <button type="submit" class="u-btn u-btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Edit Service -->
<div id="modalEditService" class="p-modal-backdrop" role="dialog" aria-modal="true">
  <div class="p-modal p-modal--lg">
    <div class="p-modal-head">
      <h3>Edit Jasa Service</h3>
      <button type="button" class="p-modal-close" data-modal-close>&times;</button>
    </div>
    <form method="post" action="<?= e(url('/admin/daftar-service/edit')) ?>">
      <?= csrf_field() ?>
      <input type="hidden" name="id" id="edit_svc_id">
      <div class="p-modal-body">
        <div class="u-form-group"><label class="u-form-label">Nama Jasa / Keterangan</label><input type="text" name="keterangan" id="edit_svc_ket" class="u-form-control" required></div>
        <div class="u-form-group">
          <label class="u-form-label">Icon Layanan (Remix Icon)</label>
          <div class="p-icon-input-row">
            <span class="p-icon-preview"><i id="edit_svc_icon_preview" class="ri-tools-line"></i></span>
            <input type="text" name="icon" id="edit_svc_icon" class="u-form-control" value="ri-tools-line" placeholder="Contoh: ri-windows-line" required>
          </div>
          <div class="p-icon-picker" id="edit_svc_icon_picker" data-icon-target="edit_svc_icon" data-preview-target="edit_svc_icon_preview">
            <?php foreach ($iconPresets as $iconClass => $iconLabel): ?>
              <button type="button" class="p-icon-option" data-icon-val="<?= e($iconClass) ?>" title="<?= e($iconLabel) ?> (<?= e($iconClass) ?>)">
                <i class="<?= e($iconClass) ?>"></i>
              </button>
            <?php endforeach; ?>
          </div>
          <span class="u-form-hint">Pilih dari daftar icon di atas atau ketik nama class Remix Icon lain (referensi: remixicon.com).</span>
        </div>
        <div class="u-form-group"><label class="u-form-label">Deskripsi Layanan</label><textarea name="deskripsi" id="edit_svc_desc" class="u-form-control" rows="3" required></textarea></div>
        <div class="u-form-grid">
          <div class="u-form-group"><label class="u-form-label">Estimasi Pengerjaan</label><input type="text" name="estimasi_pengerjaan" id="edit_svc_est" class="u-form-control" required></div>
          <div class="u-form-group"><label class="u-form-label">Harga Jasa (Rp)</label><input type="number" name="harga_jasa" id="edit_svc_harga" class="u-form-control" min="0" required></div>
        </div>
      </div>
      <div class="p-modal-foot">
        <button type="button" class="u-btn u-btn-outline" data-modal-close>Batal</button>
        <button type="submit" class="u-btn u-btn-primary">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>

<script>
(function() {
  function syncIconPicker(inputId, previewId, pickerEl, val) {
    var clean = (val || 'ri-tools-line').trim();
    var inp = document.getElementById(inputId);
    var prev = document.getElementById(previewId);
    if (inp && inp.value !== clean) inp.value = clean;
    if (prev) prev.className = /^ri-[a-z0-9-]+$/i.test(clean) ? clean : 'ri-tools-line';
    if (pickerEl) {
      pickerEl.querySelectorAll('.p-icon-option').forEach(function(opt) {
        opt.classList.toggle('is-selected', opt.getAttribute('data-icon-val') === clean);
      });
    }
  }

  document.querySelectorAll('.p-icon-picker').forEach(function(picker) {
    var targetId = picker.getAttribute('data-icon-target');
    var previewId = picker.getAttribute('data-preview-target');
    var input = document.getElementById(targetId);

    picker.addEventListener('click', function(e) {
      var btn = e.target.closest('.p-icon-option');
      if (!btn) return;
      syncIconPicker(targetId, previewId, picker, btn.getAttribute('data-icon-val'));
    });

    if (input) {
      input.addEventListener('input', function() {
        syncIconPicker(targetId, previewId, picker, input.value);
      });
    }
  });

  document.addEventListener('click', function(e) {
    var btn = e.target.closest('.btn-edit-service');
    if (!btn) return;
    document.getElementById('edit_svc_id').value = btn.getAttribute('data-id') || '';
    document.getElementById('edit_svc_ket').value = btn.getAttribute('data-keterangan') || '';
    document.getElementById('edit_svc_desc').value = btn.getAttribute('data-deskripsi') || '';
    document.getElementById('edit_svc_est').value = btn.getAttribute('data-estimasi') || '';
    document.getElementById('edit_svc_harga').value = btn.getAttribute('data-harga') || '';
    syncIconPicker(
      'edit_svc_icon',
      'edit_svc_icon_preview',
      document.getElementById('edit_svc_icon_picker'),
      btn.getAttribute('data-icon') || 'ri-tools-line'
    );
  });
})();
</script>
