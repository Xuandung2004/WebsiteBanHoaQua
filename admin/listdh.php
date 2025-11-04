<?php
include "includes/header.php";
?>
<!-- <div>
    <h2>Danh sách thương hiệu </h2>
</div> -->
<!-- DataTales Example -->
  <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Danh sách đơn hàng    </h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>STT</th>
                                            <th>Người đặt</th>
                                            <th>Tổng tiền</th>
                                            <th>Ngày đặt</th>
                                            <th>Thao tác</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th>STT</th>
                                            <th>Người đặt</th>
                                            <th>Tổng tiền</th>
                                            <th>Ngày đặt</th>
                                            <th>Thao tác</th>
                                        </tr>
                                    </tfoot>
                                   <tbody>
                                   <?php
                                        include "../connect/connect.php";
                                        $sql="SELECT * FROM donhang ORDER BY ngaydat";
                                        $result=mysqli_query($conn, $sql);
                                        $stt=0;
                                        if($result->num_rows>0){
                                        while($row=$result->fetch_assoc()){
                                            $stt++;
                                     ?>
                                     <tr>
                                       <td><?=$stt?></td>
                                       <td><?=$row['ho'].' '.$row['ten']?></td>
                                       <td><?=number_format($row['tongtien'], 0, '', '.')." VND"?></td>
                                       <td><?=$row['ngaydat']?></td>
                                       <td>
                                        <a href="chitietdonad.php?id=<?=$row['madon']?>"><button type="button" class="btn btn-secondary">Xem chi tiết</button></a>
                                        <!-- <button type="button" class="btn btn-danger" onclick="xoa(<?=$row['madon']?>)">Xóa đơn</button> -->
                                       </td>
                                    </tr>
                                    <?php
                                      }
                                    }
                                     mysqli_close($conn);
                                       ?> 
                                   </tbody>
                                </table>
                                <script type="text/javascript">
                                    function xoa(id){
                                      var lt=confirm("Bạn có chắc muốn xóa sản phẩm này không?");
                                      if(lt){
                                        window.location.href='xoadonad.php?id='+id;
                                      } 
                                    }
                                </script>
                            </div>
                        </div>
                    </div>
<?php
include "includes/footer.php";
?>