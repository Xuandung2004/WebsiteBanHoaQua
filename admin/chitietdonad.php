<?php
include "includes/header.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>SB Admin 2 - Register</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

</head>

<body class="bg-gradient-primary">

    <div class="container">

        <div class="card o-hidden border-0 shadow-lg my-5">
            <div class="card-body p-0">
                <!-- Nested Row within Card Body -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="p-5">
                            <div class="text-center">
                                <h1 class="h4 text-gray-900 mb-4">Xem chi tiết đơn hàng</h1>
                            </div>
                            <?php
                            include "../connect/connect.php";
                            $id=$_GET['id'];
                            $sql="SELECT * FROM donhang WHERE madon='$id'";
                            $result=mysqli_query($conn, $sql);
                            while($row=$result->fetch_assoc()){
                            ?>
                        <div class="form-group row"> 
                        <div class="col-sm-6 mb-sm-0"> 
                        <table width="70%" cellspacing="0">
                            <tr>
                                <td>Người đặt:</td>
                                <td><?=$row['ho'].' '.$row['ten']?></td>
                            </tr>
                            <tr>
                                <td>Địa chỉ:</td>
                                <td><?=$row['diachi']?></td>
                            </tr>
                            <tr>
                                <td>SĐT:</td>
                                <td><?=$row['sdt']?></td>
                            </tr>
                            <tr>
                                <td>Email:</td>
                                <td><?=$row['email']?></td>
                            </tr>
                            <tr>
                                <td >Ngày đặt:</td>
                                <td><?=$row['ngaydat']?></td>
                            </tr>
                        <tr>
                            <td style="font-weight: bold; color: green;">Tổng tiền:</td>
                            <td style="font-weight: bold; color: green;"><?=number_format($row['tongtien'], 0, '', '.').' VND'?></td>
                        </tr>
                        </table>
                        
                        </div>
                        <div class="col-sm-6 mb-sm-0"> 
                        <table class="table table-bordered" id="dataTables" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>STT</th>
                                            <th>Sản phẩm</th>
                                            <th>Số lượng</th>
                                            <th>Đơn giá</th>
                                            <th>Thành tiền</th>
                                        </tr>
                                    </thead>
                                   <tbody>
                                   <?php
                                        include "../connect/connect.php";
                                        $sql="SELECT * FROM chitietdonhang WHERE madon=$id";
                                        $result1=mysqli_query($conn, $sql);
                                        $stt=0;
                                        if($result1->num_rows>0){
                                        while($row1=$result1->fetch_assoc()){
                                            $stt++;
                                     ?>
                                     <tr>
                                       <td><?=$stt?></td>
                                       <td><?=$row1['ten']?></td>
                                       <td><?=$row1['soluong']?></td>
                                       <td><?=number_format($row1['dongia'], 0, '', '.')." VND"?></td>
                                       <td><?=number_format($row1['dongia']*$row1['soluong'], 0, '', '.')." VND"?></td>
                                    </tr>
                                    <?php
                                      }
                                    }
                                     
                                       ?> 
                                   </tbody>
                                </table>
                        </div>
                        </div>

                            <a href="listdh.php"><button class="btn btn-primary">Quay lại</button></a>
                            <?php
                            }
                            mysqli_close($conn);
                            ?>
                            <hr>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>
</body>

</html>
<?php
include "includes/footer.php";
?>