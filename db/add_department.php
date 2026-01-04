<?php
session_start();
$db = "//172.16.28.29:1521/ORA11G";

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
	$user_id = $_SESSION['user_id'];
	
    $sql_id1 = oci_parse($conn, "select max(id) from logs");			
	$res_id1 = oci_execute($sql_id1);
	$row_id1 = oci_fetch_row($sql_id1);
	$id = $row_id1[0]+1;
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Add New Department',:user_id,CURRENT_TIMESTAMP,0,'Departments')");			
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs);
	
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

$name=$_POST['dept_name'];
$name = strtoupper($name);

$sql1 = oci_parse($conn, "select department_id from departments where department_name='$name' and is_deleted=0");
$res1 = oci_execute($sql1);
$row1=oci_fetch_row($sql1);

if(empty($row1[0])){
	$sql = oci_parse($conn, "INSERT INTO departments (department_name,creation_date,created_by) VALUES 
	(:name,CURRENT_DATE,:user_id)");
	oci_bind_by_name($sql, ':name', $name);
	oci_bind_by_name($sql, ':user_id', $user_id);
	$res = oci_execute($sql);
		echo "Success";
}
else{
	echo "Failed";
}

?>
