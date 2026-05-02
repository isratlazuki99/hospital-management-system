<?php
class HmsAppointmentApi{
	public function __construct(){
	}
	function index(){
		echo json_encode(["hms_appointments"=>HmsAppointment::all()]);
	}
	function pagination($data){
		$page=$data->page;
		$perpage=$data->perpage;
		echo json_encode(["hms_appointments"=>HmsAppointment::pagination($page,$perpage),"total_records"=>HmsAppointment::count()]);
	}
	function search($data){
		echo json_encode(["hms_appointments"=>HmsAppointment::filter($data->name)]);
	}
	function find($data){
		echo json_encode(["hmsappointment"=>HmsAppointment::find($data->id)]);
	}
	function delete($data){
		HmsAppointment::delete($data->id);
		echo json_encode(["success" => "yes"]);
	}
	function save($data,$file=[]){
		$hmsappointment=new HmsAppointment();
		$hmsappointment->patient_id=$data->patient_id;
		$hmsappointment->doctor_id=$data->doctor_id;
		$hmsappointment->appointment_at=$data->appointment_at;
		$hmsappointment->cc=$data->cc;

		$hmsappointment->save();
		echo json_encode(["success" => "yes"]);
	}
	function update($data,$file=[]){
		$hmsappointment=new HmsAppointment();
		$hmsappointment->id=$data->id;
		$hmsappointment->patient_id=$data->patient_id;
		$hmsappointment->doctor_id=$data->doctor_id;
		$hmsappointment->appointment_at=$data->appointment_at;
		$hmsappointment->cc=$data->cc;

		$hmsappointment->update();
		echo json_encode(["success" => "yes"]);
	}
}
?>
