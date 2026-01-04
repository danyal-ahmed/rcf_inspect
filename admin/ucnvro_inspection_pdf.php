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

$inspection_id=$_SESSION['ucnvro_inspection_id'];
$station=$_SESSION['ucnvro_station'];
$outlet_code=$_SESSION['ucnvro_outlet_code'];
$inspected_by=$_SESSION['ucnvro_inspected_by'];
$date=$_SESSION['ucnvro_date'];
$time=$_SESSION['ucnvro_time'];			

$main_date = date('d-m-Y', strtotime($date));

$query = oci_parse($conn, "select INSPECTION_TYPE_ID from INSPECTION_TYPE where INSPECTION_TYPE_NAME = 'Under Construction'");
$result = oci_execute($query);
$row = oci_fetch_row($query);
$inspection_type_id = $row[0];

$sql1 = oci_parse($conn, "select * from ucnvro_inspections where ucnvro_inspection_id=$inspection_id");
$res1 = oci_execute($sql1);
$row1 = oci_fetch_array($sql1);

$startDate = new DateTime($row1['CW_START_DATE']);
$startDate->modify('+180 days');

//$sql_answer_pool = oci_parse($conn, "select * from answer_pool a, question_pool_subcategory q where a.inspection_id=$inspection_id and a.inspection_type_id=$inspection_type_id and q.question_pool_subcategory_id = a.question_pool_subcategory_id order by q.subcategory_name asc");
$sql_answer_pool = oci_parse($conn, "select * from answer_pool a, question_pool_subcategory q, question_pool_category c where a.inspection_id=$inspection_id and a.inspection_type_id=$inspection_type_id and q.question_pool_subcategory_id = a.question_pool_subcategory_id and q.question_pool_category_id = c.question_pool_category_id order by c.order_id asc, q.order_id asc ");
$res_answer_pool = oci_execute($sql_answer_pool);

$query = oci_parse($conn, "select image_name from inspection_images where inspection_id = $inspection_id and inspection_type=$inspection_type_id");
$result = oci_execute($query);

$station_details = oci_parse($conn, "select location,outlet_category,station_type from stations where outlet_code='$outlet_code' and is_deleted=0");
$res_station_details = oci_execute($station_details);
$row_station_details = oci_fetch_row($station_details);

