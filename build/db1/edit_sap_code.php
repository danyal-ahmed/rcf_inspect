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
	
    $old_sap_code=$_POST['previous_code'];
    $outlet_code=$_POST['current_code'];
    $note=$_POST['note'];
	$station_id = $_SESSION['stationId'];
	
	$sql5 = oci_parse($conn, "select salesarea_id from salesarea_station where station_id=$station_id and is_deleted=0");
    $res5 = oci_execute($sql5);
	$row5=oci_fetch_row($sql5);
	$salesarea_id = $row5[0];
	
	if($salesarea_id==''){
		$salesarea_id='';
	}
	else{
		$sql3 = oci_parse($conn, "select user_id from salesarea_user where salesarea_id=$salesarea_id and is_deleted=0");
		$res3 = oci_execute($sql3);
		
		while($row3=oci_fetch_row($sql3)){
			$sql4 = oci_parse($conn, "update users set hasupdate=1 where id=$row3[0] and is_deleted=0");
			$res4 = oci_execute($sql4);
		}
	}	
	$sql1 = oci_parse($conn, "select id from stations where outlet_code='$outlet_code' and is_deleted=0");
    $res1 = oci_execute($sql1);
	$row1=oci_fetch_row($sql1);
	
	if($row1[0]==0){
		$sql = oci_parse($conn, "update stations set outlet_code='$outlet_code' where id=$station_id");
		$res = oci_execute($sql);
		
		$sql2 = oci_parse($conn, "insert into historicalsapcode(id,old_sap_code,station_id,note,update_date) values (HISTORICALSAPCODE_ID.nextval,:old_sap_code,:station_id,:note,CURRENT_DATE)");
		oci_bind_by_name($sql2, ':old_sap_code', $old_sap_code);
		oci_bind_by_name($sql2, ':station_id', $station_id);
		oci_bind_by_name($sql2, ':note', $note);
		$res2 = oci_execute($sql2);
	
		echo "Success";
	
	}
	else{
		echo "Failed";
	}
	
?>
