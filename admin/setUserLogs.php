<?php

$db = "//172.16.28.29:1521/ORA11G";
if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
    //echo "Successfully connected to Oracle<br>";
}
else
{
	$err = oci_error();
	//echo "Connection failed" . $err['text'];
}

set_time_limit(0);
$result = 'Submitted';

file_put_contents('test.txt', file_get_contents('php://input'));
$json = file_get_contents('php://input');
$userLogs = json_decode($json);

foreach($userLogs as $obj){
	
	$inspectionuser = $obj->{"u"};
	$sql37 = oci_parse($conn, "SELECT * FROM users where user_name = '$inspectionuser'");
	oci_execute($sql37);
	$row37 = oci_fetch_row($sql37);
	$inspectionuser_id = $row37[0];

	$logs_array = $obj->{"l"};

	foreach($logs_array as $log)
	{
		if ($inspectionuser != null)
		{	
			$temp_date = $log->{"d"};
			$inspection_date = date('d-M-Y', strtotime($temp_date));
			$inspection_time = $log->{"t"};
			$inspection_datetime = $inspection_date." ".$inspection_time;
			$module_description = $log->{"l"};
			$module_name = $log->{"n"};

			$user_status = $log->{"s"};
			$latitude = $log->{"e"};
			$longitude = $log->{"g"};
			$user_address = $log->{"a"};

			$recent_id = oci_parse($conn, "SELECT max(id) FROM logs");
			$result_recent_id = oci_execute($recent_id, OCI_NO_AUTO_COMMIT);
			$row_recent_id = oci_fetch_row($recent_id);
			$log_id_nextval = $row_recent_id[0];
			$log_id_nextval++;

			print_r($log_id_nextval);
			
			$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) 
			values (:id,:description,:user_id,:date_time,0,:module)");			
			oci_bind_by_name($sql_logs, ':id', $log_id_nextval);
			oci_bind_by_name($sql_logs, ':user_id', $inspectionuser_id);
			oci_bind_by_name($sql_logs, ':description', $module_description);
			oci_bind_by_name($sql_logs, ':module', $module_name);
			oci_bind_by_name($sql_logs, ':date_time', $inspection_datetime);
			$r = oci_execute($sql_logs);
					
			/*
			$sql = oci_parse($conn, "INSERT INTO logs (id, description, user_id,module, date_time)
			VALUES (90, :description, :user_id, :module, :date_time)");
			oci_bind_by_name($sql, ':id', $log_id_nextval);
			oci_bind_by_name($sql, ':description', $module_description);
			oci_bind_by_name($sql, ':user_id', $inspectionuser_id);
			oci_bind_by_name($sql, ':module', $module_name);
			oci_bind_by_name($sql, ':date_time', $inspection_datetime);
			
			$r = oci_execute($sql, OCI_NO_AUTO_COMMIT);
			*/
			if (!$r) 
			{   
				oci_rollback($conn);
				$result = oci_error($sql);
			}

			// user geo location and online status updation below
			$location_id = oci_parse($conn, "SELECT max(id) FROM userlocation");
			$result_location_id = oci_execute($location_id, OCI_NO_AUTO_COMMIT);
			$row_location_id = oci_fetch_row($location_id);
			$location_id_nextval = $row_location_id[0];
			$location_id_nextval++;

			$sql2 = oci_parse($conn, "INSERT INTO userlocation (userlocation_id,id, latitude, longitude,address,login_status)
			VALUES (:userlocation_id, :id, :latitude, :longitude, :address, :login_status)");
			oci_bind_by_name($sql2, ':userlocation_id', $location_id_nextval);
			oci_bind_by_name($sql2, ':id', $inspectionuser_id);
			oci_bind_by_name($sql2, ':latitude', $latitude);
			oci_bind_by_name($sql2, ':longitude', $longitude);
			oci_bind_by_name($sql2, ':address', $user_address);
			oci_bind_by_name($sql2, ':login_status', $user_status);
			
			$r2 = oci_execute($sql2, OCI_NO_AUTO_COMMIT);
			if (!$r2) 
			{   
				oci_rollback($conn);
				$result = oci_error($sql2);
			}

		} // end of station_id check for Null values
		else
		{
			$result = "Caught NULL";
		}

	}

}
$response = array('Response' => $result,);
$inspection_res = json_encode($response);
echo $inspection_res;


?>
