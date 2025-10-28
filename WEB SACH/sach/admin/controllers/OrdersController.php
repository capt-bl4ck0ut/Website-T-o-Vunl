<?php 
	include "models/OrdersModel.php";
	class OrdersController extends Controller{
		use OrdersModel;
		public function index(){
			//quy dinh so ban ghi tren mot trang
			$recordPerPage = 20;
			//tinh so trang
			$numPage = ceil($this->modelTotalRecord()/$recordPerPage);
			//lay du lieu tu model
			$data = $this->modelRead($recordPerPage);
			//goi view, truyen du lieu ra view
			$this->loadView("OrdersView.php",["data"=>$data,"numPage"=>$numPage]);
		}
		public function detail(){
			$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

			// Lấy chi tiết các dòng SP của đơn
			$items = $this->modelOrdersDetail($id);

			// Truyền sang view với key 'items' (KHÔNG phải 'data')
			$this->loadView("OrdersDetailView.php", ["items" => $items, "id" => $id]);
		}
		   public function ship(){
				$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
				$this->modelShip($id);
				header("location:index.php?controller=orders");
			}

		//xác nhận đã giao hàng
		public function delivery() {
			$id = isset($_GET["id"]) ? $_GET["id"] : 0;
			$this->modelDelivery($id);
			header("location:index.php?controller=orders");
		}
		public function confirm(){ 
			$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
			$this->modelConfirm($id);
			header("location:index.php?controller=orders");
    	}
		public function cancel(){ 
			$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
			$this->modelCancel($id);
			header("location:index.php?controller=orders");
    	}
	}
 ?>