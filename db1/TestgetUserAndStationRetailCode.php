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
	
	$sql = oci_parse($conn, "select outlet_code from stations where id=$station_id and is_deleted=0 order by outlet_code asc");
    $res = oci_execute($sql);
	
	while($row = oci_fetch_row($sql)){
		$data = array("outlet_code"=>$row[0]);
		array_push($dataArray, $data);
	}
	
	echo json_encode($dataArray);
?>
