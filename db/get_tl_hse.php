<?php
$db = "//172.16.28.29:1521/ORA11G";


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
	session_start();
	
	$user_id = $_SESSION['user_id'];
	$issuperadmin = $_SESSION['issuperadmin'];
	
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

$sql = oci_parse($conn, "select * from tl_hse where is_deleted=0 and is_blocked=0 and inspection_date between '$from' and '$to' order by TL_HSE_ID desc");
$res = oci_execute($sql); 
      
while($row = oci_fetch_array($sql)){ 

	if($row['STATION_ID']!='' || $row['STATION_ID']!=0 || $row['STATION_ID']!=null){
		$sql1 = oci_parse($conn, "select name,outlet_code from stations where id=$row[STATION_ID] and is_deleted=0");
		$res1 = oci_execute($sql1);
		$row1 = oci_fetch_row($sql1);
		$station_name = $row1[0];
		$station_code = $row1[1];
	}else{
		$station_name = '';
		$station_code = '';
	}
	
	if($row['LOC_ID']!='' || $row['LOC_ID']!=0 || $row['LOC_ID']!=null){
		$sql1 = oci_parse($conn, "select storage_location_name,storage_location_code from storage_locations where storage_location_id=$row[LOC_ID] and is_deleted=0");
		$res1 = oci_execute($sql1);
		$row1 = oci_fetch_row($sql1);
		$loc_name = $row1[0];
		$loc_code = $row1[1];
	}else{
		$loc_name = '';
		$loc_code = '';
	}
	
	if($station_name!=null){
		$code = $station_code;
	}else if($loc_name!=null){
		$code = $loc_code;
	}else{
		$code='';
	}
	
	$inspected_by="";
	$inspection_user = oci_parse($conn, "select user_name from users where id=$row[USER_ID]");
	$resuser = oci_execute($inspection_user);
	$rowuser = oci_fetch_row($inspection_user);
	$inspected_by = $rowuser[0];
	
	$inspection_date = date('Y-m-d', strtotime($row['INSPECTION_DATE']));
	
	if($row[0]!=null){			
		$data = array("inspection_id"=>$row['TL_HSE_ID'],"station_name"=>$station_name,"loc_name"=>$loc_name,"code"=>$code,"inspected_by"=>$inspected_by,"inspection_date"=>$inspection_date,"time"=>$row['INSPECTION_TIME'],"station_code"=>$station_code,"loc_code"=>$loc_code,"issuperadmin"=>$issuperadmin);
		array_push($type, $data);	
	}

}

echo json_encode($type);

?>
