<?php
    require_once __DIR__ . '/db_connect.php';
    $db = new DB_CONNECT();
 
    $station_id = $_POST['id'];
    $user_id = $_POST['value'];
	$res="";
	
	$sql1 = "select id from user_station where user_id=$user_id and station_id=$station_id and is_deleted=0";
    $res1 = pg_query($sql1) or die ($sql1);
	$row1 = oci_fetch_row($sql1);
	
	if($row1[0]!=null){
		$sql = "update user_station set is_deleted=1 where user_id=$user_id and station_id=$station_id";
		$res = pg_query($sql) or die ($sql);
	}
    if($res){
        echo "Success";
    }
	else{
        echo "Failed";
    }

?>
