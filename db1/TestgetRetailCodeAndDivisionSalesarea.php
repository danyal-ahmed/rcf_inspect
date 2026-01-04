<?php
$db = "//172.16.28.29:1521/ORA11G" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
	$division_id = $_POST['division_option'];
	$outlet_code = $_POST['retail_code_option'];
	$dataArray = array();	
	
	$sql_salesarea = oci_parse($conn, "select id,name from sales_areas where division_id = $division_id and is_deleted=0
	 and id IN (select salesarea_id from salesarea_station where is_deleted=0 AND station_id IN
					( select id from stations where outlet_code='$outlet_code' AND is_deleted=0)
				) order by name asc");
    $res_salesarea= oci_execute($sql_salesarea);
	
	while($row = oci_fetch_row($sql_salesarea)){
		// sales_areas name and ID
		$data = array("salesarea_id"=>$row[0],"salesarea_name"=>$row[1]);
		array_push($dataArray, $data);
	} 
	
	echo json_encode($dataArray);
?>
