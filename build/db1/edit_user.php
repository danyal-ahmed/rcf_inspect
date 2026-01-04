<?php
	session_start();
        $db = "(DESCRIPTION=(ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = 172.16.4.197)(PORT = 1521)))(CONNECT_DATA=(SID=ORA11G)))" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = OCIError();
	echo "Connection failed" . $err[text];
}
 
    $user_name=$_POST['user_name'];
    $full_name=$_POST['full_name'];
    $user_mode=$_POST['user_mode'];
    $contact=$_POST['contact'];
    $password=$_POST['password'];
    $role_id=$_POST['user_role'];
	$user_id = $_SESSION['userId'];
	
    $sql = oci_parse($conn, "Update users set user_name='$user_name',user_mode='$user_mode',contact='$contact',password='$password',full_name='$full_name',role_id=$role_id where id=$user_id");
    $res = oci_execute($sql);
	
    if($res){
        echo "Success";
    }
	else{
        echo "Failed";
    }

?>
