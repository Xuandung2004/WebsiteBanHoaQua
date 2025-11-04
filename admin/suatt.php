<?php
include "../connect/connect.php";
$id=$_POST['id'];
$tieude=$_POST['tieude'];
$slug=$slug=$slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $tieude)));
$mota=$_POST['mota'];
$tomtat=$_POST['tomtat'];
$danhmuctin=$_POST['danhmuctin'];
$tmp=$_FILES['hinhanhtt']['tmp_name'];
$anhht=$_POST['anhht'];
if(!empty($_FILES['hinhanhtt']['name'])){
    $hinhanh=$_FILES['hinhanhtt']['name'];
    move_uploaded_file($tmp, '../images/'.$hinhanh);
}
else{
    $hinhanh=$anhht;
}
$sql="UPDATE tintuc SET tieude='$tieude', slug='$slug', tomtat='$tomtat', mota='$mota', 
danhmuctintuc='$danhmuctin', hinhanhtt='$hinhanh',created=now(), upgraded=now()
WHERE id='$id'";
mysqli_query($conn, $sql);
mysqli_close($conn);
header("Location: listtt.php");
?>