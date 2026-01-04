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
/*
$inspection_id=$_SESSION['inspection_id'];
$station=$_SESSION['station'];
$outlet_code=$_SESSION['outlet_code'];
$division=$_SESSION['division'];
$sales_area=$_SESSION['sales_area'];
$date=$_SESSION['date'];*/

$inspection_id=$_GET['inspection_id'];
$station=$_GET['station'];
$outlet_code=$_GET['outlet_code'];
$division=$_GET['division'];
$sales_area=$_GET['sales_area'];
$date=$_GET['date'];	
$time = $_GET['time'];		
$station_type = $_GET['station_type'];		
$outlet_category = $_GET['outlet_category'];		

$main_date = date('d-m-Y', strtotime($date));
	
$hse_questions = '';
$fc_questions = '';

$sql = oci_parse($conn, "select tank_id,tank_reading,creation_date,flush,remarks,remarks_date,product_id from tanksreadings where inspection_id=$inspection_id");
$res = oci_execute($sql);

$sqln = oci_parse($conn, "select nozzle_id,nozzle_reading,creation_date,defected,reset,special_remarks,special_reading,product_id from nozzlesreadings where inspection_id=$inspection_id");
$resn = oci_execute($sqln);

$sql1 = oci_parse($conn, "select purpose,comments from inspections where inspection_id=$inspection_id");
$res1 = oci_execute($sql1);
$row1 = oci_fetch_row($sql1);

$sqlhserating = oci_parse($conn, "select hse_rating,hse_questions from inspections where inspection_id=$inspection_id");
$reshserating = oci_execute($sqlhserating);
$rowhserating = oci_fetch_row($sqlhserating);
if($rowhserating[0]==''){
	$rowhserating[0]=0;
}

$hse_questions = $rowhserating[1];

$sqlfcrating = oci_parse($conn, "select forecourt_rating,forecourt_questions from inspections where inspection_id=$inspection_id");
$resfcrating = oci_execute($sqlfcrating);
$rowfcrating = oci_fetch_row($sqlfcrating);
if($rowfcrating[0]==''){
	$rowfcrating[0]=0;
}

$fc_questions = $rowfcrating[1];

$sqlhsesurvey = oci_parse($conn, "select survey_result from hsedata where inspection_id=$inspection_id");
$reshsesurvey = oci_execute($sqlhsesurvey);
$rowhsesurvey = oci_fetch_row($sqlhsesurvey);

$sqlfcsurvey = oci_parse($conn, "select survey_result from forecourtdata where inspection_id=$inspection_id");
$resfcsurvey = oci_execute($sqlfcsurvey);
$rowfcsurvey = oci_fetch_row($sqlfcsurvey);

$query = oci_parse($conn, "select distinct image_name from images where inspection_id = '$inspection_id'");
$result = oci_execute($query);

$bot_training = oci_parse($conn, "select wow_training from inspections where inspection_id = '$inspection_id'");
$result_bot = oci_execute($bot_training);
$row_bot = oci_fetch_row($bot_training);

$username = oci_parse($conn, "select inspectedby from inspections where inspection_id = $inspection_id");
$resusername = oci_execute($username);
$rowusername = oci_fetch_row($username);

if(is_numeric($rowusername[0])){
$fullname = oci_parse($conn, "select full_name from users where id='$rowusername[0]' and is_deleted=0 and deactivate_status=0");
$resfullname = oci_execute($fullname);
$rowfullname = oci_fetch_row($fullname);
}

else{
$fullname = oci_parse($conn, "select full_name from users where user_name='$rowusername[0]' and is_deleted=0 and deactivate_status=0");
$resfullname = oci_execute($fullname);

$rowfullname = oci_fetch_row($fullname);
}

$trainingCheck = ""; 

if($row_bot[0]==1){ 
$trainingCheck = 'Yes'; } else{ 
$trainingCheck = 'No'; }

$tanksreading .= '  
	<h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5"><tr><th colspan="9" style="background-color:#2296BF; color:white; font-size:13px"><b>Tank Reading</b></th></tr>  
	    <tr><th style="font-size:70%"><b>Date</b></th>
		<th style="font-size:70%"><b>Product</b></th>
		<th style="font-size:70%"><b>Tank Name</b></th> 		  		
		<th style="font-size:70%"><b>Current Reading</b></th>  		
		<th style="font-size:70%"><b>Previous Reading</b></th>  		
		<th style="font-size:70%"><b>Opening Balance</b></th>
		<th style="font-size:70%"><b>Tank Maximum Reading</b></th>
		<th style="font-size:70%"><b>Tank Flush</b></th>
		<th style="font-size:70%"><b>Flush Comment</b></th>
		</tr>'; 
		
