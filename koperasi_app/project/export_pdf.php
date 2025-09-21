<?php
require_once("../vendor/autoload.php");
include "../koneksi.php";

use Dompdf\Dompdf;

$start = isset($_GET['start']) ? $_GET['start'] : date("Y-m-01");
$end   = isset($_GET['end']) ? $_GET['end'] : date("Y-m-d");

$sql = "SELECT s.*, c.nama AS nama_customer, i.nama_item 
        FROM sales s
        JOIN customer c ON s.id_customer=c.id_customer
        JOIN item i ON s.id_item=i.id_item
        WHERE DATE(s.tanggal) BETWEEN '$start' AND '$end'
        ORDER BY s.tanggal ASC";
$result = mysqli_query($conn, $sql);

// HTML untuk PDF
$html = "
<h2 style='text-align:center;'>Laporan Sales</h2>
<p>Periode: $start s/d $end</p>
<table border='1' cellspacing='0' cellpadding='6' width='100%'>
<thead>
<tr style='background:#eee;'>
  <th>No</th>
  <th>Customer</th>
  <th>Item</th>
  <th>Jumlah</th>
  <th>Total</th>
  <th>Tanggal</th>
</tr>
</thead>
<tbody>";

$no=1; $grand_total=0;
while ($row = mysqli_fetch_assoc($result)) {
    $grand_total += $row['total'];
    $html .= "
    <tr>
      <td>{$no}</td>
      <td>{$row['nama_customer']}</td>
      <td>{$row['nama_item']}</td>
      <td>{$row['jumlah']}</td>
      <td>Rp ".number_format($row['total'],0,',','.')."</td>
      <td>{$row['tanggal']}</td>
    </tr>";
    $no++;
}

$html .= "
<tr style='font-weight:bold;background:#eee;'>
  <td colspan='4'>Grand Total</td>
  <td colspan='2'>Rp ".number_format($grand_total,0,',','.')."</td>
</tr>
</tbody></table>
";

// Buat PDF
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream("laporan_sales.pdf", array("Attachment" => false));
