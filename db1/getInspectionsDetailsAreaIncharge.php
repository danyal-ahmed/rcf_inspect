<?php

session_start();
$user_id1 = $_SESSION['user_id'];
$role = $_SESSION['role'];

$db = "//172.16.28.29:1521/ORA11G" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
 
$dataArray = array();

$user_id=null; $role_id=null; $from_date=null; $to_date=null;

if(isset($_POST['user_name_option1']) && $_POST['user_name_option1'] != null && $_POST['user_name_option1'] != "" && $_POST['user_name_option1'] != "Select" ) // if user_name filter is set
{
	$user_id = $_POST['user_name_option1'];
}

if(isset($_POST['user_type_option1']) && $_POST['user_type_option1'] != null && $_POST['user_type_option1'] != "" && $_POST['user_type_option1'] != "Select" ) // if user_type filter is set
{
	$role_id = $_POST['user_type_option1'];
}

if(isset($_POST['fromDate'])  && $_POST['fromDate'] != null && $_POST['fromDate'] != "" ) // if from date filter is set
{
	$from_date = $_POST['fromDate'];
}

if(isset($_POST['toDate'])  && $_POST['toDate'] != null && $_POST['toDate'] != "" ) // if to date filter is set
{
	$to_date = $_POST['toDate'];
}
/*
if($role == 'Admin'){
$query = "select insp.inspection_id,st.name from inspections insp, stations st where st.id = insp.stationid and insp.is_deleted=0 and insp.stationid in (select distinct station_id from user_station where is_deleted=0)"; } else{
$query = "select insp.inspection_id,st.name from inspections insp, stations st where st.id = insp.stationid and insp.is_deleted=0 and insp.stationid in (select distinct station_id from user_station where user_id=$user_id1 and is_deleted=0)"; }
*/

if($role == 'Admin'){
	//$query = "select inspection_id from inspections where is_deleted=0 and deactivate_status=0"; 
	$query = "select insp.inspection_id,insp.inspection_date,insp.inspectiontime,insp.inspectedby,st.name,st.outlet_code,st.id,st.station_type,st.outlet_category from inspections insp, stations st where insp.stationid = st.id and insp.is_deleted=0 and insp.deactivate_status=0 "; 
}else{
	$query = "select insp.inspection_id,insp.inspection_date,insp.inspectiontime,insp.inspectedby,st.name,st.outlet_code,st.id,st.station_type,st.outlet_category from inspections insp, stations st where insp.stationid = st.id and insp.is_deleted=0 and insp.deactivate_status=0 and insp.stationid in (select distinct station_id from user_station where user_id=$user_id1 and is_deleted=0)"; 
}

// if inspections are to be fetched for a spacific user
if(isset($user_id) && $user_id != null){
	$query = $query." and insp.inspectedby = '$user_id' ";
}

// if inspections are to be fetched for a spacific role
if(isset($role_id) && $role_id != null){
	$query = $query." and insp.inspectedby IN ( select id from users where role_id = '$role_id' )";
}

// if inspections are to be fetched for a spacific date range
if(isset($from_date) && $from_date != null && isset($to_date) && $to_date != null){
	
	// dates format conversion
	$newFromDate = date('d-M-Y',strtotime($from_date));
	$newToDate = date('d-M-Y', strtotime($to_date));
	$query = $query." and insp.inspection_date between '$newFromDate' and '$newToDate'";
}

$query = $query. " order by insp.inspection_date desc";

$sql = oci_parse($conn, $query);
$res = oci_execute($sql);

while($row = oci_fetch_row($sql)){
	/*
	$inspectionDetails = "select st.name,st.outlet_code,div.name,sale.name,usr.full_name,insp.inspection_date,insp.inspectiontime,usr.id
	FROM inspections insp, stations st, divisions div, sales_areas sale, users usr, salesarea_station sale_st
	WHERE insp.stationid = st.id AND st.id = sale_st.station_id AND sale_st.salesarea_id = sale.id 
	    AND sale.division_id = div.id AND usr.id = insp.inspectedby AND insp.inspection_id = $row[0]
		AND sale_st.is_deleted = 0"; */
	
	if(is_numeric($row[3])){
	$fullname = oci_parse($conn, "select full_name,id from users where id='$row[3]' and is_deleted=0");
	$resfullname = oci_execute($fullname);
	$rowfullname = oci_fetch_row($fullname);
	}
	else{
	$fullname = oci_parse($conn, "select full_name,id from users where user_name='$row[3]' and is_deleted=0");
	$resfullname = oci_execute($fullname);
	$rowfullname = oci_fetch_row($fullname);
	}
	
	$querySalesarea = "select sale.name,div.name from divisions div, sales_areas sale,salesarea_station sale_st 
	WHERE sale_st.station_id = '$row[6]' AND sale.id = sale_st.salesarea_id AND sale.division_id = div.id AND sale_st.is_deleted = 0";
	$sqlSalesarea = oci_parse($conn, $querySalesarea);
	$resSalesarea = oci_execute($sqlSalesarea);
	$rowSalesarea = oci_fetch_row($sqlSalesarea);
	
	$userRole = "select r.role from roles r,users us where us.role_id = r.id AND us.id = '$rowfullname[1]'";
	$sql1 = oci_parse($conn, $userRole);
	$res1 = oci_execute($sql1);
	$row1 = oci_fetch_row($sql1);
	/*
	$sqlInspectionDetails = oci_parse($conn, $inspectionDetails);
	$resInspectionDetails = oci_execute($sqlInspectionDetails);
	while($row2 = oci_fetch_row($sqlInspectionDetails)){
	
		$userRole = "select r.role from roles r,users us where us.role_id = r.id AND us.id = '$row2[7]'";
		$sql1 = oci_parse($conn, $userRole);
		$res1 = oci_execute($sql1);
		$row1 = oci_fetch_row($sql1);
		
		$sqlStationDetails = "select station_type,outlet_category from stations
		where id IN (select stationId from inspections where inspection_id = $row[0])";
		$sqlStation = oci_parse($conn, $sqlStationDetails);
		$resStationDetails = oci_execute($sqlStation);
		$rowStationDetails = oci_fetch_row($sqlStation); */
		
		
		echo "<tr><td>".date("d-m-Y", strtotime($row[1]))." ".$row[2]."</td><td>".$row[4]."</td><td>".$rowfullname[0]."</td><td>".$row1[0]."</td><td>".$row[5]."</td><td>".$rowSalesarea[1]."</td><td>".$rowSalesarea[0]."</td><td><button class='btn btn-primary' type='button'
		 onclick=\"inspection($row[0],'$row[4]','$row[5]','$rowSalesarea[1]','$rowSalesarea[0]','$row[1]','$row[2]','$row[7]','$row[8]')\"
		> View Inspection</button></td></tr>"; 
		/*
		echo "<tr><td>".date("d-m-Y", strtotime($row2[2]))." ".$row2[3]."</td><td>".$row2[0]."</td><td></td><td>".$row1[0]."</td><td>".$row2[1]."</td><td></td><td></td><td><button class='btn btn-primary' type='button'
		 onclick=\"inspection($row[0],'$row2[0]','$row2[1]','$row2[2]','$row2[3]','$row2[5]','$row2[6]','$rowStationDetails[0]','$rowStationDetails[1]')\"
		> View Inspection</button></td></tr>";*/
	//}
	
}


?>
 