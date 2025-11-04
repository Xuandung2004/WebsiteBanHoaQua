<?php
$homepage=false;
include "component/header.php";
?>
    <!-- Breadcrumb Section Begin -->
    <section class="breadcrumb-section set-bg" data-setbg="img/breadcrumb.jpg">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="breadcrumb__text">
                        <h2>Lịch sử</h2>
                        <div class="breadcrumb__option">
                            <a href="index.php">Trang chủ</a>
                            <span>Lịch sử</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Breadcrumb Section End -->

    <!-- Checkout Section Begin -->
    <section class="checkout spad">
        <div class="container">
            <div class="checkout__form">
                <h4>Chi tiết đơn</h4>
                <!-- <form action="#"> -->
                    <div class="row">
                        
                        <div class="col-lg-12 col-md-12">
                            <div class="checkout__order">
                                <div class="checkout__order__products">Chi tiết đơn</div>
                                <table class="table">
                                    <thead>
                                        <th>STT</th>
                                        <th>Sản phẩm</th>
                                        <th>Số lượng</th>
                                        <th>Đơn giá</th>
                                        <th>Thành tiền</th>
                                    </thead>
                                    <tbody>
                                <?php
                                $id=$_GET['id'];
                                $sql="SELECT * FROM chitietdonhang WHERE madon='$id'";
                                $result=mysqli_query($conn, $sql);
                                $stt=0;
                                $tongtien=0;
                                while($row=$result->fetch_assoc()){
                                 $stt++;
                                 $tongtien+=$row['dongia']*$row['soluong'];
                                ?>
                                 <tr>
                                        <td><?=$stt?></td>
                                        <td><?=$row['ten']?></td>
                                        <td><?=$row['soluong']?></td>
                                        <td><?=number_format($row['dongia'], 0, '', '.').' VND'?></td>
                                        <td><?=number_format($row['dongia']*$row['soluong'], 0, '', '.').' VND'?></td>
                                    </tr>
                                
                    </tr>
                       <?php
                             }
                        ?>
                                </tbody>
                                </table>
                                <div class="checkout__order__total">Tổng tiền <span><?=number_format($tongtien, 0, '', '.')." VND"?></span></div>
                           </div>   
                             <a href="dsdon.php"><button class="btn btn-primary">Quay lại</button></a>
                        </div>
                    </div>
                <!-- </form> --> 
                 
            </div>
        </div>
      
    </section>
    <!-- Checkout Section End -->
<?php
include "component/footer.php";
?>