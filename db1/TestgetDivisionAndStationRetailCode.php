<?php
$db = "//172.16.28.29:1521/ORA11G" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
	$station_id = $_POST['station_option'];
	$dataArray = array();	
	
	$sql_station_retailcode = oci_parse($conn, "select outlet_code from stations where id=$station_id and is_deleted=0");
	$res_station_retailcode= oci_execute($sql_station_retailcode);
	$row = oci_fetch_row($sql_station_retailcode);
	
	$data = array("outlet_code"=>$row[0]);
	array_push($dataArray, $data);
	
	echo json_encode($dataArray);
?>
