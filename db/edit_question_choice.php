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
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Edit General Question Choice',:user_id,CURRENT_TIMESTAMP,0,'General Questions')");			
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs);
	
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

$id=$_POST['id'];
$general_question_id=$_POST['general_question'];
$choice_name=$_POST['choice_name'];

$sql1 = oci_parse($conn, "select * from general_question_choices where general_question_id = $general_question_id and
choice_name='$choice_name' and general_question_choice_id!=$id and is_deleted=0");
$res1 = oci_execute($sql1);
$row1 = oci_fetch_row($sql1);

if($row1[0]==''){
$sql = oci_parse($conn, "update general_question_choices set general_question_id = '$general_question_id',
choice_name='$choice_name',update_date=CURRENT_DATE,updated_by=$user_id where general_question_choice_id=$id");
$res = oci_execute($sql);
}

if($res){
	echo "Success";
}
else{
	echo "Failed";
}

?>
