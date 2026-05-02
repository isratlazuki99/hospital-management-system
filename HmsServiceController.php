<?php
class HmsServiceController extends Controller{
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
	if(!preg_match("/^[\s\S]+$/",$_POST["txtName"])){
		$errors["name"]="Invalid name";
	}
	if(!preg_match("/^[\s\S]+$/",$data->price)){
		$errors["price"]="Invalid price";
	}
	if(!preg_match("/^[\s\S]+$/",$data->discount)){
		$errors["discount"]="Invalid discount";
	}
	if(!preg_match("/^[\s\S]+$/",$data->vat)){
		$errors["vat"]="Invalid vat";
	}
	if(!preg_match("/^[\s\S]+$/",$data->category_id)){
		$errors["category_id"]="Invalid category_id";
	}

*/
		if(count($errors)==0){
			$hmsservice=new HmsService();
		$hmsservice->name=$data->name;
		$hmsservice->price=$data->price;
		$hmsservice->discount=$data->discount;
		$hmsservice->vat=$data->vat;
		$hmsservice->category_id=$data->category_id;

			$hmsservice->save();
		redirect();
		}else{
			 print_r($errors);
		}
	}
}
public function edit($id){
		$this->view(HmsService::find($id));
}
public function update($data,$file){
	global $now;
	if(isset($data->update)){
	$errors=[];
/*
	if(!preg_match("/^[\s\S]+$/",$_POST["txtName"])){
		$errors["name"]="Invalid name";
	}
	if(!preg_match("/^[\s\S]+$/",$data->price)){
		$errors["price"]="Invalid price";
	}
	if(!preg_match("/^[\s\S]+$/",$data->discount)){
		$errors["discount"]="Invalid discount";
	}
	if(!preg_match("/^[\s\S]+$/",$data->vat)){
		$errors["vat"]="Invalid vat";
	}
	if(!preg_match("/^[\s\S]+$/",$data->category_id)){
		$errors["category_id"]="Invalid category_id";
	}

*/
		if(count($errors)==0){
			$hmsservice=new HmsService();
			$hmsservice->id=$data->id;
		$hmsservice->name=$data->name;
		$hmsservice->price=$data->price;
		$hmsservice->discount=$data->discount;
		$hmsservice->vat=$data->vat;
		$hmsservice->category_id=$data->category_id;

		$hmsservice->update();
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
		HmsService::delete($id);
		redirect();
	}
	public function show($id){
		$this->view(HmsService::find($id));
	}
}
?>
