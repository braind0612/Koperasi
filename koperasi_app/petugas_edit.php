<?php
include "koneksi.php";

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM petugas WHERE id_petugas='$id'"));

if (isset($_POST['update'])) {
    $username = $_POST['username'];
    $nama = $_POST['nama_petugas'];
    $level = $_POST['level'];

    if (!empty($_POST['password'])) {
        $password = md5($_POST['password']);
        $sql = "UPDATE petugas SET username='$username', password='$password', nama_petugas='$nama', level='$level' WHERE id_petugas='$id'";
    } else {
        $sql = "UPDATE petugas SET username='$username', nama_petugas='$nama', level='$level' WHERE id_petugas='$id'";
    }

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
  <h3><i class="fa fa-edit"></i> Edit Petugas</h3>
  <form method="post">
    <div class="form-group">
      <label>Username</label>
      <input type="text" name="username" class="form-control" value="<?= $data['username']; ?>" required>
    </div>
    <div class="form-group">
      <label>Password (kosongkan jika tidak diubah)</label>
      <input type="password" name="password" class="form-control">
    </div>
    <div class="form-group">
      <label>Nama Petugas</label>
      <input type="text" name="nama_petugas" class="form-control" value="<?= $data['nama_petugas']; ?>" required>
    </div>
    <div class="form-group">
      <label>Level</label>
      <select name="level" class="form-control">
        <option value="admin" <?= ($data['level']=='admin'?'selected':''); ?>>Admin</option>
        <option value="kasir" <?= ($data['level']=='kasir'?'selected':''); ?>>Kasir</option>
      </select>
    </div>
    <button type="submit" name="update" class="btn btn-success">Update</button>
    <a href="petugas.php" class="btn btn-secondary">Batal</a>
  </form>
</div>

<?php include "footer.php"; ?>
