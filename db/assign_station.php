<?php
        $db = "//172.16.28.29:1521/ORA11G";


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
 
    $salesarea_id = $_POST['id'];
    $station_id = $_POST['value'];
	$res="";

	 
	$a_user_id = $_POST['user_id'];
    // $issuperadmin = $_SESSION['issuperadmin'];
    // $isadmin = $_SESSION['isadmin'];
    
    $sql_id = oci_parse($conn, "select max(id) from logs");			
    $res_id = oci_execute($sql_id); 
    $row_id = oci_fetch_row($sql_id); 
    $l_id = $row_id[0]+1;
    
    $sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Assign Sales Area Station',:user_id,CURRENT_TIMESTAMP,0,'Stations')");			
    oci_bind_by_name($sql_logs, ':id', $l_id);
    oci_bind_by_name($sql_logs, ':user_id', $a_user_id);
    $res_logs = oci_execute($sql_logs);





	$sql3 = oci_parse($conn, "select distinct user_id from salesarea_user where salesarea_id=$salesarea_id and is_deleted=0");
    $res3 = oci_execute($sql3);
	
	while($row3=oci_fetch_row($sql3)){
		$sql4 = oci_parse($conn, "update users set has_update=1 where id=$row3[0] and is_deleted=0");
		$res4 = oci_execute($sql4);
	}
	
	$sql1 = oci_parse($conn, "select id from salesarea_station where station_id=$station_id and salesarea_id=$salesarea_id");
    $res1 = oci_execute($sql1);
	$row1 = oci_fetch_row($sql1);

	$sql_id = oci_parse($conn, "select max(id) from salesarea_station");
    $res_id = oci_execute($sql_id);
	$row_id = oci_fetch_row($sql_id);	
	$id=$row_id[0]+1;
	
	if($row1[0]==null){
		$sql = oci_parse($conn, "INSERT INTO salesarea_station (id,salesarea_id, station_id, is_deleted) VALUES (:id,:salesarea_id,:station_id,0)");
		oci_bind_by_name($sql, ':id', $id);
		oci_bind_by_name($sql, ':salesarea_id', $salesarea_id);
		oci_bind_by_name($sql, ':station_id', $station_id);
		$res = oci_execute($sql);

	}
	else{
		$sql = oci_parse($conn, "update salesarea_station set is_deleted=0 where salesarea_id=$salesarea_id and station_id=$station_id");
		$res = oci_execute($sql);
	}
	
	$sql9 = oci_parse($conn, "select distinct user_id from salesarea_user where salesarea_id=$salesarea_id and is_deleted=0");
    $res9 = oci_execute($sql9);	
	while($row_salesarea_user = oci_fetch_row($sql9)){		
		//if($row_salesarea_user[0] != null){
			$user_id = $row_salesarea_user[0];
			$sql7 = oci_parse($conn, "select station_id from user_station where user_id=$user_id and station_id=$station_id and is_deleted=0");
			$res7 = oci_execute($sql7);
			$row7 = oci_fetch_row($sql7);
			if($row7[0] == null){		
				$sql_id = oci_parse($conn, "select max(id) from user_station");
				$res_id = oci_execute($sql_id);
				$row_id = oci_fetch_row($sql_id);	
				$id=$row_id[0]+1;
				
				$sql = oci_parse($conn, "INSERT INTO user_station (id,user_id, station_id, is_deleted,creation_date) VALUES (:id,:user_id,:station_id,0,CURRENT_DATE)");
				oci_bind_by_name($sql, ':id', $id);
				oci_bind_by_name($sql, ':user_id', $user_id);
				oci_bind_by_name($sql, ':station_id', $station_id);
				$res = oci_execute($sql);
			}else{
				$sql = oci_parse($conn, "update user_station set is_deleted=0 where station_id=$station_id and user_id=$user_id");
				$res = oci_execute($sql);
			}
		//}	
	} 
	
	$r = oci_commit($conn);
	if (!$r) {
		$e = oci_error($conn);
		trigger_error(htmlentities($e['message']), E_USER_ERROR);
	} else {
		echo "Success";
	}
	/*
    if($res){
        echo "Success";
    }
	else{
        echo "Failed";
    } */

?>
