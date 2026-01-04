<?php
    $db = "//172.16.28.29:1521/ORA11G";


	if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
	{
	
		session_start();
	
		$user_id = $_SESSION['user_id'];
		
		$sql_id1 = oci_parse($conn, "select max(id) from logs");			
		$res_id1 = oci_execute($sql_id1);
		$row_id1 = oci_fetch_row($sql_id1);
		$id = $row_id1[0]+1;
		
		$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Add New Visit Plan',:user_id,CURRENT_TIMESTAMP,0,'Visit Plans')");			
		oci_bind_by_name($sql_logs, ':id', $id);
		oci_bind_by_name($sql_logs, ':user_id', $user_id);
		$res_logs = oci_execute($sql_logs);
	
	
	}else{
		$err = oci_error();
		echo "Connection failed" . $err['text'];
	}
 
    $userid=$_POST['userid'];
    $loc_code=$_POST['loc_code'];
    $loc_type=$_POST['loc_type'];
    $visit_date=$_POST['visit_date'];
    $visit_time=$_POST['visit_time'];
	
	$visit_date = date('d-M-Y', strtotime($visit_date));
	$visit_date = strtoupper($visit_date);
	$loc_type = strtolower($loc_type);
	
	$station_id=0;
	$storage_loc_id=0;
	
	if($loc_type=='station'){
		$sql_check2 = oci_parse($conn, "select id from stations where outlet_code='$loc_code' and is_deleted=0");
		$result2 = oci_execute($sql_check2);
		$row2 = oci_fetch_row($sql_check2);
		if(!empty($row2[0])){
			$station_id = $row2[0];
		}else{
			$station_id = 0;
		}
	}else if($loc_type=='storage'){
		$sql_check2 = oci_parse($conn, "select storage_location_id from storage_locations where storage_location_code='$loc_code' and is_deleted=0");
		$result2 = oci_execute($sql_check2);
		$row2 = oci_fetch_row($sql_check2);
		if(!empty($row2[0])){
			$storage_loc_id = $row2[0];
		}else{
			$storage_loc_id = 0;
		}	
	}
		
	$sql = oci_parse($conn, "INSERT INTO visit_plans(user_id,station_id,loc_id,visit_date,visit_time,creation_date,created_by) VALUES 
	(:user_id,:station_id,:storage_loc_id,:visit_date,:visit_time,CURRENT_DATE,:created_by)"); 
	oci_bind_by_name($sql, ':user_id', $userid);
	oci_bind_by_name($sql, ':station_id', $station_id);
	oci_bind_by_name($sql, ':storage_loc_id', $storage_loc_id);
	oci_bind_by_name($sql, ':visit_date', $visit_date);
	oci_bind_by_name($sql, ':visit_time', $visit_time);
	oci_bind_by_name($sql, ':created_by', $user_id);
	$res = oci_execute($sql);
	echo "Success";

	

?>
