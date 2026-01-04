<?php
        $db = "//172.16.28.29:1521/ORA11G" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
 
    $division_id = $_POST['id'];
    $user_id = $_POST['value'];
	$res="";
	
		$sql = oci_parse($conn, "update user_division set is_deleted=1 where user_id=$user_id and division_id=$division_id");
		$res = oci_execute($sql);
	
    if($res){
        echo "Success";
    }
	else{
        echo "Failed";
    }

?>
