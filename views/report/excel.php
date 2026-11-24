<table border="1">
  <tr>
    <th>No.</th>
    <th>No Invoice</th>
    <th>Tanggal Masuk</th>
    <th>Tanggal Keluar</th>
    <th>Nama Pemilik</th>
    <th>No HP</th>
    <th>Keluhan</th>
    <th>Status</th>
    <th>Biaya</th>
  </tr>
  <?php foreach ($items as $i => $row): ?>
    <tr>
      <td><?= $i + 1 ?></td>
      <td><?= e($row->invoice) ?></td>
      <td><?= e($row->tanggal_masuk) ?></td>
      <td><?= ($row->tanggal_selesai && $row->tanggal_selesai !== '0000-00-00') ? e($row->tanggal_selesai) : '-' ?></td>
      <td><?= e($row->nama_pemilik) ?></td>
      <td><?= e($row->no_hp) ?></td>
      <td><?= e($row->keluhan) ?></td>
      <td><?= e($row->status) ?></td>
      <td><?= (int) $row->biaya ?></td>
    </tr>
  <?php endforeach; ?>
</table>
