<?php
//error_reporting(E_ALL);
//ini_set('display_errors', '1');

require_once(dirname(__FILE__) . '/header/header_session.php');

$db = "//172.16.28.29:1521/ORA11G";

if ($conn = oci_connect('Inspection', 'DBadmin54321', $db)) {
	$user_id = $_SESSION['user_id'];
	$role = $_SESSION['role'];
	$email = $_SESSION['email'];

	$sql_id = oci_parse($conn, "select max(id) from logs");
	$res_id = oci_execute($sql_id);
	$row_id = oci_fetch_row($sql_id);
	$id = $row_id[0] + 1;

	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'View UCNVRO Inspection Report',:user_id,CURRENT_TIMESTAMP,0,'UCNVRO Inspections')");
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs);
} else {
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

$inspection_id = $_GET['inspection_id'];
$station = $_GET['station'];
$outlet_code = $_GET['outlet_code'];
$inspected_by = $_GET['inspected_by'];
$date = $_GET['date'];
$time = $_GET['time'];

$date_ = $_GET['date'];
$time_ = $_GET['time'];

$_SESSION['ucnvro_inspection_id'] = $inspection_id;
$_SESSION['ucnvro_station'] = $station;
$_SESSION['ucnvro_outlet_code'] = $outlet_code;
$_SESSION['ucnvro_inspected_by'] = $inspected_by;
$_SESSION['ucnvro_date'] = $date;
$_SESSION['ucnvro_time'] = $time;

$main_date = date('d-m-Y', strtotime($date));

$query = oci_parse($conn, "select INSPECTION_TYPE_ID from INSPECTION_TYPE where INSPECTION_TYPE_NAME = 'Under Construction'");
$result = oci_execute($query);
$row = oci_fetch_row($query);
$inspection_type_id = $row[0];

$sql1 = oci_parse($conn, "select * from ucnvro_inspections where ucnvro_inspection_id=$inspection_id");
$res1 = oci_execute($sql1);
$row1 = oci_fetch_array($sql1);
// $startDate = $row1['CW_START_DATE'];

// $startDate = $row1['CW_START_DATE']+180;
// echo $startDate;
$startDate = new DateTime($row1['CW_START_DATE']);
$startDate->modify('+180 days');


$query = oci_parse($conn, "select image_name from inspection_images where inspection_id = $inspection_id and inspection_type=$inspection_type_id");
$result = oci_execute($query);

$query0 = oci_parse($conn, "select file_name from inspection_files where inspection_id = $inspection_id and inspection_type=$inspection_type_id");
$result0 = oci_execute($query0);

//$sql_answer_pool = oci_parse($conn, "select * from answer_pool a, question_pool_subcategory q where a.inspection_id=$inspection_id and a.inspection_type_id=$inspection_type_id and q.question_pool_subcategory_id = a.question_pool_subcategory_id order by q.subcategory_name asc");
//$sql_answer_pool = oci_parse($conn, "select * from answer_pool a, question_pool_subcategory q where a.inspection_id=$inspection_id and a.inspection_type_id=$inspection_type_id and q.question_pool_subcategory_id = a.question_pool_subcategory_id order by q.question_pool_category_id asc");
$sql_answer_pool = oci_parse($conn, "select * from answer_pool a, question_pool_subcategory q, question_pool_category c where a.inspection_id=$inspection_id and a.inspection_type_id=$inspection_type_id and q.question_pool_subcategory_id = a.question_pool_subcategory_id and q.question_pool_category_id = c.question_pool_category_id order by c.order_id asc, q.order_id asc ");
//echo "select * from answer_pool a, question_pool_subcategory q, question_pool_category c where a.inspection_id=$inspection_id and a.inspection_type_id=$inspection_type_id and q.question_pool_subcategory_id = a.question_pool_subcategory_id and q.question_pool_category_id = c.question_pool_category_id order by c.order_id asc, q.order_id asc ";
$res_answer_pool = oci_execute($sql_answer_pool);

$sql_open = oci_parse($conn, "select role from close_inspection_details where inspection_id=$inspection_id and role='QA Admin' and inspection_type_id=$inspection_type_id");
$res_open = oci_execute($sql_open);
$row_open = oci_fetch_row($sql_open);

$station_details = oci_parse($conn, "select location,outlet_category,station_type from stations where outlet_code='$outlet_code' and is_deleted=0");
$res_station_details = oci_execute($station_details);
$row_station_details = oci_fetch_row($station_details);

$division = oci_parse($conn, "select d.name from salesarea_station ss, stations s, sales_areas sa, divisions d 
where s.id=ss.station_id and ss.salesarea_id=sa.id and sa.division_id=d.id and s.outlet_code='$outlet_code'");
$res_division = oci_execute($division);
$row_division = oci_fetch_row($division);

$count = 0;

//workflow history 
$history = oci_parse($conn, "select ucnvro_workflow_history.*,users.FULL_NAME from ucnvro_workflow_history join users on ucnvro_workflow_history.user_id=users.id where inspection_id=" . $inspection_id . " order by ucnvro_workflow_history.ID desc");
oci_execute($history);
oci_fetch_all($history, $workflow_history, 0, -1, OCI_FETCHSTATEMENT_BY_ROW);
?>
<!DOCTYPE html>
<html>

<head>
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
					<center>
						UCNVRO Inspection Report</center>
					<small></small>
				</h1>
				<ol class="breadcrumb">
					<li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
					<li><a href="ucnvro_inspections.php">UCNVRO Inspections</a></li>
					<li class="active">Inspection</li>
				</ol>
			</section>
			<div style="padding-left:12px;padding-top:10px">
				<button class="btn btn-primary" onclick="pdf('<?php echo $inspection_id; ?>','<?php echo $station; ?>','<?php echo $outlet_code; ?>','<?php echo $inspected_by; ?>','<?php echo $date; ?>','<?php echo $time; ?>')">Export to PDF</button>
				<button class="btn btn-success" onclick="excel('<?php echo $inspection_id; ?>')">Export to Excel</button>
				<button class="btn btn-info" onclick="send_mail_modal()">Send Mail</button>
			</div>
			<div id="send_mail" class="modal fade" role="dialog">
				<div class="modal-dialog">

					<!-- Modal content-->
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal">&times;</button>
							<center>
								<h3 class="modal-title">Send Mail</h3>
							</center>
						</div>
						<div class="modal-body">
							<center>
								<div class="form-group">
									<label>Email</label>
									<input type="text" class="form-control" id="email" style="width:50%"></input>
									<input type="hidden" id="insp_id" value="<?= $inspection_id ?>">
								</div>
							</center>
						</div>
						<div class="modal-footer">
							<button class="btn btn-success" onclick="send_mail('<?php echo $main_date; ?>', '<?php echo $outlet_code; ?>')" data-dismiss="modal">Send</button>
						</div>
					</div>

				</div>
			</div>
			<!-- Main content -->
			<section class="content">
				<div class="row">
					<div class="col-xs-12">

						<div class="box">
							<!--
			<div class="box-header">
			  <center>
              <h3 class="box-title">Data Table</h3>
			  </center>
            </div>-->
							<!-- /.box-header -->
							<div class="box-body">
								<br>
								<div class="col-md-6">
									<b>Name of NVRO:</b> <?php echo $station; ?>
								</div>
								<div class="col-md-6">
									<b>Category:</b> <?php echo $row_station_details[1]; ?>
								</div>
								<br><br>
								<div class="col-md-6">
									<b>Location:</b> <?php echo $row_station_details[0]; ?>
								</div>
								<div class="col-md-6">
									<b>Division:</b> <?php echo $row_division[0]; ?>
								</div>
								<br><br>
								<div class="col-md-6">
									<b>Visit Date:</b> <?php echo $main_date; ?>
								</div>
								<div class="col-md-6">
									<b>Visit Time:</b> <?php echo $time; ?>
								</div>
								<br><br>
								<div class="col-md-6">
									<b>Type:</b> <?php echo $row1['STATION_TYPE']; ?>
								</div>
								<!-- <div class="col-md-6">
									<b>AR :</b> <?php echo $row1['AR_NUMBER']; ?>
								</div>
								<br><br>
								<div class="col-md-6">
									<b>AR Status:</b> <?php echo $row1['AR_STATUS']; ?>
								</div> -->
								<div class="col-md-6">
									<b>C/W Start Date:</b> <?php echo $row1['CW_START_DATE']; ?>
								</div>
								<br><br>
								<div class="col-md-6">
									<b>C/W Expected Comp Date:</b> <?php echo $row1['CW_EXPECTED_COMP_DATE']; ?>
								</div>
								<div class="col-md-6">
									<b>Provisional Completion Date:</b> <?php echo $row1['CW_DEADLINE']; ?>
								</div>
								<br><br>
								<div class="col-md-6">
									<b>Status of Civil Work:</b> <?php echo number_format($row1['OVERALL_CIVIL_WORK'],2) . '%'; ?>
								</div>
								<div class="col-md-6">
									<b>Final Completion Date:</b> <?php echo $row1['OVERALL_COMP_DATE']; ?>
								</div>
								<br><br>
								<div class="col-md-6">
									<b>Status of Site:</b> <?php echo $row1['OVERALL_SITE_STATUS']; ?>
								</div>
								<div class="col-md-6">
									<b>Inspected By:</b>&nbsp;&nbsp;<?php echo $inspected_by; ?><br>
								</div>
								<br><br>
								<div class="col-md-6">
									<b>Planned Completion Date:</b> <?php echo strtoupper($startDate->format('d-M-y'));?><br>
								</div>
								
								<br><br><br>


								<div class="table-responsive">
									<table class="table table-bordered">
										<thead>
											<tr>
												<th style="text-align:center; border-bottom-width: 1px !important;" colspan="6">General</th>
												<th style="text-align:center; border-bottom-width: 1px !important;" colspan="6">Status</th>
											</tr>
										</thead>
										<tbody>
											<?php
											while ($row_answer_pool = oci_fetch_array($sql_answer_pool)) {

												$subcategory = oci_parse($conn, "select * from question_pool_subcategory where 
												question_pool_subcategory_id=$row_answer_pool[QUESTION_POOL_SUBCATEGORY_ID] and is_deleted=0 order by order_id asc");

												/*
												echo "<br>select * from question_pool_subcategory where 
												question_pool_subcategory_id=$row_answer_pool[QUESTION_POOL_SUBCATEGORY_ID] and is_deleted=0 order by order_id asc";
												*/

												$res_subcategory = oci_execute($subcategory);
												$row_subcategory = oci_fetch_row($subcategory);

												if ($row_subcategory[1] == "APPROVALS & NOC'S") {

													$sql_answers = oci_parse($conn, "select q.question_name,a.answer_value,a.fixed_value from general_questions q, answers a where a.general_question_id=q.general_question_id and a.answer_pool_id = $row_answer_pool[ANSWER_POOL_ID] order by q.sequence_order asc");
													$res_answers = oci_execute($sql_answers);
												} else {
													$sql_answers = oci_parse($conn, "select q.question_name,a.answer_value,a.fixed_value from general_questions q, answers a where a.general_question_id=q.general_question_id and a.answer_pool_id = $row_answer_pool[ANSWER_POOL_ID] order by q.sequence_order asc");
													$res_answers = oci_execute($sql_answers);
												}


												$dates_string = '';
												if ($row_subcategory[2] == 43) {
													if($row_answer_pool['PSS_START_DATE'] != '') {
														$dates_string = '<font style="font-size:15px">Start Date: '.$row_answer_pool['PSS_START_DATE']."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Finish Date:".$row_answer_pool['PSS_FINISH_DATE']."</font>";
													}
												}
											
												?>
												<tr style="background-color:#2296BF; color:white; font-size:15px">
													<td colspan="12" style="text-align:center"><?php echo $row_subcategory[1] ?><br><?php echo $dates_string;?></td>
												</tr>
												<?php
												// ($row_subcategory[1] == 'CIVIL WORKS') {
												if ($row_subcategory[2] == 43) {
												?>
													<tr style="background-color:#2296BF; color:white; font-size:14px">
														<td style="text-align:center" colspan="8">Items</td>
														<td style="text-align:center" colspan="2">Fixed Weightage</td>
														<td style="text-align:center" colspan="2">Actual Weightage</td>
													</tr>
													<?php
													$total_fixed_weightage = 0;
													$total_actual_weightage = 0;

													$total_weightages = 0;

													while ($row_answers = oci_fetch_row($sql_answers)) {
													?>
														<tr>
															<td colspan="8"><?php echo $row_answers[0]; ?></td>
															<td colspan="2"><?php echo $row_answers[2] . "%"; ?></td>
															<td colspan="2"><?php echo $row_answers[1] . "%"; ?></td>
														</tr>
														<?php
														$total_fixed_weightage  += $row_answers[2];
														$total_actual_weightage += $row_answers[1];

														$total_weightages = $total_weightages + ($row_answers[2] * $row_answers[1]);
													}
													?>
													<tr style="background-color:#cceaef">
														<td colspan="8"><b>Total:</b></td>
														<td colspan="2"><?php echo $total_fixed_weightage; ?>%</td>
														<td colspan="2"><?php echo $total_actual_weightage; ?>%</td>
													</tr>
													<tr style="background-color:#a0bec3">
														<td colspan="8" align="right"><b>Total Percentage:</b></td>
														<td colspan="4"><strong><?php echo number_format($total_weightages/$total_fixed_weightage, 2) ?>%</strong></td>
													</tr>
													<?php													
												} else {
													$total_fixed_weightage = 0;
													$total_actual_weightage = 0;

													while ($row_answers = oci_fetch_row($sql_answers)) {
													?>
														<tr>
															<td colspan="6"><?php echo $row_answers[0]; ?></td>
															<td colspan="6"><?php echo $row_answers[1]; ?></td>
														</tr>
														<?php 
													}
												}
												?>
												<tr>
													<td colspan="3"><b>Comments:</b></td>
													<td colspan="9"><?php echo $row_answer_pool['COMMENTS']; ?></td>
												</tr>
												<?php

											}
											?>

										</tbody>
									</table>
								</div>

								<b>Submission of HSE Inspection Checklist for Retail Outlets :</b> <?php echo $row1['SUBMISSION_DOC']; ?>
								<br><br>
								<b>Remarks:</b>&nbsp;&nbsp;<?php echo $row1['REMARKS']; ?><br>
								

								<!-- //////////////////////////////////////////////////////////////////////////////// -->
								<br><br>
								<div class="table-responsive">
									<table class="table table-bordered">
										<thead style="background-color:#2296BF; color:white; width:100%; font-size:16px">
											<tr>
												<th colspan="3">Attachment</th>
											</tr>
										</thead>
										<tbody>
											<tr>
												<td><b>Comment</b></td>
												<td><?php echo $row1['REMARKS']; ?></td>
											</tr>
											<tr>
												<td><b>Attachment</b></td>
												
												
												<td>
														<?php
														/*
														<ul class="docs-pictures clearfix">
															<?php while ($row = oci_fetch_array($query)) {
																$src =  '../../rcf_files/images/inspection_images/' . $row[0];
																//echo "<a href='" . $src . "' target='_blank'><img style='height:100px; width:100px; border:1px solid #D7D7D7;' src='" . $src . "' /></a>";
																//echo "&nbsp;&nbsp;&nbsp;";
																?>
																<li style="height:100px; width:100px; margin-right:10px; border:1px solid #D7D7D7;"><img data-original="<?php echo $src;?>" src="<?php echo $src;?>"></li>
																<?php
															} ?>
														</ul>
														*/
														?>

														<div id="thumbnails">
															<?php while ($row = oci_fetch_array($query)) {
																$src =  '../../rcf_files/images/inspection_images/' . $row[0];
																?>
																<img style="height:100px; width:100px; margin-right:10px; border:1px solid #D7D7D7;" src="<?php echo $src; ?>">
																<?php
															} ?>
														</div>
														
														<div id="viewer">
															<img id="fullImage" src="" alt="">
															<div id="prev" class="nav-button viewer_btn"><i class="fas fa-chevron-left"></i></div>
															<div id="next" class="nav-button viewer_btn"><i class="fas fa-chevron-right"></i></div>
															<div id="controls">
																<div class="viewer_btn" id="zoomIn"><i class="fas fa-search-plus"></i></div>
																<div class="viewer_btn" id="zoomOut"><i class="fas fa-search-minus"></i></div>
																<div class="viewer_btn" id="rotateLeft"><i class="fas fa-rotate-left"></i></div>
																<div class="viewer_btn" id="rotateRight"><i class="fas fa-rotate-right"></i></div>
																<div class="viewer_btn" id="close"><i class="fas fa-times"></i></div>
															</div>
														</div>														

												</td>
												<td>
													<?php

													$count = 0;
													while ($row0 = oci_fetch_array($query0)) {
														$src0 =  '../../rcf_files/files/inspection_files/' . $row0[0];

														if (strpos($src0, 'pdf')) { ?>
															<a href="<?= $src0 ?>" target='_blank' style="margin-right:15px">
																<img src="../images/pdf.png" style="height:100px; width:100px; border:1px solid #D7D7D7;" alt="PDF" /></a>
														<?php } elseif (strpos($src0, 'xls') || strpos($src0, 'XLSX') || strpos($src0, 'xlsx') || strpos($src0, 'csv')) {
														?>
															<a href="<?= $src0 ?>" target='_blank' style="margin-right:15px">
																<img src="../images/excel.png" style="height:100px; width:100px; border:1px solid #D7D7D7;" alt="Excel" /></a>
														<?php } elseif (strpos($src0, 'jpeg') || strpos($src0, 'JPG') || strpos($src0, 'jpg')) { ?>
															<a href="<?= $src0 ?>" target='_blank' style="margin-right:15px"><img style='height:100px; width:100px; border:1px solid #D7D7D7;' src="<?= $src0 ?>" /></a>
														<?php } elseif (strpos($src0, 'png')) {
														?>
															<a href="<?= $src0 ?>" target='_blank' style="margin-right:15px"><img style='height:100px; width:100px; border:1px solid #D7D7D7;' src="<?= $src0 ?>" /></a>
														<?php } elseif (strpos($src0, 'doc')) {
														?>
															<a href="<?= $src0 ?>" target='_blank' style="margin-right:15px">
																<img src="../images/word.png" style="height:100px; width:100px; border:1px solid #D7D7D7;" alt="Excel" /></a>
														<?php } elseif (strpos($src0, 'ppt')) {
														?>
															<a href="<?= $src0 ?>" target='_blank' style="margin-right:15px">
																<img src="../images/ppt.png" style="height:100px; width:100px; border:1px solid #D7D7D7;" alt="Excel" /></a>
														<?php } 
														elseif (strpos($src0, 'txt')) {
														?>
															<a href="<?= $src0 ?>" target='_blank' style="margin-right:15px">
																<img src="../images/txt.png" style="height:100px; width:100px; border:1px solid #D7D7D7;" alt="Excel" /></a>
													<?php }
													elseif (strpos($src0,'mp4')) { 
														?>
														<a href="<?=$src0?>" target='_blank' style="margin-right:15px">
															<img src="../images/video.jpg" style="height:100px; width:100px; border:1px solid #D7D7D7;" alt="Video"/></a>
													<?php }
													}
													?>
												</td>
											</tr>
										</tbody>
									</table>
								</div>
													

								<?php
								if ($role == 'Divisional Engineer' || $role == 'GM/DGM' || $role == 'Retail Construction Admin' || $role == 'Super Admin') { ?>
									<h3 align="center"><b>Workflow History</b></h3>
									<div class="table-responsive">
										<table id="example2" class="table table-bordered">
											<thead style="background-color:#2296BF; color:white; width:100%; font-size:16px">
												<tr>
													<th>User</th>
													<th>Comments</th>
													<th>Attachments</th>
													<th>Date & Time</th>
												</tr>
											</thead>
											<tbody>
												<?php
												// echo "<pre>";
												// print_r($workflow_history);die;
												foreach ($workflow_history as $his) {
												?>
													<tr>
														<td><?php echo $his['FULL_NAME'] . " (" . $his['ROLE'] . ")"; ?></td>
														<td><?php echo $his['COMMENTS']; ?></td>
														<td>
															<?php
															if ($his['ATTACHMENTS'] != '') {
																$attachments = explode(',', $his['ATTACHMENTS']);
																foreach ($attachments as $attachment) {
																	echo "<a href='" . $attachment . "' target='_blank'>Click here to download</a><br>";
																}
															}
															?>
														</td>
														<td>
															<?php

															$date = new \DateTime($his['DATE_TIME']);
															$date->setTimezone(new \DateTimeZone('Asia/Karachi'));
															echo $date->format('F j, Y, g:i a');

															?>
														</td>
													</tr>
												<?php
												}
												//exit;
												?>
											</tbody>
										</table>
									</div>

									<?php 
									if($row1['QUERY_STATUS'] == 0 || $row1['QUERY_STATUS'] == 1){?>
									<form id="fupForm" method="POST" action="../db/ucnvro_workflow_history.php" enctype="multipart/form-data">
										<textarea class="form-control" cols="5" rows="5" name="comments" placeholder="Comments" required id="close_inspection_comments"></textarea><br>
										<label>Attachment:</label>
										<input type="file" name="file[]" id="file" multiple><br>
										<input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
										<input type="hidden" name="inspected_by_id" value="<?php echo $row1['USER_ID']; ?>">
										<input type="hidden" name="station_id" value="<?php echo $row1['STATION_ID']; ?>">
										<input type="hidden" name="role" value="<?php echo $role; ?>">
										<input type="hidden" name="inspection_id" value="<?php echo $inspection_id; ?>">
										<input type="hidden" name="inspection_type_id" value="<?php echo $inspection_type_id; ?>">
										<input type="hidden" name="station_name" value="<?php echo $station; ?>">
										<input type="hidden" name="outlet_code" value="<?php echo $outlet_code; ?>">
										<input type="hidden" name="date" value="<?php echo $date_; ?>">
										<input type="hidden" name="time" value="<?php echo $time_; ?>">
										<button type="submit" id="close_inspection_button" class="btn btn-success">Submit</button>
									</form>
									<?php } ?>
								<?php } ?>






								<!-- <?php //if(($role == 'BM/DBM') && ($row1['IS_OPEN']==1)){ 
										?>	
				<br><br>
				<textarea class="form-control" cols="5" rows="5" placeholder="Close Inspection Comments" id="close_inspection_comments"></textarea><br>
				<button id="close_inspection_button" class="btn btn-danger" onclick="send_qa_mail('<?php //echo $user_id; 
																									?>','<?php //echo $role; 
																																?>','<?php //echo $inspection_id; 
																																						?>','<?php //echo $inspection_type_id; 
																																															?>')">Close Inspection</button><?php //} 
																																																															?>
				
			<?php //if(($role == 'QA Admin') && ($row1['IS_OPEN']==0) && ($row_open[0]==null)){ 
			?>	
				<br><br>
				<textarea class="form-control" cols="5" rows="5" placeholder="Close Inspection Comments" id="close_inspection_comments"></textarea><br>
				<button id="close_inspection_button" class="btn btn-danger" onclick="send_bm_mail('<?php //echo $user_id; 
																									?>','<?php //echo $role; 
																																?>','<?php //echo $inspection_id; 
																																						?>','<?php //echo $inspection_type_id; 
																																															?>')">Close Inspection</button><?php //} 
																																																															?>	 -->

								<br><br>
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
				'paging': true,
				'lengthChange': false,
				'searching': false,
				'ordering': false,
				'info': true,
				'autoWidth': false
			})
		})

		function send_mail_modal() {
			$("#send_mail").modal();
		}

		function send_mail(main_date, outlet_code) {
			var email = document.getElementById('email').value;
			var insp_id = document.getElementById('insp_id').value;
			window.open('ucnvro_inspection_excel.php?email=' + email + '&inspection_id=' + insp_id + '&main_date=' + main_date + '&outlet_code=' + outlet_code, '_blank');
		}

		function send_qa_mail(user_id, role, inspection_id, inspection_type_id) {
			var comments = document.getElementById("close_inspection_comments").value;
			$.post("../db/get_email.php", {
				user_id: user_id,
				role: role,
				inspection_id: inspection_id,
				inspection_type_id: inspection_type_id,
				comments: comments
			}, function(x) {
				if (x != 'Failed') {
					window.open('emailinspectionreport.php', '_blank');
					document.getElementById("close_inspection_comments").style.visibility = 'hidden';
					document.getElementById("close_inspection_button").style.visibility = 'hidden';
				} else {
					alert('Email cannot be sent. Please try again...');
				}
			});
		}

		function send_bm_mail(user_id, role, inspection_id, inspection_type_id) {
			var comments = document.getElementById("close_inspection_comments").value;
			$.post("../db/get_email.php", {
				user_id: user_id,
				role: role,
				inspection_id: inspection_id,
				inspection_type_id: inspection_type_id,
				comments: comments
			}, function(x) {
				if (x != 'Failed') {
					window.open('emailinspectionreport.php', '_blank');
					document.getElementById("close_inspection_comments").style.visibility = 'hidden';
					document.getElementById("close_inspection_button").style.visibility = 'hidden';
				} else {
					alert('Email cannot be sent. Please try again...');
				}
			});
		}

		function excel(id) {
			window.location.href = 'ucnvro_inspection_excel.php?inspection_id=' + id + '';
		}

		function pdf(id, station, outlet_code, inspected_by, date, time) {
			window.open('ucnvro_inspection_pdf.php?inspection_id=' + id + '&station=' + station + '&outlet_code=' + outlet_code + '&inspected_by=' + inspected_by + '&date=' + date + '&time=' + time, '_blank');
		}

		function mail() {
			var email = document.getElementById('email').value;
			window.open('testmail.php?email=' + email, '_blank');
		}
		//workflow filesize limit
		$('#file').bind('change', function() {
			if (this.files[0].size > 2000000){
				alert('Upto 2 MB Filesize is allowed');
				$(this).val(null);
			}
		});
	</script>
