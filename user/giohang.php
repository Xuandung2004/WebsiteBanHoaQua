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
                    <h2>Giỏ hàng</h2>
                    <div class="breadcrumb__option">
                        <a href="index.php">Trang chủ</a>
                        <span>Giỏ hàng</span>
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
            <h4>Giỏ hàng</h4>
            <!-- <form action="#"> -->
            <div class="row">

                <div class="col-lg-12 col-md-12">
                    <div class="checkout__order">
                        <div class="checkout__order__products">Sản phẩm <span>Tổng tiền</span></div>
                        <table class="table">
                            <thead>
                                <th>STT</th>
                                <th>Tên sản phẩm</th>
                                <th>Đơn giá</th>
                                <th>Số lượng</th>
                                <th>Thành tiền</th>
                                <th>Cập nhật</th>
                                <th>Xóa</th>
                            </thead>
                            <tbody>
                                <?php
                                $idnd = $_SESSION['nd_id'];
                                $tongtien = 0;
                                if (isset($_SESSION['cart'][$idnd])) {
                                    $cart = $_SESSION['cart'][$idnd];
                                    $stt = 0;
                                    foreach ($cart as $id => $item) {
                                        $stt++;
                                        $tongtien += $item['soluong'] * $item['giaban'];
                                        ?>
                                        <tr>
                                            <td><?= $stt ?></td>
                                            <td><?= $item['ten'] ?></td>
                                            <td><?= number_format($item['giaban'], 0, '', '.') ?></td>
                                            <td>
                                                <form action="capnhat.php?id=<?= $id ?>" method="post">
                                                    <div class="product__details__quantity">
                                                        <div class="quantity">
                                                            <div class="pro-qty">
                                                                <input type="text" value="<?= $item['soluong'] ?>">

                                                                <input type="hidden" value="<?= $item['soluong'] ?>"
                                                                    name="soluongnew">
                                                            </div>
                                                        </div>
                                                    </div>
                                            </td>
                                            <td><?= number_format($item['soluong'] * $item['giaban'], 0, '', '.') ?></td>
                                            <td>
                                                <a href=""><button class="btn btn-success">Y</button></a>
                                            </td>
                                            </form>
                                            <td>
                                                <a href="xoasptronggh.php?id=<?= $id ?>"><button
                                                        class="btn btn-danger">X</button></a>
                                            </td>
                                        </tr>

                                        </tr>
                                        <?php
                                    }
                                }
                                ?>
                            </tbody>
                        </table>
                        <div class="checkout__order__total">Tổng tiền
                            <span><?= number_format($tongtien, 0, '', '.') . " VND" ?></span></div>
                        <div class="d-flex justify-content-between">
                            <a href="shop.php" class="btn btn-primary">Mua tiếp</a>
                            <a href="donhang.php" class="btn btn-success">Đặt hàng</a>
                        </div>
                    </div>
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