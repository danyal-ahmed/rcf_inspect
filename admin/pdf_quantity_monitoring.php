<?php  
session_start();

$tanksreading = '';  
$nozzlesreading = '';  
$stock = '';  
$comments = '';  
  
$db = "//172.16.28.29:1521/ORA11G";

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

require_once(dirname(__FILE__).'/includes/datatables_include.php');	

$id=$_GET['id'];
$station = $_GET['station'];
$outlet_code = $_GET['outlet_code'];
$division = $_GET['division'];
$sales_area = $_GET['sales_area'];
$date = $_GET['date'];
$time = $_GET['time'];
$station_type = $_GET['station_type'];
$outlet_category = $_GET['outlet_category'];
$inspected_by = $_GET['inspected_by'];			

$main_date = date('d-m-Y', strtotime($date));

$sql_comments = oci_parse($conn, "select purpose,comments from quantity_monitoring where id=$id");
$res_comments = oci_execute($sql_comments);
$row_comments = oci_fetch_row($sql_comments);

$query = oci_parse($conn, "select distinct image_name from inspectionimages where inspection_id = '$id' and inspection_type=3");
$result = oci_execute($query);

if(is_numeric($inspected_by)){
$fullname = oci_parse($conn, "select full_name from users where id='$inspected_by' and is_deleted=0 and deactivate_status=0");
$resfullname = oci_execute($fullname);
$rowfullname = oci_fetch_row($fullname);
}
else{
$fullname = oci_parse($conn, "select full_name from users where user_name='$inspected_by' and is_deleted=0 and deactivate_status=0");
$resfullname = oci_execute($fullname);
$rowfullname = oci_fetch_row($fullname);
}

$query1 = oci_parse($conn, "select nozzle_id, observed_quantity, actual_quantity, deviation from quantity_monitoring_details where quantity_monitoring_id = '$id'");
$result1 = oci_execute($query1);

	require_once('tcpdf/tcpdf.php');  
	$obj_pdf = new TCPDF('P', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);  
	$obj_pdf->SetCreator(PDF_CREATOR);  
	$obj_pdf->SetTitle("Quantity Monitoring Report");  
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

	$survey = '';   
	$comments = ''; 
	
	$survey .= '  
	<h1></h1><h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5">  
	    <tr><th style="background-color:#2296BF; color:white; font-size:13px"><b>Nozzle Name</b></th>
		<th style="background-color:#2296BF; color:white; font-size:13px"><b>Quantity Dispensed Out (ML)</b></th> 
		<th style="background-color:#2296BF; color:white; font-size:13px"><b>Observed Quantity (ML)</b></th>  		
		<th style="background-color:#2296BF; color:white; font-size:13px"><b>Deviation (%)</b></th></tr>';
	while($row1 = oci_fetch_row($query1)){	
	
	$nozzlenum = oci_parse($conn, "select name from nozzles where id='$row1[0]' and is_deleted=0");
	$resnozzlenum = oci_execute($nozzlenum);
	$rownozzlenum = oci_fetch_row($nozzlenum);
	
	$survey .= '  
	    <tr><td>'.$rownozzlenum[0].'</td>
	    <td>'.$row1[2].'</td>
	    <td>'.$row1[1].'</td>
	    <td>'.$row1[3].'</td>
		</tr>';
	}	
	$survey .= '</table>';
		
	$comments .= '  
	<h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5"><tr><th colspan="2" style="background-color:#2296BF; color:white; font-size:13px"><b>Comments</b></th></tr>
	    <tr><th><b>Purpose</b></th><td>'.$row_comments[0].'</td></tr>
		<tr><th><b>Comment</b></th><td>'.$row_comments[1].'</td></tr>
		<tr><th><b>Attachment</b></th><td>';
		while($row = oci_fetch_array($query))
		{	
			$comments .= '<a href="'.$row['IMAGE_NAME'].'" target=_blank><img src="'.$row['IMAGE_NAME'].'"  width="50" height="50"></a>&nbsp;&nbsp;';
		}
	$comments .= '</td></tr></table>';
	
	$tagline = '  
	<h1></h1><h4 align="center">SAY NO TO CORRUPTION</h4>';
	
	$title = '  
	<h1></h1><h2 align="center">Quantity Monitoring Report</h2>';

	
	$header = '  
	<h1></h1><h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5">  
	    <tr><th><b>Outlet Code: </b>'.$outlet_code.'</th><th><b>Station Name: </b>'.$station.'</th></tr>
		<tr><th><b>Date: </b>'.$main_date.' '.$time.'</th><th><b>Sales Officer: </b>'.$rowfullname[0].'</th></tr>  		
		<tr><th><b>Division: </b>'.$division.'</th><th><b>Sales Area: </b>'.$sales_area.'</th></tr>  		
		<tr><th><b>Station Type: </b>'.$station_type.'</th><th><b>Outlet Category: </b>'.$outlet_category.'</th></tr>';
		
	$imgPath = "logo_pso.jpg";	
	$obj_pdf->Image($imgPath, 5,  4, 33, 25, 'JPG', '', '', true);	
	$obj_pdf->writeHTML($tagline);  
	$obj_pdf->writeHTML($title);  
	$obj_pdf->writeHTML($header);
	$obj_pdf->writeHTML($comments);	
	$obj_pdf->writeHTML($survey);  		
	ob_end_clean();
	$obj_pdf->Output('QuantityMonitoringReport.pdf', 'I');  
  
?>