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
	
$sql_comments = oci_parse($conn, "select purpose,comments,hse_data,forecourt_data from general_inspections where id=$id");
$res_comments = oci_execute($sql_comments);
$row_comments = oci_fetch_row($sql_comments);

$query = oci_parse($conn, "select image_name from images1 where inspection_id = $id and inspection_type=1");
$result = oci_execute($query);


$hse_questions = '13';
$fc_questions = '14';

$sqlhsefc = oci_parse($conn, "select hse_data, hse_rating, forecourt_data, forecourt_rating from general_inspections where id = $id");
$resulthsefc = oci_execute($sqlhsefc);
$rowhsefc = oci_fetch_row($sqlhsefc);
$hsedata_id = $rowhsefc[0];
$hse_rating = $rowhsefc[1];
$fcdata_id = $rowhsefc[2];
$fc_rating = $rowhsefc[3];

$sqlhsesurvey = oci_parse($conn, "select survey_result from hsedata where hsedata_id=$hsedata_id");
$reshsesurvey = oci_execute($sqlhsesurvey);
$rowhsesurvey = oci_fetch_row($sqlhsesurvey);

$sqlfcsurvey = oci_parse($conn, "select survey_result from forecourtdata where forecourtdata_id=$fcdata_id");
$resfcsurvey = oci_execute($sqlfcsurvey);
$rowfcsurvey = oci_fetch_row($sqlfcsurvey);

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


////////////////// HSE TABLE /////////////////


$sql1 = oci_parse($conn, "select hse1 from hsedata where hsedata_id=$row_comments[2]");
$res1 = oci_execute($sql1);
$row1 = oci_fetch_row($sql1);

$sql2 = oci_parse($conn, "select hse2 from hsedata where hsedata_id=$row_comments[2]");
$res2 = oci_execute($sql2);
$row2 = oci_fetch_row($sql2);

$sql3 = oci_parse($conn, "select hse3 from hsedata where hsedata_id=$row_comments[2]");
$res3 = oci_execute($sql3);
$row3 = oci_fetch_row($sql3);

$sql4 = oci_parse($conn, "select hse4 from hsedata where hsedata_id=$row_comments[2]");
$res4 = oci_execute($sql4);
$row4 = oci_fetch_row($sql4);

$sql5 = oci_parse($conn, "select hse5 from hsedata where hsedata_id=$row_comments[2]");
$res5 = oci_execute($sql5);
$row5 = oci_fetch_row($sql5);

$sql6 = oci_parse($conn, "select hse6 from hsedata where hsedata_id=$row_comments[2]");
$res6 = oci_execute($sql6);
$row6 = oci_fetch_row($sql6);

$sql7 = oci_parse($conn, "select hse7 from hsedata where hsedata_id=$row_comments[2]");
$res7 = oci_execute($sql7);
$row7 = oci_fetch_row($sql7);

$sql8 = oci_parse($conn, "select hse8 from hsedata where hsedata_id=$row_comments[2]");
$res8 = oci_execute($sql8);
$row8 = oci_fetch_row($sql8);

$sql9 = oci_parse($conn, "select hse9 from hsedata where hsedata_id=$row_comments[2]");
$res9 = oci_execute($sql9);
$row9 = oci_fetch_row($sql9);

$sql10 = oci_parse($conn, "select hse10 from hsedata where hsedata_id=$row_comments[2]");
$res10 = oci_execute($sql10);
$row10 = oci_fetch_row($sql10);

$sql11 = oci_parse($conn, "select hse11 from hsedata where hsedata_id=$row_comments[2]");
$res11 = oci_execute($sql11);
$row11 = oci_fetch_row($sql11);

$sql12 = oci_parse($conn, "select hse12 from hsedata where hsedata_id=$row_comments[2]");
$res12 = oci_execute($sql12);
$row12 = oci_fetch_row($sql12);

