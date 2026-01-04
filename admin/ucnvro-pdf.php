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

$division_string = '';
$sales_area_string = '';
$station_string = '';
$retail_code_string = '';
$user_name_string = '';
$user_name_string_display = '';

if(isset($_REQUEST['division'])) {
    $division_string = implode(', ',$_REQUEST['division']);
}
if(isset($_REQUEST['sales_area'])) {
    $sales_area_string = implode(', ',$_REQUEST['sales_area']);
}
if(isset($_REQUEST['station'])) {
    $station_string = implode(', ',$_REQUEST['station']);
}
if(isset($_REQUEST['retail_code'])) {
    $retail_code_string = implode("','",$_REQUEST['retail_code']);
}
if(isset($_REQUEST['user_name'])) {
    $user_name_string = implode(', ',$_REQUEST['user_name']);
    $user_name_string_display = implode(', ',$_REQUEST['user_name']);
}



$division_string_final = '';
$user_name_string_final = '';
$station_string_final = '';
$retail_code_string_final = '';
$date_string_final = '';


if (isset($_REQUEST['from_date']) && $_REQUEST['from_date'] != null && isset($_REQUEST['to_date']) && $_REQUEST['to_date']  != null) {
	$newFromDate = date('d-M-Y', strtotime($_REQUEST['from_date']));
	$newToDate = date('d-M-Y', strtotime($_REQUEST['to_date']));
	

	$date_string_final = "and i.INSPECTION_DATE between '$newFromDate' and '$newToDate'";
}

if (isset($_REQUEST['station']) && $_REQUEST['station'] != '') {
	$sql = oci_parse($conn, "select name from stations WHERE ID in ( " . $station_string . ") ");
	oci_execute($sql);
	$station = oci_fetch_assoc($sql);

	$station_string_final = 'and s.ID in ('.$station_string.')';
}
//get station ids if role is gm/dgm and rcnf guest   /// making sub query because filter parameters are more than 1000
else if (($role == 'GM/DGM' || $role == 'RC&F GUEST') && $_REQUEST['filter_type'] == 'By Station') {

	$station_string_final = "and s.ID IN (SELECT distinct s.id FROM stations s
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
	
} else if ($role == 'DIVISIONAL ENGINEER' && $_REQUEST['filter_type'] == 'By Station') {
	$station_string_final = "and s.ID IN (select distinct s.id from user_station us, stations s where us.station_id = s.id and us.user_id=$user_id and us.is_deleted=0 and s.is_deleted=0 and s.is_blocked=0)";
}



if (isset($_REQUEST['retail_code']) && $_REQUEST['retail_code'] != '') {
	$retail_code_string_final = "and s.OUTLET_CODE in ('".$retail_code_string."')";
}
//get outlet codes if role is gm/dgm and rcnf guest   /// making sub query because filter parameters are more than 1000
else if (($role == 'GM/DGM' || $role == 'RC&F GUEST') && $_REQUEST['filter_type'] == 'By Retail Outlet Code') {

$retail_code_string_final = "and s.OUTLET_CODE IN (SELECT distinct s.outlet_code FROM stations s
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

} else if ($role == 'DIVISIONAL ENGINEER' && $_REQUEST['filter_type'] == 'By Retail Outlet Code') {
	$retail_code_string_final = "and s.OUTLET_CODE IN (select distinct s.outlet_code from user_station us, stations s where us.station_id = s.id and us.user_id=$user_id and us.is_deleted=0)";
}


if (isset($_REQUEST['division']) && $_REQUEST['division'] != '') {
	$sql = oci_parse($conn, "select name from divisions WHERE ID in ( " . $division_string . ") ");
	oci_execute($sql);
	$division = oci_fetch_assoc($sql);
	$division_string_final = 'and d.ID in ( ' . $division_string.')';
}
//filters data on divisions
else if (($role == 'GM/DGM' || $role == 'RC&F GUEST' || $role == 'DIVISIONAL ENGINEER') && $_REQUEST['filter_type'] == 'By Division') {
	$division_string_final = "and d.ID IN (select distinct d.id from user_division ud, divisions d where ud.division_id=d.id and ud.user_id=$user_id and ud.is_deleted=0 )";
}

if (isset($_REQUEST['sales_area']) && $_REQUEST['sales_area'] != '') {
	$sql = oci_parse($conn, "select name from SALES_AREAS WHERE ID in ( " . $sales_area_string . ") ");
	oci_execute($sql);
	$sales_area = oci_fetch_assoc($sql);
	$sales_area_string_final = 'and ss.SALESAREA_ID in ( ' . $sales_area_string. ')';
}
//filters data on sales areas
else if (($role == 'GM/DGM' || $role == 'RC&F GUEST' || $role == 'DIVISIONAL ENGINEER') && $_REQUEST['filter_type'] == 'By Sales Area') {
	$sales_area_string_final = "and ss.SALESAREA_ID IN (select distinct s.id from sales_areas s, salesarea_user su where su.salesarea_id=s.id and su.user_id= $user_id and su.is_deleted=0)";
}