while($row = oci_fetch_row($sql))  
{  
	$sql2 = oci_parse($conn, "select * from tanks where id = $row[0]");
	$res2 = oci_execute($sql2);
	$row2 = oci_fetch_row($sql2);
	
	$sql3 = oci_parse($conn, "select name from products where id = $row[6]");
	$res3 = oci_execute($sql3);
	$row3 = oci_fetch_row($sql3);
	
	$sqltankprevious = oci_parse($conn, "select tank_reading from (select tank_reading from tanksreadings where inspection_id<$inspection_id and tank_id=$row[0] order by id desc) where ROWNUM=1");
	$restankprevious = oci_execute($sqltankprevious);
	$rowtankprevious = oci_fetch_row($sqltankprevious);
	
	$token = strtok($row[2], " ");
	$date = $token;
	$date1 = date('d-m-Y', strtotime($date));
	
	$flushtext = '';
	
	if($row[3]==1){ 
		$flushtext = 'Yes ('.date('m-d-Y', strtotime($row[5])).')'; } else{ 
		$flushtext = ''; } 
		
	$tanksreading .= '  
	    <tr>
		<td style="font-size:70%">'.$date1.'</td>
		<td style="font-size:80%">'.$row3[0].'</td>
		<td style="font-size:80%">'.$row2[1].'</td>
		<td style="font-size:80%">'.$row[1].'</td>
		<td style="font-size:80%">'.$rowtankprevious[0].'</td>
		<td style="font-size:80%">'.$row2[4].'</td>
		<td style="font-size:80%">'.$row2[5].'</td>
		<td style="font-size:80%">'.$flushtext.'</td>
		<td style="font-size:80%">'.$row[4].'</td>
		</tr>';  
}   

$tanksreading .= '</table>';

$nozzlesreading .= '  
	<h1></h1><table border="1" cellspacing="0" cellpadding="5"><tr><th colspan="12" style="background-color:#2296BF; color:white; font-size:13px"><b>Nozzle Reading</b></th></tr>  
	    <tr><th style="font-size:55%"><b>Date</b></th>
		<th style="font-size:55%"><b>Nozzle Number</b></th>
		<th style="font-size:55%"><b>Nozzle Product</b></th> 
		<th style="font-size:55%"><b>Tank Name</b></th> 
		<th style="font-size:55%"><b>Nozzle Name</b></th>  		
		<th style="font-size:55%"><b>Nozzle Current Reading</b></th>  		
		<th style="font-size:55%"><b>Nozzle Previous Reading</b></th>  		
		<th style="font-size:55%"><b>Opening Balance</b></th>
		<th style="font-size:55%"><b>Nozzle Maximum Reading</b></th>		
		<th style="font-size:55%"><b>Nozzle Defected</b></th>
		<th style="font-size:55%"><b>Special Reading Reset</b></th>
		<th style="font-size:55%"><b>Comments Reset</b></th>
		</tr>'; 
		
while($rown = oci_fetch_row($sqln))  
{  
	$sql2n = oci_parse($conn, "select * from nozzles where id = $rown[0]");
	$res2n = oci_execute($sql2n);
	$row2n = oci_fetch_row($sql2n);
	
	$sql3n = oci_parse($conn, "select name from products where id = $rown[7]");
	$res3n = oci_execute($sql3n);
	$row3n = oci_fetch_row($sql3n);
	
	$sql4n = oci_parse($conn, "select name from tanks where id = $row2n[2]");
	$res4n = oci_execute($sql4n);
	$row4n = oci_fetch_row($sql4n);
	
	$sqlnozzleprevious = oci_parse($conn, "select nozzle_reading from (select nozzle_reading from nozzlesreadings where inspection_id<$inspection_id and nozzle_id=$rown[0] order by id desc) where ROWNUM=1");
	$resnozzleprevious = oci_execute($sqlnozzleprevious);
	$rownozzleprevious = oci_fetch_row($sqlnozzleprevious);
	
	$token = strtok($rown[2], " ");
	$date = $token;
	$date1 = date('d-m-Y', strtotime($date));
	
	$var_defected = '';	
	
	if($rown[3]=='1'){ 
		$var_defected = 'Defected'; } else {
		$var_defected = '';
	}
	
	$resettext = '';		
	if($rown[4]==1){ 
		$resettext = $rown[6]; } else{ 
		$resettext = '0'; }
		
	$nozzlesreading .= '  
	    <tr>
		<td style="font-size:80%">'.$date1.'</td>
		<td style="font-size:80%">'.$row2n[16].'</td>
		<td style="font-size:80%">'.$row3n[0].'</td>
		<td style="font-size:80%">'.$row4n[0].'</td>
		<td style="font-size:80%">'.$row2n[1].'</td>
		<td style="font-size:80%">'.$rown[1].'</td>
		<td style="font-size:80%">'.$rownozzleprevious[0].'</td>
		<td style="font-size:80%">'.$row2n[4].'</td>
		<td style="font-size:80%">'.$row2n[5].'</td>		
		<td style="font-size:80%">'.$var_defected.'</td>
		<td style="font-size:80%">'.$resettext.'</td>
		<td style="font-size:80%">'.$rown[5].'</td>
		</tr>';  
}   

