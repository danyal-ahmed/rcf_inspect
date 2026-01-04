<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

$db = "//172.16.28.29:1521/ORA11G";


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
	session_start();
	
	$user_id = $_SESSION['user_id'];
	$issuperadmin = $_SESSION['issuperadmin'];
	
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
 
$data = array();
$type = array();

$subcategory_id = $_POST['subcategory_id'];

$query  = "select * from question_pool_subcategory where question_pool_subcategory_id = $subcategory_id ";
$query 	= oci_parse($conn, $query);
$result = oci_execute($query);
$row 	= oci_fetch_row($query);
$parent_category_id = $row[2];

$array['parent_category_id'] = $parent_category_id;

echo json_encode($array);

?>
