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
	if(isset($_POST['multiple']) && $_POST['multiple'] == 1){
		$station_id = implode(',',$station_id);
	}

	$salesarea_option = $_POST['sales_area_option'];
	if(isset($_POST['multiple']) && $_POST['multiple'] == 1){
		$salesarea_option = implode(',',$salesarea_option);
	}

	$dataArray = array();	

	$sql_station = oci_parse($conn, "select outlet_code from stations where id in ($station_id) and is_deleted=0");
	$res_station= oci_execute($sql_station);
	$row = oci_fetch_row($sql_station);
	
	$data = array("outlet_code"=>$row[0]);
	array_push($dataArray, $data);

	echo json_encode($dataArray);
?>
