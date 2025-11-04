<?php
include "../connect/connect.php";
$tieude=$_POST['tieude'];
$slug=$slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $tieude)));
$mota=$_POST['mota'];
$tomtat=$_POST['tomtat'];
$danhmuctin=$_POST['danhmuctin'];
$hinhanh=$_FILES['hinhanhtt']['name'];
$tmp=$_FILES['hinhanhtt']['tmp_name'];
if(!empty($_FILES['hinhanhtt']['name'])){
    move_uploaded_file($tmp, '../images/'.$hinhanh);
}
$sql="INSERT INTO tintuc (id, tieude, slug, tomtat, mota, danhmuctintuc, hinhanhtt, created, upgraded)
VALUES('', '$tieude', '$slug', '$tomtat', '$mota', '$danhmuctin', '$hinhanh', now(), now())";
mysqli_query($conn, $sql);
mysqli_close($conn);
header("Location: formthemtt.php");

?>