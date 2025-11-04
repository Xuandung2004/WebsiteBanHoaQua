<?php
$homepage = false;
include "component/header.php";
include "../connect/connect.php";
$id = $_GET['id'];
$sql = "SELECT * FROM tintuc WHERE id='$id'";
$result = mysqli_query($conn, $sql);
$row = $result->fetch_assoc();
?>

<!-- Blog Details Hero Begin -->
<section class="blog-details-hero set-bg" data-setbg="../images/nen.png">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="blog__details__hero__text">
                    <h2><?= $row['tieude'] ?></h2>
                    <ul>
                        <!-- <li>By Michael Scofield</li> -->
                        <li><?= $row['created'] ?></li>
                        <li>8 Comments</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Blog Details Hero End -->

<!-- Blog Details Section Begin -->
<section class="blog-details spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-5 order-md-1 order-2">
                <div class="blog__sidebar">
                    <div class="blog__sidebar__search">
                        <form action="#">
                            <input type="text" placeholder="Search...">
                            <button type="submit"><span class="icon_search"></span></button>
                        </form>
                    </div>
                    <div class="blog__sidebar__item">
                        <h4>Danh mục tin tức</h4>
                        <ul>
                            <li><a href="#">All</a></li>
                            <?php
                            $sql1 = "SELECT * FROM danhmuctintuc ORDER BY ten";
                            $result1 = mysqli_query($conn, $sql1);
                            while ($row1 = $result1->fetch_assoc()) {
                                ?>
                                <li><a href="#"><?= $row1['ten'] ?></a></li>
                                <?php
                            }
                            ?>
                        </ul>
                    </div>
                    <div class="blog__sidebar__item">
                        <h4>Tin tức mới</h4>
                        <div class="blog__sidebar__recent">
                            <?php
                            include "../connect/connect.php";
                            $sql2 = "SELECT * FROM tintuc ORDER BY created DESC LIMIT 0,3";
                            $result2 = mysqli_query($conn, $sql2);
                            while ($row2 = $result2->fetch_assoc()) {
                                ?>
                                <a href="#" class="blog__sidebar__recent__item">
                                    <div class="blog__sidebar__recent__item__pic">
                                        <img src="../images/<?= $row2['hinhanhtt'] ?>" alt="" height="80px" width="100px">
                                    </div>
                                    <div class="blog__sidebar__recent__item__text">
                                        <h6><?= $row2['tieude'] ?></h6>
                                        <span><?= $row2['created'] ?></span>
                                    </div>
                                </a>
                                <?php
                            }
                            ?>
                        </div>
                    </div>
                    <div class="blog__sidebar__item">
                        <h4>Tìm kiếm</h4>
                        <div class="blog__sidebar__item__tags">
                            <?php
                            $sql3 = "SELECT * FROM danhmuctintuc ORDER BY ten";
                            $result3 = mysqli_query($conn, $sql3);
                            while ($row3 = $result3->fetch_assoc()) {
                                ?>
                                <a href="#"><?= $row3['ten'] ?></a>
                                <?php
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-8 col-md-7 order-md-1 order-1">
                <div class="blog__details__text">
                    <img src="../images/<?= $row['hinhanhtt'] ?>" alt="" width="800px" height="600px">
                    <p><?= $row['tomtat'] ?></p>
                    <p><?= $row['mota'] ?></p>
                </div>
                <!-- <div class="blog__details__content">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="blog__details__author">
                                    <div class="blog__details__author__pic">
                                        <img src="img/blog/details/details-author.jpg" alt="">
                                    </div> -->
                <!-- <div class="blog__details__author__text">
                                        <h6>Michael Scofield</h6>
                                        <span>Admin</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="blog__details__widget">
                                    <ul>
                                        <li><span>Categories:</span> Food</li>
                                        <li><span>Tags:</span> All, Trending, Cooking, Healthy Food, Life Style</li>
                                    </ul>
                                    <div class="blog__details__social">
                                        <a href="#"><i class="fa fa-facebook"></i></a>
                                        <a href="#"><i class="fa fa-twitter"></i></a>
                                        <a href="#"><i class="fa fa-google-plus"></i></a>
                                        <a href="#"><i class="fa fa-linkedin"></i></a>
                                        <a href="#"><i class="fa fa-envelope"></i></a>
                                    </div>
                                </div>
                            </div> -->
            </div>
        </div>
    </div>
    </div>
    </div>
</section>
<!-- Blog Details Section End -->

<!-- Related Blog Section Begin -->
<section class="related-blog spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-title related-blog-title">
                    <h2>Tin tức liên quan</h2>
                </div>
            </div>
        </div>
        <div class="row">
            <?php
            $id = $_GET['id'];
            $sql1 = "SELECT * FROM tintuc WHERE danhmuctintuc = (SELECT danhmuctintuc FROM tintuc WHERE id=$id)
                 AND id != $id;";
            $result1 = mysqli_query($conn, $sql1);
            while ($row1 = $result1->fetch_assoc()) {

                ?>
                <div class="col-lg-4 col-md-4 col-sm-6">
                    <div class="blog__item">
                        <div class="blog__item__pic">
                            <img src="../images/<?= $row1['hinhanhtt'] ?>" alt="">
                        </div>
                        <div class="blog__item__text">
                            <ul>
                                <li><i class="fa fa-calendar-o"></i><?= $row['created'] ?></li>
                                <li><i class="fa fa-comment-o"></i> 5</li>
                            </ul>
                            <h5><a href="tintuc.php?id=<?= $row1['id'] ?>"><?= $row1['tieude'] ?></a></h5>
                            <p><?= $row1['tomtat'] ?></p>
                        </div>
                    </div>
                </div>
                <?php
            }
            ?>
        </div>
    </div>
</section>
<!-- Related Blog Section End -->


<?php
include "component/footer.php";
?>