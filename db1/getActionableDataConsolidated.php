<?php
$db = "//172.16.28.29:1521/ORA11G" ;
session_start();

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
 
$dataArray = array();

$user_id=null; $from_date=null; $to_date=null; $division=null; $sales_area=null; $station=null; $outlet_code=null;

if(isset($_POST['username_option1']) && $_POST['username_option1'] != null && $_POST['username_option1'] != "" && $_POST['username_option1'] != "Select" ) // if user filter is set
{
	$user_id = $_POST['username_option1'];
}

if(isset($_POST['station_option1']) && $_POST['station_option1'] != null && $_POST['station_option1'] != "" && $_POST['station_option1'] != "Select" ) // if station filter is set
{
	$station = $_POST['station_option1'];
}

if(isset($_POST['retail_code_option1'])  && $_POST['retail_code_option1'] != null && $_POST['retail_code_option1'] != "" && $_POST['retail_code_option1'] != "Select" ) // if outlet_code filter is set
{
	$outlet_code = $_POST['retail_code_option1'];
}

if(isset($_POST['division_option1'])  && $_POST['division_option1'] != null && $_POST['division_option1'] != "" && $_POST['division_option1'] != "Select" ) // if division filter is set
{
	$division = $_POST['division_option1'];
}

if(isset($_POST['sales_area_option1'])  && $_POST['sales_area_option1'] != null && $_POST['sales_area_option1'] != "" && $_POST['sales_area_option1'] != "Select" ) // if sales_area filter is set
{
	$sales_area = $_POST['sales_area_option1'];
}

if(isset($_POST['fromDate'])  && $_POST['fromDate'] != null && $_POST['fromDate'] != "" ) // if sales_area filter is set
{
	$from_date = $_POST['fromDate'];
}

if(isset($_POST['toDate'])  && $_POST['toDate'] != null && $_POST['toDate'] != "" ) // if sales_area filter is set
{
	$to_date = $_POST['toDate'];
}

$query = "select count(*) from stations s, inspections i, sales_areas sa, salesarea_station ss, divisions d where i.stationid = s.id and s.id = ss.station_id and ss.salesarea_id = sa.id and sa.division_id = d.id and i.is_deleted=0 and i.deactivate_status=0";
$query1 = "select distinct s.name from stations s, inspections i, sales_areas sa, salesarea_station ss, divisions d where i.stationid = s.id and s.id = ss.station_id and ss.salesarea_id = sa.id and sa.division_id = d.id and i.is_deleted=0 and i.deactivate_status=0";
$query_hse_safe = "select distinct inspection_id from inspections where is_deleted=0" ;
$query_PageDetail = "select * from inspections where is_deleted=0" ;

// if inspections are to be fetched for a spacific user
if(isset($user_id) && $user_id != null){
	$query = $query." and i.inspectedby = '$user_id' ";
	$query1 = $query1." and i.inspectedby = '$user_id' ";
	$query_hse_safe = $query_hse_safe." and inspectedby = '$user_id' ";
	$query_PageDetail = $query_PageDetail." and inspectedby = '$user_id' ";
}

// if inspections are to be fetched for a spacific station
if(isset($station) && $station != null){
	$query = $query." and i.stationid = $station ";
	$query1 = $query1." and i.stationid = $station ";
	$query_hse_safe = $query_hse_safe." and stationid = $station ";
	
}

// if inspections are to be fetched for a spacific date range
if(isset($from_date) && $from_date != null && isset($to_date) && $to_date != null){

	// dates format conversion
	$newFromDate = date('d-M-Y',strtotime($from_date));
	$newToDate = date('d-M-Y', strtotime($to_date));
	$query = $query." and i.inspection_date between '$newFromDate' and '$newToDate' ";
	$query1 = $query1." and i.inspection_date between '$newFromDate' and '$newToDate' ";
	$query_hse_safe = $query_hse_safe." and inspection_date between '$newFromDate' and '$newToDate'";
	
	
	}
	
//if retails code of station is set
if(isset($outlet_code) && $outlet_code != null){
	$query = $query." and s.outlet_code = '$outlet_code' ";
	$query1 = $query1." and s.outlet_code = '$outlet_code' ";
	$query_hse_safe = $query_hse_safe." and stationid IN (select id from stations where outlet_code = '$outlet_code' ) ";
	
}

//if sales area filter is set
if(isset($sales_area) && $sales_area != null){
	$query = $query." and sa.id = '$sales_area' ";
	$query1 = $query1." and sa.id = '$sales_area' ";
	$query_hse_safe = $query_hse_safe." and stationid IN (select station_id from salesarea_station where salesarea_id = $sales_area ) ";
	
}

//if division filter is set
if(isset($division) && $division != null){
	$query = $query." and d.id = '$division' ";
	$query1 = $query1." and d.id = '$division' ";
	$query_hse_safe = $query_hse_safe." and stationid IN (select station_id from salesarea_station where salesarea_id IN 
	                    (
						select id from sales_areas where division_id = $division 
						) 
					) ";
}

$sql = oci_parse($conn, $query);
$res = oci_execute($sql);
$row = oci_fetch_row($sql);
$totalInspections = $row[0];

