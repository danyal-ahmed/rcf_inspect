<?php
        $db = "(DESCRIPTION=(ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = 172.16.4.197)(PORT = 1521)))(CONNECT_DATA=(SID=ORA11G)))" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = OCIError();
	echo "Connection failed" . $err[text];
}
 
    $division_id = $_POST['id'];
    $user_id = $_POST['value'];
	$res="";
	
	$sql1 = oci_parse($conn, "select id from user_division where user_id=$user_id and division_id=$division_id and is_deleted=0");
    	$res1 = oci_execute($sql1);
	$row1 = oci_fetch_row($sql1);
	
	if($row1[0]!=null){
		$sql = oci_parse($conn, "update user_division set is_deleted=1 where user_id=$user_id and division_id=$division_id");
		$res = oci_execute($sql);
	}
    if($res){
        echo "Success";
    }
	else{
        echo "Failed";
    }

?>
