<?php
session_start();
$user_id = $_SESSION['user_id'];
$role = strtoupper($_SESSION['role']);

$db = "//172.16.28.29:1521/ORA11G" ;


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
	$user_id = $_POST['user_name1_option'];
	if(isset($_POST['multiple']) && $_POST['multiple'] == 1){
		$user_id = implode(',',$user_id);
	}

	$dataArray = array();
	
	if ($role <> 'DIVISIONAL ENGINEER') {
	$sql_salesarea_details = oci_parse($conn, "select id,name from sales_areas where id IN 
	(select salesarea_id from salesarea_user where user_id in ($user_id) and is_deleted=0)
	and is_deleted=0 order by name asc");
	} else
	{
		$sql_salesarea_details = oci_parse($conn, "SELECT distinct sa.id,sa.name from sales_areas sa
		JOIN salesarea_station st   ON sa.id = st.SALESAREA_ID
		JOIN user_station      us   ON st.STATION_ID = us.STATION_ID
	WHERE
			us.user_id in ( ".$user_id." )
		AND sa.IS_DELETED = 0
		AND sa.deactivate_status = 0
		AND st.IS_DELETED = 0
		AND us.is_deleted = 0
	ORDER BY sa.name");
	}
	$res_salesarea_details= oci_execute($sql_salesarea_details);
		
	while($row1 = oci_fetch_row($sql_salesarea_details))
	{
		$data = array("salesarea_id"=>$row1[0],"salesarea_name"=>$row1[1]);
		array_push($dataArray, $data);
	} 
	
	echo json_encode($dataArray);
?>
