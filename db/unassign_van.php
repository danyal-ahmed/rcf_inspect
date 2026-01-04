<?php
        $db = "//172.16.28.29:1521/ORA11G";


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
 
    $van_id = $_POST['id'];
    $test_id = $_POST['value'];
	$res="";
	
	$sql = oci_parse($conn, "update van_test_assignment set is_deleted=1 where van_test_id=$test_id and van_id=$van_id");
	$res = oci_execute($sql);
	
    if($res){
        echo "Success";
    }
	else{
        echo "Failed";
    }

?>
