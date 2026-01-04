<?php
        $db = "//172.16.28.29:1521/ORA11G" ;


		if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
		{
				//echo "Successfully connected to Oracle<br>";
		}else{
			$err = oci_error();
			echo "Connection failed" . $err['text'];
		}
 
    $salesarea_id = $_POST['id'];
    $user_id = $_POST['value'];
	$res="";
	
	$sql2 = oci_parse($conn, "update users set has_update=1 where id=$user_id");
    $res2 = oci_execute($sql2);
	$row2 = oci_fetch_row($sql2);
		
	$sql1 = oci_parse($conn, "select id from salesarea_user where user_id=$user_id and salesarea_id=$salesarea_id and is_deleted=0");
    $res1 = oci_execute($sql1);
	$row1 = oci_fetch_row($sql1);
	
	$sql_id = oci_parse($conn, "select max(id) from salesarea_user");
    $res_id = oci_execute($sql_id);
	$row_id = oci_fetch_row($sql_id);	
	$id=$row_id[0]+1;	
	
	if($row1[0]==null){
		$sql = oci_parse($conn, "INSERT INTO salesarea_user (id,user_id, salesarea_id, is_deleted) VALUES (:id,:user_id,:salesarea_id,0)");
		oci_bind_by_name($sql, ':id', $id);
		oci_bind_by_name($sql, ':salesarea_user', $salesarea_user);
		oci_bind_by_name($sql, ':user_id', $user_id);
		oci_bind_by_name($sql, ':salesarea_id', $salesarea_id);
		$res = oci_execute($sql);
		
		$sql_station = oci_parse($conn, "select station_id from salesarea_station where salesarea_id=$salesarea_id and is_deleted=0");
		$res_station = oci_execute($sql_station);
		
		while($row_station = oci_fetch_row($sql_station)){
		
			$sql_id2 = oci_parse($conn, "select max(id) from user_station");
			$res_id2 = oci_execute($sql_id2);
			$row_id2 = oci_fetch_row($sql_id2);	
			$id2=$row_id2[0]+1;
		
			$station_id = $row_station[0];
			$sql3 = oci_parse($conn, "INSERT INTO user_station (id,user_id, station_id, is_deleted) VALUES (:id,:user_id,:station_id,0)");
			oci_bind_by_name($sql3, ':id', $id2);
			oci_bind_by_name($sql3, ':user_id', $user_id);
			oci_bind_by_name($sql3, ':station_id', $station_id);
			$res3 = oci_execute($sql3);
		}		
	}
	else{
		$sql = oci_parse($conn, "update salesarea_user set is_deleted=0 where user_id=$user_id and salesarea_id=$salesarea_id");
		$res = oci_execute($sql);
	}
	
	$r = oci_commit($conn);
	if (!$r) {
		$e = oci_error($conn);
		trigger_error(htmlentities($e['message']), E_USER_ERROR);
	} else {
		echo "I have committed";
	}

	/*
	if($res){
		$e = "Success";
		oci_execute($sql);
	}else{
		$e = oci_error($sql);
	}
	echo $e;
	*/
	/*
    if($res){
        echo "Success";
    }
	else{
        echo "Failed";
    }*/

?>
