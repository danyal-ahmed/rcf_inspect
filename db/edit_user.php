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
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Edit User',:user_id,CURRENT_TIMESTAMP,0,'Users')");			
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs);
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
 
    $user_name=$_POST['user_name'];
	$department_id=$_POST['department_id'];
    $full_name=$_POST['full_name'];
    $user_mode=$_POST['user_mode'];
    $contact=$_POST['contact'];
    $password=md5($_POST['password']);
    $role_id=$_POST['user_role'];
	$user_id = $_SESSION['userId'];
	$issuperadmin=$_POST['issuperadmin'];
    $isadmin=$_POST['isadmin'];
    $email=$_POST['email'];
    $passwordChange=$_POST['passwordChange'];
	$res = '';
	


	if($passwordChange == 0){
		$sql = oci_parse($conn, "Update users set user_name='$user_name',user_mode='$user_mode',contact='$contact',full_name='$full_name',
		role_id=$role_id,department_id=$department_id,issuperadmin=$issuperadmin,isadmin=$isadmin,email='$email' where id=$user_id");
		$res = oci_execute($sql);
	}else if($passwordChange == 1){
		$sql = oci_parse($conn, "Update users set user_name='$user_name',user_mode='$user_mode',contact='$contact',password='$password',full_name='$full_name',
		role_id=$role_id,department_id=$department_id,issuperadmin=$issuperadmin,isadmin=$isadmin,email='$email' where id=$user_id");
		$res = oci_execute($sql);
	}
    if($res){
		/* $_SESSION['issuperadmin'] = $issuperadmin;
		$_SESSION['isadmin'] = $isadmin; */
        echo "Success";
    }
	else{
        echo "Failed";
    }

?>
