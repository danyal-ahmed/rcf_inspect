<!DOCTYPE html>
<?php
//require_once(dirname(__FILE__).'/header/header_session.php');

session_start();
require_once '../vendor/autoload.php';
use PhpOffice\PhpSpreadsheet;
$spreadsheet = new PhpOffice\PhpSpreadsheet\Spreadsheet();
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

require_once 'PHPMailer/src/PHPMailer.php';
require_once 'PHPMailer/src/SMTP.php';
require_once 'PHPMailer/src/Exception.php';

$email = new PHPMailer\PHPMailer\PHPMailer(true);

$db = "//172.16.28.29:1521/ORA11G";


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
    $user_id = $_SESSION['user_id'];
	/*
    $sql_id = oci_parse($conn, "select max(id) from logs");			
	$res_id = oci_execute($sql_id);
	$row_id = oci_fetch_row($sql_id);
	$id = $row_id[0]+1;
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'View Inspection Report',:user_id,CURRENT_TIMESTAMP,0,'Inspection')");			
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs); */
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

$id=$_SESSION['id'];
$station=$_SESSION['station'];
$outlet_code=$_SESSION['outlet_code'];
$division=$_SESSION['division'];
$sales_area=$_SESSION['sales_area'];
$date=$_SESSION['date'];
$time=$_SESSION['time'];
$station_type=$_SESSION['station_type'];
$outlet_category=$_SESSION['outlet_category'];
$inspected_by = $_SESSION['inspected_by'];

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


function getColumnLetter( $number ){
    $prefix = '';
    $suffix = '';
    $prefNum = intval( $number/26 );
    if( $number > 25 ){
        $prefix = getColumnLetter( $prefNum - 1 );
    }
    $suffix = chr( fmod( $number, 26 )+65 );
    return $prefix.$suffix;
}
///////////////////// Styling ///////////////////////

$heading = array(
	'font'  => array(
		'bold'  => true,
		//'color' => array('rgb' => 'FF0000'),
		'size'  => 10,
		'name'  => 'Arial'
	),
  );

$styleArray = array(
	'font'  => array(
		'bold'  => true
	)
  );
  
$styleArray1 = array(
	'font'  => array(
		'bold'  => true,
		'color' => array('rgb' => 'FFFFFF')
	)
  );  
   
$bgColor = array(
	'fill' => array(
            'fillType' => Fill::FILL_SOLID,
            'startColor' => array('rgb' => '2296BF')
	)
  ); 

$bgColor1 = array(
	'fill' => array(
            'fillType' => Fill::FILL_SOLID,
            'startColor' => array('rgb' => '4AD100')
	)
  );   

$bgColorR = array(
	'fill' => array(
            'fillType' => Fill::FILL_SOLID,
            'startColor' => array('rgb' => 'E94848')
	)
  ); 

$bgColorG = array(
	'fill' => array(
            'fillType' => Fill::FILL_SOLID,
            'startColor' => array('rgb' => '4AD100')
	)
  ); 
  
$BtStyle = [
    'borders' => [
        'top' => [
            'borderStyle' => Border::BORDER_THIN,
        ],
    ],
];

$BiStyle = [
    'borders' => [
        'inside' => [
            'borderStyle' => Border::BORDER_THIN,
        ],
    ],
];

$BStyle = [
    'borders' => [
        'outline' => [
            'borderStyle' => Border::BORDER_THIN,
        ],
    ],
];



///////////////////////// Main Sheet ////////////////////////
$spreadsheet->setActiveSheetIndex(0);
$spreadsheet->getActiveSheet()->setTitle('General Inspection');

$objDrawing = new Drawing();
$objDrawing->setName('pso');
$objDrawing->setDescription('pso_logo');
$objDrawing->setPath('logo.png');
$objDrawing->setCoordinates('A1');                      
//setOffsetX works properly
$objDrawing->setOffsetX(5); 
$objDrawing->setOffsetY(5);                
//set width, height
$objDrawing->setWidth(150); 
$objDrawing->setHeight(70); 
$objDrawing->setWorksheet($spreadsheet->getActiveSheet());

