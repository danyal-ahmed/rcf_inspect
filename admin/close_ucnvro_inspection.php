<?php
$role = 'Retail Construction Admin';
if (md5($role) <> $_GET['role'])
    header('Location: ' . $_SERVER['HTTP_REFERER']);

$db = "//172.16.28.29:1521/ORA11G";

if ($conn = oci_connect('Inspection', 'DBadmin54321', $db)) {
} else {
    $err = oci_error();
    echo "Connection failed" . $err['text'];
    die;
}

$inspection_id = $_GET['inspection_id'];

//SET INSPECTION STATUS TO 2=QUERY CLOSE
$update_status= oci_parse($conn,"update UCNVRO_INSPECTIONS set QUERY_STATUS=2 where UCNVRO_INSPECTION_ID=$inspection_id"); 	
$update_status = oci_execute($update_status);
header('Location: ' . $_SERVER['HTTP_REFERER']);
