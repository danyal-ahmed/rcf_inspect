<?php
require_once(dirname(__FILE__) . '/header/header_session.php');

$_SESSION['main_station'] = 'main_station';
$_SESSION['stations'] = 'stations';

$role_id = $_SESSION['role_id'];

$db = "//172.16.28.29:1521/ORA11G";

if ($conn = oci_connect('Inspection', 'DBadmin54321', $db)) {
	$user_id = $_SESSION['user_id'];
	$role = $_SESSION['role'];
	// echo $role;
	// die;
	$issuperadmin = $_SESSION['issuperadmin'];
	$isadmin = $_SESSION['isadmin'];

	$sql_id = oci_parse($conn, "select max(id) from logs");
	$res_id = oci_execute($sql_id);
	$row_id = oci_fetch_row($sql_id);
	$id = $row_id[0] + 1;

	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'View Stations',:user_id,CURRENT_TIMESTAMP,0,'Stations')");
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs);
} else {
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
if ($issuperadmin == 1) {
	$sql_userstation = oci_parse($conn, "select id from stations where is_deleted=0 and is_blocked=0 and (name is not null) and send_to_qa <> '1' order by id desc");
	// $sql_userstation = oci_parse($conn, "select id from stations where is_deleted=0 and is_blocked=0 and id > 3000 and id < 4000 order by id desc");
	$res_userstation = oci_execute($sql_userstation);
} else if ($role_id == 74 || $role_id == 115) {
	$sql_userstation = oci_parse($conn, "select id from stations where is_deleted=0 and is_blocked=0 and status='UC' and send_to_qa <> '1' order by id desc");
	$res_userstation = oci_execute($sql_userstation);
} else {
	$sql_userstation = oci_parse($conn, "select distinct id from stations where send_to_qa <> '1' and id in ( SELECT DISTINCT
		station_id
	FROM
		user_station
	WHERE
			user_id =$user_id 


	)

		and  is_deleted = 0
		AND is_blocked = 0

		and (name is not null)
	ORDER BY
		id DESC");
	//$sql_userstation = oci_parse($conn, "select distinct station_id from (select distinct station_id from user_station where user_id=$user_id and is_deleted=0 order by id desc)");
	$res_userstation = oci_execute($sql_userstation);
}

?>

<!DOCTYPE html>
<html>

<head>
	<?php require_once(dirname(__FILE__) . '/includes/datatables_include.php'); ?>

</head>

<body class="hold-transition skin-blue sidebar-mini">
	<div class="wrapper">

		<?php require_once(dirname(__FILE__) . '/header/header.php'); ?>

		<!-- Content Wrapper. Contains page content -->
		<div class="content-wrapper">
			<!-- Content Header (Page header) -->
			<section class="content-header">
				<h1>
					Stations
					<small></small>
				</h1>
				<ol class="breadcrumb">
					<li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
					<li><a href="#">Stations</a></li>
					<li class="active">Stations</li>
				</ol>
			</section>
			<div style="padding-left:12px;padding-top:10px">
				<?php
				if ($issuperadmin == 1 || $role_id == 74) { ?>
					<button class="btn btn-success topBtn" onclick="add_station()"><span class="glyphicon glyphicon-plus"></span> Add Station</button><?php } ?>
				<?php
				if ($issuperadmin == 1) { ?>

					<button class="btn btn-danger topBtn" onclick="Delete()">Delete Stations</button><?php } ?>

				<?php
				if ($issuperadmin == 1 ||  $role_id == 74) { ?>
					<button class="btn btn-success topBtn" onclick="import_stations()">Import Stations</button>



					<button class="btn btn-success topBtn" onclick="export_stations()">Export Stations</button>
				<?php } ?>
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
								<div class="table-responsive">
									<table id="example1" class="table table-bordered table-striped">
										<thead>
											<tr>
												<th></th>
												<th width="20%">Station Name</th>
												<th width="10%">Retail Outlet Code</th>
												<th>Retail Outlet Category</th>
												<th>Station Type</th>
												<th>Division</th>
												<th>Sales Area</th>
												<th width="20%">Latitude</th>
												<th width="20%">Longitude</th>
												<?php
												if ($issuperadmin != 1 && $role != 'Retail Construction Admin') { ?>
													<th>Address</th>
												<?php } ?>
												<th>CW Start Date</th>
												<th>Number of Visits</th>
												<th>Oerall Progress (Latest Report)</th>
												<th width="20%">Action</th>
											</tr>
										</thead>
										<tbody>
											<?php
											while ($row_userstation = oci_fetch_array($sql_userstation)) {

												//////////////////////////////////////////////////////
												// get latest inspection progress report 
												//////////////////////////////////////////////////////
												$sql2 = oci_parse($conn, "SELECT OVERALL_CIVIL_WORK, CW_START_DATE FROM ucnvro_inspections WHERE station_id = $row_userstation[0] and is_deleted = 0 and is_blocked = 0 ORDER BY ucnvro_inspection_id DESC FETCH FIRST 1 ROW ONLY");
												$res2 = oci_execute($sql2);
												$overall_progress_percentage = oci_fetch_row($sql2);
												$cw_start_date 				 = $overall_progress_percentage[1];
												$overall_progress_percentage = $overall_progress_percentage[0];

												if (!empty($overall_progress_percentage)) {
													$overall_progress_percentage = number_format($overall_progress_percentage, 2) . '%';
												}
												//////////////////////////////////////////////////////


												$sql = oci_parse($conn, "select * from stations where is_deleted=0 and id=$row_userstation[0] order by id desc");
												$res = oci_execute($sql);
												while ($row = oci_fetch_array($sql)) {

													$sql1 = oci_parse($conn, "select salesarea_id from salesarea_station where station_id=$row[0] and is_deleted=0");
													$res1 = oci_execute($sql1);
													$salesarea_id = oci_fetch_row($sql1);

													if ($salesarea_id != '') {
														$sql2 = oci_parse($conn, "select name,division_id from sales_areas where id=$salesarea_id[0] and is_deleted=0");
														$res2 = oci_execute($sql2);
														$row2 = oci_fetch_row($sql2);
														$salesarea = $row2[0];
														$division_id = $row2[1];

														if ($division_id != '') {
															$sql3 = oci_parse($conn, "select name from divisions where id=$division_id and is_deleted=0");
															$res3 = oci_execute($sql3);
															$row3 = oci_fetch_row($sql3);
															if ($row3[0] != '') {
																$division = $row3[0];
															}
														} else {
															$division = '';
														}
													} else {
														$salesarea = '';
														$division = '';
													}
													//$salesarea = '';
													//$division = '';


													/////////////////////////////////////////////////////////
													// get number_of_visits for this station
													/////////////////////////////////////////////////////////
													$station_status = $row['STATUS'];
													if ($station_status == 'UC') {
														$inspection_table  = 'ucnvro_inspections';
													} elseif (empty($station_status)) {
														$inspection_table  = 'fir_inspections';
													}

													$number_of_visits = 0;
													$sql2 = oci_parse($conn, "select count(*) as number_of_visits from  $inspection_table where station_id = $row_userstation[0]  and inspection_date >= add_months(sysdate, -6) and is_deleted = 0 and is_blocked = 0");
													$res2 = oci_execute($sql2);
													$number_of_visits = oci_fetch_row($sql2);
													$number_of_visits = $number_of_visits[0];
													/////////////////////////////////////////////////////////												


											?>
													<tr>
														<td><input class="stationId" type="checkbox" name="table_checkbox" value="<?php echo $row[0]; ?>"></td>
														<td><?php echo $row[1]; ?></td>
														<td><?php echo $row[2]; ?></td>
														<td><?php echo $row[10]; ?></td>
														<td><?php echo $row[5]; ?></td>
														<td><?php echo $division; ?></td>
														<td><?php echo $salesarea; ?></td>
														<td><?php echo $row[3]; ?></td>
														<td><?php echo $row[4]; ?></td>
														<?php
														if ($issuperadmin != 1 && $role != 'Retail Construction Admin') { ?>
															<td><?php echo $row[9]; ?></td>
														<?php  } ?>
														<td><?php echo $cw_start_date; ?></td>
														<td><?php echo $number_of_visits; ?></td>
														<td>
															<?php
															if ($station_status == 'UC') {
																echo $overall_progress_percentage;
															}
															?>
														</td>
														<td>
															<?php
															if ($issuperadmin == 1 || $role_id == 74 || $role == 'Retail Construction Admin') {
																if ($row['SEND_TO_QA'] == 0) { ?>
																	<button class="btn btn-warning" title="Edit" onclick="edit(<?php echo $row[0]; ?>)"><span class="glyphicon glyphicon-edit"></span></button>
																	<button class="btn btn-warning" title="Deactivate" onclick="deactivate(<?php echo $row[0]; ?>)"><span class="glyphicon glyphicon-ban-circle"></span></button>
															<?php
																}
															}
															?>

															<?php if ($issuperadmin == 1) { ?>


																<?php
																if ($row['SEND_TO_QA'] == 0) { ?>

																	<button class="btn btn-danger" title="Remove" onclick="remove(<?php echo $row[0]; ?>)"><span class="glyphicon glyphicon-remove"></span></button>
																	<button class="btn btn-success" title="Add Tank" onclick="tank(<?php echo $row[0]; ?>)">+ Tank</button>
																<?php } ?>
																<button class="btn btn-primary" onclick="tanks(<?php echo $row[0]; ?>)">Tanks</button>
																<button class="btn btn-success" onclick="station_detail_page(<?php echo $row[0]; ?>)">Details</button>
																<?php
																if ($row['SEND_TO_QA'] == 1) { ?>
																	<button class="btn btn-primary" title="Sent to QA" disabled>Sent to QA</button>
																<?php
																} else { ?>
																	<button class="btn btn-primary" title="Sent to QA" onclick="send_to_qa(<?php echo $row[0]; ?>)">Send to QA</button>
																<?php } ?>

															<?php
															} ?>

															<?php if ($role_id == 74) { ?>
																<?php if ($row['SEND_TO_QA'] == 1) { ?>
																	<button class="btn btn-primary" title="Sent to QA" disabled>Sent to QA</button>
																	<button class="btn btn-success" onclick="station_detail_page(<?php echo $row[0]; ?>)">Details</button>
																<?php } else { ?>
																	<button class="btn btn-primary" title="Send to QA" onclick="send_to_qa(<?php echo $row[0]; ?>)">Send to QA</button>
																	<button class="btn btn-success" onclick="station_detail_page(<?php echo $row[0]; ?>)">Details</button>
																<?php } ?>
															<?php } ?>
														</td>
													</tr>
											<?php }
											} ?>
										</tbody>
										<!--
                <tfoot>
                <tr>
                  <th>Rendering engine</th>
                  <th>Browser</th>
                  <th>Platform(s)</th>
                  <th>Engine version</th>
                  <th>CSS grade</th>
                </tr>
                </tfoot>-->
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
		<div id="add_tank_modal" class="modal fade" role="dialog">
			<div class="modal-dialog">

				<!-- Modal content-->
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal">&times;</button>
						<center>
							<h3 class="modal-title">Add Tank</h3>
						</center>
					</div>
					<div class="modal-body">
						<?php
						$sql1 = oci_parse($conn, "select id,name from (select id,name from products where is_deleted=0 order by id asc)");
						$res1 = oci_execute($sql1);
						?>
						<div class="form-group">
							<label>Tank Name</label>
							<input type="text" class="form-control" id="tank_name" placeholder="Enter Tank Name" style="width:50%">
						</div>
						<div class="form-group">
							<label>Opening Balance</label>
							<input type="number" class="form-control" id="opening_balance" style="width:30%">
						</div>
						<div class="form-group">
							<label>Product</label>
							<select class="form-control" id="tank_product" style="width:30%">
								<option value="0">Select</option>
								<?php
								while ($row1 = oci_fetch_row($sql1)) { ?>
									<option value="<?php echo $row1[0]; ?>"><?php echo $row1[1]; ?></option>
								<?php } ?>
							</select>
						</div>
						<div class="form-group">
							<label>Unit</label>
							<select class="form-control" id="tank_unit" style="width:30%">
								<option value="0">Select</option>
								<option value="ltr">ltr</option>
								<option value="mm">mm</option>
							</select>
						</div>
						<div class="form-group">
							<label>Current Reading</label>
							<input type="number" class="form-control" id="current_reading" style="width:30%">
						</div>
						<div class="form-group">
							<label>Maximum Quantity</label>
							<input type="number" class="form-control" id="max_quantity" style="width:30%">
						</div>
					</div>
					<div class="modal-footer">
						<button class="btn btn-primary" onclick="add_tank()">Submit</button>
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
	<?php
	unset($_SESSION["main_station"]);
	unset($_SESSION["stations"]);
	?>

	<script>
		$(function() {
			$('#example1').DataTable()
			$('#example2').DataTable({
				'paging': true,
				'lengthChange': false,
				'searching': false,
				'ordering': true,
				'info': true,
				'autoWidth': true
			})
		})

		function add_station() {
			window.location.href = "add_station.php";
		}

		function tank(id) {
			$.post("post_station.php", {
				id: id
			}, function(x) {
				if (x == 'Success') {
					$("#add_tank_modal").modal();
				}
			});
		}

		function add_tank() {
			var tank_name = document.getElementById("tank_name").value;
			var opening_balance = document.getElementById("opening_balance").value;
			var tank_product = document.getElementById("tank_product").value;
			var tank_unit = document.getElementById("tank_unit").value;
			var current_reading = document.getElementById("current_reading").value;
			var max_quantity = document.getElementById("max_quantity").value;

			if (tank_name == '' || opening_balance == '' || tank_product == '' || tank_unit == '' || current_reading == '' || max_quantity == '') {
				alert("Please fill the empty fields");
			} else {
				$.post("../db/add_tank.php", {
					tank_name: tank_name,
					opening_balance: opening_balance,
					tank_product: tank_product,
					tank_unit: tank_unit,
					current_reading: current_reading,
					max_quantity: max_quantity
				}, function(x) {
					//alert(x);
					if (x == 'Success') {
						//alert("Tank added successfully");
						//location.reload();
						$('#add_tank_modal').modal('toggle');
					} else {
						alert("Tank already exists. Please enter again...");
					}
				});
			}
		}

		function edit(id) {
			//alert(id);
			$.post("post_station.php", {
				id: id
			}, function(x) {
				if (x == 'Success') {
					window.location.href = "edit_station.php?station_id=" + id;
				}
			});
		}

		function remove(id) {
			//alert(id);

			if (!confirm("Are you sure you want to delete this station?")) {
				return false;
			}

			$.post("../db/delete_stations.php", {
				id: id
			}, function(x) {
				if (x == 'Success') {
					//alert("Station deleted successfully");
					location.reload();
				}
			});
		}

		function tanks(id) {
			$.post("post_station.php", {
				id: id
			}, function(x) {
				if (x == 'Success') {
					window.open('tanks.php?station_id=' + id, '_blank');
					//window.location = 'tanks.php?station_id='+id;
				}
			});
		}

		function send_to_qa(id) {
			//alert(id);

			if (!confirm("Are you sure you want to sent this station to QA? You can't update after that")) {
				return false;
			}

			$.post("../db/send_to_qa_station.php", {
				id: id
			}, function(x) {
				if (x == 'Success') {
					//alert("Station deleted successfully");
					location.reload();
				}
			});
		}


		function station_detail_page(id) {
			window.open('station_detail_page.php?station_id=' + id, '_blank');
		}


		function deactivate(id) {
			if (!confirm("Are you sure you want to deactivate this station?")) {
				return false;
			}
			$.post("../db/deactivate_station.php", {
				id: id
			}, function(x) {
				if (x == 'Success') {
					location.reload();
				}
			});
		}

		function Delete() {

			if (!confirm("Are you sure you want to delete the station?")) {
				return false;
			}


			var listTable = $('#example1').dataTable();
			var rowcollection = listTable.$("input[name='table_checkbox']:checked", {
				"page": "all"
			});

			rowcollection.each(function(index, elem) {
				value = $(elem).val();
				$.post("../db/delete_stations.php", {
					id: value
				}, function(x) {

					location.reload();
				});
			});

		}

		function export_stations() {


			var searchWord = $('input[type="search"]').val();

			//getting all the checked boxes values present in the table
			var checklist = new Array();
			var listTable = $('#example1').dataTable();
			var rowcollection = listTable.$("input[name='table_checkbox']:checked", {
				"page": "all"
			});

			rowcollection.each(function(index, elem) {
				checklist.push($(elem).val());
			});




			if (searchWord != '') {

				//if item is searched and checkbox filter is applied
				if (checklist.length > 0) {
					window.location.href = "export_stations.php?searchWord=" + checklist;
				}
				//if item is only searched
				else {
					var searchlist = new Array();
					var searchTable = $('#example1').DataTable();
					var searchedcollection = searchTable.$("input[name='table_checkbox']", {
						"filter": "applied"
					});

					searchedcollection.each(function(index, elem) {
						searchlist.push($(elem).val());
					});

					window.location.href = "export_stations.php?searchWord=" + searchlist;
				}
			} else if (searchWord == '' && checklist.length > 0) {
				window.location.href = "export_stations.php?searchWord=" + checklist;
			} else {
				window.location.href = "export_stations.php";
			}

		}

		function import_stations() {
			window.location.href = "import_stations.php";
		}
	</script>
</body>

</html>