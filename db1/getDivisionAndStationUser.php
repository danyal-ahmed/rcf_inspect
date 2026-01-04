<?php
/*
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
*/

session_start();
$user_id = $_SESSION['user_id'];
$role = strtoupper($_SESSION['role']);

$db = "//172.16.28.29:1521/ORA11G";


if ($conn = oci_connect('Inspection', 'DBadmin54321', $db)) {
	//echo "Successfully connected to Oracle<br>";
} else {
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
//get department id
$sql = oci_parse($conn, "select DEPARTMENT_ID from DEPARTMENTS where DEPARTMENT_NAME='RCF'");
$res = oci_execute($sql);
$department = oci_fetch_assoc($sql);

$division_id = $_POST['division_option'];
if(isset($_POST['sales_area_option'])) $salesarea_id = $_POST['sales_area_option'];
$station_id = $_POST['station_option'];



////////////////////////////////
// new code
////////////////////////////////
if(isset($_POST['multiple']) && $_POST['multiple'] == 1){

	$salesarea_id_string = "";
	
	if(isset($salesara_id)) {
		if(in_array('all', $salesarea_id)) {

			$division_id = implode(',',$division_id);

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

				$salesarea_id = array_diff($salesarea_id, ['all']);
				$salesarea_id = array_values($salesarea_id); // Reindex the array if needed
				$salesarea_id = implode(',',$salesarea_id);

		}
		else {
			$salesarea_id = implode(',',$salesarea_id);
		}

		$salesarea_id_string = "AND salesarea_id in ($salesarea_id) )";
	}

}
////////////////////////////////





$dataArray = array();

if ($role == 'DIVISIONAL ENGINEER') {
	$sql_user_id = oci_parse($conn, "select distinct u.id,u.full_name from users u where u.is_deleted=0 and u.deactivate_status=0 and id=$user_id");
} else {

	if(in_array('all', $station_id)) {
		$sql_salesarea = oci_parse($conn, "select id,name from stations where is_deleted=0 
		and id IN (select station_id from salesarea_station where is_deleted=0 $salesarea_id_string and id IN (select station_id from user_station where user_id= ".$user_id." and is_deleted=0) order by name asc ");

		$res_salesarea= oci_execute($sql_salesarea);
		while($row = oci_fetch_row($sql_salesarea)){
			$station_id[] = $row[0];
		} 

		$station_id = array_diff($station_id, ['all']);
		$station_id = array_values($station_id); // Reindex the array if needed
	}

	$station_id = implode(',',$station_id);

	// selects division assignd to the salesarea
	$sql_user_id = oci_parse($conn, "select distinct id from users where id IN 
	(select user_id from user_station where station_id in ($station_id) and is_deleted=0) and is_deleted=0 and DEACTIVATE_STATUS=0 and department_id=" . $department['DEPARTMENT_ID'] . "");

}
$res_user_id = oci_execute($sql_user_id);

while ($row = oci_fetch_row($sql_user_id)) {

	$sql_user_name = oci_parse($conn, "select id,full_name from users where id=$row[0] and is_deleted=0");
	$res_user_name = oci_execute($sql_user_name);
	$row1 = oci_fetch_row($sql_user_name);

	$data = array("user_id" => $row1[0], "user_name" => $row1[1]);
	array_push($dataArray, $data);
}

echo json_encode($dataArray);
