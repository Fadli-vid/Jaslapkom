<div class="u-container">
  <div class="u-page-head">
    <div>
      <div class="u-breadcrumb"><a href="<?= e(url('/admin')) ?>">Dashboard</a> / <a href="<?= e(url('/admin/tampilan')) ?>">Pengaturan</a> / Daftar Sparepart</div>
      <h1 class="u-page-title">Daftar Hardware / Sparepart</h1>
      <p class="u-page-subtitle">Kelola foto produk, deskripsi, estimasi, harga, serta urutan tampil di katalog pelanggan.</p>
    </div>
    <div class="u-section-actions">
      <a class="u-btn u-btn-outline" href="<?= e(url('/admin/tampilan')) ?>">&larr; Kembali</a>
      <button type="button" class="u-btn u-btn-primary" data-modal-open="modalTambahDaftar">+ Tambah Sparepart</button>
    </div>
  </div>

  <?php require BASE_PATH . '/views/partials/user_flash.php'; ?>

  <div class="u-panel" style="margin-bottom:44px;">
    <div class="p-toolbar">
      <h2 class="u-panel-title" style="font-size:22px;">Katalog Sparepart (<?= count($items) ?> item)</h2>
      <div style="display:flex; gap:12px; flex-wrap:wrap; align-items:center;">
        <div class="p-search-box" style="min-width:220px;">
          <input type="search" class="p-search-input" placeholder="Cari sparepart..." data-table-search="tblDaftar">
        </div>
      </div>
    </div>

    <div class="p-table-wrap">
      <table id="tblDaftar" class="p-table">
        <thead>
          <tr>
            <th style="width:60px;">Urut</th>
            <th style="width:80px;">Foto</th>
            <th>Nama Sparepart</th>
            <th>Deskripsi</th>
            <th>Estimasi</th>
            <th>Harga</th>
            <th style="width:150px;">Pilihan</th>
          </tr>
        </thead>
        <tbody data-reorder-url="<?= e(url('/admin/daftar/urut')) ?>" data-csrf="<?= e(csrf_token()) ?>">
          <?php $fallbackPartUrl = asset('gambar/ui/sparepart_default.png'); ?>
          <?php foreach ($items as $row): ?>
            <?php
              $rawImg = (string) ($row->gambar ?? '');
              $imgUrl = media_url($rawImg, 'gambar/ui', 'gambar/ui/sparepart_default.png');
            ?>
            <tr draggable="true" data-reorder-id="<?= (int) $row->id ?>">
              <td>
                <span class="p-drag-handle" title="Seret untuk mengubah urutan">⋮⋮</span>
              </td>
              <td><img src="<?= e($imgUrl) ?>" alt="<?= e($row->nama) ?>" class="p-thumb-sm" loading="lazy" onerror="this.onerror=null;this.src='<?= e($fallbackPartUrl) ?>';"></td>
              <td><b><?= e($row->nama) ?></b></td>
              <td style="max-width:320px;"><?= e($row->deskripsi ?? '-') ?></td>
              <td><?= e($row->estimasi_pengerjaan ?? '-') ?></td>
              <td style="white-space:nowrap;"><b>Rp<?= number_format((int) $row->harga, 0, ',', '.') ?></b></td>
              <td>
                <div class="p-actions">
                  <button type="button" class="p-btn-sm p-btn-primary btn-edit-daftar"
                    data-modal-open="modalEditDaftar"
                    data-id="<?= (int) $row->id ?>"
                    data-nama="<?= e($row->nama) ?>"
                    data-deskripsi="<?= e($row->deskripsi ?? '') ?>"
                    data-estimasi="<?= e($row->estimasi_pengerjaan ?? '') ?>"
                    data-harga="<?= (int) $row->harga ?>"
                    data-gambar="<?= e($rawImg) ?>"
                    data-gambar-url="<?= e($imgUrl) ?>">Edit</button>
                  <form method="post" action="<?= e(url('/admin/daftar/hapus')) ?>" style="display:inline;" onsubmit="return confirm('Yakin hapus sparepart ini?')">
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

