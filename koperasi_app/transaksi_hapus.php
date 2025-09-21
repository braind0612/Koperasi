<?php
include "koneksi.php";

$id = $_GET['id'];
$sql = "DELETE FROM transaksi WHERE id_transaksi='$id'";
if (mysqli_query($conn, $sql)) {
    header("Location: transaksi.php");
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
