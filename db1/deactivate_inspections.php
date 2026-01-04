<?php
$db = "//172.16.28.29:1521/ORA11G" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
 
    $id=$_POST['id'];
	
    $sql = oci_parse($conn, "Update inspections set deactivate_status=1 where inspection_id=$id");
    $res = oci_execute($sql);
	
    $sql1 = oci_parse($conn, "Update tanksreadings set deactivate_status=1 where inspection_id=$id");
    $res1 = oci_execute($sql1);
	
    $sql2 = oci_parse($conn, "Update nozzlesreadings set deactivate_status=1 where inspection_id=$id");
    $res2 = oci_execute($sql2);
	
    if($res){
        echo "Success";
    }
	else{
        echo "Failed";
    }

?>
