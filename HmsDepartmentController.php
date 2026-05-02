<?php
class HmsDepartmentController extends Controller{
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

*/
		if(count($errors)==0){
			$hmsdepartment=new HmsDepartment();
		$hmsdepartment->name=$data->name;

			$hmsdepartment->save();
		redirect();
		}else{
			 print_r($errors);
		}
	}
}
public function edit($id){
		$this->view(HmsDepartment::find($id));
}
public function update($data,$file){
	global $now;
	if(isset($data->update)){
	$errors=[];
/*
	if(!preg_match("/^[\s\S]+$/",$_POST["txtName"])){
		$errors["name"]="Invalid name";
	}

*/
		if(count($errors)==0){
			$hmsdepartment=new HmsDepartment();
			$hmsdepartment->id=$data->id;
		$hmsdepartment->name=$data->name;

		$hmsdepartment->update();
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
		HmsDepartment::delete($id);
		redirect();
	}
	public function show($id){
		$this->view(HmsDepartment::find($id));
	}
}
?>
