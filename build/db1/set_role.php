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
 
    $id=$_POST['id'];
	
	$sql = oci_parse($conn, "select role from roles where id='$id' and is_deleted=0");
    	$res = oci_execute($sql);
	$row=oci_fetch_row($sql);
	$default_role = $row[0];
	$_SESSION['default_role'] = $default_role;
	
    if($res){
        echo "Success";
    }
	else{
		echo "Failed";
	}
	

?>