$totalOutlets=0;

$sqloutlet = oci_parse($conn, $query1);
$resoutlet = oci_execute($sqloutlet);
while($rowoutlet = oci_fetch_row($sqloutlet)){
$totalOutlets++;
}

$_SESSION['inspection_qry']=$query_hse_safe;

$query_hse_safe1 = "select count(*) from hsedata where survey_result = 'SAFE' and inspection_id IN ($query_hse_safe)";
$query_hse_usafe = "select count(*) from hsedata where survey_result = 'UNSAFE' and inspection_id IN ($query_hse_safe)";

$query_fSurvey1 = "select count(*) from forecourtdata where survey_result = 'GOOD' and inspection_id IN ($query_hse_safe)";
$query_fSurvey2 = "select count(*) from forecourtdata where survey_result = 'AVERAGE' and inspection_id IN ($query_hse_safe)";
$query_fSurvey3 = "select count(*) from forecourtdata where survey_result = 'BELOW AVERAGE' and inspection_id IN ($query_hse_safe)";


$query_tnk_flush = "select count(id) from tanksreadings where flush = 1 and inspection_id IN ($query_hse_safe)"; //tank_id IN (select id from tanks where station_id IN (select station_id from calculation where inspection_id IN ($query_hse_safe)))";
//$query_tnk_flush = "select count(tank_id) from tanksreadings
 // inner join inspections ON tanksreadings.inspection_id = inspections.inspection_id
 // WHERE tanksreadings.flush = 1 and inspections.inspection_id IN(".$inspec_qry.")";

 
$query_tot_prod = "select  count( distinct product_id) from calculation where inspection_id IN ($query_hse_safe)";

$query_tot_nozz = "select count(id) from nozzles where tank_id IN (select id from tanks where station_id IN (select station_id from calculation where inspection_id IN ($query_hse_safe)))";
//$query_tot_nozz = "select count(id) from nozzles 
//inner join tanksreadings ON tanksreadings.inspection_id = inspections.inspection_id
//inner join tanks ON tanksreadings.tank_id = tanks.id
//inner join nozzles ON tanks.id = nozzles.tank_id
//where inspection_id IN ($query_hse_safe)))";


$query_defected = "select count(id) from nozzlesreadings where defected = 1 and inspection_id IN ($query_hse_safe)";
//$query_defected = "select count(nozzle_id) from nozzlesreadings where defected = 1 and  inspection_id IN ($query_hse_safe))))";


$query_reset = "select count(id) from nozzlesreadings where reset = 1 and inspection_id IN ($query_hse_safe)";
//$query_reset = "select count(nozzle_id) from nozzlesreadings where reset = 1 and  inspection_id IN ($query_hse_safe))))";


//////////////////////////////////////////////////////////


$query1 = "select i.inspection_id from stations s, inspections i, sales_areas sa, salesarea_station ss, divisions d where i.stationid = s.id and s.id = ss.station_id and ss.salesarea_id = sa.id and sa.division_id = d.id and i.is_deleted=0 and i.deactivate_status=0";

if(isset($user_id) && $user_id != null){
	$query1 = $query1." and i.inspectedby = '$user_id' ";
}

if(isset($station) && $station != null){
	$query1 = $query1." and i.stationid = $station ";
}

if(isset($from_date) && $from_date != null && isset($to_date) && $to_date != null){

	$newFromDate = date('d-M-Y',strtotime($from_date));
	$newToDate = date('d-M-Y', strtotime($to_date));
	$query1 = $query1." and i.inspection_date between '$newFromDate' and '$newToDate' ";
}

if(isset($outlet_code) && $outlet_code != null){
	$query1 = $query1." and s.outlet_code = '$outlet_code' ";
}

if(isset($sales_area) && $sales_area != null){
	$query1 = $query1." and sa.id = '$sales_area' ";
}

if(isset($division) && $division != null){
	$query1 = $query1." and d.id = '$division' ";
}

$totalHseSafe = 0;
$totalHseuSafe = 0;
$tot_gain = 0;
$totalloss = 0;

$gainlossdeviation = oci_parse($connect, "select value from gainlossdeviation where id=1");
$resgainlossdeviation = oci_execute($gainlossdeviation);
$rowgainlossdeviation = oci_fetch_row($gainlossdeviation);

// stock Gain
$query_stk_gain = "select * from calculation where col_result >= 0 and inspection_id IN ($query1)";

$sql_gain = oci_parse($conn, $query_stk_gain);
$res_gain = oci_execute($sql_gain);	
while($row_gain = oci_fetch_array($sql_gain)){
	$b = $row_gain['COL_B'];
	$b_result = ($b) * ($rowgainlossdeviation[0]);
	if($row_gain['COL_RESULT'] > $b_result){
		$tot_gain++;
	}
}
//$tot_gain = $row_gain[0];

