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
	$sql_division_details = oci_parse($conn, "select id,name from divisions where id IN 
	(select division_id from user_division where user_id in ($user_id) and is_deleted=0)
	and is_deleted=0 order by name asc");
	
	}
	else
	{
		$sql_division_details = oci_parse($conn, "SELECT distinct d.id,d.name from divisions d
		JOIN sales_areas sa         ON d.ID = sa.division_id
		JOIN salesarea_station st   ON sa.id = st.SALESAREA_ID
		JOIN user_station      us   ON st.STATION_ID = us.STATION_ID
	WHERE
			us.user_id in (".$user_id.")
		AND d.is_deleted = 0
		AND sa.IS_DELETED = 0
		AND sa.deactivate_status = 0
		AND us.is_deleted = 0
	ORDER BY d.name");
	}
	$res_division_details= oci_execute($sql_division_details);
	while($row2 = oci_fetch_row($sql_division_details))
	{	
		$data = array("division_id"=>$row2[0],"division_name"=>$row2[1]);
		array_push($dataArray, $data);
	} 
	
	echo json_encode($dataArray);
?>