$sql13 = oci_parse($conn, "select hse13 from hsedata where hsedata_id=$row_comments[2]");
$res13 = oci_execute($sql13);
$row13 = oci_fetch_row($sql13);

$sqlcomment = oci_parse($conn, "select hse_comment from hsedata where hsedata_id=$row_comments[2]");
$rescomment = oci_execute($sqlcomment);
$rowcomment = oci_fetch_row($sqlcomment);


if($row1[0]=='1'){ $result1='Yes';} else if($row1[0]=='0'){ $result1='No'; } else if($row1[0]=='2') { $result1='NA'; }

if($row2[0]=='1'){ $result2='Yes';} else if($row2[0]=='0'){ $result2='No'; } else if($row2[0]=='2') { $result2='NA'; }

if($row3[0]=='1'){ $result3='Yes';} else if($row3[0]=='0'){ $result3='No'; } else if($row3[0]=='2') { $result3='NA'; }

if($row4[0]=='1'){ $result4='Yes';} else if($row4[0]=='0'){ $result4='No'; } else if($row4[0]=='2') { $result4='NA'; }

if($row5[0]=='1'){ $result5='Yes';} else if($row5[0]=='0'){ $result5='No'; } else if($row5[0]=='2') { $result5='NA'; }

if($row6[0]=='1'){ $result6='Yes';} else if($row6[0]=='0'){ $result6='No'; } else if($row6[0]=='2') { $result6='NA'; }

if($row7[0]=='1'){ $result7='Yes';} else if($row7[0]=='0'){ $result7='No'; } else if($row7[0]=='2') { $result7='NA'; }

if($row8[0]=='1'){ $result8='Yes';} else if($row8[0]=='0'){ $result8='No'; } else if($row8[0]=='2') { $result8='NA'; }

if($row9[0]=='1'){ $result9='Yes';} else if($row9[0]=='0'){ $result9='No'; } else if($row9[0]=='2') { $result9='NA'; }

if($row10[0]=='1'){ $result10='Yes';} else if($row10[0]=='0'){ $result10='No'; } else if($row10[0]=='2') { $result10='NA'; }

if($row11[0]=='1'){ $result11='Yes';} else if($row11[0]=='0'){ $result11='No'; } else if($row11[0]=='2') { $result11='NA'; }

if($row12[0]=='1'){ $result12='Yes';} else if($row12[0]=='0'){ $result12='No'; } else if($row12[0]=='2') { $result12='NA'; }

