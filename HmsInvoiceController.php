<?php
class HmsInvoiceController extends Controller{
	public function __construct(){
		$this->module="Hospital";
	}
	public function index(){
		$this->view();
	}
	public function create(){
		$this->view();
	}
public function save($data,$file){
	global $now;
	if(isset($data->create)){
	$errors=[];
/*
	if(!preg_match("/^[\s\S]+$/",$data->patient_id)){
		$errors["patient_id"]="Invalid patient_id";
	}
	if(!preg_match("/^[\s\S]+$/",$_POST["txtRemark"])){
		$errors["remark"]="Invalid remark";
	}
	if(!preg_match("/^[\s\S]+$/",$data->invoice_total)){
		$errors["invoice_total"]="Invalid invoice_total";
	}
	if(!preg_match("/^[\s\S]+$/",$data->paid_total)){
		$errors["paid_total"]="Invalid paid_total";
	}
	if(!preg_match("/^[\s\S]+$/",$data->discount)){
		$errors["discount"]="Invalid discount";
	}
	if(!preg_match("/^[\s\S]+$/",$data->vat)){
		$errors["vat"]="Invalid vat";
	}
	if(!preg_match("/^[\s\S]+$/",$_POST["txtPaymentTerm"])){
		$errors["payment_term"]="Invalid payment_term";
	}
	if(!preg_match("/^[\s\S]+$/",$data->previous_due)){
		$errors["previous_due"]="Invalid previous_due";
	}

*/
		if(count($errors)==0){
			$hmsinvoice=new HmsInvoice();
		$hmsinvoice->patient_id=$data->patient_id;
		$hmsinvoice->remark=$data->remark;
		$hmsinvoice->created_at=$now;
		$hmsinvoice->invoice_total=$data->invoice_total;
		$hmsinvoice->paid_total=$data->paid_total;
		$hmsinvoice->discount=$data->discount;
		$hmsinvoice->vat=$data->vat;
		$hmsinvoice->payment_term=$data->payment_term;
		$hmsinvoice->previous_due=$data->previous_due;
		$hmsinvoice->updated_at=$now;

			$hmsinvoice->save();
		redirect();
		}else{
			 print_r($errors);
		}
	}
}
public function edit($id){
		$this->view(HmsInvoice::find($id));
}
public function update($data,$file){
	global $now;
	if(isset($data->update)){
	$errors=[];
/*
	if(!preg_match("/^[\s\S]+$/",$data->patient_id)){
		$errors["patient_id"]="Invalid patient_id";
	}
	if(!preg_match("/^[\s\S]+$/",$_POST["txtRemark"])){
		$errors["remark"]="Invalid remark";
	}
	if(!preg_match("/^[\s\S]+$/",$data->invoice_total)){
		$errors["invoice_total"]="Invalid invoice_total";
	}
	if(!preg_match("/^[\s\S]+$/",$data->paid_total)){
		$errors["paid_total"]="Invalid paid_total";
	}
	if(!preg_match("/^[\s\S]+$/",$data->discount)){
		$errors["discount"]="Invalid discount";
	}
	if(!preg_match("/^[\s\S]+$/",$data->vat)){
		$errors["vat"]="Invalid vat";
	}
	if(!preg_match("/^[\s\S]+$/",$_POST["txtPaymentTerm"])){
		$errors["payment_term"]="Invalid payment_term";
	}
	if(!preg_match("/^[\s\S]+$/",$data->previous_due)){
		$errors["previous_due"]="Invalid previous_due";
	}

*/
		if(count($errors)==0){
			$hmsinvoice=new HmsInvoice();
			$hmsinvoice->id=$data->id;
		$hmsinvoice->patient_id=$data->patient_id;
		$hmsinvoice->remark=$data->remark;
		$hmsinvoice->created_at=$now;
		$hmsinvoice->invoice_total=$data->invoice_total;
		$hmsinvoice->paid_total=$data->paid_total;
		$hmsinvoice->discount=$data->discount;
		$hmsinvoice->vat=$data->vat;
		$hmsinvoice->payment_term=$data->payment_term;
		$hmsinvoice->previous_due=$data->previous_due;
		$hmsinvoice->updated_at=$now;

		$hmsinvoice->update();
		redirect();
		}else{
			 print_r($errors);
		}
	}
}
	public function confirm($id){
		$this->view();
	}
	public function delete($id){
		HmsInvoice::delete($id);
		redirect();
	}
	public function show($id){
		$this->view(HmsInvoice::find($id));
	}
}
?>
