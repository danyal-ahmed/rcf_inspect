<?php
	session_start();
        $db = "//172.16.28.29:1521/ORA11G";


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
	
	$user_id = $_SESSION['user_id'];
	
    $sql_id1 = oci_parse($conn, "select max(id) from logs");			
	$res_id1 = oci_execute($sql_id1);
	$row_id1 = oci_fetch_row($sql_id1);
	$id = $row_id1[0]+1;
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Edit Nozzle',:user_id,CURRENT_TIMESTAMP,0,'Stations')");			
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs);
	
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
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
