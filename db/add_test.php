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
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Add New Test',:user_id,CURRENT_TIMESTAMP,0,'Tests')");			
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs);
	
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

$test_type_id=$_POST['test_type'];
$product_id=$_POST['product'];
$test_name=$_POST['test_name'];
$test_method=$_POST['test_method'];
$benchmark_value1=$_POST['benchmark_value1'];
$benchmark_value2=$_POST['benchmark_value2'];
$accepted_difference=$_POST['accepted_difference'];
$observation=$_POST['observation'];

$sql = oci_parse($conn, "INSERT INTO van_tests (van_test_type_id,product_id,test_name,test_method,
benchmark_value1,benchmark_value2,accepted_difference,observation,creation_date,created_by) VALUES 
(:test_type_id,:product_id,:test_name,:test_method,:benchmark_value1,:benchmark_value2,:accepted_difference,
:observation,CURRENT_DATE,:user_id)");
oci_bind_by_name($sql, ':test_type_id', $test_type_id);
oci_bind_by_name($sql, ':product_id', $product_id);
oci_bind_by_name($sql, ':test_name', $test_name);
oci_bind_by_name($sql, ':test_method', $test_method);
oci_bind_by_name($sql, ':benchmark_value1', $benchmark_value1);
oci_bind_by_name($sql, ':benchmark_value2', $benchmark_value2);
oci_bind_by_name($sql, ':accepted_difference', $accepted_difference);
oci_bind_by_name($sql, ':observation', $observation);
oci_bind_by_name($sql, ':user_id', $user_id);
$res = oci_execute($sql);

if($res){
	echo "Success";
}
else{
	echo "Failed";
}

?>