$division = oci_parse($conn, "select d.name from salesarea_station ss, stations s, sales_areas sa, divisions d 
where s.id=ss.station_id and ss.salesarea_id=sa.id and sa.division_id=d.id and s.outlet_code='$outlet_code'");
$res_division = oci_execute($division);
$row_division = oci_fetch_row($division);


$general_info .= '  
	<table border="1" cellspacing="0" cellpadding="5">
	  <tr style="font-size:13px">	
		<th align="center" colspan="6" style=" text-decoration: underline"><b>GENERAL</b></th>
		<th align="center" colspan="6"><b>STATUS</b></th>
	  </tr>'; 
		
while($row_answer_pool = oci_fetch_array($sql_answer_pool))
{

	$subcategory = oci_parse($conn, "select * from question_pool_subcategory where 
	question_pool_subcategory_id=$row_answer_pool[QUESTION_POOL_SUBCATEGORY_ID] and is_deleted=0 order by order_id asc");
	$res_subcategory = oci_execute($subcategory);
	$row_subcategory = oci_fetch_row($subcategory);


	$dates_string = '';
	if ($row_subcategory[2] == 43) {
		$dates_string = '<font style="font-size:10px">Start Date: '.$row_answer_pool['PSS_START_DATE']."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Finish Date:".$row_answer_pool['PSS_FINISH_DATE']."</font>";
	}



	$general_info .= '<tr style="background-color:#2296BF; color:white; font-size:13px">
		<th colspan="12" align="center"><b>'.$row_subcategory[1].'</b><br>'.$dates_string.'</th>
	</tr>';	

	
	if($row_subcategory[1] == "APPROVALS & NOC'S")
	{
		$sql_answers = oci_parse($conn, "select q.question_name,a.answer_value,q.risk_status,a.fixed_value from general_questions q, answers a 
		where q.general_question_id=a.general_question_id and a.answer_pool_id=$row_answer_pool[ANSWER_POOL_ID] order by q.sequence_order asc");
		$res_answers = oci_execute($sql_answers);	
	}
	else
	{
		$sql_answers = oci_parse($conn, "select q.question_name,a.answer_value,q.risk_status,a.fixed_value from general_questions q, answers a 
		where q.general_question_id=a.general_question_id and a.answer_pool_id=$row_answer_pool[ANSWER_POOL_ID]");
		$res_answers = oci_execute($sql_answers); 
	}
	
	//if($row_subcategory[1] == 'CIVIL WORKS')
	if ($row_subcategory[2] == 43)
	{
		$general_info .= '<tr nobr="true" style="background-color:#2296BF; color:white; font-size:13px">
		<td colspan="8" align="center"><b>Items</b></td>
		<td colspan="2" align="center"><b>Fixed Weightage</b></td>
		<td colspan="2" align="center"><b>Actual Weightage</b></td>
		</tr>';	

		while($row_answers = oci_fetch_row($sql_answers)){
			
			$general_info .= '  
			<tr>
				<td colspan="8">'.$row_answers[0].'</td>
				<td colspan="2">'.$row_answers[3]."%".'</td>
				<td colspan="2">'.$row_answers[1] ."%".'</td>
			</tr>';  
		}	

	}
	else
	{

		while($row_answers = oci_fetch_row($sql_answers)){
			
			$general_info .= '  
			<tr>
				<td colspan="6" >'.$row_answers[0].'</td>
				<td colspan="6" >'.$row_answers[1].'</td>
			</tr>';  
		}	
	}
	$general_info .= '<tr>
						<td colspan="3"><b>Comments</b></td>
						<td colspan="9">'.$row_answer_pool['COMMENTS'].'</td>
					  </tr>';
}   

$general_info .= '</table>';

		
require_once('tcpdf/tcpdf.php');  

class MYPDF extends TCPDF {

    //Page header
    public function Header() {
        // Logo
$imgPath = "logo_pso.jpg";	
$this->Image($imgPath, 20,  3, 20, 20, 'JPG', '', '', true);	
        // $image_file = K_PATH_IMAGES.'logo_example.jpg';
        // $this->Image($image_file, 10, 10, 15, '', 'JPG', '', 'T', false, 300, '', false, false, 0, false, false, false);
        // Set font
        $this->SetFont('helvetica', 'B', 10); 
        // Title
        $htext = '<br><br>
<h2 align="right" style="font-family: Times New Roman, Times, serif;font-size:11px;font-style: italic;"><h4 align="right"></h4><br>Under Construction Inspection Report</h2><br><hr>';
$this->writeHTMLCell(0, 100, '', '', $htext, 0, 0, false,true, "R", true);
    }

    // Page footer
    public function Footer() {
        // Position at 15 mm from bottom
        $this->SetY(-15);
        // Set font
        $this->SetFont('helvetica', 'I', 8);
        // Page number
		$footerText='<table style="border-top:1px solid black;" ><tbody><tr><td width="232px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td><td width="228px"></td><td width="70px" style="text-align:right">&nbsp;Page '.$this->getAliasNumPage().'/'.$this->getAliasNbPages().'</td></tr></tbody></table>';
		//$this->writeHTMLCell(0, 10, $footerText,0, false, 'L', 0,'',0, false, "L", false, 'T' , 'M');
$this->writeHTMLCell(0, 10, '', '', $footerText, 0, 0, false,true, "L", true);
        /*
		$this->Cell(0, 10, 'Page '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'L', 0, '', 0, false, 'T', 'M');
		//$this->Cell(0, 10, 'Creator', 20, false, 'C', 0, '', 0, false, 'T', 'M'); 
		$this->Cell(0, 10, 'Center '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'R', 0, '', 0, false, 'T', 'M');
		$this->Cell(0, 10, 'Pagesss '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'L', 0, '', 0, false, 'T', 'M');*/
		
    }
}


$header = '<table border="none" cellspacing="0" cellpadding="5" style="font-family: Times New Roman, Times, serif;">  
				<tr>
					<th><b>Name of NVRO: </b>'.$station.'</th>
					<th><b>Category: </b>'.$row_station_details[1].'</th>
				</tr>  		
				<tr>
					<th><b>Location: </b>'.$row_station_details[0].'</th>
					<th><b>Division: </b>'.$row_division[0].'</th>
				</tr>
				<tr>
					<th><b>Visit Date: </b>'.$main_date.'</th>
					<th><b>Visit Time: </b>'.$time.'</th>
				</tr>
				
				<tr>
					<th><b>Type: </b>'.$row1['STATION_TYPE'].'</th>
					<th><b>C/W Start Date: </b>'.$row1['CW_START_DATE'].'</th>
				</tr>
				
				
				<tr>
					<th><b>C/W Expected Comp Date: </b>'.$row1['CW_EXPECTED_COMP_DATE'].'</th>
					<th><b>Provisional Completion Date: </b>'.$row1['CW_DEADLINE'].'</th>
				</tr>
				<tr>
					<th><b>Status of Civil Work: </b>'.number_format($row1['OVERALL_CIVIL_WORK'],2).'%'.'</th>
					<th><b>Final Completion Date: </b>'.$row1['OVERALL_COMP_DATE'].'</th>
				</tr>
				<tr>
					<th><b>Status of Site: </b>'.$row1['OVERALL_SITE_STATUS'].'</th>
					<th><b>Planned Completion Date: </b>'.strtoupper($startDate->format('d-M-y')).'</th>
				
				</tr>
			</table>';

		// 	<tr>
		// 	<th><b>Type: </b>'.$row1['STATION_TYPE'].'</th>
		// 	<th><b>AR: </b>'.$row1['AR_NUMBER'].'</th>
		// </tr>
		// <tr>
		// 	<th><b>AR Status: </b>'.$row1['AR_STATUS'].'</th>
		// 	<th><b>C/W Start Date: </b>'.$row1['CW_START_DATE'].'</th>
		// </tr>
$station=str_replace(",","",$station);
$station=str_replace("/","",$station);
$station=str_replace(":","",$station);
$station=str_replace("*","",$station);
$station=str_replace(">","",$station);
$station=str_replace("<","",$station);
$station=str_replace("|","",$station);


// $obj_pdf = new TCPDF('P', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);  
// $obj_pdf->SetCreator(PDF_CREATOR);  
// $obj_pdf->SetTitle($station." (".$main_date.") HSE Inspection");  
// $obj_pdf->SetHeaderData('', '', PDF_HEADER_TITLE, PDF_HEADER_STRING);  
// $obj_pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));  
// $obj_pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));  
// $obj_pdf->SetDefaultMonospacedFont('helvetica');  
// $obj_pdf->SetFooterMargin(PDF_MARGIN_FOOTER);  
// $obj_pdf->SetMargins(PDF_MARGIN_LEFT, '5', PDF_MARGIN_RIGHT);  
// $obj_pdf->setPrintHeader(false);  
// $obj_pdf->setPrintFooter(false);  
// $obj_pdf->SetAutoPageBreak(TRUE, 10);  
// $obj_pdf->SetFont('helvetica', '', 12);  
// $obj_pdf->AddPage();  


$obj_pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);  
$obj_pdf->SetCreator(PDF_CREATOR);  
$obj_pdf->SetTitle($station." (".$main_date.") FIR Inspection");  
$obj_pdf->SetHeaderData('', '', PDF_HEADER_TITLE, PDF_HEADER_STRING);  
$obj_pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));  
$obj_pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));  
$obj_pdf->SetDefaultMonospacedFont('helvetica');  
$obj_pdf->SetFooterMargin(PDF_MARGIN_FOOTER);  
$obj_pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP-15, PDF_MARGIN_RIGHT);
$obj_pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
$obj_pdf->SetMargins(PDF_MARGIN_LEFT, '30', PDF_MARGIN_RIGHT);  
$obj_pdf->setPrintHeader(true);  
$obj_pdf->setPrintFooter(true);   
$obj_pdf->SetFont('helvetica', '', 11);  
$obj_pdf->AddPage();  



