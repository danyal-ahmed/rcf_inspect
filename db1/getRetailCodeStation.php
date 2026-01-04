<?php
$db = "//172.16.28.29:1521/ORA11G" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
} 
	$outlet_code = $_POST['retailcode_option'];
	if(isset($_POST['multiple']) && $_POST['multiple'] == 1){
		$outlet_code = implode("','",$outlet_code);
	}
	$report_type = $_POST['report_type'];
	if($report_type == 'UC') { 
		$report_type = " status = '$report_type' ";
	}elseif($report_type == 'FIR') { 
		$report_type = " status is NULL ";
	}

	$dataArray = array();	
	$sql = oci_parse($conn, "select id,name from stations where outlet_code in ( '$outlet_code' ) and is_deleted=0 and $report_type ");
    $res = oci_execute($sql);
	
	while($row = oci_fetch_row($sql)){
		$data = array("station_id"=>$row[0],"station_name"=>$row[1]);
		array_push($dataArray, $data);
	}
	
	echo json_encode($dataArray);
?>
