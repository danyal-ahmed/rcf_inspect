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
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Add New Question',:user_id,CURRENT_TIMESTAMP,0,'General Questions')");			
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs);
	 
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

$question_subcategory_id=$_POST['question_subcategory'];
$question_name=$_POST['question_name'];
$question_type=$_POST['question_type'];
$risk=$_POST['riskStatusValue'];
$fixed_weightage=$_POST['question_fixed_percentage'];
$question_order= $_POST['question_order'];
$question_remarks=$_POST['question_remarks'];
$acceptance_criteria=$_POST['acceptance_criteria'];


// get the main category id
$sql2 = oci_parse($conn, "select * from question_pool_subcategory where question_pool_subcategory_id = '".$question_subcategory_id."' ");			
$res2 = oci_execute($sql2);
$row2 = oci_fetch_array($sql2);
$question_pool_category_id = $row2['QUESTION_POOL_CATEGORY_ID'];

//APPROVAL AND NOC CATEGORY
if($question_pool_category_id == 45)
{
	$sql1 = oci_parse($conn, "select * from general_questions where question_pool_subcategory_id=$question_subcategory_id 
	and sequence_order='$question_order' and is_disabled=0");
	$res1 = oci_execute($sql1);
	$row1=oci_fetch_row($sql1);

	if($row1[0]==''){
		$sql = oci_parse($conn, "INSERT INTO general_questions (question_pool_subcategory_id,question_name,question_type,
		risk,creation_date,created_by,fixed_weightage,sequence_order,question_remarks,acceptance_criteria) VALUES 
		(:question_subcategory_id,:question_name,:question_type,:risk,CURRENT_DATE,:user_id,:fixed_weightage,:sequence_order,:question_remarks,:acceptance_criteria)");
		oci_bind_by_name($sql, ':question_subcategory_id', $question_subcategory_id);
		oci_bind_by_name($sql, ':question_name', $question_name);
		oci_bind_by_name($sql, ':question_type', $question_type);
		oci_bind_by_name($sql, ':risk', $risk);
		oci_bind_by_name($sql, ':user_id', $user_id);
		oci_bind_by_name($sql, ':fixed_weightage', $fixed_weightage);
		oci_bind_by_name($sql, ':sequence_order', $question_order);
		oci_bind_by_name($sql, ':question_remarks', $question_remarks);
		oci_bind_by_name($sql, ':acceptance_criteria', $acceptance_criteria);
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
else
{

	$sql1 = oci_parse($conn, "select * from general_questions where question_pool_subcategory_id=$question_subcategory_id 
	and question_name='$question_name' and question_type='$question_type' and is_disabled=0");
	$res1 = oci_execute($sql1);
	$row1=oci_fetch_row($sql1);

	if($row1[0]==''){
		$sql = oci_parse($conn, "INSERT INTO general_questions (question_pool_subcategory_id,question_name,question_type,
		risk,creation_date,created_by,fixed_weightage,question_remarks,acceptance_criteria) VALUES 
		(:question_subcategory_id,:question_name,:question_type,:risk,CURRENT_DATE,:user_id,:fixed_weightage,:question_remarks,:acceptance_criteria)");
		oci_bind_by_name($sql, ':question_subcategory_id', $question_subcategory_id);
		oci_bind_by_name($sql, ':question_name', $question_name);
		oci_bind_by_name($sql, ':question_type', $question_type);
		oci_bind_by_name($sql, ':risk', $risk);
		oci_bind_by_name($sql, ':user_id', $user_id);
		oci_bind_by_name($sql, ':fixed_weightage', $fixed_weightage);
		oci_bind_by_name($sql, ':question_remarks', $question_remarks);
		oci_bind_by_name($sql, ':acceptance_criteria', $acceptance_criteria);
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
