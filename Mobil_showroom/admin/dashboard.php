<?php
require __DIR__ . '/../config/config.php';
require_admin();
/** @var PDO $pdo */
$totMobil = $pdo->query("SELECT COUNT(*) FROM mobil")->fetchColumn();
$totUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totInquiry = $pdo->query("SELECT COUNT(*) FROM inquiry")->fetchColumn();
$totTransaksi = $pdo->query("SELECT COUNT(*) FROM transaksi")->fetchColumn();
$recentMobil = $pdo->query("SELECT m.*, b.nama as merek FROM mobil m LEFT JOIN merek b ON m.merek_id=b.id ORDER BY m.id DESC LIMIT 6")->fetchAll(PDO::FETCH_ASSOC);
include __DIR__ . '/../config/header.php';
?>
<div class="container py-5">
  <h3>Admin Dashboard</h3>
  <div class="row g-3">
    <div class="col-md-3"><div class="card p-3">Total Mobil <h4><?=$totMobil?></h4></div></div>
    <div class="col-md-3"><div class="card p-3">Pengguna <h4><?=$totUsers?></h4></div></div>
    <div class="col-md-3"><div class="card p-3">Inquiry <h4><?=$totInquiry?></h4></div></div>
    <div class="col-md-3"><div class="card p-3">Transaksi <h4><?=$totTransaksi?></h4></div></div>
  </div>
  <hr>
  <div class="d-flex gap-2 flex-wrap">
    <a href="<?=BASE_URL?>admin/mobil-list.php" class="btn btn-primary">Kelola Mobil</a>
    <a href="<?=BASE_URL?>admin/transaksi.php" class="btn btn-success">Kelola Transaksi</a>
  </div>
  <hr>
  <h4>Mobil Terbaru</h4>
  <?php if (empty($recentMobil)): ?>
    <p>Tidak ada mobil yang terdaftar.</p>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table table-striped">
        <thead>
          <tr>
            <th>#</th>
            <th>Foto</th>
            <th>Nama</th>
            <th>Merek</th>
            <th>Tahun</th>
            <th>Kilometer</th>
            <th>Harga</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($recentMobil as $mobil): ?>
            <tr>
              <td><?= $mobil['id'] ?></td>
              <td><img src="<?= htmlspecialchars(get_image_url($mobil['gambar'], 'https://via.placeholder.com/80x60')) ?>" width="80" class="img-thumbnail" alt=""></td>
              <td><?= htmlspecialchars($mobil['nama']) ?></td>
              <td><?= htmlspecialchars($mobil['merek']) ?></td>
              <td><?= htmlspecialchars($mobil['tahun']) ?></td>
              <td><?= number_format((int)($mobil['kilometer'] ?? 0), 0, ',', '.') ?> km</td>
              <td>Rp <?= number_format($mobil['harga'],0,',','.') ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/../config/footer.php'; ?>
