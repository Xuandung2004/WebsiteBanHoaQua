<?php
$homepage = false;
include "component/header.php";
if ($_SESSION['nd_id'] < 1) {
    ?>
    <script type="text/javascript">
        alert("Bạn cần đăng nhập để đặt hàng");
        window.location.href = "../admin/dangnhap.php";
    </script>
<?php
}
// Lấy ra idnd bằng session vừa được đăng nhập bằng tk, mk
$idnd = $_SESSION['nd_id'];
// lấy ra Session['cart'] có id là idnd để lấy dữ liệu cũ trước đó
$cart = $_SESSION['cart'][$idnd];
if (empty($cart)) {
    ?>
    <script type="text/javascript">
        alert("Vui lòng thêm hàng vào giỏ");
        window.location.href = "shop.php";
    </script>
    <?php
    exit;
}
?>

<!-- Breadcrumb Section Begin -->
<section class="breadcrumb-section set-bg" data-setbg="../images/nen.png">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="breadcrumb__text">
                    <h2>Đặt hàng</h2>
                    <div class="breadcrumb__option">
                        <a href="./index.html">Trang chủ</a>
                        <span>Đặt hàng</span>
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
            <h4>Thông tin khách hàng</h4>
            <form action="xulydonhang.php" method="post">
                <div class="row">
                    <div class="col-lg-8 col-md-6">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="checkout__input">
                                    <p>Họ<span>*</span></p>
                                    <input type="text" name="ho" id="ho">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="checkout__input">
                                    <p>Tên<span>*</span></p>
                                    <input type="text" name="ten" id="ten">
                                </div>
                            </div>
                        </div>
                        <div class="checkout__input">
                            <p>Địa chỉ nhận<span>*</span></p>
                            <input type="text" class="checkout__input__add" name="dcnhan" id="dcnhan">
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="checkout__input">
                                    <p>Số điện thoại<span>*</span></p>
                                    <input type="text" name="sdt" id="sdt">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="checkout__input">
                                    <p>Email<span>*</span></p>
                                    <input type="text" name="email" id="email">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="checkout__order">
                            <h4>Đơn của bạn</h4>
                            <div class="checkout__order__products">Sản phẩm <span>Thành tiền</span></div>
                            <ul>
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
                                        <li><?= $item['ten'] ?><span><?= number_format($item['soluong'] * $item['giaban'], 0, '', '.') ?></span>
                                        </li>
                                        <?php
                                    }
                                }
                                ?>
                            </ul>
                            <input type="hidden" name="tongtien" id="tongtien" value="<?= $tongtien ?>">
                            <div class="checkout__order__total">Tổng tiền
                                <span><?= number_format($tongtien, 0, '', '.') . " VND" ?></span></span></div>
                            <button type="submit" class="site-btn">Đặt hàng</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
<!-- Checkout Section End -->

<?php
include "component/footer.php"
    ?>