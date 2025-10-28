<?php $this->fileLayout = "Layout.php"; ?>
<div class="col-md-12">
  <div class="panel panel-primary" style="border-color:#F36A5A;border-radius:5px;">
    <div class="panel-heading" style="background:#F36A5A;border-color:#F36A5A;">List orders</div>
    <div class="panel-body">
      <table class="table table-bordered table-hover">
        <tr>
          <th>Họ và tên</th>
          <th>Địa chỉ</th>
          <th>Điện thoại</th>
          <th>Ngày mua</th>
          <th>Giá</th>
          <th style="width:160px;">Trạng thái</th>
          <th style="width:260px;">Thao tác</th>
        </tr>
        <?php foreach($data as $rows): ?>
        <tr style="color:#000;">
          <td><?= htmlspecialchars($rows->receiver_name) ?></td>
          <td><?= htmlspecialchars($rows->receiver_address) ?></td>
          <td><?= htmlspecialchars($rows->receiver_phone) ?></td>
          <td><?= date("d/m/Y", strtotime($rows->date)) ?></td>
          <td><?= number_format($rows->price) ?> VNĐ</td>
          <td>
            <?php
              if ((int)$rows->hot === 1)          echo "Thành công";
              else if ((int)$rows->status === 4)  echo "Đã hủy";
              else if ((int)$rows->status === 3)  echo "Đang giao hàng";
              else if ((int)$rows->status === 2)  echo "Đã xác nhận";
              else if ((int)$rows->status === 1)  echo "Đã giao hàng";
              else                                 echo "Chờ xác nhận";
            ?>
          </td>
          <td style="text-align:center;">
            <?php if ((int)$rows->hot === 0 && (int)$rows->status === 0): ?>
              <a class="label label-primary"
                 href="index.php?controller=orders&action=confirm&id=<?= $rows->id ?>">Xác nhận</a>
              &nbsp;
              <a class="label label-danger"
                 onclick="return confirm('Hủy đơn này?');"
                 href="index.php?controller=orders&action=cancel&id=<?= $rows->id ?>">Hủy</a>
              &nbsp;

            <?php elseif ((int)$rows->hot === 0 && (int)$rows->status === 2): ?>
              <!-- ĐÃ XÁC NHẬN -> Cho phép GIAO HÀNG (sang ĐANG GIAO) + HỦY -->
              <a class="label label-info"
                 href="index.php?controller=orders&action=ship&id=<?= $rows->id ?>">Giao hàng</a>
              &nbsp;
              <a class="label label-danger"
                 onclick="return confirm('Hủy đơn này?');"
                 href="index.php?controller=orders&action=cancel&id=<?= $rows->id ?>">Hủy</a>
              &nbsp;

            <?php elseif ((int)$rows->hot === 0 && (int)$rows->status === 3): ?>
              <!-- ĐANG GIAO: chờ khách bấm "Đã nhận" ở client -> hot=1 -->
              <!-- Không hiển thị nút “Đang giao” nữa, chỉ để xem chi tiết -->

            <?php endif; ?>

            <a class="label label-success"
               href="index.php?controller=orders&action=detail&id=<?= $rows->id ?>">Chi tiết</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </table>

      <style>.pagination{padding:0;margin:0}</style>
      <ul class="pagination">
        <li class="page-item"><a style="color:#F36A5A;" href="#" class="page-link">Trang</a></li>
        <?php for($i=1;$i<=$numPage;$i++): ?>
          <li class="page-item">
            <a style="color:#F36A5A;" href="index.php?controller=orders&p=<?= $i ?>" class="page-link"><?= $i ?></a>
          </li>
        <?php endfor; ?>
      </ul>
    </div>
  </div>
</div>
