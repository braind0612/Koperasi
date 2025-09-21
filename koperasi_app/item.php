<?php
include "koneksi.php";
include "header.php";
include "sidebar.php";

$result = mysqli_query($conn, "SELECT * FROM item ORDER BY id_item DESC");
?>

<div class="content-wrapper p-4">
  <h3><i class="fa fa-box"></i> Data Item</h3>
  <a href="item_add.php" class="btn btn-primary mb-3"><i class="fa fa-plus"></i> Tambah Item</a>
  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>No</th>
        <th>Nama Item</th>
        <th>Harga</th>
        <th>Stok</th>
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
          <td><?= $row['nama_item']; ?></td>
          <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
          <td><?= $row['stok']; ?></td>
          <td>
            <a href="item_edit.php?id=<?= $row['id_item']; ?>" class="btn btn-warning btn-sm">
              <i class="fa fa-edit"></i>
            </a>
            <a href="item_hapus.php?id=<?= $row['id_item']; ?>" 
               onclick="return confirm('Yakin hapus data ini?')" 
               class="btn btn-danger btn-sm">
              <i class="fa fa-trash"></i>
            </a>
          </td>
        </tr>
      <?php 
      } // penutup while
      ?>
    </tbody>
  </table>
</div>

<?php include "footer.php"; ?>