</body>

</html>


<!-- image viewer related -->
<!-- <link rel="stylesheet" href="image_viewer/viewer.css">
<link rel="stylesheet" href="image_viewer/main.css">
<script src="image_viewer/viewer.js"></script>
<script src="image_viewer/main.js"></script> -->
<!-- Image viewer css and js -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<style>


    #thumbnails {
        display: flex;
        flex-wrap: wrap;
        max-width: 600px;
        margin: 20px;
    }

    #thumbnails img {
        width: 100px;
        margin: 5px;
        cursor: pointer;
        transition: transform 0.2s;
    }

    #thumbnails img:hover {
        transform: scale(1.1);
    }

    #viewer {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.8);
        justify-content: center;
        align-items: center;
        overflow: hidden;
        z-index: 1000;
    }

    #viewer img {
        max-width: 100%;
        max-height: 100%;
        transition: transform 0.2s;
    }

    #controls {
        position: absolute;
        top: 20px;
        right: 30px;
        display: flex;
        flex-direction: column; /* Align buttons in a column */
        gap: 10px;
    }

    .viewer_btn {
        background: #fff;
        border: 2px solid #007BFF;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        display: flex;
        justify-content: center;
        align-items: center;
        cursor: pointer;
        color: #007BFF;
        transition: background 0.3s, color 0.3s;
    }

    .viewer_btn:hover {
        background: #007BFF;
        color: #fff;
    }

    .nav-button {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(255, 255, 255, 0.7);
        border: 2px solid #007BFF;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        display: flex;
        justify-content: center;
        align-items: center;
        cursor: pointer;
        color: #007BFF;
        transition: background 0.3s, color 0.3s;
    }

    .nav-button:hover {
        background: #007BFF;
        color: #fff;
    }

    #prev {
        left: 20px;
    }

    #next {
        right: 20px;
    }
