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
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Edit General Question',:user_id,CURRENT_TIMESTAMP,0,'General Questions')");			
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs);
	
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

$id=$_POST['id'];
$question_subcategory_id=$_POST['question_subcategory'];
$question_name=$_POST['question_name'];
$question_type=$_POST['question_type'];
$risk=$_POST['riskStatusValue']; 
$fixed_weightage=$_POST['question_fixed_percentage'];
$question_order= $_POST['question_order'];
$question_remarks= $_POST['question_remarks'];
$acceptance_criteria= $_POST['acceptance_criteria'];

// get the main category id
$sql2 = oci_parse($conn, "select * from question_pool_subcategory where question_pool_subcategory_id = '".$question_subcategory_id."' ");			
$res2 = oci_execute($sql2);
$row2 = oci_fetch_array($sql2);
$question_pool_category_id = $row2['QUESTION_POOL_CATEGORY_ID'];


//APPROVAL AND NOC CATEGORY
if($question_pool_category_id == 45)
{

	$sql1 = oci_parse($conn, "select * from general_questions where question_pool_subcategory_id=$question_subcategory_id 
	and sequence_order='$question_order' and general_question_id != $id and is_disabled=0");
	$res1 = oci_execute($sql1);
	$row1=oci_fetch_row($sql1);

	if($row1[0]==''){
		$sql = oci_parse($conn, "update general_questions set question_pool_subcategory_id = $question_subcategory_id,
		question_name='$question_name',question_type='$question_type',risk='$risk',
		update_date=CURRENT_DATE,updated_by=$user_id,sequence_order=$question_order where general_question_id=$id");
		$res01 = oci_execute($sql);

		if($res01){
			echo "Success";
		}
		else{
			echo "Failed";
		}
	
	}
	else
	{
		echo "Failed Order";
	}

}
//CIVIL WORKS SUBCATEGORY
else if($question_pool_category_id == 43)
{

	$sql = oci_parse($conn, "update general_questions set question_pool_subcategory_id = $question_subcategory_id,
	question_name='$question_name',question_type='$question_type',risk='$risk',
	update_date=CURRENT_DATE,updated_by=$user_id,fixed_weightage=$fixed_weightage,question_remarks='$question_remarks',acceptance_criteria='$acceptance_criteria',sequence_order=$question_order where general_question_id=$id");
	$res02 = oci_execute($sql);
	
	if($res02){
		echo "Success";
	}
	else{
		echo "Failed";
	}

}
//OTHER SUBCATEGORIES
else
{
	$sql = oci_parse($conn, "update general_questions set question_pool_subcategory_id = $question_subcategory_id,
	question_name='$question_name',question_type='$question_type',risk='$risk',
	update_date=CURRENT_DATE,updated_by=$user_id,question_remarks='$question_remarks',acceptance_criteria='$acceptance_criteria',sequence_order=$question_order where general_question_id=$id");
	$res03 = oci_execute($sql);
	
	if($res03){
		echo "Success"; 
	}
	else{
		echo "Failed";
	}
}


?>
