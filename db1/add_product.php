<?php
	session_start();
    $db = "//172.16.28.29:1521/ORA11G" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

    	$name=$_POST['name'];
	$name = strtoupper($name);
	
	$sql1 = oci_parse($conn, "select id from products where name='$name' and is_deleted=0");
    	$res1 = oci_execute($sql1);
	$row1=oci_fetch_row($sql1);
	
	if(empty($row1[0])){
		$sql = oci_parse($conn, "INSERT INTO products (id,name,creation_date,is_deleted) VALUES (PRODUCT_ID.nextval,:name,CURRENT_DATE,0)");
		oci_bind_by_name($sql, ':name', $name);
		$res = oci_execute($sql);
        	echo "Success";
    }
	else{
        echo "Failed";
    }

?>
