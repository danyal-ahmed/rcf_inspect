<?php
$db = "//172.16.28.29:1521/ORA11G" ;
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
	$station_id = $_POST['station_option'];
	if(isset($_POST['multiple']) && $_POST['multiple'] == 1){
		$station_id = implode(',',$station_id);
	}

	$dataArray = array();
	
	$sql_salesarea_id = oci_parse($conn, "select salesarea_id from salesarea_station where station_id in ($station_id) and is_deleted=0");
    $res_salesarea_id= oci_execute($sql_salesarea_id);

	while($row1 = oci_fetch_row($sql_salesarea_id)){
		$salesarea_id[] = $row1[0]; // sales area ID of the station
	}

	$salesarea_id = implode(',',$salesarea_id);
	$salesarea_id_string = "AND id in ($salesarea_id) ";



	$sql_division_id = oci_parse($conn, "select division_id from sales_areas where 1=1 $salesarea_id_string and is_deleted=0");
    $res_division_id= oci_execute($sql_division_id);
	while($row2 = oci_fetch_row($sql_division_id)){
		$division_id[] = $row2[0]; // division ID of the station
	}
	$division_id = implode(',',$division_id);
	$division_id_string = "AND id in ($division_id) ";


	$sql_division_name = oci_parse($conn, "select id, name from divisions where 1=1 $division_id_string and is_deleted=0 order by name asc");
    $res_division_name= oci_execute($sql_division_name);
	
	while($row3 = oci_fetch_row($sql_division_name)){
		$division_name = $row3[1]; // division name of the station
		$data = array("division_id"=>$row3[0],"division_name"=>$division_name);
		array_push($dataArray, $data);
	} 
	
	echo json_encode($dataArray);
?>
