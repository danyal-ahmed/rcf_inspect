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
		
		if(empty($row1[0])){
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
