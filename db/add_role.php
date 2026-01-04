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
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Add New Role',:user_id,CURRENT_TIMESTAMP,0,'Roles')");			
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs);
	
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
 
    	$role=$_POST['role'];
	$res="";

$sql_id = oci_parse($conn, "select max(id) from roles");
oci_execute($sql_id);
$row_id=oci_fetch_row($sql_id);
$id=$row_id[0]+1;
	
	$sql1 = oci_parse($conn, "select id from roles where role='$role' and is_deleted=0");
    	$res1 = oci_execute($sql1);
	$row1=oci_fetch_row($sql1);
	
	if($row1[0]==null){
		$sql = oci_parse($conn, "INSERT INTO roles (id,role,is_deleted) VALUES (:id,:role,0)");
		oci_bind_by_name($sql, ':id', $id);
		oci_bind_by_name($sql, ':role', $role);
		$res = oci_execute($sql);
	}
	else{
		$res="";
	}
	
	$sql2 = oci_parse($conn, "select * from roles where role='$role' and is_deleted=0");
    	$res2 = oci_execute($sql2);
	$row2=oci_fetch_row($sql2);
	
	if($row2[1]!=null){
		$_SESSION['RoleId'] = $row2[0];
	}
	
    if($res){
        echo "Success";
    }
	else{
		echo "Failed";
	}
	

?>
