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
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Add New User',:user_id,CURRENT_TIMESTAMP,0,'Users')");			
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs);
	
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
 
    $role_id=$_POST['user_role'];
    $department_id=$_POST['department_id'];
    $full_name=$_POST['full_name'];
    $user_name=$_POST['user_name'];
    $user_mode=$_POST['user_mode'];
    $contact=$_POST['contact'];
    $issuperadmin=$_POST['issuperadmin'];
    $isadmin=$_POST['isadmin'];
    $email=$_POST['email'];
    $password=md5($_POST['password']);

$sql_id = oci_parse($conn, "select max(id) from users");
oci_execute($sql_id);
$row_id=oci_fetch_row($sql_id);
$id=$row_id[0]+1;
	
	$sql1 = oci_parse($conn, "select id from users where user_name='$user_name' and is_deleted=0");
    $res1 = oci_execute($sql1);
	$row1=oci_fetch_row($sql1);
	
	if(empty($row1[0])){
		$sql = oci_parse($conn, "INSERT INTO users (id,user_name,user_mode,contact,password,full_name,role_id,creation_date,is_deleted,deactivate_status,department_id,issuperadmin,isadmin,email) 
		VALUES (:id,:user_name,:user_mode,:contact,:password,:full_name,:role_id,CURRENT_DATE,0,0,:department_id,:issuperadmin,:isadmin,:email)");
		oci_bind_by_name($sql, ':id', $id);
		oci_bind_by_name($sql, ':role_id', $role_id);	
		oci_bind_by_name($sql, ':department_id', $department_id);	
		oci_bind_by_name($sql, ':full_name', $full_name);
		oci_bind_by_name($sql, ':user_name', $user_name);
		oci_bind_by_name($sql, ':user_mode', $user_mode);
		oci_bind_by_name($sql, ':contact', $contact);
		oci_bind_by_name($sql, ':password', $password);	
		oci_bind_by_name($sql, ':issuperadmin', $issuperadmin);	
		oci_bind_by_name($sql, ':isadmin', $isadmin);	
		oci_bind_by_name($sql, ':email', $email);	
		$res = oci_execute($sql);
        echo "Success";
    }
	else{
        echo "Failed";
    }

?>
