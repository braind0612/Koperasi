<?php
include "koneksi.php";

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM sales WHERE id_sales='$id'"));
$customers = mysqli_query($conn, "SELECT * FROM customer");
$items = mysqli_query($conn, "SELECT * FROM item");

if (isset($_POST['update'])) {
    $id_customer = $_POST['id_customer'];
    $id_item = $_POST['id_item'];
    $jumlah = $_POST['jumlah'];

    $item = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM item WHERE id_item='$id_item'"));
    $total = $jumlah * $item['harga'];

    $sql = "UPDATE sales SET id_customer='$id_customer', id_item='$id_item', jumlah='$jumlah', total='$total' WHERE id_sales='$id'";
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
  <h3><i class="fa fa-edit"></i> Edit Sales</h3>
  <form method="post">
    <div class="form-group">
      <label>Customer</label>
      <select name="id_customer" class="form-control" required>
        <?php while ($c = mysqli_fetch_assoc($customers)) { ?>
          <option value="<?= $c['id_customer']; ?>" <?= ($c['id_customer']==$data['id_customer']?'selected':''); ?>>
            <?= $c['nama']; ?>
          </option>
        <?php } ?>
      </select>
    </div>
    <div class="form-group">
      <label>Item</label>
      <select name="id_item" class="form-control" required>
        <?php while ($i = mysqli_fetch_assoc($items)) { ?>
          <option value="<?= $i['id_item']; ?>" <?= ($i['id_item']==$data['id_item']?'selected':''); ?>>
            <?= $i['nama_item']; ?> - Rp <?= number_format($i['harga'],0,',','.'); ?>
          </option>
        <?php } ?>
      </select>
    </div>
    <div class="form-group">
      <label>Jumlah</label>
      <input type="number" name="jumlah" class="form-control" value="<?= $data['jumlah']; ?>" required>
    </div>
    <button type="submit" name="update" class="btn btn-success">Update</button>
    <a href="sales.php" class="btn btn-secondary">Batal</a>
  </form>
</div>

<?php include "footer.php"; ?>
