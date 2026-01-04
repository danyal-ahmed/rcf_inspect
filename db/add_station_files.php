<?php
    $db = "//172.16.28.29:1521/ORA11G";


	if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
	{
	
		session_start();
	
		$user_id = $_SESSION['user_id'];

		/*
		$sql_id1 = oci_parse($conn, "select max(id) from logs");			
		$res_id1 = oci_execute($sql_id1);
		$row_id1 = oci_fetch_row($sql_id1);
		$id = $row_id1[0]+1;
		
		$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Add New Sales Area',:user_id,CURRENT_TIMESTAMP,0,'Sales Areas')");			
		oci_bind_by_name($sql_logs, ':id', $id);
		oci_bind_by_name($sql_logs, ':user_id', $user_id);
		$res_logs = oci_execute($sql_logs);
		*/
	
	}else{
		$err = oci_error();
		echo "Connection failed" . $err['text'];
	}
 


    $station_id=$_POST['station_id'];
	$category_id=$_POST['category_id'];

	if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'submit') {
		// Handle the submission of file names stored in the session
		if (isset($_SESSION['uploaded_files'])) {
	
			//var_dump($_SESSION['uploaded_files']);

			$error = 0;

			foreach($_SESSION['uploaded_files'] as $value){

				$file_name = $value;
				$file_title = $_SESSION['uploaded_files_details'][$value]['file_title'];
				$file_type = $_SESSION['uploaded_files_details'][$value]['type'];
				$file_size = $_SESSION['uploaded_files_details'][$value]['size'];

				//echo $station_id."--".$file_name."--".$file_type."--".$file_size."--".$category_id."--".$user_id;die;

				$sql_id = oci_parse($conn, "select max(id) from station_files");
				oci_execute($sql_id);
				$row_id=oci_fetch_row($sql_id);
				$id=$row_id[0]+1;

				$sql = oci_parse($conn, "INSERT INTO station_files (id,station_id,file_name,file_title,file_type,file_size,category_id,created_by,creation_date,is_deleted) VALUES (:id,:station_id,:file_name,:file_title,:file_type,:file_size,:category_id,:user_id,CURRENT_DATE,0)");
				oci_bind_by_name($sql, ':id', $id);				
				oci_bind_by_name($sql, ':station_id', $station_id);
				oci_bind_by_name($sql, ':file_name', $file_name);
				oci_bind_by_name($sql, ':file_title', $file_title);
				oci_bind_by_name($sql, ':file_type', $file_type);
				oci_bind_by_name($sql, ':file_size', $file_size);
				oci_bind_by_name($sql, ':category_id', $category_id);
				oci_bind_by_name($sql, ':user_id', $user_id);
				$res = oci_execute($sql);
				
				//$err = oci_error($sql);
				//echo htmlentities($err['message']);

				if(!$res){
					$error = 1;
				}
			}

			// if all files have been saved
			if($error ==0){
				echo "Success";
			}
			else{
				echo "Query Error";
			}
		}
		else {
			echo "Session Error";
		}
	}
	else{
		echo "Post Error";
	}





	/*

	$sql1 = oci_parse($conn, "select id from sales_areas where name='$name' and division_id=$division_id and is_deleted=0");
    $res1 = oci_execute($sql1);
	$row1=oci_fetch_row($sql1);
	
	if(empty($row1[0])){
		$sql = oci_parse($conn, "INSERT INTO sales_areas (id,name,division_id,creation_date,is_deleted,deactivate_status) VALUES (:id,:name,:division_id,CURRENT_DATE,0,0)");
		oci_bind_by_name($sql, ':id', $id);
		oci_bind_by_name($sql, ':name', $name);
		oci_bind_by_name($sql, ':division_id', $division_id);
		$res = oci_execute($sql);
		echo "Success";
	}
	else{
        echo "Error";
    }
	
	*/
?>
