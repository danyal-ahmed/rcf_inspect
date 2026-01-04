<?php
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

	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'View FIR Inspection Report',:user_id,CURRENT_TIMESTAMP,0,'FIR Inspections')");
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
$date_ = $date = $_GET['date'];
$time_ = $time = $_GET['time'];

$_SESSION['fir_inspection_id'] = $inspection_id;
$_SESSION['fir_station'] = $station;
$_SESSION['fir_outlet_code'] = $outlet_code;
$_SESSION['fir_inspected_by'] = $inspected_by;
$_SESSION['fir_date'] = $date;
$_SESSION['fir_time'] = $time;

$main_date = date('d-m-Y', strtotime($date));

$query = oci_parse($conn, "select INSPECTION_TYPE_ID from INSPECTION_TYPE where INSPECTION_TYPE_NAME = 'FIR'");
$result = oci_execute($query);
$row = oci_fetch_row($query);
$inspection_type_id = $row[0];




$sql1 = oci_parse($conn, "select * from fir_inspections where fir_inspection_id=$inspection_id");
$res1 = oci_execute($sql1);
$row1 = oci_fetch_array($sql1);

$is_open 			= $row1['IS_OPEN'];
$is_zm_de_approved 	= $row1['IS_ZM_DE_APPROVED'];
$is_zm_so_approved 	= $row1['IS_ZM_SO_APPROVED'];
$is_de_forwarded 	= $row1['IS_DE_FORWARDED'];
$is_so_forwarded 	= $row1['IS_SO_FORWARDED'];

if($is_zm_de_approved == '')	{	$is_zm_de_approved = '-';	}
if($is_zm_so_approved == '')	{	$is_zm_so_approved = '-';	}
if($is_de_forwarded == '')		{	$is_de_forwarded = '-';	}
if($is_so_forwarded == '')		{	$is_so_forwarded = '-';	}


$show_the_form = 0;
if ($role == 'Divisional Engineer') {
	if($is_zm_de_approved != 1 && $is_de_forwarded != 1){
		$show_the_form = 1;
	}
}
elseif ($role == 'Sales Officer') {
	if($is_zm_so_approved != 1 && $is_so_forwarded != 1){
		$show_the_form = 1;
	}
}
elseif ($role == 'Zonal Manager' || $role == 'Facilities Admin') { 
	if($is_zm_de_approved != 1 || $is_de_forwarded != 1){
		$show_the_form = 1;
	}

	if($is_zm_so_approved != 1 || $is_so_forwarded != 1){
		$show_the_form = 1;
	}
}

if($is_open == 0){
	$show_the_form = 0;
}



$query = oci_parse($conn, "select image_name from inspection_images where inspection_id = $inspection_id and inspection_type=$inspection_type_id");
$result = oci_execute($query);

$sql_answer_pool = oci_parse($conn, "select * from answer_pool where inspection_id=$inspection_id and inspection_type_id=$inspection_type_id");
$res_answer_pool = oci_execute($sql_answer_pool);

$sql_open = oci_parse($conn, "select role from close_inspection_details where inspection_id=$inspection_id and role='QA Admin' and inspection_type_id=$inspection_type_id");
$res_open = oci_execute($sql_open);
$row_open = oci_fetch_row($sql_open);

// var_dump($inspection_type_id);
// exit();

$station_details = oci_parse($conn, "select location,outlet_category,station_type from stations where outlet_code='$outlet_code' and is_deleted=0");
$res_station_details = oci_execute($station_details);
$row_station_details = oci_fetch_row($station_details);
$count = 0;


