<?php
session_start();

if(isset($_POST['submit'])){

$db = "//172.16.28.29:1521/ORA11G";

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
	$user_id = $_SESSION['user_id'];
	
    $sql_id1 = oci_parse($conn, "select max(id) from logs");			
	$res_id1 = oci_execute($sql_id1);
	$row_id1 = oci_fetch_row($sql_id1);
	$id = $row_id1[0]+1;
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Add New Question Choice',:user_id,CURRENT_TIMESTAMP,0,'General Questions')");			
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs);
	
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

$general_question_id=$_POST['general_question'];
$choice_name=$_POST['choice_name'];

foreach($choice_name as $key => $value){
	$sql = oci_parse($conn, "INSERT INTO general_question_choices (general_question_id,choice_name,creation_date,created_by) 
	VALUES 
	(:general_question_id,:choice_name,CURRENT_DATE,:user_id)");
	oci_bind_by_name($sql, ':general_question_id', $general_question_id);
	oci_bind_by_name($sql, ':choice_name', $value);
	oci_bind_by_name($sql, ':user_id', $user_id);
	$res = oci_execute($sql);
}

if($res){
	echo "Success";
}
else{
	echo "Failed";
}

}

?>
