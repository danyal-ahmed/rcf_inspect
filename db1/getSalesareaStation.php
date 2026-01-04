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
	$salesarea_id = $_POST['salesarea_option'];
	if(isset($_POST['multiple']) && $_POST['multiple'] == 1){
		$salesarea_id = implode(',',$salesarea_id);
	}

	$report_type = $_POST['report_type'];
	if($report_type == 'UC') { 
		$report_type = " st.status = '$report_type' ";
	}elseif($report_type == 'FIR') { 
		$report_type = " st.status is NULL ";
	}	

	$dataArray = array();		

	if ($role <> 'DIVISIONAL ENGINEER') {
	$sql_station_id = oci_parse($conn, "select ss.station_id from salesarea_station ss, stations st where ss.salesarea_id in ( $salesarea_id ) and ss.is_deleted=0 and $report_type and ss.station_id = st.id order by st.name asc");
	} else {
		$sql_station_id = oci_parse($conn, "select ss.station_id from salesarea_station ss, stations st where ss.salesarea_id in ( $salesarea_id ) and ss.is_deleted=0 and $report_type and ss.station_id = st.id and ss.station_id IN (select station_id from user_station where user_id= ".$user_id." and is_deleted=0) order by st.name asc");
	}
	$res_station_id= oci_execute($sql_station_id);
	while($row1 = oci_fetch_row($sql_station_id)){
		
		$sql = oci_parse($conn, "select id,name from stations where id = $row1[0] and is_deleted=0");
		$res = oci_execute($sql);
		while($row2 = oci_fetch_row($sql)){
			$data = array("station_id"=>$row2[0],"station_name"=>$row2[1]);
			array_push($dataArray, $data);
		}	
	}
	
	echo json_encode($dataArray);
?>
