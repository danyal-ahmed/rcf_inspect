<?php

session_start();

$db = "//172.16.28.29:1521/ORA11G" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
	$dataArray = array();	
	
	$sql_users = oci_parse($conn, "select st.id,st.outlet_code from stations st where st.is_deleted=0 order by st.outlet_code asc");
	
	$res_users= oci_execute($sql_users);
	
	while($row = oci_fetch_row($sql_users)){
		$station_id = $row[0]; // salesarea ID of the station
		$station_outlet_code = $row[1]; // salesarea Name of the station
		
		$data = array("station_id"=>$station_id,"station_outlet_code"=>$station_outlet_code);
		array_push($dataArray, $data);
	} 
	
	echo json_encode($dataArray);
?>
