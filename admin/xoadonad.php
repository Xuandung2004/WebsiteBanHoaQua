<?php
include "../connect/connect.php";
$id=$_GET['id'];
$sql="DELETE FROM donhang WHERE madon='$id'";
mysqli_query($conn, $sql);

$sql1="DELETE FROM chitietdonhang WHERE madon='$id' ";
mysqli_query($conn,$sql1);
mysqli_close($conn);
header("Location: listdh.php");
?>