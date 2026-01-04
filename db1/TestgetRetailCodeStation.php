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

	$dataArray = array();	
	
	$sql = oci_parse($conn, "select id,name from stations where outlet_code = '$outlet_code' and is_deleted=0");
    $res = oci_execute($sql);
	
	while($row = oci_fetch_row($sql)){
		$data = array("station_id"=>$row[0],"station_name"=>$row[1]);
		array_push($dataArray, $data);
	}
	
	echo json_encode($dataArray);
?>
