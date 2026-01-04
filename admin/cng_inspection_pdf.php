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
$outlet_code=$_GET['outlet_code'];
$van_reg_num=$_GET['van_reg_num'];
$inspected_by=$_GET['inspected_by'];
$date=$_GET['date'];	
$time = $_GET['time'];				

$main_date = date('d-m-Y', strtotime($date));

$inspection_type_id = 23;

$sql1 = oci_parse($conn, "select * from cng_inspections where cng_inspection_id=$inspection_id");
$res1 = oci_execute($sql1);
$row1 = oci_fetch_array($sql1);

$sql_answer_pool = oci_parse($conn, "select * from answer_pool where inspection_id=$inspection_id and inspection_type_id=$inspection_type_id");
$res_answer_pool = oci_execute($sql_answer_pool);

$query = oci_parse($conn, "select image_name from inspection_images where inspection_id = $inspection_id and inspection_type=$inspection_type_id");
$result = oci_execute($query);

$sql_quantity = oci_parse($conn, "select * from cng_quantity_reading where cng_inspection_id=$inspection_id");
$res_quantity = oci_execute($sql_quantity);
$row_quantity = oci_fetch_array($sql_quantity);

$sql_dispenser = oci_parse($conn, "select * from cng_dispenser_readings where cng_quantity_reading_id=$row_quantity[0]");
$res_dispenser = oci_execute($sql_dispenser);

$quantity_test .= '  
<h1></h1><h2 align="center">CNG Quantity Reading</h2>';

$quantity_test .= '  
	<h1></h1><table border="1" cellspacing="0" cellpadding="5">  
	<tr><th><b>Dispensor No: </b>'.$row_quantity['DISPENSER_NUMBER'].'</th></tr><br>';
	
$quantity_test .= '  
	<table border="1" cellspacing="0" cellpadding="5"><tr><th colspan="3" style="background-color:#2296BF; color:white; font-size:13px"><b>Test Readings</b></th></tr>  
	    <tr><th><b>Pressure</b></th>
		<th><b>Dispenser Reading</b></th>
		<th><b>Equipment Reading</b></th> 
		</tr>'; 
		
while($row_dispenser = oci_fetch_array($sql_dispenser)) 
{		
	$quantity_test .= '  
	    <tr>
		<td>'.$row_dispenser['PRESSURE_BAR'].'</td>
		<td>'.$row_dispenser['DISPENSER_READING'].'</td>
		<td>'.$row_dispenser['EQUIPMENT_READING'].'</td>
		</tr>';  
}   

$quantity_test .= '</table>';
$quantity_test .= '  
	<table border="1" cellspacing="0" cellpadding="5">  
	<tr><th></th></tr>
	<tr><th><b>R2 - R1 (Kg): </b>'.$row_quantity['DIFFERENCE'].'</th></tr>
	<tr><th><b>Deviation: </b>'.$row_quantity['DEVIATION'].'</th></tr>  		
	<tr><th><b>Remarks: </b>'.$row_quantity['REMARKS'].'</th></tr>';
/*
$quantity_test .= '  
	<h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5">  
	    <tr><th><b>Remarks</b></th><td>'.$row1['QUANTITY_TEST_REMARKS'].'</td></tr></table>';
*/
	///////////////////////////////////////////////////////////

$general_info .= '  
	<h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5"><tr><th colspan="2" style="background-color:#2296BF; color:white; font-size:13px"><b>Safety Concerns</b></th></tr>  
	    <tr><th><b>Question</b></th>
		<th><b>Answer</b></th>
		</tr>'; 
		
while($row_answer_pool = oci_fetch_array($sql_answer_pool)) 
{  
	$sql_answers = oci_parse($conn, "select q.question_name,a.answer_value from general_questions q, answers a where a.general_question_id=q.general_question_id and a.answer_pool_id = $row_answer_pool[ANSWER_POOL_ID]");
	$res_answers = oci_execute($sql_answers);
	while($row_answers = oci_fetch_row($sql_answers)){
		
		$general_info .= '  
	    <tr>
		<td>'.$row_answers[0].'</td>
		<td>'.$row_answers[1].'</td>
		</tr>';  
	}	
}   

$general_info .= '</table>'; 

///////////////////////////////////////////////////////////

		
require_once('tcpdf/tcpdf.php');  
$obj_pdf = new TCPDF('P', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);  
$obj_pdf->SetCreator(PDF_CREATOR);  
$obj_pdf->SetTitle("Inspection Report");  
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
<h1></h1><h2 align="center">CNG Inspection Report</h2>';

$header = '  
	<h1></h1><h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5">  
	<tr><th><b>Outlet Code: </b>'.$outlet_code.'</th><th><b>Station Name: </b>'.$station.'</th></tr>
	<tr><th><b>Van Reg Number: </b>'.$van_reg_num.'</th><th><b>Sales Officer: </b>'.$inspected_by.'</th></tr>  		
	<tr><th><b>Date: </b>'.$main_date.'</th><th><b>Time: </b>'.$time.'</th></tr>';

$comments .= '  
<h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5"><tr><th colspan="2" style="background-color:#2296BF; color:white; font-size:13px"><b>Remarks</b></th></tr>
	<tr><th><b>Comment</b></th><td>'.$row1['COMMENTS'].'</td></tr>
	<tr><th><b>Attachment</b></th><td>';
	while($row = oci_fetch_array($query))
	{	
		$src =  '../../mqtu_files/images/inspection_images/'.$row[0];
		$comments .= '<a href="'.$src.'" target=_blank><img src="'.$src.'"  width="50" height="50"></a>&nbsp;';
	}
$comments .= '</td></tr></table>';
	
$imgPath = "logo_pso.jpg";	
$obj_pdf->Image($imgPath, 5,  4, 33, 25, 'JPG', '', '', true);	
$obj_pdf->writeHTMLCell($w=0, $h=0, $x='', $y='', $html, $border=0, $ln=1, $fill=0, $reseth=true, $align='', false);
$obj_pdf->writeHTML($tagline);  
$obj_pdf->writeHTML($title);   
$obj_pdf->writeHTML($header);   
$obj_pdf->writeHTML($general_info);   
$obj_pdf->writeHTML($quantity_test);   
$obj_pdf->writeHTML($comments);   
//$obj_pdf->AddPage();			
ob_end_clean();
$obj_pdf->Output('CNGInspectionReport.pdf', 'I');  
?>