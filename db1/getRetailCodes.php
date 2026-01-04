<?php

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

$report_type = $_POST['report_type'];
if($report_type == 'UC') { 
	$report_type = " s.status = '$report_type' ";
}elseif($report_type == 'FIR') { 
	$report_type = " s.status is NULL ";
}

$dataArray = array();

if ($role == 'SUPER ADMIN' || $role == 'ADMIN' || $role == 'RETAIL CONSTRUCTION ADMIN' || $role == 'FACILITIES ADMIN') 
{
	$sql = oci_parse($conn, "select distinct s.outlet_code from user_station us, stations s where us.station_id = s.id and us.is_deleted=0 and s.is_deleted=0 and $report_type order by s.outlet_code asc");
	$res = oci_execute($sql);
}
else if($role == 'GM/DGM' || $role == 'RC&F GUEST' || $role == 'ZONAL MANAGER')
{ 
	$sql = oci_parse($conn, "SELECT distinct s.outlet_code FROM stations s
    JOIN salesarea_station st ON s.id = st.station_id
    JOIN sales_areas       sa ON st.salesarea_id = sa.id
    JOIN user_division     ud ON sa.division_id = ud.division_id
WHERE
        ud.user_id = ".$_SESSION['user_id']."
	AND s.is_deleted = 0
	AND s.is_blocked = 0
	and $report_type 
    AND sa.is_deleted = 0
    AND sa.deactivate_status = 0
    AND ud.is_deleted = 0
    AND st.is_deleted = 0
ORDER BY
    s.outlet_code");
	$res = oci_execute($sql);	
}  
else {
	$sql = oci_parse($conn, "select distinct s.outlet_code from user_station us, stations s where us.station_id = s.id and us.user_id=$user_id and us.is_deleted=0 and s.is_deleted=0 and $report_type order by s.outlet_code asc");
	$res = oci_execute($sql);
}

while ($row = oci_fetch_row($sql)) {
	$data = array("retail_code" => $row[0]);
	array_push($dataArray, $data);
}

echo json_encode($dataArray);
