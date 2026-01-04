<?php
$db = "//172.16.28.29:1521/ORA11G";

session_start();

$role = $_SESSION['role'];

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{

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

if($role == 'Admin'){
$sql = oci_parse($conn, "select * from inspections where is_deleted=0 and deactivate_status=0 and inspection_date between '$from' and '$to' order by inspection_date desc");
$res = oci_execute($sql); } else{
$sql = oci_parse($conn, "select * from inspections where inspection_date between '$from' and '$to' and is_deleted=0 and deactivate_status=0 and stationid in (select distinct station_id from user_station where user_id=$user_id and is_deleted=0) order by inspection_date desc"); //or inspectedby='$user_id'
$res = oci_execute($sql); }
   
//inspection_date >= add_months(sysdate, -3) and    
while($row = oci_fetch_array($sql)){ 

	$sql1 = oci_parse($conn, "select name,outlet_code,station_type,outlet_category from stations where id=$row[STATIONID] and is_deleted=0");
	$res1 = oci_execute($sql1);
	$row1 = oci_fetch_row($sql1);
	$station = $row1[0];
	$outlet_code = $row1[1];
	$station_type = $row1[2];
	$outlet_category = $row1[3];
	
	$sql2 = oci_parse($conn, "select ss.salesarea_id, s.name from salesarea_station ss, sales_areas s where ss.salesarea_id=s.id and ss.station_id=$row[STATIONID] and ss.is_deleted=0");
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

	$inspected_by="";

	if(is_numeric($row['INSPECTEDBY'])){
		$inspection_user = oci_parse($conn, "select user_name from users where id=$row[INSPECTEDBY]");
		$resuser = oci_execute($inspection_user);
		$rowuser = oci_fetch_row($inspection_user);
		$inspected_by = $rowuser[0];
	} else{
		$inspected_by = $row['INSPECTEDBY'];
	}
	
	
	$sqlhsesurvey = oci_parse($conn, "select survey_result from hsedata where inspection_id=$row[INSPECTION_ID]");
	$reshsesurvey = oci_execute($sqlhsesurvey);
	$rowhsesurvey = oci_fetch_row($sqlhsesurvey);
	
	$sqlfcsurvey = oci_parse($conn, "select survey_result from forecourtdata where inspection_id=$row[INSPECTION_ID]");
	$resfcsurvey = oci_execute($sqlfcsurvey);
	$rowfcsurvey = oci_fetch_row($sqlfcsurvey);

	
	$calculation = oci_parse($conn, "select * from calculation where inspection_id=$row[INSPECTION_ID]");
	$rescalculation = oci_execute($calculation);
	
	while($rowcalculation = oci_fetch_array($calculation)){
		if($rowcalculation['COL_RESULT'] < 0){
			$gainlossresult = "btn btn-success";
		}else{
			$b = $rowcalculation['COL_B'];
			$b_result = ($b) * ($rowgainlossdeviation[0]);
			if($rowcalculation['COL_RESULT'] > $b_result){
				$gainlossresult = "btn btn-danger";
				break;
			}else{
				$gainlossresult = "btn btn-success";
			}
		
		}
	}
	
	$inspection_date = date('Y-m-d', strtotime($row['INSPECTION_DATE']));
	
	if($rowhsesurvey[0] == 'SAFE'){
		$hseresult = "btn btn-success";
	}else{
		$hseresult = "btn btn-danger";
	}
	
	if($rowfcsurvey[0] == 'GOOD'){
		$fcresult = "btn btn-success";
	}else if($rowfcsurvey[0] == 'AVERAGE'){
		$fcresult = "btn btn-warning";
	}else{
		$fcresult = "btn btn-danger";
	}
	
	$data = array("inspection_id"=>$row['INSPECTION_ID'],"station"=>$station,"outlet_code"=>$outlet_code,"division"=>$division,"salesarea"=>$salesarea,"inspectedby"=>$inspected_by,"date"=>$inspection_date,"time"=>$row['INSPECTIONTIME'],"station_type"=>$station_type,"outlet_category"=>$outlet_category,"hseresult"=>$hseresult,"fcresult"=>$fcresult,"gainlossresult"=>$gainlossresult,"role"=>$role);
	array_push($type, $data);	

}

echo json_encode($type);

?>