</style>

<script>
const thumbnails = document.querySelectorAll('#thumbnails img');
const viewer = document.getElementById('viewer');
const fullImage = document.getElementById('fullImage');
const closeBtn = document.getElementById('close');
const prevBtn = document.getElementById('prev');
const nextBtn = document.getElementById('next');
let currentIndex = 0;
let scale = 1;
let rotation = 0;
let isDragging = false;
let startX, startY, translateX = 0, translateY = 0;

thumbnails.forEach((thumb, index) => {
    thumb.addEventListener('click', () => {
        currentIndex = index;
        openViewer(thumb.src);
    });
});

closeBtn.addEventListener('click', closeViewer);
prevBtn.addEventListener('click', showPrev);
nextBtn.addEventListener('click', showNext);
document.getElementById('zoomIn').addEventListener('click', () => {
    scale *= 1.2;
    updateTransform();
});
document.getElementById('zoomOut').addEventListener('click', () => {
    scale /= 1.2;
    scale = Math.max(scale, 1);
    updateTransform();
});
document.getElementById('rotateLeft').addEventListener('click', () => {
    rotation -= 90;
    updateTransform();
});
document.getElementById('rotateRight').addEventListener('click', () => {
    rotation += 90;
    updateTransform();
});

function openViewer(src) {
    viewer.style.display = 'flex';
    fullImage.src = src;
    resetTransform();
}

