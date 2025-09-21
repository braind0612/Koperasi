<?php
include "koneksi.php";
include "header.php";
include "sidebar.php";

if (isset($_POST['simpan'])) {
    $nama    = mysqli_real_escape_string($conn, $_POST['nama']);
    $alamat  = mysqli_real_escape_string($conn, $_POST['alamat']);
    $telepon = mysqli_real_escape_string($conn, $_POST['telepon']);

    $sql = "INSERT INTO customer (nama, alamat, telepon) VALUES ('$nama','$alamat','$telepon')";
    if (mysqli_query($conn, $sql)) {
        header("Location: customer.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<div class="content-wrapper p-4">
  <h3><i class="fa fa-plus"></i> Tambah Customer</h3>
  <form method="post">
    <div class="form-group">
      <label>Nama</label>
      <input type="text" name="nama" class="form-control" required>
    </div>
    <div class="form-group">
      <label>Alamat</label>
      <input type="text" name="alamat" class="form-control">
    </div>
    <div class="form-group">
      <label>Telepon</label>
      <input type="text" name="telepon" class="form-control">
    </div>
    <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
    <a href="customer.php" class="btn btn-secondary">Batal</a>
  </form>
</div>

<?php include "footer.php"; ?>
