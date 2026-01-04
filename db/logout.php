<?php

$db = "//172.16.28.29:1521/ORA11G";
$conn = oci_connect('Inspection', 'DBadmin54321', $db); 

session_start();
$user_id = $_SESSION['user_id'];

$sql_id = oci_parse($conn, "select max(id) from logs");			
$res_id = oci_execute($sql_id);
$row_id = oci_fetch_row($sql_id);
$id = $row_id[0]+1;

$sql1 = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Logout Success',:user_id,CURRENT_TIMESTAMP,0,'Logout')");			
oci_bind_by_name($sql1, ':id', $id);
oci_bind_by_name($sql1, ':user_id', $user_id);
$res1 = oci_execute($sql1);	

session_destroy();
echo "disconnected";
header('Location: ../admin/index.php');

?>

