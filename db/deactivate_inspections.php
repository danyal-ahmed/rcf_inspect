<?php
$db = "//172.16.28.29:1521/ORA11G";


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
 
    $id=$_POST['id'];
	
    $sql = oci_parse($conn, "Update inspections set deactivate_status=1 where inspection_id=$id");
    $res = oci_execute($sql);
	
	$sql_inspectiondate1 = oci_parse($conn, "select inspection_date, stationid from inspections where inspection_id = $id");
    $res_inspectiondate1 = oci_execute($sql_inspectiondate1);
	$row_inspectiondate1 = oci_fetch_row($sql_inspectiondate1);
	
	$stationid = $row_inspectiondate1[1];
	
	$sql_inspectiondate2 = oci_parse($conn, "select inspection_date from (select inspection_date from inspections where inspection_id < $id and stationid = $stationid and is_deleted=0 and deactivate_status=0 order by inspection_id desc) where ROWNUM=1");
    $res_inspectiondate2 = oci_execute($sql_inspectiondate2);
	$row_inspectiondate2 = oci_fetch_row($sql_inspectiondate2);
	
	$inspectiondate1 = $row_inspectiondate1[0];
	$inspectiondate2 = $row_inspectiondate2[0];
	
	$sql_purchase = oci_parse($conn, "Update purchase_f set is_used=0 where created_date between '$inspectiondate2' and '$inspectiondate1'");
    $res_purchase = oci_execute($sql_purchase);
	
    $sql1 = oci_parse($conn, "Update tanksreadings set deactivate_status=1 where inspection_id=$id");
    $res1 = oci_execute($sql1);
	
    $sql2 = oci_parse($conn, "Update nozzlesreadings set deactivate_status=1 where inspection_id=$id");
    $res2 = oci_execute($sql2);
	
    if($res){
        echo "Success";
    }
	else{
        echo "Failed";
    }

?>