if($row13[0]=='1'){ $result13='Yes';} else if($row13[0]=='0'){ $result13='No'; } else if($row13[0]=='2') { $result13='NA'; }


 
	$hse_score = number_format(($hse_rating/$hse_questions)*(100), 2, '.', ',');
	$forecourt_score = number_format(($fc_rating/$fc_questions)*(100), 2, '.', ',');

	require_once('tcpdf/tcpdf.php');  
	$obj_pdf = new TCPDF('P', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);  
	$obj_pdf->SetCreator(PDF_CREATOR);  
	$obj_pdf->SetTitle("General Inspection Report");  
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

	$hse = '';   
	$comments = ''; 
	$fc = '';
	$survey = '';  
	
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
	    <td>'.$hse_rating.'/'.$hse_questions.'</td>
	    <td>'.$hse_score.'%</td>
	    <td>'.$rowhsesurvey[0].'</td>
		</tr>';
	$survey .= ' 
	    <tr><td>Forecourt Survey</td>
	    <td>'.$fc_questions.'</td>
	    <td>'.$fc_rating. '/'.$fc_questions.'</td>
	    <td>'.$forecourt_score.'%</td>
	    <td>'.$rowfcsurvey[0].'</td>
		</tr></table> ';	
	
	$hse .= '  
	<h1></h1><h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5">  
	    <tr><th style="background-color:#2296BF; color:white; font-size:13px"><b>HSE Survey</b></th>
		<th style="background-color:#2296BF; color:white; font-size:13px"><b>Result</b></th></tr>';
	$hse .= '  
	    <tr><td>3kg CO2. fire extinguisher with valid expiry is available for electrical room/ Diesel Generator Set</td>
	    <td>'.$result1.'</td>
		</tr>
		<tr><td>50kg DCP trolley with valid expiry is properly placed in tank area</td>
	    <td>'.$result2.'</td>
		</tr>
		<tr><td>6kg DCP fire extinguisher with valid expiry is available and properly pressurized</td>
	    <td>'.$result3.'</td>
		</tr>
		<tr><td>Earthing is properly done to all necessary equipments</td>
	    <td>'.$result4.'</td>
		</tr>
		<tr><td>All wiring is properly covered and there are no loose or open wires</td>
	    <td>'.$result5.'</td>
		</tr>
		<tr><td>Gas leakage detection system at CNG section is available and working</td>
	    <td>'.$result6.'</td>
		</tr>
		<tr><td>The following signs are clearly visible and properly placed at island or canopy columns, No smoking, Swith- Off Engine, Switch- Off Mobile</td>
	    <td>'.$result7.'</td>
		</tr>
		<tr><td>Compressors duly covered with protective guards</td>
	    <td>'.$result8.'</td>
		</tr>
		<tr><td>Bonding cable is properly intact and working</td>
	    <td>'.$result9.'</td>
		</tr>
		<tr><td>Sufficient sand buckets are available filled with clean and dry sand</td>
	    <td>'.$result10.'</td>
		</tr>
		<tr><td>Toilets are clean and properly maintained</td>
	    <td>'.$result11.'</td>
		</tr>
		<tr><td>The Shop Stop sell any explosive items like lighters, match box</td>
	    <td>'.$result12.'</td>
		</tr>
		<tr><td>The CNG compressor room is free of any hazardous or unnecessary materials</td>
	    <td>'.$result13.'</td>
		</tr>
		<tr><td></td>
	    <td></td>
		</tr>
		<tr><td>HSE Comment</td>
	    <td>'.$rowcomment[0].'</td>
		</tr>
		</table> ';
		
	
////////////////////// FORECOURT TABLE //////////////////////

		  
$sql1 = oci_parse($conn, "select fc1 from forecourtdata where forecourtdata_id=$row_comments[3]");
				$res1 = oci_execute($sql1);
				$row1 = oci_fetch_row($sql1);

				$sql2 = oci_parse($conn, "select fc2 from forecourtdata where forecourtdata_id=$row_comments[3]");
				$res2 = oci_execute($sql2);
				$row2 = oci_fetch_row($sql2);

				$sql3 = oci_parse($conn, "select fc3 from forecourtdata where forecourtdata_id=$row_comments[3]");
				$res3 = oci_execute($sql3);
				$row3 = oci_fetch_row($sql3);

				$sql4 = oci_parse($conn, "select fc4 from forecourtdata where forecourtdata_id=$row_comments[3]");
				$res4 = oci_execute($sql4);
				$row4 = oci_fetch_row($sql4);

				$sql5 = oci_parse($conn, "select fc5 from forecourtdata where forecourtdata_id=$row_comments[3]");
				$res5 = oci_execute($sql5);
				$row5 = oci_fetch_row($sql5);

				$sql6 = oci_parse($conn, "select fc6 from forecourtdata where forecourtdata_id=$row_comments[3]");
				$res6 = oci_execute($sql6);
				$row6 = oci_fetch_row($sql6);

				$sql7 = oci_parse($conn, "select fc7 from forecourtdata where forecourtdata_id=$row_comments[3]");
				$res7 = oci_execute($sql7);
				$row7 = oci_fetch_row($sql7);

				$sql8 = oci_parse($conn, "select fc8 from forecourtdata where forecourtdata_id=$row_comments[3]");
				$res8 = oci_execute($sql8);
				$row8 = oci_fetch_row($sql8);

				$sql9 = oci_parse($conn, "select fc9 from forecourtdata where forecourtdata_id=$row_comments[3]");
				$res9 = oci_execute($sql9);
				$row9 = oci_fetch_row($sql9);

				$sql10 = oci_parse($conn, "select fc10 from forecourtdata where forecourtdata_id=$row_comments[3]");
				$res10 = oci_execute($sql10);
				$row10 = oci_fetch_row($sql10);

				$sql11 = oci_parse($conn, "select fc11 from forecourtdata where forecourtdata_id=$row_comments[3]");
				$res11 = oci_execute($sql11);
				$row11 = oci_fetch_row($sql11);

				$sql12 = oci_parse($conn, "select fc12 from forecourtdata where forecourtdata_id=$row_comments[3]");
				$res12 = oci_execute($sql12);
				$row12 = oci_fetch_row($sql12);

				$sql13 = oci_parse($conn, "select fc13 from forecourtdata where forecourtdata_id=$row_comments[3]");
				$res13 = oci_execute($sql13);
				$row13 = oci_fetch_row($sql13);

				$sql14 = oci_parse($conn, "select fc14 from forecourtdata where forecourtdata_id=$row_comments[3]");
				$res14 = oci_execute($sql14);
				$row14 = oci_fetch_row($sql14);

				$sqlcomment = oci_parse($conn, "select fc_comment from forecourtdata where forecourtdata_id=$row_comments[3]");
				$rescomment = oci_execute($sqlcomment);
				$rowcomment = oci_fetch_row($sqlcomment);
				

