<?php
include "koneksi.php";

if (isset($_POST['simpan'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']);
    $nama = $_POST['nama_petugas'];
    $level = $_POST['level'];

    $sql = "INSERT INTO petugas (username, password, nama_petugas, level) 
            VALUES ('$username','$password','$nama','$level')";
    if (mysqli_query($conn, $sql)) {
        header("Location: petugas.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

include "header.php";
include "sidebar.php";
?>

<div class="content-wrapper p-4">
  <h3><i class="fa fa-plus"></i> Tambah Petugas</h3>
  <form method="post">
    <div class="form-group">
      <label>Username</label>
      <input type="text" name="username" class="form-control" required>
    </div>
    <div class="form-group">
      <label>Password</label>
      <input type="password" name="password" class="form-control" required>
    </div>
    <div class="form-group">
      <label>Nama Petugas</label>
      <input type="text" name="nama_petugas" class="form-control" required>
    </div>
    <div class="form-group">
      <label>Level</label>
      <select name="level" class="form-control">
        <option value="admin">Admin</option>
        <option value="kasir">Kasir</option>
      </select>
    </div>
    <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
    <a href="petugas.php" class="btn btn-secondary">Batal</a>
  </form>
</div>

<?php include "footer.php"; ?>
