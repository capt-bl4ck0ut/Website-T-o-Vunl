<?php 
  // Dùng layout admin
  $this->fileLayout = "Layout.php";

  // Lấy id đơn
  $orderId = isset($id) ? (int)$id : (int)($_GET['id'] ?? 0);

  // Lấy thông tin đơn hàng (header)
  $conn  = Connection::getInstance();
  $stmt  = $conn->prepare("
    SELECT id, date, price, status, hot,
           receiver_name, receiver_address, receiver_phone
    FROM orders
    WHERE id = :id
    LIMIT 1
  ");
  $stmt->execute([':id' => $orderId]);
  $order = $stmt->fetch(PDO::FETCH_OBJ);

  // Map: nếu controller truyền $data thay vì $items
  if (!isset($items) && isset($data)) { $items = $data; }
  if (!isset($items)) { $items = []; }

  function esc($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

  if (!$order){
    echo '<div class="container" style="margin-top:20px">
            <div class="alert alert-warning">Không tìm thấy đơn hàng.</div>
            <a href="#" onclick="history.go(-1);" class="btn btn-sm btn-secondary">Quay lại</a>
          </div>';
    return;
  }

  // Đường dẫn ảnh (admin/views -> assets)
  $publicImgBase = "../assets/upload/products/";              // cho <img src>
  $fsImgBase     = __DIR__ . "/../../assets/upload/products/"; // cho file_exists
?>
<div class="container">
  <div class="col-md-12">
    <!-- Thông tin đơn -->
    <div class="panel panel-default" style="margin-bottom:5px;">
      <div class="panel-heading" style="margin-top:30px;font-size:21px;margin-bottom:20px;background:#F5A623;width:250px;border-radius:23px;padding:10px;color:#fff;text-shadow:0 0 2px #000">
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
            <td style="background:#fff;"><?php echo number_format($order->price); ?> VNĐ</td>
          </tr>
        </table>
      </div>
      <div class="panel-footer">
        <a href="#" onclick="history.go(-1);" class="btn" style="background:#3daf2f;color:#fff">Quay lại</a>
      </div>
    </div>

    <!-- List products -->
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
          <?php if (!empty($items) && (is_array($items) || is_object($items))): ?>
            <?php foreach ($items as $it):
                  $product = $this->modelGetProduct($it->product_id);
                  $photo   = $product->photo ?? '';
                  $fsPath  = $fsImgBase . $photo;     // path thật trên máy
                  $srcPath = $publicImgBase . $photo; // path hiển thị web
            ?>
              <tr style="color:#000;background:#fff;">
                <td>
                  <?php if($product && $photo !== '' && file_exists($fsPath)): ?>
                    <img src="<?php echo esc($srcPath); ?>" style="width:100px;">
                  <?php endif; ?>
                </td>
                <td style="vertical-align:middle;"><?php echo esc($product->name ?? ''); ?></td>
                <td style="vertical-align:middle;">
                  <?php echo isset($product->price) ? number_format((int)$product->price) : '0'; ?> VNĐ
                </td>
                <td style="vertical-align:middle;text-align:center;">
                  <?php echo esc($product->discount ?? 0); ?>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
              <tr><td colspan="4" style="text-align:center;">Không có sản phẩm trong đơn này.</td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
