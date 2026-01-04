<?php
$db = "//172.16.28.29:1521/ORA11G";


if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
 
	$subcategory_id = $_POST['subcategory_id'];
	
	$dataArray = array();
	
	$sql = oci_parse($conn, "select g.general_question_id,g.question_name from general_questions g where
							 g.question_type='multiple_choice' and 
							 g.question_pool_subcategory_id=$subcategory_id and g.is_disabled=0");
    $res = oci_execute($sql);
	
							
	while($row = oci_fetch_row($sql)){
		$data = array("general_question_id"=>$row[0],"question_name"=>$row[1]);
		array_push($dataArray, $data);
	}
	
	echo json_encode($dataArray);
?>
