<?php
require_once(dirname(__FILE__) . '/header/header_session.php');
require_once '../vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;
//$_SESSION['main_user']='main_user';
?>
<!DOCTYPE html>
<html>

<head>
	<title>RC&F Mobile Inspection Portal</title>
	<?php require_once(dirname(__FILE__) . '/includes/includes.php'); ?>
</head>

<body class="hold-transition skin-blue sidebar-mini">
	<div class="wrapper">

		<?php require_once(dirname(__FILE__) . '/header/header.php'); ?>
		<!-- Content Wrapper. Contains page content -->
		<div class="content-wrapper">
			<!-- Content Header (Page header) -->
			<section class="content-header">
				<h1>
					Import General Questions
					<small></small>
				</h1>
				<ol class="breadcrumb">
					<li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
					<li><a href="general_questions.php">General Questions</a></li>
					<li class="active">Import General Questions</li>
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
									<input style="margin-left:140px;" type="file" name="file_img" id="input_file" />
									<br><br>
									<button type="submit" class="btn btn-success" name="btn_upload" id="upload_btn" disabled>Import General Questions</button>
								</form>
								<br><br><br>
								<button class="btn btn-primary" id="sampleFile" onclick="sampleFile()">Download Sample Import File</button>
								<br><br>
								<?php
								if (isset($_POST['btn_upload'])) {

									$db = "//172.16.28.29:1521/ORA11G";

									if ($conn = oci_connect('Inspection', 'DBadmin54321', $db)) {
										session_start();
										$userid = $_SESSION['user_id'];

										$sql_id = oci_parse($conn, "select max(id) from logs");
										$res_id = oci_execute($sql_id);
										$row_id = oci_fetch_row($sql_id);
										$id = $row_id[0] + 1;

										$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'Import General Questions',:user_id,CURRENT_TIMESTAMP,0,'General Questions')");
										oci_bind_by_name($sql_logs, ':id', $id);
										oci_bind_by_name($sql_logs, ':user_id', $userid);
										$res_logs = oci_execute($sql_logs);
									} else {
										$err = oci_error();
										echo "Connection failed" . $err['text'];
									}

									$res = "";

									$filetmp = $_FILES["file_img"]["tmp_name"];
									$filename = $_FILES["file_img"]["name"];
									$filetype = $_FILES["file_img"]["type"];
									$filepath = "../uploads/" . $filename;
									move_uploaded_file($filetmp, $filepath);
									////////////////////////////////////////////////////////////////


									$html = "<table border='1'>";

									if ($filename == '') {
										echo "<script>
						  alert('Please choose a file first!');
						  </script>";
									} else if (strpos($filename, 'csv') || strpos($filename, 'xls') !== false) {

										$spreadsheet = IOFactory::load($filepath);
										foreach ($spreadsheet->getWorksheetIterator() as $worksheet) {
											$highestRow = $worksheet->getHighestRow();

											// echo "Highest row = " . $highestRow . "<br>";

											for ($row = 2; $row <= $highestRow; $row++) {
												$html .= "<tr>";
												$subcategory = $worksheet->getCell('A'.$row)->getValue();
												$subcategory = oracle_escape_string($subcategory);

												$question_name = $worksheet->getCell('B'.$row)->getValue();
												$question_name = oracle_escape_string($question_name);

												$question_type = $worksheet->getCell('C'.$row)->getValue();
												$question_type = oracle_escape_string($question_type);
												
                                                if (strpos(strtolower($question_type), 'multi') !== false) {
                                                	$question_type = 'multiple_choice';
                                                }
                                                 elseif (strpos(strtolower($question_type), 'text') !== false) {
                                                	$question_type = 'text';
                                                }
                                                 elseif (strpos(strtolower($question_type), 'numer') !== false) {
                                                	$question_type = 'numeric';
                                                }
                                                 elseif (strpos(strtolower($question_type), 'calen') !== false) {
                                                	$question_type = 'calendar';
                                                }
                                                else{
                                                	$question_type = 'text';
                                                }

												$risk = $worksheet->getCell('D'.$row)->getValue();
												$risk = oracle_escape_string($risk);


												if ($subcategory == '' && $question_name == '' && $question_type == '' && $risk == '') {
												} else {
													$sql2 = oci_parse($conn, "select * from question_pool_subcategory where subcategory_name='$subcategory' and is_deleted=0");
													$res2 = oci_execute($sql2);
													$row2 = oci_fetch_row($sql2);
													$subcategory_id = $row2[0];

													// echo " (" . $row . ") [ " . $subcategory . "(" . $subcategory_id . ") / " . $question_name . " / " . $question_type . " / " . $risk . " ] <br> ";


													if ($subcategory_id == '' || $subcategory_id == null) {
													} else {
														$sql1 = oci_parse($conn, "select * from general_questions where question_pool_subcategory_id=$subcategory_id and 
														question_name='$question_name' and question_type='$question_type' and risk='$risk' and is_disabled=0");
														$res1 = oci_execute($sql1);
														$row1 = oci_fetch_row($sql1);

														// echo "Question Check : " . $row1[0] . "<br>";

														if ($row1[0] == '' || $row1[0] == null) {
															$sql = oci_parse($conn, "INSERT INTO general_questions(question_pool_subcategory_id,question_name,question_type,risk,creation_date,created_by) VALUES 
															(:subcategory_id,:question_name,:question_type,:risk,CURRENT_DATE,:created_by)");
															oci_bind_by_name($sql, ':subcategory_id', $subcategory_id);
															oci_bind_by_name($sql, ':question_name', $question_name);
															oci_bind_by_name($sql, ':question_type', $question_type);
															oci_bind_by_name($sql, ':risk', $risk);
															oci_bind_by_name($sql, ':created_by', $userid);
															$res = oci_execute($sql);
														} else {
															// $res = 'success';
															if($row1[0] !== '' || $row1[0] !== null){

																$res0 = 'Records already Exist !';
															}
														}
													}
												}
											}
										}
									} else {  
										echo "<script>
						alert('Invalid file type. Please select an excel file!');
						</script>";
									}
									if($res){
				
										echo "<script>
											  alert('Records Imported');
											  </script>";
									}
									else if($res0)
									{
										echo "<script>
										alert('Records already Exist !');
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
		<?php require_once(dirname(__FILE__) . '/sidebar/sidebar.php'); ?>
		<?php require_once(dirname(__FILE__) . '/footer/footer.php'); ?>

		<!-- Add the sidebar's background. This div must be placed
       immediately after the control sidebar -->
		<div class="control-sidebar-bg"></div>
	</div>
	<!-- ./wrapper -->

	<!-- jQuery 3 -->
	<?php require_once(dirname(__FILE__) . '/scripts/scripts.php'); ?>

	<script>
		$("#input_file").click(function() {
			document.getElementById('upload_btn').disabled = false;
		});

		function save() {
			if (document.getElementById('img_file').hidden) {
				alert("No File");
			} else {
				window.location.href = "../db/add_image.php";
			}
		}

		function sampleFile() {
			window.location.href = "export_sample_question.php";
		}
	</script>

</body>

</html>