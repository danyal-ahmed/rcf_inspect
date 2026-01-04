<?php
session_start();
$user_id = $_SESSION['user_id'];
$role = strtoupper($_SESSION['role']);

$db = "//172.16.28.29:1521/ORA11G" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
	$division_id = $_POST['division_option'];
	if(isset($_POST['multiple']) && $_POST['multiple'] == 1){
		$division_id = implode(',',$division_id);
	}
	$report_type = $_POST['report_type'];
	if($report_type == 'UC') { 
		$report_type = " st.status = '$report_type' ";
	}elseif($report_type == 'FIR') { 
		$report_type = " st.status is NULL ";
	}
	$dataArray = array();	
	
	if ($role <> 'DIVISIONAL ENGINEER') {
	$sql_station_id = oci_parse($conn, "select ss.station_id from salesarea_station ss, stations st 
	where ss.is_deleted=0 and ss.station_id = st.id and $report_type and ss.salesarea_id IN 
		(select id from sales_areas where division_id in ( $division_id ) and is_deleted=0)
	order by st.outlet_code asc");

	} else {
		$sql_station_id = oci_parse($conn, "select ss.station_id from salesarea_station ss, stations st 
	where ss.is_deleted=0 and ss.station_id = st.id and $report_type and ss.salesarea_id IN 
		(select id from sales_areas where division_id in ( $division_id ) and is_deleted=0 and id IN (SELECT distinct st.SALESAREA_ID from salesarea_station st
		JOIN user_station us ON st.STATION_ID = us.STATION_ID
	WHERE
			us.user_id = ".$user_id."
		AND st.IS_DELETED = 0
		AND us.is_deleted = 0) and ss.station_id IN (select station_id from user_station where user_id= ".$user_id." and is_deleted=0))
	order by st.outlet_code asc");
	}
	$res_station_id= oci_execute($sql_station_id);

	$report_type = $_POST['report_type'];
	if($report_type == 'UC') { 
		$report_type = " status = '$report_type' ";
	}elseif($report_type == 'FIR') { 
		$report_type = " status is NULL ";
	}	

	while($row1 = oci_fetch_row($sql_station_id)){
			
			$sql = oci_parse($conn, "select outlet_code from stations where id = $row1[0] and is_deleted=0 and $report_type ");
			$res = oci_execute($sql);
			while($row2 = oci_fetch_row($sql)){
				$data = array("outlet_code"=>$row2[0]);
				array_push($dataArray, $data);
			}	
		}
	
	echo json_encode($dataArray);
?>
