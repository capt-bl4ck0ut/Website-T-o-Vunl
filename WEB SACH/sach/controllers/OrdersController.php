<?php 
include "models/OrdersModel.php";
class OrdersController extends Controller{
    use OrdersModel;

    public function index(){
        $recordPerPage = 20;
        $numPage = ceil($this->modelTotalRecord()/$recordPerPage);
        $data = $this->modelRead($recordPerPage);
        $this->loadView("OrdersView.php",["data"=>$data,"numPage"=>$numPage]);
    }

     public function detail(){
        $id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

        // Lấy đơn theo id (không ràng buộc customer_id)
        $order = $this->modelGetOrder($id);
        if(!$order){
            header("location:index.php?controller=orders");
            return;
        }

        $items = $this->modelOrdersDetail($id);

        $this->loadView("OrdersDetailView.php",[
            "order" => $order,
            "items" => $items
        ]);
    }
    // Admin xác nhận đơn (0 -> 2)
    public function confirm(){
        $id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
        $this->modelConfirm($id);
        header("location:index.php?controller=orders");
    }

    // Admin giao hàng (2 -> 1)
    public function delivery1(){
        $id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
        $this->modelDelivery($id);
        header("location:index.php?controller=orders");
    }

    // Admin hủy đơn (0/2 -> 4)
    public function cancel(){
        $id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
        $this->modelCancel($id);
        header("location:index.php?controller=orders");
    }

    //  Xoá cứng
    public function delete(){
        $id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
        $this->modelDeleteHard($id);
        header("location:index.php?controller=orders");
    }
}
?>
