<?php
$db = "//172.16.28.29:1521/ORA11G" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
	$salesarea_id = $_POST['sales_area_option'];
	$outlet_code = $_POST['retail_code_option'];
	$dataArray = array();	
	
	// selects division assignd to the salesarea
	$sql_user_id = oci_parse($conn, "select su.user_id from salesarea_user su, users usr where su.salesarea_id=$salesarea_id and su.is_deleted=0 and su.user_id = usr.id 
	and su.user_id IN (select user_id from user_station where is_deleted=0 AND station_id IN
							( select id from stations where is_deleted=0 AND outlet_code='$outlet_code')
						)  order by usr.full_name asc");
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