if (isset($_REQUEST['user_name']) && $_REQUEST['user_name'] != '') {
	$sql = oci_parse($conn, "select USER_NAME from USERS WHERE ID in ( " . $user_name_string . ") ");
	oci_execute($sql);
	$user = oci_fetch_assoc($sql);
	if (empty($user)) {
		$sql = oci_parse($conn, "select USERS.USER_NAME from USERS join SALESAREA_USER on SALESAREA_USER.USER_ID=USERS.ID WHERE SALESAREA_USER.ID in (".$user_name_string.") ");
		oci_execute($sql);
		$user = oci_fetch_assoc($sql);
	}
	$user_name_string_final = 'and u.ID in (' . $user_name_string .')';

}
//filters data on users
else if (($role == 'GM/DGM' || $role == 'RC&F GUEST') && $_REQUEST['filter_type'] == 'By User') {
	$user_name_string_final = "and u.ID IN (select distinct u.id from users u, user_division ud where u.id = ud.user_id and u.is_deleted=0 and u.deactivate_status=0 and ud.is_deleted=0 and ud.division_id in (select distinct division_id from user_division where user_id=$user_id and is_deleted=0) and u.department_id=" . $department['DEPARTMENT_ID'] . ")";
} else if ($role == 'DIVISIONAL ENGINEER' && $_REQUEST['filter_type'] == 'By User') {
	$user_name_string_final = 'and u.ID = ' . $user_id;
} 
/**************************************************Inspection QUERY****************************** */

$sql = "
        select 
            i.*, s.*, u.user_name                    

            from  ucnvro_inspections i  
                join stations s on s.id = i.station_id
                join users u on u.id = i.user_id 
                left join salesarea_station ss on (ss.station_id = i.station_id and ss.is_deleted = 0 )
                left join sales_areas sa on (sa.id = ss.salesarea_id and sa.is_deleted = 0)
                left join divisions d on d.id = sa.division_id
            where 
                s.is_deleted = 0 
                and s.is_blocked = 0

                and i.is_deleted = 0 
                and i.is_blocked = 0 
                and u.is_deleted = 0
                and u.deactivate_status=0 
                $division_string_final 
                $user_name_string_final
                $station_string_final 
                $retail_code_string_final 
                $date_string_final
                $sales_area_string_final 
            order by i.inspection_date desc 
";
$sql = oci_parse($conn, $sql);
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


$station_string_display = '';
if($station_string != '') {
    $sql = oci_parse($conn, "select name from stations WHERE id in ($station_string) order by name ");
    $res = oci_execute($sql);
    while($row = oci_fetch_array($sql)){	
       $station_string_display .= $row['NAME'].", ";
    }
    $station_string_display = substr($station_string_display, 0, -2);
}

$division_string_display = '';
if($division_string != '') {
    $sql = oci_parse($conn, "select name from divisions WHERE id in ($division_string) order by name ");
    $res = oci_execute($sql);
    while($row = oci_fetch_array($sql)){	
       $division_string_display .= $row['NAME'].", ";
    }
    $division_string_display = substr($division_string_display, 0, -2);
}


$sales_area_string_display = '';
if($sales_area_string != '') {
    $sql = oci_parse($conn, "select name from sales_areas WHERE 1=1 and id in ($sales_area_string) order by name ");
    $res = oci_execute($sql);
    while($row = oci_fetch_array($sql)){	
       $sales_area_string_display .= $row['NAME'].", ";
    }
    $sales_area_string_display = substr($sales_area_string_display, 0, -2);
}

$user_name_string_display = '';
if($user_name_string != '') {
    $sql = oci_parse($conn, "select full_name from users WHERE 1=1 and id in ($user_name_string) order by full_name ");
    $res = oci_execute($sql);
    while($row = oci_fetch_array($sql)){	
       $user_name_string_display .= $row['FULL_NAME'].", ";
    }
    $user_name_string_display = substr($user_name_string_display, 0, -2);
}


$content1 = '';
$content1 .= '   
	<h1></h1><h2 align="center">UCNVRO Business Report</h2><h1></h1><h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5">  
	    <tr><th width="20%" style="background-color:#2296BF; color:white;" ><b>Name of NVRO</b></th><td>' . $station_string_display . '</td></tr> 
		<tr><th width="20%" style="background-color:#2296BF; color:white;" ><b>Outlet Code</b></th><td>' .  $retail_code_string . '</td></tr>  
		<tr><th width="20%" style="background-color:#2296BF; color:white;" ><b>Division</b></th><td>' .  $division_string_display . '</td></tr>  
		<tr><th width="20%" style="background-color:#2296BF; color:white;" ><b>Sales Area</b></th><td>' . $sales_area_string_display . '</td></tr>  
		<tr><th width="20%" style="background-color:#2296BF; color:white;" ><b>Divisional Engineer</b></th><td>' . $user_name_string_display . '</td></tr>  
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
