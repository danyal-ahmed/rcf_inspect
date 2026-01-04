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
	if(isset($_POST['multiple']) && $_POST['multiple'] == 1){
		$salesarea_id = implode(',',$salesarea_id);
	}
	$dataArray = array();	
	
	// selects division assignd to the salesarea
	$sql_division_id = oci_parse($conn, "select division_id from sales_areas where id in ($salesarea_id) and is_deleted=0");
    $res_division_id= oci_execute($sql_division_id);
	
	while($row = oci_fetch_row($sql_division_id)){
	
		$sql_division_name = oci_parse($conn, "select id,name from divisions where id=$row[0] and is_deleted=0");
		$res_division_name= oci_execute($sql_division_name);
		$row1 = oci_fetch_row($sql_division_name);
		
		$data = array("division_id"=>$row1[0],"division_name"=>$row1[1]);
		array_push($dataArray, $data);
	} 
	
	echo json_encode($dataArray);
?>
