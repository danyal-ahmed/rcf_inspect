<?php
        $db = "//172.16.28.29:1521/ORA11G" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
 
    $name=$_POST['name'];
	$id=$_POST['id'];
	$name = strtoupper($name);
	
	$sql = oci_parse($conn, "select id from products where name='$name' and is_deleted=0");
    $res = oci_execute($sql);
	$row=oci_fetch_row($sql);
	
	if(empty($row1[0])){
		$sql1 = oci_parse($conn, "update products set name='$name', update_date=CURRENT_DATE where id=$id");
		$res1 = oci_execute($sql1);
        echo "Success";
    }
	else{
        echo "Failed";
    }

?>
