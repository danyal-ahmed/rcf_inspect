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
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Add New Tank',:user_id,CURRENT_TIMESTAMP,0,'Stations')");			
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs);
	
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

    $name=$_POST['tank_name'];
    $opening_balance=$_POST['opening_balance'];
    $product_id=$_POST['tank_product'];
    $tank_unit=$_POST['tank_unit'];
    $current_reading=$_POST['current_reading'];
    $max_quantity=$_POST['max_quantity'];
    $station_id = $_SESSION['stationId'];

	$sql_id = oci_parse($conn, "select max(id) from tanks");
	oci_execute($sql_id);
	$row_id=oci_fetch_row($sql_id);
	$id=$row_id[0]+1;

	$sql_id1 = oci_parse($conn, "select max(id) from tanksreadings");
	oci_execute($sql_id1);
	$row_id1=oci_fetch_row($sql_id1);
	$id1=$row_id1[0]+1;
	
	$sql1 = oci_parse($conn, "select id from tanks where name='$name' and station_id=$station_id and is_deleted=0");
    $res1 = oci_execute($sql1);
	$row1=oci_fetch_row($sql1);
	
	$sqlcode = oci_parse($conn, "select outlet_code from stations where id=$station_id and is_deleted=0");
    $rescode = oci_execute($sqlcode);
	$rowcode=oci_fetch_row($sqlcode);
	
	$sqlcount = oci_parse($conn, "select count(id) from tanks where station_id=$station_id and is_deleted=0");
    $rescount = oci_execute($sqlcount);
	$rowcount=oci_fetch_row($sqlcount);
	$count = $rowcount[0]+1;
	
	$tankCode = $rowcode[0].'-TA'.$count;
	
	if(empty($row1[0])){
		$sql = oci_parse($conn, "INSERT INTO tanks (id,name,station_id,unit,opening_balance,max_quantity,product_id,creation_date,is_deleted,code) VALUES 
		(:id,:name,:station_id,:tank_unit,:opening_balance,:max_quantity,:product_id,CURRENT_DATE,0,:tankCode)");

		oci_bind_by_name($sql, ':id', $id);		
		oci_bind_by_name($sql, ':name', $name);
		oci_bind_by_name($sql, ':opening_balance', $opening_balance);
		oci_bind_by_name($sql, ':product_id', $product_id);
		oci_bind_by_name($sql, ':tank_unit', $tank_unit);
		oci_bind_by_name($sql, ':max_quantity', $max_quantity);
		oci_bind_by_name($sql, ':station_id', $station_id);
		oci_bind_by_name($sql, ':tankCode', $tankCode);
		$res = oci_execute($sql);
		
		$sql2 = oci_parse($conn, "select id from (select id from tanks order by id desc) where ROWNUM=1");
		$res2 = oci_execute($sql2);
		$row2 = oci_fetch_row($sql2);
		$tank_id = $row2[0];
		
		$sql3 = oci_parse($conn, "INSERT INTO tanksreadings(id,tank_id,tank_reading,creation_date) VALUES (:id1,:tank_id,:current_reading,CURRENT_DATE)");
		oci_bind_by_name($sql3, ':id1', $id1);
		oci_bind_by_name($sql3, ':tank_id', $tank_id);
		oci_bind_by_name($sql3, ':current_reading', $current_reading);
		$res3 = oci_execute($sql3);
		echo "Success";
	}
	else{
        echo "Duplicate";
    }

?>
