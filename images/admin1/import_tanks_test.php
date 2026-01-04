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
					$id = $worksheet->getCellByColumnAndRow(0, $row)->getValue(); 
			                $id = oracle_escape_string($id);					
					$name = $worksheet->getCellByColumnAndRow(1, $row)->getValue(); 
					$name = oracle_escape_string($name);
					$unit = $worksheet->getCellByColumnAndRow(3, $row)->getValue(); 
					$unit = oracle_escape_string($unit);
					$opening_balance = $worksheet->getCellByColumnAndRow(4, $row)->getValue(); 
					$opening_balance = oracle_escape_string($opening_balance);
					$max_quantity = $worksheet->getCellByColumnAndRow(5, $row)->getValue(); 
					$max_quantity = oracle_escape_string($max_quantity);
					$is_deleted = $worksheet->getCellByColumnAndRow(6, $row)->getValue(); 
					$is_deleted = oracle_escape_string($is_deleted);
					$product = $worksheet->getCellByColumnAndRow(7, $row)->getValue(); 
					$product = oracle_escape_string($product);
					$creation_date = $worksheet->getCellByColumnAndRow(8, $row)->getValue(); 
					$creation_date = oracle_escape_string($creation_date);
					$flush = $worksheet->getCellByColumnAndRow(9, $row)->getValue(); 
					$flush = oracle_escape_string($flush);
					$newly_created = $worksheet->getCellByColumnAndRow(10, $row)->getValue(); 
					$newly_created = oracle_escape_string($newly_created);
					$outlet_code = $worksheet->getCellByColumnAndRow(11, $row)->getValue(); 
					$outlet_code = oracle_escape_string($outlet_code);
					
					$code = $outlet_code.'-TA-'.$count;
					
					if($name!=null || $outlet_code!=0 || $outlet_code!=null){ 
						$sql_check = oci_parse($conn, "select id from stations where outlet_code = '$outlet_code' and is_deleted=0");
						$result_check = oci_execute($sql_check);
						$row_check = oci_fetch_row($sql_check);
						$rows_check = oci_fetch_all($sql_check,$res);
						$station_id = $row_check[0];
						
						$sql_check1 = oci_parse($conn, "select id from products where name = '$product' and is_deleted=0");
						$result_check1 = oci_execute($sql_check1);
						$row_check1 = oci_fetch_row($sql_check1);
						$rows_check1 = oci_fetch_all($sql_check1,$res);
						$product_id = $row_check1[0];
						
						if($station_id != null){	
							$sql_check2 = oci_parse($conn, "select id from tanks where name = '$name' and station_id = $station_id and is_deleted=0");
							$result_check2 = oci_execute($sql_check2);
							$row_check2 = oci_fetch_row($sql_check2);
							$rows_check2 = oci_fetch_all($sql_check2,$res);
							
if($row_check2[0] != null){
$sql = oci_parse($conn, "UPDATE tanks set is_deleted=1 where name='$name' and  station_id='$station_id'");
$result = oci_execute($sql);
}
else{
							$sql = oci_parse($conn, "INSERT INTO tanks(id,name,station_id,unit,opening_balance,max_quantity,is_deleted,product_id,creation_date,flush,newly_created,code) VALUES 
							(:id,:name,:station_id,:unit,:opening_balance,:max_quantity,:is_deleted,:product_id,:creation_date,:flush,:newly_created,:code)"); 
							oci_bind_by_name($sql, ':id', $id);								
							oci_bind_by_name($sql, ':name', $name);	
							oci_bind_by_name($sql, ':station_id', $station_id);	
							oci_bind_by_name($sql, ':unit', $unit);	
							oci_bind_by_name($sql, ':opening_balance', $opening_balance);	
							oci_bind_by_name($sql, ':max_quantity', $max_quantity);	
							oci_bind_by_name($sql, ':is_deleted', $is_deleted);	
							oci_bind_by_name($sql, ':product_id', $product_id);	
							oci_bind_by_name($sql, ':creation_date', $creation_date);	
							oci_bind_by_name($sql, ':flush', $flush);	
							oci_bind_by_name($sql, ':newly_created', $newly_created);	
							oci_bind_by_name($sql, ':code', $code);	
							$result = oci_execute($sql);
							
}
							
						}	
					}					
					$count++;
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
