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
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Assign Division User',:user_id,CURRENT_TIMESTAMP,0,'Assignment')");			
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

		
	$sql1 = oci_parse($conn, "select id from user_division where user_id=$user_id and division_id=$division_id and is_deleted=0");
    $res1 = oci_execute($sql1);
	$row1 = oci_fetch_row($sql1);
	
	$sql_id = oci_parse($conn, "select max(id) from user_division");
    $res_id = oci_execute($sql_id);
	$row_id = oci_fetch_row($sql_id);	
	$id=$row_id[0]+1;
	
	if($row1[0]==null){
		$sql = oci_parse($conn, "INSERT INTO user_division (id,user_id, division_id, is_deleted) VALUES (:id,:user_id,:division_id,0)");
		oci_bind_by_name($sql, ':id', $id);
		oci_bind_by_name($sql, ':user_id', $user_id);
		oci_bind_by_name($sql, ':division_id', $division_id);
		$res = oci_execute($sql);
	
		$sql_salesarea = oci_parse($conn, "select id from sales_areas where division_id=$division_id and is_deleted=0");
		$res_salesarea = oci_execute($sql_salesarea);
		
		while($row_salesarea = oci_fetch_row($sql_salesarea)){
			
			$salesarea_id = $row_salesarea[0];
			
			////////////////////////// SALESAREA USER //////////////////////////
			
			$check_salesareauser = oci_parse($conn, "select id from salesarea_user where user_id=$user_id and salesarea_id=$salesarea_id and is_deleted=0");
			$res_check_salesareauser = oci_execute($check_salesareauser);
			$row_check_salesareauser = oci_fetch_row($check_salesareauser);
			
			if($row_check_salesareauser[0]==null){
			
				$sql_id1 = oci_parse($conn, "select max(id) from salesarea_user");
				$res_id1 = oci_execute($sql_id1);
				$row_id1 = oci_fetch_row($sql_id1);	
				$id1=$row_id1[0]+1;
				
				$sql2 = oci_parse($conn, "INSERT INTO salesarea_user (id,user_id, salesarea_id, is_deleted) VALUES (:id,:user_id,:salesarea_id,0)");
				oci_bind_by_name($sql2, ':id', $id1);
				oci_bind_by_name($sql2, ':user_id', $user_id);
				oci_bind_by_name($sql2, ':salesarea_id', $salesarea_id);
				$res2 = oci_execute($sql2);
			}
			else{
				$salesarea_user_confirm = oci_parse($conn, "update salesarea_user set is_deleted=0 where user_id=$user_id and salesarea_id=$salesarea_id");
				$res_salesarea_user_confirm = oci_execute($salesarea_user_confirm);
			}
			
			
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
	}
	else{
		$sql = oci_parse($conn, "update user_division set is_deleted=0 where user_id=$user_id and division_id=$division_id");
		$res = oci_execute($sql);
	}
	
	$r = oci_commit($conn);
	
	if (!$r) {
		$e = oci_error($conn);
		trigger_error(htmlentities($e['message']), E_USER_ERROR);
	} else {
		echo "I have committed";
	}

?>
