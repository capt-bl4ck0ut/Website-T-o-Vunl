<?php 
  // dùng layout trang trong
  $this->fileLayout = "LayoutTrangTrong.php";
?>
<section class="account-page my-3">
  <div class="container">
    <div class="page-content bg-white">
      <div class="account-page-tab-content m-4">
        <nav>
          <div class="nav nav-tabs" id="nav-tab" role="tablist">
            <a class="nav-item nav-link active" id="nav-taikhoan-tab" data-toggle="tab"
               href="#nav-taikhoan" role="tab" aria-controls="nav-home" aria-selected="true">
              Danh sách đơn hàng của bạn
            </a>
          </div>
        </nav>

        <div class="tab-content">
          <div style="margin-top:20px;padding:0!important" class="tab-pane fade show active pl-4"
               id="nav-taikhoan" role="tabpanel" aria-labelledby="nav-taikhoan-tab">
            <div class="donhang-table">
              <table class="m-auto">
                <tr>
                  <th>Tên khách hàng</th>
                  <th>Số điện thoại</th>
                  <th>Địa chỉ nhận hàng</th>
                  <th>Ngày mua</th>
                  <th>Tổng tiền</th>
                  <th>Trạng thái đơn hàng</th>
                  <th>Chi tiết / Thao tác</th>
                </tr>

                <?php foreach ($data as $rows): ?>
                  <tr>
                    <!-- LẤY TỪ BẢNG orders -->
                    <td><?= htmlspecialchars($rows->receiver_name) ?></td>
                    <td><?= htmlspecialchars($rows->receiver_phone) ?></td>
                    <td><?= htmlspecialchars($rows->receiver_address) ?></td>

                    <td><?= date("d/m/Y", strtotime($rows->date)) ?></td>
                    <td><?= number_format($rows->price) ?> VNĐ</td>

                    <td>
                      <?php
                        if ((int)$rows->hot === 1)          echo "Đã nhận";
                        else if ((int)$rows->status === 4)  echo "Đã hủy";
                        else if ((int)$rows->status === 3)  echo "Đang giao hàng";
                        else if ((int)$rows->status === 2)  echo "Đã xác nhận";
                        else if ((int)$rows->status === 1)  echo "Đã giao hàng";
                        else                                echo "Chờ xác nhận";
                      ?>
                    </td>

                    <td style="text-align:center;">
                    <?php if ((int)$rows->status === 0): ?>
                          <a class="label label-danger"
                            onclick="return confirm('Hủy đơn này?');"
                            href="index.php?controller=orders&action=cancel&id=<?php echo (int)$rows->id; ?>">
                            Hủy đơn
                          </a>&nbsp;
                      <?php endif; ?>

                      <?php if ((int)$rows->hot === 0 && (int)$rows->status === 3): // chỉ khi đã giao ?>
                          <a class="label label-info"
                            onclick="return confirm('Xác nhận đã nhận hàng?');"
                            href="index.php?controller=orders&action=delivery1&id=<?php echo (int)$rows->id; ?>">
                            Đã nhận
                          </a>&nbsp;
                      <?php endif; ?>

                      <a class="label label-success"
                        href="index.php?controller=orders&action=detail&id=<?php echo (int)$rows->id; ?>">
                        Chi tiết
                      </a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
