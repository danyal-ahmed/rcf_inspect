<?php
$db = "//172.16.28.29:1521/ORA11G" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
	$station_id = $_POST['station_option'];
	$salesarea_option = $_POST['sales_area_option'];
	$dataArray = array();	

	
	$sql_user_name = oci_parse($conn, "select id,full_name from users where id IN
		(select distinct user_id from user_station where station_id=$station_id and is_deleted=0
		and user_id IN 
			(select user_id from salesarea_user where salesarea_id = $salesarea_option and is_deleted=0)
		)
	and is_deleted=0");
	$res_user_name= oci_execute($sql_user_name);
	
	while($row1 = oci_fetch_row($sql_user_name))
	{
		$data = array("user_id"=>$row1[0],"user_name"=>$row1[1]);
		array_push($dataArray, $data);
	} 
	
	echo json_encode($dataArray);
?>
