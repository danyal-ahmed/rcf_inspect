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
    $user_id = $_POST['value'];
	$res="";
	
	$sql2 = oci_parse($conn, "update users set has_update=1 where id=$user_id");
    $res2 = oci_execute($sql2);
	$row2 = oci_fetch_row($sql2);
		
	$sql1 = oci_parse($conn, "select id from salesarea_user where user_id=$user_id and salesarea_id=$salesarea_id");
    $res1 = oci_execute($sql1);
	$row1 = oci_fetch_row($sql1);
	
	$sql_id = oci_parse($conn, "select max(id) from salesarea_user");
    $res_id = oci_execute($sql_id);
	$row_id = oci_fetch_row($sql_id);	
	$id=$row_id[0]+1;	
	
	if($row1[0]==null){
		$sql = oci_parse($conn, "INSERT INTO salesarea_user (id,user_id, salesarea_id, is_deleted) VALUES (:id,:user_id,:salesarea_id,0)");
		oci_bind_by_name($sql, ':id', $id);
		oci_bind_by_name($sql, ':salesarea_user', $salesarea_user);
		oci_bind_by_name($sql, ':user_id', $user_id);
		oci_bind_by_name($sql, ':salesarea_id', $salesarea_id);
		$res = oci_execute($sql);
	}
	else{
		$sql = oci_parse($conn, "update salesarea_user set is_deleted=0 where user_id=$user_id and salesarea_id=$salesarea_id");
		$res = oci_execute($sql);
	}
	
    if($res){
        echo "Success";
    }
	else{
        echo "Failed";
    }

?>
