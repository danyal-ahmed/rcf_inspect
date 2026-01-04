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
//$role= $_POST['role'];
$userID= $_POST['userID'];
$issuperadmin = $_SESSION['issuperadmin'];
$isadmin = $_SESSION['isadmin'];
$_SESSION['mqtu_from'] = $from;
$_SESSION['mqtu_to'] = $to;
//echo $issuperadmin."  ".$isadmin."";exit;
$from = date('d-M-Y', strtotime($from));
$to = date('d-M-Y', strtotime($to));
if($issuperadmin==1 || $isadmin==1 || $role=='RC&F Guest' || $role=='Guest'){
	$sql = oci_parse($conn, "select * from fir_inspections where is_deleted=0 and is_blocked=0 and inspection_date between '$from' and '$to' order by fir_inspection_id desc");
	
	$res = oci_execute($sql);
	//echo $res;exit;
}

elseif($role=='Zonal Manager')
{
				//$sql = oci_parse($conn, "select fir_inspections.* from fir_inspections where fir_inspections.is_deleted=0 and fir_inspections.is_blocked=0 and fir_inspections.station_id in (select station_id from user_station where user_id=$user_id and is_deleted=0) and fir_inspections.inspection_date between '$from' and '$to' order by fir_inspections.fir_inspection_id desc");

				$sql = oci_parse($conn, "select * from fir_inspections where is_deleted=0 and is_blocked=0 and station_id in (select station_id from user_station where user_id=$user_id and is_deleted=0) and inspection_date between '$from' and '$to' order by fir_inspection_id desc");
				//$res = oci_execute($sql);
			//echo "select * from fir_inspections where is_deleted=0 and is_blocked=0 and station_id in (select station_id from user_station where user_id=$user_id and is_deleted=0) and inspection_date between '$from' and '$to' order by fir_inspection_id desc";
				//echo $role;
			
			
}
else{
	$sql = oci_parse($conn, "select * from fir_inspections where user_id=$user_id and is_deleted=0 and is_blocked=0 and inspection_date between '$from' and '$to'  order by inspection_date desc");
	//$res = oci_execute($sql);	
}
//$sql = oci_parse($conn, "select * from hse_inspections where is_deleted=0 and is_blocked=0 and inspection_date between '$from' and '$to' order by hse_inspection_id desc");
$res = oci_execute($sql); 
      
while($row = oci_fetch_array($sql)){ 

	$sql1 = oci_parse($conn, "select name,outlet_code from stations where id=$row[STATION_ID]");
	$res1 = oci_execute($sql1);
	$row1 = oci_fetch_row($sql1);
	$station = $row1[0];
	$outlet_code = $row1[1];
	
	$inspected_by="";
	$inspection_user = oci_parse($conn, "select user_name from users where id=$row[USER_ID]");
	$resuser = oci_execute($inspection_user);
	$rowuser = oci_fetch_row($inspection_user);
	$inspected_by = $rowuser[0];
	
	$inspection_date = date('Y-m-d', strtotime($row['INSPECTION_DATE']));
	$time = $row['INSPECTION_TIME'];
	
	$data = array("inspection_id"=>$row['FIR_INSPECTION_ID'],"station"=>$station,"outlet_code"=>$outlet_code,"inspected_by"=>$inspected_by,"inspection_date"=>$inspection_date,"time"=>$time);
	array_push($type, $data);	

}

echo json_encode($type);

?>
