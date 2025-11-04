<?php
$homepage=false;
include "component/header.php";
if (!isset($_GET['page_nr'])) {
    $_GET['page_nr'] = 1;
}
?>

    <!-- Breadcrumb Section Begin -->
    <section class="breadcrumb-section set-bg" data-setbg="../images/anhnen.jpg" style="z-index: 1;">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="breadcrumb__text">
                        <h2>Laptop Shop</h2>
                        <div class="breadcrumb__option">
                            <a href="./index.html">Home</a>
                            <span>Shop</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Breadcrumb Section End -->

    <!-- Product Section Begin -->
    <section class="product spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-5">
                    <div class="sidebar">
                        <div class="sidebar__item">
                            <h4>Thương hiệu sản phẩm</h4>
                            <ul>
                            <?php
                              include "../connect/connect.php";
                              $sql="SELECT * FROM thuonghieu ORDER BY name";
                              $result=mysqli_query($conn, $sql);
                              while($row=$result->fetch_assoc()){
                                ?>
                                  <li><a href="#"><?=$row['name']?></a></li>

                                <?php
                              }
                            ?>
                            </ul>
                        </div>
                 
                        <div class="sidebar__item">
                            <h4>Popular Size</h4>
                            <div class="sidebar__item__size">
                                <label for="large">
                                    Large
                                    <input type="radio" id="large">
                                </label>
                            </div>
                            <div class="sidebar__item__size">
                                <label for="medium">
                                    Medium
                                    <input type="radio" id="medium">
                                </label>
                            </div>
                            <div class="sidebar__item__size">
                                <label for="small">
                                    Small
                                    <input type="radio" id="small">
                                </label>
                            </div>
                            <div class="sidebar__item__size">
                                <label for="tiny">
                                    Tiny
                                    <input type="radio" id="tiny">
                                </label>
                            </div>
                        </div>
                        <br>
                        <br>
                        <br><br><br>
                        <br><br>
                        <div class="sidebar__item">
                            <div class="latest-product__text">
                                <h4>Sản phẩm mới</h4>
                                <div class="latest-product__slider owl-carousel">
                                    <div class="latest-prdouct__slider__item">
                        <?php
                              $sql="SELECT * FROM sanpham ORDER BY created desc LIMIT 0,5";
                              $result=mysqli_query($conn, $sql);
                              while($row=$result->fetch_assoc()){
                        ?>
                                        <a href="shopdetail.php?id=<?=$row['id']?>" class="latest-product__item">
                                            <div class="latest-product__item__pic">
                                                <img src="../images/<?=$row['hinhanh']?>" alt="" width="20px">
                                            </div>
                                            <div class="latest-product__item__text">
                                                <h6><?=$row['ten']?></h6>
                                                <span><?=$row['giaban']?></span>
                                            </div>
                                        </a>

                        <?php
                              }
                        ?>
                                    </div>
                                    <div class="latest-prdouct__slider__item">
                                    <?php
                              $sql="SELECT * FROM sanpham ORDER BY created desc LIMIT 5,5";
                              $result=mysqli_query($conn, $sql);
                              while($row=$result->fetch_assoc()){
                        ?>
                                        <a href="shopdetail.php?id=<?=$row['id']?>" class="latest-product__item">
                                            <div class="latest-product__item__pic">
                                                <img src="../images/<?=$row['hinhanh']?>" alt="" width="20px">
                                            </div>
                                            <div class="latest-product__item__text">
                                                <h6><?=$row['ten']?></h6>
                                                <span><?=$row['giaban']?></span>
                                            </div>
                                        </a>

                        <?php
                              }
                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-9 col-md-7">
                    <div class="product__discount">
                        <div class="section-title product__discount__title">
                            <h2>Giảm giá</h2>
                        </div>
                        <div class="row">
                            <div class="product__discount__slider owl-carousel">
                                <?php
                                $sql="SELECT *, round((giaban-giagoc)/giaban*100)as giamgia FROM sanpham ORDER BY giamgia desc LIMIT 0,4 ";
                                $result=mysqli_query($conn, $sql);
                                while($row=$result->fetch_assoc()){

                                ?>
                                <div class="col-lg-4">
                                    <div class="product__discount__item">
                                        <div class="product__discount__item__pic set-bg"
                                            data-setbg="../images/<?=$row['hinhanh']?>">
                                            <div class="product__discount__percent"><?=$row['giamgia']?>%</div>
                                            <ul class="product__item__pic__hover">
                                                <li><a href="#"><i class="fa fa-heart"></i></a></li>
                                                <li><a href="#"><i class="fa fa-retweet"></i></a></li>
                                            <li><a href="add1giohang.php?id=<?=$row['id']?>&ten=<?=$row['ten']?>&giaban=<?=$row['giaban']?>">
                                                <i class="fa fa-shopping-cart"></i></a>
                                            </li>
                                            </ul>
                                        </div>
                                        <div class="product__discount__item__text">
                                            <span><?=$row['thuonghieu']?></span>
                                            <h5><a href="shopdetail.php?id=<?=$row['id']?>"><?=$row['ten']?></a></h5>
                                            <div class="product__item__price"><?=number_format($row['giagoc'], 0, '', '.').' VND'?> 
                                            <span><?=number_format($row['giaban'], 0, '', '.').' VND'?></span></div>
                                        </div>
                                    </div>
                                </div>
                                <?php
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                    <div class="filter__item">
                        <div class="row">
                            <div class="col-lg-4 col-md-5">
                                <div class="filter__sort">
                                    <span>Sort By</span>
                                    <select>
                                        <option value="0">Default</option>
                                        <option value="0">Default</option>
                                    </select>
                                </div>
                            </div>
                            <?php
                            // $batdau=0;
                            // $dong=6;
                            // $sql1="SELECT * FROM sanpham ORDER BY ten";
                            // $result1=mysqli_query($conn, $sql1);
                            // $row1=$result1->num_rows;
                            // $trang=ceil($row1/$dong);
                            $dong = 6; // Số sản phẩm mỗi trang
                            $sql1 = "SELECT COUNT(*) AS total FROM sanpham"; // Đếm tổng số sản phẩm
                            $result1 = mysqli_query($conn, $sql1);
                            $row1 = $result1->fetch_assoc();
                            $total_sanpham = $row1['total']; // Tổng số sản phẩm
                            $trang = ceil($total_sanpham / $dong); // Tổng số trang
                            $batdau=($_GET['page_nr']-1)*$dong;
                            
                            $sql="SELECT * FROM sanpham ORDER BY ten LIMIT $batdau, $dong";
                            $result=mysqli_query($conn, $sql);
                            ?>
                            <div class="col-lg-4 col-md-4">
                                <div class="filter__found">
                                    <h6><span><?=$result->num_rows?></span> Sản phẩm</h6>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-3">
                                <div class="filter__option">
                                    <span class="icon_grid-2x2"></span>
                                    <span class="icon_ul"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                    <?php
                    while($row=$result->fetch_assoc()){
                    ?>
                        <div class="col-lg-4 col-md-6 col-sm-6">
                            <div class="product__item">
                                <div class="product__item__pic set-bg" data-setbg="../images/<?=$row['hinhanh']?>">
                                    <ul class="product__item__pic__hover">
                                        <li><a href="#"><i class="fa fa-heart"></i></a></li>
                                        <li><a href="#"><i class="fa fa-retweet"></i></a></li>
                                        <li><a href="add1giohang.php?id=<?=$row['id']?>&ten=<?=$row['ten']?>&giaban=<?=$row['giaban']?>">
                                                <i class="fa fa-shopping-cart"></i></a>
                                            </li>
                                    </ul>
                                </div>
                                <div class="product__item__text">
                                    <h6><a href="shopdetail.php?id=<?=$row['id']?>"><?=$row['ten']?></a></h6>
                                    <h5><?=number_format($row['giaban'], 0, '', '.').' VND'?></h5>
                                </div>
                            </div>
                        </div>
<?php
}
?>
                    </div>
                    <div class="product__pagination">
                        <!-- Trang trước -->
                        <?php
                        if(isset($_GET['page_nr']) && $_GET['page_nr']>1){
                        ?>
                        <a href="?page_nr=<?=$_GET['page_nr']-1?>"><i class="fa fa-long-arrow-left"></i></a>
                        <?php
                         } else{
                        ?>
                          <a href=""><i class="fa fa-long-arrow-left"></i></a>
                         <?php
                         }
                        ?>
                        <!-- Số trang -->
                        <?php
                         for($i=1; $i<=$trang; $i++){
                            $active_class = (isset($_GET['page_nr']) && $_GET['page_nr'] == $i) || (!isset($_GET['page_nr']) && $i == 1) ? 'class="active"' : '';
                            echo "<a href='?page_nr=$i' $active_class>$i</a>";
                        }
                        ?>
                         <!-- Trang sau -->
                        <?php
                        if(isset($_GET['page_nr']) && $_GET['page_nr']<$trang){
                        ?>
                         <a href="?page_nr=<?=$_GET['page_nr']+1?>"><i class="fa fa-long-arrow-right"></i></a>
                        <?php
                          } else if(!isset($_GET['page_nr'])&& $trang>1){
                                ?>
                                <a href="?page_nr=2"><i class="fa fa-long-arrow-right"></i></a>
                                <?php
                            } else{
                                ?>
                                <a href=""><i class="fa fa-long-arrow-right"></i></a>
                                <?php
                            }
                        ?>                       
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Product Section End -->
<?php
include "component/footer.php";
?>