$spreadsheet->getActiveSheet()->mergeCells('B1:E1');
$spreadsheet->getActiveSheet()->getCell('B1')->setValue('SAY NO TO CORRUPTION');
$spreadsheet->getActiveSheet()->getStyle('B1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->mergeCells('B3:E3');
$spreadsheet->getActiveSheet()->getCell('B3')->setValue('GENERAL INSPECTION REPORT');
$spreadsheet->getActiveSheet()->getStyle('B3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$spreadsheet->getActiveSheet()->getStyle('B3')->applyFromArray($heading);

$spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(25);
$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(25);
$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(25);
$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(25);
$spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(25);
$spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(25);
$spreadsheet->getActiveSheet()->getColumnDimension('G')->setWidth(25);
$spreadsheet->getActiveSheet()->getColumnDimension('H')->setWidth(25);
$spreadsheet->getActiveSheet()->getColumnDimension('I')->setWidth(25);
$spreadsheet->getActiveSheet()->getColumnDimension('J')->setWidth(25);
$spreadsheet->getActiveSheet()->getColumnDimension('K')->setWidth(25);
$spreadsheet->getActiveSheet()->getColumnDimension('L')->setWidth(25);

$rowcount = 6;
$rowcount0 = 6;
$new='';
$count=0;
$temp='';
$j=0;
$k=1;

$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Outlet Code: '.$outlet_code);
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Station Name: '.$station);
$rowcount++;
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Date: '.$main_date.' '.$time);
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Sales Officer: '.$rowfullname[0]);
$rowcount++;
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Division: '.$division);
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Sales Area: '.$sales_area);
$rowcount++;
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Station Type: '.$station_type);
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Outlet Category: '.$outlet_category);

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount0)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount0.':B'.$rowcount)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount0.':B'.$rowcount)->applyFromArray($BiStyle);


if($row1[0] != ''){
$rowcount = $rowcount+2;
$rowcount1 = $rowcount;

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':E'.$rowcount)->applyFromArray($styleArray1);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':E'.$rowcount)->applyFromArray($bgColor);

$hse_score = number_format(($hse_rating/$hse_questions)*(100), 2, '.', ',');
$forecourt_score = number_format(($fc_rating/$fc_questions)*(100), 2, '.', ',');

$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Survey Name');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Maximum');
$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount,'Score');
$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,'%');
$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount,'Survey Rating');

$rowcount++;

$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'HSE Survey');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'13');
$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount,$hse_rating. '/'.$hse_questions);
$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,$hse_score.'%');
$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount,$rowhsesurvey[0]);

$rowcount++;

$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Forecourt Survey');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'14');
$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount,$fc_rating. '/'.$fc_questions);
$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,$forecourt_score.'%');
$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount,$rowfcsurvey[0]);

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':E'.$rowcount)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':E'.$rowcount)->applyFromArray($BiStyle);

}

$rowcount=$rowcount+2;
$rowcount_comments=$rowcount;

$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'COMMENTS');
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_comments.':B'.$rowcount)->applyFromArray($styleArray1);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_comments.':B'.$rowcount)->applyFromArray($bgColor);
$rowcount++;

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Purpose');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$row_comments[0]);
$rowcount++;
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Comment');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$row_comments[1]);
$rowcount++;
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Attachment');

$offsetx=5;
$offsety=5;

while($row = oci_fetch_array($query))
{

	$objDrawing1 = new Drawing();
	$objDrawing1->setName('pso');
	$objDrawing1->setPath($row[0]);
	if($objDrawing1->setPath($row[0])!=''){
	$objDrawing1->setCoordinates('B'.$rowcount);                      
	
	$objDrawing1->setOffsetX($offsetx); 
	$objDrawing1->setOffsetY($offsety);                
	
	$offsetx=$offsetx+35;
	$objDrawing1->setWidth(60); 
	$objDrawing1->setHeight(15); 
	$objDrawing1->setWorksheet($spreadsheet->getActiveSheet());
	
	}	
}


$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_comments)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_comments.':B'.$rowcount)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_comments.':B'.$rowcount)->applyFromArray($BiStyle);	


////////////////////// HSE TABLE //////////////////////

if($row1[0] != ''){

$rowcount=$rowcount+2;
$rowcount_hse=$rowcount;

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':B'.$rowcount)->applyFromArray($styleArray1);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':B'.$rowcount)->applyFromArray($bgColor);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'HSE Survey');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Result');

$rowcount++;


$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'3kg CO2. fire extinguisher with valid expiry is available for electrical room/ Diesel Generator Set');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result1);

