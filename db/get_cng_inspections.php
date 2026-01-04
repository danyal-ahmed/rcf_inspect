<?php
$db = "//172.16.28.29:1521/ORA11G";


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
	session_start();
	
	$user_id = $_SESSION['user_id'];
	$role = $_SESSION['role'];
	
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
 
$data = array();
$type = array();

$from = $_POST['fromDate'];
$to = $_POST['toDate'];

$_SESSION['cng_from'] = $from;
$_SESSION['cng_to'] = $to;

$from = date('d-M-Y', strtotime($from));
$to = date('d-M-Y', strtotime($to));

$sql = oci_parse($conn, "select * from cng_inspections where is_deleted=0 and inspection_date between '$from' and '$to' order by cng_inspection_id desc");
$res = oci_execute($sql); 
     
while($row = oci_fetch_array($sql)){ 

	$sql1 = oci_parse($conn, "select name,outlet_code from stations where id=$row[STATION_ID] and is_deleted=0");
	$res1 = oci_execute($sql1);
	$row1 = oci_fetch_row($sql1);
	$station = $row1[0];
	$outlet_code = $row1[1];
	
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
	
	$inspection_date = date('Y-m-d', strtotime($row['INSPECTION_DATE']));
	$time = $row['INSPECTION_TIME'];
	
	$data = array("inspection_id"=>$row['CNG_INSPECTION_ID'],"station"=>$station,"outlet_code"=>$outlet_code,"van_reg_num"=>$van_reg_num,"inspected_by"=>$inspected_by,"inspection_date"=>$inspection_date,"time"=>$time,"role"=>$role);
	array_push($type, $data);	

}

echo json_encode($type);

?>
