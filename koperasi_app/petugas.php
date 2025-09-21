<?php
include "koneksi.php";
include "header.php";
include "sidebar.php";

$result = mysqli_query($conn, "SELECT * FROM petugas ORDER BY id_petugas DESC");
?>

<div class="content-wrapper p-4">
  <h3><i class="fa fa-users"></i> Data Petugas</h3>
  <a href="petugas_add.php" class="btn btn-primary mb-3"><i class="fa fa-plus"></i> Tambah Petugas</a>
  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>No</th>
        <th>Username</th>
        <th>Nama</th>
        <th>Level</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php 
      $no=1; 
      while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
          <td><?= $no++; ?></td>
          <td><?= $row['username']; ?></td>
          <td><?= $row['nama_petugas']; ?></td>
          <td><?= ucfirst($row['level']); ?></td>
          <td>
            <a href="petugas_edit.php?id=<?= $row['id_petugas']; ?>" class="btn btn-warning btn-sm"><i class="fa fa-edit"></i></a>
            <a href="petugas_hapus.php?id=<?= $row['id_petugas']; ?>" onclick="return confirm('Hapus data ini?')" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></a>
          </td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
</div>

<?php include "footer.php"; ?>
