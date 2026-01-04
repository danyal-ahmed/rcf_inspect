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

$sql = oci_parse($conn, "select * from facilities_checklist where is_deleted=0 and is_blocked=0 and inspection_date between '$from' and '$to' order by facilities_checklist_id desc");
$res = oci_execute($sql); 
      
while($row = oci_fetch_array($sql)){ 

	$sql1 = oci_parse($conn, "select storage_location_name,storage_location_code from storage_locations where storage_location_id=$row[LOC_ID] and is_deleted=0");
	$res1 = oci_execute($sql1);
	$row1 = oci_fetch_row($sql1);
	$name = $row1[0];
	$code = $row1[1];
	
	$inspected_by="";
	$inspection_user = oci_parse($conn, "select user_name from users where id=$row[USER_ID]");
	$resuser = oci_execute($inspection_user);
	$rowuser = oci_fetch_row($inspection_user);
	$inspected_by = $rowuser[0];
	
	$inspection_date = date('Y-m-d', strtotime($row['INSPECTION_DATE']));
	
	if(($row[0]!=null) && ($code!='' || $code!=null || $code!=0)){		
		$data = array("inspection_id"=>$row['FACILITIES_CHECKLIST_ID'],"name"=>$name,"code"=>$code,"inspected_by"=>$inspected_by,"inspection_date"=>$inspection_date,"time"=>$row['INSPECTION_TIME'],"issuperadmin"=>$issuperadmin);
		array_push($type, $data);	
	}

}

echo json_encode($type);

?>
