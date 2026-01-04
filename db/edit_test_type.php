<?php
$db = "//172.16.28.29:1521/ORA11G";


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
	session_start();
	
	$user_id = $_SESSION['user_id'];
	
    $sql_id1 = oci_parse($conn, "select max(id) from logs");			
	$res_id1 = oci_execute($sql_id1);
	$row_id1 = oci_fetch_row($sql_id1);
	$id = $row_id1[0]+1;
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Edit Department',:user_id,CURRENT_TIMESTAMP,0,'Departments')");			
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs);
	
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
 
	$id=$_POST['id'];
    $test_type=$_POST['test_type'];
	$name = strtoupper($test_type);
	
	$sql = oci_parse($conn, "select * from van_test_type where test_name='$name' and is_deleted=0 and van_test_type_id!=$id");
    $res = oci_execute($sql);
	$row=oci_fetch_row($sql);
	
	if($row[0]==''){
		$sql1 = oci_parse($conn, "update van_test_type set test_name='$name' where van_test_type_id=$id");
		$res1 = oci_execute($sql1);      
    }
	if($res1){
		echo "Success";
	}
	else{
        echo "Failed";
    }

?>
