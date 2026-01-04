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

$sql_id = oci_parse($conn, "select max(id) from sales_areas");
oci_execute($sql_id);
$row_id=oci_fetch_row($sql_id);
$id=$row_id[0]+1;
	
	$sql1 = oci_parse($conn, "select id from sales_areas where name='$name' and division_id=$division_id and is_deleted=0");
    $res1 = oci_execute($sql1);
	$row1=oci_fetch_row($sql1);
	
	if($row1[0]==0){
		$sql = oci_parse($conn, "INSERT INTO sales_areas (id,name,division_id,creation_date,is_deleted,deactivate_status) VALUES (:id,:name,:division_id,CURRENT_DATE,0,0)");
oci_bind_by_name($sql, ':id', $id);
oci_bind_by_name($sql, ':name', $name);
oci_bind_by_name($sql, ':division_id', $division_id);
		$res = oci_execute($sql);
		echo "Success";
	}
	else{
        echo "Duplicate";
    }
	

?>
