<?php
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
		$station_id[] = $row0[0]; // station ID of the retail outlet code
	}
	$station_id_string = implode(',',$station_id);
	
	$sql_salesarea_id = oci_parse($conn, "select salesarea_id from salesarea_station where station_id in ($station_id_string) and is_deleted=0");
    $res_salesarea_id= oci_execute($sql_salesarea_id);
	
	while($row = oci_fetch_row($sql_salesarea_id)){
		$sql_salesarea = oci_parse($conn, "select id,name from sales_areas where id=$row[0] and is_deleted=0");
		$res_salesarea= oci_execute($sql_salesarea);
		$row2 = oci_fetch_row($sql_salesarea);
		
		$salesarea_id = $row2[0]; // salesarea ID of the station
		$salesarea_name = $row2[1]; // salesarea Name of the station
		
		$data = array("salesarea_id"=>$salesarea_id,"salesarea_name"=>$salesarea_name);
		array_push($dataArray, $data);
	} 
	
	echo json_encode($dataArray);
?>
