<div class="u-container">
  <div class="u-page-head">
    <div>
      <div class="u-breadcrumb"><a href="<?= e(url('/admin')) ?>">Dashboard</a> / <a href="<?= e(url('/admin/tampilan')) ?>">Pengaturan</a> / Gambar Carousel</div>
      <h1 class="u-page-title">Gambar Carousel Beranda</h1>
      <p class="u-page-subtitle">Standar rasio banner: <b>11:3</b> (contoh 1386 &times; 380 px) dengan auto-fit cover. Atur urutan tampil slide di sini.</p>
    </div>
    <div class="u-section-actions">
      <a class="u-btn u-btn-outline" href="<?= e(url('/admin/tampilan')) ?>">&larr; Kembali</a>
      <button type="button" class="u-btn u-btn-primary" data-modal-open="modalTambahGambar">+ Tambah Gambar</button>
    </div>
  </div>

  <?php require BASE_PATH . '/views/partials/user_flash.php'; ?>

  <div class="u-panel" style="margin-bottom:44px;">
    <div class="p-toolbar">
      <h2 class="u-panel-title" style="font-size:22px;">Daftar Banner (<?= count($gambarList) ?> slide)</h2>
      <span style="font-size:13px; color:var(--u-muted);">Seret ikon <strong style="color:var(--u-text);">⋮⋮</strong> untuk menggeser urutan slide</span>
    </div>

    <div id="bannerListContainer" data-reorder-url="<?= e(url('/admin/gambar/urut')) ?>" data-csrf="<?= e(csrf_token()) ?>">
      <?php foreach ($gambarList as $idx => $g): ?>
        <?php
          $isExt = is_external_url((string) $g->nama_gambar);
          $bannerSrc = media_url((string) $g->nama_gambar, 'gambar/halaman_utama');
        ?>
        <div class="p-banner-card" draggable="true" data-reorder-id="<?= (int) $g->id ?>">
          <div class="p-banner-card-head">
            <div style="display:flex; align-items:center; gap:10px; min-width:0; flex:1;">
              <span class="p-drag-handle" title="Seret untuk mengubah urutan">⋮⋮</span>
              <span class="p-badge p-badge-dikerjakan" data-slide-badge>Slide #<?= $idx + 1 ?></span>
              <span class="p-badge <?= $isExt ? 'p-badge-siap' : 'p-badge-diterima' ?>"><?= $isExt ? 'Link URL' : 'File Lokal' ?></span>
              <b style="overflow:hidden; text-overflow:ellipsis; white-space:nowrap;" title="<?= e($g->nama_gambar) ?>"><?= e($g->nama_gambar) ?></b>
            </div>
            <div class="p-actions">
              <form method="post" action="<?= e(url('/admin/gambar/hapus')) ?>" style="display:inline;" onsubmit="return confirm('Yakin hapus gambar ini?')">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int) $g->id ?>">
                <button type="submit" class="p-btn-sm p-btn-danger">Hapus</button>
              </form>
            </div>
          </div>
          <div class="p-banner-ratio" style="aspect-ratio:11/3;">
            <img src="<?= e($bannerSrc) ?>" alt="Banner">
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <?php if (empty($gambarList)): ?>
      <div class="u-info-tile" style="text-align:center;">Belum ada gambar banner carousel.</div>
    <?php endif; ?>
  </div>
</div>

