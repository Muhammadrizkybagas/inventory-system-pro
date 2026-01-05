<?php 

session_start();

if (!isset($_SESSION['Uid'])) {
  header("Location: login.php");
  exit();
}

?>
<div class="panel panel-default">
  <div class="panel-heading"><h1>Dahsboard</h1></div>
  <div class="panel-body">
    Selamat Datang Kembali <b><?php echo $_SESSION['Nama']; ?></b>.
  </div>
</div>