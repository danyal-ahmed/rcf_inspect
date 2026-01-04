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
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Edit Sales Area',:user_id,CURRENT_TIMESTAMP,0,'Sales Areas')");			
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs);

}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
 
    $name=$_POST['name'];
    $division_id=$_POST['division'];
	$id=$_POST['id'];
	
	$sql = oci_parse($conn, "select id from sales_areas where name='$name' and division_id=$division_id");
    $res = oci_execute($sql);
	$row=oci_fetch_row($sql);
	
	if(empty($row1[0])){
		$sql1 = oci_parse($conn, "update sales_areas set name='$name', division_id=$division_id where id=$id");
		$res1 = oci_execute($sql1);
		echo "Success";
	}
	else{
		echo "Sales Area already exists. Please try again...";
	}

?>
