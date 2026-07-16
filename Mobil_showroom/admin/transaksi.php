<?php
require __DIR__ . '/../config/config.php';
require_admin();
$rows = $pdo->query("SELECT t.*, u.nama AS user_nama, m.nama AS mobil_nama, m.harga AS harga_mobil FROM transaksi t JOIN users u ON u.id=t.user_id JOIN mobil m ON m.id=t.mobil_id ORDER BY t.created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
include __DIR__ . '/../config/header.php';
?>
<div class="container py-5">
    <h3>Daftar Transaksi</h3>
    <?php if(!empty($_SESSION['flash'])){ echo "<div class='alert alert-info'>".$_SESSION['flash'].'</div>'; unset($_SESSION['flash']); } ?>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>User</th>
                <th>Mobil</th>
                <th>Total</th>
                <th>Status</th>
                <th>Waktu</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($rows as $row): ?>
            <tr>
                <td><?=$row['id']?></td>
                <td><?=htmlspecialchars($row['user_nama'])?></td>
                <td><?=htmlspecialchars($row['mobil_nama'])?></td>
                <td>Rp <?=number_format($row['total'],0,',','.')?></td>
                <td><?=htmlspecialchars($row['status'])?></td>
                <td><?=htmlspecialchars($row['created_at'])?></td>
                <td>
                    <form action="<?=BASE_URL?>proses/transaksi-status.php" method="post" class="d-flex gap-2">
                        <input type="hidden" name="transaksi_id" value="<?=$row['id']?>">
                        <select name="status" class="form-select form-select-sm">
                            <option value="pending" <?=($row['status']==='pending'?'selected':'')?>>pending</option>
                            <option value="selesai" <?=($row['status']==='selesai'?'selected':'')?>>selesai</option>
                            <option value="dibatalkan" <?=($row['status']==='dibatalkan'?'selected':'')?>>dibatalkan
                            </option>
                        </select>
                        <button class="btn btn-sm btn-primary">Update</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/../config/footer.php'; ?>