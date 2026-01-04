<?php

    $db = "//172.16.28.29:1521/ORA11G";


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

    $van_id = $_POST['id'];
    $test_id = $_POST['value'];
	$res="";

	$sql1 = oci_parse($conn, "select * from van_test_assignment where van_test_id=$test_id and van_id=$van_id and (is_deleted=0 or is_deleted=1)");
    $res1 = oci_execute($sql1);
	$row1 = oci_fetch_row($sql1);
	
	if($row1[0]==''){
		$sql = oci_parse($conn, "INSERT INTO van_test_assignment (van_test_id, van_id) VALUES (:test_id,:van_id)");
		oci_bind_by_name($sql, ':test_id', $test_id);
		oci_bind_by_name($sql, ':van_id', $van_id);
		$res = oci_execute($sql);		
	}
	else{
		$sql = oci_parse($conn, "update van_test_assignment set is_deleted=0 where van_test_id=$test_id and van_id=$van_id");
		$res = oci_execute($sql);
	}
	
	if($res){
        echo "Success";
    }
	else{
        echo "Failed";
    }
	
	/*
	$r = oci_commit($conn);
	
	if (!$r) {
		$e = oci_error($conn);
		trigger_error(htmlentities($e['message']), E_USER_ERROR);
	} else {
		echo "I have committed";
	} */

?>
