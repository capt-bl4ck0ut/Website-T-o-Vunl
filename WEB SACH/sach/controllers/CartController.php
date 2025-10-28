<?php
    include "models/CartModel.php";
    class CartController extends Controller {
        use CartModel;
        public function __construct() {
            //nếu giỏ hàng chưa tồn tại thì khởi tạo nó
            if(isset($_SESSION["cart"]) == false) 
                $_SESSION['cart'] = array();
        }
        //hiển thị ds các sản phẩm trong giỏ hàng
        public function index() {
            $this->loadView("CartView.php");
        }
        //thêm sp vào giỏ hàng
        public function create() {
            $id = isset($_GET["id"]) ? $_GET["id"] : 0;
            //gọi hàm trong model
            $this->cartAdd($id);
            header("location:index.php?controller=cart");
        }
        //xóa sp khỏi giỏ hàng
        public function delete() {
            $id = isset($_GET["id"]) ? $_GET["id"] : 0;
            //gọi hàm trong model
            $this->cartDelete($id);
            header("location:index.php?controller=cart");
        }
        //xóa tất cả các sản phẩm khỏi giỏ hàng
        public function destroy() {
            //gọi hàm trong model
            $this->cartDestroy();
            header("location:index.php?controller=cart");
        }
        //cập nhật số lượng sản phẩm
        public function update() {
            foreach($_SESSION["cart"] as $product) {
                $name = "product_".$product["id"];
                $number = $_POST[$name];
                $this->cartUpdate($product["id"],$number);
            }
            header("location:index.php?controller=cart");
        }
        //thanh toán giỏ hàng
        // public function checkout() {
        //     //kiểm tra nếu user chưa đăng nhập thì yêu cầu đăng nhập 
        //     if(isset($_SESSION["customer_email"]) == false) 
        //         header("location:index.php?controller=account&action=login");
        //     else {
        //         //gọi hàm cartCheckOut trong model
        //         $this->cartCheckOut();
        //         header("location:index.php?controller=cart");
        //     }
        // }
        //thanh toán: hiển thị trang điền thông tin + xem lại giỏ
public function checkout() {
    // yêu cầu đăng nhập? nếu muốn cho khách lẻ cũng đặt, hãy bỏ khối dưới
    if(isset($_SESSION["customer_email"]) == false) {
        // vẫn cho xem checkout nếu bạn muốn:
        // $this->loadView("CheckoutView.php"); return;
        header("location:index.php?controller=account&action=login");
        return;
    }
    $this->loadView("CheckoutView.php");
}

// nhận form checkout và tạo đơn
public function place() {
    if($_SERVER['REQUEST_METHOD'] !== 'POST'){
        header("location:index.php?controller=cart&action=checkout");
        return;
    }
    $ok = $this->cartCheckOut();
    if($ok){
        // sau khi đặt, đưa khách tới trang theo dõi đơn
        header("location:index.php?controller=orders");
    } else {
        // có lỗi (thiếu họ tên/địa chỉ/sđt)
        header("location:index.php?controller=cart&action=checkout");
    }
}

    }
?>