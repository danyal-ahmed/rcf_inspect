<?php
$db = "(DESCRIPTION=(ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = 172.16.4.197)(PORT = 1521)))(CONNECT_DATA=(SID=ORA11G)))" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = OCIError();
	echo "Connection failed" . $err[text];
}
	$division_id = $_POST['division_option'];
	$dataArray = array();	
	
	$sql_salesarea = oci_parse($conn, "select id from sales_areas where division_id = $division_id and is_deleted=0");
    $res_salesarea= oci_execute($sql_salesarea);
	
	while($row = oci_fetch_row($sql_salesarea)){
		$sql_station_id = oci_parse($conn, "select station_id from salesarea_station where salesarea_id = $row[0] and is_deleted=0");
		$res_station_id= oci_execute($sql_station_id);
		while($row1 = oci_fetch_row($sql_station_id)){
			
			$sql = oci_parse($conn, "select id,name from stations where id = $row1[0] and is_deleted=0");
			$res = oci_execute($sql);
			while($row2 = oci_fetch_row($sql)){
				$data = array("station_id"=>$row2[0],"station_name"=>$row2[1]);
				array_push($dataArray, $data);
			}	
		}
	} 
	
	echo json_encode($dataArray);
?>
