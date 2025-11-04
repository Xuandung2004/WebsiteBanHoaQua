<?php
include "../connect/connect.php";
$id=$_GET['id'];
$sql="DELETE FROM tintuc WHERE id='$id'";
mysqli_query($conn, $sql);
mysqli_close($conn);
header("Location: listtt.php");
?>