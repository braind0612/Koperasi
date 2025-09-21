<?php
include "koneksi.php";
include "header.php";
include "sidebar.php";

if (isset($_POST['simpan'])) {
    $id_customer = $_POST['id_customer'];
    $id_sales = $_POST['id_sales'];
    $id_item = $_POST['id_item'];
    $jumlah = $_POST['jumlah'];
    $tanggal = $_POST['tanggal'];

    // Ambil harga item
    $q_item = mysqli_query($conn, "SELECT harga FROM item WHERE id_item='$id_item'");
    $item = mysqli_fetch_assoc($q_item);
    $total = $item['harga'] * $jumlah;

    $sql = "INSERT INTO transaksi (id_customer,id_sales,id_item,jumlah,total,tanggal) 
            VALUES ('$id_customer','$id_sales','$id_item','$jumlah','$total','$tanggal')";
    if (mysqli_query($conn, $sql)) {
        header("Location: transaksi.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<div class="content-wrapper p-4">
  <h3><i class="fa fa-plus"></i> Tambah Transaksi</h3>
  <form method="post">
    <div class="form-group">
      <label>Tanggal</label>
      <input type="date" name="tanggal" class="form-control" required>
    </div>
    <div class="form-group">
      <label>Customer</label>
      <select name="id_customer" class="form-control" required>
        <option value="">-- Pilih Customer --</option>
        <?php
        $c = mysqli_query($conn,"SELECT * FROM customer");
        while($row=mysqli_fetch_assoc($c)) {
            echo "<option value='".$row['id_customer']."'>".$row['nama']."</option>";
        }
        ?>
      </select>
    </div>
    <div class="form-group">
      <label>Sales</label>
      <select name="id_sales" class="form-control" required>
        <option value="">-- Pilih Sales --</option>
        <?php
        $s = mysqli_query($conn,"SELECT * FROM sales");
        while($row=mysqli_fetch_assoc($s)) {
            echo "<option value='".$row['id_sales']."'>".$row['nama']."</option>";
        }
        ?>
      </select>
    </div>
    <div class="form-group">
      <label>Item</label>
      <select name="id_item" class="form-control" required>
        <option value="">-- Pilih Item --</option>
        <?php
        $i = mysqli_query($conn,"SELECT * FROM item");
        while($row=mysqli_fetch_assoc($i)) {
            echo "<option value='".$row['id_item']."'>".$row['nama_item']."</option>";
        }
        ?>
      </select>
    </div>
    <div class="form-group">
      <label>Jumlah</label>
      <input type="number" name="jumlah" class="form-control" required>
    </div>
    <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
    <a href="transaksi.php" class="btn btn-secondary">Batal</a>
  </form>
</div>

<?php include "footer.php"; ?>
