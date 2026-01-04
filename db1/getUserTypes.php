<?php
$db = "//172.16.28.29:1521/ORA11G" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
 
$dataArray = array();

$query = "select DISTINCT id,role from roles where is_deleted = 0 ORDER BY role ASC";


$sql = oci_parse($conn, $query);
$res = oci_execute($sql);

while($row = oci_fetch_row($sql)){

	$data = array("id"=>$row[0],"role"=>$row[1]);
	array_push($dataArray, $data);
}

echo json_encode($dataArray);


?>
