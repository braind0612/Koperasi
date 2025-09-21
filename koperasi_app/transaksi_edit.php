<?php
include "koneksi.php";
include "header.php";
include "sidebar.php";

$id = $_GET['id'];
$q = mysqli_query($conn,"SELECT * FROM transaksi WHERE id_transaksi='$id'");
$data = mysqli_fetch_assoc($q);

if (isset($_POST['update'])) {
    $id_customer = $_POST['id_customer'];
    $id_sales = $_POST['id_sales'];
    $id_item = $_POST['id_item'];
    $jumlah = $_POST['jumlah'];
    $tanggal = $_POST['tanggal'];

    $q_item = mysqli_query($conn, "SELECT harga FROM item WHERE id_item='$id_item'");
    $item = mysqli_fetch_assoc($q_item);
    $total = $item['harga'] * $jumlah;

    $sql = "UPDATE transaksi SET 
                id_customer='$id_customer',
                id_sales='$id_sales',
                id_item='$id_item',
                jumlah='$jumlah',
                total='$total',
                tanggal='$tanggal'
            WHERE id_transaksi='$id'";
    if (mysqli_query($conn, $sql)) {
        header("Location: transaksi.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<div class="content-wrapper p-4">
  <h3><i class="fa fa-edit"></i> Edit Transaksi</h3>
  <form method="post">
    <div class="form-group">
      <label>Tanggal</label>
      <input type="date" name="tanggal" class="form-control" value="<?= $data['tanggal']; ?>" required>
    </div>
    <div class="form-group">
      <label>Customer</label>
      <select name="id_customer" class="form-control" required>
        <?php
        $c = mysqli_query($conn,"SELECT * FROM customer");
        while($row=mysqli_fetch_assoc($c)) {
            $sel = ($row['id_customer']==$data['id_customer']) ? "selected" : "";
            echo "<option value='".$row['id_customer']."' $sel>".$row['nama']."</option>";
        }
        ?>
      </select>
    </div>
    <div class="form-group">
      <label>Sales</label>
      <select name="id_sales" class="form-control" required>
        <?php
        $s = mysqli_query($conn,"SELECT * FROM sales");
        while($row=mysqli_fetch_assoc($s)) {
            $sel = ($row['id_sales']==$data['id_sales']) ? "selected" : "";
            echo "<option value='".$row['id_sales']."' $sel>".$row['nama']."</option>";
        }
        ?>
      </select>
    </div>
    <div class="form-group">
      <label>Item</label>
      <select name="id_item" class="form-control" required>
        <?php
        $i = mysqli_query($conn,"SELECT * FROM item");
        while($row=mysqli_fetch_assoc($i)) {
            $sel = ($row['id_item']==$data['id_item']) ? "selected" : "";
            echo "<option value='".$row['id_item']."' $sel>".$row['nama_item']."</option>";
        }
        ?>
      </select>
    </div>
    <div class="form-group">
      <label>Jumlah</label>
      <input type="number" name="jumlah" class="form-control" value="<?= $data['jumlah']; ?>" required>
    </div>
    <button type="submit" name="update" class="btn btn-success">Update</button>
    <a href="transaksi.php" class="btn btn-secondary">Batal</a>
  </form>
</div>

<?php include "footer.php"; ?>