// stock Loss
$query_stk_loss = "select * from calculation where col_result < 0 and inspection_id IN ($query1)";
$sql_loss = oci_parse($conn, $query_stk_loss);
$res_loss = oci_execute($sql_loss);	
while($row_loss = oci_fetch_array($sql_loss)){
	$b = $row_loss['COL_B'];
	$b_result = ($b) * ($rowgainlossdeviation[0]);
	if($row_loss['COL_RESULT'] < $b_result){
		$totalloss++;
	}	
}
//$totalloss = $row_loss[0];

$_SESSION['inspection_query']=$query1; 

$sql = oci_parse($conn, $query1);
$res = oci_execute($sql);
while($row = oci_fetch_row($sql)){

	$query_safe = "select * from hsedata where survey_result = 'SAFE' and inspection_id = $row[0]";
	$query_safe = oci_parse($conn, $query_safe);
	$res_safe = oci_execute($query_safe);
	$row_safe = oci_fetch_row($query_safe);
	if($row_safe[0] != '' || $row_safe[0] != null){
		$totalHseSafe = $totalHseSafe+1;
	}
	
	$query_unsafe = "select * from hsedata where survey_result = 'UNSAFE' and inspection_id = $row[0]";
	$query_unsafe = oci_parse($conn, $query_unsafe);
	$res_unsafe = oci_execute($query_unsafe);
	$row_unsafe = oci_fetch_row($query_unsafe);
	if($row_unsafe[0] != '' || $row_unsafe[0] != null){
		$totalHseuSafe = $totalHseuSafe+1;
	}
	
}


// ForeSurvey
$sql_fSurvey1 = oci_parse($conn, $query_fSurvey1);
$res_fSurvey1 = oci_execute($sql_fSurvey1);

$row_fSurvey1 = oci_fetch_row($sql_fSurvey1);
$totalfSurvey1 = $row_fSurvey1[0];


$sql_fSurvey2 = oci_parse($conn, $query_fSurvey2);
$res_fSurvey2 = oci_execute($sql_fSurvey2);

$row_fSurvey2 = oci_fetch_row($sql_fSurvey2);
$totalfSurvey2 = $row_fSurvey2[0];


$sql_fSurvey3 = oci_parse($conn, $query_fSurvey3);
$res_fSurvey3 = oci_execute($sql_fSurvey3);

$row_fSurvey3 = oci_fetch_row($sql_fSurvey3);
$totalfSurvey3 = $row_fSurvey3[0];


// tank flush  
$sql_flush = oci_parse($conn, $query_tnk_flush);
$res_flush = oci_execute($sql_flush);

$row_flush = oci_fetch_row($sql_flush);
$totalflush = $row_flush[0];

// Tot products  
$sql_prod = oci_parse($conn, $query_tot_prod);
$res_prod = oci_execute($sql_prod);

$row_prod = oci_fetch_row($sql_prod);
$totalprod = $row_prod[0];

// Tot nozzle  
$sql_nozz = oci_parse($conn, $query_tot_nozz);
$res_nozz = oci_execute($sql_nozz);

$row_nozz = oci_fetch_row($sql_nozz);
$totalnozz = $row_nozz[0];

// Tot defected nozzle  
$sql_defect = oci_parse($conn, $query_defected);
$res_defect = oci_execute($sql_defect);

$row_defect = oci_fetch_row($sql_defect);
$totaldefect = $row_defect[0];

// reset  
$sql_reset = oci_parse($conn, $query_reset);
$res_reset = oci_execute($sql_reset);

$row_reset = oci_fetch_row($sql_reset);
$totalreset = $row_reset[0];

$_SESSION["rowcount_safe"] = $totalHseSafe;
$_SESSION["rowcount_unsafe"] = $totalHseuSafe;
$_SESSION["rowcount_good"] = $totalfSurvey1;
$_SESSION["rowcount_average"] = $totalfSurvey2;
$_SESSION["rowcount_belowavg"] = $totalfSurvey3;	
$_SESSION["rowcount_tank_flush"] = $totalflush;	
$_SESSION["rowcount_defected_nozzle"] = $totaldefect;	
$_SESSION["rowcount_reset_nozzle"] = $totalreset;	
$_SESSION["rowcount_product"] = $totalprod;	
$_SESSION["rowcount_nozzle"] = $totalnozz;	
$_SESSION["inspections_count"] = $totalInspections;	
$_SESSION["outlets_count"] = $totalOutlets;	
$_SESSION["rowcount_totalgain"] = $tot_gain;
$_SESSION["rowcount_totalloss"] = $totalloss;
$_SESSION["from_date"] = $from_date;
$_SESSION["to_date"] = $to_date;


$data = array("totalInspections"=>$totalInspections, "totalOutlets"=>$totalOutlets, "totalHseSafe"=>$totalHseSafe, "totalHseuSafe"=>$totalHseuSafe, "totalfSurvey1"=>$totalfSurvey1, "totalfSurvey2"=>$totalfSurvey2, "totalfSurvey3"=>$totalfSurvey3 , "totalgain"=>$tot_gain , "totalloss"=>$totalloss , "totalflush"=>$totalflush , "totalprod"=>$totalprod , "totalnozz"=>$totalnozz , "totaldefect"=>$totaldefect , "totalreset"=>$totalreset);
array_push($dataArray, $data);
echo json_encode($dataArray);


?>
