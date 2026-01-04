<?php
$db = "//172.16.28.29:1521/ORA11G";


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
	session_start();
	$l_user_id = $_SESSION['user_id'];
	
	$sql_id = oci_parse($conn, "select max(id) from logs");			
	$res_id = oci_execute($sql_id);
	$row_id = oci_fetch_row($sql_id);
	$l_id = $row_id[0]+1;
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Unassign Sales Area User',:user_id,CURRENT_TIMESTAMP,0,'Assignment')");			
	oci_bind_by_name($sql_logs, ':id', $l_id);
	oci_bind_by_name($sql_logs, ':user_id', $l_user_id);
	$res_logs = oci_execute($sql_logs);

}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
 
    $salesarea_id = $_POST['id'];
    $user_id = $_POST['value'];
	$res="";
	
	$sql = oci_parse($conn, "update salesarea_user set is_deleted=1 where user_id=$user_id and salesarea_id=$salesarea_id");
	$res = oci_execute($sql);
	
	$sql2 = oci_parse($conn, "select count(id) from salesarea_user where user_id=$user_id and is_deleted=0");
	$res2 = oci_execute($sql2);
	$row2 = oci_fetch_row($sql2);
	
	if($row2[0]<2){
		$sql_check = oci_parse($conn, "select division_id from sales_areas where id=$salesarea_id and is_deleted=0");
		$res_check = oci_execute($sql_check);
		$row_check = oci_fetch_row($sql_check);
		$division_id = $row_check[0];
		
		$sql3 = oci_parse($conn, "update user_division set is_deleted=1 where user_id=$user_id and division_id=$division_id");
		$res3 = oci_execute($sql3);
	}
	
	$sql_station = oci_parse($conn, "select station_id from salesarea_station where salesarea_id=$salesarea_id and is_deleted=0");
	$res_station = oci_execute($sql_station);
	
	while($row_station = oci_fetch_row($sql_station)){	
		$station_id = $row_station[0];
		$sql4 = oci_parse($conn, "update user_station set is_deleted=1 where user_id=$user_id and station_id=$station_id");
		$res4 = oci_execute($sql4);
	}
	
	
	$r = oci_commit($conn);
	
	if (!$r) {
		$e = oci_error($conn);
		trigger_error(htmlentities($e['message']), E_USER_ERROR);
	} else {
		echo "I have committed";
	}	
	
?>
