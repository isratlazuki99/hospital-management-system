<?php
class HmsInvoiceApi{
	public function __construct(){
	}
	function index(){
		echo json_encode(["hms_invoices"=>HmsInvoice::all()]);
	}
	function pagination($data){
		$page=$data->page;
		$perpage=$data->perpage;
		echo json_encode(["hms_invoices"=>HmsInvoice::pagination($page,$perpage),"total_records"=>HmsInvoice::count()]);
	}
	function search($data){
		echo json_encode(["hms_invoices"=>HmsInvoice::filter($data->name)]);
	}
	function find($data){
		echo json_encode(["hmsinvoice"=>HmsInvoice::find($data->id)]);
	}
	function delete($data){
		HmsInvoice::delete($data->id);
		echo json_encode(["success" => "yes"]);
	}
	function save($data,$file=[]){

		$hmsinvoice=new HmsInvoice();
		$hmsinvoice->patient_id=$data->patient_id;
		$hmsinvoice->remark=$data->remark;
		$hmsinvoice->created_at=$data->created_at;
		$hmsinvoice->invoice_total=$data->invoice_total;
		$hmsinvoice->paid_total=$data->paid_total;
		$hmsinvoice->discount=$data->discount;
		$hmsinvoice->vat=$data->vat;
		$hmsinvoice->payment_term=$data->payment_term;
		$hmsinvoice->previous_due=$data->previous_due;
		//$hmsinvoice->updated_at=$data->updated_at;

	    $invoice_id=$hmsinvoice->save();
    
		$details=$data->items;

		foreach($details as $detail){

			$hmsinvoicedetial=new HmsInvoiceDetial();
			$hmsinvoicedetial->invoice_id=$invoice_id;
			$hmsinvoicedetial->service_id=$detail->service_id;
			$hmsinvoicedetial->unit=$detail->unit;
			$hmsinvoicedetial->price=$detail->price;
			$hmsinvoicedetial->discount=$detail->discount;
			$hmsinvoicedetial->vat=$detail->vat;
			$hmsinvoicedetial->save();

		}


		echo json_encode(["success" => "yes"]);
	}



	function update($data,$file=[]){
		$hmsinvoice=new HmsInvoice();
		$hmsinvoice->id=$data->id;
		$hmsinvoice->patient_id=$data->patient_id;
		$hmsinvoice->remark=$data->remark;
		$hmsinvoice->created_at=$data->created_at;
		$hmsinvoice->invoice_total=$data->invoice_total;
		$hmsinvoice->paid_total=$data->paid_total;
		$hmsinvoice->discount=$data->discount;
		$hmsinvoice->vat=$data->vat;
		$hmsinvoice->payment_term=$data->payment_term;
		$hmsinvoice->previous_due=$data->previous_due;
		$hmsinvoice->updated_at=$data->updated_at;

		$hmsinvoice->update();
		echo json_encode(["success" => "yes"]);
	}
}
?>
