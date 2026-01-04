<?php  
session_start();

$db = "//172.16.28.29:1521/ORA11G";

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

require_once(dirname(__FILE__).'/includes/datatables_include.php');	

$inspection_id=$_GET['inspection_id'];
$station=$_GET['station'];
$station_outlet_code = $_GET['station_outlet_code'];
$loc = $_GET['loc'];
$loc_code = $_GET['loc_code'];
$van_reg_num=$_GET['van_reg_num'];
$inspected_by=$_GET['inspected_by'];
$date=$_GET['date'];	
$time = $_GET['time'];				

$main_date = date('d-m-Y', strtotime($date));

$sql1 = oci_parse($conn, "select * from tank_lorry_inspections where tank_lorry_inspection_id=$inspection_id");
$res1 = oci_execute($sql1);
$row1 = oci_fetch_array($sql1);

$sql_samples = oci_parse($conn, "select * from tank_lorry_samples where tank_lorry_inspection_id=$inspection_id");
$res_samples = oci_execute($sql_samples);

$tl_samples .= '  
	<h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5"><tr><th colspan="6" style="background-color:#2296BF; color:white; font-size:13px"><b>Tank Lorry Samples</b></th></tr>  
	    <tr><th style="font-size:70%"><b>Test Name</b></th>
		<th style="font-size:70%"><b>Method</b></th>
		<th style="font-size:70%"><b>Product</b></th> 	  		
		<th style="font-size:70%"><b>Value</b></th>  		
		<th style="font-size:70%"><b>Status</b></th>
		<th style="font-size:70%"><b>Is Disabled</b></th>
		</tr>'; 
		
while($row_samples = oci_fetch_array($sql_samples)) 
{  
	$sql_quality = oci_parse($conn, "select * from quality_test_values where tank_lorry_sample_id = $row_samples[TANK_LORRY_SAMPLE_ID] and is_disabled=0");
	$res_quality = oci_execute($sql_quality);
	$row_quality = oci_fetch_array($sql_quality);
	
	$sql3 = oci_parse($conn, "select * from van_tests where van_test_id = $row_quality[VAN_TEST_ID] and is_deleted=0");
	$res3 = oci_execute($sql3);
	$row3 = oci_fetch_row($sql3);
	
	$sql4 = oci_parse($conn, "select * from products where id = $row_quality[PRODUCT_ID] and is_deleted=0");
	$res4 = oci_execute($sql4);
	$row4 = oci_fetch_row($sql4);
	
	$date1 = date('d-m-Y', strtotime($date));
	
	if($row_quality['IS_DISABLED']==1){ 
		$is_disabled = 'Yes'; } else{ 
		$is_disabled = 'No'; } 
		
	$tl_samples .= '  
	    <tr>
		<td style="font-size:70%">'.$row3[1].'</td>
		<td style="font-size:80%">'.$row3[2].'</td>
		<td style="font-size:80%">'.$row4[1].'</td>
		<td style="font-size:80%">'.$row_quality['TEST_VALUE'].'</td>
		<td style="font-size:80%">'.$row_quality['TEST_STATUS'].'</td>
		<td style="font-size:80%">'.$is_disabled.'</td>
		</tr>';  
}   

$tl_samples .= '</table>';

$tl_samples .= '  
	<h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5">  
	    <tr><th><b>Remarks</b></th><td>'.$row1['REMARKS'].'</td></tr></table>'; 
///////////////////////////////////////////////////////////
		
require_once('tcpdf/tcpdf.php');  
$obj_pdf = new TCPDF('P', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);  
$obj_pdf->SetCreator(PDF_CREATOR);  
$obj_pdf->SetTitle("Tank Lorry Inspection Report");  
$obj_pdf->SetHeaderData('', '', PDF_HEADER_TITLE, PDF_HEADER_STRING);  
$obj_pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));  
$obj_pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));  
$obj_pdf->SetDefaultMonospacedFont('helvetica');  
$obj_pdf->SetFooterMargin(PDF_MARGIN_FOOTER);  
$obj_pdf->SetMargins(PDF_MARGIN_LEFT, '5', PDF_MARGIN_RIGHT);  
$obj_pdf->setPrintHeader(false);  
$obj_pdf->setPrintFooter(false);  
$obj_pdf->SetAutoPageBreak(TRUE, 10);  
$obj_pdf->SetFont('helvetica', '', 12);  
$obj_pdf->AddPage();  

$outlet_code = '';
$loc_name = '';

if($station_outlet_code==null || $station_outlet_code==0){ 
	$outlet_code = $loc_code;
	$loc_name = $loc;
}else{ 
	$outlet_code = $station_outlet_code;	
	$loc_name = $station;	
}
$loc_type = $row1['LOC_TYPE'];

$tagline = '  
<h1></h1><h4 align="center">SAY NO TO CORRUPTION</h4>';

$title = '  
<h1></h1><h2 align="center">Tank Lorry Inspection Report</h2>';

$header = '  
	<h1></h1><h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5">  
	<tr><th><b>Location Type: </b>'.$loc_type.'</th><th><b>Outlet Code: </b>'.$outlet_code.'</th></tr>
	<tr><th><b>Outlet Name: </b>'.$loc_name.'</th><th><b>Van Reg Number: </b>'.$van_reg_num.'</th></tr>  		
	<tr><th><b>Date: </b>'.$main_date.'</th><th><b>Time: </b>'.$time.'</th></tr>';
		
$imgPath = "logo_pso.jpg";	
$obj_pdf->Image($imgPath, 5,  4, 33, 25, 'JPG', '', '', true);	
$obj_pdf->writeHTMLCell($w=0, $h=0, $x='', $y='', $html, $border=0, $ln=1, $fill=0, $reseth=true, $align='', false);
$obj_pdf->writeHTML($tagline);  
$obj_pdf->writeHTML($title);  
$obj_pdf->writeHTML($header);
$obj_pdf->writeHTML($tl_samples);
//$obj_pdf->AddPage();			
ob_end_clean();
$obj_pdf->Output('TankLorryInspectionReport.pdf', 'I');  
  
?>