<?php
include "../connect/connect.php";
$id=$_POST['id'];
$ten=$_POST['ten'];
$slug=$slug=$slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $ten)));
$mota=$_POST['mota'];
$tomtat=$_POST['tomtat'];
$soluong=$_POST['soluong'];
$giagoc=$_POST['giagoc'];
$giaban=$_POST['giaban'];
$thuonghieu=$_POST['thuonghieu'];
$trangthai=$_POST['trangthai'];
$tmp=$_FILES['hinhanh']['tmp_name'];
$anhht=$_POST['anhht'];
if(!empty($_FILES['hinhanh']['name'])){
    $hinhanh=$_FILES['hinhanh']['name'];
    move_uploaded_file($tmp, '../images/'.$hinhanh);
}
else{
    $hinhanh=$anhht;
}
$sql="UPDATE sanpham SET ten='$ten', slug='$slug', mota='$mota', tomtat='$tomtat', soluong='$soluong',
giagoc='$giagoc', giaban='$giaban', hinhanh='$hinhanh', thuonghieu='$thuonghieu', status='$trangthai'
WHERE id='$id'";
mysqli_query($conn, $sql);
mysqli_close($conn);
header("Location: listsp.php");
?>