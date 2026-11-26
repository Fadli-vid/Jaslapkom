<div class="u-container">
  <div class="u-page-head">
    <div>
      <div class="u-breadcrumb"><a href="<?= e(url('/transaksi')) ?>">Transaksi Aktif</a> / Data Pelanggan</div>
      <h1 class="u-page-title">Data Pelanggan</h1>
      <p class="u-page-subtitle">Kelola akun pelanggan terdaftar dan pantau riwayat servis masing-masing pelanggan.</p>
    </div>
    <div class="u-section-actions">
      <a class="u-btn u-btn-outline" href="<?= e(url('/transaksi')) ?>">&larr; Data Transaksi</a>
      <button type="button" class="u-btn u-btn-primary" data-modal-open="modalTambahPelanggan">+ Tambah Pelanggan</button>
    </div>
  </div>

  <?php require BASE_PATH . '/views/partials/user_flash.php'; ?>

  <div class="u-panel" style="margin-bottom:44px;">
    <div class="p-toolbar">
      <h2 class="u-panel-title" style="font-size:22px;">Daftar Pelanggan (<?= count($pelangganList) ?> akun)</h2>
      <div class="p-search-box">
        <input type="search" class="p-search-input" placeholder="Cari ID, nama, alamat, atau HP..." data-table-search="tblPelanggan">
      </div>
    </div>

    <div class="p-table-wrap">
      <table id="tblPelanggan" class="p-table">
        <thead>
          <tr>
            <th>No.</th>
            <th>ID Pelanggan</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>No. HP</th>
            <th style="width:230px;">Pilihan</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($pelangganList as $i => $row): ?>
            <tr>
              <td><?= $i + 1 ?></td>
              <td><b><?= e($row->id_pelanggan) ?></b></td>
              <td><?= e($row->nama) ?></td>
              <td><?= e($row->alamat) ?></td>
              <td><?= e($row->no_hp) ?></td>
              <td>
                <div class="p-actions">
                  <a class="p-btn-sm p-btn-dark" href="<?= e(url('/transaksi/riwayat?id_pelanggan=' . urlencode((string) $row->id_pelanggan))) ?>">Riwayat</a>
                  <button type="button" class="p-btn-sm p-btn-primary btn-edit-pelanggan"
                    data-modal-open="modalEditPelanggan"
                    data-id="<?= e($row->id_pelanggan) ?>"
                    data-nama="<?= e($row->nama) ?>"
                    data-alamat="<?= e($row->alamat) ?>"
                    data-no_hp="<?= e($row->no_hp) ?>">Edit</button>
                  <form method="post" action="<?= e(url('/transaksi/pelanggan/hapus')) ?>" style="display:inline;" onsubmit="return confirm('Yakin hapus pelanggan ini beserta riwayatnya?')">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id_pelanggan" value="<?= e($row->id_pelanggan) ?>">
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

<!-- Modal Tambah Pelanggan -->
<div id="modalTambahPelanggan" class="p-modal-backdrop" role="dialog" aria-modal="true">
  <div class="p-modal">
    <div class="p-modal-head">
      <h3>Tambah Pelanggan</h3>
      <button type="button" class="p-modal-close" data-modal-close>&times;</button>
    </div>
    <form method="post" action="<?= e(url('/transaksi/pelanggan/tambah')) ?>">
      <?= csrf_field() ?>
      <div class="p-modal-body">
        <div class="u-form-group"><label class="u-form-label">ID Pelanggan / Username</label><input type="text" name="id_pelanggan" class="u-form-control" required></div>
        <div class="u-form-group"><label class="u-form-label">Nama Lengkap</label><input type="text" name="nama" class="u-form-control" required></div>
        <div class="u-form-group"><label class="u-form-label">Alamat</label><input type="text" name="alamat" class="u-form-control" required></div>
        <div class="u-form-group"><label class="u-form-label">No. HP</label><input type="text" name="no_hp" class="u-form-control" required></div>
        <div class="u-form-group"><label class="u-form-label">Password</label><input type="password" name="password" class="u-form-control" required></div>
      </div>
      <div class="p-modal-foot">
        <button type="button" class="u-btn u-btn-outline" data-modal-close>Batal</button>
        <button type="submit" class="u-btn u-btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Edit Pelanggan -->
<div id="modalEditPelanggan" class="p-modal-backdrop" role="dialog" aria-modal="true">
  <div class="p-modal">
    <div class="p-modal-head">
      <h3>Edit Pelanggan</h3>
      <button type="button" class="p-modal-close" data-modal-close>&times;</button>
    </div>
    <form method="post" action="<?= e(url('/transaksi/pelanggan/edit')) ?>">
      <?= csrf_field() ?>
      <input type="hidden" name="id_pelanggan" id="edit_pel_id">
      <div class="p-modal-body">
        <div class="u-form-group"><label class="u-form-label">Nama</label><input type="text" name="nama" id="edit_pel_nama" class="u-form-control" required></div>
        <div class="u-form-group"><label class="u-form-label">Alamat</label><input type="text" name="alamat" id="edit_pel_alamat" class="u-form-control" required></div>
        <div class="u-form-group"><label class="u-form-label">No. HP</label><input type="text" name="no_hp" id="edit_pel_hp" class="u-form-control" required></div>
        <div class="u-form-group">
          <label class="u-form-label">Password Baru</label>
          <input type="password" name="password" class="u-form-control" placeholder="Masukkan password baru">
          <span class="u-form-hint">Kosongkan jika tidak ingin mengubah password.</span>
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
document.addEventListener('click', function(e) {
  var btn = e.target.closest('.btn-edit-pelanggan');
  if (!btn) return;
  document.getElementById('edit_pel_id').value = btn.getAttribute('data-id') || '';
  document.getElementById('edit_pel_nama').value = btn.getAttribute('data-nama') || '';
  document.getElementById('edit_pel_alamat').value = btn.getAttribute('data-alamat') || '';
  document.getElementById('edit_pel_hp').value = btn.getAttribute('data-no_hp') || '';
});
</script>