if($row1[0]=='1'){ $result1='Yes';} else if($row1[0]=='0'){ $result1='No'; } else if($row1[0]=='2') { $result1='NA'; }

if($row2[0]=='1'){ $result2='Yes';} else if($row2[0]=='0'){ $result2='No'; } else if($row2[0]=='2') { $result2='NA'; }

if($row3[0]=='1'){ $result3='Yes';} else if($row3[0]=='0'){ $result3='No'; } else if($row3[0]=='2') { $result3='NA'; }

if($row4[0]=='1'){ $result4='Yes';} else if($row4[0]=='0'){ $result4='No'; } else if($row4[0]=='2') { $result4='NA'; }

if($row5[0]=='1'){ $result5='Yes';} else if($row5[0]=='0'){ $result5='No'; } else if($row5[0]=='2') { $result5='NA'; }

if($row6[0]=='1'){ $result6='Yes';} else if($row6[0]=='0'){ $result6='No'; } else if($row6[0]=='2') { $result6='NA'; }

if($row7[0]=='1'){ $result7='Yes';} else if($row7[0]=='0'){ $result7='No'; } else if($row7[0]=='2') { $result7='NA'; }

if($row8[0]=='1'){ $result8='Yes';} else if($row8[0]=='0'){ $result8='No'; } else if($row8[0]=='2') { $result8='NA'; }

if($row9[0]=='1'){ $result9='Yes';} else if($row9[0]=='0'){ $result9='No'; } else if($row9[0]=='2') { $result9='NA'; }

if($row10[0]=='1'){ $result10='Yes';} else if($row10[0]=='0'){ $result10='No'; } else if($row10[0]=='2') { $result10='NA'; }

if($row11[0]=='1'){ $result11='Yes';} else if($row11[0]=='0'){ $result11='No'; } else if($row11[0]=='2') { $result11='NA'; }

if($row12[0]=='1'){ $result12='Yes';} else if($row12[0]=='0'){ $result12='No'; } else if($row12[0]=='2') { $result12='NA'; }

if($row13[0]=='1'){ $result13='Yes';} else if($row13[0]=='0'){ $result13='No'; } else if($row13[0]=='2') { $result13='NA'; }

