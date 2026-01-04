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
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Edit Question SubCategory',:user_id,CURRENT_TIMESTAMP,0,'General Questions')");			
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs);
	
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

$id=$_POST['id'];
$category_id=$_POST['category_id'];
$name=$_POST['subcategory_name'];
$name = strtoupper($name);
$date_range_status=$_POST['date_range_status'];

$sql1 = oci_parse($conn, "select * from question_pool_subcategory where subcategory_name='$name' and 
question_pool_category_id=$category_id and is_deleted=0 and question_pool_subcategory_id!=$id");
$res1 = oci_execute($sql1);
$row1=oci_fetch_row($sql1);

if($row1[0]==''){
	$sql = oci_parse($conn, "update question_pool_subcategory set subcategory_name='$name',
	question_pool_category_id=$category_id,date_range_status=$date_range_status,update_date=CURRENT_DATE,updated_by=$user_id 
	where question_pool_subcategory_id=$id");
	$res = oci_execute($sql);		
}
if($res){
	echo "Success";
}
else{
	echo "Failed";
}

?>
