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
	$dataArray = array();	
	
	$sql_salesarea = oci_parse($conn, "select id,name from stations where is_deleted=0
	 and id IN (select station_id from salesarea_station where is_deleted=0 AND salesarea_id=$salesarea_id) order by name asc ");
    $res_salesarea= oci_execute($sql_salesarea);
	
	while($row = oci_fetch_row($sql_salesarea)){
		// sales_areas name and ID
		$data = array("station_id"=>$row[0],"station_name"=>$row[1]);
		array_push($dataArray, $data);
	} 
	
	echo json_encode($dataArray);
?>
