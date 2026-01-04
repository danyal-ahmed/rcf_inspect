<?php
session_start();

$db = "//172.16.28.29:1521/ORA11G";

if ($conn = oci_connect('Inspection', 'DBadmin54321', $db)) {
	//echo "Successfully connected to Oracle<br>";
} else {
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

require_once(dirname(__FILE__) . '/includes/datatables_include.php');

$inspection_id = $_GET['inspection_id'];
$station = $_GET['station'];
$outlet_code = $_GET['outlet_code'];
$inspected_by = $_GET['inspected_by'];
$date = $_GET['date'];
$time = $_GET['time'];

$main_date = date('d-m-Y', strtotime($date));

$query = oci_parse($conn, "select INSPECTION_TYPE_ID from INSPECTION_TYPE where INSPECTION_TYPE_NAME = 'FIR'");
$result = oci_execute($query);
$row = oci_fetch_row($query);
$inspection_type_id = $row[0];

$sql1 = oci_parse($conn, "select * from fir_inspections where fir_inspection_id=$inspection_id");
$res1 = oci_execute($sql1);
$row1 = oci_fetch_array($sql1);

$query = oci_parse($conn, "select image_name from inspection_images where inspection_id = $inspection_id and inspection_type=$inspection_type_id");
$result = oci_execute($query);

$sql_answer_pool = oci_parse($conn, "select * from answer_pool where inspection_id=$inspection_id and inspection_type_id=$inspection_type_id");
$res_answer_pool = oci_execute($sql_answer_pool);

$station_details = oci_parse($conn, "select location,outlet_category,station_type from stations where outlet_code='$outlet_code' and is_deleted=0");
$res_station_details = oci_execute($station_details);
$row_station_details = oci_fetch_row($station_details);


$general_info .= '  
	<table border="1" cellspacing="0" cellpadding="5" style="border:1px solid black; font-family: Times New Roman, Times, serif;" >
	  <tr style="font-size:12px;vertical-align:middle;">	
		<th align="center" style="width:50%;"><b>CHECKLIST ITEMS</b></th>
		<th style="width:15%"><b>Y/N/NA</b></th>
		<th style="width:15%"><b>REMARKS</b></th>
		<th style="width:20%"><b>PSO RESPONSIBILITY/DEALER RESPONSIBILITY</b></th>
	  </tr>';

while ($row_answer_pool = oci_fetch_array($sql_answer_pool)) {
	$subcategory = oci_parse($conn, "select * from question_pool_subcategory where 
	question_pool_subcategory_id=$row_answer_pool[QUESTION_POOL_SUBCATEGORY_ID] and is_deleted=0");
	$res_subcategory = oci_execute($subcategory);
	$row_subcategory = oci_fetch_row($subcategory);


	$subcategory_check = oci_parse($conn, "select count(*) from general_questions q, answers a where a.general_question_id=q.general_question_id and a.answer_pool_id = $row_answer_pool[ANSWER_POOL_ID] and q.question_pool_subcategory_id=$row_subcategory[0]");
	$res_subcategory_check = oci_execute($subcategory_check);
	$row_subcategory_check = oci_fetch_row($subcategory_check);

	if ($row_subcategory_check[0] > 0) {

		$general_info .= '<tr style="background-color:#2296BF; color:white; font-size:11px">
		<th colspan="4" align="center"><b>' . $row_subcategory[1] . '</b></th><th></th><th></th><th></th>
	</tr>';
		$i = 1;
		$countrow = 1;
		$sql_answers = oci_parse($conn, "select q.question_name,a.answer_value,q.risk_status,a.pso_dealer_responsibility from general_questions q, answers a 
	where q.general_question_id=a.general_question_id and a.answer_pool_id=$row_answer_pool[ANSWER_POOL_ID]");
		$res_answers = oci_execute($sql_answers);


		while ($row_answers = oci_fetch_row($sql_answers)) {
			if ($i == 1) {
				$i = 0;
				$general_info .= '  
			<tr>
				<td>' . $row_answers[0] . '</td>
				<td>' . $row_answers[1] . '</td>
				<td style="border-color:white;">' . $row_answer_pool['COMMENTS'] . '</td>
				<td>' . $row_answers[3] . '</td>
			</tr>';
			} else {
				$general_info .= '  
			<tr>
				<td>' . $row_answers[0] . '</td>
				<td>' . $row_answers[1] . '</td>
				<td style="border-color:white;"></td>
				<td>' . $row_answers[3] . '</td>
			</tr>';
			}
		}

		//$general_info .= '<tr><th><b>Comments: </b>'.$row_answer_pool['COMMENTS'].'</th></tr>';
		$general_info .= '<tr><th colspan="4"><b>Comments: </b> </th></tr>';
	}
}

$general_info .= '</table><br><br>';


$sql_nozzles2 = oci_parse($conn, "select n.name from nozzles n inner join fir_du_readings fdr on n.id=fdr.nozzle_id where fdr.inspection_id=$inspection_id");
$res_nozzles2 = oci_execute($sql_nozzles2);

$nozzle_count = 0;

while ($row_nozzles2 = oci_fetch_row($sql_nozzles2)) {
	$nozzle_count++;
}

$sql_nozzles = oci_parse($conn, "select n.name,t.name from nozzles n inner join fir_du_readings fdr on n.id=fdr.nozzle_id join tanks t on t.id = n.tank_id where fdr.inspection_id=$inspection_id order by t.name asc, n.name asc");
$res_nozzles = oci_execute($sql_nozzles);

$sql_nozzles1 = oci_parse($conn, "select fdr.reading from nozzles n inner join fir_du_readings fdr on n.id=fdr.nozzle_id join tanks t on t.id = n.tank_id where fdr.inspection_id=$inspection_id order by t.name asc, n.name asc");
$res_nozzles1 = oci_execute($sql_nozzles1);


if ($nozzle_count > 0) {

	$general_info .= '<br>
	<table border="1" cellspacing="0" cellpadding="5" style="font-family: Times New Roman, Times, serif; width:100%: margin-left:-10px" >
	
	<tr style="background-color:#2296BF; color:white; font-size:12px; width:100%;">	
		<th align="center" style="width:100%" colspan="' . $nozzle_count . '" ><b>Meter Reading of D/U Units</b></th>
  	</tr>';

	$general_info .= '<tr>';


	$rowcount2 = 1;

	while ($row_nozzles = oci_fetch_row($sql_nozzles)) {

		$general_info .= '<td align="center" style="font-size:12px"><b>' . $row_nozzles[1] . ' - ' . $row_nozzles[0] . '</b></td>';

		$rowcount2++;
	}

	$general_info .= '</tr>';
	$general_info .= '<tr>';

	$rowcount3 = 1;

	while ($row_nozzles1 = oci_fetch_row($sql_nozzles1)) {

		$general_info .= '<td align="center" style="font-size:12px">' . $row_nozzles1[0] . '</td>';

		$rowcount3++;
	}

	$general_info .= '</tr>';


	$general_info .= '</table>';
}

require_once('tcpdf/tcpdf.php');

class MYPDF extends TCPDF
{

	//Page header
	public function Header()
	{
		// Logo
		$imgPath = "logo_pso.jpg";
		$this->Image($imgPath, 20,  3, 20, 20, 'JPG', '', '', true);
		// $image_file = K_PATH_IMAGES.'logo_example.jpg';
		// $this->Image($image_file, 10, 10, 15, '', 'JPG', '', 'T', false, 300, '', false, false, 0, false, false, false);
		// Set font
		$this->SetFont('helvetica', 'B', 10);
		// Title
		$htext = '<br><br>
<h2 align="right" style="font-family: Times New Roman, Times, serif;font-size:11px;font-style: italic;"><h4 align="right">OPS 13-A</h4><br>Facilities Inspection Report</h2><br><hr>';
		$this->writeHTMLCell(0, 100, '', '', $htext, 0, 0, false, true, "R", true);
	}

	// Page footer
	public function Footer()
	{
		// Position at 15 mm from bottom
		$this->SetY(-15);
		// Set font
		$this->SetFont('helvetica', 'I', 8);
		// Page number
		$footerText = '<table style="border-top:1px solid black;" ><tbody><tr><td width="232px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td><td width="228px"></td><td width="70px" style="text-align:right">&nbsp;Page ' . $this->getAliasNumPage() . '/' . $this->getAliasNbPages() . '</td></tr></tbody></table>';
		//$this->writeHTMLCell(0, 10, $footerText,0, false, 'L', 0,'',0, false, "L", false, 'T' , 'M');
		$this->writeHTMLCell(0, 10, '', '', $footerText, 0, 0, false, true, "L", true);
		/*
		$this->Cell(0, 10, 'Page '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'L', 0, '', 0, false, 'T', 'M');
		//$this->Cell(0, 10, 'Creator', 20, false, 'C', 0, '', 0, false, 'T', 'M'); 
		$this->Cell(0, 10, 'Center '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'R', 0, '', 0, false, 'T', 'M');
		$this->Cell(0, 10, 'Pagesss '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'L', 0, '', 0, false, 'T', 'M');*/
	}
}


$header = '<table border="none" cellspacing="0" cellpadding="5" style="font-family: Times New Roman, Times, serif;">  
<tr><th><b>Name of Outlet: </b>' . $station . '</th><th><b>Outlet Category: </b>' . $row_station_details[1] . '</th></tr>  		
<tr><th><b>Location: </b>' . $row_station_details[0] . '</th><th><b>Category(Service By Sales): </b>A / B / C</th></tr>
<tr><th><b>Outlet Type: </b>' . $row_station_details[2] . '</th><th><b>Date: </b>' . $main_date . '</th></tr>
</table>';


$station = str_replace(",", "", $station);
$station = str_replace("/", "", $station);
$station = str_replace(":", "", $station);
$station = str_replace("*", "", $station);
$station = str_replace(">", "", $station);
$station = str_replace("<", "", $station);
$station = str_replace("|", "", $station);


// $obj_pdf = new TCPDF('P', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);  
// $obj_pdf->SetCreator(PDF_CREATOR);  
// $obj_pdf->SetTitle($station." (".$main_date.") FIR Inspection");  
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
$obj_pdf->SetTitle($station . " (" . $main_date . ") FIR Inspection");
$obj_pdf->SetHeaderData('', '', PDF_HEADER_TITLE, PDF_HEADER_STRING);
$obj_pdf->setHeaderFont(array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
$obj_pdf->setFooterFont(array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));
$obj_pdf->SetDefaultMonospacedFont('helvetica');
$obj_pdf->SetFooterMargin(PDF_MARGIN_FOOTER);
$obj_pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP - 15, PDF_MARGIN_RIGHT);
$obj_pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
$obj_pdf->SetMargins(PDF_MARGIN_LEFT, '30', PDF_MARGIN_RIGHT);
$obj_pdf->setPrintHeader(true);
$obj_pdf->setPrintFooter(true);
$obj_pdf->SetFont('helvetica', '', 11);
$obj_pdf->AddPage();



$tagline = '  
<h4 align="center">SAY NO TO CORRUPTION</h4>';

$title .= '<br><h4 align="right">OPS 13-A</h4>  
<h2 align="right" style="font-family: Times New Roman, Times, serif;font-size:11px;font-style: italic;">Facilities Inspection Report</h2><br><hr>';

// $header2 = '  
// 	<h1></h1><table border="1" cellspacing="0" cellpadding="5">  
// 	<tr><th><b>Outlet Code: </b>'.$outlet_code.'</th><th><b>Station Name: </b>'.$station.'</th></tr>  		
// 	<tr><th><b>Date: </b>'.$main_date.'</th><th><b>Time: </b>'.$time.'</th></tr>'; 

// $header = '
// 	<h1></h1><h1></h1><div align="right"><table style="width: auto;
//     margin-right: 0px;
//     margin-left: auto;"><tr><th width="300px;"></th><th width="80px" style="border: 1px solid black;">No.</th><td width="80px" style="border: 1px soid black;"></td></tr><tr><th width="300px;"></th><th width="80px" style="border: 1px solid black;">Date:</th><td width="80px" style="border: 1px solid black;">'.$main_date.'</td></tr></table></div><table cellpadding="5"><tr><th><b>Name of outlet:</b> '.$station.'</th></tr>  </table><table border="1" cellspacing="0" cellpadding="5">
// 	<tr><th><b>Location: </b>'.$row_station_details[0].'</th><th><b>Category: </b>'.$row_station_details[1].'</th></tr>
// 	<tr><th></th><th><b>Category(Service By Sales): </b>A / B / C</th></tr> 
// 	<tr><th></th><th><b>NVRO</b></th></tr> 
// 	';



$para = '';
/*	
$para .= '  
<p style="color:#C12200">The Risk Status is divided into "Critical", " Major", " Minor".
<br><br>All Minor observations/findings in a inspection must be resolved before the next inspection date.	
<br><br>All Critical & Major observations must be resolved immediately and a follow-up inspection must be carried out be regional FIR team to verify that.	
<br><br>Any finding or observations not closed by the following inspection must be backed up by the sound justification and proper documentation.</p>';	
*/
// $conclusion='<table><tr><th width="30%"><b>General Remarks</b></th><td width="70%">(use reverse for additional remarks if necessary)</td></tr><tr><td colspan="2"></td></tr><tr><td colspan="2">'.$row1['REMARKS'].'</td></tr></table>
// <h1></h1><table><tr><th width="20%;" style="border: 1px solid black;">   Inspected By:</th><th width="30%" style="border: 1px solid black;">   '.$inspected_by.'</th><td width="20%" ></td><td style="border: 1px solid black;" width="30%" >   Dealer SIG</td></tr><tr><th width="20%;" style="border: 1px solid black;">   Name with Sig.</th><th width="30%" style="border: 1px solid black;"></th><td width="20%"></td><td width="30%" height="50px" style="border: 1px solid black;"></td></tr>
// <tr><td colspan="2"><p style="font-size:70%;">ORIGINAL (WHITE): DM</p></td><td></td><td><p style="font-size:70%;">DUPLICATE (GREEN): ATTACHMENT,</p></td></tr>
// <tr><td colspan="2"><p style="font-size:70%;">TRIPLICATE (BLUE): Action File, Inspection Personnel</p></td><td></td><td><p style="font-size:70%;">T.E STATEMENT</p></td></tr>
// <tr><td colspan="2"><p style="font-size:70%;">Revised 17-01-09 PL</p></td><td></td><td><p style="font-size:70%;">QUADRUPLICATE (PINK): AT RETAIL OUTLET</p></td></tr>
// </table>';

$conclusion = '<h3>GENERAL REMARKS <span style="font-size:10px" >(use reverse for additional remarks if necessary)</span> </h3><br>
<table border="1" cellspacing="0" cellpadding="5" style="font-family: Times New Roman, Times, serif;">
	<tr style="font-size:12px" nobr="true">	
		<td style="width:100%; min-height:15%;">' . $row1['REMARKS'] . '<br><br></td>
	</tr>
</table>';

// $conclusionArea1 = '<h1></h1><table><tr><th width="20%;" style="border: 1px solid black;">   Inspected By:</th><th width="30%" style="border: 1px solid black;">   '.$inspected_by.'</th><td width="20%" ></td><td style="border: 1px solid black;" width="30%" >   Dealer SIG</td></tr><tr><th width="20%;" style="border: 1px solid black;">   Name with Sig.</th><th width="30%" style="border: 1px solid black;"></th><td width="20%"></td><td width="30%" height="50px" style="border: 1px solid black;"></td></tr>
// <tr><td colspan="2"><p style="font-size:70%;">ORIGINAL (WHITE): DM</p></td><td></td><td><p style="font-size:70%;">DUPLICATE (GREEN): ATTACHMENT,</p></td></tr>
// <tr><td colspan="2"><p style="font-size:70%;">TRIPLICATE (BLUE): Action File, Inspection Personnel</p></td><td></td><td><p style="font-size:70%;">T.E STATEMENT</p></td></tr>
// <tr><td colspan="2"><p style="font-size:70%;">Revised 17-01-09 PL</p></td><td></td><td><p style="font-size:70%;">QUADRUPLICATE (PINK): AT RETAIL OUTLET</p></td></tr>
// </table>';

$conclusionArea1 = '<h1></h1><table cellspacing="0" cellpadding="3">
	<tr nobr="true">
		<th align="center" width="40%;" style="border: 1px solid black;">   
			Divisional Engineer Name
		</th>
		<td width="20%">
		</td>
		<th align="center" width="40%;" style="border: 1px solid black;" >   
			Dealer SIG
		</th>
	</tr>
	<tr nobr="true">
		<td align="center" width="40%" height="50px" style="border: 1px solid black;padding-top:10px;">
		' . $inspected_by . '
		</td>
		<td width="20%">
		</td>
		<td width="40%" height="50px" style="border: 1px solid black;">
		</td>
	</tr>
	<tr nobr="true">
		<th align="center" width="40%;" style="border: 1px solid black;">   
			Sign/Stamp
		</th>
		<td width="20%">
		</td>
		<th align="center" width="40%;" style="border: 1px solid black;" >   
			Outlet Sign/Stamp
		</th>
	</tr>
	<tr nobr="true">
		<td width="40%" height="50px" style="border: 1px solid black;">
		</td>
		<td width="20%">
		</td>
		<td width="40%" height="50px" style="border: 1px solid black;">
		</td>
	</tr>

</table>';

//$line2 = '<hr>';	
//$line3 = '<hr>';	
//$line4 = '<hr>';	
$footer = '';

/*
$footer = '  
	<h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5">  
	<tr><th style="text-decoration:underline"><b>FIR Auditor</b></th><th style="text-decoration:underline"><b>Divisional Engineer</b></th></tr>  		
	<tr><th><b>Signature: </b></th><th><b>Signature: </b></th></tr>
	<tr><th><b>Name: </b></th><th><b>Name: </b></th></tr>
	<tr><th><b>Designation: </b></th><th><b>Designation: </b></th></tr>
	';
	*/
$seal = '';
//$seal .= '<h1></h1><h3 align="right">Seal of Retail Outlet</h3>';	
//$seal .= '<div style="border:1px solid black; line-height:50px; width:50px !important;"></div>';	
//$seal .= '<img src="border.png"></img>';	

$comments .= '  
<h1></h1><table border="1" cellspacing="0" cellpadding="5"><tr><th colspan="2" style="background-color:#2296BF; color:white; font-size:13px"><b>Attachment</b></th></tr>
	<tr><th><b>Comment</b></th><td>' . $row1['REMARKS'] . '</td></tr>
	<tr><th><b>Attachment</b></th><td>';
while ($row = oci_fetch_array($query)) {
	$src =  '../../mqtu_files/images/inspection_images/' . $row[0];
	$comments .= '<a href="' . $src . '" target=_blank><img src="' . $src . '"  width="50" height="50"></a>&nbsp;';
}
$comments .= '</td></tr></table>';

// $imgPath = "logo_pso.jpg";	
// $obj_pdf->Image($imgPath, 5,  4, 33, 25, 'JPG', '', '', true);	
// $obj_pdf->writeHTMLCell($w=0, $h=0, $x='', $y='', $html, $border=0, $ln=1, $fill=0, $reseth=true, $align='', false);
// //$obj_pdf->writeHTML($tagline);  
// $obj_pdf->writeHTML($title);  
// $obj_pdf->writeHTML($header);
// $obj_pdf->writeHTML($general_info); 
// $obj_pdf->writeHTML($para); 
// $obj_pdf->writeHTML($conclusion); 
// $obj_pdf->writeHTML($line2); 
// $obj_pdf->writeHTML($line3); 
// $obj_pdf->writeHTML($line4); 
// $obj_pdf->writeHTML($footer); 
// $obj_pdf->writeHTML($seal);
// //$obj_pdf->AddPage();			
// ob_end_clean();
// $obj_pdf->Output('FIRInspectionReport.pdf', 'I');  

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
$obj_pdf->Output($station . " (" . $main_date . ") RO HSE Checklist.pdf", 'I');