$nozzlesreading .= '</table>';

$count=0;
$sqlcalculation = oci_parse($conn, "select * from calculation where inspection_id = '$inspection_id'");
$resultcalculation = oci_execute($sqlcalculation);
while($rowcalculation = oci_fetch_row($sqlcalculation)){
$sql_products = oci_parse($conn, "select name from products where id = $rowcalculation[2]");
$res_products = oci_execute($sql_products);
$row_products = oci_fetch_row($sql_products);
$count++;
}
$colspan = $count+2;

if($count == 1){
$desc_width = 80;
}
else if($count == 2){
$desc_width = 70;
}
else if($count == 3){
$desc_width = 60;
}
else if($count == 4){
$desc_width = 50;
}
else if($count == 5){
$desc_width = 40;
}
	
$stock .= '  
	<h1></h1><table border="1" cellspacing="0" cellpadding="2" colspan="'.$colspan.'"><tr><th style="background-color:#2296BF; color:white; font-size:13px"><b>Stock Variation</b></th></tr>  
	    <tr><th width="10%"></th>
		<th width="'.$desc_width.'%" style="font-size:80%"><b>Item Description</b></th>';

$sqlcalculation = oci_parse($conn, "select * from calculation where inspection_id = '$inspection_id'");
$resultcalculation = oci_execute($sqlcalculation);		
while($rowcalculation = oci_fetch_row($sqlcalculation)){ 
	
	$sql_products = oci_parse($conn, "select distinct name from products where id = $rowcalculation[2]");
	$res_products = oci_execute($sql_products);
	while($row_products = oci_fetch_row($sql_products)){
		$stock .= '<th width="10%" style="font-size:80%"><b>'.$row_products[0].'</b></th>';
	}
}		
$stock .= '</tr>';		
$stock .= '<tr><td style="font-size:80%">A</td><td style="font-size:70%">Previous Physical Stock (Total of all tanks)</td>';
		
$sql_products = oci_parse($conn, "select product_id from calculation where inspection_id = '$inspection_id'");
$result_products = oci_execute($sql_products);

while($rowproducts = oci_fetch_row($sql_products)){ 
	$col_a = oci_parse($conn, "select col_a from calculation where product_id = $rowproducts[0] and inspection_id=$inspection_id");
	$res_col_a = oci_execute($col_a);
	$row_col_a = oci_fetch_row($col_a);  
	$stock .= '<td style="font-size:80%">'.$row_col_a[0].'</td>'; 
}
$stock .= '</tr>';

$stock .= '<tr><td style="font-size:80%">B</td><td style="font-size:70%">Purchase as per PSO Invoice (SAP) between two inspections</td>';
		
$sql_products = oci_parse($conn, "select product_id from calculation where inspection_id = '$inspection_id'");
$result_products = oci_execute($sql_products);

while($rowproducts = oci_fetch_row($sql_products)){ 
	$col_b = oci_parse($conn, "select col_b from calculation where product_id = $rowproducts[0] and inspection_id=$inspection_id");
					$res_col_b = oci_execute($col_b);
					$row_col_b = oci_fetch_row($col_b);   
	$stock .= '<td style="font-size:80%">'.$row_col_b[0].'</td>'; 
}
$stock .= '</tr>';

$stock .= '<tr><td style="font-size:80%">C=A+B</td><td style="font-size:80%">A+B Available for Sale</td>';
		
