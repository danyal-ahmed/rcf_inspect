<?php
$db = "//172.16.28.29:1521/ORA11G" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
	$salesarea_id = $_POST['salesarea_option'];
	$dataArray = array();	


	$sql_user_name = oci_parse($conn, "select id,full_name from users where id IN 
	(select user_id from salesarea_user where salesarea_id=$salesarea_id and is_deleted=0) and is_deleted=0 order by full_name asc");
	$res_user_name= oci_execute($sql_user_name);
	while($row1 = oci_fetch_row($sql_user_name))
	{
		$data = array("user_id"=>$row1[0],"user_name"=>$row1[1]);
		array_push($dataArray, $data);
	}
	 
	
	echo json_encode($dataArray);
?>
