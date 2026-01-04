<?php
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

	
	$_SESSION['username_option1'] = $_GET['username_option1'];
	$_SESSION['station_option1'] = $_GET['station_option1'];
	$_SESSION['retail_code_option1'] = $_GET['retail_code_option1'];
	$_SESSION['division_option1'] = $_GET['division_option1'];
	$_SESSION['sales_area_option1'] = $_GET['sales_area_option1'];
	$_SESSION['fromDate'] = $_GET['fromDate'];
	$_SESSION['toDate'] = $_GET['toDate'];

	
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
	//======================= end of styling ===========================//
	
	//========================= Main Sheet ==============================//
	
	$spreadsheet->setActiveSheetIndex(0);
	$spreadsheet->getActiveSheet()->setTitle('Login Summaries Report');

	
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
	$spreadsheet->getActiveSheet()->getCell('B3')->setValue('Login Summaries Report');
	$spreadsheet->getActiveSheet()->getStyle('B3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
	$spreadsheet->getActiveSheet()->getStyle('B3')->applyFromArray($heading);
	
	$spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(30);
	$spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(35);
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

	
	$db = "//172.16.28.29:1521/ORA11G";
	if($conn = oci_connect('Inspection', 'DBadmin54321', $db)){
	
	}else{
		$err = oci_error();
		echo "Connection failed" . $err['text'];
	}

	$user_id=null; $from_date=null; $to_date=null; $division=null; $sales_area=null; $station=null;	$outlet_code=null;

	if(isset($_SESSION['username_option1']) && $_SESSION['username_option1'] != null && $_SESSION['username_option1'] != "" && $_SESSION['username_option1'] != "Select" ) // if user filter is set
	{
		$user_id = $_SESSION['username_option1'];
	}

	if(isset($_SESSION['station_option1']) && $_SESSION['station_option1'] != null && $_SESSION['station_option1'] != "" && $_SESSION['station_option1'] != "Select" ) // if station filter is set
	{
		$station = $_SESSION['station_option1'];
	}

	if(isset($_SESSION['retail_code_option1'])  && $_SESSION['retail_code_option1'] != null && $_SESSION['retail_code_option1'] != "" && $_SESSION['retail_code_option1'] != "Select" ) // if outlet_code filter is set
	{
		$outlet_code = $_SESSION['retail_code_option1'];
	}

	if(isset($_SESSION['division_option1'])  && $_SESSION['division_option1'] != null && $_SESSION['division_option1'] != "" && $_SESSION['division_option1'] != "Select" ) // if division filter is set
	{
		$division = $_SESSION['division_option1'];
	}

	if(isset($_SESSION['sales_area_option1'])  && $_SESSION['sales_area_option1'] != null && $_SESSION['sales_area_option1'] != "" && $_SESSION['sales_area_option1'] != "Select" ) // if sales_area filter is set
	{
		$sales_area = $_SESSION['sales_area_option1'];
	}

	if(isset($_SESSION['fromDate'])  && $_SESSION['fromDate'] != null && $_SESSION['fromDate'] != "" ) // if sales_area filter is set
	{
		$from_date = $_SESSION['fromDate'];
	}

	if(isset($_SESSION['toDate'])  && $_SESSION['toDate'] != null && $_SESSION['toDate'] != "" ) // if sales_area filter is set
	{
		$to_date = $_SESSION['toDate'];
	}

	//$query = "select insp.inspection_id,st.name from inspections insp, stations st where insp.is_deleted=0 and st.id = insp.stationid";
$query = "select insp.inspection_id,insp.inspection_date,insp.inspectiontime,insp.inspectedby,st.name,st.outlet_code,st.id,st.station_type,st.outlet_category,st.location 
from inspections insp, stations st where insp.is_deleted=0 and insp.deactivate_status=0 and st.id = insp.stationid ";

	$username = "";
	// if inspections are to be fetched for a spacific user
	if(isset($user_id) && $user_id != null){
		$query = $query." and insp.inspectedby = '$user_id' ";
		
		$query1 = "select full_name from users where id = '$user_id'";
		$sql = oci_parse($conn, $query1);
		$res = oci_execute($sql);
		$row = oci_fetch_row($sql);
		$username = $row[0];
	}

	$station_name = "";
	// if inspections are to be fetched for a spacific station
	if(isset($station) && $station != null){
		$query = $query." and insp.stationid = $station ";
		$query1 = "select name from stations where id = $station";
		$sql = oci_parse($conn, $query1);
		$res = oci_execute($sql);
		$row = oci_fetch_row($sql);
		$station_name = $row[0];
	}

	$completeDate = "";
	// if inspections are to be fetched for a spacific date range
	if(isset($from_date) && $from_date != null && isset($to_date) && $to_date != null){
		// dates format conversion
		$newFromDate = date('d-M-Y',strtotime($from_date));
		$newToDate = date('d-M-Y', strtotime($to_date));
		$query = $query." and insp.inspection_date between '$newFromDate' and '$newToDate'";
		$completeDate = "From ".$from_date." To ".$to_date;
	}
		
	//if retails code of station is set
	if(isset($outlet_code) && $outlet_code != null){
		$query = $query." and insp.stationid IN (select id from stations where outlet_code = '$outlet_code' ) ";
	}

	$salesarea_name = ""; 
	//if sales area filter is set
	if(isset($sales_area) && $sales_area != null){
		$query = $query." and insp.stationid IN (select station_id from salesarea_station where salesarea_id = $sales_area ) ";
		$query1 = "select name from sales_areas where id = $sales_area";
		$sql = oci_parse($conn, $query1);
		$res = oci_execute($sql);
		$row = oci_fetch_row($sql);
		$salesarea_name = $row[0];
	}

	$division_name = "";
	//if division filter is set
	if(isset($division) && $division != null){
		$query = $query." and insp.stationid IN (select station_id from salesarea_station where salesarea_id IN 
							(
							select id from sales_areas where division_id = $division 
							) 
						) ";
		$query1 = "select name from divisions where id = $division";
		$sql = oci_parse($conn, $query1);
		$res = oci_execute($sql);
		$row = oci_fetch_row($sql);
		$division_name = $row[0];
	}
	$query = $query. "order by insp.inspection_date,insp.inspectiontime desc";
	$sql = oci_parse($conn, $query);
	$res = oci_execute($sql);
	
	
	
	
	// inspections table setup
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Date');
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$completeDate);
	$rowcount++;
	
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Retail Outlet Code');
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$outlet_code);
	$rowcount++;
	
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Retail Outlet Name');
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$station_name);
	$rowcount++;
	
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Sales Area');
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$salesarea_name);
	$rowcount++;
	
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'Division');
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$division_name);
	$rowcount++;
	
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'User');
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$username);
	//$rowcount++;
	
	//$inspecCell = $rowcount;
	//$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'No. of Inspections');
	
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount0)->applyFromArray($BStyle);
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount0.':B'.$rowcount)->applyFromArray($BStyle);	
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount0.':B'.$rowcount)->applyFromArray($BiStyle);

	$rowcount = $rowcount+2;
	$rowcount1 = $rowcount;

	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':G'.$rowcount)->applyFromArray($styleArray1);
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':G'.$rowcount)->applyFromArray($bgColor);
	
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':G'.$rowcount)->applyFromArray($BStyle);
	$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':G'.$rowcount)->applyFromArray($BiStyle);

	$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount,'Login Date&Time');
	$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,'Retail Outlet Code');
	$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount,'Retail Outlet  Name');
	$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount,'Sales Area');
	$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount,'Division');
	$spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,'User Name');
	$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,'Location');
	
	$rowcount++;
	
	
	
	//==============================
	
	while($row = oci_fetch_row($sql)){
		
		//$inspectionDetails = "select st.name,st.outlet_code,div.name,sale.name,usr.full_name,insp.inspection_date,insp.inspectiontime,st.location
		//FROM inspections insp, stations st, divisions div, sales_areas sale, users usr, salesarea_station sale_st
		//WHERE insp.stationid = st.id AND sale_st.station_id = st.id AND sale.id = sale_st.salesarea_id
		//	AND sale.division_id = div.id AND usr.id = insp.inspectedby AND insp.inspection_id = $row[0]";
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
		//if division filter is set
		if(isset($division) && $division != null){
		$inspectionDetails = $inspectionDetails." and div.id = $division ";
		}
		
		//if sales area filter is set
		if(isset($sales_area) && $sales_area != null){
			$inspectionDetails = $inspectionDetails." and sale.id = $sales_area ";
		}
			
		//$sqlInspectionDetails = oci_parse($conn, $inspectionDetails);
		//$resInspectionDetails = oci_execute($sqlInspectionDetails);
		//while($row2 = oci_fetch_row($sqlInspectionDetails)){
		
	        $spreadsheet->getActiveSheet()->SetCellValue('A'.$rowcount,$rowfullname[0]);   	
			$spreadsheet->getActiveSheet()->SetCellValue('B'.$rowcount,$row[9]);
			$spreadsheet->getActiveSheet()->SetCellValue('C'.$rowcount,$row[4]);
			$spreadsheet->getActiveSheet()->SetCellValue('D'.$rowcount,$row[5]);
			$spreadsheet->getActiveSheet()->SetCellValue('E'.$rowcount,date("d-m-Y", strtotime($row[1]))." ".$row[2]);
			$spreadsheet->getActiveSheet()->SetCellValue('F'.$rowcount,$rowSalesarea[1]);
			$spreadsheet->getActiveSheet()->SetCellValue('G'.$rowcount,$rowSalesarea[0]);
			
			

			
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':G'.$rowcount)->applyFromArray($BStyle);
			$spreadsheet->getActiveSheet()->getStyle('A'.$rowcount.':G'.$rowcount)->applyFromArray($BiStyle);
			
			$rowcount++;
		//}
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
$email->Subject   = 'Login Summaries Report';
$email->Body      = 'PFA';
$email->AddAddress( $to );

$email->addStringAttachment($data, 'Login_Summaries_Report.xls' );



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

