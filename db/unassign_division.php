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
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Unassign Division User',:user_id,CURRENT_TIMESTAMP,0,'Assignment')");			
	oci_bind_by_name($sql_logs, ':id', $l_id);
	oci_bind_by_name($sql_logs, ':user_id', $l_user_id);
	$res_logs = oci_execute($sql_logs);

}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
 
    $division_id = $_POST['id'];
    $user_id = $_POST['value'];
	$res="";
	
	$sql = oci_parse($conn, "update user_division set is_deleted=1 where user_id=$user_id and division_id=$division_id");
	$res = oci_execute($sql);
	
	$sql_salesarea = oci_parse($conn, "select id from sales_areas where division_id=$division_id and is_deleted=0");
	$res_salesarea = oci_execute($sql_salesarea);
	
	while($row_salesarea = oci_fetch_row($sql_salesarea)){

		$salesarea_id = $row_salesarea[0];
		$sql2 = oci_parse($conn, "update salesarea_user set is_deleted=1 where user_id=$user_id and salesarea_id=$salesarea_id");
		$res2 = oci_execute($sql2);
		
		$sql_station = oci_parse($conn, "select station_id from salesarea_station where salesarea_id=$salesarea_id and is_deleted=0");
		$res_station = oci_execute($sql_station);
		
		while($row_station = oci_fetch_row($sql_station)){
		
			$station_id = $row_station[0];
			$sql3 = oci_parse($conn, "update user_station set is_deleted=1 where user_id=$user_id and station_id=$station_id");
			$res3 = oci_execute($sql3);
		}
	}
	
    if($res){
        echo "Success";
    }
	else{
        echo "Failed";
    }

?>
