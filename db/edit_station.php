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
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Edit Station',:user_id,CURRENT_TIMESTAMP,0,'Stations')");			
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs);
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
	
    $station_name=$_POST['station_name'];
    $outlet_code=$_POST['outlet_code'];
    $cng_code=$_POST['cng_code'];
    $station_type=$_POST['station_type'];
    $latitude=$_POST['latitude'];
    $longitude=$_POST['longitude'];
	$station_id=$_SESSION['stationId'];
	$location=$_POST['location'];
	$outlet_category=$_POST['outlet_category'];
	if(isset($_POST['rcf_status'])){
		$rcf_status=$_POST['rcf_status'];
		if($rcf_status == 'true'){
			$rcf_status = 'Approved';
		}
		else{
			$rcf_status = '';
		}
	}
	
	
	
	$sql2 = oci_parse($conn, "select salesarea_id from salesarea_station where station_id=$station_id and is_deleted=0");
    $res2 = oci_execute($sql2);
	$row2=oci_fetch_row($sql2);
	$salesarea_id = $row2[0];
	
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
	
	if($row1[0]!=''){	
		/*
		$sql = oci_parse($conn, "update stations set name='$station_name',outlet_code='$outlet_code',cng_code='$cng_code',latitude='$latitude',
		longitude='$longitude',station_type='$station_type',location='$location',outlet_category='$outlet_category',rcf_status='$rcf_status',update_date=CURRENT_TIMESTAMP,update_by='$user_id' where id=$station_id");
		*/

		$sql = oci_parse($conn, "update stations set name='$station_name',outlet_code='$outlet_code',cng_code='$cng_code',latitude='$latitude',
		longitude='$longitude',station_type='$station_type',location='$location',outlet_category='$outlet_category', update_date=CURRENT_TIMESTAMP,update_by='$user_id' where id=$station_id");

		$res = oci_execute($sql);
		
		echo "Success";
	}
	else{
		echo "Failed";
	}
?>
