<?php
$db = "(DESCRIPTION=(ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = 172.16.4.197)(PORT = 1521)))(CONNECT_DATA=(SID=ORA11G)))" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = OCIError();
	echo "Connection failed" . $err[text];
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
