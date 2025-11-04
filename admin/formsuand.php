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
                                <h1 class="h4 text-gray-900 mb-4">Sửa thông tin khách hàng</h1>
                            </div>
                            <?php
                               include "../connect/connect.php";
                               $id=$_GET['id'];
                               $sql="SELECT * FROM nguoidung WHERE id='$id'";
                               $result=mysqli_query($conn, $sql);
                               while($row=$result->fetch_assoc()){
                                ?>
                              
                            <form action="suand.php" class="user" method="post" enctype="multipart/form-data">
                                <input type="hidden" name="id" id="id" value="<?=$row['id']?>">
                <div>
                            
                            <div class="col-sm-8 offset-lg-2"> 
                                <div class="form-group">
                                    <label for="">Tên người dùng:</label>
                                                <input type="text" class="form-control form-control-user"
                                                    id="ten" name="ten" value="<?=$row['ten']?>">
                                </div>
                            </div>
                            <div class="col-sm-8 offset-lg-2"> 
                                <div class="form-group">
                                <label for="">Tài khoản:</label>
                                                <input type="text" class="form-control form-control-user"
                                                    id="taikhoan" name="taikhoan" value="<?=$row['taikhoan']?>">
                                </div>
                            </div>
                            <div class="col-sm-8 offset-lg-2"> 
                                <div class="form-group">
                                <label for="">Mật khẩu:</label>
                                                <input type="text" class="form-control form-control-user"
                                                    id="matkhau" name="matkhau" value="<?=$row['matkhau']?>">
                                </div>
                            </div>
                    </div>
                                <input type="submit" name="" id="" class="btn btn-primary" value="Cập nhật">

                            </form>  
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