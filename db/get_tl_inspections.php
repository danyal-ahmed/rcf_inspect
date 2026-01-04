<?php
$db = "//172.16.28.29:1521/ORA11G";


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
	session_start();
	
	$user_id = $_SESSION['user_id'];
	
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
 
$data = array();
$type = array();

$from = $_POST['fromDate'];
$to = $_POST['toDate'];

$from = date('d-M-Y', strtotime($from));
$to = date('d-M-Y', strtotime($to));
$outlet_code = '';

$sql = oci_parse($conn, "select * from tank_lorry_inspections where is_deleted=0 and is_blocked=0 and VISIT_DATE between '$from' and '$to' order by TANK_LORRY_INSPECTION_ID desc");
$res = oci_execute($sql); 
     
while($row = oci_fetch_array($sql)){ 

	if($row['STATION_ID'] == 0 || $row['STATION_ID'] == null){
		$station = '';
		$station_outlet_code = '';
	}else{
		$sql1 = oci_parse($conn, "select name,outlet_code from stations where id=$row[STATION_ID] and is_deleted=0");
		$res1 = oci_execute($sql1);
		$row1 = oci_fetch_row($sql1);
		$station = $row1[0];
		$station_outlet_code = $row1[1]; 
	}
	
	if($row['LOC_ID'] == 0 || $row['LOC_ID'] == null){
		$loc = '';
		$loc_code = '';
	}else{
		$sql1 = oci_parse($conn, "select storage_location_name,storage_location_code from storage_locations where storage_location_id=$row[LOC_ID] and is_deleted=0");
		$res1 = oci_execute($sql1);
		$row1 = oci_fetch_row($sql1);
		$loc = $row1[0];
		$loc_code = $row1[1]; 
	}
	
	if($row['LOC_ID'] == 0 || $row['LOC_ID'] == null){ 
		$outlet_code = $station_outlet_code; 
	} else{ 
		$outlet_code = $loc_code; 
	}
	
	$inspected_by="";
	$inspection_user = oci_parse($conn, "select user_name from users where id=$row[USER_ID]");
	$resuser = oci_execute($inspection_user);
	$rowuser = oci_fetch_row($inspection_user);
	$inspected_by = $rowuser[0];
	
	$van_reg_num="";
	$sql_van = oci_parse($conn, "select van_reg_num from vans where van_id=$row[VAN_ID]");
	$resvan = oci_execute($sql_van);
	$rowvan = oci_fetch_row($sql_van);
	$van_reg_num = $rowvan[0];
	
	$inspection_date = date('Y-m-d', strtotime($row['VISIT_DATE']));
	$time = $row['VISIT_TIME'];
	
	$data = array("inspection_id"=>$row['TANK_LORRY_INSPECTION_ID'],"station"=>$station,"loc"=>$loc,"outlet_code"=>$outlet_code,"station_outlet_code"=>$station_outlet_code,"loc_code"=>$loc_code,"van_reg_num"=>$van_reg_num,"inspected_by"=>$inspected_by,"inspection_date"=>$inspection_date,"time"=>$time);
	array_push($type, $data);	

}

echo json_encode($type);

?>
