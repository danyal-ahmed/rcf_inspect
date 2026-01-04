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
//get inspection type 
$query = oci_parse($conn, "select INSPECTION_TYPE_ID from INSPECTION_TYPE where INSPECTION_TYPE_NAME = 'Under Construction'");
$result = oci_execute($query);
$row = oci_fetch_row($query);
$inspection_type_id = $row[0];

//get department id
$sql = oci_parse($conn, "select DEPARTMENT_ID from DEPARTMENTS where DEPARTMENT_NAME='RCF'");
$res = oci_execute($sql);
$department = oci_fetch_assoc($sql);

if (isset($_GET['from_date']) && $_GET['from_date'] != null && isset($_GET['to_date']) && $_GET['to_date']  != null) {
	$newFromDate = date('d-M-Y', strtotime($_GET['from_date']));
	$newToDate = date('d-M-Y', strtotime($_GET['to_date']));
	$filter[] = "UCNVRO_REPORT.INSPECTION_DATE between '$newFromDate' and '$newToDate'";
}
if ($_GET['station'] != '') {
	$sql = oci_parse($conn, "select name from stations WHERE ID = " . $_GET['station'] . "");
	oci_execute($sql);
	$station = oci_fetch_assoc($sql);
	$filter[] = 'STATION_ID = ' . $_GET['station'];
}

//get station ids if role is gm/dgm and rcnf guest   /// making sub query because filter parameters are more than 1000
else if (($role == 'GM/DGM' || $role == 'RC&F GUEST') && $_GET['filter_type'] == 'By Station') {
$filter[] = "STATION_ID IN (SELECT distinct s.id FROM stations s
JOIN salesarea_station st ON s.id = st.station_id
JOIN sales_areas       sa ON st.salesarea_id = sa.id
JOIN user_division     ud ON sa.division_id = ud.division_id
WHERE
	ud.user_id = " . $_SESSION['user_id'] . "
AND s.is_deleted = 0
AND s.is_blocked = 0
AND sa.is_deleted = 0
AND sa.deactivate_status = 0
AND ud.is_deleted = 0
AND st.is_deleted = 0)";
}
else if ($role == 'DIVISIONAL ENGINEER' && $_GET['filter_type'] == 'By Station') {
$filter[] = "STATION_ID IN (select distinct s.id from user_station us, stations s where us.station_id = s.id and us.user_id=$user_id and us.is_deleted=0 and s.is_deleted=0 and s.is_blocked=0)";
}  

if ($_GET['retail_code'] != '') {
	$filter[] = 'OUTLET_CODE = ' . $_GET['retail_code'];
}
//get outlet codes if role is gm/dgm and rcnf guest   /// making sub query because filter parameters are more than 1000
else if (($role == 'GM/DGM' || $role == 'RC&F GUEST') && $_GET['filter_type'] == 'By Retail Outlet Code') {
$filter[] = "OUTLET_CODE IN (SELECT distinct s.outlet_code FROM stations s
JOIN salesarea_station st ON s.id = st.station_id
JOIN sales_areas       sa ON st.salesarea_id = sa.id
JOIN user_division     ud ON sa.division_id = ud.division_id
WHERE
	ud.user_id = " . $_SESSION['user_id'] . "
AND s.is_deleted = 0
AND s.is_blocked = 0
AND sa.is_deleted = 0
AND sa.deactivate_status = 0
AND ud.is_deleted = 0
AND st.is_deleted = 0)";
} 
else if ($role == 'DIVISIONAL ENGINEER' && $_GET['filter_type'] == 'By Retail Outlet Code') {
$filter[] = "OUTLET_CODE IN (select distinct s.outlet_code from user_station us, stations s where us.station_id = s.id and us.user_id=$user_id and us.is_deleted=0)";
}  

if ($_GET['division'] != '') {
	$sql = oci_parse($conn, "select name from divisions WHERE ID = " . $_GET['division'] . "");
	oci_execute($sql);
	$division = oci_fetch_assoc($sql);
	$filter[] = 'DIVISION_ID = ' . $_GET['division'];
}
//filters data on divisions
else if (($role == 'GM/DGM' || $role == 'RC&F GUEST' || $role == 'DIVISIONAL ENGINEER') && $_GET['filter_type'] == 'By Division') {
	$filter[] = "DIVISION_ID IN (select distinct d.id from user_division ud, divisions d where ud.division_id=d.id and ud.user_id=$user_id and ud.is_deleted=0 )";
} 

