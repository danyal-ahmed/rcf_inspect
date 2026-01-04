<?php
	session_start();
        $db = "//172.16.28.29:1521/ORA11G" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
 
    $menu_id=$_POST['value'];
    //$role_id=$_POST['role_id'];	
	
	if(isset($_SESSION['RoleId'])){
		$role_id=$_SESSION['RoleId'];
		$sql = oci_parse($conn, "INSERT INTO roles_accessibility (id,menu_id,role_id,is_deleted) VALUES (ROLESACCESSIBILITY_ID.nextval,:menu_id,:role_id,0)");
oci_bind_by_name($sql, ':menu_id', $menu_id);
oci_bind_by_name($sql, ':role_id', $role_id);
		$res = oci_execute($sql);
	}
	else{
		$res="";
	}
    if($res){
        echo "Success";
    }
	else{
		echo "Failed";
	}
	

?>
