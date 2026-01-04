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
    $division_id=$_POST['division'];
	$id=$_POST['id'];
	
	$sql = oci_parse($conn, "select id from sales_areas where name='$name' and division_id=$division_id");
    $res = oci_execute($sql);
	$row=oci_fetch_row($sql);
	
	if($row[0]==0){
		$sql1 = oci_parse($conn, "update sales_areas set name='$name', division_id=$division_id where id=$id");
		$res1 = oci_execute($sql1);
		echo "Success";
	}
	else{
		echo "Sales Area already exists. Please try again...";
	}

?>