<!-- Modal Tambah Sparepart -->
<div id="modalTambahDaftar" class="p-modal-backdrop" role="dialog" aria-modal="true">
  <div class="p-modal">
    <div class="p-modal-head">
      <h3>Tambah Sparepart</h3>
      <button type="button" class="p-modal-close" data-modal-close>&times;</button>
    </div>
    <form method="post" action="<?= e(url('/admin/daftar/tambah')) ?>" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <input type="hidden" name="gambar_mode" id="add_daf_mode" value="file">
      <div class="p-modal-body">
        <div class="u-form-group"><label class="u-form-label">Nama Sparepart</label><input type="text" name="nama" class="u-form-control" required></div>
        <div class="u-form-group"><label class="u-form-label">Deskripsi Produk</label><textarea name="deskripsi" class="u-form-control" rows="3" placeholder="Spesifikasi singkat dan garansi sparepart..." required></textarea></div>
        <div class="u-form-grid">
          <div class="u-form-group"><label class="u-form-label">Estimasi Pengerjaan</label><input type="text" name="estimasi_pengerjaan" class="u-form-control" value="1–2 hari kerja" required></div>
          <div class="u-form-group"><label class="u-form-label">Harga (Rp)</label><input type="number" name="harga" class="u-form-control" min="0" required></div>
        </div>
        <div class="u-form-group">
          <label class="u-form-label">Sumber Foto Produk (Opsional)</label>
          <div class="p-media-tabs" data-media-switch="add_daf">
            <button type="button" class="p-media-tab is-active" data-mode="file"><i class="ri-upload-2-line"></i> Upload File Lokal</button>
            <button type="button" class="p-media-tab" data-mode="url"><i class="ri-link"></i> Link Gambar (URL)</button>
          </div>
          <div id="add_daf_file_pane">
            <input type="file" name="gambar" id="add_daf_file" class="u-form-control" accept=".jpg,.jpeg,.png,.webp">
            <span class="u-form-hint">JPG/PNG/WEBP, maks 5 MB. Kosongkan untuk memakai foto default.</span>
          </div>
          <div id="add_daf_url_pane" style="display:none;">
            <input type="url" name="gambar_url" id="add_daf_url" class="u-form-control" placeholder="https://contoh.com/foto-produk.jpg">
            <span class="u-form-hint">Tempelkan link langsung gambar (diawali <code>https://</code> atau <code>http://</code>).</span>
          </div>
          <div id="add_daf_preview_wrap" class="p-thumb-preview-wrap" style="display:none;">
            <img id="add_daf_preview" src="" alt="Pratinjau Produk" class="p-thumb-preview">
            <span class="u-form-hint">Pratinjau foto produk</span>
          </div>
        </div>
      </div>
      <div class="p-modal-foot">
        <button type="button" class="u-btn u-btn-outline" data-modal-close>Batal</button>
        <button type="submit" class="u-btn u-btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Edit Sparepart -->
<div id="modalEditDaftar" class="p-modal-backdrop" role="dialog" aria-modal="true">
  <div class="p-modal">
    <div class="p-modal-head">
      <h3>Edit Sparepart</h3>
      <button type="button" class="p-modal-close" data-modal-close>&times;</button>
    </div>
    <form method="post" action="<?= e(url('/admin/daftar/edit')) ?>" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <input type="hidden" name="id" id="edit_daf_id">
      <input type="hidden" name="gambar_mode" id="edit_daf_mode" value="file">
      <div class="p-modal-body">
        <div class="u-form-group"><label class="u-form-label">Nama Sparepart</label><input type="text" name="nama" id="edit_daf_nama" class="u-form-control" required></div>
        <div class="u-form-group"><label class="u-form-label">Deskripsi Produk</label><textarea name="deskripsi" id="edit_daf_desc" class="u-form-control" rows="3" required></textarea></div>
        <div class="u-form-grid">
          <div class="u-form-group"><label class="u-form-label">Estimasi Pengerjaan</label><input type="text" name="estimasi_pengerjaan" id="edit_daf_est" class="u-form-control" required></div>
          <div class="u-form-group"><label class="u-form-label">Harga (Rp)</label><input type="number" name="harga" id="edit_daf_harga" class="u-form-control" min="0" required></div>
        </div>
        <div class="u-form-group">
          <label class="u-form-label">Ganti Foto Produk (Opsional)</label>
          <div class="p-media-tabs" data-media-switch="edit_daf">
            <button type="button" class="p-media-tab is-active" data-mode="file"><i class="ri-upload-2-line"></i> Upload File Lokal</button>
            <button type="button" class="p-media-tab" data-mode="url"><i class="ri-link"></i> Link Gambar (URL)</button>
          </div>
          <div id="edit_daf_file_pane">
            <input type="file" name="gambar" id="edit_daf_file" class="u-form-control" accept=".jpg,.jpeg,.png,.webp">
            <span class="u-form-hint">Biarkan kosong jika tidak ingin mengganti foto saat ini.</span>
          </div>
          <div id="edit_daf_url_pane" style="display:none;">
            <input type="url" name="gambar_url" id="edit_daf_url" class="u-form-control" placeholder="https://contoh.com/foto-produk.jpg">
            <span class="u-form-hint">Tempelkan URL baru atau kosongkan untuk mempertahankan foto saat ini.</span>
          </div>
          <div id="edit_daf_preview_wrap" class="p-thumb-preview-wrap" style="display:none;">
            <img id="edit_daf_preview" src="" alt="Pratinjau Produk" class="p-thumb-preview">
            <span class="u-form-hint">Pratinjau foto produk</span>
          </div>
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
  function setMediaMode(prefix, mode) {
    var modeInput = document.getElementById(prefix + '_mode');
    var filePane = document.getElementById(prefix + '_file_pane');
    var urlPane = document.getElementById(prefix + '_url_pane');
    var tabs = document.querySelectorAll('[data-media-switch="' + prefix + '"] .p-media-tab');
    if (modeInput) modeInput.value = mode;
    if (filePane) filePane.style.display = mode === 'file' ? 'block' : 'none';
    if (urlPane) urlPane.style.display = mode === 'url' ? 'block' : 'none';
    tabs.forEach(function(t) {
      t.classList.toggle('is-active', t.getAttribute('data-mode') === mode);
    });
  }

  function bindPreview(prefix) {
    var fileEl = document.getElementById(prefix + '_file');
    var urlEl = document.getElementById(prefix + '_url');
    var wrap = document.getElementById(prefix + '_preview_wrap');
    var img = document.getElementById(prefix + '_preview');
    if (!wrap || !img) return;

    if (fileEl) {
      fileEl.addEventListener('change', function() {
        var f = fileEl.files && fileEl.files[0];
        if (!f) return;
        var reader = new FileReader();
        reader.onload = function(ev) {
          img.src = ev.target.result;
          wrap.style.display = 'flex';
        };
        reader.readAsDataURL(f);
      });
    }
    if (urlEl) {
      urlEl.addEventListener('input', function() {
        var val = urlEl.value.trim();
        if (/^https?:\/\//i.test(val)) {
          img.src = val;
          wrap.style.display = 'flex';
        }
      });
    }
  }

  ['add_daf', 'edit_daf'].forEach(function(prefix) {
    var container = document.querySelector('[data-media-switch="' + prefix + '"]');
    if (container) {
      container.addEventListener('click', function(e) {
        var tab = e.target.closest('.p-media-tab');
        if (!tab) return;
        setMediaMode(prefix, tab.getAttribute('data-mode') || 'file');
      });
    }
    bindPreview(prefix);
  });

  document.addEventListener('click', function(e) {
    var btn = e.target.closest('.btn-edit-daftar');
    if (!btn) return;
    document.getElementById('edit_daf_id').value = btn.getAttribute('data-id') || '';
    document.getElementById('edit_daf_nama').value = btn.getAttribute('data-nama') || '';
    document.getElementById('edit_daf_desc').value = btn.getAttribute('data-deskripsi') || '';
    document.getElementById('edit_daf_est').value = btn.getAttribute('data-estimasi') || '';
    document.getElementById('edit_daf_harga').value = btn.getAttribute('data-harga') || '';

    var rawImg = btn.getAttribute('data-gambar') || '';
    var imgUrl = btn.getAttribute('data-gambar-url') || '';
    var isUrl = /^https?:\/\//i.test(rawImg);
    document.getElementById('edit_daf_url').value = isUrl ? rawImg : '';
    document.getElementById('edit_daf_file').value = '';
    setMediaMode('edit_daf', isUrl ? 'url' : 'file');

    var wrap = document.getElementById('edit_daf_preview_wrap');
    var prev = document.getElementById('edit_daf_preview');
    if (imgUrl && wrap && prev) {
      prev.src = imgUrl;
      wrap.style.display = 'flex';
    }
  });
})();
</script>
