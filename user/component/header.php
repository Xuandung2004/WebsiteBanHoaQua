<?php
session_set_cookie_params(604800);
session_start();
// Kiểm tra xem có session['nguoidung'] không
// Nếu có thì đăng nhập bình thường
// Nếu không gán giá trị mặc định để cho người dùng có thể xem và thêm giỏ hàng nhưng k thể đặt hàng
if (!isset($_SESSION['nguoidung'])) {
    $_SESSION['nguoidung']['ten'] = 'Đăng nhập ngay';
    $_SESSION['nd_id'] = 0;
}
?>
<!DOCTYPE html>
<html lang="zxx">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="Ogani Template">
    <meta name="keywords" content="Ogani, unica, creative, html">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>TFruits25 </title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200;300;400;600;900&display=swap" rel="stylesheet">

    <!-- Css Styles -->
    <link rel="stylesheet" href="css/bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="css/font-awesome.min.css" type="text/css">
    <link rel="stylesheet" href="css/elegant-icons.css" type="text/css">
    <link rel="stylesheet" href="css/nice-select.css" type="text/css">
    <link rel="stylesheet" href="css/jquery-ui.min.css" type="text/css">
    <link rel="stylesheet" href="css/owl.carousel.min.css" type="text/css">
    <link rel="stylesheet" href="css/slicknav.min.css" type="text/css">
    <link rel="stylesheet" href="css/style.css" type="text/css">
</head>

