<?php
class HmsWardController extends Controller{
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
	if(!preg_match("/^[\s\S]+$/",$_POST["txtCode"])){
		$errors["code"]="Invalid code";
	}
	if(!preg_match("/^[\s\S]+$/",$_POST["txtName"])){
		$errors["name"]="Invalid name";
	}
	if(!preg_match("/^[\s\S]+$/",$_POST["txtRoom"])){
		$errors["room"]="Invalid room";
	}

*/
		if(count($errors)==0){
			$hmsward=new HmsWard();
		$hmsward->code=$data->code;
		$hmsward->name=$data->name;
		$hmsward->room=$data->room;

			$hmsward->save();
		redirect();
		}else{
			 print_r($errors);
		}
	}
}
public function edit($id){
		$this->view(HmsWard::find($id));
}
public function update($data,$file){
	global $now;
	if(isset($data->update)){
	$errors=[];
/*
	if(!preg_match("/^[\s\S]+$/",$_POST["txtCode"])){
		$errors["code"]="Invalid code";
	}
	if(!preg_match("/^[\s\S]+$/",$_POST["txtName"])){
		$errors["name"]="Invalid name";
	}
	if(!preg_match("/^[\s\S]+$/",$_POST["txtRoom"])){
		$errors["room"]="Invalid room";
	}

*/
		if(count($errors)==0){
			$hmsward=new HmsWard();
			$hmsward->id=$data->id;
		$hmsward->code=$data->code;
		$hmsward->name=$data->name;
		$hmsward->room=$data->room;

		$hmsward->update();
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
		HmsWard::delete($id);
		redirect();
	}
	public function show($id){
		$this->view(HmsWard::find($id));
	}
}
?>
