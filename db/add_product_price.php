<?php
	session_start();
    $db = "//172.16.28.29:1521/ORA11G";


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
	
	$user_id = $_SESSION['user_id'];
	
    $sql_id1 = oci_parse($conn, "select max(id) from logs");			
	$res_id1 = oci_execute($sql_id1);
	$row_id1 = oci_fetch_row($sql_id1);
	$id = $row_id1[0]+1;
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Add Product Price',:user_id,CURRENT_TIMESTAMP,0,'Products')");			
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs);
	
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

    $product_price=$_POST['product_price'];
    $product_id=$_POST['id'];
    $res="";
		
	$sql1 = oci_parse($conn, "select id from product_price where product_id=$product_id");
    	oci_execute($sql1);
	$row1=oci_fetch_row($sql1);
	
	if(empty($row1[0])){
		$sql = oci_parse($conn, 'INSERT INTO product_price (id,product_id,product_price,creation_date) VALUES(PRODUCTPRICE_ID.nextval,:product_id,:product_price,CURRENT_DATE)');		
		oci_bind_by_name($sql, ':product_price', $product_price);
		oci_bind_by_name($sql, ':product_id', $product_id);
		$res = oci_execute($sql);

		
    }
	else{
		$sql = oci_parse($conn, "update product_price set product_id=$product_id, product_price='$product_price', update_date=CURRENT_DATE where product_id=$product_id");
		$res = oci_execute($sql);		
    }
	if($res){
		echo "Success";
	}
	else{
		echo "Failed";
	}

?>
