<?php
session_start();
$user_id = $_SESSION['user_id'];
$role = strtoupper($_SESSION['role']);

$db = "//172.16.28.29:1521/ORA11G" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
 //get department id
 $sql = oci_parse($conn, "select DEPARTMENT_ID from DEPARTMENTS where DEPARTMENT_NAME='RCF'");
 $res = oci_execute($sql);
 $department = oci_fetch_assoc($sql);

	$retailcode_option = $_POST['retail_code_option'];
	if(isset($_POST['multiple']) && $_POST['multiple'] == 1){
		$retailcode_option = implode("','",$retailcode_option);
	}

	$dataArray = array();	
	
	if ($role == 'DIVISIONAL ENGINEER') {
		$sql_user_id = oci_parse($conn, "select distinct u.id,u.full_name from users u where u.is_deleted=0 and u.deactivate_status=0 and id=$user_id");
	}
	else 
	{
	// selects division assignd to the salesarea
	$sql_user_id = oci_parse($conn, "select distinct user_id from user_station where is_deleted=0 and 
	station_id IN (select id from stations where outlet_code in ('$retailcode_option') and is_deleted = 0)");
	}
    $res_user_id= oci_execute($sql_user_id);
	
	while($row = oci_fetch_row($sql_user_id)){
	
		$sql_user_name = oci_parse($conn, "select id,full_name from users where id=$row[0] and is_deleted=0 and DEACTIVATE_STATUS=0 and department_id=" . $department['DEPARTMENT_ID'] . "");
		$res_user_name= oci_execute($sql_user_name);
		$row1 = oci_fetch_row($sql_user_name);

		if(!empty($row1)){
		$data = array("user_id"=>$row1[0],"user_name"=>$row1[1]);
		array_push($dataArray, $data);
		}
	} 
	
	echo json_encode($dataArray);
?>
