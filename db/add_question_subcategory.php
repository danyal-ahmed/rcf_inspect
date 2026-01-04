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
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Add New Question SubCategory',:user_id,CURRENT_TIMESTAMP,0,'General Questions')");			
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs);
	
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

$category_id=$_POST['category_id'];
$name=$_POST['subcategory_name'];
$name = strtoupper($name);
$date_range_status=$_POST['date_range_status'];

$sql1 = oci_parse($conn, "select * from question_pool_subcategory where subcategory_name='$name' and question_pool_category_id = '$category_id' and is_deleted=0");
$res1 = oci_execute($sql1);
$row1=oci_fetch_row($sql1);

if($row1[0]==''){
	$sql = oci_parse($conn, "INSERT INTO question_pool_subcategory (subcategory_name,question_pool_category_id,date_range_status,
	creation_date,created_by) VALUES 
	(:name,:category_id,:date_range_status,CURRENT_DATE,:user_id)");
	oci_bind_by_name($sql, ':name', $name);
	oci_bind_by_name($sql, ':category_id', $category_id);
	oci_bind_by_name($sql, ':date_range_status', $date_range_status);
	oci_bind_by_name($sql, ':user_id', $user_id);
	$res = oci_execute($sql);
		echo "Success";
}
else{
	echo "Failed";
}

?>