if ($_GET['sales_area'] != '') {
	$sql = oci_parse($conn, "select name from SALES_AREAS WHERE ID = " . $_GET['sales_area'] . "");
	oci_execute($sql);
	$sales_area = oci_fetch_assoc($sql);
	$filter[] = 'SALESAREA_ID = ' . $_GET['sales_area'];
}
//filters data on sales areas
else if (($role == 'GM/DGM' || $role == 'RC&F GUEST' || $role == 'DIVISIONAL ENGINEER') && $_GET['filter_type'] == 'By Sales Area') {
$filter[] = "SALESAREA_ID IN (select distinct s.id from sales_areas s, salesarea_user su where su.salesarea_id=s.id and su.user_id= $user_id and su.is_deleted=0)";
} 

if ($_GET['user_name'] != '') {
	$sql = oci_parse($conn, "select USER_NAME from USERS WHERE ID = " . $_GET['user_name'] . "");
	oci_execute($sql);
	$user = oci_fetch_assoc($sql);
	if (empty($user)) {
		$sql = oci_parse($conn, "select USERS.USER_NAME from USERS join SALESAREA_USER on SALESAREA_USER.USER_ID=USERS.ID WHERE SALESAREA_USER.ID = " . $_GET['user_name'] . "");
		oci_execute($sql);
		$user = oci_fetch_assoc($sql);
	}
	$filter[] = 'USER_ID = ' . $_GET['user_name'];
}
//filters data on sales areas
else if (($role == 'GM/DGM' || $role == 'RC&F GUEST') && $_GET['filter_type'] == 'By User') {
$filter[] = "USER_ID IN (select distinct u.id from users u, user_division ud where u.id = ud.user_id and u.is_deleted=0 and u.deactivate_status=0 and ud.is_deleted=0 and ud.division_id in (select distinct division_id from user_division where user_id=$user_id and is_deleted=0) and u.department_id=" . $department['DEPARTMENT_ID'] . ")";
}
else if ($role == 'DIVISIONAL ENGINEER' && $_GET['filter_type'] == 'By User') {
$filter[] = 'USER_ID = ' . $user_id;
} 
/**************************************************Inspection QUERY****************************** */
/*if (empty($filter))
	$sql = oci_parse($conn, "select * from UCNVRO_REPORT");
else
	$sql = oci_parse($conn, "select * from UCNVRO_REPORT WHERE " . implode(' AND ', $filter) . "");*/
if (empty($filter))
    $sql = oci_parse($conn, "select * from UCNVRO_REPORT order by inspection_date desc");
else
    $sql = oci_parse($conn, "select * from UCNVRO_REPORT WHERE " . implode(' AND ', $filter) . " order by inspection_date desc");


$res = oci_execute($sql);
oci_fetch_all($sql, $inspections, 0, -1, OCI_FETCHSTATEMENT_BY_ROW);

$totalInspections = count($inspections);

$output = '';  

$i = 1;
foreach ($inspections as $key => $inspection) {

	$output = $output."<tr>
	<td>".$i."</td>
	<td>".$inspection['USER_NAME']."</td>
	<td>".$inspection['INSPECTION_DATE'].' '.$inspection['INSPECTION_TIME']."</td>
	<td>".$inspection['NAME']."</td>
	<td>".$inspection['LOCATION']."</td>
	<td>".$inspection['OUTLET_CATEGORY']."</td>
	<td>".$inspection['STATION_TYPE']."</td>
	<td>".$inspection['AR_STATUS']."</td>
	<td>".$inspection['AR_NUMBER']."</td>
	<td>".$inspection['CW_START_DATE']."</td>
	<td>".$inspection['CW_EXPECTED_COMP_DATE']."</td>
	<td>".number_format($inspection['OVERALL_CIVIL_WORK'], 2).'%'."</td> 
	<td>".$inspection['OVERALL_COMP_DATE']."</td>
	<td>".$inspection['OVERALL_SITE_STATUS']."</td>
	<td>".$inspection['SUBMISSION_DOC']."</td>
	<td>".$inspection['REMARKS']."</td>
	</tr>";
	$i++;
}


