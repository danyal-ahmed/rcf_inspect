<?php

set_time_limit(0);
ob_end_clean();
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

	
	$_SESSION['outlet_code_option1_OWR'] = $_GET['outlet_code_option1'];
	$_SESSION['fromDate_OWR'] = $_GET['fromDate'];
	$_SESSION['toDate_OWR'] = $_GET['toDate'];
	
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

$styleGreen = array(
		'font'  => array(
			'bold'  => true,
			'color' => array('rgb' => '32bd32')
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
	//======================= end of styling ===========================//
	
	//========================= Main Sheet ==============================//
	
	$spreadsheet->setActiveSheetIndex(0);
	$spreadsheet->getActiveSheet()->setTitle('Outlet Wise Report');

	
	$objDrawing = new Drawing();
	$objDrawing->setName('pso');
	$objDrawing->setDescription('pso_logo');
	$objDrawing->setPath('logo_pso.jpg');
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
	$spreadsheet->getActiveSheet()->getCell('B3')->setValue('Outlet Wise Report');
	$spreadsheet->getActiveSheet()->getStyle('B3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
	$spreadsheet->getActiveSheet()->getStyle('B3')->applyFromArray($heading);
	
	$spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(25);
	$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(25);
	$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(30);
	$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(15);
	$spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(15);
	$spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(15);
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

	
	$db = "//172.16.28.29:1521/ORA11G";
	if($conn = oci_connect('Inspection', 'DBadmin54321', $db)){
	
	}else{
		$err = oci_error();
		echo "Connection failed" . $err['text'];
	}

	$dataArray = array();
	$station_id=null; $from_date=null; $to_date=null;

	if(isset($_SESSION['outlet_code_option1_OWR']) && $_SESSION['outlet_code_option1_OWR'] != null && $_SESSION['outlet_code_option1_OWR'] != "" && $_SESSION['outlet_code_option1_OWR'] != "Select" ) // if user_name filter is set
	{
		$station_id = $_SESSION['outlet_code_option1_OWR'];
	}

	if(isset($_SESSION['fromDate_OWR'])  && $_SESSION['fromDate_OWR'] != null && $_SESSION['fromDate_OWR'] != "" ) // if from date filter is set
	{
		$from_date = $_SESSION['fromDate_OWR'];
	}

	if(isset($_SESSION['toDate_OWR'])  && $_SESSION['toDate_OWR'] != null && $_SESSION['toDate_OWR'] != "" ) // if to date filter is set
	{
		$to_date = $_SESSION['toDate_OWR'];
	}



	//$query = "select insp.inspection_id,st.name from inspections insp, stations st where insp.is_deleted=0 and st.id = insp.stationid";
	
	//$query2 = "select count(distinct stationid) from inspections where is_deleted=0";
$query = "select insp.inspection_id,insp.inspection_date,insp.inspectiontime,insp.inspectedby,st.name,st.outlet_code,st.id,st.station_type,st.outlet_category from inspections insp, stations st where insp.is_deleted=0 and insp.deactivate_status=0 and st.id = insp.stationid ";
$query2 = "select count(distinct stationid) from inspections where is_deleted=0 and deactivate_status=0";
	$username = ""; $user_type="";
	
	// if inspections are to be fetched for a spacific user
	if(isset($station_id) && $station_id != null){
		$query = $query." and insp.stationId = '$station_id' ";
		$query2 = $query2." and stationid = '$station_id' ";
	}

	$completeDate = "";
	// if inspections are to be fetched for a spacific date range
	if(isset($from_date) && $from_date != null && isset($to_date) && $to_date != null){
		
		// dates format conversion
		$newFromDate = date('d-M-Y',strtotime($from_date));
		$newToDate = date('d-M-Y', strtotime($to_date));
		$query = $query." and insp.inspection_date between '$newFromDate' and '$newToDate'";
		$query2 = $query2." and inspection_date between '$newFromDate' and '$newToDate'";
		
		$completeDate = "From ".$from_date." To ".$to_date;
	}

	$query = $query. " order by insp.inspection_date desc";
	$sql = oci_parse($conn, $query);
	$res = oci_execute($sql);
	
	
	$query_station_name = "select name,outlet_code from stations where id = $station_id";
	$sql_st_name = oci_parse($conn, $query_station_name);
	$res_st_name = oci_execute($sql_st_name);
		$row_st_name = oci_fetch_row($sql_st_name);
	
	
	
	//total outlets/stations 
	$sqlCountOutlet = oci_parse($conn, $query2);
	$resCountOutlet = oci_execute($sqlCountOutlet);
	$rowCountOutlet = oci_fetch_row($sqlCountOutlet);
	$totalOutlets = $rowCountOutlet[0];
	
	// inspections table setup
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Date');
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$completeDate);
	$rowcount++;
	
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Retail Outlet Name');
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$row_st_name[0]);
	$rowcount++;
	
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Retail Outlet Code');
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$row_st_name[1]);
	$rowcount++; 
	
	$inspecCell = $rowcount;
	$spreadsheet->getActiveSheet()->getStyle('B'.$rowcount.':B'.$rowcount)->applyFromArray($styleGreen);
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'No. of Inspections');
	$rowcount++;
	
	$spreadsheet->getActiveSheet()->getStyle('B'.$rowcount.':B'.$rowcount)->applyFromArray($styleGreen);
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'No. of Outlets');
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$totalOutlets);
	
	
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount0)->applyFromArray($BStyle);
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount0.':B'.$rowcount)->applyFromArray($BStyle);	
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount0.':B'.$rowcount)->applyFromArray($BiStyle);

	$rowcount = $rowcount+2;
	$rowcount1 = $rowcount;

	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':F'.$rowcount)->applyFromArray($styleArray1);
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':F'.$rowcount)->applyFromArray($bgColor);
	
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':F'.$rowcount)->applyFromArray($BStyle);
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':F'.$rowcount)->applyFromArray($BiStyle);

	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Date&Time');
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Station Name');
	$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount,'User Name');
	//$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,'User Type');
	$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,'Station Code');
	$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount,'Division');
	$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount,'Sales Area');
	$rowcount++;
	
	
	
	//==============================
	while($row = oci_fetch_row($sql)){
		
		//$inspectionDetails = "select st.name,st.outlet_code,usr.full_name,insp.inspection_date,insp.inspectiontime,usr.id,st.id
		//FROM inspections insp, stations st, users usr
		//WHERE insp.stationid = st.id AND usr.id = insp.inspectedby AND insp.inspection_id = $row[0]";
			if(is_numeric($row[3])){
	$fullname = oci_parse($conn, "select full_name from users where id='$row[3]' and is_deleted=0");
	$resfullname = oci_execute($fullname);
	$rowfullname = oci_fetch_row($fullname);
	}
	else{
	$fullname = oci_parse($conn, "select full_name from users where user_name='$row[3]' and is_deleted=0");
	$resfullname = oci_execute($fullname);
	$rowfullname = oci_fetch_row($fullname);
	}
	
	$querySalesarea = "select sale.name,div.name from divisions div, sales_areas sale,salesarea_station sale_st 
	WHERE sale_st.station_id = '$row[6]' AND sale.id = sale_st.salesarea_id AND sale.division_id = div.id AND sale_st.is_deleted = 0";
	$sqlSalesarea = oci_parse($conn, $querySalesarea);
	$resSalesarea = oci_execute($sqlSalesarea);
	$rowSalesarea = oci_fetch_row($sqlSalesarea);
			
	//	$sqlInspectionDetails = oci_parse($conn, $inspectionDetails);
	//	$resInspectionDetails = oci_execute($sqlInspectionDetails);
//		while($row2 = oci_fetch_row($sqlInspectionDetails)){
	//		$sqlStationDetails = "select station_type,outlet_category from stations
		//where id IN (select stationId from inspections where inspection_id = $row[0])";
	//	$sqlStation = oci_parse($conn, $sqlStationDetails);
	//	$resStationDetails = oci_execute($sqlStation);
	//	/$rowStationDetails = oci_fetch_row($sqlStation);
		
//		$querySalesarea = "select sale.name,div.name from divisions div, sales_areas sale,salesarea_station sale_st 
		//WHERE sale_st.station_id = '$row2[6]' AND sale.id = sale_st.salesarea_id AND sale.division_id = div.id AND sale_st.is_deleted = 0";
	//	$sqlSalesarea = oci_parse($conn, $querySalesarea);
	//	$resSalesarea = oci_execute($sqlSalesarea);
//		$rowSalesarea = oci_fetch_row($sqlSalesarea);
	
		/*
			$userRole = "select r.role from roles r,users us where us.role_id = r.id AND us.id = '$row2[7]'";
			$sql1 = oci_parse($conn, $userRole);
			$res1 = oci_execute($sql1);
			$row1 = oci_fetch_row($sql1); */
		
			$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,date("d-m-Y", strtotime($row[1]))." ".$row[2]);
			$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$row[4]);
			$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount,$rowfullname[0]);
			//$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,$row1[0]);
			$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,$row[5]);
			
			$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount,$rowSalesarea[1]);
			$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount,$rowSalesarea[0]);
			
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':F'.$rowcount)->applyFromArray($BStyle);
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':F'.$rowcount)->applyFromArray($BiStyle);
			
			$rowcount++;
		
	}	
	
	$totalInspections = oci_num_rows($sql);
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$inspecCell,$totalInspections);
	
	
	//////////////////////////////////////////
	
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
	
	$inspectionSheets = 1;
	$sql = oci_parse($conn, $query);
	$res = oci_execute($sql);
	while($rowInspectionId = oci_fetch_row($sql)){
	
		$inspectionDetails = "select st.name,st.outlet_code,div.name,sale.name,usr.full_name,insp.inspection_date,insp.inspectiontime,usr.id
		FROM inspections insp, stations st, divisions div, sales_areas sale, users usr, salesarea_station sale_st
		WHERE insp.stationid = st.id AND sale_st.station_id = st.id AND sale.id = sale_st.salesarea_id
			AND sale.division_id = div.id AND usr.id = insp.inspectedby AND insp.inspection_id = $rowInspectionId[0]
			AND sale_st.is_deleted = 0";
			
		$sqlInspectionDetails = oci_parse($conn, $inspectionDetails);
		$resInspectionDetails = oci_execute($sqlInspectionDetails);
		while($rowInspectionDetails = oci_fetch_row($sqlInspectionDetails)){
			
			$worksheet = new Worksheet($spreadsheet);
			$spreadsheet->addSheet($worksheet);
			$worksheet->setTitle('Inspection Report (' . $inspectionSheets . ')');
			$spreadsheet->setActiveSheetIndex($inspectionSheets);

			$sqlStationDetails = "select station_type,outlet_category from stations
			where id IN (select stationId from inspections where inspection_id = $rowInspectionId[0])";
			$sqlStation = oci_parse($conn, $sqlStationDetails);
			$resStationDetails = oci_execute($sqlStation);
			$rowStationDetails = oci_fetch_row($sqlStation); 
			
			//****************************************************************************************
			
			$inspection_id=$rowInspectionId[0];
			$station=$rowInspectionDetails[0];
			$outlet_code=$rowInspectionDetails[1];
			$division=$rowInspectionDetails[2];
			$sales_area=$rowInspectionDetails[3];
			$date=$rowInspectionDetails[5];
			$time=$rowInspectionDetails[6];
			$station_type=$rowStationDetails[0];
			$outlet_category=$rowStationDetails[1];

			$main_date = date('d-m-Y', strtotime($date));

			$hse_questions = '';
			$fc_questions = '';
			
			$sqlTanksReading = oci_parse($conn, "select tank_id,tank_reading,creation_date,flush,remarks,remarks_date from tanksreadings where inspection_id=$inspection_id");
			$res = oci_execute($sqlTanksReading);

			
			$sqln = oci_parse($conn, "select nozzle_id,nozzle_reading,creation_date,defected,reset,special_remarks,special_reading from nozzlesreadings where inspection_id=$inspection_id");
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

			$sqlcalculation = oci_parse($conn, "select * from calculation where inspection_id = '$inspection_id'");
			$resultcalculation = oci_execute($sqlcalculation);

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
			$objDrawing = new Drawing();
			$objDrawing->setName('pso');
			$objDrawing->setDescription('pso_logo');
			$objDrawing->setPath('logo_pso.jpg');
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
			$spreadsheet->getActiveSheet()->getCell('B3')->setValue('INSPECTION REPORT');
			$spreadsheet->getActiveSheet()->getStyle('B3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
			$spreadsheet->getActiveSheet()->getStyle('B3')->applyFromArray($heading);

			$spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(25);
			$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(25);
			$spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(25);
			//$spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(25);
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

			$rowcount = $rowcount+2;
			$rowcount1 = $rowcount;

			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':E'.$rowcount)->applyFromArray($styleArray1);
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':E'.$rowcount)->applyFromArray($bgColor);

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

			$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Survey Name');
			$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Maximum');
			$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount,'Score');
			$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,'%');
			$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount,'Survey Rating');

			$rowcount++;

			$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'HSE Survey');
			$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'13');
			$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount,$rowhserating[0]. '/'.$hse_questions);
			$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,$hse_score.'%');
			$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount,$rowhsesurvey[0]);

			$rowcount++;

			$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Forecourt Survey');
			$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'14');
			$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount,$rowfcrating[0]. '/'.$fc_questions);
			$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,$forecourt_score.'%');
			$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount,$rowfcsurvey[0]);

			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1)->applyFromArray($BStyle);
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':E'.$rowcount)->applyFromArray($BStyle);	
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount1.':E'.$rowcount)->applyFromArray($BiStyle);	


			$rowcount=$rowcount+2;
			$rowcount_comments=$rowcount;

			$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'COMMENTS');
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_comments.':B'.$rowcount)->applyFromArray($styleArray1);
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_comments.':B'.$rowcount)->applyFromArray($bgColor);
			$rowcount++;

			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
			$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Purpose');
			$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$row1[0]);
			$rowcount++;
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
			$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Comment');
			$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$row1[1]);
			$rowcount++;
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
			$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Attachment');

			$offsetx=5;
			$offsety=5;
			while($row = oci_fetch_array($query))
			{
				try{ // if file is not present at the path
					$objDrawing1 = new Drawing();
					$objDrawing1->setName('pso');
					$objDrawing1->setPath($row['IMAGE_NAME']);
					if($objDrawing1->setPath($row['IMAGE_NAME'])!=''){
						$objDrawing1->setCoordinates('B'.$rowcount);                      
						
						$objDrawing1->setOffsetX($offsetx); 
						$objDrawing1->setOffsetY($offsety);                
						
						$offsetx=$offsetx+35;
						$objDrawing1->setWidth(60); 
						$objDrawing1->setHeight(15); 
						$objDrawing1->setWorksheet($spreadsheet->getActiveSheet());
					}
				}catch(Exception $e){
				
				}	
			}
			$rowcount++;
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount)->applyFromArray($styleArray);
			$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Checked various aspects of wow training');
			$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$trainingCheck);

			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_comments)->applyFromArray($BStyle);
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_comments.':B'.$rowcount)->applyFromArray($BStyle);	
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_comments.':B'.$rowcount)->applyFromArray($BiStyle);	

			$rowcount=$rowcount+2;
			$rowcount_tank=$rowcount;

			$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Tank Reading');
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_tank.':I'.$rowcount)->applyFromArray($styleArray1);
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_tank.':I'.$rowcount)->applyFromArray($bgColor);
			$rowcount++;

			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_tank.':I'.$rowcount)->applyFromArray($styleArray);

			$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Date');
			$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Product');
			$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount,'Tank Name');
			$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,'Current Reading');
			$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount,'Previous Reading');
			$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount,'Opening Balance');
			$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount,'Tank Maximum Reading');
			$spreadsheet->getActiveSheet()->SetCellValue('H'.$rowcount,'Tank Flush');
			$spreadsheet->getActiveSheet()->SetCellValue('I'.$rowcount,'Flush Comment');

			while($row = oci_fetch_row($sqlTanksReading))
			{
				$sql2 = oci_parse($conn, "select * from tanks where id = $row[0]");
				$res2 = oci_execute($sql2);
				$row2 = oci_fetch_row($sql2);
				
				$sql3 = oci_parse($conn, "select name from products where id = $row2[7]");
				$res3 = oci_execute($sql3);
				$row3 = oci_fetch_row($sql3);
				
				$sqltankprevious = oci_parse($conn, "select tank_reading from (select tank_reading from tanksreadings where inspection_id<$inspection_id and tank_id=$row[0] order by id desc) where ROWNUM=1");
				$restankprevious = oci_execute($sqltankprevious);
				$rowtankprevious = oci_fetch_row($sqltankprevious);
				
				$rowcount++;
				
				$token = strtok($row[2], " ");
				$date = $token;
				$date1 = date('d-m-Y', strtotime($date));
				
				$flushtext = '';
				
				if($row[3]==1){ 
					$flushtext = 'Yes ('.date('m-d-Y', strtotime($row[5])).')'; } else{ 
					$flushtext = ''; } 
				
				$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,$date1);
				$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$row3[0]);
				$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount,$row2[1]);
				$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,$row[1]);
				if (is_array($rowtankprevious)) {
	               $spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount,$rowtankprevious[0]);
                } else {
	               $spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount, 'N/A');
                }
				$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount,$row2[4]);
				$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount,$row2[5]);
				$spreadsheet->getActiveSheet()->SetCellValue('H'.$rowcount,$flushtext);
				$spreadsheet->getActiveSheet()->SetCellValue('I'.$rowcount,$row[4]);
				
			}

			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_tank)->applyFromArray($BStyle);
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_tank.':I'.$rowcount)->applyFromArray($BStyle);	
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_tank.':I'.$rowcount)->applyFromArray($BiStyle);	

			$rowcount=$rowcount+2;
			$rowcount_nozzle=$rowcount;

			$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Nozzle Reading');
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_nozzle.':L'.$rowcount)->applyFromArray($styleArray1);
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_nozzle.':L'.$rowcount)->applyFromArray($bgColor);
			$rowcount++;

			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_nozzle.':L'.$rowcount)->applyFromArray($styleArray);

			$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Date');
			$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Nozzle Number');
			$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount,'Nozzle Product');
			$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,'Tank Name');
			$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount,'Nozzle Name');
			$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount,'Nozzle Current Reading');
			$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount,'Nozzle Previous Reading');
			$spreadsheet->getActiveSheet()->SetCellValue('H'.$rowcount,'Opening Balance');
			$spreadsheet->getActiveSheet()->SetCellValue('I'.$rowcount,'Nozzle Maximum Reading');
			$spreadsheet->getActiveSheet()->SetCellValue('J'.$rowcount,'Nozzle Defected');
			$spreadsheet->getActiveSheet()->SetCellValue('K'.$rowcount,'Special Reading Reset');
			$spreadsheet->getActiveSheet()->SetCellValue('L'.$rowcount,'Comments Reset');

			while($rown = oci_fetch_row($sqln))
			{
				$sql2n = oci_parse($conn, "select * from nozzles where id = $rown[0]");
				$res2n = oci_execute($sql2n);
				$row2n = oci_fetch_row($sql2n);
				
				$sql3n = oci_parse($conn, "select name from products where id = $row2n[7]");
				$res3n = oci_execute($sql3n);
				$row3n = oci_fetch_row($sql3n);
				
				$sql4n = oci_parse($conn, "select name from tanks where id = $row2n[2]");
				$res4n = oci_execute($sql4n);
				$row4n = oci_fetch_row($sql4n);
				
				$sqlnozzleprevious = oci_parse($conn, "select nozzle_reading from (select nozzle_reading from nozzlesreadings where inspection_id<$inspection_id and nozzle_id=$rown[0] order by id desc) where ROWNUM=1");
				$resnozzleprevious = oci_execute($sqlnozzleprevious);
				$rownozzleprevious = oci_fetch_row($sqlnozzleprevious);
				
				$rowcount++;
				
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
				
				$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,$date1);
				$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$row2n[12]);
				$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount,$row3n[0]);
				$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,$row4n[0]);
				$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount,$row2n[1]);
				$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount,$rown[1]);
				if (is_array($rownozzleprevious)) {
	               $spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount,$rownozzleprevious[0]);
                } else {
	               $spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount, 'N/A');
                }
				$spreadsheet->getActiveSheet()->SetCellValue('H'.$rowcount,$row2n[4]);
				$spreadsheet->getActiveSheet()->SetCellValue('I'.$rowcount,$row2n[5]);	
				$spreadsheet->getActiveSheet()->SetCellValue('J'.$rowcount,$var_defected);
				$spreadsheet->getActiveSheet()->SetCellValue('K'.$rowcount,$resettext);
				$spreadsheet->getActiveSheet()->SetCellValue('L'.$rowcount,$rown[5]);
				
			}

			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_nozzle)->applyFromArray($BStyle);
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_nozzle.':L'.$rowcount)->applyFromArray($BStyle);	
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_nozzle.':L'.$rowcount)->applyFromArray($BiStyle);	

			$rowcount=$rowcount+2;
			$rowcount_stock=$rowcount;

			$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'');
			$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Item Description');
			$colcount=2;
			while($rowcalculation = oci_fetch_row($sqlcalculation)){ 
				$column=getColumnLetter($colcount);					
				$sql_products = oci_parse($conn, "select name from products where id = $rowcalculation[2]");
				$res_products = oci_execute($sql_products);
				while($row_products = oci_fetch_row($sql_products)){
					//echo '<th>'.$row_products[0].'</th>';
					$spreadsheet->getActiveSheet()->SetCellValue($column.$rowcount,$row_products[0]);
					$colcount++;
				}
			}
			$colcount--;
			$column=getColumnLetter($colcount);
			$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'STOCK VARIATION');
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_stock.':'.$column.$rowcount)->applyFromArray($styleArray1);
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_stock.':'.$column.$rowcount)->applyFromArray($bgColor);
			$rowcount++;

			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_stock.':K'.$rowcount)->applyFromArray($styleArray);

			$rowcount++;
			$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'A');
			$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Previous Physical Stock (Total of all tanks)');

			$sql_products = oci_parse($conn, "select product_id from calculation where inspection_id = '$inspection_id'");
			$result_products = oci_execute($sql_products);
			$colcount1=2;
			while($rowproducts = oci_fetch_row($sql_products)){ 
				$col_a = oci_parse($conn, "select col_a from calculation where product_id = $rowproducts[0] and inspection_id=$inspection_id");
				$res_col_a = oci_execute($col_a);
				$row_col_a = oci_fetch_row($col_a);   
				$column1=getColumnLetter($colcount1);
				$spreadsheet->getActiveSheet()->SetCellValue($column1.$rowcount,$row_col_a[0]); 
				$colcount1++;
			}
			/////////////////////////////////////////////////////////////////////////
			$rowcount++;
			$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'B');
			$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Purchase as per PSO Invoice (SAP) between two inspections');

			$sql_products = oci_parse($conn, "select product_id from calculation where inspection_id = '$inspection_id'");
			$result_products = oci_execute($sql_products);
			$colcount1=2;
			while($rowproducts = oci_fetch_row($sql_products)){ 
				$col_b = oci_parse($conn, "select col_b from calculation where product_id = $rowproducts[0] and inspection_id=$inspection_id");
								$res_col_b = oci_execute($col_b);
								$row_col_b = oci_fetch_row($col_b); 
				$column1=getColumnLetter($colcount1);					
				$spreadsheet->getActiveSheet()->SetCellValue($column1.$rowcount,$row_col_b[0]); 
				$colcount1++;
			}

			/////////////////////////////////////////////////////////////////////////
			$rowcount++;
			$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'C=A+B');
			$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'A+B Available for Sale');

			$sql_products = oci_parse($conn, "select product_id from calculation where inspection_id = '$inspection_id'");
			$result_products = oci_execute($sql_products);
			$colcount1=2;
			while($rowproducts = oci_fetch_row($sql_products)){ 
				$col_c = oci_parse($conn, "select col_c from calculation where product_id = $rowproducts[0] and inspection_id=$inspection_id");
								$res_col_c = oci_execute($col_c);
								$row_col_c = oci_fetch_row($col_c); 
				$column1=getColumnLetter($colcount1);					
				$spreadsheet->getActiveSheet()->SetCellValue($column1.$rowcount,$row_col_c[0]); 
				$colcount1++;
			}

			/////////////////////////////////////////////////////////////////////////
			$rowcount++;
			$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'D');
			$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Sales as per meter reading (Nozzle sales)');

			$sql_products = oci_parse($conn, "select product_id from calculation where inspection_id = '$inspection_id'");
			$result_products = oci_execute($sql_products);
			$colcount1=2;
			while($rowproducts = oci_fetch_row($sql_products)){ 
				$col_d = oci_parse($conn, "select col_d from calculation where product_id = $rowproducts[0] and inspection_id=$inspection_id");
								$res_col_d = oci_execute($col_d);
								$row_col_d = oci_fetch_row($col_d); 
				$column1=getColumnLetter($colcount1);					
				$spreadsheet->getActiveSheet()->SetCellValue($column1.$rowcount,$row_col_d[0]); 
				$colcount1++;
			}

			/////////////////////////////////////////////////////////////////////////
			$rowcount++;
			$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'E=C-D');
			$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'C-D Book Stock');

			$sql_products = oci_parse($conn, "select product_id from calculation where inspection_id = '$inspection_id'");
			$result_products = oci_execute($sql_products);
			$colcount1=2;
			while($rowproducts = oci_fetch_row($sql_products)){ 
				$col_e = oci_parse($conn, "select col_e from calculation where product_id = $rowproducts[0] and inspection_id=$inspection_id");
								$res_col_e = oci_execute($col_e);
								$row_col_e = oci_fetch_row($col_e); 
				$column1=getColumnLetter($colcount1);					
				$spreadsheet->getActiveSheet()->SetCellValue($column1.$rowcount,$row_col_e[0]); 
				$colcount1++;
			}

			/////////////////////////////////////////////////////////////////////////
			$rowcount++;
			$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'F');
			$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Current Physical Stock (Total of all tanks)');

			$sql_products = oci_parse($conn, "select product_id from calculation where inspection_id = '$inspection_id'");
			$result_products = oci_execute($sql_products);
			$colcount1=2;
			while($rowproducts = oci_fetch_row($sql_products)){ 
				$col_f = oci_parse($conn, "select col_f from calculation where product_id = $rowproducts[0] and inspection_id=$inspection_id");
								$res_col_f = oci_execute($col_f);
								$row_col_f = oci_fetch_row($col_f); 
				$column1=getColumnLetter($colcount1);					
				$spreadsheet->getActiveSheet()->SetCellValue($column1.$rowcount,$row_col_f[0]); 
				$colcount1++;
			}

			/////////////////////////////////////////////////////////////////////////
			$rowcount++;
			$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'F-E');
			$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'F-E Gain / Loss');

			$sql_products = oci_parse($conn, "select product_id from calculation where inspection_id = '$inspection_id'");
			$result_products = oci_execute($sql_products);
			$colcount1=2;
			while($rowproducts = oci_fetch_row($sql_products)){ 
				$col_result = oci_parse($conn, "select col_result from calculation where product_id = $rowproducts[0] and inspection_id=$inspection_id");
								$res_col_result = oci_execute($col_result);
								$row_col_result = oci_fetch_row($col_result); 
				$column1=getColumnLetter($colcount1);
				$spreadsheet->getActiveSheet()->SetCellValue($column1.$rowcount,$row_col_result[0]);	
				if($row_col_result[0]>=0){ 			
					$spreadsheet->getActiveSheet()->getStyle($column1.$rowcount)->applyFromArray($bgColorG); } else {
					$spreadsheet->getActiveSheet()->getStyle($column1.$rowcount)->applyFromArray($bgColorR); }
				$colcount1++;
			}

			$column=getColumnLetter($colcount);	
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_stock)->applyFromArray($BStyle);
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_stock.':'.$column.$rowcount)->applyFromArray($BStyle);	
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount_stock.':'.$column.$rowcount)->applyFromArray($BiStyle);	
			
			//*********************************
			
			$inspectionSheets++;
			
		} // end of inner loop

	}
	
	$spreadsheet->setActiveSheetIndex(0);
		


//ob_end_clean();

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

//$email->AddReplyTo('retail.inspection@psopk.com', 'PSO');
//$email->SetFrom('Madiha.Ghaffar@psopk.com', 'Madiha Ghaffar'); //Name is optional
$email->SetFrom('INSPECTION@psopk.com', 'Inspection'); //Name is optional
$email->Subject   = 'Outlet Wise Report';
$email->Body      = 'PFA';
$email->AddAddress( $to );

$email->addStringAttachment($data, 'Outlet_Wise_Report.xls' );



if($email->Send()){
	echo "<script>alert('Mail Sent');</script>";
	echo "<script>window.close();</script>";
} else{ 
	echo "Mail Failed" . $email->ErrorInfo;;
}


?>

<script>
////window.close();
</script>  

