<?php
        $db = "//172.16.28.29:1521/ORA11G";


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
	session_start();
	$l_user_id = $_SESSION['user_id'];
	
	$sql_id = oci_parse($conn, "select max(id) from logs");			
	$res_id = oci_execute($sql_id);
	$row_id = oci_fetch_row($sql_id);
	$l_id = $row_id[0]+1;
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Assign User Storage',:user_id,CURRENT_TIMESTAMP,0,'Assignment')");			
	oci_bind_by_name($sql_logs, ':id', $l_id);
	oci_bind_by_name($sql_logs, ':user_id', $l_user_id);
	$res_logs = oci_execute($sql_logs);

}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
 
    $user_id = $_POST['id'];
    $storage_id = $_POST['value'];
    $res="";

	$sql4 = oci_parse($conn, "update users set has_update=1 where id=$user_id and is_deleted=0");
	$res4 = oci_execute($sql4);
	
		
	$sql1 = oci_parse($conn, "select id from user_storage where storage_id=$storage_id and user_id=$user_id and is_deleted=0");
    $res1 = oci_execute($sql1);
	$row1 = oci_fetch_row($sql1);
	
	if($row1[0]==null){ 
		$sql_id = oci_parse($conn, "select max(id) from user_storage");
		$res_id = oci_execute($sql_id);
		$row_id = oci_fetch_row($sql_id);	
		$id=$row_id[0]+1;	
	
		$sql = oci_parse($conn, "INSERT INTO user_storage (id,user_id, storage_id, is_deleted) VALUES (:id,:user_id,:storage_id,0)");
		oci_bind_by_name($sql, ':id', $id);
		oci_bind_by_name($sql, ':user_id', $user_id);
		oci_bind_by_name($sql, ':storage_id', $storage_id);
		$res = oci_execute($sql);

	}
	else{
		$sql = oci_parse($conn, "update user_storage set is_deleted=0 where user_id=$user_id and storage_id=$storage_id");
		$res = oci_execute($sql);
	}


	$r = oci_commit($conn);
	
	if (!$r) {
		$e = oci_error($conn);
		trigger_error(htmlentities($e['message']), E_USER_ERROR);
	} else {
		echo "I have committed";
	}
/*
	
    if($res){
        echo "Success";
    }
	else{
        echo "Failed";
    } */

?>
 