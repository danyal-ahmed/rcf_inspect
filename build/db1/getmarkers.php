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

	$sql = oci_parse($conn, "SELECT distinct(user_id) FROM userlocation");
	$result = oci_execute($sql);	
	
	while($row = oci_fetch_row($sql)){
		$user_id = $row[0];
		$sql1 = oci_parse($conn, "SELECT latitude,longitude,address FROM userlocation where user_id=$user_id");
		$result1 = oci_execute($sql1);
		
		while($row1 = oci_fetch_row($sql1)){
			$data = array("lat"=>$row1[0],"lng"=>$row1[1],"title"=>$row1[2]);
			array_push($dataArray, $data);
		}
	}
	echo json_encode($dataArray);
