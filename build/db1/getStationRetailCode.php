<?php
$db = "(DESCRIPTION=(ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = 172.16.4.197)(PORT = 1521)))(CONNECT_DATA=(SID=ORA11G)))" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = OCIError();
	echo "Connection failed" . $err[text];
}
 
	$station_id = $_POST['station_option'];
	
	$dataArray = array();
	
	$sql = oci_parse($conn, "select outlet_code from stations where id=$station_id and is_deleted=0");
    $res = oci_execute($sql);
	
	while($row = oci_fetch_row($sql)){
		$data = array("sap_code"=>$row[0]);
		array_push($dataArray, $data);
	}
	
	echo json_encode($dataArray);
?>
