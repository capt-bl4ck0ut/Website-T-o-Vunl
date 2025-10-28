<?php 
trait OrdersModel{
    // danh sách đơn 
    public function modelRead($recordPerPage){
        $page = isset($_GET["p"]) && $_GET["p"] > 0 ? $_GET["p"]-1 : 0;
        $from = $page * $recordPerPage;
        $conn = Connection::getInstance();
        $query = $conn->query("SELECT * FROM orders ORDER BY id DESC LIMIT $from, $recordPerPage");
        return $query->fetchAll();
    }

    // tổng số bản ghi
    public function modelTotalRecord(){
        $conn = Connection::getInstance();
        $query = $conn->query("SELECT id FROM orders");
        return $query->rowCount();
    }
	public function modelGetOrder($order_id){
        $conn = Connection::getInstance();
        $stmt = $conn->prepare("
            SELECT id, date, price, status, hot,
                   receiver_name, receiver_address, receiver_phone
            FROM orders
            WHERE id = :id
            LIMIT 1
        ");
        $stmt->execute([":id" => (int)$order_id]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }
     // Danh sách dòng hàng trong đơn
    public function modelOrdersDetail($order_id){
        $conn = Connection::getInstance();
        $stmt = $conn->prepare("SELECT * FROM orderdetails WHERE order_id = :id");
        $stmt->execute([":id" => (int)$order_id]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function modelGetProduct($product_id){
        $conn = Connection::getInstance();
        $query = $conn->query("SELECT * FROM products WHERE id=$product_id");
        return $query->fetch();
    }


    // Xác nhận đơn: 0 -> 2
    public function modelConfirm($id){
        $conn = Connection::getInstance();
        $conn->query("UPDATE orders SET status = 2 WHERE id = $id AND status = 0");
    }

    // Giao hàng: 2 -> 1
    public function modelDelivery($id){
        $conn = Connection::getInstance();
        $conn->query("UPDATE orders SET hot = 1 WHERE id = ".(int)$id." AND status IN (1,3)");
    }

    // Hủy đơn: cho phép hủy khi chưa giao (0 hoặc 2)
    public function modelCancel($id){
        $conn = Connection::getInstance();
        $conn->query("UPDATE orders SET status = 4 WHERE id = $id AND status IN (0,2)");
    }

    //  Xoá đơn khỏi DB
    public function modelDeleteHard($id){
        $conn = Connection::getInstance();
        $conn->query("DELETE FROM orders WHERE id = $id");
        $conn->query("DELETE FROM orderdetails WHERE order_id = $id");
    }
	
}
?>
