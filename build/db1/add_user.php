<?php
        $db = "(DESCRIPTION=(ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = 172.16.4.197)(PORT = 1521)))(CONNECT_DATA=(SID=ORA11G)))" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = OCIError();
	echo "Connection failed" . $err[text];
}
 
    $role_id=$_POST['user_role'];
    $full_name=$_POST['full_name'];
    $user_name=$_POST['user_name'];
    $user_mode=$_POST['user_mode'];
    $contact=$_POST['contact'];
    $password=$_POST['password'];

$sql_id = oci_parse($conn, "select max(id) from users");
oci_execute($sql_id);
$row_id=oci_fetch_row($sql_id);
$id=$row_id[0]+1;
	
	$sql1 = oci_parse($conn, "select id from users where user_name='$user_name' and is_deleted=0");
    $res1 = oci_execute($sql1);
	$row1=oci_fetch_row($sql1);
	
	if($row1[0]==0){
		$sql = oci_parse($conn, "INSERT INTO users (id,user_name,user_mode,contact,password,full_name,role_id,creation_date,is_deleted,deactivate_status) VALUES (:id,:user_name,:user_mode,:contact,:password,:full_name,:role_id,CURRENT_DATE,0,0)");
oci_bind_by_name($sql, ':id', $id);
oci_bind_by_name($sql, ':role_id', $role_id);	
oci_bind_by_name($sql, ':full_name', $full_name);
oci_bind_by_name($sql, ':user_name', $user_name);
oci_bind_by_name($sql, ':user_mode', $user_mode);
oci_bind_by_name($sql, ':contact', $contact);
oci_bind_by_name($sql, ':password', $password);	
$res = oci_execute($sql);
        echo "Success";
    }
	else{
        echo "Failed";
    }

?>
