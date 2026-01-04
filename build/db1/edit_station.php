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
	
    $station_name=$_POST['station_name'];
    $outlet_code=$_POST['outlet_code'];
    $station_type=$_POST['station_type'];
    $latitude=$_POST['latitude'];
    $longitude=$_POST['longitude'];
	$station_id=$_SESSION['stationId'];
	$location=$_POST['location'];
	$outlet_category=$_POST['outlet_category'];
	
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
		$sql = oci_parse($conn, "update stations set name='$station_name',outlet_code='$outlet_code',latitude='$latitude',
		longitude='$longitude',station_type='$station_type',location='$location',outlet_category='$outlet_category' where id=$station_id");
		$res = oci_execute($sql);
		
		echo "Success";
	}
	else{
		echo "Failed";
	}
	
?>
