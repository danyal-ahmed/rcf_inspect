<?php 
require_once(dirname(__FILE__).'/header/header_session.php');
//$_SESSION['main_user']='main_user';
?>
<!DOCTYPE html>
<html>
<head>
	<title>Inspection Portal</title>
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
        Import Divisions
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="divisions.php">Divisions</a></li>
        <li class="active">Import Divisions</li>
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
				<button type="submit" class="btn btn-success" name="btn_upload" id="upload_btn" disabled>Import Divisions</button>	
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
				
				for ($row=1; $row<=$highestRow; $row++)  
				{  	
				
					////////////////// For PMG /////////////////////			
					
					$a = $worksheet->getCellByColumnAndRow(2, $row)->getValue(); 
					$a = oracle_escape_string($a);
					$b = $worksheet->getCellByColumnAndRow(5, $row)->getValue(); 
					$b = oracle_escape_string($b);
					$c = $worksheet->getCellByColumnAndRow(8, $row)->getValue(); 
					$c = oracle_escape_string($c);
					$d = $worksheet->getCellByColumnAndRow(11, $row)->getValue(); 
					$d = oracle_escape_string($d);
					$e = $worksheet->getCellByColumnAndRow(14, $row)->getValue(); 
					$e = oracle_escape_string($e);
					$f = $worksheet->getCellByColumnAndRow(17, $row)->getValue(); 
					$f = oracle_escape_string($f);	
					$result = $worksheet->getCellByColumnAndRow(20, $row)->getValue(); 
					$result = oracle_escape_string($result);
					$user_id = $worksheet->getCellByColumnAndRow(23, $row)->getValue(); 
					$user_id = oracle_escape_string($user_id);
					$station_id = $worksheet->getCellByColumnAndRow(24, $row)->getValue(); 
					$station_id = oracle_escape_string($station_id);	
					$inspection_id = $worksheet->getCellByColumnAndRow(25, $row)->getValue(); 
					$inspection_id = oracle_escape_string($inspection_id);					
					
					$sql_id = oci_parse($conn, "select max(id) from calculation");
					$res_id = oci_execute($sql_id);
					$row_id = oci_fetch_row($sql_id);	
					$id=$row_id[0]+1;
					
					$sql = oci_parse($conn, "INSERT INTO calculation(id,inspection_id,product_id,user_id,stations_id,col_a,col_b,col_c,col_d,col_e,col_f,col_result,deactivate_status) VALUES 
						(:id,:inspection_id,1,:user_id,:station_id,:a,:b,:c,:d,:e,:f,:result,0)"); 

					oci_bind_by_name($sql, ':id', $id);	
					oci_bind_by_name($sql, ':inspection_id', $inspection_id);	
					oci_bind_by_name($sql, ':user_id', $user_id);	
					oci_bind_by_name($sql, ':station_id', $station_id);	
					oci_bind_by_name($sql, ':a', $a);	
					oci_bind_by_name($sql, ':b', $b);	
					oci_bind_by_name($sql, ':c', $c);	
					oci_bind_by_name($sql, ':d', $d);	
					oci_bind_by_name($sql, ':e', $e);	
					oci_bind_by_name($sql, ':f', $f);	
					oci_bind_by_name($sql, ':result', $result);	
						
					$res = oci_execute($sql);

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
	window.location.href="export_sample_divisions.php";			
}
</script>

</body>
</html>
