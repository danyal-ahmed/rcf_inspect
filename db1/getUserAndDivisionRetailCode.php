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

	$dataArray = array();	
	
	$sql_station_id = oci_parse($conn, "select us.station_id from user_station us, stations st where us.user_id in($user_id) and us.is_deleted=0
	and us.station_id IN (select station_id from salesarea_station where salesarea_id IN 
			( select salesarea_id from sales_areas where division_id in ( $division_id ) )
		) and us.station_id = st.id order by st.outlet_code asc
	");
    $res_station_id= oci_execute($sql_station_id);
	
	while($row = oci_fetch_row($sql_station_id)){
		$sql_stations = oci_parse($conn, "select outlet_code from stations where id=$row[0] and is_deleted=0");
		$res_stations= oci_execute($sql_stations);
		$row2 = oci_fetch_row($sql_stations);
		
		$outlet_code = $row2[0]; // retail outlet code of the station
		
		$data = array("outlet_code"=>$outlet_code);
		array_push($dataArray, $data);
	} 
	
	echo json_encode($dataArray);
?>
