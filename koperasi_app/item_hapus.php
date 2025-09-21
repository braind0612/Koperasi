<?php
include "koneksi.php";

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM item WHERE id_item='$id'");
header("Location: item.php");
exit;
