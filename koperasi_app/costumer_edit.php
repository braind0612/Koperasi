<?php
include "koneksi.php";
include "header.php";
include "sidebar.php";

$id = intval($_GET['id']);
$result = mysqli_query($conn, "SELECT * FROM customer WHERE id_customer='$id'");
$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $nama    = mysqli_real_escape_string($conn, $_POST['nama']);
    $alamat  = mysqli_real_escape_string($conn, $_POST['alamat']);
    $telepon = mysqli_real_escape_string($conn, $_POST['telepon']);

    $sql = "UPDATE customer SET nama='$nama', alamat='$alamat', telepon='$telepon' WHERE id_customer='$id'";
    if (mysqli_query($conn, $sql)) {
        header("Location: customer.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<div class="content-wrapper p-4">
  <h3><i class="fa fa-edit"></i> Edit Customer</h3>
  <form method="post">
    <div class="form-group">
      <label>Nama</label>
      <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($row['nama']); ?>" required>
    </div>
    <div class="form-group">
      <label>Alamat</label>
      <input type="text" name="alamat" class="form-control" value="<?= htmlspecialchars($row['alamat']); ?>">
    </div>
    <div class="form-group">
      <label>Telepon</label>
      <input type="text" name="telepon" class="form-control" value="<?= htmlspecialchars($row['telepon']); ?>">
    </div>
    <button type="submit" name="update" class="btn btn-success">Update</button>
    <a href="customer.php" class="btn btn-secondary">Batal</a>
  </form>
</div>

<?php include "footer.php"; ?>
