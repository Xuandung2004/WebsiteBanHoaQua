<?php
include "../connect/connect.php";
$id=$_GET['id'];
$sql="DELETE FROM nguoidung WHERE id='$id'";
mysqli_query($conn, $sql);
mysqli_close($conn);
header("Location: listnguoidung.php");
?>