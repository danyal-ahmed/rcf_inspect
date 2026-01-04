<?php
if(true){
    
$db = "(DESCRIPTION=(ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = 172.16.4.197)(PORT = 1521)))(CONNECT_DATA=(SID=ORA11G)))" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
     

	$user_name = $_POST['user_name'];
    $password = $_POST['password'];
    	
    $sql = oci_parse($conn, "select id,user_name,password,role_id,full_name from users where user_name='$user_name' and password='$password'");
oci_execute($sql);
$row=oci_fetch_row($sql);			
    //$res = oci_execute($sql);
    //$row = oci_fetch_row($sql);

	if($row[0]!==null && $row[1]!==null){
            session_start();
            $_SESSION['user_id'] = $row[0];
			$_SESSION['user_name'] = $row[1];
			$_SESSION['role_id'] = $row[3];
			$_SESSION['full_name'] = $row[4];
			
			$sql2 = oci_parse($conn, "update users set login_time=CURRENT_DATE where id=$row[0]");			
			$res2 = oci_execute($sql2);
			
			$sql1 = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted) values (LOG_ID.nextval,'Logged in to portal',$row[0],CURRENT_DATE,0)");			
			$res1 = oci_execute($sql1);
			
			$sql3 = oci_parse($conn, "select role from roles where id=$row[3] and is_deleted=0");
			$res3 = oci_execute($sql3);
			$row3 = oci_fetch_array($sql3);
			
			$_SESSION['role'] = $row3[0];
            echo "Success";
      
    }
    else{
        echo "Incorrect Username or Password";
    }

}
else
{
	$err = OCIError();
	echo "Connection failed" . $err[text];

}
	
}
