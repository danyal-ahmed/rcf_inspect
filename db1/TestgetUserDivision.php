<?php
$db = "//172.16.28.29:1521/ORA11G" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
	$user_id = $_POST['user_name1_option'];
	$dataArray = array();	
  
	$sql_division_details = oci_parse($conn, "select id,name from divisions where id IN 
	(select division_id from user_division where user_id=$user_id and is_deleted=0)
	and is_deleted=0 order by name asc");
	$res_division_details= oci_execute($sql_division_details);
	while($row2 = oci_fetch_row($sql_division_details))
	{	
		$data = array("division_id"=>$row2[0],"division_name"=>$row2[1]);
		array_push($dataArray, $data);
	} 
	
	echo json_encode($dataArray);
?>