require_once('tcpdf/tcpdf.php');
$obj_pdf = new TCPDF('L', PDF_UNIT, 'A3', true, 'UTF-8', false);
$obj_pdf->SetCreator(PDF_CREATOR);
$obj_pdf->SetTitle("UCNVRO Business Report");
$obj_pdf->SetHeaderData('', '', PDF_HEADER_TITLE, PDF_HEADER_STRING);
$obj_pdf->setHeaderFont(array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
$obj_pdf->setFooterFont(array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));
$obj_pdf->SetDefaultMonospacedFont('helvetica');
$obj_pdf->SetFooterMargin(PDF_MARGIN_FOOTER);
$obj_pdf->SetMargins(PDF_MARGIN_LEFT, '5', PDF_MARGIN_RIGHT);
$obj_pdf->setPrintHeader(false);
$obj_pdf->setPrintFooter(false);
$obj_pdf->SetAutoPageBreak(TRUE, 10);
$obj_pdf->SetFont('helvetica', '', 12);
$obj_pdf->AddPage();

$content1 = '';
$content1 .= '   
	<h1></h1><h2 align="center">UCNVRO Business Report</h2><h1></h1><h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5">  
	    <tr><th width="20%" style="background-color:#2296BF; color:white;" ><b>Name of NVRO</b></th><td>' . $station['NAME'] . '</td></tr> 
		<tr><th width="20%" style="background-color:#2296BF; color:white;" ><b>Outlet Code</b></th><td>' .  $_GET['retail_code'] . '</td></tr>  
		<tr><th width="20%" style="background-color:#2296BF; color:white;" ><b>Division</b></th><td>' .  $division['NAME'] . '</td></tr>  
		<tr><th width="20%" style="background-color:#2296BF; color:white;" ><b>Sales Area</b></th><td>' . $sales_area['NAME'] . '</td></tr>  
		<tr><th width="20%" style="background-color:#2296BF; color:white;" ><b>Divisional Engineer</b></th><td>' . $user['USER_NAME'] . '</td></tr>  
		<tr><th width="20%" style="background-color:#2296BF; color:white;" ><b>No. of Inspections</b></th><td>' . $totalInspections . '</td></tr>    
	';
$content1 .= '</table>';

$tagline = '  
	<h1></h1><h4 align="center">SAY NO TO CORRUPTION</h4>';

$content = '';
$content .= '  
	<br /><br />  
	<table border="1" cellspacing="0" cellpadding="5">  
	   <tr>  
			<th width="5%" style="background-color:#2296BF; color:white;font-size:10px;" ><b>S.No</b></th>  
			<th width="5%" style="background-color:#2296BF; color:white;font-size:10px;" ><b>DE</b></th>  
			<th width="7%" style="background-color:#2296BF; color:white;font-size:10px;" ><b>Visit Date</b></th>  
			<th width="10%" style="background-color:#2296BF; color:white;font-size:10px;" ><b>Name of Retail Outlet</b></th>  
			<th width="5%" style="background-color:#2296BF; color:white;font-size:10px;" ><b>Location</b></th>  
			<th width="5%" style="background-color:#2296BF; color:white;font-size:10px;" ><b>Category</b></th>  
			<th width="5%" style="background-color:#2296BF; color:white;font-size:10px;" ><b>Type</b></th>  
			<th width="7%" style="background-color:#2296BF; color:white;font-size:10px;" ><b>AR Status</b></th>  
			<th width="7%" style="background-color:#2296BF; color:white;font-size:10px;" ><b>AR #</b ></th>  
			<th width="7%" style="background-color:#2296BF; color:white;font-size:10px;" ><b>C/W Start Date</b></th>  
			<th width="7%" style="background-color:#2296BF; color:white;font-size:10px;" ><b>C/W Expected Comp. Date</b></th>  
			<th width="7%" style="background-color:#2296BF; color:white;font-size:10px;" ><b>Overall CW (%)</b></th>  
			<th width="7%" style="background-color:#2296BF; color:white;font-size:10px;" ><b>Over All Comp. Date</b></th>  
			<th width="7%" style="background-color:#2296BF; color:white;font-size:10px;" ><b>Overall Status of Site</b></th>  
			<th width="7%" style="background-color:#2296BF; color:white;font-size:10px;" ><b>Submission of Completion Docs along with HSE Checklist & Photographs</b></th>  
			<th width="7%" style="background-color:#2296BF; color:white;font-size:10px;" ><b>Remarks</b></th>  
	   </tr>  
	';
$content .= $output;
$content .= '</table>';

//http://203.215.173.200/inspection/application/controllers/
$imgPath = "logo_pso.jpg";

$obj_pdf->Image($imgPath, 5,  4, 33, 25, 'JPG', '', '', true);
$obj_pdf->writeHTML($tagline);
$obj_pdf->writeHTML($content1);
$obj_pdf->writeHTML($content);
$obj_pdf->Output('ucnvro_report.pdf', 'I');
