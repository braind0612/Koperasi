<?php
include "koneksi.php";

$customers = mysqli_query($conn, "SELECT * FROM customer");
$items = mysqli_query($conn, "SELECT * FROM item");

if (isset($_POST['simpan'])) {
    $id_customer = $_POST['id_customer'];
    $id_item = $_POST['id_item'];
    $jumlah = $_POST['jumlah'];

    $item = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM item WHERE id_item='$id_item'"));
    $total = $jumlah * $item['harga'];

    $sql = "INSERT INTO sales (id_customer, id_item, jumlah, total) 
            VALUES ('$id_customer','$id_item','$jumlah','$total')";
    if (mysqli_query($conn, $sql)) {
        header("Location: sales.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

include "header.php";
include "sidebar.php";
?>

<div class="content-wrapper p-4">
  <h3><i class="fa fa-plus"></i> Tambah Sales</h3>
  <form method="post">
    <div class="form-group">
      <label>Customer</label>
      <select name="id_customer" class="form-control" required>
        <?php while ($c = mysqli_fetch_assoc($customers)) { ?>
          <option value="<?= $c['id_customer']; ?>"><?= $c['nama']; ?></option>
        <?php } ?>
      </select>
    </div>
    <div class="form-group">
      <label>Item</label>
      <select name="id_item" class="form-control" required>
        <?php while ($i = mysqli_fetch_assoc($items)) { ?>
          <option value="<?= $i['id_item']; ?>"><?= $i['nama_item']; ?> - Rp <?= number_format($i['harga'],0,',','.'); ?></option>
        <?php } ?>
      </select>
    </div>
    <div class="form-group">
      <label>Jumlah</label>
      <input type="number" name="jumlah" class="form-control" required>
    </div>
    <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
    <a href="sales.php" class="btn btn-secondary">Batal</a>
  </form>
</div>

<?php include "footer.php"; ?>