if($row14[0]=='1'){ $result14='Yes';} else if($row14[0]=='0'){ $result14='No'; } else if($row14[0]=='2') { $result14='NA'; }

	
	$fc .= '  
	<h1></h1><h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5">  
	    <tr><th style="background-color:#2296BF; color:white; font-size:13px"><b>Forecourt Survey</b></th>
		<th style="background-color:#2296BF; color:white; font-size:13px"><b>Result</b></th></tr>';
	$fc .= '  
	    <tr><td>Forecourt area is clean in all aspects</td>
	    <td>'.$result1.'</td>
		</tr>
		<tr><td>All the dispensing units are functioning properly</td>
	    <td>'.$result2.'</td>
		</tr>
		<tr><td>All signage and lighting are in proper order</td>
	    <td>'.$result3.'</td>
		</tr>
		<tr><td>Lubricants are available and properly displayed on clean lubricant racks</td>
	    <td>'.$result4.'</td>
		</tr>
		<tr><td>Meter reading is shown to the customers before and after fuel dispensing</td>
	    <td>'.$result5.'</td>
		</tr>
		<tr><td>Wind screen cleaning service is provided to the customers at all times</td>
	    <td>'.$result6.'</td>
		</tr>
		<tr><td>Quick oil change canopy is operative</td>
	    <td>'.$result7.'</td>
		</tr>
		<tr><td>Only PSO lubricant is sold and changed at the station</td>
	    <td>'.$result8.'</td>
		</tr>
		<tr><td>All the fuel prices on the dispensing units and price signage on monolith are updated and clearly visible to the customers</td>
	    <td>'.$result9.'</td>
		</tr>
		<tr><td>Dust bins are available and in proper condition</td>
	    <td>'.$result10.'</td>
		</tr>
		<tr><td>All the attendants and staff members are in clean and proper uniform</td>
	    <td>'.$result11.'</td>
		</tr>
		<tr><td>Slogans wall is in presentable condition</td>
	    <td>'.$result12.'</td>
		</tr>
		<tr><td>Clean drinking water is available at the outlet</td>
	    <td>'.$result13.'</td>
		</tr>
		<tr><td>Copy of explosive license or valid copy of paid challan is available and displayed in the sales room</td>
	    <td>'.$result14.'</td>
		</tr>
		<tr><td></td>
	    <td></td>
		</tr>
		<tr><td>Forecourt Comment</td>
	    <td>'.$rowcomment[0].'</td>
		</tr>
		</table> ';	

	$comments .= '  
	<h1></h1><h1></h1><table border="1" cellspacing="0" cellpadding="5"><tr><th colspan="2" style="background-color:#2296BF; color:white; font-size:13px"><b>Comments</b></th></tr>
	    <tr><th><b>Purpose</b></th><td>'.$row_comments[0].'</td></tr>
		<tr><th><b>Comment</b></th><td>'.$row_comments[1].'</td></tr>
		<tr><th><b>Attachment</b></th><td>';
		while($row = oci_fetch_array($query))
		{	
			//$comments .= $obj_pdf->Image($row['IMAGE_NAME'], 18, 10, 'JPG', '', '', true);
			$comments .= '<a href="'.$row[0].'" target=_blank><img src="'.$row[0].'"  width="50" height="50"></a>';
		}
	$comments .= '</td></tr></table>';
	
	$tagline = '  
	<h1></h1><h4 align="center">SAY NO TO CORRUPTION</h4>';
	
	$title = '  
	<h1></h1><h2 align="center">General Inspection Report</h2>';

	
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
	if($row1[0] != ''){
	$obj_pdf->writeHTML($survey); }
	$obj_pdf->writeHTML($comments);	
	if($row1[0] != ''){
	$obj_pdf->writeHTML($hse); }
	if($row1[0] != ''){	
	$obj_pdf->writeHTML($fc); } 		
	ob_end_clean();
	$obj_pdf->Output('GeneralInspectionReport.pdf', 'I');  
  
?>