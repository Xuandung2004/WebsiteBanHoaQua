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
            <h4>Đơn đã đặt</h4>
            <!-- <form action="#"> -->
            <div class="row">

                <div class="col-lg-12 col-md-12">
                    <div class="checkout__order">
                        <div class="checkout__order__products">Đơn đã đặt</div>
                        <table class="table">
                            <thead>
                                <th>STT</th>
                                <th>Ngày đặt</th>
                                <th>Tổng tiền</th>
                                <th>Chi tiết</th>
                            </thead>
                            <tbody>
                                <?php
                                $nguoidung = $_SESSION['nguoidung'];// id của người dùng theo bảng nguoidung
                                $idnd = $_SESSION['nd_id'];
                                // dùng $idnd để lấy bảng nha
                                $sql = "SELECT * FROM donhang WHERE id=$idnd";
                                $result = mysqli_query($conn, $sql);
                                $stt = 0;
                                while ($row = $result->fetch_assoc()) {
                                    $stt++;
                                    ?>
                                    <tr>
                                        <td><?= $stt ?></td>
                                        <td><?= $row['ngaydat'] ?></td>
                                        <td><?= number_format($row['tongtien'], 0, '', '.') . ' VND' ?></td>

                                        <td>
                                            <a href="chitietdonnd.php?id=<?= $row['madon'] ?>"><button
                                                    class="btn btn-success">Xem chi tiết</button></a>
                                        </td>
                                    </tr>

                                    </tr>
                                    <?php
                                }
                                ?>
                            </tbody>
                        </table>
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