<?php

?>
<!DOCTYPE html>
<html>
<head>
	<title>Retail Mobile Inspection Portal</title>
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
					$name = $worksheet->getCellByColumnAndRow(1, $row)->getValue(); 
					$name = oracle_escape_string($name);
					$tank_id = $worksheet->getCellByColumnAndRow(2, $row)->getValue(); 
					$tank_id = oracle_escape_string($tank_id);
					$unit = $worksheet->getCellByColumnAndRow(3, $row)->getValue(); 
					$unit = oracle_escape_string($unit);
					$opening_balance = $worksheet->getCellByColumnAndRow(4, $row)->getValue(); 
					$opening_balance = oracle_escape_string($opening_balance);
					$max_quantity = $worksheet->getCellByColumnAndRow(5, $row)->getValue(); 
					$max_quantity = oracle_escape_string($max_quantity);
					
					$product = $worksheet->getCellByColumnAndRow(6, $row)->getValue(); 
					$product = oracle_escape_string($product);
					$creation_date = $worksheet->getCellByColumnAndRow(7, $row)->getValue(); 
					$creation_date = oracle_escape_string($creation_date);
					$defected = $worksheet->getCellByColumnAndRow(8, $row)->getValue(); 
					$defected = oracle_escape_string($defected);
					$reset = $worksheet->getCellByColumnAndRow(9, $row)->getValue(); 
					$reset = oracle_escape_string($reset);
					$special_reading = $worksheet->getCellByColumnAndRow(10, $row)->getValue(); 
					$special_reading = oracle_escape_string($special_reading);
					$special_remarks = $worksheet->getCellByColumnAndRow(11, $row)->getValue(); 
					$special_remarks = oracle_escape_string($special_remarks);
					$outlet_code = $worksheet->getCellByColumnAndRow(12, $row)->getValue(); 
					$outlet_code = oracle_escape_string($outlet_code);				
					$tank_name = $worksheet->getCellByColumnAndRow(13, $row)->getValue(); 
					$tank_name = oracle_escape_string($tank_name);		
					//$code = $outlet_code.'-'.$tank_name;
					
					if($name!=null){ 
					
					if($tank_id!=0 || $tank_id!=null){
						$sql_check1 = oci_parse($conn, "select id from products where name = '$product' and is_deleted=0");
						$result_check1 = oci_execute($sql_check1);
						$row_check1 = oci_fetch_row($sql_check1);
						$rows_check1 = oci_fetch_all($sql_check1,$res);
						$product_id = $row_check1[0];
							
						$sql_check2 = oci_parse($conn, "select id from nozzles where name = '$name' and tank_id = $tank_id and is_deleted=0");
						$result_check2 = oci_execute($sql_check2);
						$row_check2 = oci_fetch_row($sql_check2);
						$rows_check2 = oci_fetch_all($sql_check2,$res);
							
if($row_check2[0] != null){
$sql = oci_parse($conn, "UPDATE nozzles set is_deleted=1 where name='$name' and  tank_id='$tank_id'");
$result = oci_execute($sql);
}
else{
							$sql = oci_parse($conn, "INSERT INTO nozzles(id,name,tank_id,unit,opening_balance,max_quantity,is_deleted,product_id,creation_date,newly_created,defected,reset,special_reading,special_remarks) VALUES 
							(NOZZLE_ID.nextval,:name,:tank_id,:unit,:opening_balance,:max_quantity,0,:product_id,:creation_date,0,:defected,:reset,:special_reading,:special_remarks)"); 
				oci_bind_by_name($sql, ':name', $name);	
				oci_bind_by_name($sql, ':tank_id', $tank_id);	
				oci_bind_by_name($sql, ':unit', $unit);	
				oci_bind_by_name($sql, ':opening_balance', $opening_balance);	
				oci_bind_by_name($sql, ':max_quantity', $max_quantity);	
				
				oci_bind_by_name($sql, ':product_id', $product_id);	
				oci_bind_by_name($sql, ':creation_date', $creation_date);	
				oci_bind_by_name($sql, ':defected', $defected);	
				oci_bind_by_name($sql, ':reset', $reset);	
				oci_bind_by_name($sql, ':special_reading', $special_reading);
				oci_bind_by_name($sql, ':special_remarks', $special_remarks);
				oci_bind_by_name($sql, ':code', $code);
							
				$result = oci_execute($sql);
}
							
//}
							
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
