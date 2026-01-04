<?php
        $db = "//172.16.28.29:1521/ORA11G" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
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