//workflow history 
$history = oci_parse($conn, "select fir_workflow_history.*,users.FULL_NAME from fir_workflow_history join users on fir_workflow_history.user_id=users.id where inspection_id=" . $inspection_id . " order by fir_workflow_history.ID desc");
oci_execute($history);
oci_fetch_all($history, $workflow_history, 0, -1, OCI_FETCHSTATEMENT_BY_ROW);
// echo "<pre>";print_r($workflow_history);die;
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
						FIR Inspection Report</center>
					<small></small>
				</h1>
				<ol class="breadcrumb">
					<li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
					<li><a href="fir_inspections.php">FIR Inspections</a></li>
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

								<form id="fupForm" method="POST" action="../db/fir_workflow_history.php" enctype="multipart/form-data">


									<br>
									<div class="col-md-4">
										<!-- <b>Outlet Code:</b> <?php //echo $outlet_code; 
																	?> -->
										<b>Name of Outlet:</b> <?php echo $station; ?>
									</div>
									<div class="col-md-4">
										<b>Outlet Category:</b> <?php echo $row_station_details[1]; ?>
									</div>
									<div class="col-md-4" align="right">
										<?php
										if ($role == 'Divisional Engineer') { 
											echo "<b>Status: </b>";
											echo show_de_status_button($is_open, $is_zm_de_approved, $is_de_forwarded);
										}
										elseif ($role == 'Sales Officer') { 
											echo "<b>Status: </b>";
											echo show_so_status_button($is_open, $is_zm_so_approved, $is_so_forwarded);
										}

										//elseif ($role == 'Zonal Manager' || $role == 'Facilities Admin') { 
										else {
											
											if($is_open == 1) {
												echo "<b>PSO Status: </b>";
											}
											else {
												echo "<b>Status: </b>";
											}
											echo show_de_status_button($is_open, $is_zm_de_approved, $is_de_forwarded);
											
										}
										?>
									</div>
									<br><br>
									<div class="col-md-4">
										<b>Location:</b> <?php echo $row_station_details[0]; ?>
									</div>
									<div class="col-md-4">
										<b>Outlet Type:</b> <?php echo $row_station_details[2]; ?>
									</div>
									<div class="col-md-4" align="right">
										<?php
										if ($role == 'Zonal Manager' || $role == 'Facilities Admin' || $role == 'Super Admin') { 
											if($is_open == 1) {
												echo "<b>Dealer Status: </b>";
												echo show_so_status_button($is_open, $is_zm_so_approved, $is_so_forwarded);
											}
										}
										?>
									</div>
									<br><br>
									<div class="col-md-4">
										<b>Date:</b> <?php echo $main_date; ?>
									</div>
									<div class="col-md-4">
										<b>Time:</b> <?php echo $time; ?>
									</div>
									<br><br><br>


									<div class="table-responsive">
										<table class="table table-bordered" style="border-bottom:2px solid grey !important;">
											<!-- <thead style="background-color:#2296BF; color:white; font-size:16px">
											<tr>
											<th colspan="9">General Information</th>
											</tr>
											</thead> -->
											<thead>
												<tr>
													<th style="text-align:center">CHECKLIST ITEMS</th>
													<th style="text-align:center">Y/N/NA</th>
													<th style="text-align:center">REMARKS</th>
													<th style="text-align:center">PSO RESPONSIBILITY/DEALER RESPONSIBILITY</th>

													<?php
													if ($role == 'Divisional Engineer' || $role == 'Facilities Admin' || $role == 'GM/DGM' || $role == 'Zonal Manager' || $role == 'Sales Officer' || $role == 'Super Admin') { ?>
														<th style="text-align:center">COMPLIANCE</th>
													<?php } ?>
												</tr>
											</thead>
											<tbody>
												<?php
												$show_forward_button = 0;

												while ($row_answer_pool = oci_fetch_array($sql_answer_pool)) {


													$subcategory = oci_parse($conn, "select * from question_pool_subcategory where 
													question_pool_subcategory_id=$row_answer_pool[QUESTION_POOL_SUBCATEGORY_ID] and is_deleted=0");
													$res_subcategory = oci_execute($subcategory);
													$row_subcategory = oci_fetch_row($subcategory);


													$subcategory_check = oci_parse($conn, "select count(*) from general_questions q, answers a where a.general_question_id=q.general_question_id and a.answer_pool_id = $row_answer_pool[ANSWER_POOL_ID] and q.question_pool_subcategory_id=$row_subcategory[0]");
													$res_subcategory_check = oci_execute($subcategory_check);
													$row_subcategory_check = oci_fetch_row($subcategory_check);

													if ($row_subcategory_check[0] > 0) {
												?>

														<tr style="background-color:#2296BF; color:white; font-size:14px">
															<td colspan="5" style="text-align:center"><?php echo $row_subcategory[1] ?></td>
															<!-- <td></td>
														<td></td>
														<td></td> -->
														</tr>

														<?php

														$rowcount = 1;
														$sql_answers = oci_parse($conn, "select q.question_name,a.answer_value,q.risk_status,a.pso_dealer_responsibility,a.is_complied,a.answer_id from general_questions q, answers a where a.general_question_id=q.general_question_id and a.answer_pool_id = $row_answer_pool[ANSWER_POOL_ID]");
														$res_answers = oci_execute($sql_answers);
														while ($row_answers = oci_fetch_row($sql_answers)) {
														?>
															<tr>
																<td><?php echo $row_answers[0]; ?></td>
																<td><?php echo $row_answers[1]; ?></td>
																<td style="border-bottom:1px solid white !important">
																	<?php
																	if ($rowcount == 1) {
																		echo $row_answer_pool['COMMENTS'];
																	} else {
																		echo "";
																	}
																	?>
																</td>
																<td><?php echo $row_answers[3]; ?></td>
																<td>
																	<?php
																	//if (($row_answers[1] == 'NO' || $row_answers[1] == 'N/A') && ($row_answers[4] == '0' || $row_answers[4] == '1')) { 
																	if (($row_answers[1] == 'NO')) { 	
																		?>

																		<?php
																		$show_forward_button = 1;

																		if (($role == 'Divisional Engineer' || $role == 'Super Admin') && $row_answers[3] == 'PSO RESPONSIBILITY') { ?>
																			<input type="hidden" name="answer_id[]" value="<?php echo $row_answers[5]; ?>">
																			<select class="form-control" name="is_complied[<?php echo $row_answers[5]; ?>]" style="width:120px; height:20px; padding:0px; cursor:pointer">
																				<option value="1" <?php if ($row_answers[4] == '1') { ?> selected <?php } ?>>Complied</option>
																				<option value="0" <?php if ($row_answers[4] == '0') { ?> selected <?php } ?>>Non-Complied</option>
																			</select>
																		<?php
																		} elseif (($role == 'Sales Officer' || $role == 'Super Admin') && $row_answers[3] == 'DEALER RESPONSIBILITY') { ?>
																			<input type="hidden" name="answer_id[]" value="<?php echo $row_answers[5]; ?>">
																			<select class="form-control" name="is_complied[<?php echo $row_answers[5]; ?>]" style="width:120px; height:20px; padding:0px; cursor:pointer">
																				<option value="1" <?php if ($row_answers[4] == '1') { ?> selected <?php } ?>>Complied</option>
																				<option value="0" <?php if ($row_answers[4] == '0') { ?> selected <?php } ?>>Non-Complied</option>
																			</select>
																		<?php } elseif (($role == 'Facilities Admin' || $role == 'Zonal Manager') && ($row_answers[3] == 'PSO RESPONSIBILITY' || $row_answers[3] == 'DEALER RESPONSIBILITY')) { ?>

																			<?php
																			if ($row_answers[4] == '1') {
																				echo "Complied";
																			} elseif ($row_answers[4] == '0') {
																				echo "Non-Complied";
																			}
																		} elseif (($role == 'RHCS') && $row_answers[3] == 'PSO RESPONSIBILITY') { ?>

																		<?php
																			if ($row_answers[4] == '1') {
																				echo "Complied";
																			} elseif ($row_answers[4] == '0') {
																				echo "Non-Complied";
																			}
																		}

																		?>

																	<?php } ?>
																</td>
															</tr>
												<?php
															$rowcount++;
														}
													}
												} ?>
											</tbody>
										</table>
										<br>

										<?php

										$sql_nozzles2 = oci_parse($conn, "select n.name from nozzles n inner join fir_du_readings fdr on n.id=fdr.nozzle_id where fdr.inspection_id=$inspection_id");
										$res_nozzles2 = oci_execute($sql_nozzles2);

										$nozzle_count = 0;


										while ($row_nozzles2 = oci_fetch_row($sql_nozzles2)) {
											$nozzle_count++;
										}

										$sql_nozzles = oci_parse($conn, "select n.name,t.name from nozzles n inner join fir_du_readings fdr on n.id=fdr.nozzle_id join tanks t on t.id = n.tank_id where fdr.inspection_id=$inspection_id order by t.name ASC, n.name ASC");

										$res_nozzles = oci_execute($sql_nozzles);
										// $check_row_nozzles = oci_fetch_row($sql_nozzles);


										$sql_nozzles1 = oci_parse($conn, "select fdr.reading from nozzles n inner join fir_du_readings fdr on n.id=fdr.nozzle_id join tanks t on t.id = n.tank_id where fdr.inspection_id=$inspection_id order by t.name ASC, n.name ASC");
										$res_nozzles1 = oci_execute($sql_nozzles1);
										// $check_row_nozzles1 = oci_fetch_row($sql_nozzles1);



										if ($nozzle_count > 0) {

										?>

											<table class="table table-bordered">

												<thead>
													<tr>
														<th colspan="<?php echo $nozzle_count; ?>" style="text-align:center; background-color:#2296BF; color:white; font-size:14px;">Meter Reading of D/U Units</th>
													</tr>
												</thead>
												<tbody>
													<tr>
														<?php

														$rowcount2 = 1;

														while ($row_nozzles = oci_fetch_row($sql_nozzles)) {
														?>

															<td style="text-align:center;"><b><?php echo $row_nozzles[1] . " - " . $row_nozzles[0]; ?></b></td>

														<?php
															$rowcount2++;
														}
														?>
													</tr>
													<tr>
														<?php

														$rowcount3 = 1;

														while ($row_nozzles1 = oci_fetch_row($sql_nozzles1)) {
														?>

															<td style="text-align:center;"><?php echo $row_nozzles1[0]; ?></td>

														<?php
															$rowcount3++;
														}
														?>
													</tr>
												</tbody>
											</table>
										<?php
										}
										?>
									</div>

									<b>General Remarks:</b>&nbsp;&nbsp;<?php echo $row1['REMARKS']; ?><br>

									<!-- //////////////////////////////////////////////////////////////////////////////// -->

									<br><br>
									<div class="table-responsive">
										<table class="table table-bordered">
											<thead style="background-color:#2296BF; color:white; width:100%; font-size:16px">
												<tr>
													<th colspan="2">Attachment</th>
												</tr>
											</thead>
											<tbody>
												<tr>
													<td><b>Comment</b></td>
													<td><?php echo $row1['REMARKS']; ?></td>
												</tr>
												<?php
												/*
												<tr>
													<td><b>Attachment</b></td>
													<td><?php while ($row = oci_fetch_array($query)) {
															$src =  '../../rcf_files/images/inspection_images/' . $row[0];
															echo "<a href='" . $src . "' target='_blank'><img style='height:100px; width:100px; border:1px solid #D7D7D7;' src='" . $src . "' /></a>";
															echo "&nbsp;&nbsp;&nbsp;";
														} ?></td>
												</tr>
												*/
												?>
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
																<li style="height:100px; width:100px; margin-right:10px; border:1px solid #D7D7D7;"><img data-original="<?php echo $src; ?>" src="<?php echo $src; ?>"></li>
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
												</tr>
											</tbody>
										</table>
									</div>

									<?php
									if ($role == 'Divisional Engineer' || $role == 'Facilities Admin' || $role == 'GM/DGM' || $role == 'Zonal Manager' || $role == 'Sales Officer' || $role == 'Super Admin') { ?>
										<h3 align="center"><b>Workflow History</b></h3>
										<div class="table-responsive">
											<table id="example2" class="table table-bordered">
												<thead style="background-color:#2296BF; color:white; width:100%; font-size:16px">
													<tr>
														<th>User</th>
														<th>Comments</th>
														<th>Attachments</th>
														<th>Date & Time</th>
														<th>Status</th>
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
															<td>
																<?php echo $his['CURRENT_STATUS']; ?>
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

										if($show_the_form == 1) { ?>
											<textarea class="form-control" cols="5" rows="5" name="comments" placeholder="Comments" required id="close_inspection_comments"></textarea><br>
											<label>Attachment:</label>
											<input type="file" name="file[]" id="file" multip le><br>
										<?php } ?>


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

										<?php


										if ($role == 'Divisional Engineer') {

											if($is_zm_de_approved != '1' && $is_de_forwarded != '1') { ?>
												<button type="submit" id="inspection_draft" name="inspection_draft" class="btn btn-success">Submit / In Process</button>
												<button type="submit" id="inspection_forward" name="inspection_forward" class="btn btn-warning" onclick="return confirm('Are you sure to forward ? After that you can not update anything within this entry.');">>> Forward</button>
												<?php
											}
										 }
										 elseif ($role == 'Sales Officer') {

												if($is_zm_so_approved != '1' && $is_so_forwarded != '1') { ?>
												<button type="submit" id="inspection_draft" name="inspection_draft" class="btn btn-success">Submit / In Process</button>
												<button type="submit" id="inspection_forward" name="inspection_forward" class="btn btn-warning" onclick="return confirm('Are you sure to forward ? After that you can not update anything within this entry.');">>> Forward</button>
												<?php
											}
										} elseif ($role == 'Super Admin') { ?>


										<?php } elseif ($role == 'Zonal Manager') { ?>

											<table width="50%">
												<?php
												if($show_the_form == 1) { ?>
													<tr>
														<td>
															<button type="submit" id="inspection_draft" name="inspection_draft" class="btn btn-success">Submit / In Process</button>
														</td>
													</tr>
												<?php } ?>
												<tr>

													<td>
														
														<?php
														if($is_zm_de_approved == '-' && $is_de_forwarded == '1') { ?>
															<h3>RF related Compliance</h3>
															<button type="submit" id="de_inspection_approve" name="de_inspection_approve" class="btn btn-success" onclick="return confirm('Are you sure to approve ? Inspection will will be closed.');">Approve</button>
															<button type="submit" id="de_inspection_reject" name="de_inspection_reject" class="btn btn-danger" onclick="return confirm('Are you sure to reject ?');">Reject</button>
															<?php
														}
														?>
													</td>
												</tr>
												<tr>
													<td>
														
														<?php
														if($is_zm_so_approved == '-' && $is_so_forwarded == '1') { ?>
															<h3>Dealer related Compliance</h3>
															<button type="submit" id="so_inspection_approve" name="so_inspection_approve" class="btn btn-success" onclick="return confirm('Are you sure to approve ? Inspection will will be closed.');">Approve</button>
															<button type="submit" id="so_inspection_reject" name="so_inspection_reject" class="btn btn-danger" onclick="return confirm('Are you sure to reject ?');">Reject</button>
															<?php
														}
														?>
													</td>
												</tr>
											</table>


										<?php } elseif ($role == 'Facilities Admin') { ?>

											<?php
												if($show_the_form == 1) { ?>
													<button type="submit" id="inspection_draft" name="inspection_draft" class="btn btn-success">Submit / In Process</button>
												<?php } ?>

										<?php } ?>

									<?php } ?>


									<!-- Logic is obseleted due to new requirement <?php
																					//if (($role == 'BM/DBM') && ($row1['IS_OPEN'] == 1)) { 
																					?>
										<br><br>
										<textarea class="form-control" cols="5" rows="5" placeholder="Close Inspection Comments" id="close_inspection_comments"></textarea><br>
										<button id="close_inspection_button" class="btn btn-danger" onclick="send_qa_mail('<?php //echo $user_id; 
																															?>','<?php //echo $role; 
																																	?>','<?php //echo $inspection_id; 
																																			?>','<?php //echo $inspection_type_id; 
																																					?>')">Close Inspection</button>
									<?php  //} 
									?> -->

									<!-- <?php //if (($role == 'Divisional Engineer') && ($row1['IS_OPEN'] == 0) && ($row_open[0] == null)) { 
											?>
										<br><br>
										<textarea class="form-control" cols="5" rows="5" placeholder="Close Inspection Comments" id="close_inspection_comments"></textarea><br>
										<button id="close_inspection_button" class="btn btn-danger" onclick="send_bm_mail('<?php //echo $user_id; 
																															?>','<?php //echo $role; 
																																	?>','<?php //echo $inspection_id; 
																																			?>','<?php //echo $inspection_type_id; 
																																					?>')">Close Inspection</button><?php //} 
																																													?> -->

									<br><br>
								</form>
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
			window.open('fir_inspection_excel.php?email=' + email + '&inspection_id=' + insp_id + '&main_date=' + main_date + '&outlet_code=' + outlet_code, '_blank');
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
			window.location.href = 'fir_inspection_excel.php?inspection_id=' + id + '';
		}

		function pdf(id, station, outlet_code, inspected_by, date, time) {
			window.open('fir_inspection_pdf.php?inspection_id=' + id + '&station=' + station + '&outlet_code=' + outlet_code + '&inspected_by=' + inspected_by + '&date=' + date + '&time=' + time, '_blank');
		}

		function mail() {
			var email = document.getElementById('email').value;
			window.open('testmail.php?email=' + email, '_blank');
		}


		//workflow filesize limit
		$('#file').bind('change', function() {
			if (this.files[0].size > 2000000) {
				alert('Upto 2 MB Filesize is allowed');
				$(this).val(null);
			}
		});
	</script>
