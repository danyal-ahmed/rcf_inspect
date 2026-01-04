<?php
require_once '../vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;
?>
<!DOCTYPE html>
<html>
<head>
	<title>Inspection Portal</title>
</head>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">
	  
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->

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
				<button type="submit" class="btn btn-success" name="btn_upload" id="upload_btn">Import</button>	
				</form>	
				<br><br><br>		
				<?php 
				if(isset($_POST['btn_upload'])){

				$db = "//172.16.28.29:1521/ORA11G";

				if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
				{
						//echo "Successfully connected to Oracle<br>";
				}else{
					$err = oci_error();
					echo "Connection failed" . $err['text'];
				}

				$res="";
				$count=1;
				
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
				
				for ($row=1; $row<=$highestRow; $row++)  
				{  				
					$html.="<tr>"; 
					$inspection_id = $worksheet->getCell('A'.$row)->getValue(); 
					$inspection_id = oracle_escape_string($inspection_id);					
					
					//if($station_id !=null || $station_id !=0){ 
					
						$sql = oci_parse($conn,"select survey_result from hsedata where inspection_id=$inspection_id"); 					
						$result = oci_execute($sql);
						$row = oci_fetch_row($sql);
						
						$sql_hse = oci_parse($conn,"update inspections set hse_rating='$row[0]' where inspection_id=$inspection_id"); 					
						$result_hse = oci_execute($sql_hse);
						
						$sql1 = oci_parse($conn,"select survey_result from forecourtdata where inspection_id=$inspection_id"); 					
						$result1 = oci_execute($sql1);
						$row1 = oci_fetch_row($sql1);
						
						$sql_forecourt = oci_parse($conn,"update inspections set forecourt_rating='$row1[0]' where inspection_id=$inspection_id"); 					
						$result_forecourt = oci_execute($sql_forecourt);
		
		//			}					
					
				}  
				}
				}	
				else{
				echo "<script>
						alert('Invalid file type. Please select an excel file!');
						</script>";
				}				
				if($result){
				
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
l
      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->
  </div>
  
</div>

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

</script>

</body>
</html>
