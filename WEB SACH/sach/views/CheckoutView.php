<?php 
  // dùng layout trong site của bạn
  $this->fileLayout = "LayoutTrangTrong.php"; 
  $cart = $_SESSION['cart'] ?? [];
  $today = date('Y-m-d');
?>
<div class="container" style="margin-top:30px; background:#fff; padding:20px; border:1px solid #e1e1e1">
  <h2 style="color:#CF111A; font-size:22px; margin-bottom:15px;">Thanh toán</h2>

  <?php if(!empty($_SESSION['errors'])): ?>
    <div class="alert alert-danger">
      <?php foreach($_SESSION['errors'] as $e) echo "<div>$e</div>"; unset($_SESSION['errors']); ?>
    </div>
  <?php endif; ?>

  <?php if(empty($cart)): ?>
    <p>Giỏ hàng trống. <a href="index.php">Tiếp tục mua hàng</a></p>
  <?php else: ?>
    <form method="post" action="index.php?controller=cart&action=place">
      <div class="row">
        <div class="col-md-6">
          <div class="form-group"><label>Họ và Tên</label>
            <input name="full_name" class="form-control" required
              value="<?php echo htmlspecialchars($_SESSION['customer_name'] ?? ''); ?>">
          </div>
          <div class="form-group"><label>Địa chỉ</label>
            <input name="address" class="form-control" required
              value="<?php echo htmlspecialchars($_SESSION['customer_address'] ?? ''); ?>">
          </div>
          <div class="form-group">
              <label>Điện thoại</label>
              <input
                type="tel"
                name="phone"
                class="form-control"
                required
                pattern="^0\d{9}$"
                minlength="10"
                maxlength="10"
                title="Số điện thoại phải bắt đầu bằng 0 và gồm đúng 10 chữ số"
                inputmode="numeric"
                aria-required="true"
                oninvalid="this.setCustomValidity(
                  this.value.trim()===''
                    ? 'Vui lòng nhập số điện thoại'
                    : 'Số điện thoại phải bắt đầu bằng 0 và gồm đúng 10 chữ số'
                )"
                oninput="this.setCustomValidity('')"
                value="<?php echo htmlspecialchars($_SESSION['customer_phone'] ?? ''); ?>"
              >
            </div>

          <div class="form-row">
            <div class="col">
              <label>Ngày mua</label>
              <input class="form-control" value="<?php echo $today; ?>" disabled>
            </div>
            <div class="col">
              <label>Tổng tiền</label>
              <input class="form-control" value="<?php echo number_format($this->cartTotal()); ?>₫" disabled>
            </div>
          </div>
          <button type="submit" class="btn btn-success" style="margin-top:15px;">Đặt hàng</button>
          <a href="index.php?controller=cart" class="btn btn-light" style="margin-top:15px;">Quay lại giỏ</a>
        </div>

        <div class="col-md-6">
          <h4>Sản phẩm</h4>
          <table class="table table-bordered">
            <thead><tr><th>Tên</th><th>Giá</th><th>SL</th><th>Thành tiền</th></tr></thead>
            <tbody>
              <?php foreach($cart as $p): 
                $gia = $p['price'] - ($p['price']*$p['discount'])/100;
              ?>
              <tr>
                <td><?php echo htmlspecialchars($p['name']); ?></td>
                <td><?php echo number_format($gia); ?>₫</td>
                <td><?php echo (int)$p['number']; ?></td>
                <td><?php echo number_format($gia*$p['number']); ?>₫</td>
              </tr>
              <?php endforeach; ?>
              <tr>
                <td colspan="3" style="text-align:right"><b>Tổng</b></td>
                <td><b><?php echo number_format($this->cartTotal()); ?>₫</b></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </form>
  <?php endif; ?>
</div>
