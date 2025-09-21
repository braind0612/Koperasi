<?php
include "koneksi.php";
include "header.php";
include "sidebar.php";

$sql = "SELECT t.*, 
               c.nama AS customer, 
               s.nama AS sales, 
               i.nama_item 
        FROM transaksi t
        LEFT JOIN customer c ON t.id_customer = c.id_customer
        LEFT JOIN sales s ON t.id_sales = s.id_sales
        LEFT JOIN item i ON t.id_item = i.id_item
        ORDER BY t.id_transaksi DESC";
$result = mysqli_query($conn, $sql) or die("Query Error: " . mysqli_error($conn));
?>

<div class="content-wrapper p-4">
  <h3><i class="fa fa-shopping-cart"></i> Data Transaksi</h3>
  <a href="transaksi_add.php" class="btn btn-primary mb-3"><i class="fa fa-plus"></i> Tambah Transaksi</a>

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>No</th>
        <th>Tanggal</th>
        <th>Customer</th>
        <th>Sales</th>
        <th>Item</th>
        <th>Jumlah</th>
        <th>Total</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php $no=1; while($row = mysqli_fetch_assoc($result)) { ?>
      <tr>
        <td><?= $no++; ?></td>
        <td><?= $row['tanggal']; ?></td>
        <td><?= $row['customer']; ?></td>
        <td><?= $row['sales']; ?></td>
        <td><?= $row['nama_item']; ?></td>
        <td><?= $row['jumlah']; ?></td>
        <td><?= number_format($row['total'],0,',','.'); ?></td>
        <td>
          <a href="transaksi_edit.php?id=<?= $row['id_transaksi']; ?>" class="btn btn-warning btn-sm"><i class="fa fa-edit"></i></a>
          <a href="transaksi_hapus.php?id=<?= $row['id_transaksi']; ?>" onclick="return confirm('Yakin hapus data?')" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></a>
        </td>
      </tr>
      <?php } ?>
    </tbody>
  </table>
</div>

<?php include "footer.php"; ?>
