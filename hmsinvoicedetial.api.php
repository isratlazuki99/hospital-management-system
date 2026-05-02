<?php
class HmsInvoiceDetialApi{
	public function __construct(){
	}
	function index(){
		echo json_encode(["hms_invoice_detials"=>HmsInvoiceDetial::all()]);
	}
	function pagination($data){
		$page=$data->page;
		$perpage=$data->perpage;
		echo json_encode(["hms_invoice_detials"=>HmsInvoiceDetial::pagination($page,$perpage),"total_records"=>HmsInvoiceDetial::count()]);
	}
	function search($data){
		echo json_encode(["hms_invoice_detials"=>HmsInvoiceDetial::filter($data->name)]);
	}
	function find($data){
		echo json_encode(["hmsinvoicedetial"=>HmsInvoiceDetial::find($data->id)]);
	}
	function delete($data){
		HmsInvoiceDetial::delete($data->id);
		echo json_encode(["success" => "yes"]);
	}
	function save($data,$file=[]){
		$hmsinvoicedetial=new HmsInvoiceDetial();
		$hmsinvoicedetial->invoice_id=$data->invoice_id;
		$hmsinvoicedetial->service_id=$data->service_id;
		$hmsinvoicedetial->unit=$data->unit;
		$hmsinvoicedetial->price=$data->price;
		$hmsinvoicedetial->discount=$data->discount;
		$hmsinvoicedetial->vat=$data->vat;

		$hmsinvoicedetial->save();
		echo json_encode(["success" => "yes"]);
	}
	function update($data,$file=[]){
		$hmsinvoicedetial=new HmsInvoiceDetial();
		$hmsinvoicedetial->id=$data->id;
		$hmsinvoicedetial->invoice_id=$data->invoice_id;
		$hmsinvoicedetial->service_id=$data->service_id;
		$hmsinvoicedetial->unit=$data->unit;
		$hmsinvoicedetial->price=$data->price;
		$hmsinvoicedetial->discount=$data->discount;
		$hmsinvoicedetial->vat=$data->vat;

		$hmsinvoicedetial->update();
		echo json_encode(["success" => "yes"]);
	}
}
?>
