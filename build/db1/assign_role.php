<?php
        $db = "(DESCRIPTION=(ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = 172.16.4.197)(PORT = 1521)))(CONNECT_DATA=(SID=ORA11G)))" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = OCIError();
	echo "Connection failed" . $err[text];
}
 
    $role_id = $_POST['id'];
    $menu_id = $_POST['value'];
	$res="";
	
	$sql1 = oci_parse($conn, "select id from roles_accessibility where menu_id=$menu_id and role_id=$role_id");
    $res1 = oci_execute($sql1);
	$row1 = oci_fetch_row($sql1);
	
	if($row1[0]==null){
		$sql = oci_parse($conn, "INSERT INTO roles_accessibility (id,menu_id, role_id, is_deleted) VALUES (ROLESACCESSIBILITY_ID.nextval,:menu_id,:role_id,0)");
oci_bind_by_name($sql, ':menu_id', $menu_id);
oci_bind_by_name($sql, ':role_id', $role_id);
		$res = oci_execute($sql);
	}
	else{
		$sql = oci_parse($conn, "update roles_accessibility set is_deleted=0 where menu_id=$menu_id and role_id=$role_id");
		$res = oci_execute($sql);
	}
	
    if($res){
        echo "Success";
    }
	else{
        echo "Failed";
    }

?>