$sql_products = oci_parse($conn, "select product_id from calculation where inspection_id = '$inspection_id'");
$result_products = oci_execute($sql_products);

while($rowproducts = oci_fetch_row($sql_products)){ 
	$col_c = oci_parse($conn, "select col_c from calculation where product_id = $rowproducts[0] and inspection_id=$inspection_id");
					$res_col_c = oci_execute($col_c);
					$row_col_c = oci_fetch_row($col_c);
	$stock .= '<td style="font-size:80%">'.$row_col_c[0].'</td>'; 
}
$stock .= '</tr>';

$stock .= '<tr><td style="font-size:80%">D</td><td style="font-size:80%">Sales as per meter reading (Nozzle sales)</td>';
		
$sql_products = oci_parse($conn, "select product_id from calculation where inspection_id = '$inspection_id'");
$result_products = oci_execute($sql_products);

while($rowproducts = oci_fetch_row($sql_products)){ 
	$col_d = oci_parse($conn, "select col_d from calculation where product_id = $rowproducts[0] and inspection_id=$inspection_id");
					$res_col_d = oci_execute($col_d);
					$row_col_d = oci_fetch_row($col_d); 
	$stock .= '<td style="font-size:80%">'.$row_col_d[0].'</td>'; 
}
$stock .= '</tr>';

$stock .= '<tr><td style="font-size:80%">E=C-D</td><td style="font-size:80%">C-D Book Stock</td>';
		
$sql_products = oci_parse($conn, "select product_id from calculation where inspection_id = '$inspection_id'");
$result_products = oci_execute($sql_products);

while($rowproducts = oci_fetch_row($sql_products)){ 
	$col_e = oci_parse($conn, "select col_e from calculation where product_id = $rowproducts[0] and inspection_id=$inspection_id");
					$res_col_e = oci_execute($col_e);
					$row_col_e = oci_fetch_row($col_e);  
	$stock .= '<td style="font-size:80%">'.$row_col_e[0].'</td>'; 
}
$stock .= '</tr>';

$stock .= '<tr><td style="font-size:80%">F</td><td style="font-size:80%">Current Physical Stock (Total of all tanks)</td>';
		
$sql_products = oci_parse($conn, "select product_id from calculation where inspection_id = '$inspection_id'");
$result_products = oci_execute($sql_products);

while($rowproducts = oci_fetch_row($sql_products)){ 
	$col_f = oci_parse($conn, "select col_f from calculation where product_id = $rowproducts[0] and inspection_id=$inspection_id");
					$res_col_f = oci_execute($col_f);
					$row_col_f = oci_fetch_row($col_f);
	$stock .= '<td style="font-size:80%">'.$row_col_f[0].'</td>'; 
}
$stock .= '</tr>';

$stock .= '<tr><td style="font-size:80%">F-E</td><td style="font-size:80%">F-E Gain / Loss</td>';
		
$sql_products = oci_parse($conn, "select product_id from calculation where inspection_id = '$inspection_id'");
$result_products = oci_execute($sql_products);

while($rowproducts = oci_fetch_row($sql_products)){ 
	$col_result = oci_parse($conn, "select col_result from calculation where product_id = $rowproducts[0] and inspection_id=$inspection_id");
					$res_col_result = oci_execute($col_result);
					$row_col_result = oci_fetch_row($col_result);
					if($row_col_result[0]>=0){
	$stock .= '<td style="background-color:green; color:white; font-size:80%">'.$row_col_result[0].'</td>'; } else { 
	$stock .= '<td style="background-color:red; color:white; font-size:80%">'.$row_col_result[0].'</td>'; }
}
$stock .= '</tr>';
$stock .= '</table>';

 
if ($hse_questions != 0) {
	          $hse_score = number_format(($rowhserating[0] / $hse_questions) * 100, 2, '.', ',');
            } else {
	           $hse_score = 'N/A';
            }
