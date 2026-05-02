<?php
class HmsBedController extends Controller{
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
	if(!preg_match("/^[\s\S]+$/",$data->ward_id)){
		$errors["ward_id"]="Invalid ward_id";
	}
	if(!preg_match("/^[\s\S]+$/",$_POST["txtCode"])){
		$errors["code"]="Invalid code";
	}
	if(!preg_match("/^[\s\S]+$/",$data->price)){
		$errors["price"]="Invalid price";
	}
	if(!preg_match("/^[\s\S]+$/",$data->type_id)){
		$errors["type_id"]="Invalid type_id";
	}
	if(!preg_match("/^[\s\S]+$/",$data->status_id)){
		$errors["status_id"]="Invalid status_id";
	}

*/
		if(count($errors)==0){
			$hmsbed=new HmsBed();
		$hmsbed->ward_id=$data->ward_id;
		$hmsbed->code=$data->code;
		$hmsbed->price=$data->price;
		$hmsbed->type_id=$data->type_id;
		$hmsbed->status_id=$data->status_id;

			$hmsbed->save();
		redirect();
		}else{
			 print_r($errors);
		}
	}
}
public function edit($id){
		$this->view(HmsBed::find($id));
}
public function update($data,$file){
	global $now;
	if(isset($data->update)){
	$errors=[];
/*
	if(!preg_match("/^[\s\S]+$/",$data->ward_id)){
		$errors["ward_id"]="Invalid ward_id";
	}
	if(!preg_match("/^[\s\S]+$/",$_POST["txtCode"])){
		$errors["code"]="Invalid code";
	}
	if(!preg_match("/^[\s\S]+$/",$data->price)){
		$errors["price"]="Invalid price";
	}
	if(!preg_match("/^[\s\S]+$/",$data->type_id)){
		$errors["type_id"]="Invalid type_id";
	}
	if(!preg_match("/^[\s\S]+$/",$data->status_id)){
		$errors["status_id"]="Invalid status_id";
	}

*/
		if(count($errors)==0){
			$hmsbed=new HmsBed();
			$hmsbed->id=$data->id;
		$hmsbed->ward_id=$data->ward_id;
		$hmsbed->code=$data->code;
		$hmsbed->price=$data->price;
		$hmsbed->type_id=$data->type_id;
		$hmsbed->status_id=$data->status_id;

		$hmsbed->update();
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
		HmsBed::delete($id);
		redirect();
	}
	public function show($id){
		$this->view(HmsBed::find($id));
	}
}
?>
