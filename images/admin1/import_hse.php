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
				/*
				for ($row=1; $row<=$highestRow; $row++)  
				{  				
				$html.="<tr>"; 
					 
				$q1 = $worksheet->getCellByColumnAndRow(1, $row)->getValue(); 
				$q1 = oracle_escape_string($q1);
				$q2 = $worksheet->getCellByColumnAndRow(2, $row)->getValue(); 
				$q2 = oracle_escape_string($q2);
				$q3 = $worksheet->getCellByColumnAndRow(3, $row)->getValue(); 
				$q3 = oracle_escape_string($q3);
				$q4 = $worksheet->getCellByColumnAndRow(4, $row)->getValue(); 
				$q4 = oracle_escape_string($q4);
				$q5 = $worksheet->getCellByColumnAndRow(5, $row)->getValue(); 
				$q5 = oracle_escape_string($q5);
				$q6 = $worksheet->getCellByColumnAndRow(6, $row)->getValue(); 
				$q6 = oracle_escape_string($q6);
				$q7 = $worksheet->getCellByColumnAndRow(7, $row)->getValue(); 
				$q7 = oracle_escape_string($q7);
				$q8 = $worksheet->getCellByColumnAndRow(8, $row)->getValue(); 
				$q8 = oracle_escape_string($q8);
				$q9 = $worksheet->getCellByColumnAndRow(9, $row)->getValue(); 
				$q9 = oracle_escape_string($q9);
				$q10 = $worksheet->getCellByColumnAndRow(10, $row)->getValue(); 
				$q10 = oracle_escape_string($q10);
				$q11 = $worksheet->getCellByColumnAndRow(11, $row)->getValue(); 
				$q11 = oracle_escape_string($q11);
				$q12 = $worksheet->getCellByColumnAndRow(12, $row)->getValue(); 
				$q12 = oracle_escape_string($q12);
				$q13 = $worksheet->getCellByColumnAndRow(13, $row)->getValue(); 
				$q13 = oracle_escape_string($q13);
				$comment = $worksheet->getCellByColumnAndRow(14, $row)->getValue(); 
				$comment = oracle_escape_string($comment);
				$inspection_id = $worksheet->getCellByColumnAndRow(15, $row)->getValue(); 
				$inspection_id = oracle_escape_string($inspection_id);
				$survey_result = $worksheet->getCellByColumnAndRow(16, $row)->getValue(); 
				$survey_result = oracle_escape_string($survey_result);
				$created_by = $worksheet->getCellByColumnAndRow(17, $row)->getValue(); 
				$created_by = oracle_escape_string($created_by);
				
					
				$sql = oci_parse($conn, "INSERT INTO hsedata(hsedata_id,hse1,hse2,hse3,hse4,hse5,hse6,hse7,hse8,hse9,hse10,hse11,hse12,hse13,comment,inspection_id,survey_result,creation_date,created_by) VALUES 
							(HSEDATA_ID.nextval,:q1,:q2,:q3,:q4,:q5,:q6,:q7,:q8,:q9,:q10,:q11,:q12,:q13,:comment,:inspection_id,:survey_result,CURRENT_DATE,:created_by)"); 
	
oci_bind_by_name($sql, ':q1', $q1);	
oci_bind_by_name($sql, ':q2', $q2);	
oci_bind_by_name($sql, ':q3', $q3);	
oci_bind_by_name($sql, ':q4', $q4);	
oci_bind_by_name($sql, ':q5', $q5);	
oci_bind_by_name($sql, ':q6', $q6);	
oci_bind_by_name($sql, ':q7', $q7);	
oci_bind_by_name($sql, ':q8', $q8);
oci_bind_by_name($sql, ':q9', $q9);	
oci_bind_by_name($sql, ':q10', $q10);	
oci_bind_by_name($sql, ':q11', $q11);	
oci_bind_by_name($sql, ':q12', $q12);
oci_bind_by_name($sql, ':q13', $q13);
oci_bind_by_name($sql, ':comment', $comment);	
oci_bind_by_name($sql, ':inspection_id', $inspection_id);	
oci_bind_by_name($sql, ':survey_result', $survey_result);	
oci_bind_by_name($sql, ':created_by', $created_by);
							
$result = oci_execute($sql);
							
					
				}  */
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
