<?php
require_once(dirname(__FILE__) . '/header/header_session.php');

unset($_SESSION['uploaded_files']);
unset($_SESSION['uploaded_files_details']);

$db = "//172.16.28.29:1521/ORA11G";

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

$station_id = $_GET['station_id'];

$sql = oci_parse($conn, "select * from stations where id=$station_id and is_deleted=0");
$res = oci_execute($sql); 
$row = oci_fetch_array($sql);

$station_name = $row['NAME'];
$outlet_code = $row['OUTLET_CODE'];
$cng_code = $row['CNG_CODE'];
$station_type = $row['STATION_TYPE'];
$outlet_category = $row['OUTLET_CATEGORY'];
$location = $row['LOCATION'];
$latitude = $row['LATITUDE'];
$longitude = $row['LONGITUDE'];
$station_status = $row['STATUS'];
$send_to_qa = $row['SEND_TO_QA'];

?>
<!DOCTYPE html>
<html>

<head>
	<title>Station Details - Retail Mobile Inspection Portal</title>
	<?php require_once(dirname(__FILE__) . '/includes/datatables_include.php'); ?>

	<style>
		.table-bordered td,
		.table-bordered th,
		.table {
			border-color: grey !important;
		}
	</style>

</head>

<body class="hold-transition skin-blue sidebar-mini">
	<div class="wrapper">

		<?php require_once(dirname(__FILE__) . '/header/header.php'); ?>

		<!-- Content Wrapper. Contains page content -->
		<div class="content-wrapper">
			<!-- Content Header (Page header) -->
			<section class="content-header">
				<h1>
					<?php echo $station_name;?>
					
					<small>
						<?php
						if($station_status == 'UC') {
							echo "Under Construction";
						}
						elseif(empty($station_status)){
							echo "FIR";
						}
						?>
					</small>
				</h1>
				<ol class="breadcrumb">
					<li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
					<li><a href="stations.php">Stations</a></li>
					<li class="active">Station Details</li>
				</ol>
			</section>
			<!-- Main content -->
			<section class="content">
				<div class="row">
					<div class="col-xs-12">

						<div class="box">
							<!-- /.box-header -->
							<div class="box-body">
								<h3 align="left"><b>Details</b></h3>
								<br>
								<div class="col-md-6">
									<b>Station Name:</b> <?php echo $station_name; ?>
								</div>
								<div class="col-md-6">
									<b>Retail Outlet Code:</b> <?php echo $outlet_code; ?>
								</div>
								<!-- <br><br>
								<div class="col-md-6">
									<b>CNG Code:</b> <?php echo $cng_code; ?>
								</div> -->
								<br><br>
								<div class="col-md-6">
									<b>Station Type:</b> <?php echo $station_type; ?>
								</div>
								<div class="col-md-6">
									<b>Location:</b> <?php echo $location; ?>
								</div>
								<br><br>
								<div class="col-md-6">
									<b>Latitude:</b> <?php echo $latitude; ?>
								</div>
								<div class="col-md-6">
									<b>Longitude :</b> <?php echo $longitude; ?>
								</div>
								<br><br><br>
								
								<?php
								// if stations is UC
								if($station_status == 'UC') { ?>
									<h3 align="left"><b>Gantt Chart</b></h3>

									<?php
									$sql1 = oci_parse($conn, "select ucnvro_inspection_id from (select ucnvro_inspection_id from ucnvro_inspections where station_id=$station_id and is_deleted = 0 and is_blocked = 0 order by ucnvro_inspection_id desc) where ROWNUM=1");
									//echo "select ucnvro_inspection_id from (select ucnvro_inspection_id from ucnvro_inspections where station_id=$station_id and is_deleted = 0 and is_blocked = 0 order by ucnvro_inspection_id desc) where ROWNUM=1";
									$res1 = oci_execute($sql1); 
									$row1 = oci_fetch_row($sql1);
									$last_inspection_id = $row1[0];

									if($last_inspection_id != '') {

										// Initialize the data array
										$data = [];

										$sql = oci_parse($conn, "SELECT 
																	b.subcategory_name, a.pss_start_date, a.pss_finish_date
																FROM 
																	ANSWER_POOL a 
																INNER JOIN 
																	question_pool_subcategory b ON a.question_pool_subcategory_id = b.question_pool_subcategory_id 
																INNER JOIN 
																	ucnvro_inspections c ON a.inspection_id = c.ucnvro_inspection_id 
																WHERE 
																	a.pss_start_date IS NOT NULL AND a.pss_finish_date IS NOT NULL
																	and c.station_id = $station_id
																	and c.ucnvro_inspection_id = $last_inspection_id
															");

										$result = oci_execute($sql);
										while($row = oci_fetch_array($sql)) {

											$gant_data_exists = 1;

											$data[] = [
												"SUBCATEGORY_NAME" => $row['SUBCATEGORY_NAME'],
												"PSS_START_DATE" => $row['PSS_START_DATE'],
												"PSS_FINISH_DATE" => $row['PSS_FINISH_DATE'],
											];
										}


										if($gant_data_exists == 1) {
											$colors = array("#e74c3c", "#3498db", "#f39c12", "#2ecc71", "#9b59b6");

											$i=0;
											foreach ($data as $task) {
												$colorMapping[$task['SUBCATEGORY_NAME']] = $colors[$i];
												$i++;
											}


											// Initialize variables for min and max dates
											$minStartDate = null;
											$maxFinishDate = null;

											// Loop through the data to find min and max dates
											foreach ($data as $task) {
												$startDate = DateTime::createFromFormat('d-M-y', $task['PSS_START_DATE']);
												$finishDate = DateTime::createFromFormat('d-M-y', $task['PSS_FINISH_DATE']);

												// Set min start date
												if ($minStartDate === null || $startDate < $minStartDate) {
													$minStartDate = $startDate;
												}

												// Set max finish date
												if ($maxFinishDate === null || $finishDate > $maxFinishDate) {
													$maxFinishDate = $finishDate;
												}
											}

											// Set project start and end dates dynamically
											$startProjectDate = clone $minStartDate; // Clone to avoid modifying the original
											$startProjectDate->modify('-2 months'); // Two months before the minimum start date

											$endProjectDate = clone $maxFinishDate; // Clone to avoid modifying the original
											$endProjectDate->modify('+2 months'); // Two months after the maximum finish date

											$totalDays = $endProjectDate->diff($startProjectDate)->days;

											?>

											<style>
												.gantt-container {
													overflow-x: auto; /* Enable horizontal scrolling */
													white-space: nowrap; /* Prevent wrapping of month labels */
												}
												.gantt {
													display: inline-block; /* Keep Gantt chart inline for scrolling */
													margin: 20px 0;
													padding: 10px;
													border: 1px solid #ccc;
													border-radius: 5px;
													width: max-content; /* Allow width to grow based on content */
													
												}
												.task {
													position: relative;
													margin: 15px 0;
													padding: 1px;
													border-radius: 5px;
													color: black;
												}
												.task .progress {
													height: 20px;
													margin: 0;
												}
												.task-name {
													position: absolute;
													left: 100%; /* Align to the right edge of the bar */
													margin-left: 10px; /* Space between bar and task name */
													top: 50%; /* Vertically center the text */
													transform: translateY(-50%); /* Adjust for vertical centering */
													white-space: nowrap; /* Prevent text wrapping */
												}
												.days-label {
													position: absolute;
													left: -80px;
													width: 70px;
													text-align: right;
												}
												.year-month {
													display: flex;
													justify-content: flex-start; /* Align month labels to the start */
													position: relative;
													background: #34495e;
													color: white;
													padding: 5px 0;
												}
												.month-label {
													flex: 0 0 auto; /* Allow labels to take up their width */
													padding: 0 10px; /* Add some padding for visual separation */
													text-align: center;
												}
												.progress-bar {
													color: #fff;
													font-weight:bold;
												}


											</style>


											<div class="gantt-container">
												<div class="gantt">
													<div class="year-month">
														<?php
														// Generate month labels for multiple years
														$currentDate = clone $startProjectDate;
														while ($currentDate <= $endProjectDate) {
															echo '<div class="month-label">' . $currentDate->format('M Y') . '</div>';
															$currentDate->modify('first day of next month');
														}
														?>
													</div>

													<?php
													// Generate task bars
													foreach ($data as $task) {
														$startDate = DateTime::createFromFormat('d-M-y', $task['PSS_START_DATE']);
														$finishDate = DateTime::createFromFormat('d-M-y', $task['PSS_FINISH_DATE']);
														$duration = $finishDate->diff($startDate)->days + 1; // Include finish day

														$left = $startDate->diff($startProjectDate)->days / $totalDays * 100; // Calculate left position
														$width = $duration / $totalDays * 100; // Calculate width percentage
														$color = isset($colorMapping[$task['SUBCATEGORY_NAME']]) ? $colorMapping[$task['SUBCATEGORY_NAME']] : '#7f8c8d'; // Default color if not found
														?>
														<div class="task" style="background-color: <?= $color ?>; width: <?= $width ?>%; left: <?= $left ?>%;" 
														title="<?= htmlspecialchars($task['SUBCATEGORY_NAME'] . ': ' . $duration . ' days (from ' . $task['PSS_START_DATE'] . ' to ' . $task['PSS_FINISH_DATE'] . ')') ?>">
															<div class="days-label"><?= $duration ?> days</div>
															<div class="progress">
																<div class="progress-bar" style="width: <?= ($duration / $totalDays) * 100 ?>%; background-color: <?= $color ?>;">
																	<?= round(($duration / $totalDays) * 100) ?>%
																</div>
															</div>
															<div class="task-name"><?= $task['SUBCATEGORY_NAME'] ?></div>
														</div>
														<?php
													}
													?>
												</div>
											</div>
											<?php 
										}
									}
									else{
										echo "No inspection found!";
									}
									echo '<br><br>';

								}
								?>


								<h3 align="left"><b>Station Inspections</b></h3>
								<br>
								<?php
								$user_id = $_SESSION['user_id'];
								$role = $_SESSION['role'];
								$issuperadmin = $_SESSION['issuperadmin'];
								$isadmin = $_SESSION['isadmin'];

								
								if($station_status == 'UC'){
									$inspection_table  = 'ucnvro_inspections';
								}
								elseif(empty($station_status)){
									$inspection_table  = 'fir_inspections';
								}

								if($issuperadmin==1 || $isadmin==1 || $role == 'GM/DGM' || $role == 'Facilities Admin'|| $role =='RC&F Guest'||$role =='Guest'||$role='Sales Officer'){
									$sql = oci_parse($conn, "select * from $inspection_table where is_deleted=0 and is_blocked=0 and inspection_date >= add_months(sysdate, -6) and station_id = ".$station_id."   order by inspection_date desc, inspection_time desc");
									$res = oci_execute($sql);
									//echo "select * from $inspection_table where is_deleted=0 and is_blocked=0 and inspection_date >= add_months(sysdate, -6) and station_id = ".$station_id."   order by inspection_date desc";
								}
								elseif ($role == 'Zonal Manager')
								{
									$sql = oci_parse($conn, "SELECT fi.* FROM $inspection_table fi
									JOIN salesarea_station st ON fi.station_id = st.station_id
									JOIN sales_areas       sa ON st.salesarea_id = sa.id
									JOIN user_division     ud ON sa.division_id = ud.division_id
								WHERE
										ud.user_id = ".$_SESSION['user_id']." 
										and fi.station_id = ".$station_id." 
									AND fi.is_deleted = 0
									AND fi.is_blocked = 0
									AND sa.is_deleted = 0
									AND sa.deactivate_status = 0
									AND ud.is_deleted = 0
									AND st.is_deleted = 0
									AND fi.inspection_date >= add_months(sysdate, - 6)
								ORDER BY
									fi.inspection_date DESC");

									$res = oci_execute($sql);
								}
								elseif( $role == 'Divisional Engineer') {
									//for divisional engineer
									$sql = oci_parse($conn, "select * from $inspection_table where user_id=$user_id and station_id = ".$station_id."  and is_deleted=0 and is_blocked=0 and inspection_date >= add_months(sysdate, -6)  order by inspection_date desc");
									$res = oci_execute($sql);
									//echo "select * from $inspection_table where user_id=$user_id and station_id = ".$station_id."  and is_deleted=0 and is_blocked=0 and inspection_date >= add_months(sysdate, -6)  order by inspection_date desc";
								}

								/*
								$inspections_found = 0;
								if (oci_fetch($sql)) {
									$inspections_found = 1;
								}
								*/
								
								?>

								<div class="table-responsive">
									<table id="example1" class="table table-bordered table-striped tablesorter">
										<thead style="background-color:#2296BF; color:white; width:100%; font-size:16px">
											<tr>
												<th>#</th>
												<th width="20%">Station Name</th>
												<th>Outlet Code</th>
												<th>Inspected By</th>
												<th>Date</th>
												<th>Time</th>
												<th>Overall Status of Civil Works</th>
												<th width="10%">Action</th>
											</tr>
										</thead>
										<tbody>
										<?php
											
										$i=0;
										while($row = oci_fetch_array($sql)){
											$sql1 = oci_parse($conn, "select name,outlet_code from stations where id=$row[STATION_ID] and is_deleted=0");
											$res1 = oci_execute($sql1);
											$row1 = oci_fetch_row($sql1);
											$station = $row1[0];
											$outlet_code = $row1[1];
											
											$inspected_by="";
											$inspection_user = oci_parse($conn, "select user_name from users where id=$row[USER_ID]");
											$resuser = oci_execute($inspection_user);
											$rowuser = oci_fetch_row($inspection_user);
											$inspected_by = $rowuser[0];
											
											$inspection_date = date('Y-m-d', strtotime($row['INSPECTION_DATE']));
											
												
											?>
											<tr>
											<td><?php echo $i+1;?></td>
											<td><?php echo $station; ?></td>
											<td><?php echo $outlet_code; ?></td>
											<td><?php echo $inspected_by; ?></td>
											<td><?php echo $inspection_date; ?></td>
											<td><?php echo $row['INSPECTION_TIME']; ?></td>
											<td><?php echo number_format($row['OVERALL_CIVIL_WORK'],2) . '%';?></td>
											<td>
											<?php
											if($station_status == 'UC'){
												$inspection_id = $row['UCNVRO_INSPECTION_ID'];
											}
											elseif(empty($station_status)){
												$inspection_id = $row['FIR_INSPECTION_ID'];
											}
											?>

											<button class="btn btn-primary" onclick="inspection('<?php echo $inspection_id;?>','<?php echo $station; ?>','<?php echo $outlet_code; ?>','<?php echo $inspected_by; ?>','<?php echo $inspection_date; ?>','<?php echo $row['INSPECTION_TIME']; ?>')">View Inspection</button>
											</td>
											</tr>
											<?php 
											$i++;
										}


										
										?>											
										</tbody>
									</table>
								</div>								
								<br><br>


								<h3 align="left"><b>Station Files</b></h3>
								<br>
								<?php
								if($send_to_qa == 0) { ?>
									<button class="btn btn-success topBtn" onclick="upload_files_modal()"><span class="glyphicon glyphicon-plus"></span> Upload New Files</button>
								<?php } ?>
								<br><br>


								<div class="table-responsive">
									<table id="example2" class="table table-bordered table-striped tablesorter">
										<thead style="background-color:#2296BF; color:white; width:100%; font-size:16px">
											<tr>
												<th>#</th>
												<th>File Category</th>
												<th>File Name</th>
												<th>File Type</th>
												<th>File Size</th>
												<th>Upload By</th>
												<th>Upload Date</th>
												<th>Action</th>
											</tr>
										</thead>
										<tbody>
											<?php
											// echo "<pre>";
											// print_r($station_files);die;
											$i=0;
											$sql = oci_parse($conn, "select a.*, b.category_name, c.user_name 
																	from station_files a
																		inner join station_file_categories b on a.category_id = b.category_id 
																		inner join users c on a.created_by = c.id
																	where 
																	a.station_id=$station_id 
																	and a.is_deleted = 0
																	
																	order by a.creation_date desc
																");
											$result = oci_execute($sql);
											while($row = oci_fetch_array($sql)) { 
												?>
												<tr>
													<td><?php echo $i+1;?></td>													
													<td><?php echo $row['CATEGORY_NAME'];?></td>													
													<td>
														<a href="station_files/<?php echo $row['FILE_NAME'];?>" target="_blank"><?php echo $row['FILE_TITLE'];?></a>
													</td>
													<td><?php echo $row['FILE_TYPE']; ?></td>
													<td align="right"><?php echo $row['FILE_SIZE']; ?></td>
													<td><?php echo $row['USER_NAME']; ?></td>
													<td><?php echo $row['CREATION_DATE']; ?></td>
													<td>
														<?php
														if($send_to_qa == 0) { ?>
															<button class="btn btn-sm btn-danger" onclick="remove('<?php echo $row['FILE_NAME'];?>')"><span class="glyphicon glyphicon-remove"></span></button>
														<?php } ?>
													</td>
												</tr>
												<?php
												$i++;
											}
											//exit;
											?>
										</tbody>
									</table>
								</div>

							</div>
							<!-- /.box-body -->
						</div>
						<!-- /.box -->
					</div>
					<!-- /.col -->
				</div>
				<!-- /.row -->
			</section>
			<!-- /.content -->
		</div>
		<!-- /.content-wrapper -->
		<?php require_once(dirname(__FILE__) . '/sidebar/sidebar.php'); ?>

	
		<?php
		///////////////////////////////////////
		// Station Files Add Modal ////////////
		///////////////////////////////////////
		?>
		<div id="fileUploadModal" class="modal fade"  tabindex="-1" role="dialog" aria-labelledby="fileUploadModalLabel">
			<div class="modal-dialog">

				<!-- Modal content-->
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal">
							<span aria-hidden="true">&times;</span>
						</button>
						<center>
							<h3 class="modal-title">Upload New Files</h3>
						</center>
					</div>
					<div class="modal-body">
						
						<div class="form-group">
							<label>File Category</label>
							<select class="form-control" name="category_id" id="category_id" style="width:50%">
								<option value="0">Select</option>
								<?php
								$query = oci_parse($conn, "select * from station_file_categories where is_deleted = 0 order by index_id asc");
								$result = oci_execute($query);
								while ($row = oci_fetch_array($query)) { ?>
									<option value="<?php echo $row['CATEGORY_ID']; ?>"><?php echo $row['CATEGORY_NAME']; ?></option>
								<?php } ?>
							</select>
						</div>
						<div class="form-group">
							<div class="browse-btn">
								<label for="fileInput">Browse File(s)</label>
								<input type="file" id="fileInput" name="file[]" multiple>
							</div>
						</div>
						<div id="fileList"></div>                
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
						<button type="button" class="btn btn-primary" id="uploadBtn">Attach</button>
						<button type="button" class="btn btn-success" id="submitBtn" style="display: none;" onclick="add_station_files()">Save</button>
					</div>
				</div>

			</div>
		</div>



		<?php require_once(dirname(__FILE__) . '/footer/footer.php'); ?>

	</div>
	<!-- ./wrapper -->

	<!-- jQuery 3 -->
	<script src="../bower_components/jquery/dist/jquery.min.js"></script>
	<!-- Bootstrap 3.3.7 -->
	<script src="../bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
	<!-- DataTables -->
	<script src="../bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
	<script src="../bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
	<!-- SlimScroll -->
	<script src="../bower_components/jquery-slimscroll/jquery.slimscroll.min.js"></script>
	<!-- FastClick -->
	<script src="../bower_components/fastclick/lib/fastclick.js"></script>
	<!-- AdminLTE App -->
	<script src="../dist/js/adminlte.min.js"></script>
	<!-- AdminLTE for demo purposes -->
	<script src="../dist/js/demo.js"></script>
	<!-- page script -->

	<script>
		$(function() {
			$('#example1').DataTable()
			$('#example2').DataTable({
				/*
				'paging': true,
				'lengthChange': false,
				'searching': false,
				'ordering': false,
				'info': true,
				'autoWidth': false
				*/
			})
		})


		function inspection(id,station,outlet_code,inspected_by,date,time){
			<?php
			if($station_status == 'UC') { ?>
				window.open('ucnvro_inspection.php?inspection_id='+id+'&station='+station+'&outlet_code='+outlet_code+'&inspected_by='+inspected_by+'&date='+date+'&time='+time, '_blank');
				<?php
			}
			if(empty($station_status)) { ?>
				window.open('fir_inspection.php?inspection_id='+id+'&station='+station+'&outlet_code='+outlet_code+'&inspected_by='+inspected_by+'&date='+date+'&time='+time, '_blank');
				<?php
			}
			?>
		}


		function upload_files_modal() {
			$("#fileUploadModal").modal();
		}

		function add_station_files() {
			$('#submitBtn').attr('disabled', true);

			var category_id = document.getElementById("category_id").value;
			
			//alert(name+","+division);
			$.post("../db/add_station_files.php", {
				station_id: <?php echo $station_id;?>,
				category_id: category_id,
				action: 'submit'
			}, function(x) {
				//alert(x);
				if (x == 'Success') {
					alert("Files added successfully");
					location.reload();
				} else {
					alert("There is an issue in saving files.");
				}
			});
		}


		function remove(id){

			if (confirm('Are you sure you want to delete this item?')) {
				$.post("../db/delete_station_file.php",{id:id}, function(x){
					if(x=='Success'){
						location.reload();
					}
				});	
        	}
		}

		/*
		//workflow filesize limit
		$('#file').bind('change', function() {
			if (this.files[0].size > 2000000) {
				alert('Upto 2 MB Filesize is allowed');
				$(this).val(null);
			}
		});
		*/

		///////////////////////////////////////
		// Station Files Add Modal ////////////
		///////////////////////////////////////
		$(document).ready(function() {
			const station_id = <?php echo $station_id;?>;
			const fileInput = $('#fileInput');
			const fileList = $('#fileList');
			const uploadBtn = $('#uploadBtn');
			const submitBtn = $('#submitBtn');
			let modifiedFileNames = []; // Store modified names here

			$('#fileUploadModal').on('hidden.bs.modal', function () {
				fileInput.val('');
				fileList.empty();
				submitBtn.hide();
				modifiedFileNames = []; // Clear the names on modal close
			});

			fileInput.on('change', function() {

				$('#uploadBtn').show();
				$('#submitBtn').hide();
				
				fileList.empty();
				modifiedFileNames = []; // Clear previous names

				const files = this.files;
				Array.from(files).forEach((file, index) => {

					// Get the file name without the extension
					const fileNameWithoutExtension = file.name.substring(0, file.name.lastIndexOf('.'));
					// Get the file extension
					const extension = file.name.split('.').pop(); // Get the last part after the last dot
					const timestamp = Date.now(); // Get the current timestamp
					const timestampedFileName = `${fileNameWithoutExtension}^^${station_id}-${timestamp}.${extension}`; // Create modified file name

					modifiedFileNames.push(timestampedFileName); // Store the modified name
					
					const fileItem = $(`
						<div class="file-item">
							<span class="file-name">${file.name}</span>
							<span class="delete-icon" data-index="${index}" data-filename="${timestampedFileName}">&times;</span>
							<div class="progress-container" id="progress-${index}" style="display: none;">
								<div class="progress-bar" style="width: 0%;"></div>
								<div class="error-message"></div>
							</div>
						</div>
					`);
					fileList.append(fileItem);
				});
			});

			fileList.on('click', '.delete-icon', function() {
				const index = $(this).data('index');
				const fileName = $(this).data('filename');

				// Remove the file item from the UI
				$(this).closest('.file-item').remove();

				// Send the delete request
				$.ajax({
					url: 'station_file_delete.php',
					type: 'POST',
					data: { fileName: fileName }, // Use the correct timestamped filename
					success: function(response) {
						console.log('File deleted successfully:', response);
					},
					error: function(xhr, status, error) {
						console.error('Error deleting file:', error);
					}
				});

				// Remove from modifiedFileNames array
				modifiedFileNames.splice(index, 1);

				// Update the file input to reflect the current files
				const newFilesArray = Array.from(fileInput[0].files).filter((_, i) => i !== index);
				
				const dataTransfer = new DataTransfer();
				newFilesArray.forEach(file => dataTransfer.items.add(file));

				// Reset the file input to the new files
				fileInput[0].files = dataTransfer.files;
			});

			uploadBtn.on('click', function() {

				uploadBtn.hide();
				submitBtn.show();

				if (modifiedFileNames.length === 0) {
					alert("Please select files to upload.");
					return;
				}

				Array.from(fileInput[0].files).forEach((file, index) => {
					// Client-side file size check
					if (file.size > 5 * 1024 * 1024) { // 5 MB
						alert('File "' + file.name + '" exceeds the maximum allowed size of 40 MB.');
						return; // Skip the upload for this file
					}

					const timestampedFileName = modifiedFileNames[index]; // Use the stored timestamped name
					const progressBar = $(`#progress-${index} .progress-bar`);
					const errorMessage = $(`#progress-${index} .error-message`);
					errorMessage.hide(); // Hide any previous error messages

					// Show the progress bar container
					$(`#progress-${index}`).show();

					const xhr = new XMLHttpRequest();
					xhr.open('POST', 'station_file_upload.php', true);
					xhr.upload.onprogress = function(e) {
						if (e.lengthComputable) {
							const percentComplete = (e.loaded / e.total) * 100;
							progressBar.css('width', percentComplete + '%');
						}
					};
					xhr.onload = function() {
						const response = JSON.parse(xhr.responseText);
						if (response.status === 'success') {
							progressBar.css('background-color', 'green');
							errorMessage.text('').hide(); // Clear any previous error messages
						} else {
							progressBar.css('background-color', 'red');
							errorMessage.text(response.message).show(); // Show error message
						}
					};

					const formData = new FormData();
					formData.append('file', file, timestampedFileName); // Append the file with the new name
					xhr.send(formData);
				});

				submitBtn.show();
			});
		});
		///////////////////////////////////////
		// Station Files Add Modal ////////////
		///////////////////////////////////////

	</script>
</body>

</html>


<!-- Station Modal related CSS -->
<style>
    .progress {
        margin-bottom: 0px;
    }
    .delete-icon {
        cursor: pointer;
        color: red;
        font-weight: bold;
        float: right;
        margin-top: -10px;
    }
    .file-item {
        margin-bottom: 10px;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 4px;
        position: relative;
    }
    .file-name {
        display: inline-block;
        margin-right: 10px;
    }
    .browse-btn {
        display: flex;
        align-items: center;
    }
    .browse-btn input[type="file"] {
        display: none;
    }
    .browse-btn label {
        background-color: #007bff;
        color: white;
        padding: 8px 12px;
        border-radius: 4px;
        cursor: pointer;
    }
    .browse-btn label:hover {
        background-color: #0056b3;
    }

    .progress-container {
        position: relative;
        width: 100%;
        margin-bottom: 10px;
    }
    .progress-bar {
        background-color: #4caf50;
        height: 20px;
        width: 0%;
        transition: width 0.4s;
    }
    .error-message {
        position: absolute;
        top: 25px; /* Adjust to provide space above the progress bar */
        left: 0;
        right: 0;
        color: red;
        font-weight: bold;
        display: none; /* Initially hidden */
    }
</style>
