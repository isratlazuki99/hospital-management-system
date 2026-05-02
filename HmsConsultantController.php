<?php
class HmsConsultantController extends Controller{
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
	if(!preg_match("/^[\s\S]+$/",$data->hms_department_id)){
		$errors["hms_department_id"]="Invalid hms_department_id";
	}
	if(!preg_match("/^[\s\S]+$/",$data->designation)){
		$errors["designation"]="Invalid designation";
	}

*/
		if(count($errors)==0){
			$hmsconsultant=new HmsConsultant();
		$hmsconsultant->name=$data->name;
		$hmsconsultant->hms_department_id=$data->hms_department_id;
		$hmsconsultant->designation=$data->designation;

			$hmsconsultant->save();
		redirect();
		}else{
			 print_r($errors);
		}
	}
}
public function edit($id){
		$this->view(HmsConsultant::find($id));
}
public function update($data,$file){
	global $now;
	if(isset($data->update)){
	$errors=[];
/*
	if(!preg_match("/^[\s\S]+$/",$_POST["txtName"])){
		$errors["name"]="Invalid name";
	}
	if(!preg_match("/^[\s\S]+$/",$data->hms_department_id)){
		$errors["hms_department_id"]="Invalid hms_department_id";
	}
	if(!preg_match("/^[\s\S]+$/",$data->designation)){
		$errors["designation"]="Invalid designation";
	}

*/
		if(count($errors)==0){
			$hmsconsultant=new HmsConsultant();
			$hmsconsultant->id=$data->id;
		$hmsconsultant->name=$data->name;
		$hmsconsultant->hms_department_id=$data->hms_department_id;
		$hmsconsultant->designation=$data->designation;

		$hmsconsultant->update();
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
		HmsConsultant::delete($id);
		redirect();
	}
	public function show($id){
		$this->view(HmsConsultant::find($id));
	}
}
?>
