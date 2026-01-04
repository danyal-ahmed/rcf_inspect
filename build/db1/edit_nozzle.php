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

    $nozzle_name=$_POST['nozzle_name'];
	$nozzle_number=$_POST['nozzle_number'];
    $opening_balance=$_POST['opening_balance'];
    $product_id=$_POST['nozzle_product'];
    $nozzle_unit=$_POST['nozzle_unit'];
    $current_reading=$_POST['current_reading'];
    $max_quantity=$_POST['max_quantity'];
    $nozzle_id = $_SESSION['nozzleId'];
	
    $sql = oci_parse($conn, "update nozzles set name='$nozzle_name',nozzle_number='$nozzle_number',unit='$nozzle_unit',opening_balance='$opening_balance',max_quantity='$max_quantity',
	product_id=$product_id,update_date=CURRENT_DATE where id=$nozzle_id");
    $res = oci_execute($sql);
	
	$sql1 = oci_parse($conn, "update nozzlesreadings set nozzle_reading='$current_reading',update_date=CURRENT_DATE where nozzle_id=$nozzle_id");
    $res1 = oci_execute($sql1);
	
    if($res){
        echo "Success";
    }
	else{
        echo "Failed";
    }

?>
