<?php
        $db = "//172.16.28.29:1521/ORA11G" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
 
    $role_id = $_POST['id'];
    $menu_id = $_POST['value'];
	$res="";
	
	$sql1 = oci_parse($conn, "select id from roles_accessibility where menu_id=$menu_id and role_id=$role_id and is_deleted=0");
    $res1 = oci_execute($sql1);
	$row1 = oci_fetch_row($sql1);
	
	if($row1[0]!=null){
		$sql = oci_parse($conn, "update roles_accessibility set is_deleted=1 where menu_id=$menu_id and role_id=$role_id");
		$res = oci_execute($sql);
	}
    if($res){
        echo "Success";
    }
	else{
        echo "Failed";
    }

?>
