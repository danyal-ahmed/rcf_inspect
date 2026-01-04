<?php

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

$db = "//172.16.28.29:1521/ORA11G" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
	$outlet_code = $_POST['retailcode_option'];
	if(isset($_POST['multiple']) && $_POST['multiple'] == 1){
		$outlet_code = implode("','",$outlet_code);
	}	
	$dataArray = array();	
	
	$sql_station_id = oci_parse($conn, "select id from stations where outlet_code in ('$outlet_code') and is_deleted=0");
    $res_station_id= oci_execute($sql_station_id);
	while($row0 = oci_fetch_row($sql_station_id)){
		$station_id[] = $row0[0];
	}	
	$station_id_string = implode(',',$station_id);

	$sql_salesarea_id = oci_parse($conn, "select salesarea_id from salesarea_station where station_id in ($station_id_string) and is_deleted=0");
    $res_salesarea_id= oci_execute($sql_salesarea_id);
	while($row1 = oci_fetch_row($sql_salesarea_id)){
		$salesarea_id[] = $row1[0];
	}
	$salesarea_id_string = implode(',',$salesarea_id);
	
	$sql_division_id = oci_parse($conn, "select division_id from sales_areas where id in ($salesarea_id_string) and is_deleted=0");
    $res_division_id= oci_execute($sql_division_id);
	while($row2 = oci_fetch_row($sql_division_id)){
		$division_id[] = $row2[0];
	}
	$division_id_string = implode(',',$division_id);
	
	$sql_division_name = oci_parse($conn, "select id, name from divisions where id in ($division_id_string) and is_deleted=0  order by name asc");
    $res_division_name= oci_execute($sql_division_name);
	
	while($row3 = oci_fetch_row($sql_division_name)){
		$division_name = $row3[1]; // division ID,name of the retail outlet code
		$data = array("division_id"=>$row3[0],"division_name"=>$division_name);
		array_push($dataArray, $data);
	} 
	
	echo json_encode($dataArray);
?>