$tagline = '  
<h4 align="center">SAY NO TO CORRUPTION</h4>';

$title .= '  
<h2 align="right">HSE Inspection Checklist<br>for Retail Outlets</h2>';

// $header2 = '  
// 	<h1></h1><table border="1" cellspacing="0" cellpadding="5">  
// 	<tr><th><b>Outlet Code: </b>'.$outlet_code.'</th><th><b>Station Name: </b>'.$station.'</th></tr>  		
// 	<tr><th><b>Date: </b>'.$main_date.'</th><th><b>Time: </b>'.$time.'</th></tr>';
	
	// $header = '<table border="none" cellspacing="0" cellpadding="5" style="font-family: Times New Roman, Times, serif;">  
	// <tr><th><b>Name of Outlet: </b>'.$station.'</th><th><b>Outlet Category: </b>'.$row_station_details[1].'</th></tr>  		
	// <tr><th><b>Location: </b>'.$row_station_details[0].'</th><th><b>Category(Service By Sales): </b>A / B / C</th></tr>
	// <tr><th><b>Outlet Type: </b>'.$row_station_details[2].'</th><th><b>Date: </b>'.$main_date.'</th></tr>
	// </table>';
	
// $para .= '  
// <p style="color:#C12200">The Risk Status is divided into "Critical", " Major", " Minor".
// <br><br>All Minor observations/findings in a inspection must be resolved before the next inspection date.	
// <br><br>All Critical & Major observations must be resolved immediately and a follow-up inspection must be carried out be regional HSE team to verify that.	
// <br><br>Any finding or observations not closed by the following inspection must be backed up by the sound justification and proper documentation.</p>';	

