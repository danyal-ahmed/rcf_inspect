<?php

session_start();
$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

$db = "//172.16.28.29:1521/ORA11G" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
	$dataArray = array();	

	if($role == 'Admin'){
	$sql_division_name = oci_parse($conn, "select distinct d.id,d.name from user_division, divisions  ";
    $res_division_name= oci_execute($sql_division_name); } else{
	//$sql_division_name = oci_parse($conn, "select distinct d.id,d.name from user_division ud, divisions d where ud.division_id=d.id and ud.user_id= $user_id and ud.is_deleted=0 order by d.name asc");
    //$res_division_name= oci_execute($sql_division_name); }
	
	while($row = oci_fetch_row($sql_division_name)){
		
		$data = array("division_id"=>$row[0],"division_name"=>$row[1]);
		array_push($dataArray, $data);
	} 
	
	echo json_encode($dataArray);
?>
