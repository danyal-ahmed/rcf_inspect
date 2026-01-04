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

	$division_id = $_POST['division_value'];
	
	$sql = oci_parse($conn, "SELECT * from sales_areas where division_id=$division_id");
	$result = oci_execute($sql);

	while($row = oci_fetch_row($sql)){
		$data = array("id"=>$row[0],"name"=>$row[1]);
		array_push($dataArray, $data);
	}

	echo json_encode($dataArray);

?>
