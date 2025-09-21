<?php
include "koneksi.php";
include "header.php";
include "sidebar.php";

$sql = "SELECT * FROM sales ORDER BY id_sales DESC";
$result = mysqli_query($conn, $sql) or die("Query Error: " . mysqli_error($conn));
?>

<div class="content-wrapper p-4">
  <h3><i class="fa fa-users"></i> Data Sales</h3>
  <a href="sales_add.php" class="btn btn-primary mb-3"><i class="fa fa-plus"></i> Tambah Sales</a>
  
  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>No</th>
        <th>Nama Sales</th>
        <th>Telepon</th>
        <th>Alamat</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php 
      $no = 1; 
      while ($row = mysqli_fetch_assoc($result)) { 
      ?>
        <tr>
          <td><?= $no++; ?></td>
          <td><?= $row['nama']; ?></td>
          <td><?= $row['telepon']; ?></td>
          <td><?= $row['alamat']; ?></td>
          <td>
            <a href="sales_edit.php?id=<?= $row['id_sales']; ?>" class="btn btn-warning btn-sm">
              <i class="fa fa-edit"></i>
            </a>
            <a href="sales_hapus.php?id=<?= $row['id_sales']; ?>" 
               onclick="return confirm('Yakin hapus data ini?')" 
               class="btn btn-danger btn-sm">
              <i class="fa fa-trash"></i>
            </a>
          </td>
        </tr>
      <?php 
      } // <--- ini penting: penutup while
      ?>
    </tbody>
  </table>
</div>

<?php include "footer.php"; ?>
