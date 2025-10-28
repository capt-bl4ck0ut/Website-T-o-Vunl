<?php 
  // dùng layout trang trong
  $this->fileLayout = "LayoutTrangTrong.php";

  // Nếu không có biến $order (controller chưa truyền) -> báo và thoát
  if (!isset($order) || !$order) {
    echo '<div class="container" style="margin-top:20px">
            <div class="alert alert-warning">Không tìm thấy đơn hàng.</div>
            <a href="index.php?controller=orders" class="btn btn-sm btn-secondary">Quay lại</a>
          </div>';
    return;
  }

  // nếu chưa có $items thì tự lấy từ orderdetails theo order_id
  if (!isset($items) || !is_array($items)) {
    $conn = Connection::getInstance();
    $stmt = $conn->prepare("SELECT * FROM orderdetails WHERE order_id = :oid");
    $stmt->execute([':oid' => (int)$order->id]);
    $items = $stmt->fetchAll(PDO::FETCH_OBJ);
  }

  // helper
  function esc($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
?>
<div class="container">
  <div class="col-md-12">
    <!-- Thông tin đơn hàng -->
    <div class="panel panel-default" style="margin-bottom:5px;">
      <div class="panel-heading" style="margin-top:30px;font-size:21px;margin-bottom:20px;background:#F5A623;width:208px;border-radius:23px;padding:10px;color:#fff;text-shadow:0 0 2px #000">
        Thông tin đơn hàng
      </div>
      <div class="panel-body">
        <table class="table table-bordered">
          <tr>
            <th style="width:150px;background:#fff;">Họ tên</th>
            <td style="background:#fff;"><?php echo esc($order->receiver_name); ?></td>
          </tr>
          <tr>
            <th style="background:#fff;">Địa chỉ</th>
            <td style="background:#fff;"><?php echo esc($order->receiver_address); ?></td>
          </tr>
          <tr>
            <th style="background:#fff;">Điện thoại</th>
            <td style="background:#fff;"><?php echo esc($order->receiver_phone); ?></td>
          </tr>
          <tr>
            <th style="background:#fff;">Ngày mua</th>
            <td style="background:#fff;"><?php echo date('d/m/Y', strtotime($order->date)); ?></td>
          </tr>
          <tr>
            <th style="background:#fff;">Tổng tiền</th>
            <td style="background:#fff;"><?php echo number_format((int)$order->price); ?> VNĐ</td>
          </tr>
        </table>
      </div>
      <div class="panel-footer">
        <a href="#" onclick="history.go(-1);" class="btn" style="background:#3daf2f;color:#fff">Quay lại</a>
      </div>
    </div>

    <!-- Danh sách sản phẩm: Photo | Name | Price | Discount -->
    <div class="panel panel-primary" style="border-color:#F36A5A !important;border-radius:5px;">
      <div class="panel-heading" style="margin-top:20px;font-size:21px;margin-bottom:20px;background:#F5A623;width:212px;border-radius:23px;padding:0 0 0 43px;color:#fff;text-shadow:0 0 2px #000;">
        List products
      </div>
      <div class="panel-body">
        <table class="table table-bordered table-hover" style="margin-bottom:30px;">
          <thead>
            <tr>
              <th style="width:100px;background:#fff;">Photo</th>
              <th style="background:#fff;">Name</th>
              <th style="width:140px;background:#fff;">Price</th>
              <th style="width:110px;background:#fff;">Discount</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($items as $it): 
                  // lấy thông tin sản phẩm
                  $product = $this->modelGetProduct($it->product_id);
            ?>
              <tr style="color:#000;background:#fff;">
                <td>
                  <?php if($product && !empty($product->photo) && file_exists("./assets/upload/products/".$product->photo)): ?>
                    <img src="./assets/upload/products/<?php echo esc($product->photo); ?>" style="width:100px;">
                  <?php endif; ?>
                </td>
                <td style="vertical-align:middle;"><?php echo esc($product->name ?? ''); ?></td>
                <td style="vertical-align:middle;">
                  <?php 
                    // hiển thị giá gốc của sản phẩm
                    echo isset($product->price) ? number_format((int)$product->price) : '0'; 
                  ?> VNĐ
                </td>
                <td style="vertical-align:middle;text-align:center;">
                  <?php echo esc($product->discount ?? 0); ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
