<?php
class HmsAdmissionController extends Controller{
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
	if(!preg_match("/^[\s\S]+$/",$data->ref_doctor_id)){
		$errors["ref_doctor_id"]="Invalid ref_doctor_id";
	}
	if(!preg_match("/^[\s\S]+$/",$data->under_doctor_id)){
		$errors["under_doctor_id"]="Invalid under_doctor_id";
	}
	if(!preg_match("/^[\s\S]+$/",$data->bed_id)){
		$errors["bed_id"]="Invalid bed_id";
	}
	if(!preg_match("/^[\s\S]+$/",$data->department_id)){
		$errors["department_id"]="Invalid department_id";
	}
	if(!preg_match("/^[\s\S]+$/",$data->advance)){
		$errors["advance"]="Invalid advance";
	}
	if(!preg_match("/^[\s\S]+$/",$data->problem)){
		$errors["problem"]="Invalid problem";
	}
	if(!preg_match("/^[\s\S]+$/",$data->remark)){
		$errors["remark"]="Invalid remark";
	}

*/
		if(count($errors)==0){
			$hmsadmission=new HmsAdmission();
		$hmsadmission->patient_id=$data->patient_id;
		$hmsadmission->ref_doctor_id=$data->ref_doctor_id;
		$hmsadmission->under_doctor_id=$data->under_doctor_id;
		$hmsadmission->bed_id=$data->bed_id;
		$hmsadmission->admission_date=date("Y-m-d",strtotime($data->admission_date));
		$hmsadmission->created_at=$now;
		$hmsadmission->department_id=$data->department_id;
		$hmsadmission->advance=$data->advance;
		$hmsadmission->problem=$data->problem;
		$hmsadmission->remark=$data->remark;

			$hmsadmission->save();
		redirect();
		}else{
			 print_r($errors);
		}
	}
}
public function edit($id){
		$this->view(HmsAdmission::find($id));
}
public function update($data,$file){
	global $now;
	if(isset($data->update)){
	$errors=[];
/*
	if(!preg_match("/^[\s\S]+$/",$data->patient_id)){
		$errors["patient_id"]="Invalid patient_id";
	}
	if(!preg_match("/^[\s\S]+$/",$data->ref_doctor_id)){
		$errors["ref_doctor_id"]="Invalid ref_doctor_id";
	}
	if(!preg_match("/^[\s\S]+$/",$data->under_doctor_id)){
		$errors["under_doctor_id"]="Invalid under_doctor_id";
	}
	if(!preg_match("/^[\s\S]+$/",$data->bed_id)){
		$errors["bed_id"]="Invalid bed_id";
	}
	if(!preg_match("/^[\s\S]+$/",$data->department_id)){
		$errors["department_id"]="Invalid department_id";
	}
	if(!preg_match("/^[\s\S]+$/",$data->advance)){
		$errors["advance"]="Invalid advance";
	}
	if(!preg_match("/^[\s\S]+$/",$data->problem)){
		$errors["problem"]="Invalid problem";
	}
	if(!preg_match("/^[\s\S]+$/",$data->remark)){
		$errors["remark"]="Invalid remark";
	}

*/
		if(count($errors)==0){
			$hmsadmission=new HmsAdmission();
			$hmsadmission->id=$data->id;
		$hmsadmission->patient_id=$data->patient_id;
		$hmsadmission->ref_doctor_id=$data->ref_doctor_id;
		$hmsadmission->under_doctor_id=$data->under_doctor_id;
		$hmsadmission->bed_id=$data->bed_id;
		$hmsadmission->admission_date=date("Y-m-d",strtotime($data->admission_date));
		$hmsadmission->created_at=$now;
		$hmsadmission->department_id=$data->department_id;
		$hmsadmission->advance=$data->advance;
		$hmsadmission->problem=$data->problem;
		$hmsadmission->remark=$data->remark;

		$hmsadmission->update();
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
		HmsAdmission::delete($id);
		redirect();
	}
	public function show($id){
		$this->view(HmsAdmission::find($id));
	}
}
?>
