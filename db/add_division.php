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
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Add New Division',:user_id,CURRENT_TIMESTAMP,0,'Divisions')");			
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs);
	
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
 
    $name=$_POST['name'];
	$name = strtoupper($name);
	

$sql_id = oci_parse($conn, "select max(id) from divisions");
oci_execute($sql_id);
$row_id=oci_fetch_row($sql_id);
$id=$row_id[0]+1;

	$sql1 = oci_parse($conn, "select id from divisions where name='$name' and is_deleted=0");
    	$res1 = oci_execute($sql1);
	$row1=oci_fetch_row($sql1);
	
	if($row1[0]==null){
		$sql = oci_parse($conn, "INSERT INTO divisions (id, name, creation_date, is_deleted) VALUES (:id,:name,CURRENT_DATE,0)");
		oci_bind_by_name($sql, ':id', $id);
		oci_bind_by_name($sql, ':name', $name);
		$res = oci_execute($sql);
			
		echo "Success";
	}
	else{
        echo "Duplicate";
    }
	

?>
