<?php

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

				$db = "(DESCRIPTION=(ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = 172.16.4.197)(PORT = 1521)))(CONNECT_DATA=(SID=ORA11G)))" ;

				if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
				{
						//echo "Successfully connected to Oracle<br>";
				}else{
					$err = OCIError();
					echo "Connection failed" . $err[text];
				}

				$res="";
				$count=1;
				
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
					$html.="<tr>"; 
					$inspection_id = $worksheet->getCellByColumnAndRow(0, $row)->getValue(); 
					$inspection_id = oracle_escape_string($inspection_id); 
					$station_id = $worksheet->getCellByColumnAndRow(1, $row)->getValue(); 
					$station_id = oracle_escape_string($station_id);
					$inspectiondate = $worksheet->getCellByColumnAndRow(5, $row)->getValue(); 
					$inspectiondate = oracle_escape_string($inspectiondate);
					$inspectedby = $worksheet->getCellByColumnAndRow(3, $row)->getValue(); 
					$inspectedby = oracle_escape_string($inspectedby);
					
					
					//if($station_id !=null || $station_id !=0){ 
					
						$sql = oci_parse($conn, "INSERT INTO inspections(inspection_id,stationid,inspectiondate,inspectedby,creation_date) VALUES 
							(:inspection_id,:station_id,:inspectiondate,:inspectedby,CURRENT_DATE)"); 
	
						oci_bind_by_name($sql, ':inspection_id', $inspection_id);	
						oci_bind_by_name($sql, ':station_id', $station_id);	
						oci_bind_by_name($sql, ':inspectiondate', $inspectiondate);	
						oci_bind_by_name($sql, ':inspectedby', $inspectedby);	
							
						$result = oci_execute($sql);
		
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