function closeViewer() {
    viewer.style.display = 'none';
    resetTransform();
}

function resetTransform() {
    scale = 1;
    rotation = 0;
    translateX = 0;
    translateY = 0;
    updateTransform();
}

function updateTransform() {
    fullImage.style.transform = `scale(${scale}) translate(${translateX}px, ${translateY}px) rotate(${rotation}deg)`;
}

viewer.addEventListener('wheel', (e) => {
    e.preventDefault();
    const wheel = e.deltaY < 0 ? 1 : -1;
    scale += wheel * 0.1;
    scale = Math.max(scale, 1);
    updateTransform();
});

fullImage.addEventListener('mousedown', (e) => {
    isDragging = true; // Set isDragging to true here
    startX = e.clientX - translateX;
    startY = e.clientY - translateY;
    viewer.style.cursor = 'grabbing';
});

window.addEventListener('mousemove', (e) => {
    if (!isDragging) return;
    translateX = e.clientX - startX;
    translateY = e.clientY - startY;
    updateTransform();
});

window.addEventListener('mouseup', () => {
    isDragging = false; // Reset isDragging here
    viewer.style.cursor = 'grab';
});

function showPrev() {
    currentIndex = (currentIndex > 0) ? currentIndex - 1 : thumbnails.length - 1;
    updateImage();
}

