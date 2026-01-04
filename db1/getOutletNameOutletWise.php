<?php
$db = "//172.16.28.29:1521/ORA11G" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
$station_id=$_POST['outlet_code_option']; 
$dataArray = array();

$query = "select id,name from stations where id = $station_id AND is_deleted = 0 ";


$sql = oci_parse($conn, $query);
$res = oci_execute($sql);

while($row = oci_fetch_row($sql)){

	$data = array("id"=>$row[0],"station_name"=>$row[1]);
	array_push($dataArray, $data);
}

echo json_encode($dataArray);


?>
