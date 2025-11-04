<?php
$homepage = true;
include "component/header.php";
?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Categories Section Begin -->
<section class="categories">
    <div class="container">
        <div class="row">
            <div class="section-title">
                <h2>Sản phẩm</h2>
            </div>
            <div class="categories__slider owl-carousel">
                <?php
                $sql = "SELECT * FROM sanpham ORDER BY ten";
                $result = mysqli_query($conn, $sql);
                while ($row = $result->fetch_assoc()) {
                    ?>
                    <div class="col-lg-3">
                        <div class="categories__item set-bg" data-setbg="../images/<?= $row['hinhanh'] ?>">
                            <h5><a href="shopdetail.php?id=<?= $row['id'] ?>"><?= $row['ten'] ?></a></h5>
                        </div>
                    </div>
                    <?php
                }
                ?>
            </div>
        </div>
    </div>
</section>
<!-- Categories Section End -->

<!-- Featured Section Begin -->
<section class="featured spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-title">
                    <h2>Sản phẩm tiêu biểu</h2>
                </div>
                <div class="featured__controls">
                    <ul>
                        <li class="active" data-filter="*">All</li>
                        <?php
                        $sql = "SELECT * FROM thuonghieu ORDER BY name";
                        $result = mysqli_query($conn, $sql);
                        while ($row = $result->fetch_assoc()) {
                            ?>
                            <li data-filter=".<?= $row['slug'] ?>"><?= $row['name'] ?></li>
                            <?php
                        }
                        ?>
                    </ul>
                </div>
            </div>
        </div>
        <div class="row featured__filter">
            <script type="text/javascript">
                $(document).ready(function () {
                    // Sự kiện click vào thương hiệu
                    $(".featured__controls ul li").click(function () {
                        var slug = $(this).data("filter").substring(1); // Lấy slug từ data-filter
                        if (slug === "") slug = "*";
                        $.ajax({
                            url: "indexload.php",
                            type: "GET",
                            data: { slug: slug },
                            success: function (response) {
                                console.log(response);
                                $(".featured__filter").html(response);
                            },
                            error: function () {
                                alert("Không thể tải sản phẩm!");
                            },
                        });
                    });
                });

            </script>
            <?php
            include "indexload.php";
            ?>
        </div>
    </div>
</section>
<!-- Featured Section End -->

<!-- Banner Begin -->
<div class="banner">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6">
                <div class="banner__pic">
                    <img src="../images/test1.png" alt="" width="500px">
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6">
                <div class="banner__pic">
                    <img src="../images/test2.png" alt="" width="500px">
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Banner End -->


<!-- Blog Section Begin -->
<section class="from-blog spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-title from-blog__title">
                    <h2>Tin tức</h2>
                </div>
            </div>
        </div>
        <div class="row">
            <?php
            include "../connect/connect.php";
            $sql = "SELECT * FROM tintuc ORDER BY created DESC LIMIT 0,3";
            $result = mysqli_query($conn, $sql);
            while ($row = $result->fetch_assoc()) {
                ?>
                <div class="col-lg-4 col-md-4 col-sm-6">
                    <div class="blog__item">
                        <div class="blog__item__pic">
                            <img src="../images/<?= $row['hinhanhtt'] ?>" alt="" height="300px">
                        </div>
                        <div class="blog__item__text">
                            <ul>
                                <li><i class="fa fa-calendar-o"></i> <?= $row['created'] ?></li>
                                <li><i class="fa fa-comment-o"></i> 5</li>
                            </ul>
                            <h5><a href="tintuc.php?id=<?= $row['id'] ?>"><?= $row['tieude'] ?></a></h5>
                            <p><?= $row['tomtat'] ?></p>
                        </div>
                    </div>
                </div>
                <?php
            }
            ?>
        </div>
    </div>
</section>
<!-- Blog Section End -->
<?php
include "component/footer.php";
?>