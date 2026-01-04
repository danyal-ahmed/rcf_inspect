<?php 
require_once(dirname(__FILE__).'/header/header_session.php');
require_once '../vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;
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
        Import Storage Locations
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="storage_locations.php">Storage Locations</a></li>
        <li class="active">Import Storage Locations</li>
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
				<button type="submit" class="btn btn-success" name="btn_upload" id="upload_btn" disabled>Import Storage Locations</button>	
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
					
					$sql_id = oci_parse($conn, "select max(id) from logs");			
					$res_id = oci_execute($sql_id);
					$row_id = oci_fetch_row($sql_id);
					$id = $row_id[0]+1;
					
					$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Import Storage Locations',:user_id,CURRENT_TIMESTAMP,0,'Storage Locations')");			
					oci_bind_by_name($sql_logs, ':id', $id);
					oci_bind_by_name($sql_logs, ':user_id', $userid);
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
					$location = $worksheet->getCell('A'.$row)->getValue(); 
					$location = oracle_escape_string($location);
					
					$code = $worksheet->getCell('B'.$row)->getValue(); 
					$code = oracle_escape_string($code);	

					$lat = $worksheet->getCell('C'.$row)->getValue(); 
					$lat = oracle_escape_string($lat);				

					$lng = $worksheet->getCell('D'.$row)->getValue(); 
					$lng = oracle_escape_string($lng);				

					$address = $worksheet->getCell('E'.$row)->getValue(); 
					$address = oracle_escape_string($address);									
					
					if($location=='' && $code=='' && $lat=='' && $lng=='' && $address==''){
						//$res = '';
					}else{
						$sql2 = oci_parse($conn, "select storage_location_code from storage_locations where storage_location_code='$code' and is_deleted=0");
						$res2 = oci_execute($sql2);
						$row2 = oci_fetch_row($sql2);
						$loc_code = $row2[0];
						
						if($loc_code=='' || $loc_code==null){
							$sql = oci_parse($conn, "INSERT INTO storage_locations(storage_location_name,storage_location_code,lat,lng,storage_location_address,
							creation_date,created_by) VALUES 
							(:location,:code,:lat,:lng,:address,CURRENT_DATE,:created_by)"); 
							oci_bind_by_name($sql, ':location', $location);
							oci_bind_by_name($sql, ':code', $code);
							oci_bind_by_name($sql, ':lat', $lat);
							oci_bind_by_name($sql, ':lng', $lng);
							oci_bind_by_name($sql, ':address', $address);
							oci_bind_by_name($sql, ':created_by', $userid);
							$res = oci_execute($sql);	
						}else{						
							$sql = oci_parse($conn, "update storage_locations set storage_location_name='$location',storage_location_code='$code',
							lat='$lat',lng='$lng',storage_location_address='$address',update_date=CURRENT_DATE,updated_by=$userid,is_deleted=0
							where storage_location_code='$code");
							$res = oci_execute($sql);
						}
						$res = 'success';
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
						  alert('Error in import. Please insert data correctly!');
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
	window.location.href="export_sample_storage_location.php";			
}
</script>

</body>
</html>
