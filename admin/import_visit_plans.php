<?php 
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
        Import Visit Plans
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="visit_plans.php">Visit Plans</a></li>
        <li class="active">Import Visit Plans</li>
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
				<button type="submit" class="btn btn-success" name="btn_upload" id="upload_btn" disabled>Import Visit Plans</button>	
				</form>	
				<br><br><br>
				<button class="btn btn-primary" id="sampleFile" onclick="sampleFile()">Download Sample Import File</button>
				<br><br>		
				<?php 
				if(isset($_POST['btn_upload'])){

				$db = "//172.16.28.29:1521/ORA11G";

				if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
				{
					session_start();
					$userid = $_SESSION['user_id'];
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
					$username = $worksheet->getCell('A'.$row)->getValue(); 
					$username = oracle_escape_string($username);
					
					$loc_code = $worksheet->getCell('B'.$row)->getValue(); 
					$loc_code = oracle_escape_string($loc_code);

					$loc_type = $worksheet->getCell('C'.$row)->getValue(); 
					$loc_type = oracle_escape_string($loc_type);
					
					$visit_date = $worksheet->getCell('D'.$row)->getValue(); 
					$visit_date = oracle_escape_string($visit_date);

					$visit_time = $worksheet->getCell('E'.$row)->getValue(); 
					$visit_time = oracle_escape_string($visit_time);
					
					//$user_id=1;
					$station_id=0;
					$storage_loc_id=0;
					
					if($username!=''){ 
						$sql_check1 = oci_parse($conn, "select id from users where user_name='$username' and is_deleted=0");
						$result1 = oci_execute($sql_check1);
						$row1 = oci_fetch_row($sql_check1);
						if($row1[0]!=''){
							$user_id = $row1[0];
						}else{
							$user_id = 0;
						}
						
						if($loc_type=='station'){
							$sql_check2 = oci_parse($conn, "select id from stations where outlet_code='$loc_code' and is_deleted=0");
							$result2 = oci_execute($sql_check2);
							$row2 = oci_fetch_row($sql_check2);
							if(!empty($row2[0])){
								$station_id = $row2[0];
							}else{
								$station_id = 0;
							}
						}else if($loc_type=='storage'){
							$sql_check2 = oci_parse($conn, "select storage_location_id from storage_locations where storage_location_code='$loc_code' and is_deleted=0");
							$result2 = oci_execute($sql_check2);
							$row2 = oci_fetch_row($sql_check2);
							if(!empty($row2[0])){
								$storage_loc_id = $row2[0];
							}else{
								$storage_loc_id = 0;
							}	
						}
						
						$sql = oci_parse($conn, "INSERT INTO visit_plans(user_id,station_id,loc_id,visit_date,visit_time,creation_date,created_by) VALUES 
						(:user_id,:station_id,:storage_loc_id,:visit_date,:visit_time,CURRENT_DATE,:created_by)"); 
						oci_bind_by_name($sql, ':user_id', $user_id);
						oci_bind_by_name($sql, ':station_id', $station_id);
						oci_bind_by_name($sql, ':storage_loc_id', $storage_loc_id);
						oci_bind_by_name($sql, ':visit_date', $visit_date);
						oci_bind_by_name($sql, ':visit_time', $visit_time);
						oci_bind_by_name($sql, ':created_by', $userid);
						$res = oci_execute($sql);
							//}
						//}	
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

function sampleFile(){ 
	window.location.href="export_sample_visit_plans.php";			
}
</script>

</body>
</html>
