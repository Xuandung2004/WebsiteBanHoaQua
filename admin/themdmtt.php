<?php
include "../connect/connect.php";
$ten=$_POST['ten'];
$slug=$slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $ten)));
$sql="INSERT INTO danhmuctintuc (id,ten, slug, status, created, upgraded)
VALUES('', '$ten', '$slug', 'Active', null, null)";
mysqli_query($conn, $sql);
mysqli_close($conn);
header("Location: formthemdmtt.php");
?>

