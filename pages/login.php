<?php if(is_logged()){ if(is_admin()){ header('Location: '.BASE_URL.'admin/dashboard.php'); } else { header('Location: '.BASE_URL.'user/dashboard.php'); } exit; } ?>
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow">
        <div class="card-body">
          <h4>Masuk</h4>
          <?php if(!empty($_SESSION['flash'])){ echo "<div class='alert alert-danger'>".$_SESSION['flash']."</div>"; unset($_SESSION['flash']); } ?>
          <form action="proses/login.php" method="post">
            <div class="mb-3">
              <label>Email</label>
              <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
              <label>Kata sandi</label>
              <input type="password" name="password" class="form-control" required>
            </div>
            <button class="btn btn-primary">Masuk</button>
            <a href="<?=BASE_URL?>?page=daftar" class="btn btn-link">Daftar</a>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>