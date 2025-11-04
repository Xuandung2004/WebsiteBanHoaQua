<?php
$homepage = false;
include "component/header.php";
?>

<!-- Breadcrumb Section Begin -->
<section class="breadcrumb-section set-bg" data-setbg="../images/nen.png">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="breadcrumb__text">
                    <h2>Tin tức</h2>
                    <div class="breadcrumb__option">
                        <a href="./index.html">Trang chủ</a>
                        <span>Tin tức</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Breadcrumb Section End -->

<!-- Blog Section Begin -->
<section class="blog spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-5">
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
            <div class="col-lg-8 col-md-7">
                <div class="row">

                    <?php
                    $sql = "SELECT * FROM tintuc ORDER BY created";
                    $result = mysqli_query($conn, $sql);
                    while ($row = $result->fetch_assoc()) {

                        ?>
                        <div class="col-lg-6 col-md-6 col-sm-6">
                            <div class="blog__item">
                                <div class="blog__item__pic">
                                    <img src="../images/<?= $row['hinhanhtt'] ?>" alt="" height="300px">
                                </div>
                                <div class="blog__item__text">
                                    <ul>
                                        <li><i class="fa fa-calendar-o"></i><?= $row['created'] ?></li>
                                        <li><i class="fa fa-comment-o"></i> 5</li>
                                    </ul>
                                    <h5><a href="tintuc.php?id=<?= $row['id'] ?>"><?= $row['tieude'] ?></a></h5>
                                    <p><?= $row['tomtat'] ?></p>
                                    <a href="tintuc.php?id=<?= $row['id'] ?>" class="blog__btn">Đọc thêm <span
                                            class="arrow_right"></span></a>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                    ?>

                    <div class="col-lg-12">
                        <div class="product__pagination blog__pagination">
                            <a href="#">1</a>
                            <a href="#">2</a>
                            <a href="#">3</a>
                            <a href="#"><i class="fa fa-long-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php
include "component/footer.php";
?>