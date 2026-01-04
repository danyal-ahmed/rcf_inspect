<?php
$db = "//172.16.28.29:1521/ORA11G";


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
	session_start();
	$user_id = $_SESSION['user_id'];
	
    $sql_id = oci_parse($conn, "select max(id) from logs");			
	$res_id = oci_execute($sql_id);
	$row_id = oci_fetch_row($sql_id);
	$id = $row_id[0]+1;
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Delete Inspections',:user_id,CURRENT_TIMESTAMP,0,'Inspections')");			
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs);
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
 
    $id=$_POST['id'];
    $inspection_type=$_POST['inspection_type'];

	//1=fir 2=ucnvro
	
	if($inspection_type == 1)
    $sql = oci_parse($conn, "update FIR_INSPECTIONS set is_deleted=1 where FIR_INSPECTION_ID='$id'");
	if($inspection_type == 2)
    $sql = oci_parse($conn, "update UCNVRO_INSPECTIONS set is_deleted=1 where UCNVRO_INSPECTION_ID='$id'");
    $res = oci_execute($sql);
	
    if($res){
        echo "Success";
    }
	else{
        echo "Failed";
    }

?>
