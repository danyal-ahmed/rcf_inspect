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

$sql1 = oci_parse($conn, "select * from mqtu_inspections where mqtu_inspection_id=$inspection_id");
$res1 = oci_execute($sql1);
$row1 = oci_fetch_array($sql1);

$final_decision = $row1['COMMENTS'];

$sql_quality = oci_parse($conn, "select * from quality_test_values where inspection_id=$inspection_id and inspection_type_id=2");
$res_quality = oci_execute($sql_quality);

$sql_quantity = oci_parse($conn, "select * from quantity_test_values where mqtu_inspection_id=$inspection_id");
$res_quantity = oci_execute($sql_quantity);

$sql_answer_pool = oci_parse($conn, "select * from answer_pool where inspection_id=$inspection_id and inspection_type_id=2");
$res_answer_pool = oci_execute($sql_answer_pool);

$sql_price_test = oci_parse($conn, "select * from price_test where inspection_id=$inspection_id and inspection_type_id=2");
$res_price_test = oci_execute($sql_price_test);

$sql_dispense_return = oci_parse($conn, "select * from dispense_return where mqtu_inspection_id=$inspection_id");
$res_dispense_return = oci_execute($sql_dispense_return);

$query = oci_parse($conn, "select image_name from inspection_images where inspection_id = $inspection_id and inspection_type=2");
$result = oci_execute($query);
/*
$query = oci_parse($conn, "select distinct image_name from images where inspection_id = '$inspection_id'");
$result = oci_execute($query);

$bot_training = oci_parse($conn, "select wow_training from inspections where inspection_id = '$inspection_id'");
$result_bot = oci_execute($bot_training);
$row_bot = oci_fetch_row($bot_training);

$trainingCheck = ""; 
if($row_bot[0]==1){ 
$trainingCheck = 'Yes'; } else{ 
$trainingCheck = 'No'; }
*/
$username = oci_parse($conn, "select user_id from mqtu_inspections where mqtu_inspection_id = $inspection_id");
$resusername = oci_execute($username);
$rowusername = oci_fetch_row($username);

$fullname = oci_parse($conn, "select full_name from users where id='$rowusername[0]' and is_deleted=0 and deactivate_status=0");
$resfullname = oci_execute($fullname);
$rowfullname = oci_fetch_row($fullname);

$quality_test .= '  
	<h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5"><tr><th colspan="7" style="background-color:#2296BF; color:white; font-size:13px"><b>Quality Test</b></th></tr>  
	    <tr><th style="font-size:70%"><b>Test Name</b></th>
		<th style="font-size:70%"><b>Method</b></th>
		<th style="font-size:70%"><b>Product</b></th> 		  		
		<th style="font-size:70%"><b>Dispenser No.</b></th>  		
		<th style="font-size:70%"><b>Value</b></th>  		
		<th style="font-size:70%"><b>Status</b></th>
		<th style="font-size:70%"><b>Is Disabled</b></th>
		</tr>'; 
		
while($row_quality = oci_fetch_array($sql_quality)) 
{  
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
		
	$quality_test .= '  
	    <tr>
		<td style="font-size:70%">'.$row3[1].'</td>
		<td style="font-size:80%">'.$row3[2].'</td>
		<td style="font-size:80%">'.$row4[1].'</td>
		<td style="font-size:80%">'.$row_quality['DISPENSER_NUMBER'].'</td>
		<td style="font-size:80%">'.$row_quality['TEST_VALUE'].'</td>
		<td style="font-size:80%">'.$row_quality['TEST_STATUS'].'</td>
		<td style="font-size:80%">'.$is_disabled.'</td>
		</tr>';  
}   

$quality_test .= '</table>';

$quality_test .= '  
	<h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5">  
	    <tr><th><b>Final Decision</b></th><td>'.$row1['QUALITY_FINAL_STATUS'].'</td></tr><tr>
		<th><b>Remarks</b></th><td>'.$row1['QUALITY_TEST_REMARKS'].'</td></tr></table>'; 
///////////////////////////////////////////////////////////

$quantity_test .= '  
	<h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5"><tr><th colspan="7" style="background-color:#2296BF; color:white; font-size:13px"><b>Quantity Test</b></th></tr>  
	    <tr><th style="font-size:70%"><b>Product</b></th>
		<th style="font-size:70%"><b>Dispenser No.</b></th>
		<th style="font-size:70%"><b>Actual Quantity</b></th> 		  		
		<th style="font-size:70%"><b>Observed Quantity</b></th>  		
		<th style="font-size:70%"><b>Deviation</b></th>  		
		<th style="font-size:70%"><b>Out of Order</b></th>
		<th style="font-size:70%"><b>Status</b></th>
		</tr>'; 
		