$conclusion = '
	<table border="0" cellspacing="0" cellpadding="5" style="font-family: Times New Roman, Times, serif;">
		<tr style="font-size:12px" nobr="true">
			<th style="width:100%; min-height:15%;"><b>Submission of HSE Inspection Checklist for Retail Outlets:</b> '.$row1['SUBMISSION_DOC'].'</th>
		</tr>
		<tr><td></td></tr>
	</table>';


$conclusion .= '<h3>REMARKS <span style="font-size:10px" >(use reverse for additional remarks if necessary)</span> </h3><br>
<table border="1" cellspacing="0" cellpadding="5" style="font-family: Times New Roman, Times, serif;">
	<tr style="font-size:12px" nobr="true">	
		<td style="width:100%; min-height:15%;">'. $row1['REMARKS'] .'<br><br></td>
	</tr>
</table>';



$conclusionArea1 = '<h1></h1><table cellspacing="0" cellpadding="5">
	<tr nobr="true" >
		<th align="center" width="15%;" style="height:40px; border: 1px solid black;">   
			Inspected By
		</th>
		<td width="25%" style="height:60px; border: 1px solid black;">
		'. $inspected_by .'
		</td>
		<th width="20%">
		
		</th>
		<th align="center" width="15%;" style="height:40px; border: 1px solid black;" >   
			BM
		</th>
		<td width="25%" style="height:40px; border: 1px solid black;">

		</td>
	</tr>

</table>

<p>
Note: This report is digitally signed
</p>

';

// $line2 = '<hr>';	
// $line3 = '<hr>';	
// $line4 = '<hr>';	

// $footer = '  
// 	<h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5">  
// 	<tr><th style="text-decoration:underline"><b>HSE Auditor</b></th><th style="text-decoration:underline"><b>Divisional Engineer</b></th></tr>  		
// 	<tr><th><b>Signature: </b></th><th><b>Signature: </b></th></tr>
// 	<tr><th><b>Name: </b></th><th><b>Name: </b></th></tr>
// 	<tr><th><b>Designation: </b></th><th><b>Designation: </b></th></tr>
// 	';

// $seal .= '<h1></h1><h3 align="right">Seal of Retail Outlet</h3>';	
// //$seal .= '<div style="border:1px solid black; line-height:50px; width:50px !important;"></div>';	
// $seal .= '<img src="border.png"></img>';	
	
$comments .= '  
<h1></h1><table border="1" cellspacing="0" cellpadding="5"><tr><th colspan="2" style="background-color:#2296BF; color:white; font-size:13px"><b>Attachment</b></th></tr>
	<tr><th><b>Comment</b></th><td>'.$row1['REMARKS'].'</td></tr>
	<tr><th><b>Attachment</b></th><td>';
	while($row = oci_fetch_array($query))
	{	
		$src =  '../../mqtu_files/images/inspection_images/'.$row[0];
		$comments .= '<a href="'.$src.'" target=_blank><img src="'.$src.'"  width="50" height="50"></a>&nbsp;';
	}
$comments .= '</td></tr></table>';
			
//$imgPath = "logo_pso.jpg";	
//$obj_pdf->Image($imgPath, 20,  3, 20, 20, 'JPG', '', '', true);	
//$obj_pdf->writeHTMLCell($w=0, $h=0, $x='', $y='', $html, $border=0, $ln=1, $fill=0, $reseth=true, $align='', false);
//$obj_pdf->writeHTML($tagline);  
//$obj_pdf->writeHTML($title);  
$obj_pdf->writeHTML($header);
$obj_pdf->writeHTML($general_info); 
$obj_pdf->writeHTML($para); 
$obj_pdf->writeHTML($conclusion); 
$obj_pdf->writeHTML($conclusionArea1);
// $obj_pdf->writeHTML($line2); 
// $obj_pdf->writeHTML($line3); 
// $obj_pdf->writeHTML($line4); 
$obj_pdf->writeHTML($footer); 
//$obj_pdf->setPrintFooter(true);
$obj_pdf->writeHTML($seal);
//$obj_pdf->SetLineStyle(array('width' => 0.5, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0)));
//$obj_pdf->RoundedRect(5, 255, 40, 30, 3.50, '1111');
//$obj_pdf->SetXY(139, 115);
//$obj_pdf->Cell(60, 20, '', 1, 2, 'C', 0, '', 0);

//$obj_pdf->AddPage();			
ob_end_clean();
$obj_pdf->Output('UCNVRO InspectionReport.pdf', 'I');
