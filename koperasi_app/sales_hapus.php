<?php
include "koneksi.php";

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM sales WHERE id_sales='$id'");
header("Location: sales.php");
