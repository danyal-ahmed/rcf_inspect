<?php
$db = "//172.16.28.29:1521/ORA11G";

session_start();

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{	
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
/* 
$data = array();
$type = array();
*/
$gainlossdeviation = oci_parse($conn, "select value from gainlossdeviation where id=1");
$resgainlossdeviation = oci_execute($gainlossdeviation);
$rowgainlossdeviation = oci_fetch_row($gainlossdeviation);

$sql = oci_parse($conn, "select * from (select * from inspections where is_deleted=0 and deactivate_status=0 order by inspection_date desc) where ROWNUM=1");
$res = oci_execute($sql);
    
while($row = oci_fetch_array($sql)){ 
	
	$inspection_id = $row['INSPECTION_ID'];
	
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
	
	$date = date('Y-m-d', strtotime($row['INSPECTION_DATE']));
	$time = $row['INSPECTIONTIME'];
	
	$_SESSION['inspection_id']=$inspection_id;
	$_SESSION['station']=$station;
	$_SESSION['outlet_code']=$outlet_code;
	$_SESSION['division']=$division;
	$_SESSION['sales_area']=$salesarea;
	$_SESSION['date']=$date;
	$_SESSION['time']=$time;
	$_SESSION['station_type']=$station_type;
	$_SESSION['outlet_category']=$outlet_category;
	
	$calculation = oci_parse($conn, "select * from calculation where inspection_id=$row[INSPECTION_ID]");
	$rescalculation = oci_execute($calculation);
	
	while($rowcalculation = oci_fetch_array($calculation)){
		if($rowcalculation['COL_RESULT'] < 0){
			// no action
		}else{
			$b = $rowcalculation['COL_B'];
			$b_result = ($b) * ($rowgainlossdeviation[0]);
			if($rowcalculation['COL_RESULT'] > $b_result){
				// call email file here
				break;
			}else{
				// no action
			}
		
		}
	}
	
	/*
	$data = array("inspection_id"=>$row['INSPECTION_ID'],"station"=>$station,"outlet_code"=>$outlet_code,"division"=>$division,"salesarea"=>$salesarea,"inspectedby"=>$inspected_by,"date"=>$inspection_date,"time"=>$row['INSPECTIONTIME'],"station_type"=>$station_type,"outlet_category"=>$outlet_category,"hseresult"=>$hseresult,"fcresult"=>$fcresult,"gainlossresult"=>$gainlossresult);
	array_push($type, $data);	*/

}

// echo json_encode($type);

?>
