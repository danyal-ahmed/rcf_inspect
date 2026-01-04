<?php
        $db = "//172.16.28.29:1521/ORA11G";


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
 
    $id=$_POST['id'];

    	 
	$user_id = $_POST['user_id'];
    // $issuperadmin = $_SESSION['issuperadmin'];
    // $isadmin = $_SESSION['isadmin'];
    
    $sql_id = oci_parse($conn, "select max(id) from logs");			
    $res_id = oci_execute($sql_id); 
    $row_id = oci_fetch_row($sql_id); 
    $l_id = $row_id[0]+1;
    
    $sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Deactivate Sales Area',:user_id,CURRENT_TIMESTAMP,0,'Sales Areas')");						
    oci_bind_by_name($sql_logs, ':id', $l_id);
    oci_bind_by_name($sql_logs, ':user_id', $user_id); 
    $res_logs = oci_execute($sql_logs);

	
    $sql = oci_parse($conn, "Update sales_areas set deactivate_status=1 where id=$id");
    $res = oci_execute($sql);
	
    if($res){
        echo "Success";
    }
	else{
        echo "Failed";
    }

?>
