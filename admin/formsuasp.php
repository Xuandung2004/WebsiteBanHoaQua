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
                                <h1 class="h4 text-gray-900 mb-4">Sửa sản phẩm</h1>
                            </div>
                            <?php
                            include "../connect/connect.php";
                            $id=$_GET['id'];
                            $sql="SELECT * FROM sanpham WHERE id='$id'";
                            $result=mysqli_query($conn, $sql);
                            while($row=$result->fetch_assoc()){
                            ?>
                             
                            <form action="suasp.php" class="user" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="id" id="id" value="<?=$row['id']?>">
                            <div class="form-group">
                                            <input type="text" class="form-control form-control-user"
                                                id="ten" name="ten" aria-describedby="emailHelp"
                                                placeholder="Nhập tên sản phẩm" value="<?=$row['ten']?>">
                            </div>
                                        <div class="form-group">
                                            <label class="form-lable">Mô tả sản phẩm</label>
                                            <textarea name="mota" id="mota" class="form-control" >
                                                <?=$row['mota']?>
                                            </textarea>
                                        </div>
                                        <div class="form-group">
                                        <label class="form-lable">Tóm tắt sản phẩm</label>
                                            <textarea name="tomtat" id="tomtat" class="form-control" >
                                                <?=$row['tomtat']?>
                                            </textarea>
                                        </div>
                            <div class="form-group row">
                                <div class="col-sm-4 mb-sm-0">
                                     <div class="form-group">
                                            <input type="text" class="form-control form-control-user"
                                                id="soluong" name="soluong" aria-describedby="emailHelp"
                                                placeholder="Số lượng" value="<?=$row['soluong']?>">
                            </div>
                                </div>
                                <div class="col-sm-4 mb-sm-0">
                                      <div class="form-group">
                                            <input type="text" class="form-control form-control-user"
                                                id="giagoc" name="giagoc" aria-describedby="emailHelp"
                                                placeholder="Giá gốc" value="<?=$row['giagoc']?>">
                            </div>
                                </div>
                                <div class="col-sm-4 mb-sm-0">
                                    <div class="form-group">
                                            <input type="text" class="form-control form-control-user"
                                                id="giaban" name="giaban" aria-describedby="emailHelp"
                                                placeholder="Giá bán" value="<?=$row['giaban']?>">
                            </div>
                                </div>
                            </div>
                            <div class="form-group row"> 
                            <div class="col-sm-6 mb-sm-0"> 
                            <div class="form-group">
                                        <label class="form-lable">Thương hiệu</label>
                                        <select class="form-control" id="thuonghieu" name="thuonghieu">
                                            <?php
                                            // include "../connect/connect.php";
                                            $sql="SELECT * FROM thuonghieu ORDER BY name";
                                            $result=mysqli_query($conn, $sql);
                                                while($row1=$result->fetch_assoc()){
                                                    ?>
                                                    <option value="<?=$row1['name']?>"
                                                    <?php
                                                    if($row1['name']== $row['thuonghieu']){
                                                        echo 'selected';
                                                    }
                                                    ?>
                                                    ><?=$row1['name']?></option>
                                                    <?php
                                                }
                                            ?>
                                        </select>
                            </div>
                        </div>
                             <div class="col-sm-6 mb-sm-0"> 
                            <div class="form-group">
                                        <label class="form-lable">Trạng thái</label>
                                        <select class="form-control" id="trangthai" name="trangthai">
                                             <option value="Active">Active</option>
                                             <option value="Inactive">Inactive</option>
                                        </select>
                            </div>
                         </div>
                        </div>
                    <div class="form-group row">
                    <div class="col-sm-6 mb-sm-0">
                         <div class="form-group">
                            <label class="form-lable">Ảnh minh họa</label>
                                <input type="file" id="hinhanh" name="hinhanh">
                                <input type="hidden" name="anhht" id="anhht" value="<?=$row['hinhanh']?>">
                        </div>
                    </div>
                    <div class="col-sm-6 mb-sm-0">
                         <div class="form-group">
                            <label class="form-lable">Ảnh hiện tại</label>
                            <br>
                               <img src="../images/<?=$row['hinhanh']?>" alt="" width="50px" height="50px">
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