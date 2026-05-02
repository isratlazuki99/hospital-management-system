<?php
class HmsAppointmentController extends Controller{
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
	if(!preg_match("/^[\s\S]+$/",$data->doctor_id)){
		$errors["doctor_id"]="Invalid doctor_id";
	}
	if(!preg_match("/^[\s\S]+$/",$data->cc)){
		$errors["cc"]="Invalid cc";
	}

*/
		if(count($errors)==0){
			$hmsappointment=new HmsAppointment();
		$hmsappointment->patient_id=$data->patient_id;
		$hmsappointment->doctor_id=$data->doctor_id;
		$hmsappointment->appointment_at=date("Y-m-d",strtotime($data->appointment_at));
		$hmsappointment->created_at=$now;
		$hmsappointment->cc=$data->cc;

			$hmsappointment->save();
		redirect();
		}else{
			 print_r($errors);
		}
	}
}
public function edit($id){
		$this->view(HmsAppointment::find($id));
}
public function update($data,$file){
	global $now;
	if(isset($data->update)){
	$errors=[];
/*
	if(!preg_match("/^[\s\S]+$/",$data->patient_id)){
		$errors["patient_id"]="Invalid patient_id";
	}
	if(!preg_match("/^[\s\S]+$/",$data->doctor_id)){
		$errors["doctor_id"]="Invalid doctor_id";
	}
	if(!preg_match("/^[\s\S]+$/",$data->cc)){
		$errors["cc"]="Invalid cc";
	}

*/
		if(count($errors)==0){
			$hmsappointment=new HmsAppointment();
			$hmsappointment->id=$data->id;
		$hmsappointment->patient_id=$data->patient_id;
		$hmsappointment->doctor_id=$data->doctor_id;
		$hmsappointment->appointment_at=date("Y-m-d",strtotime($data->appointment_at));
		$hmsappointment->cc=$data->cc;

		$hmsappointment->update();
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
		HmsAppointment::delete($id);
		redirect();
	}
	public function show($id){
		$this->view(HmsAppointment::find($id));
	}
}
?>
