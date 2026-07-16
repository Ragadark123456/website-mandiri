<div class="container py-5">
  <h3>Kontak Kami</h3>
  <?php if(!empty($_SESSION['flash'])){ echo "<div class='alert alert-info'>".$_SESSION['flash']."</div>"; unset($_SESSION['flash']); } ?>
  <p>Isi formulir berikut untuk menghubungi tim kami.</p>
  <form action="proses/kontak.php" method="post">
    <div class="mb-3"><label>Nama</label><input name="nama" class="form-control" required></div>
    <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" required></div>
    <div class="mb-3"><label>Pesan</label><textarea name="pesan" class="form-control" rows="5" required></textarea></div>
    <button class="btn btn-primary">Kirim</button>
  </form>
</div>