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

$gainlossdeviation = oci_parse($conn, "select value from gainlossdeviation where id=1");
$resgainlossdeviation = oci_execute($gainlossdeviation);
$rowgainlossdeviation = oci_fetch_row($gainlossdeviation);

$sql = oci_parse($conn, "select * from price_monitoring where p_date between '$from' and '$to' order by p_date desc");
$res = oci_execute($sql); 
   
//inspection_date >= add_months(sysdate, -3) and    
while($row = oci_fetch_array($sql)){ 

	$sql1 = oci_parse($conn, "select name,outlet_code,station_type,outlet_category from stations where id=$row[STATION_ID] and is_deleted=0");
	$res1 = oci_execute($sql1);
	$row1 = oci_fetch_row($sql1);
	$station = $row1[0];
	$outlet_code = $row1[1];
	$station_type = $row1[2];
	$outlet_category = $row1[3];
	
	$sql2 = oci_parse($conn, "select ss.salesarea_id, s.name from salesarea_station ss, sales_areas s where ss.salesarea_id=s.id and ss.station_id=$row[STATION_ID] and ss.is_deleted=0");
	$res2 = oci_execute($sql2);
	$row2 = oci_fetch_row($sql2);
	$salesarea_id = $row2[0]; 
	$salesarea = $row2[1]; 
	
	if($salesarea_id!=''){
		$sql3 = oci_parse($conn, "select d.name from divisions d, sales_areas s where s.division_id=d.id and s.id=$salesarea_id and s.is_deleted=0 and d.is_deleted=0");
		$res3 = oci_execute($sql3);
		$row3 = oci_fetch_row($sql3);						
		$division = $row3[0];
	}
	else{
		$division='';
	}
	
	$sqlhsesurvey = oci_parse($conn, "select survey_result from hsedata where inspection_id=$row[INSPECTION_ID]");
	$reshsesurvey = oci_execute($sqlhsesurvey);
	$rowhsesurvey = oci_fetch_row($sqlhsesurvey);
	
	$sqlfcsurvey = oci_parse($conn, "select survey_result from forecourtdata where inspection_id=$row[INSPECTION_ID]");
	$resfcsurvey = oci_execute($sqlfcsurvey);
	$rowfcsurvey = oci_fetch_row($sqlfcsurvey);

	$inspection_user = oci_parse($conn, "select user_name from users where id=$row[CREATED_BY]");
	$resuser = oci_execute($inspection_user);
	$rowuser = oci_fetch_row($inspection_user);
	$inspected_by = $rowuser[0];
	
	$inspection_date = date('Y-m-d', strtotime($row['P_DATE']));
	
	$data = array("inspection_id"=>$row['ID'],"station"=>$station,"outlet_code"=>$outlet_code,"division"=>$division,"salesarea"=>$salesarea,"inspectedby"=>$inspected_by,"date"=>$inspection_date,"time"=>$row['P_TIME'],"station_type"=>$station_type,"outlet_category"=>$outlet_category);
	array_push($type, $data);	

}

echo json_encode($type);

?>
