<?php

session_start();
$user_id = $_SESSION['user_id'];

$db = "//172.16.28.29:1521/ORA11G" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
 
$dataArray = array();

$sql = oci_parse($conn, "select distinct s.id,s.name from sales_areas s, salesarea_user su where su.salesarea_id =s.id and su.user_id= $user_id and su.is_deleted=0 order by s.name desc");
$res = oci_execute($sql);

while($row = oci_fetch_row($sql)){
	$data = array("salesarea_id"=>$row[0],"salesarea_name"=>$row[1]);
	array_push($dataArray, $data);
}

echo json_encode($dataArray);

?>
