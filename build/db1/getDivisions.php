<?php
$db = "(DESCRIPTION=(ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = 172.16.4.197)(PORT = 1521)))(CONNECT_DATA=(SID=ORA11G)))" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = OCIError();
	echo "Connection failed" . $err[text];
}
	$dataArray = array();	
	
	$sql_division_name = oci_parse($conn, "select id,name from divisions where is_deleted=0");
    $res_division_name= oci_execute($sql_division_name);
	
	while($row = oci_fetch_row($sql_division_name)){
		
		$data = array("division_id"=>$row[0],"division_name"=>$row[1]);
		array_push($dataArray, $data);
	} 
	
	echo json_encode($dataArray);
?>
