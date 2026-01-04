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

    $tank_name=$_POST['tank_name'];
    $opening_balance=$_POST['opening_balance'];
    $product_id=$_POST['tank_product'];
    $tank_unit=$_POST['tank_unit'];
    $current_reading=$_POST['current_reading'];
    $max_quantity=$_POST['max_quantity'];
    $tank_id = $_SESSION['tankId'];
	
    $sql = oci_parse($conn, "update tanks set name='$tank_name',unit='$tank_unit',opening_balance='$opening_balance'
	,max_quantity='$max_quantity',product_id=$product_id,update_date=CURRENT_DATE where id=$tank_id");
    $res = oci_execute($sql);
	
	$sql1 = oci_parse($conn, "update tanksreadings set tank_reading='$current_reading',update_date=CURRENT_DATE where tank_id=$tank_id");
    $res1 = oci_execute($sql1);
	
    if($res){
        echo "Success";
    }
	else{
        echo "Failed";
    }

?>
