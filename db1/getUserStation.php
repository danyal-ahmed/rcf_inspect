<?php
$db = "//172.16.28.29:1521/ORA11G" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
	$user_id = $_POST['user_name1_option'];
	if(isset($_POST['multiple']) && $_POST['multiple'] == 1){
		$user_id = implode(',',$user_id);
	}

	$report_type = $_POST['report_type'];
	if($report_type == 'UC') { 
		$report_type = " status = '$report_type' ";
	}elseif($report_type == 'FIR') { 
		$report_type = " status is NULL ";
	}
	
	$dataArray = array();
	
	$sql_station_details = oci_parse($conn, "select id,name from stations where id IN 
		(select station_id from user_station where user_id in ($user_id) and is_deleted=0 and $report_type) 
	and is_deleted=0 order by name asc");
	$res_station_details= oci_execute($sql_station_details);
	while($row1 = oci_fetch_row($sql_station_details))
	{
		$data = array("station_id"=>$row1[0],"station_name"=>$row1[1]);
		array_push($dataArray, $data);
	} 
	
	echo json_encode($dataArray);
?>
