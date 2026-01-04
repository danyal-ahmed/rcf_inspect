<?php
$db = "(DESCRIPTION=(ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = 172.16.4.197)(PORT = 1521)))(CONNECT_DATA=(SID=ORA11G)))" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = OCIError();
	echo "Connection failed" . $err[text];
}
 
	$station_id = $_POST['station_option'];
	
	$dataArray = array();
	
	$sql_salesarea_id = oci_parse($conn, "select salesarea_id from salesarea_station where station_id=$station_id and is_deleted=0");
    $res_salesarea_id= oci_execute($sql_salesarea_id);
	$row1 = oci_fetch_row($sql_salesarea_id);
	$salesarea_id = $row1[0]; // sales area ID of the station
	
	$sql_division_id = oci_parse($conn, "select division_id from sales_areas where id=$salesarea_id and is_deleted=0");
    $res_division_id= oci_execute($sql_division_id);
	$row2 = oci_fetch_row($sql_division_id);
	$division_id = $row2[0]; // division ID of the station
	
	$sql_division_name = oci_parse($conn, "select name from divisions where id=$division_id and is_deleted=0");
    $res_division_name= oci_execute($sql_division_name);
	
	while($row3 = oci_fetch_row($sql_division_name)){
		$division_name = $row3[0]; // division name of the station
		$data = array("division_id"=>$division_id,"division_name"=>$division_name);
		array_push($dataArray, $data);
	} 
	
	echo json_encode($dataArray);
?>
