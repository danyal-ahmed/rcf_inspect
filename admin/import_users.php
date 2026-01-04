<?php 
//error_reporting(E_ALL);
//ini_set('display_errors', '1');

require_once(dirname(__FILE__).'/header/header_session.php');
require_once '../vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;
//$_SESSION['main_user']='main_user';
?>
<!DOCTYPE html>
<html>
<head>
	<title>RC&F Mobile Inspection Portal</title>
	<?php require_once(dirname(__FILE__).'/includes/includes.php');?>
</head>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <?php require_once(dirname(__FILE__).'/header/header.php');?>		  
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Import Users
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="users.php">Users</a></li>
        <li class="active">Import Users</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="row">
        <!-- left column -->
        <div class="col-md-12">
          <!-- general form elements -->
          <div class="box box-primary">
				<br><br>
				<center>
				<form method="post" enctype="multipart/form-data">
				<label>*Please Upload Excel File</label>
				<br><br>	
				<input style="margin-left:140px;" type="file" name="file_img" id="input_file"/>
				<br><br>
				<button type="submit" class="btn btn-success" name="btn_upload" id="upload_btn" disabled>Import Users</button>	
				</form>	
				<br><br><br>
				<button class="btn btn-primary" id="sample_import" onclick="sampleImportFile()">Download Sample Import File</button>
				<br><br>		
				<?php
				if(isset($_POST['btn_upload'])){

				$db = "//172.16.28.29:1521/ORA11G";

				if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
				{
					$user_id = $_SESSION['user_id'];
					
					$sql_id = oci_parse($conn, "select max(id) from logs");			
					$res_id = oci_execute($sql_id);
					$row_id = oci_fetch_row($sql_id);
					$l_id = $row_id[0]+1;
					
					$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Import Users',:user_id,CURRENT_TIMESTAMP,0,'Users')");			
					oci_bind_by_name($sql_logs, ':id', $l_id);
					oci_bind_by_name($sql_logs, ':user_id', $user_id);
					$res_logs = oci_execute($sql_logs);

				}else{
					$err = oci_error();
					echo "Connection failed" . $err['text'];
				}

				$res="";
				
				$filetmp = $_FILES["file_img"]["tmp_name"];
				$filename = $_FILES["file_img"]["name"];
				$filetype = $_FILES["file_img"]["type"];
				$filepath = "../uploads/".$filename;
				move_uploaded_file($filetmp,$filepath);		
				////////////////////////////////////////////////////////////////

				
				$html="<table border='1'>";  
				
				if($filename==''){
					echo "<script>
						  alert('Please choose a file first!');
						  </script>";
				}
				else if(strpos($filename, 'csv') || strpos($filename, 'xls') !== false){
				
				$spreadsheet = IOFactory::load($filepath); 
				foreach ($spreadsheet->getWorksheetIterator() as $worksheet)   
				{  
				$highestRow = $worksheet->getHighestRow();  
				
				for ($row=2; $row<=$highestRow; $row++)  
				{  				
					$html.="<tr>";  
					$full_name = $worksheet->getCell('A'.$row)->getValue();        
$full_name = oracle_escape_string($full_name);
					$user_name = $worksheet->getCell('B'.$row)->getValue();  
$user_name = oracle_escape_string($user_name);
					$password = $worksheet->getCell('C'.$row)->getValue();  
$password = oracle_escape_string($password);
					$user_mode = $worksheet->getCell('D'.$row)->getValue();  
$user_mode = oracle_escape_string($user_mode);
					$contact = $worksheet->getCell('E'.$row)->getValue(); 
$contact = oracle_escape_string($contact); 
					$role_id = $worksheet->getCell('F'.$row)->getValue(); 
$role_id = oracle_escape_string($role_id); 
					
					if($role_id!=''){
						$sql_check1 = oci_parse($conn, "select * from roles where id=$role_id and is_deleted=0");
						$result1 = oci_execute($sql_check1);
						$row1 = oci_fetch_row($sql_check1);
					
						if($user_name!=''){
							if(!empty($row1[0])){
								$sql_check = oci_parse($conn, "select * from users where user_name = '$user_name' and is_deleted=0");
								$result = oci_execute($sql_check);
								$rows = oci_fetch_all($sql_check,$res);
								if($full_name!=''){
									if($password!='' || $user_mode!=''){
										if($rows != 0){	
											$sql = oci_parse($conn, "UPDATE users set full_name='$full_name',user_name='$user_name',user_mode='$user_mode',contact='$contact',password='$password',role_id=$role_id,update_date=CURRENT_DATE where user_name='$user_name'");
											$res = oci_execute($sql);
										}
										else{
											$sql_id = oci_parse($conn, "select max(id) from users");
											oci_execute($sql_id);
											$row_id=oci_fetch_row($sql_id);
											$id=$row_id[0]+1;

											$sql = oci_parse($conn, "INSERT INTO users(id,full_name,user_name,user_mode,contact,password,role_id,is_deleted,deactivate_status,creation_date) VALUES 
											(:id,:full_name,:user_name, :user_mode, :contact, :password, :role_id,0,0,CURRENT_DATE)");  
											oci_bind_by_name($sql, ':id', $id);
											oci_bind_by_name($sql, ':full_name', $full_name);
											oci_bind_by_name($sql, ':user_name', $user_name);
											oci_bind_by_name($sql, ':user_mode', $user_mode);
											oci_bind_by_name($sql, ':contact', $contact);
											oci_bind_by_name($sql, ':password', $password);
											oci_bind_by_name($sql, ':role_id', $role_id);
											$res = oci_execute($sql);
										}
									}
								}							

							}
						}
					}
						
				}
				}
				}				
				else{
				echo "<script>
						alert('Invalid file type. Please select an excel file!');
						</script>";
				}				

				if($res){
				
					echo "<script>
						  alert('Records Imported');
						  window.location.href='users.php';
						  </script>";
				}
				else{
					echo "<script>
						  alert('Records Not Imported. Please Try Again..');
						  </script>";		
				}

				}
function oracle_escape_string($str)
{
return str_replace("'", "\'", $str);
}
				?>
				</div>
				</center>
          <!-- /.box -->
        </div>

      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <?php require_once(dirname(__FILE__).'/sidebar/sidebar.php'); ?>
  <?php require_once(dirname(__FILE__).'/footer/footer.php');?>

  <!-- Add the sidebar's background. This div must be placed
       immediately after the control sidebar -->
  <div class="control-sidebar-bg"></div>
</div>
<!-- ./wrapper -->

<!-- jQuery 3 -->
<?php require_once(dirname(__FILE__).'/scripts/scripts.php');?>

<script>
$("#input_file").click(function(){
	document.getElementById('upload_btn').disabled = false;
});

function save(){ 
	if(document.getElementById('img_file').hidden)
	{
		alert("No File");		
	}
	else{
		window.location.href="../db/add_image.php";
	}			
}

function sampleImportFile(){ 
	window.location.href="export_sample_users.php";			
}
</script>

</body>
</html>