function showNext() {
    currentIndex = (currentIndex < thumbnails.length - 1) ? currentIndex + 1 : 0;
    updateImage();
}

function updateImage() {
    fullImage.src = thumbnails[currentIndex].src;
    resetTransform();
}
</script>
<!-- <style>
	/* body {
		font-family: Arial, sans-serif;
		margin: 0;
		padding: 0;
		background-color: #f0f0f0;
		display: flex;
		flex-direction: column;
		align-items: center;
	} */

	#thumbnails {
		display: flex;
		flex-wrap: wrap;
		max-width: 600px;
		margin: 20px;
	}

	#thumbnails img {
		width: 100px;
		margin: 5px;
		cursor: pointer;
		transition: transform 0.2s;
	}

	#thumbnails img:hover {
		transform: scale(1.1);
	}

	#viewer {
		display: none;
		position: fixed;
		top: 0;
		left: 0;
		width: 100%;
		height: 100%;
		background-color: rgba(0, 0, 0, 0.8);
		justify-content: center;
		align-items: center;
		overflow: hidden;
		z-index: 1000;
	}

	#viewer img {
		max-width: 100%;
		max-height: 100%;
		transition: transform 0.2s;
	}

	#controls {
		position: absolute;
		top: 20px;
		right: 30px;
		display: flex;
		flex-direction: column; /* Align buttons in a column */
		gap: 10px;
	}

	.viewer_btn {
		background: #fff;
		border: 2px solid #007BFF;
		border-radius: 50%;
		width: 40px;
		height: 40px;
		display: flex;
		justify-content: center;
		align-items: center;
		cursor: pointer;
		color: #007BFF;
		transition: background 0.3s, color 0.3s;
	}

	.viewer_btn:hover {
		background: #007BFF;
		color: #fff;
	}

	.nav-button {
		position: absolute;
		top: 50%;
		transform: translateY(-50%);
		background: rgba(255, 255, 255, 0.7);
		border: 2px solid #007BFF;
		border-radius: 50%;
		width: 40px;
		height: 40px;
		display: flex;
		justify-content: center;
		align-items: center;
		cursor: pointer;
		color: #007BFF;
		transition: background 0.3s, color 0.3s;
	}

	.nav-button:hover {
		background: #007BFF;
		color: #fff;
	}

	#prev {
		left: 20px;
	}

	#next {
		right: 20px;
	}
