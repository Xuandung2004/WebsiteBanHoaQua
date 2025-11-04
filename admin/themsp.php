<?php
include "../connect/connect.php";
$ten=$_POST['ten'];
$slug=$slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $ten)));
$mota=$_POST['mota'];
$tomtat=$_POST['tomtat'];
$soluong=$_POST['soluong'];
$giagoc=$_POST['giagoc'];
$giaban=$_POST['giaban'];
$thuonghieu=$_POST['thuonghieu'];
$trangthai=$_POST['trangthai'];
$hinhanh=$_FILES['hinhanh']['name'];
$tmp=$_FILES['hinhanh']['tmp_name'];
if(!empty($_FILES['hinhanh']['name'])){
    move_uploaded_file($tmp, '../images/'.$hinhanh);
}
$sql="INSERT INTO sanpham (id, ten, slug, mota, tomtat, soluong, giagoc, giaban, hinhanh, thuonghieu, status, created, upgraded)
VALUES('', '$ten', '$slug', '$mota', '$tomtat', '$soluong', '$giagoc', '$giaban','$hinhanh', '$thuonghieu', '$trangthai', null, null)";
mysqli_query($conn, $sql);
mysqli_close($conn);
header("Location: formthemsp.php");

?>