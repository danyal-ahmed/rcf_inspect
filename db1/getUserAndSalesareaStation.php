<?php
$db = "//172.16.28.29:1521/ORA11G" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
	$salesarea_id = $_POST['sales_area_option'];
	if(isset($_POST['multiple']) && $_POST['multiple'] == 1){
		$salesarea_id = implode(',',$salesarea_id);
	}


	$user_id = $_POST['user_name_option'];
	if(isset($_POST['multiple']) && $_POST['multiple'] == 1){
		$user_id = implode(',',$user_id);
	}

	$report_type = $_POST['report_type'];
	if($report_type == 'UC') { 
		$report_type = " status = '$report_type' ";
	}elseif($report_type == 'FIR') { 
		$report_type = " status is NULL ";
	}

	$dataArray = array();	
	
	$sql_stations = oci_parse($conn, "select id,name from stations where id IN 
	(select station_id from user_station where user_id in ($user_id) and is_deleted=0
	and station_id IN (select station_id from salesarea_station where is_deleted = 0 and $report_type AND salesarea_id in ($salesarea_id) ))
	and is_deleted=0 order by name asc");
	$res_stations= oci_execute($sql_stations);
	while($row2 = oci_fetch_row($sql_stations))
	{
		$station_id = $row2[0]; // ID of the station
		$station_name = $row2[1]; // Name of the station	
		$data = array("station_id"=>$station_id,"station_name"=>$station_name);
		array_push($dataArray, $data);
	} 
	
	echo json_encode($dataArray);
?>
