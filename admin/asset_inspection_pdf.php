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

$inspection_id = $_GET['inspection_id'];
$station = $_GET['station'];
$outlet_code = $_GET['outlet_code'];
$inspected_by = $_GET['inspected_by'];
$date = $_GET['date'];
$time = $_GET['time'];				

$main_date = date('d-m-Y', strtotime($date));

$sql1 = oci_parse($conn, "select * from asset_inspections where station_asset_inspection_id=$inspection_id");
$res1 = oci_execute($sql1);

$sql_physical_asset = oci_parse($conn, "select * from asset_physical_verification where station_asset_inspection_id=$inspection_id");
$res_physical_asset = oci_execute($sql_physical_asset);
$row_physical_asset = oci_fetch_array($sql_physical_asset);


$asset_verification .= '  
	<h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5"><tr><th colspan="8" style="background-color:#2296BF; color:white; font-size:13px"><b>Asset Verification</b></th></tr>  
	    <tr><th style="font-size:70%"><b>Asset Name</b></th>
		<th style="font-size:70%"><b>Asset Code</b></th>
		<th style="font-size:70%"><b>Cap Date</b></th> 		  		
		<th style="font-size:70%"><b>Aquisition Value</b></th>  		
		<th style="font-size:70%"><b>Is Present</b></th>  		
		<th style="font-size:70%"><b>Is Working</b></th>
		<th style="font-size:70%"><b>Master Data Updation</b></th>
		<th style="font-size:70%"><b>Remarks</b></th>
		</tr>'; 
		
while($row1 = oci_fetch_array($sql1)) 
{  
	$sql4 = oci_parse($conn, "select * from assets where asset_id = $row1[ASSET_ID] and is_deleted=0");
	$res4 = oci_execute($sql4);
	$row4 = oci_fetch_array($sql4);
		
	$asset_verification .= '  
	    <tr>
		<td style="font-size:70%">'.$row4['ASSET_NAME'].'</td>
		<td style="font-size:80%">'.$row4['ASSET_CODE'].'</td>
		<td style="font-size:80%">'.$row4['CAP_DATE'].'</td>
		<td style="font-size:80%">'.$row4['AQUISITION_VALUE'].'</td>
		<td style="font-size:80%">'.$row1['IS_PRESENT'].'</td>
		<td style="font-size:80%">'.$row1['IS_WORKING'].'</td>
		<td style="font-size:80%">'.$row1['MASTER_DATA_UPDATION'].'</td>
		<td style="font-size:80%">'.$row1['REMARKS'].'</td>
		</tr>';  
}   

$asset_verification .= '</table>';

///////////////////////////////////////////////////////////
if($row_physical_asset['ASSET_PHYSICAL_VERIFICATION_ID']!='' || $row_physical_asset['ASSET_PHYSICAL_VERIFICATION_ID']!=null){

$asset_physical_verification .= '  
	<h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5"><tr><th colspan="7" style="background-color:#2296BF; color:white; font-size:13px"><b>Asset Physical Verification</b></th></tr>  
	    <tr><th style="font-size:70%"><b>Asset Name</b></th>
		<th style="font-size:70%"><b>Asset Code</b></th>
		<th style="font-size:70%"><b>Asset Type</b></th> 		  		
		<th style="font-size:70%"><b>Quantity</b></th>  		
		<th style="font-size:70%"><b>Asset Location</b></th>  		
		<th style="font-size:70%"><b>Status</b></th>
		<th style="font-size:70%"><b>Use Status</b></th>
		</tr>'; 
		
$sql_physical_asset = oci_parse($conn, "select * from asset_physical_verification where station_asset_inspection_id=$inspection_id");
$res_physical_asset = oci_execute($sql_physical_asset);

while($row_physical_asset = oci_fetch_array($sql_physical_asset))
{   
	$asset_physical_verification .= '  
	    <tr>
		<td style="font-size:70%">'.$row_physical_asset['ASSET_NAME'].'</td>
		<td style="font-size:80%">'.$row_physical_asset['ASSET_CODE'].'</td>
		<td style="font-size:80%">'.$row_physical_asset['ASSET_TYPE'].'</td>
		<td style="font-size:80%">'.$row_physical_asset['QUANTITY'].'</td>
		<td style="font-size:80%">'.$row_physical_asset['ASSET_LOC'].'</td>
		<td style="font-size:80%">'.$row_physical_asset['STATUS'].'</td>
		<td style="font-size:80%">'.$row_physical_asset['USE_STATUS'].'</td>
		</tr>';  
}   

$asset_physical_verification .= '</table>';

}else{
	$asset_physical_verification .= '';
}

///////////////////////////////////////////////////////////

		
require_once('tcpdf/tcpdf.php');  
$obj_pdf = new TCPDF('P', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);  
$obj_pdf->SetCreator(PDF_CREATOR);  
$obj_pdf->SetTitle("Asset Inspection Report");  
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

$tagline = '  
<h1></h1><h4 align="center">SAY NO TO CORRUPTION</h4>';

$title = '  
<h1></h1><h2 align="center">Asset Inspection Report</h2>';

$header = '  
	<h1></h1><h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5">  
	<tr><th><b>Outlet Code: </b>'.$outlet_code.'</th><th><b>Station Name: </b>'.$station.'</th></tr> 		
	<tr><th><b>Date: </b>'.$main_date.'</th><th><b>Time: </b>'.$time.'</th></tr>';
		
$imgPath = "logo_pso.jpg";	
$obj_pdf->Image($imgPath, 5,  4, 33, 25, 'JPG', '', '', true);	
$obj_pdf->writeHTMLCell($w=0, $h=0, $x='', $y='', $html, $border=0, $ln=1, $fill=0, $reseth=true, $align='', false);
$obj_pdf->writeHTML($tagline);  
$obj_pdf->writeHTML($title);  
$obj_pdf->writeHTML($header);
$obj_pdf->writeHTML($asset_verification); 
$obj_pdf->writeHTML($asset_physical_verification);
//$obj_pdf->AddPage();			
ob_end_clean();
$obj_pdf->Output('MQTUInspectionReport.pdf', 'I');  
  
?>