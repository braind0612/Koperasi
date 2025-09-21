<?php
include "koneksi.php";
include "header.php";
include "sidebar.php";

$start = isset($_GET['start']) ? $_GET['start'] : date("Y-m-01");
$end   = isset($_GET['end']) ? $_GET['end'] : date("Y-m-d");

$sql = "SELECT s.*, c.nama AS nama_customer, i.nama_item 
        FROM sales s
        JOIN customer c ON s.id_customer=c.id_customer
        JOIN item i ON s.id_item=i.id_item
        WHERE DATE(s.tanggal) BETWEEN '$start' AND '$end'
        ORDER BY s.tanggal ASC";
$result = mysqli_query($conn, $sql);
?>

<div class="content-wrapper p-4">
  <h3><i class="fa fa-file-alt"></i> Laporan Sales</h3>
  
  <form method="get" class="row g-3 mb-3">
    <div class="col-auto">
      <label>Tanggal Awal</label>
      <input type="date" name="start" class="form-control" value="<?= $start ?>">
    </div>
    <div class="col-auto">
      <label>Tanggal Akhir</label>
      <input type="date" name="end" class="form-control" value="<?= $end ?>">
    </div>
    <div class="col-auto mt-4">
      <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> Tampilkan</button>
      <a href="laporan/export_pdf.php?start=<?= $start ?>&end=<?= $end ?>" target="_blank" class="btn btn-danger">
        <i class="fa fa-file-pdf"></i> Export PDF
      </a>
    </div>
  </form>

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>No</th>
        <th>Customer</th>
        <th>Item</th>
        <th>Jumlah</th>
        <th>Total</th>
        <th>Tanggal</th>
      </tr>
    </thead>
    <tbody>
      <?php 
      $no=1; $grand_total=0;
      while ($row = mysqli_fetch_assoc($result)) { 
        $grand_total += $row['total'];
      ?>
        <tr>
          <td><?= $no++; ?></td>
          <td><?= $row['nama_customer']; ?></td>
          <td><?= $row['nama_item']; ?></td>
          <td><?= $row['jumlah']; ?></td>
          <td>Rp <?= number_format($row['total'],0,',','.'); ?></td>
          <td><?= $row['tanggal']; ?></td>
        </tr>
      <?php } ?>
    </tbody>
    <tfoot>
      <tr class="table-dark">
        <th colspan="4">Grand Total</th>
        <th colspan="2">Rp <?= number_format($grand_total,0,',','.'); ?></th>
      </tr>
    </tfoot>
  </table>
</div>

<?php include "footer.php"; ?>
