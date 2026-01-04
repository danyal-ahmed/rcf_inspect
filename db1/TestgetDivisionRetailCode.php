<?php
$db = "//172.16.28.29:1521/ORA11G" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
	$division_id = $_POST['division_option'];
	$dataArray = array();	
	
	$sql_station_id = oci_parse($conn, "select ss.station_id from salesarea_station ss, stations st 
	where ss.is_deleted=0 and ss.station_id = st.id and ss.salesarea_id IN 
		(select id from sales_areas where division_id = $division_id and is_deleted=0)
	order by st.outlet_code asc");
	$res_station_id= oci_execute($sql_station_id);
	while($row1 = oci_fetch_row($sql_station_id)){
			
			$sql = oci_parse($conn, "select outlet_code from stations where id = $row1[0] and is_deleted=0");
			$res = oci_execute($sql);
			while($row2 = oci_fetch_row($sql)){
				$data = array("outlet_code"=>$row2[0]);
				array_push($dataArray, $data);
			}	
		}
	
	echo json_encode($dataArray);
?>
