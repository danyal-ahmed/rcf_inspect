<?php

session_start();

$db = "//172.16.28.29:1521/ORA11G" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
 
$dataArray = array();

$station_id=null; $from_date=null; $to_date=null;

if(isset($_POST['outlet_code_option1']) && $_POST['outlet_code_option1'] != null && $_POST['outlet_code_option1'] != "" && $_POST['outlet_code_option1'] != "Select" ) // if user_name filter is set
{
	$station_id = $_POST['outlet_code_option1'];
}

if(isset($_POST['fromDate'])  && $_POST['fromDate'] != null && $_POST['fromDate'] != "" ) // if from date filter is set
{
	$from_date = $_POST['fromDate'];
}

if(isset($_POST['toDate'])  && $_POST['toDate'] != null && $_POST['toDate'] != "" ) // if to date filter is set
{
	$to_date = $_POST['toDate'];
}

$query = "select insp.inspection_id,st.name from inspections insp, stations st where insp.is_deleted=0 and st.id = insp.stationid ";

// if inspections are to be fetched for a spacific user
if(isset($station_id) && $station_id != null){
	$query = $query." and insp.stationid = '$station_id' ";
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
	
	$inspectionDetails = "select count(st.name),st.outlet_code,div.name,sale.name,usr.full_name,insp.inspection_date,insp.inspectiontime,usr.id,location
	FROM inspections insp, stations st, divisions div, sales_areas sale, users usr, salesarea_station sale_st,stations st
	WHERE insp.stationid = st.id AND sale_st.station_id = st.id AND sale.id = sale_st.salesarea_id
	    AND sale.division_id = div.id AND usr.id = insp.inspectedby AND insp.inspection_id = $row[0]
		AND sale_st.is_deleted = 0";
	
	$sqlInspectionDetails = oci_parse($conn, $inspectionDetails);
	$resInspectionDetails = oci_execute($sqlInspectionDetails);
	while($row2 = oci_fetch_row($sqlInspectionDetails)){
		
		$sqlStationDetails = "select station_type,outlet_category from stations
		where id IN (select stationId from inspections where inspection_id = $row[0])";
		$sqlStation = oci_parse($conn, $sqlStationDetails);
		$resStationDetails = oci_execute($sqlStation);
		$rowStationDetails = oci_fetch_row($sqlStation);
	
		echo "<tr><td>".date("d-m-Y", strtotime($row2[5]))." ".$row2[6]."</td><td>".$row2[0]."</td><td>".$row2[4]."</td><td>".$row2[1]."</td><td>".$row2[2]."</td><td>".$row2[3]."</td><td><button class='btn btn-primary' type='button'
		 onclick=\"inspection($row[0],'$row2[0]','$row2[1]','$row2[2]','$row2[3]','$row2[5]','$row2[6]','$rowStationDetails[0]','$rowStationDetails[1]')\"
		> View Inspection</button></td></tr>";
	}
	
}


?>
