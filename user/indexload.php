<?php
include "../connect/connect.php";

// Lấy thương hiệu từ yêu cầu AJAX
$slug = isset($_GET['slug']) ? $_GET['slug'] : '*';

// Xây dựng câu lệnh SQL
if ($slug == '*') {
    $sql = "SELECT sanpham.id, sanpham.ten, hinhanh, giaban, giagoc, thuonghieu.slug 
            FROM sanpham, thuonghieu 
            WHERE sanpham.thuonghieu = thuonghieu.name 
            LIMIT 4";
} else {
    $sql = "SELECT sanpham.id, sanpham.ten, hinhanh, giaban, giagoc, thuonghieu.slug 
            FROM sanpham, thuonghieu 
            WHERE sanpham.thuonghieu = thuonghieu.name 
            AND thuonghieu.slug = '$slug' 
            LIMIT 4";
}

$result = mysqli_query($conn, $sql);

// Xuất dữ liệu
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        ?>
        <div class="col-lg-3 col-md-4 col-sm-6 mix <?= $row['slug'] ?>">
            <div class="featured__item">
                <div class="featured__item__pic set-bg" data-setbg="../images/<?= $row['hinhanh'] ?>"
                    style="background-image: url(../images/<?= $row['hinhanh'] ?>);">
                    <ul class="featured__item__pic__hover">
                        <li><a href="#"><i class="fa fa-heart"></i></a></li>
                        <li><a href="#"><i class="fa fa-retweet"></i></a></li>
                        <li><a href="add1giohang.php?id=<?= $row['id'] ?>&ten=<?= $row['ten'] ?>&giaban=<?= $row['giaban'] ?>">
                                <i class="fa fa-shopping-cart"></i></a>
                        </li>
                    </ul>
                </div>
                <div class="featured__item__text">
                    <h6><a href="shopdetail.php?id=<?= $row['id'] ?>"><?= $row['ten'] ?></a></h6>
                    <h5><?= number_format($row['giaban'], 0, '', '.') . ' VND' ?></h5>
                </div>
            </div>
        </div>
        <?php
    }
}
?>