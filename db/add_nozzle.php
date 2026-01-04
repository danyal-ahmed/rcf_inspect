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
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Add New Nozzle',:user_id,CURRENT_TIMESTAMP,0,'Stations')");			
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs);
	
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

    $name=$_POST['nozzle_name'];
    $nozzle_number=$_POST['nozzle_number'];
    $opening_balance=$_POST['opening_balance'];
    $product_id=$_POST['nozzle_product'];
    $nozzle_unit=$_POST['nozzle_unit'];
    $current_volume=$_POST['current_reading'];
    $max_quantity=$_POST['max_quantity'];
    $tank_id = $_SESSION['tankId'];
    $station_id = $_POST['station_id'];

$sql_id = oci_parse($conn, "select max(id) from nozzles");
oci_execute($sql_id);
$row_id=oci_fetch_row($sql_id);
$id=$row_id[0]+1;

$sql_id1 = oci_parse($conn, "select max(id) from nozzlesreadings");
oci_execute($sql_id1);
$row_id1=oci_fetch_row($sql_id1);
$id1=$row_id1[0]+1;
	
	$sql1 = oci_parse($conn, "select id from nozzles where name='$name' and tank_id=$tank_id and is_deleted=0");
	$res1 = oci_execute($sql1);
	$row1=oci_fetch_row($sql1);
	
	$sqlcode = oci_parse($conn, "select code from tanks where id=$tank_id and station_id=$station_id and is_deleted=0");
    $rescode = oci_execute($sqlcode);
	$rowcode=oci_fetch_row($sqlcode);
	
	$sqlcount = oci_parse($conn, "select count(id) from nozzles where tank_id=$tank_id and is_deleted=0");
    $rescount = oci_execute($sqlcount);
	$rowcount =oci_fetch_row($sqlcount);
	$count = $rowcount[0]+1;
	
	$nozzleCode = $rowcode[0].'-NZ'.$count;
	
	if(empty($row1[0])){
		$sql = oci_parse($conn, "INSERT INTO nozzles (id,name,nozzle_number,tank_id,unit,opening_balance,max_quantity,product_id,creation_date,is_deleted,code) VALUES 
		(:id,:name,:nozzle_number,:tank_id,:nozzle_unit,:opening_balance,:max_quantity,:product_id,CURRENT_DATE,0,:nozzleCode)");
		oci_bind_by_name($sql, ':id', $id);
		oci_bind_by_name($sql, ':name', $name);
		oci_bind_by_name($sql, ':nozzle_number', $nozzle_number);
		oci_bind_by_name($sql, ':opening_balance', $opening_balance);
		oci_bind_by_name($sql, ':product_id', $product_id);
		oci_bind_by_name($sql, ':nozzle_unit', $nozzle_unit);		
		oci_bind_by_name($sql, ':max_quantity', $max_quantity);
		oci_bind_by_name($sql, ':tank_id', $tank_id);
		oci_bind_by_name($sql, ':nozzleCode', $nozzleCode);
		$res = oci_execute($sql);
		
		$sql1 = oci_parse($conn, "select id from (select id from nozzles order by id desc) where ROWNUM=1");
		$res1 = oci_execute($sql1);
		$row1 = oci_fetch_row($sql1);
		$nozzle_id = $row1[0];
		
		$sql2 = oci_parse($conn, "INSERT INTO nozzlesreadings (id,nozzle_id,nozzle_reading,creation_date) VALUES 
		(:id1,:nozzle_id,:current_volume,CURRENT_DATE)");
		oci_bind_by_name($sql2, ':id1', $id1);
		oci_bind_by_name($sql2, ':nozzle_id', $nozzle_id);
		oci_bind_by_name($sql2, ':current_volume', $current_volume);		
		$res2 = oci_execute($sql2);

		echo "Success";
	}
	else{
        echo "Failed";
    }

?>
