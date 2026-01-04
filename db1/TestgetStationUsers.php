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
	
	$sql_users = oci_parse($conn, "select id,full_name from users where id IN 
	(select distinct user_id from user_station where station_id=$station_id and is_deleted=0)
	and is_deleted=0 order by full_name asc");
	
	$res_sql_users = oci_execute($sql_users);
	while($row2 = oci_fetch_row($sql_users)){
		
		$user_id = $row2[0]; // salesarea ID of the station
		$user_name = $row2[1]; // salesarea Name of the station
		
		$data = array("user_id"=>$user_id,"user_name"=>$user_name);
		array_push($dataArray, $data);
	} 
	
	echo json_encode($dataArray);
?>
