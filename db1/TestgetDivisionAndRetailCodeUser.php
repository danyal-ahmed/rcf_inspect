<?php
$db = "//172.16.28.29:1521/ORA11G" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
	$retailcode_option = $_POST['retail_code_option'];
	$dataArray = array();	
	
	// selects division assignd to the salesarea
	$sql_user_id = oci_parse($conn, "select distinct user_id from user_station where is_deleted=0 and 
	station_id IN (select id from stations where outlet_code='$retailcode_option' and is_deleted = 0)");
    $res_user_id= oci_execute($sql_user_id);
	
	while($row = oci_fetch_row($sql_user_id)){
	
		$sql_user_name = oci_parse($conn, "select id,full_name from users where id=$row[0] and is_deleted=0");
		$res_user_name= oci_execute($sql_user_name);
		$row1 = oci_fetch_row($sql_user_name);
		
		$data = array("user_id"=>$row1[0],"user_name"=>$row1[1]);
		array_push($dataArray, $data);
	} 
	
	echo json_encode($dataArray);
?>
