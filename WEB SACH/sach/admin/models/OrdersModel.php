<?php 
	trait OrdersModel{
		//lay ve danh sach cac ban ghi
		public function modelRead($recordPerPage){
			//lay bien page truyen tu url
			$page = isset($_GET["p"])&& $_GET["p"] > 0 ? $_GET["p"]-1 : 0;
			//lay tu ban ghi nao
			$from = $page * $recordPerPage;
			//---
			//lay bien ket noi csdl
			$conn = Connection::getInstance();
			//thuc hien truy van
			$query = $conn->query("select * from orders order by id desc limit $from, $recordPerPage");
			//tra ve nhieu ban ghi
			return $query->fetchAll();
		}
		//tinh tong so ban ghi
		public function modelTotalRecord(){
			//lay bien ket noi csdl
			$conn = Connection::getInstance();
			//thuc hien truy van
			$query = $conn->query("select * from orders");
			//tra ve so luong ban ghi
			return $query->rowCount();
		}
		//lay ban ghi ho va ten
		public function modelGetCustomer($customer_id){
			//lay bien ket noi csdl
			$conn = Connection::getInstance();
			//thuc hien truy van
			$query = $conn->query("select * from customers where id=$customer_id");
			//tra ve mot ban ghi
			return $query->fetch();
		}
		//chi tiet don hang
		public function modelOrdersDetail($order_id){
        $conn = Connection::getInstance();
        $stmt = $conn->prepare("SELECT * FROM orderdetails WHERE order_id=:id");
        $stmt->execute([":id"=>(int)$order_id]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    	}
		public function modelGetProduct($product_id){
			//lay bien ket noi csdl
			$conn = Connection::getInstance();
			//thuc hien truy van
			$query = $conn->query("select * from products where id=$product_id");
			//tra ve nhieu ban ghi
			return $query->fetch();
		}
		 // ====== TRẠNG THÁI ======
    	// Xác nhận: 0 -> 2
		public function modelConfirm($id){
			$conn = Connection::getInstance();
			$conn->query("update orders set status = 2 where id = $id and status = 0");
		}
        //giao hàng
        public function modelDelivery($id) {
            //lay bien ket noi csdl
			$conn = Connection::getInstance();
            //thực hiện truy vấn
            $query = $conn->query("update orders set status = 1 where id=$id");
        }
		 // Hủy từ admin: chỉ cho hủy khi chưa giao (0 hoặc 2)
		public function modelCancel($id){
			$conn = Connection::getInstance();
			$conn->query("UPDATE orders SET status=4 WHERE id=".(int)$id." AND status IN (0,2)");
		}
		public function modelShip($id){
        $conn = Connection::getInstance();
        $stm  = $conn->prepare("UPDATE orders SET status = 3 WHERE id = :id");
        $stm->execute([':id' => (int)$id]);
    }
		public function shipping(){ // <-- MỚI
			$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
			$this->modelShipping($id);
			header("location:index.php?controller=orders");
    }
			public function modelCancelAdmin($id){
			$conn = Connection::getInstance();
			$conn->query("update orders set status = 4, cancelled_by = 'admin' where id = $id and status in (0,2)");
		}
	}
 ?>