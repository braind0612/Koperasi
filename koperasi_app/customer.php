<?php
include "koneksi.php";
include "header.php";
include "sidebar.php";

$result = mysqli_query($conn, "SELECT * FROM customer ORDER BY id_customer DESC");
?>

<div class="content-wrapper p-4">
  <h3><i class="fa fa-users"></i> Data Customer</h3>
  <a href="customer_add.php" class="btn btn-primary mb-3"><i class="fa fa-plus"></i> Tambah Customer</a>
  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Alamat</th>
        <th>Telepon</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php 
      $no=1; 
      while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
          <td><?= $no++; ?></td>
          <td><?= htmlspecialchars($row['nama']); ?></td>
          <td><?= htmlspecialchars($row['alamat']); ?></td>
          <td><?= htmlspecialchars($row['telepon']); ?></td>
          <td>
            <a href="customer_edit.php?id=<?= $row['id_customer']; ?>" class="btn btn-warning btn-sm"><i class="fa fa-edit"></i></a>
            <a href="customer_hapus.php?id=<?= $row['id_customer']; ?>" onclick="return confirm('Yakin hapus customer ini?')" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></a>
          </td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
</div>

<?php include "footer.php"; ?>
