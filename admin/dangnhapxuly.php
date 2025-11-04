<?php
session_start();
include "../connect/connect.php";
$taikhoan=$_POST['taikhoan'];
$matkhau=$_POST['matkhau'];
// kiểm tra xem phải là admin k
$sql="SELECT * FROM admin WHERE taikhoan='$taikhoan' AND matkhau='$matkhau'";
$result=mysqli_query($conn, $sql);
if($result->num_rows>0){
   $row=$result->fetch_assoc();
   // Lấy ra mảng có thông tin admin và gán cho session['user']
   $_SESSION['user']=$row;
   header("Location: index.php");
   exit;
}
$sql1="SELECT * FROM nguoidung WHERE taikhoan='$taikhoan' AND matkhau='$matkhau'";
$result1=mysqli_query($conn, $sql1);
if($result1->num_rows>0){
   $row=$result1->fetch_assoc();
   // Lấy ra mảng người dùng đó và gán cho session['nguoidung']
   $_SESSION['nguoidung']=$row;
   // Lấy riếng id của tài khoản được nhập vào và gán cho session['nd_id'] để tạo ra riêng giỏ hàng cho tài khoản đó
   $_SESSION['nd_id']=$row['id'];
   if (!isset($_SESSION['cart'][$row['id']])) {
      $_SESSION['cart'][$row['id']] = [];
  }
   header("Location: ../user/index.php");
   exit;
}
else{
   echo "
   <script type='text/javascript'>
   window.location.href='dangnhap.php';
    alert('Tài khoản hoặc mật khẩu của bạn không chính xác');
   </script>
   ";
}
?>