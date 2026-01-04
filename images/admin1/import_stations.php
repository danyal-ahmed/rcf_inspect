<?php 
require_once(dirname(__FILE__).'/header/header_session.php');
//$_SESSION['main_user']='main_user';
?>
<!DOCTYPE html>
<html>
<head>
	<title>Retail Mobile Inspection Portal</title>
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
        Import Station
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="stations.php">Stations</a></li>
        <li class="active">Import Stations</li>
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
				<button type="submit" class="btn btn-success" name="btn_upload" id="upload_btn" disabled>Import Stations</button>	
				</form>	
				<br><br><br>
				<button class="btn btn-primary" id="sampleFile" onclick="sampleFile()">Download Sample Import File</button>
				<br><br>		
				<?php
				if(isset($_POST['btn_upload'])){

				$db = "(DESCRIPTION=(ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = 172.16.4.197)(PORT = 1521)))(CONNECT_DATA=(SID=ORA11G)))" ;

				if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
				{
						//echo "Successfully connected to Oracle<br>";
				}else{
					$err = OCIError();
					echo "Connection failed" . $err[text];
				}

				$res="";
				
				$filetmp = $_FILES["file_img"]["tmp_name"];
				$filename = $_FILES["file_img"]["name"];
				$filetype = $_FILES["file_img"]["type"];
				$filepath = "../uploads/".$filename;
				move_uploaded_file($filetmp,$filepath);		
				////////////////////////////////////////////////////////////////

				
				include ("PHPExcel/IOFactory.php");  
				$html="<table border='1'>";  
				
				if($filename==''){
					echo "<script>
						  alert('Please choose a file first!');
						  </script>";
				}
				else if(strpos($filename, 'csv') || strpos($filename, 'xls') !== false){
				
				$objPHPExcel = PHPExcel_IOFactory::load($filepath); 
				foreach ($objPHPExcel->getWorksheetIterator() as $worksheet)   
				{  
				$highestRow = $worksheet->getHighestRow();  
				
				for ($row=2; $row<=$highestRow; $row++)  
				{  				
				$html.="<tr>";  
				$name = $worksheet->getCellByColumnAndRow(0, $row)->getValue(); 
$name = oracle_escape_string($name);				
				$outlet_code = $worksheet->getCellByColumnAndRow(1, $row)->getValue(); 
$outlet_code = oracle_escape_string($outlet_code);
				$station_type = $worksheet->getCellByColumnAndRow(2, $row)->getValue(); 
$station_type = oracle_escape_string($station_type);
				$latitude = $worksheet->getCellByColumnAndRow(3, $row)->getValue(); 
$latitude = oracle_escape_string($latitude);
				$longitude = $worksheet->getCellByColumnAndRow(4, $row)->getValue(); 
$longitude = oracle_escape_string($longitude);
				$location = $worksheet->getCellByColumnAndRow(5, $row)->getValue(); 
$location = oracle_escape_string($location);
				$outlet_category = $worksheet->getCellByColumnAndRow(6, $row)->getValue(); 
$outlet_category = oracle_escape_string($outlet_category);
					
				if($name!='' || $outlet_code!='' || $station_type!='' || $latitude!='' || $longitude!='' || $location!='' || $outlet_category!=''){
						if(($station_type=='NVRO' || $station_type=='OVRO') && ($outlet_category=='DFA' || $outlet_category=='DFB' ||$outlet_category=='CF')){
							$sql_check = oci_parse($conn, "select * from stations where outlet_code = '$outlet_code' and is_deleted=0");
							$result = oci_execute($sql_check);
							$rows = oci_fetch_all($sql_check,$res);
							
							if($rows != 0){	
								$sql = oci_parse($conn, "UPDATE stations set name='$name',outlet_code = '$outlet_code',station_type='$station_type',latitude='$latitude',
								longitude='$longitude',location='$location',outlet_category='$outlet_category',update_date=CURRENT_DATE where outlet_code='$outlet_code'");
								$res = oci_execute($sql);
							}
							else{
								if($name!=''){
									$sql_id = oci_parse($conn, "select max(id) from stations");
									oci_execute($sql_id);
									$row_id=oci_fetch_row($sql_id);
									$id=$row_id[0]+1;
									
									$sql = oci_parse($conn, "INSERT INTO stations(id,name,outlet_code,station_type,latitude,longitude,location,creation_date,outlet_category,is_deleted) VALUES 
									(:id,:name,:outlet_code,:station_type,:latitude,:longitude,:location,CURRENT_DATE,:outlet_category,0)");  
									oci_bind_by_name($sql, ':id', $id);
									oci_bind_by_name($sql, ':name', $name);
									oci_bind_by_name($sql, ':outlet_code', $outlet_code);
									oci_bind_by_name($sql, ':station_type', $station_type);
									oci_bind_by_name($sql, ':latitude', $latitude);
									oci_bind_by_name($sql, ':longitude', $longitude);
									oci_bind_by_name($sql, ':location', $location);
									oci_bind_by_name($sql, ':outlet_category', $outlet_category);
									$res = oci_execute($sql);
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
						  window.location.href='stations.php';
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
	window.location.href="export_sample_stations.php";			
}
</script>

</body>
</html>
