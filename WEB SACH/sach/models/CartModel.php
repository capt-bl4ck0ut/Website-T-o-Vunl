<?php
	trait CartModel{		
		public function cartAdd($id){
		    if(isset($_SESSION['cart'][$id])){
		        //nếu đã có sp trong giỏ hàng thì số lượng lên 1
		        $_SESSION['cart'][$id]['number']++;
		    } else {
		        //lấy thông tin sản phẩm từ CSDL và lưu vào giỏ hàng
		        //---
		        //PDO
		        $conn = Connection::getInstance();
		        $query = $conn->prepare("select * from products where id=:id");
		        $query->execute(array("id"=>$id));
		        $query->setFetchMode(PDO::FETCH_OBJ);
		        $product = $query->fetch();
		        //---
		        
		        $_SESSION['cart'][$id] = array(
		            'id' => $id,
		            'name' => $product->name,
		            'photo' => $product->photo,
		            'number' => 1,
		            'price' => $product->price,
		            'discount' => $product->discount
		        );
		    }
		}
		public function cartAddWithNumber($id,$quantity){
		    if(isset($_SESSION['cart'][$id])){
		        //nếu đã có sp trong giỏ hàng thì số lượng lên 1
		        $_SESSION['cart'][$id]['number'] += $quantity;
		    } else {
		        //lấy thông tin sản phẩm từ CSDL và lưu vào giỏ hàng
		        //$product = db::get_one("select * from products where id=$id");
		        //---
		        //PDO
		        $conn = Connection::getInstance();
		        $query = $conn->prepare("select * from products where id=:id");
		        $query->execute(array("id"=>$id));
		        $query->setFetchMode(PDO::FETCH_OBJ);
		        $product = $query->fetch();
		        //---
		        
		        $_SESSION['cart'][$id] = array(
		            'id' => $id,
		            'name' => $product->name,
		            'photo' => $product->photo,
		            'number' => $quantity,
		            'price' => $product->price,
		            'discount' => $product->discount
		        );
		    }
		}
		/**
		 * Cập nhật số lượng sản phẩm
		 * @param int
		 * @param int
		 */
		public function cartUpdate($id, $number){
		    if($number==0){
		        //xóa sp ra khỏi giỏ hàng
		        unset($_SESSION['cart'][$id]);
		    } else {
		        $_SESSION['cart'][$id]['number'] = $number;
		    }
		}
		/**
		 * Xóa sản phẩm ra khỏi giỏ hàng
		 * @param int
		 */
		public function cartDelete($id){
		    unset($_SESSION['cart'][$id]);
		}
		/**
		 * Tổng giá trị giỏ hàng
		 */
		public function cartTotal(){
		    $total = 0;
		    foreach($_SESSION['cart'] as $product){
		        $total += ($product['price']-$product['price']*$product['discount']/100) * $product['number'];
		    }
		    return $total;
		}
		/**
		 * Số sản phẩm có trong giỏ hàng
		 */
		public function cartNumber(){
		    $number = 0;
		    foreach($_SESSION['cart'] as $product){
		        $number += $product['number'];
		    }
		    return $number;
		}
		/**
		 * Danh sách sản phẩm trong giỏ hàng
		 */
		public function cartList(){
		    return $_SESSION['cart'];
		}
		/**
		 * Xóa giỏ hàng
		 */
		public function cartDestroy(){
		    $_SESSION['cart'] = array();
		}
		//=============
		//checkout
		// public function cartCheckOut(){
		// 	$conn = Connection::getInstance();			
		// 	//lay id vua moi insert
		// 	$customer_id = $_SESSION["customer_id"];
		// 	//---
		// 	//---
		// 	//insert ban ghi vao orders, lay order_id vua moi insert
		// 	//lay tong gia cua gio hang
		// 	$price = $this->cartTotal();
		// 	$query = $conn->prepare("insert into orders set customer_id=:customer_id, date=now(),price=:price");
		// 	$query->execute(array("customer_id"=>$customer_id,"price"=>$price));
		// 	//lay id vua moi insert
		// 	$order_id = $conn->lastInsertId();
		// 	//---
		// 	//duyet cac ban ghi trong session array de insert vao orderdetails
		// 	foreach($_SESSION["cart"] as $product){
		// 		$query = $conn->prepare("insert into orderdetails set order_id=:order_id, product_id=:product_id, price=:price, quantity=:quantity");
		// 		$query->execute(array("order_id"=>$order_id,"product_id"=>$product["id"],"price"=>$product["price"],"quantity"=>$product["number"]));
		// 	}
		// 	//xoa gio hang
		// 	unset($_SESSION["cart"]);
		// }
		//=============
		//=============
//checkout
public function cartCheckOut(){
    $conn = Connection::getInstance();

    // Nếu giỏ rỗng thì thoát
    if (empty($_SESSION["cart"])) {
        return false;
    }

    // Lấy dữ liệu người nhận từ form
    $receiver_name    = trim($_POST['full_name']  ?? '');
    $receiver_address = trim($_POST['address']    ?? '');
    $receiver_phone   = trim($_POST['phone']      ?? '');

    // Validate rất cơ bản (bạn có thể bổ sung)
    if ($receiver_name === '' || $receiver_address === '' || !preg_match('/^[0-9\+\-\s]{8,15}$/', $receiver_phone)) {
        $_SESSION['errors'] = ['Vui lòng nhập đúng Họ tên/Địa chỉ/SĐT'];
        return false;
    }

    // Lấy id user (nếu có đăng nhập)
    $customer_id = $_SESSION["customer_id"] ?? 0;

    // Tổng tiền (đã tính discount giống cartTotal())
    $price = $this->cartTotal();

    // Tạo đơn: status=0 (chờ xác nhận)
    $query = $conn->prepare("
        insert into orders 
        set customer_id=:customer_id, receiver_name=:receiver_name, receiver_address=:receiver_address, receiver_phone=:receiver_phone, date=now(), price=:price, status=0
    ");
    $query->execute([
        "customer_id"      => $customer_id,
        "receiver_name"    => $receiver_name,
        "receiver_address" => $receiver_address,
        "receiver_phone"   => $receiver_phone,
        "price"            => $price
    ]);

    // Lấy order_id vừa insert
    $order_id = $conn->lastInsertId();

    // Insert chi tiết
    foreach($_SESSION["cart"] as $product){
        $q = $conn->prepare("insert into orderdetails set order_id=:order_id, product_id=:product_id, price=:price, quantity=:quantity");
        $q->execute([
            "order_id"   => $order_id,
            "product_id" => $product["id"],
            "price"      => $product["price"],
            "quantity"   => $product["number"]
        ]);
    }

    // Xóa giỏ
    unset($_SESSION["cart"]);
    // Lưu sđt vừa đặt để tìm đơn (nếu chưa đăng nhập)
    $_SESSION['last_checkout_phone'] = $receiver_phone;

    return true;
}
//=============

	}	
?>