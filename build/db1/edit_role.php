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
 
    $role=$_POST['role'];
    $id=$_POST['id'];
	$res="";
	$default_role="";
	if(isset($_SESSION['default_role'])){
		$default_role = $_SESSION['default_role'];
	}
	if($default_role!=$role){
	
		$sql1 = oci_parse($conn, "select id from roles where role='$role'");
		$res1 = oci_execute($sql1);
		$row1=oci_fetch_row($sql1);
		
		if($row1[0]==0){
			$sql = oci_parse($conn, "update roles set role ='$role' where id ='$id'");
			$res = oci_execute($sql);
		}
	}
	else{
		$res = "1";
	}
    if($res){
        echo "Success";
    }
	else{
		echo "Failed";
	}
	

?>
