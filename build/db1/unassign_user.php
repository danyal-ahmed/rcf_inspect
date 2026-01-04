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
	
	$sql1 = oci_parse($conn, "select id from salesarea_user where user_id=$user_id and salesarea_id=$salesarea_id and is_deleted=0");
	$res1 = oci_execute($sql1);
	$row1 = oci_fetch_row($sql1);
	
	$sql2 = oci_parse($conn, "select count(id) from salesarea_user where user_id=$user_id and is_deleted=0");
	$res2 = oci_execute($sql2);
	$row2 = oci_fetch_row($sql2);
	
	if($row1[0]!=null){
		$sql = oci_parse($conn, "update salesarea_user set is_deleted=1 where user_id=$user_id and salesarea_id=$salesarea_id");
		$res = oci_execute($sql);
	}
	
	if($row2[0]==1){
		$sql_check = oci_parse($conn, "select division_id from sales_areas where id=$salesarea_id and is_deleted=0");
		$res_check = oci_execute($sql_check);
		$row_check = oci_fetch_row($sql_check);
		$division_id = $row_check[0];
		
		$sql3 = oci_parse($conn, "update user_division set is_deleted=1 where user_id=$user_id and division_id=$division_id");
		$res3 = oci_execute($sql3);
	}
	
    if($res){
        echo "Success";
    }
	else{
        echo "Failed";
    }

?>