$rowcount++;
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'50kg DCP trolley with valid expiry is properly placed in tank area');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result2);

$rowcount++;
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'6kg DCP fire extinguisher with valid expiry is available and properly pressurized');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result3);

$rowcount++;
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Earthing is properly done to all necessary equipments');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result4);

$rowcount++;
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'All wiring is properly covered and there are no loose or open wires');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result5);

$rowcount++;
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Gas leakage detection system at CNG section is available and working');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result6);

$rowcount++;
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'The following signs are clearly visible and properly placed at island or canopy columns, No smoking, Swith- Off Engine, Switch- Off Mobile');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result7);

$rowcount++;
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Compressors duly covered with protective guards');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result8);

$rowcount++;
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Bonding cable is properly intact and working');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result9);

$rowcount++;
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Sufficient sand buckets are available filled with clean and dry sand');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result10);

$rowcount++;
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Toilets are clean and properly maintained');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result11);

$rowcount++;
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'The Shop Stop sell any explosive items like lighters, match box');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result12);

$rowcount++;
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'The CNG compressor room is free of any hazardous or unnecessary materials');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result13);

$rowcount++;
$rowcount++;
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'HSE Comment');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$rowcomment[0]);


$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_hse)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_hse.':B'.$rowcount)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_hse.':B'.$rowcount)->applyFromArray($BiStyle);

}

////////////////////// FORECOURT TABLE //////////////////////
if($row1[0] != ''){
		  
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


$rowcount=$rowcount+2;
$rowcount_hse=$rowcount;

$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':B'.$rowcount)->applyFromArray($styleArray1);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':B'.$rowcount)->applyFromArray($bgColor);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Forecourt Survey');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Result');

$rowcount++;


$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Forecourt area is clean in all aspects');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result1);

$rowcount++;
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'All the dispensing units are functioning properly');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result2);

$rowcount++;
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'All signage and lighting are in proper order');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result3);

$rowcount++;
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Lubricants are available and properly displayed on clean lubricant racks');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result4);

$rowcount++;
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Meter reading is shown to the customers before and after fuel dispensing');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result5);

$rowcount++;
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Wind screen cleaning service is provided to the customers at all times');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result6);

$rowcount++;
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Quick oil change canopy is operative');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result7);

$rowcount++;
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Only PSO lubricant is sold and changed at the station');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result8);

$rowcount++;
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'All the fuel prices on the dispensing units and price signage on monolith are updated and clearly visible to the customers');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result9);

$rowcount++;
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Dust bins are available and in proper condition');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result10);

$rowcount++;
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'All the attendants and staff members are in clean and proper uniform');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result11);

$rowcount++;
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Slogans wall is in presentable condition');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result12);

$rowcount++;
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Clean drinking water is available at the outlet');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result13);

$rowcount++;
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Copy of explosive license or valid copy of paid challan is available and displayed in the sales room');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$result14);

$rowcount++;
$rowcount++;
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Forecourt Comment');
$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$rowcomment[0]);


$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_hse)->applyFromArray($BStyle);
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_hse.':B'.$rowcount)->applyFromArray($BStyle);	
$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_hse.':B'.$rowcount)->applyFromArray($BiStyle);

}


ob_end_clean();

/*
header('Content-Type: application/octet-stream');
header("Content-Disposition: attachment; filename=inspection_report.xls");
header("Pragma: no-cache");
header("Expires: 0");*/

$objWriter = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xls');
ob_start(); 
$objWriter->save('php://output');

$data = ob_get_contents();
ob_end_clean();

$to = $_GET['email'];
$email->IsSMTP();
$email->Timeout = 30;
$email->SMTPAuth = false;
$email->Host =  "172.16.4.58";
$email->Port = 25;
$email->Username = "INSPECTION@psopk.com";
$email->Password = "System123";
 
$email->SetFrom('INSPECTION@psopk.com', 'Inspection'); //Name is optional
$email->Subject   = 'General Inspection Report';
$email->Body      = 'PFA';
$email->AddAddress( $to );

$email->addStringAttachment($data, 'General_Inspection_Report.xls' );



if($email->Send()){
	echo "<script>alert('Mail Sent');</script>";
	echo "<script>window.close();</script>";
} else{ 
	echo "Mail Failed";
}


?>  
<script>
//window.close();
</script>

</body>
</html>
