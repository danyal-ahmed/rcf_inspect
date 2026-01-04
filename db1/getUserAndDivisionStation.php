<?php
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

	$user_id = $_POST['user_name_option'];
	if(isset($_POST['multiple']) && $_POST['multiple'] == 1){
		$user_id = implode(',',$user_id);
	}

	$report_type = $_POST['report_type'];
	if($report_type == 'UC') { 
		$report_type = " st.status = '$report_type' ";
	}elseif($report_type == 'FIR') { 
		$report_type = " st.status is NULL ";
	}

	$dataArray = array();	
	
	$sql_station_id = oci_parse($conn, "select us.station_id from user_station us, stations st where us.user_id in ($user_id) and us.is_deleted=0 and $report_type 
	and us.station_id IN (select station_id from salesarea_station where salesarea_id IN 
			( select salesarea_id from sales_areas where division_id in ($division_id) )
		) and us.station_id = st.id order by st.name asc
	");
    $res_station_id= oci_execute($sql_station_id);

	
	$report_type = $_POST['report_type'];
	if($report_type == 'UC') { 
		$report_type = " status = '$report_type' ";
	}elseif($report_type == 'FIR') { 
		$report_type = " status is NULL ";
	}

	while($row = oci_fetch_row($sql_station_id)){
		$sql_stations = oci_parse($conn, "select id,name from stations where id=$row[0] and is_deleted=0 and $report_type ");
		$res_stations= oci_execute($sql_stations);
		$row2 = oci_fetch_row($sql_stations);
		
		$station_id = $row2[0]; // ID of the station
		$station_name = $row2[1]; // Name of the station
		
		$data = array("station_id"=>$station_id,"station_name"=>$station_name);
		array_push($dataArray, $data);
	} 
	
	echo json_encode($dataArray);
?>
