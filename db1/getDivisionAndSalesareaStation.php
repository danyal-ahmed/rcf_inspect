<?php
session_start();
$user_id = $_SESSION['user_id'];
$role = strtoupper($_SESSION['role']);

$db = "//172.16.28.29:1521/ORA11G" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
	$division_id = $_POST['division_option'];
	if(isset($_POST['multiple']) && $_POST['multiple'] == 1){
		$division_id = implode(',',$division_id);
	}

	$salesarea_id = $_POST['sales_area_option'];
	if(isset($_POST['multiple']) && $_POST['multiple'] == 1){
		$salesarea_id = implode(',',$salesarea_id);
	}

	////////////////////////////////
	// new code
	////////////////////////////////
	if(isset($_POST['multiple']) && $_POST['multiple'] == 1 && empty($salesarea_id)) {

		if ($role <> 'DIVISIONAL ENGINEER') {
			$sql_salesarea = oci_parse($conn, "select id,name from sales_areas where division_id in ( $division_id ) and is_deleted=0 order by name asc");
			} else {
				$sql_salesarea = oci_parse($conn, "select id,name from sales_areas where division_id in ( $division_id ) and is_deleted=0 and id IN (SELECT distinct st.SALESAREA_ID from salesarea_station st
				JOIN user_station us ON st.STATION_ID = us.STATION_ID
			WHERE
					us.user_id = ".$user_id."
				AND st.IS_DELETED = 0
				AND us.is_deleted = 0) order by name asc");
			}
			$res_salesarea= oci_execute($sql_salesarea);

			while($row = oci_fetch_row($sql_salesarea)){
				$salesarea_id[] = $row[0];
			} 

			$salesarea_id = implode(',',$salesarea_id);
	}
	
	////////////////////////////////

	$report_type = $_POST['report_type'];
	if($report_type == 'UC') { 
		$report_type = " status = '$report_type' ";
	}elseif($report_type == 'FIR') { 
		$report_type = " status is NULL ";
	}

	$dataArray = array();

	if ($role <> 'DIVISIONAL ENGINEER') {
	$sql_salesarea = oci_parse($conn, "select id,name from stations where is_deleted=0 and $report_type 
	 and id IN (select station_id from salesarea_station where is_deleted=0 AND salesarea_id in ( $salesarea_id) ) order by name asc ");
	} else {
		$sql_salesarea = oci_parse($conn, "select id,name from stations where is_deleted=0 and $report_type   
		and id IN (select station_id from salesarea_station where is_deleted=0 AND salesarea_id in ($salesarea_id) ) and id IN (select station_id from user_station where user_id= ".$user_id." and is_deleted=0) order by name asc ");

	}
    $res_salesarea= oci_execute($sql_salesarea);
	

	while($row = oci_fetch_row($sql_salesarea)){
		// sales_areas name and ID
		$data = array("station_id"=>$row[0],"station_name"=>$row[1]);
		array_push($dataArray, $data);
	} 
	
	echo json_encode($dataArray);
?>
