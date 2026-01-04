<?php
        $db = "(DESCRIPTION=(ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = 172.16.4.197)(PORT = 1521)))(CONNECT_DATA=(SID=ORA11G)))" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = OCIError();
	echo "Connection failed" . $err[text];
}
 
    $name=$_POST['name'];
	$id=$_POST['id'];
	$name = strtoupper($name);
	
	$sql = oci_parse($conn, "select id from products where name='$name' and is_deleted=0");
    $res = oci_execute($sql);
	$row=oci_fetch_row($sql);
	
	if($row[0]==0){
		$sql1 = oci_parse($conn, "update products set name='$name', update_date=CURRENT_DATE where id=$id");
		$res1 = oci_execute($sql1);
        echo "Success";
    }
	else{
        echo "Failed";
    }

?>
