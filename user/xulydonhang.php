<?php
session_start();
include "../connect/connect.php";
$ho=$_POST['ho'];
$ten=$_POST['ten'];
$dcnhan=$_POST['dcnhan'];
$sdt=$_POST['sdt'];
$email=$_POST['email'];
$ngaydat=date("d/m/Y");
$tongtien=$_POST['tongtien'];
// Không cần thiết
$idnd = $_SESSION['nd_id'];
$cart=$_SESSION['cart'][$idnd];
if (empty($cart)) {
        echo "Giỏ hàng trống. Không thể đặt hàng.";
        exit;
}
// Thêm cột mã đơn để định danh cho chitietdonhang khi lấy ra sản phẩm trong bảng
// Vì đơn hàng id lấy theo id nguoidung nên thêm madon để lấy sp  
$sql="INSERT INTO donhang(id, madon, ho, ten, diachi, sdt, email, tongtien, ngaydat) 
VALUES ('$idnd','', '$ho', '$ten', '$dcnhan', '$sdt', '$email', '$tongtien', now() )";
mysqli_query($conn, $sql);
$madonhang=$idnd;
// Lấy id vừa chèn và chèn vào bảng chitietdonhang
$madon=mysqli_insert_id($conn);
    
    foreach($cart as $id => $item){
        $ten=$item['ten'];
        $soluong=$item['soluong'];
        $dongia=$item['giaban'];
        $sql1="INSERT INTO chitietdonhang(id,madon, ten, soluong, dongia) VALUES('$madonhang','$madon','$ten', '$soluong', '$dongia')";
        mysqli_query($conn, $sql1);
    }    
unset($_SESSION['cart']);
mysqli_close($conn);
header("Location: camon.php");
?>