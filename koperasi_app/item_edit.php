<?php
include "koneksi.php";

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama_item'];
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];

    $sql = "INSERT INTO item (nama_item, harga, stok) VALUES ('$nama','$harga','$stok')";
    if (mysqli_query($conn, $sql)) {
        header("Location: item.php");
        exit;
    } else {
        echo "Error SQL: " . mysqli_error($conn);
    }
}

include "header.php";
include "sidebar.php";
?>

<div class="content-wrapper p-4">
  <h3><i class="fa fa-plus"></i> Tambah Item</h3>
  <form method="post">
    <div class="form-group">
      <label>Nama Item</label>
      <input type="text" name="nama_item" class="form-control" required>
    </div>
    <div class="form-group">
      <label>Harga</label>
      <input type="number" name="harga" class="form-control" required>
    </div>
    <div class="form-group">
      <label>Stok</label>
      <input type="number" name="stok" class="form-control" required>
    </div>
    <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
    <a href="item.php" class="btn btn-secondary">Batal</a>
  </form>
</div>

<?php include "footer.php"; ?>
