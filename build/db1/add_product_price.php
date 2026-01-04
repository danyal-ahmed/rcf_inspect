<?php
	session_start();
    $db = "(DESCRIPTION=(ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = 172.16.4.197)(PORT = 1521)))(CONNECT_DATA=(SID=ORA11G)))" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = OCIError();
	echo "Connection failed" . $err[text];
}

    $product_price=$_POST['product_price'];
    $product_id=$_POST['id'];
    $res="";
		
	$sql1 = oci_parse($conn, "select id from product_price where product_id=$product_id");
    	oci_execute($sql1);
	$row1=oci_fetch_row($sql1);
	
	if($row1[0]==0){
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
