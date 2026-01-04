<?php
if(true){
    
$db = "//172.16.28.29:1521/ORA11G";


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
     

	$user_name = $_POST['user_name'];
    //$password = $_POST['password'];
    $password = md5($_POST['password']);
    	
    $sql = oci_parse($conn, "select id,user_name,password,role_id,full_name,issuperadmin,isadmin from users where user_name='$user_name' and password='$password' and DEACTIVATE_STATUS=0");
	oci_execute($sql);
	$row=oci_fetch_row($sql);			
    //$res = oci_execute($sql);
    //$row = oci_fetch_row($sql);

	if($password == $row[2]){
		if($row[0]!==null && $row[1]!==null){
				session_start();
				$_SESSION['user_id'] = $row[0];
				$_SESSION['user_name'] = $row[1];
				$_SESSION['role_id'] = $row[3];
				$_SESSION['full_name'] = $row[4];
				$_SESSION['issuperadmin'] = $row[5];
				$_SESSION['isadmin'] = $row[6];
				
				$sql2 = oci_parse($conn, "update users set login_time=CURRENT_DATE where id=$row[0]");			
				$res2 = oci_execute($sql2);
				
				$sql_id = oci_parse($conn, "select max(id) from logs");			
				$res_id = oci_execute($sql_id);
				$row_id = oci_fetch_row($sql_id);
				$id = $row_id[0]+1;
				
				$sql1 = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Login Success',:user_id,CURRENT_TIMESTAMP,0,'Login')");			
				oci_bind_by_name($sql1, ':id', $id);
				oci_bind_by_name($sql1, ':user_id', $row[0]);
				$res1 = oci_execute($sql1);
				
				$sql3 = oci_parse($conn, "select role from roles where id=$row[3] and is_deleted=0");
				$res3 = oci_execute($sql3);
				$row3 = oci_fetch_array($sql3);
				
				$_SESSION['role'] = $row3[0];
				$_SESSION['user_id'] = $row[0];
				echo "Success";
		  
		}
		else{
			echo "Incorrect Username or Password" . $err['message'];
		}
	}
    else{
        echo "Incorrect Username or Password" . $err['message'];
    }

}
else
{
	$err = oci_error();
	echo "Connection Failed. " . $err['message'];

}
	
}
