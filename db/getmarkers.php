<?php

$db = "//172.16.28.29:1521/ORA11G";

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
    		
	date_default_timezone_set("Asia/Karachi");
	$time2 = strtotime(date("Y-m-d H:i:s"));
	
	$dataArray = array();

	$sqld = oci_parse($conn, "select department_id from departments where is_deleted=0 and department_name = 'RCF'");
	$resd = oci_execute($sqld);
	$rowd = oci_fetch_row($sqld);
	$department_id = $rowd[0];

	$sql = oci_parse($conn, "select distinct u.full_name, ml.user_id, u.contact from users u, mobile_logs ml where u.id=ml.user_id and u.department_id=$department_id");
	$res = oci_execute($sql);
	/*
	$sql1 = oci_parse($conn, "SELECT distinct id,latitude,longitude,address FROM userlocation where login_status=1");
	$result1 = oci_execute($sql1);*/
	
	while($row = oci_fetch_row($sql)){
	
		$sql1 = oci_parse($conn, "SELECT id,latitude,longitude,address FROM userlocation where id='$row[1]'");
		$result1 = oci_execute($sql1);
		$row1 = oci_fetch_row($sql1);
		
		$sql2 = oci_parse($conn, "Select date_time from (Select date_time from mobile_logs where user_id = '$row[1]' order by id desc) where ROWNUM=1");
		$res2 = oci_execute($sql2);
		$row2 = oci_fetch_row($sql2);
		$time1 = strtotime(date('Y-m-d H:i:s', strtotime($row2[0])));
		
		$seconds = $time2 - $time1;
		$days    = floor($seconds / 86400);
		$hours   = floor(($seconds - ($days * 86400)) / 3600);
		$minutes = floor(($seconds - ($days * 86400) - ($hours * 3600))/60);
		$seconds = floor(($seconds - ($days * 86400) - ($hours * 3600) - ($minutes*60)));	
		//if($days<1 && $hours >= 0 && $hours <= 1 && $minutes >= 0 && $minutes <= 14){
			$data = array("lat"=>$row1[1],"lng"=>$row1[2],"title"=>$row1[3],"username"=>$row[0],"days"=>$days,"hours"=>$hours,"minutes"=>$minutes,"lastlogin"=>$row2[0],"contact"=>$row[2]);
			array_push($dataArray, $data);
		//}	
	}
	
	echo json_encode($dataArray);