</style>

<script>
	const thumbnails = document.querySelectorAll('#thumbnails img');
	const viewer = document.getElementById('viewer');
	const fullImage = document.getElementById('fullImage');
	const closeBtn = document.getElementById('close');
	const prevBtn = document.getElementById('prev');
	const nextBtn = document.getElementById('next');
	let currentIndex = 0;
	let scale = 1;
	let rotation = 0;
	let isDragging = false;
	let startX, startY, translateX = 0, translateY = 0;

	thumbnails.forEach((thumb, index) => {
		thumb.addEventListener('click', () => {
			currentIndex = index;
			openViewer(thumb.src);
		});
	});

	closeBtn.addEventListener('click', closeViewer);
	prevBtn.addEventListener('click', showPrev);
	nextBtn.addEventListener('click', showNext);
	document.getElementById('zoomIn').addEventListener('click', () => {
		scale *= 1.2;
		updateTransform();
	});
	document.getElementById('zoomOut').addEventListener('click', () => {
		scale /= 1.2;
		scale = Math.max(scale, 1);
		updateTransform();
	});
	document.getElementById('rotateLeft').addEventListener('click', () => {
		rotation -= 90;
		updateTransform();
	});
	document.getElementById('rotateRight').addEventListener('click', () => {
		rotation += 90;
		updateTransform();
	});

	function openViewer(src) {
		viewer.style.display = 'flex';
		fullImage.src = src;
		resetTransform();
	}

	function closeViewer() {
		viewer.style.display = 'none';
		resetTransform();
	}

	function resetTransform() {
		scale = 1;
		rotation = 0;
		translateX = 0;
		translateY = 0;
		updateTransform();
	}

	function updateTransform() {
		fullImage.style.transform = `scale(${scale}) translate(${translateX}px, ${translateY}px) rotate(${rotation}deg)`;
	}

	viewer.addEventListener('wheel', (e) => {
		e.preventDefault();
		const wheel = e.deltaY < 0 ? 1 : -1;
		scale += wheel * 0.1;
		scale = Math.max(scale, 1);
		updateTransform();
	});

	fullImage.addEventListener('mousedown', (e) => {
		startX = e.clientX - translateX;
		startY = e.clientY - translateY;
		viewer.style.cursor = 'grabbing';
	});

	window.addEventListener('mousemove', (e) => {
		if (!isDragging) return;
		translateX = e.clientX - startX;
		translateY = e.clientY - startY;
		updateTransform();
	});

	window.addEventListener('mouseup', () => {
		isDragging = false;
		viewer.style.cursor = 'grab';
	});

	function showPrev() {
		currentIndex = (currentIndex > 0) ? currentIndex - 1 : thumbnails.length - 1;
		updateImage();
	}

	function showNext() {
		currentIndex = (currentIndex < thumbnails.length - 1) ? currentIndex + 1 : 0;
		updateImage();
	}

	function updateImage() {
		fullImage.src = thumbnails[currentIndex].src;
		resetTransform();
	}
</script> -->