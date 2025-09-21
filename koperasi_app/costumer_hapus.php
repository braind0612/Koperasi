<?php
include "koneksi.php";

$id = intval($_GET['id']);
$sql = "DELETE FROM customer WHERE id_customer='$id'";

if (mysqli_query($conn, $sql)) {
    header("Location: customer.php");
    exit;
} else {
    echo "Error: " . mysqli_error($conn);
}