<!-- Modal Tambah Gambar Carousel -->
<div id="modalTambahGambar" class="p-modal-backdrop" role="dialog" aria-modal="true">
  <div class="p-modal p-modal--lg">
    <div class="p-modal-head">
      <h3>Tambah Gambar Carousel (Pratinjau 11:3)</h3>
      <button type="button" class="p-modal-close" data-modal-close>&times;</button>
    </div>
    <form method="post" action="<?= e(url('/admin/gambar/tambah')) ?>" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <input type="hidden" name="gambar_mode" id="banner_mode" value="file">
      <div class="p-modal-body">
        <div class="u-form-group">
          <label class="u-form-label">Sumber Gambar Banner</label>
          <div class="p-media-tabs" data-media-switch="banner">
            <button type="button" class="p-media-tab is-active" data-mode="file"><i class="ri-upload-2-line"></i> Upload File Lokal</button>
            <button type="button" class="p-media-tab" data-mode="url"><i class="ri-link"></i> Link Gambar (URL)</button>
          </div>
          <div id="banner_file_pane">
            <input type="file" name="nama_gambar" id="inputBannerFile" class="u-form-control" accept=".jpg,.jpeg,.png,.webp" required>
            <span class="u-form-hint">JPG/PNG/WEBP, maks 5 MB. Standar rasio banner: <b>11:3</b> (mis. 1386 &times; 380 px), auto-fit <code>object-fit: cover</code>.</span>
          </div>
          <div id="banner_url_pane" style="display:none;">
            <input type="url" name="gambar_url" id="inputBannerUrl" class="u-form-control" placeholder="https://contoh.com/banner-promo.jpg">
            <span class="u-form-hint">Tempelkan link langsung gambar banner (diawali <code>https://</code> atau <code>http://</code>). Akan di-auto-fit ke rasio <b>11:3</b>.</span>
          </div>
        </div>
        <div id="bannerPreviewWrap" style="display:none; margin-top:14px;">
          <label class="u-form-label">Pratinjau Tampilan di Beranda (Rasio 11:3 &bull; Auto-Fit)</label>
          <div class="p-banner-ratio" style="aspect-ratio:11/3;">
            <img id="bannerPreviewImg" src="" alt="Pratinjau Banner">
          </div>
          <span id="bannerRatioNote" class="u-form-hint" style="display:block; margin-top:8px;"></span>
        </div>
      </div>
      <div class="p-modal-foot">
        <button type="button" class="u-btn u-btn-outline" data-modal-close>Batal</button>
        <button type="submit" class="u-btn u-btn-primary">Simpan Banner</button>
      </div>
    </form>
  </div>
</div>

<script>
(function() {
  var modeInput = document.getElementById('banner_mode');
  var filePane = document.getElementById('banner_file_pane');
  var urlPane = document.getElementById('banner_url_pane');
  var inputFile = document.getElementById('inputBannerFile');
  var inputUrl = document.getElementById('inputBannerUrl');
  var wrap = document.getElementById('bannerPreviewWrap');
  var imgEl = document.getElementById('bannerPreviewImg');
  var note = document.getElementById('bannerRatioNote');
  var switcher = document.querySelector('[data-media-switch="banner"]');
  if (!inputFile || !wrap || !imgEl || !note) return;

  function evaluateRatio() {
    var w = imgEl.naturalWidth, h = imgEl.naturalHeight;
    if (!w || !h) return;
    var ratio = w / h, target = 11 / 3;
    var diff = Math.abs(ratio - target) / target;
    if (diff <= 0.25) {
      note.style.color = '#166534';
      note.textContent = 'Dimensi ' + w + '×' + h + ' px — rasio sangat sesuai standar 11:3.';
    } else {
      note.style.color = '#92400E';
      note.textContent = 'Dimensi ' + w + '×' + h + ' px — rasio berbeda dari 11:3, sebagian sisi atas/bawah akan terpotong otomatis (auto-fit cover).';
    }
  }

  imgEl.onload = evaluateRatio;
  imgEl.onerror = function() {
    note.style.color = '#DC2626';
    note.textContent = 'Gagal memuat pratinjau dari URL tersebut. Pastikan link mengarah langsung ke file gambar.';
  };

  if (switcher) {
    switcher.addEventListener('click', function(e) {
      var tab = e.target.closest('.p-media-tab');
      if (!tab) return;
      var mode = tab.getAttribute('data-mode') || 'file';
      modeInput.value = mode;
      filePane.style.display = mode === 'file' ? 'block' : 'none';
      urlPane.style.display = mode === 'url' ? 'block' : 'none';
      inputFile.required = (mode === 'file');
      inputUrl.required = (mode === 'url');
      switcher.querySelectorAll('.p-media-tab').forEach(function(t) {
        t.classList.toggle('is-active', t.getAttribute('data-mode') === mode);
      });
      wrap.style.display = 'none';
      note.textContent = '';
    });
  }

  inputFile.addEventListener('change', function() {
    var file = inputFile.files && inputFile.files[0];
    if (!file) { wrap.style.display = 'none'; return; }
    var reader = new FileReader();
    reader.onload = function(ev) {
      imgEl.src = ev.target.result;
      wrap.style.display = 'block';
    };
    reader.readAsDataURL(file);
  });

  if (inputUrl) {
    inputUrl.addEventListener('input', function() {
      var val = inputUrl.value.trim();
      if (/^https?:\/\//i.test(val)) {
        note.style.color = 'var(--u-muted)';
        note.textContent = 'Memuat pratinjau...';
        imgEl.src = val;
        wrap.style.display = 'block';
      } else {
        wrap.style.display = 'none';
      }
    });
  }
})();
</script>
