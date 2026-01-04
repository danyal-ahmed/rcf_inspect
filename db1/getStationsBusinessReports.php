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
 

$dataArray = array();

if($role == 'SUPER ADMIN' || $role == 'ADMIN' || $role == 'RETAIL CONSTRUCTION ADMIN' || $role == 'FACILITIES ADMIN')
{

$report_type = $_POST['report_type'];
if($report_type == 'UC') { 
	$report_type = " st.status = '$report_type' ";
}elseif($report_type == 'FIR') { 
	$report_type = " st.status is NULL ";
}	
$sql = oci_parse($conn, "select distinct st.id,st.name
			from user_station usr_st
			join stations st on (st.id=usr_st.station_id and st.is_blocked=0 and st.is_deleted=0 and $report_type) 
			join users usr on usr.id=usr_st.user_id
			join departments dept on dept.department_id=usr.department_id 
			where upper(dept.department_name)='RCF'
			and usr_st.is_deleted=0
			and usr_st.is_deleted=0
			and dept.is_deleted=0
			and usr.is_deleted=0 
			and usr.deactivate_status=0");
$res = oci_execute($sql); 
} 
else if($role == 'GM/DGM' || $role == 'RC&F GUEST' || $role == 'ZONAL MANAGER')
{ 

	$report_type = $_POST['report_type'];
	if($report_type == 'UC') { 
		$report_type = " s.status = '$report_type' ";
	}elseif($report_type == 'FIR') { 
		$report_type = " s.status is NULL ";
	}

	$sql = oci_parse($conn, "SELECT distinct s.id,s.name FROM stations s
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
    s.name");
	$res = oci_execute($sql);	
} 
else{

$report_type = $_POST['report_type'];
if($report_type == 'UC') { 
	$report_type = " s.status = '$report_type' ";
}elseif($report_type == 'FIR') { 
	$report_type = " s.status is NULL ";
}

$sql = oci_parse($conn, "select distinct s.id,s.name from user_station us, stations s where us.station_id = s.id and us.user_id=$user_id and us.is_deleted=0 and s.is_deleted=0 and s.is_blocked=0 and $report_type order by s.name asc");
$res = oci_execute($sql); }

while($row = oci_fetch_row($sql)){
	$data = array("id"=>$row[0],"name"=>$row[1]);
	array_push($dataArray, $data);
}

echo json_encode($dataArray);