if ($fc_questions != 0) {
	          $forecourt_score = number_format(($rowfcrating[0]/$fc_questions)*(100), 2, '.', ',');
            } else {
            	$forecourt_score = 'N/A';
            }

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

	$survey = '';   
	$comments = ''; 
	
	$survey .= '  
	<h1></h1><h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5">  
	    <tr><th width="20%" style="background-color:#2296BF; color:white; font-size:13px"><b>Survey Name</b></th>
		<th width="20%" style="background-color:#2296BF; color:white; font-size:13px"><b>Maximum</b></th> 
		<th width="20%" style="background-color:#2296BF; color:white; font-size:13px"><b>Score</b></th>  		
		<th width="20%" style="background-color:#2296BF; color:white; font-size:13px"><b>%</b></th>  		
		<th width="20%" style="background-color:#2296BF; color:white; font-size:13px"><b>Survey Rating</b></th></tr>';
	$survey .= '  
	    <tr><td>HSE Survey</td>
	    <td>'.$hse_questions.'</td>
	    <td>'.$rowhserating[0].'/'.$hse_questions.'</td>
	    <td>'.$hse_score.'%</td>
	    <td>'.$rowhsesurvey[0].'</td>
		</tr>';
	$survey .= ' 
	    <tr><td>Forecourt Survey</td>
	    <td>'.$fc_questions.'</td>
	    <td>'.$rowfcrating[0]. '/'.$fc_questions.'</td>
	    <td>'.$forecourt_score.'%</td>
	    <td>'.$rowfcsurvey[0].'</td>
		</tr></table> ';
	//$count=0;
	$comments .= '  
	<h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5"><tr><th colspan="2" style="background-color:#2296BF; color:white; font-size:13px"><b>Comments</b></th></tr>
	    <tr><th><b>Purpose</b></th><td>'.$row1[0].'</td></tr>
		<tr><th><b>Comment</b></th><td>'.$row1[1].'</td></tr>
		<tr><th><b>Attachment</b></th><td>';
		while($row = oci_fetch_array($query))
		{	
			//$comments .= $obj_pdf->Image($row['IMAGE_NAME'], 18, 10, 'JPG', '', '', true);
			$comments .= '<a href="'.$row['IMAGE_NAME'].'" target=_blank><img src="'.$row['IMAGE_NAME'].'"  width="50" height="50"></a>&nbsp;&nbsp;';
		}
	$comments .= '</td></tr>	
	<tr><th><b>Checked various aspects of wow training</b></th><td>'.$trainingCheck.'</td></tr></table>';
	
	$tagline = '  
	<h1></h1><h4 align="center">SAY NO TO CORRUPTION</h4>';
	
	$title = '  
	<h1></h1><h2 align="center">Inspection Report</h2>';
	/*	
	$header = '<h1></h1><h1></h1><h1></h1>
			<b>Outlet Code: </b>'.$outlet_code.'&nbsp;&nbsp;&nbsp;
			<b>Station Name: </b>'.$station.'&nbsp;&nbsp;&nbsp;
			<b>Date: </b>'.$main_date.' '.$time.'
			<br><br>
			<b>Division: </b>'.$division.'&nbsp;&nbsp;
			<b>Sales Area: </b>'.$sales_area.'&nbsp;&nbsp;
			<b>Station Type: </b>'.$station_type.'&nbsp;&nbsp;
			<b>Outlet Category: </b>'.$outlet_category;*/
	
	$header = '  
	<h1></h1><h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5">  
	    <tr><th><b>Outlet Code: </b>'.$outlet_code.'</th><th><b>Station Name: </b>'.$station.'</th></tr>
		<tr><th><b>Date: </b>'.$main_date.' '.$time.'</th><th><b>Sales Officer: </b>'.$rowfullname[0].'</th></tr>  		
		<tr><th><b>Division: </b>'.$division.'</th><th><b>Sales Area: </b>'.$sales_area.'</th></tr>  		
		<tr><th><b>Station Type: </b>'.$station_type.'</th><th><b>Outlet Category: </b>'.$outlet_category.'</th></tr>';
		
	$imgPath = "logo_pso.jpg";	
	$obj_pdf->Image($imgPath, 5,  4, 33, 25, 'JPG', '', '', true);	
	$obj_pdf->writeHTMLCell($w=0, $h=0, $x='', $y='', $html, $border=0, $ln=1, $fill=0, $reseth=true, $align='', false);
	$obj_pdf->writeHTML($tagline);  
	$obj_pdf->writeHTML($title);  
	$obj_pdf->writeHTML($header);  
	$obj_pdf->writeHTML($survey);  
	$obj_pdf->writeHTML($comments);
	//$obj_pdf->AddPage();
	$obj_pdf->writeHTML($tanksreading); 
	//$obj_pdf->AddPage();	
	$obj_pdf->writeHTML($nozzlesreading);
	//$obj_pdf->AddPage();	
	$obj_pdf->writeHTML($stock);		
	ob_end_clean();
	$obj_pdf->Output('InspectionReport.pdf', 'I');  
  
?>