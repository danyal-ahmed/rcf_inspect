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
			
			$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Assign Sales Area User',:user_id,CURRENT_TIMESTAMP,0,'Assignment')");			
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
	$check=0;
	/*
	$sql2 = oci_parse($conn, "update users set has_update=1 where id=$user_id and is_deleted=0");
    $res2 = oci_execute($sql2);
	$row2 = oci_fetch_row($sql2);*/
		
	$sql1 = oci_parse($conn, "select id from salesarea_user where user_id=$user_id and salesarea_id=$salesarea_id and is_deleted=0");
    $res1 = oci_execute($sql1);
	$row1 = oci_fetch_row($sql1);

	if($row1[0]==null){
		$sql_id = oci_parse($conn, "select max(id) from salesarea_user");
		$res_id = oci_execute($sql_id);
		$row_id = oci_fetch_row($sql_id);	
		$id=$row_id[0]+1;
		
		$sql = oci_parse($conn, "INSERT INTO salesarea_user (id,user_id, salesarea_id, is_deleted) VALUES (:id,:user_id,:salesarea_id,0)");
		oci_bind_by_name($sql, ':id', $id);
		oci_bind_by_name($sql, ':user_id', $user_id);
		oci_bind_by_name($sql, ':salesarea_id', $salesarea_id);
		$res = oci_execute($sql);
		
		$sql_station = oci_parse($conn, "select station_id from salesarea_station where salesarea_id=$salesarea_id and is_deleted=0");
		$res_station = oci_execute($sql_station);
		
		while($row_station = oci_fetch_row($sql_station)){

			$station_id = $row_station[0];
			
			////////////////////////// USER STATION //////////////////////////
				
			$check_userstation = oci_parse($conn, "select id from user_station where user_id=$user_id and station_id=$station_id and is_deleted=0");
			$res_check_userstation = oci_execute($check_userstation);
			$row_check_userstation = oci_fetch_row($check_userstation);				
			
			if($row_check_userstation[0]==null){
			$sql_id2 = oci_parse($conn, "select max(id) from user_station");
			$res_id2 = oci_execute($sql_id2);
			$row_id2 = oci_fetch_row($sql_id2);	
			$id2=$row_id2[0]+1;
				$sql3 = oci_parse($conn, "INSERT INTO user_station (id,user_id, station_id, is_deleted) VALUES (:id,:user_id,:station_id,0)");
				oci_bind_by_name($sql3, ':id', $id2);
				oci_bind_by_name($sql3, ':user_id', $user_id);
				oci_bind_by_name($sql3, ':station_id', $station_id);
				$res3 = oci_execute($sql3);
			} else{
				$user_station_confirm = oci_parse($conn, "update user_station set is_deleted=0 where user_id=$user_id and station_id=$station_id");
				$res_user_station_confirm = oci_execute($user_station_confirm);
			}
		}		
	}
	else{
		$sql = oci_parse($conn, "update salesarea_user set is_deleted=0 where user_id=$user_id and salesarea_id=$salesarea_id");
		$res = oci_execute($sql);
	}
	
	$hasupdate = oci_parse($conn, "update users set has_update=1 where id=$user_id and is_deleted=0");
    	$res_hasupdate = oci_execute($hasupdate);
	//$err = oci_error($sql);
	
	$r = oci_commit($conn);
	if (!$r) {
		$e = oci_error($conn);
		trigger_error(htmlentities($e['message']), E_USER_ERROR);
	} else {
		echo "I have committed";
	}

?>