</body>

</html>


<?php
function show_de_status_button($is_open, $is_zm_approved, $is_forwarded){

	//echo $is_zm_approved." ".$is_forwarded;die;

	if($is_open == 0) {
		$inspection_status = '<span class="bg-green" style="display:inline-block;padding: 6px 12px;border-radius: 3px;"><span class="glyphicon glyphicon-lock"></span> Closed</span>';
	}
	elseif ($is_zm_approved == '1') {
		$inspection_status = '<span class="bg-green" style="display:inline-block;padding: 6px 12px;border-radius: 3px;">Approved</span>';
	}
	else {

		if ($is_zm_approved == '0') {
			$inspection_status = '<span class="bg-red" style="display:inline-block;padding: 6px 12px;border-radius: 3px;">Rejected</span>';
		}
		elseif ($is_forwarded == '1') {
			$inspection_status = '<span class="bg-blue" style="display:inline-block;padding: 6px 12px;border-radius: 3px;">Forwarded</span>';
		}
		else {
			$inspection_status = '<span class="bg-yellow" style="display:inline-block;padding: 6px 12px;border-radius: 3px;">In Process</span>';
		}
	}

	return $inspection_status;
}

function show_so_status_button($is_open, $is_zm_approved, $is_forwarded){
	
	//echo $is_zm_approved." ".$is_forwarded;die;

	if($is_open == 0) {
		$inspection_status = '<span class="bg-green" style="display:inline-block;padding: 6px 12px;border-radius: 3px;"><span class="glyphicon glyphicon-lock"></span> Closed</span>';
	}
	elseif ($is_zm_approved == '1') {
		$inspection_status = '<span class="bg-green" style="display:inline-block;padding: 6px 12px;border-radius: 3px;">Approved</span>';
	}
	else {

		if ($is_zm_approved == '0') {
			$inspection_status = '<span class="bg-red" style="display:inline-block;padding: 6px 12px;border-radius: 3px;">Rejected</span>';
		}
		elseif ($is_forwarded == '1') {
			$inspection_status = '<span class="bg-blue" style="display:inline-block;padding: 6px 12px;border-radius: 3px;">Forwarded</span>';
		}
		else {
			$inspection_status = '<span class="bg-yellow" style="display:inline-block;padding: 6px 12px;border-radius: 3px;">In Process</span>';
		}
	}

	return $inspection_status;
}
?>

<?php
/*
<!-- image viewer related -->
<link rel="stylesheet" href="image_viewer/viewer.css">
<link rel="stylesheet" href="image_viewer/main.css">
<script src="image_viewer/viewer.js"></script>
<script src="image_viewer/main.js"></script>
*/
?>

<!-- Image viewer css and js -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

<style>
	body {
		font-family: Arial, sans-serif;
		margin: 0;
		padding: 0;
		background-color: #f0f0f0;
		display: flex;
		flex-direction: column;
		align-items: center;
	}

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

	.btn:hover {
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
</script>