while($row_quantity = oci_fetch_array($sql_quantity)) 
{  
	$sql4 = oci_parse($conn, "select * from products where id = $row_quantity[PRODUCT_ID] and is_deleted=0");
	$res4 = oci_execute($sql4);
	$row4 = oci_fetch_row($sql4);
	
	$date1 = date('d-m-Y', strtotime($date));
	
	if($row_quantity['OUT_OF_ORDER']==1){ 
		$out_of_order = 'Yes'; } else{ 
		$out_of_order = 'No'; } 
		
	$quantity_test .= '  
	    <tr>
		<td style="font-size:70%">'.$row4[1].'</td>
		<td style="font-size:80%">'.$row_quantity['DISPENSER_NUMBER'].'</td>
		<td style="font-size:80%">'.$row_quantity['ACTUAL_QUANTITY'].'</td>
		<td style="font-size:80%">'.$row_quantity['OBSERVED_QUANTITY'].'</td>
		<td style="font-size:80%">'.$row_quantity['DEVIATION'].'</td>
		<td style="font-size:80%">'.$out_of_order.'</td>
		<td style="font-size:80%">'.$row_quantity['STATUS'].'</td>
		</tr>';  
}   

$quantity_test .= '</table>';

$quantity_test .= '  
	<h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5">  
	    <tr><th><b>Remarks</b></th><td>'.$row1['QUANTITY_TEST_REMARKS'].'</td></tr></table>';

		///////////////////////////////////////////////////////////

$price_test .= '  
	<h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5"><tr><th colspan="3" style="background-color:#2296BF; color:white; font-size:13px"><b>Product Price</b></th></tr>  
	    <tr><th><b>Product</b></th>
		<th><b>OGRA Price</b></th>
		<th><b>Displayed</b></th> 
		</tr>'; 
		
while($row_price_test = oci_fetch_array($sql_price_test)) 
{  
	$sql4 = oci_parse($conn, "select * from products where id = $row_price_test[PRODUCT_ID] and is_deleted=0");
	$res4 = oci_execute($sql4);
	$row4 = oci_fetch_row($sql4);
		
	$price_test .= '  
	    <tr>
		<td>'.$row4[1].'</td>
		<td>'.$row_price_test['OGRA_VALUE'].'</td>
		<td>'.$row_price_test['OBSERVED_VALUE'].'</td>
		</tr>';  
}   

$price_test .= '</table>';

$price_test .= '  
	<h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5">  
	    <tr><th><b>Remarks</b></th><td>'.$row1['PRICE_TEST_REMARKS'].'</td></tr></table>';

///////////////////////////////////////////////////////////

$general_info .= '  
	<h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5"><tr><th colspan="2" style="background-color:#2296BF; color:white; font-size:13px"><b>General Information</b></th></tr>  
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

$general_info .= '  
	<h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5">  
	    <tr><th><b>Remarks</b></th><td>'.$row1['GENERAL_INFO_REMARKS'].'</td></tr></table>';

///////////////////////////////////////////////////////////

$dispense_return .= '  
	<h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5"><tr><th colspan="3" style="background-color:#2296BF; color:white; font-size:13px"><b>Dispensed Returns</b></th></tr>  
	    <tr><th><b>Product</b></th>
		<th><b>Dispense</b></th>
		<th><b>Return</b></th>
		</tr>'; 
		
while($row_dispense_return = oci_fetch_array($sql_dispense_return)) 
{  
	$sql4 = oci_parse($conn, "select * from products where id = $row_dispense_return[PRODUCT_ID] and is_deleted=0");
	$res4 = oci_execute($sql4);
	$row4 = oci_fetch_row($sql4);
	
	$dispense_return .= '  
	    <tr>
		<td>'.$row4[1].'</td>
		<td>'.$row_dispense_return['DISPENSE_QUANTITY'].'</td>
		<td>'.$row_dispense_return['RETURN_QUANTITY'].'</td>
		</tr>';  
		
}   

$dispense_return .= '</table>';	
		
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
<h1></h1><h2 align="center">MQTU Inspection Report</h2>';

$header = '  
	<h1></h1><h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5">  
	<tr><th><b>Outlet Code: </b>'.$outlet_code.'</th><th><b>Station Name: </b>'.$station.'</th></tr>
	<tr><th><b>Van Reg Number: </b>'.$van_reg_num.'</th><th><b>Sales Officer: </b>'.$rowfullname[0].'</th></tr>  		
	<tr><th><b>Date: </b>'.$main_date.'</th><th><b>Time: </b>'.$time.'</th></tr>';

$comments .= '  
<h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5"><tr><th colspan="2" style="background-color:#2296BF; color:white; font-size:13px"><b>Comments</b></th></tr>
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
$obj_pdf->writeHTML($quality_test); 
$obj_pdf->writeHTML($quantity_test); 
$obj_pdf->writeHTML($price_test); 
$obj_pdf->writeHTML($general_info); 
$obj_pdf->writeHTML($dispense_return); 
$obj_pdf->writeHTML($comments); 
//$obj_pdf->AddPage();			
ob_end_clean();
$obj_pdf->Output('MQTUInspectionReport.pdf', 'I');  
  
?>