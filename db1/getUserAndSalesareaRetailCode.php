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


	$dataArray = array();	
	
	$sql_stations = oci_parse($conn, "select outlet_code from stations where id IN 
	(select station_id from user_station where user_id in ($user_id) and is_deleted=0
	and station_id IN (select station_id from salesarea_station where is_deleted = 0 AND salesarea_id in ($salesarea_id) ))
	and is_deleted=0 order by outlet_code asc");
	$res_stations= oci_execute($sql_stations);
	while($row2 = oci_fetch_row($sql_stations))
	{
		$outlet_code = $row2[0]; // ID of the station
		
		$data = array("outlet_code"=>$outlet_code);
		array_push($dataArray, $data);
	} 
	
	echo json_encode($dataArray);
?>
