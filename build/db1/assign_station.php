<?php
        $db = "(DESCRIPTION=(ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = 172.16.4.197)(PORT = 1521)))(CONNECT_DATA=(SID=ORA11G)))" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = OCIError();
	echo "Connection failed" . $err[text];
}
 
    $salesarea_id = $_POST['id'];
    $station_id = $_POST['value'];
	$res="";

	$sql3 = oci_parse($conn, "select user_id from salesarea_user where salesarea_id=$salesarea_id and is_deleted=0");
    $res3 = oci_execute($sql3);
	
	while($row3=oci_fetch_row($sql3)){
		$sql4 = oci_parse($conn, "update users set has_update=1 where id=$row3[0] and is_deleted=0");
		$res4 = oci_execute($sql4);
	}
		
	$sql1 = oci_parse($conn, "select id from salesarea_station where station_id=$station_id and salesarea_id=$salesarea_id");
    $res1 = oci_execute($sql1);
	$row1 = oci_fetch_row($sql1);

	$sql_id = oci_parse($conn, "select max(id) from salesarea_station");
    $res_id = oci_execute($sql_id);
	$row_id = oci_fetch_row($sql_id);	
	$id=$row_id[0]+1;
	
	if($row1[0]==null){
		$sql = oci_parse($conn, "INSERT INTO salesarea_station (id,salesarea_id, station_id, is_deleted) VALUES (:id,:salesarea_id,:station_id,0)");
		oci_bind_by_name($sql, ':id', $id);
		oci_bind_by_name($sql, ':salesarea_id', $salesarea_id);
		oci_bind_by_name($sql, ':station_id', $station_id);
		$res = oci_execute($sql);

	}
	else{
		$sql = oci_parse($conn, "update salesarea_station set is_deleted=0 where salesarea_id=$salesarea_id and station_id=$station_id");
		$res = oci_execute($sql);
	}
	
    if($res){
        echo "Success";
    }
	else{
        echo "Failed";
    }

?>
