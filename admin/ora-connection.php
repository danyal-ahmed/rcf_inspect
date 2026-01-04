<?php
	$db = "//172.16.28.29:1521/ORA11G";
    $conn = oci_connect('Inspection', 'DBadmin54321', $db);
    ini_set('max_execution_time', '600'); //10 minutes
?>