<body>
    <!-- Page Preloder -->
    <div id="preloder">
        <div class="loader"></div>
    </div>

    <!-- Humberger Begin -->
    <div class="humberger__menu__overlay"></div>
    <div class="humberger__menu__wrapper">
        <div class="humberger__menu__logo">
            <a href="#"><img src="img/logo.png" alt=""></a>
        </div>
        <div class="humberger__menu__cart">
            <ul>
                <li><a href="#"><i class="fa fa-heart"></i> <span>10</span></a></li>
                <li><a href="#"><i class="fa fa-shopping-bag"></i><span>10</span></a></li>
            </ul>
            <div class="header__cart__price">item: <span>$200.000</span></div>
        </div>
        <div class="humberger__menu__widget">
            <div class="header__top__right__language">
                <img src="img/language.png" alt="">
                <div>English</div>
                <span class="arrow_carrot-down"></span>
                <ul>
                    <li><a href="#">Spanis</a></li>
                    <li><a href="#">English</a></li>
                </ul>
            </div>
            <div class="header__top__right__auth">
                <a href="../admin/dangnhap.php"><i class="fa fa-user"></i> Đăng xuất</a>
            </div>
        </div>
        <nav class="humberger__menu__nav mobile-menu">
            <ul>
                <li class="active"><a href="index.php">Home</a></li>
                <li><a href="shop.php">Shop</a></li>
                <li><a href="#">Pages</a>
                    <ul class="header__menu__dropdown">
                        <li><a href="./shop-details.html">Shop Details</a></li>
                        <li><a href="./shoping-cart.html">Shoping Cart</a></li>
                        <li><a href="./checkout.html">Check Out</a></li>
                        <li><a href="./blog-details.html">Blog Details</a></li>
                    </ul>
                </li>
                <li><a href="./blog.html">Blog</a></li>
                <li><a href="./contact.html">Contact</a></li>
            </ul>
        </nav>
        <div id="mobile-menu-wrap"></div>
        <div class="header__top__right__social">
            <a href="#"><i class="fa fa-facebook"></i></a>
            <a href="#"><i class="fa fa-twitter"></i></a>
            <a href="#"><i class="fa fa-linkedin"></i></a>
            <a href="#"><i class="fa fa-pinterest-p"></i></a>
        </div>
        <div class="humberger__menu__contact">
            <ul>
                <li><i class="fa fa-envelope"></i>Nhom1@yahoo.com</li>
                <li>
                    <?php
                    $nguoidung = $_SESSION['nguoidung'];
                    echo $nguoidung['ten'];
                    ?>
                </li>
            </ul>
        </div>
    </div>
    <!-- Humberger End -->

    <!-- Header Section Begin -->
    <header class="header">
        <div class="header__top">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 col-md-6">
                        <div class="header__top__left">
                            <ul>
                                <li><i class="fa fa-envelope"></i>Nhom1@yahoo.com</li>
                                <li>
                                    <?php
                                    $nguoidung = $_SESSION['nguoidung'];
                                    // Nếu chưa đăng nhập thì cho đăng nhập
                                    if ($nguoidung['ten'] == 'Đăng nhập ngay') {
                                        ?>
                                        <a href="../admin/dangnhap.php"><?= $nguoidung['ten'] ?></a>
                                        <?php
                                    }
                                    // Nếu đăng nhập rồi thì hiển thị thê người dùng
                                    else {
                                        echo $nguoidung['ten'];
                                    }
                                    ?>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                        <div class="header__top__right">
                            <div class="header__top__right__social">
                                <a href="#"><i class="fa fa-facebook"></i></a>
                                <a href="#"><i class="fa fa-twitter"></i></a>
                                <a href="#"><i class="fa fa-linkedin"></i></a>
                                <a href="#"><i class="fa fa-pinterest-p"></i></a>
                            </div>
                            <div class="header__top__right__language">
                                <img src="../images/tiengviet1.png" alt="" style="width:30px">
                                <div>Tiếng Việt</div>
                                <span class="arrow_carrot-down"></span>
                                <ul>
                                    <li><a href="#">Tiếng việt</a></li>
                                    <li><a href="#">English</a></li>
                                </ul>
                            </div>
                            <div class="header__top__right__auth">
                                <a href="dangxuatnd.php"><i class="fa fa-user"></i> Đăng xuất</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-lg-3">
                    <div class="header__logo">
                        <a href="index.php"><img src="../images/logohq.png" alt="" style="width: 200px;"></a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <nav class="header__menu">
                        <ul>
                            <li class="active"><a href="index.php">Trang chủ</a></li>
                            <li><a href="shop.php">Cửa hàng</a></li>
                            <!-- <li><a href="#">Pages</a>
                                <ul class="header__menu__dropdown">
                                    <li><a href="./shop-details.html">Shop Details</a></li>
                                    <li><a href="./shoping-cart.html">Shoping Cart</a></li>
                                    <li><a href="./checkout.html">Check Out</a></li>
                                    <li><a href="./blog-details.html">Blog Details</a></li>
                                </ul>
                            </li> -->
                            <li><a href="tintucdm.php">Tin tức</a></li>
                            <li><a href="dsdon.php?id=<?= $_SESSION['nd_id'] ?>">Lịch sử</a></li>
                        </ul>
                    </nav>
                </div>
                <div class="col-lg-3">
                    <div class="header__cart">
                        <ul>
                            <li><a href="#"><i class="fa fa-heart"></i> <span>1</span></a></li>
                            <li><a href="giohang.php"><i class="fa fa-shopping-bag"></i> <span>
                                        <?php
                                        // Đếm số lượng có trong giỏ hàng và số tiền phải thanh toán hiện tại
                                        $idnd = $_SESSION['nd_id'];
                                        $cart = [];
                                        if (isset($_SESSION['cart'][$idnd])) {
                                            $cart = $_SESSION['cart'][$idnd];
                                        }
                                        $count = 0;
                                        $tongtien = 0;
                                        foreach ($cart as $item) {
                                            $count += $item['soluong'];
                                            $tongtien += $item['soluong'] * $item['giaban'];
                                        }
                                        echo $count;
                                        ?>
                                    </span></a></li>
                        </ul>
                        <div class="header__cart__price">Tổng:
                            <span><?= number_format($tongtien, 0, '', '.') . " VND" ?></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="humberger__open">
                <i class="fa fa-bars"></i>
            </div>
        </div>
    </header>
    <!-- Header Section End -->

    <!-- Hero Section Begin -->
    <?php
    // kiểm tra để sổ ra danh mục thương hiệu hay không
    if ($homepage) {
        echo '<section class="hero">';
    } else {
        echo '<section class="hero hero-normal">';
    }
    ?>
    <!-- <section class="hero"> -->
    <div class="container">
        <div class="row">
            <div class="col-lg-3">
                <div class="hero__categories">
                    <div class="hero__categories__all">
                        <i class="fa fa-bars"></i>
                        <span>Các danh mục</span>
                    </div>
                    <ul>
                        <?php
                        include "../connect/connect.php";
                        $sql = "SELECT * FROM thuonghieu ORDER BY name";
                        $result = mysqli_query($conn, $sql);
                        while ($row = $result->fetch_assoc()) {
                            ?>
                            <li><a href="#"><?= $row['name'] ?></a></li>

                            <?php
                        }
                        ?>
                        <!-- <li><a href="#">Fresh Meat</a></li>
                            <li><a href="#">Vegetables</a></li>
                            <li><a href="#">Fruit & Nut Gifts</a></li>
                            <li><a href="#">Fresh Berries</a></li>
                            <li><a href="#">Ocean Foods</a></li>
                            <li><a href="#">Butter & Eggs</a></li>
                            <li><a href="#">Fastfood</a></li>
                            <li><a href="#">Fresh Onion</a></li>
                            <li><a href="#">Papayaya & Crisps</a></li>
                            <li><a href="#">Oatmeal</a></li>
                            <li><a href="#">Fresh Bananas</a></li> -->
                    </ul>
                </div>
            </div>
            <div class="col-lg-9">
                <div class="hero__search">
                    <div class="hero__search__form">
                        <form action="timkiem.php" method="post">
                            <div class="hero__search__categories">
                                <a href="timkiem.php?tukhoa=" style="color:black">Tất cả</a>
                                <!-- Tất cả -->
                                <span class="arrow_carrot-down"></span>
                            </div>
                            <input type="text" name="tukhoa">
                            <button type="submit" class="site-btn">Tìm kiếm</button>
                        </form>
                    </div>
                    <div class="hero__search__phone">
                        <div class="hero__search__phone__icon">
                            <i class="fa fa-phone"></i>
                        </div>
                        <div class="hero__search__phone__text">
                            <h5>+11 11.111.111</h5>
                            <span>Hỗ trợ 24/7</span>
                        </div>
                    </div>
                </div>
                <?php
                if ($homepage) {
                    ?>
                    <div class="hero__item set-bg" data-setbg="../images/nen.png">
                        <div class="hero__text">
                            <span style="color:white">Organic Fruits</span>
                            <h2 style="color:blueviolet">Hoa quả <br />tươi mới</h2>
                            <p style="color:white">Giao hàng nhanh chóng và miễn phí</p>
                            <a href="shop.php" class="primary-btn">MUA NGAY</a>
                        </div>
                    </div>
                    <?php
                }
                ?>
            </div>
        </div>
    </div>
    </section>
    <!-- Hero Section End -->