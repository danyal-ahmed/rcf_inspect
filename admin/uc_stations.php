<?php
/*
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
*/

require_once(dirname(__FILE__) . '/header/header_session.php');

$_SESSION['main_station']='main_station';
$_SESSION['uc_stations']='uc_stations';

$role_id = $_SESSION['role_id'];

$db = "//172.16.28.29:1521/ORA11G";

if($conn = oci_connect('Inspection', 'DBadmin54321', $db)) {
	$user_id = $_SESSION['user_id'];
	$role = strtoupper($_SESSION['role']);


	$sql_id = oci_parse($conn, "select max(id) from logs");
	$res_id = oci_execute($sql_id);
	$row_id = oci_fetch_row($sql_id);
	$id = $row_id[0] + 1;

	/*
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'View Stations',:user_id,CURRENT_TIMESTAMP,0,'Stations')");
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs);
	*/
} else {
	$err = OCIError();
	echo "Connection failed" . $err["message"];
}


if ($role == 'QA ADMIN' || $role == 'SUPER ADMIN') {
	//$sql_userstation = oci_parse($conn, "select distinct station_id from (select distinct station_id from user_station where is_deleted=0 order by id desc)");
	$sql_userstation = oci_parse($conn, "select id from stations where is_deleted=0 and (name is not null) AND send_to_qa = 1 and status='UC' order by id desc");
	$res_userstation = oci_execute($sql_userstation);
} else {
	//
  $sql_userstation = oci_parse($conn, "SELECT DISTINCT
										id from stations where status='UC' and is_blocked =0 and is_deleted=0 and (name is not null) AND send_to_qa = 1 and id in 

										(
											SELECT DISTINCT
												station_id
											FROM
												user_station
											WHERE
													user_id = $user_id 
												AND is_deleted = 0
											
										)");
	//$sql_userstation = oci_parse($conn, "select distinct station_id from (select distinct station_id from user_station where user_id=$user_id and is_deleted=0 order by id desc)");
	$res_userstation = oci_execute($sql_userstation);
}

?>

<!DOCTYPE html>
<html>

<head>
	<?php require_once(dirname(__FILE__) . '/includes/datatables_include.php'); ?>
	<style>
		.btn-mrg {
			margin-top: 2px;
			margin-left: 1px;
		}

		label.error {
			color: red;
			display: block;
			margin-top: 2px;
		}

		input.error {
			border: 1px solid red;
		}

		#esterick {
			color: red;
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
					UC Stations
					<small></small>
				</h1>
				<ol class="breadcrumb">
					<li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
					<li><a href="#">Stations</a></li>
					<li class="active">UC Stations</li>
				</ol>
			</section>
			<div style="padding-left:12px;padding-top:10px">
				<?php
				$check_role = oci_parse($conn, "select role from roles where id=$role_id");
				$res_check_role = oci_execute($check_role);
				$row_check_role = oci_fetch_array($check_role);
				$role = strtoupper($row_check_role[0]);
				if ($role == 'RETAIL ADMIN' || $role == 'SUPER ADMIN') { ?>
					<?php
				 } ?>
				<?php if ($role == 'RETAIL ADMIN' || $role == 'SUPER ADMIN') { ?>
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
												<?php /*<th></th>*/ ?>
												<th>Station Name</th>
												<th>Retail Outlet Code</th>
												<th>Station Type</th>
												<th>Division</th>
												<th>Sales Area</th>
												<th>Latitude</th>
												<th>Longitude</th>
												<th>Address</th>
												<th>Area Type</th>
												<th>Is Remote</th>
												<th>Send to QA Date</th>
												<th width="20%">Action</th>
											</tr>
										</thead>
										<tbody>
											<?php
											while ($row_userstation = oci_fetch_array($sql_userstation)) {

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
													$is_remote = $row[17];
													if ($is_remote == 1) {
														$is_remote = 'Yes';
													} elseif ($is_remote == 0) {
														$is_remote = 'No';
													} else {
														$is_remote = 'N/A';
													}
											?>
													<tr>
														<?php /*<td><input type="checkbox" name="table_checkbox" value="<?php echo $row[0]; ?>"></td>*/ ?>
														<td><?php echo $row[1]; ?></td>
														<td><?php echo $row[2]; ?></td>
														<td><?php echo $row[5]; ?></td>
														<td><?php echo $division; ?></td>
														<td><?php echo $salesarea; ?></td>
														<td><?php echo $row[3]; ?></td>
														<td><?php echo $row[4]; ?></td>
														<td><?php echo $row[9]; ?></td>
														<td><?php echo $row[16] ? $row[16] : 'N/A'; ?></td>
														<td><?php echo $is_remote ?></td>
														<td><?php echo $row['SEND_TO_QA_DATE'] ?></td>
														<td>
															<?php
															if ($role == 'RETAIL ADMIN' || $role == 'SUPER ADMIN') { ?>

																<?php
																if($row['QA_STATUS'] == 1) { ?>
																	<button class="btn btn-success" disabled>Added</button>
																	<?php
																}
																else { ?>
																	<button class="btn btn-success" onclick="add(<?php echo $row[0]; ?>)">Add</button>
																	<?php 
																}
															}
															?>
														</td>
													</tr>
											<?php }
											} ?>
										</tbody><!--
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

		<!-- Modal for adding new Material -->
		<div class="modal fade" id="add_material_modal" role="dialog" aria-labelledby="addMaterialModalLabel" aria-hidden="true">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<center>
							<h3 class="modal-title" id="addMaterialModalLabel">Add Material Opening Balance</h3>
						</center>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<form id="addNewMaterialForm" action="material_opening_balance.php" method="POST">
						<div class="modal-body">
							<?php
							$materialSql = oci_parse($conn, "select * from material_master where is_deleted=0 ORDER BY id DESC");
							$res1 = oci_execute($materialSql);
							?>

							<input type="hidden" name="station_id" id="station_id">
							<div class="form-group">
								<label for="recipient-name" class="col-form-label">Station Name</label>
								<input disabled type="text" class="form-control station_name" name="station_name" id="station_name">
							</div>
							<div class="form-group">
								<label for="recipient-name" class="col-form-label">Material <span id="esterick">*</span></label>
								<select class="form-control js-select2" id="material_id" name="material_id">
									<option value="">Select</option>
									<?php
									while ($row1 = oci_fetch_assoc($materialSql)) { ?>
										<option value="<?php echo $row1["ID"]; ?>"><?php echo $row1["MATERIAL_GROUP"] . " - " . $row1["MATERIAL_CODE"]; ?></option>
									<?php } ?>
								</select>
							</div>
							<div class="form-group">
								<label class="col-form-label">Opening Balance</label>
								<input type="text" class="form-control" id="material_opening_balance" name="material_opening_balance">
							</div>

						</div>
						<div class="modal-footer">
							<strong style="display:block" id="material-opening-res"></strong>
							<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
							<button type="submit" class="btn btn-primary">Submit</button>
						</div>
					</form>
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
	<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

	<!-- jquery validations -->
	<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.min.js"></script>

	<?php
	unset($_SESSION["main_station"]);
	unset($_SESSION["uc_stations"]);
	?>

	<script>
		$(document).ready(function() {
			$('.js-select2').select2();
			$('.select2-selection').css({
				'border-color': '#ccc',
				'height': '34px',
				'border-radius': '0px',
				'margin-bottom': '12px'
			});
			$('.select2-container').css({
				'width': '100%'
			});
		});
		$(function() {

			$('#example1').DataTable()
			$('#example2').DataTable({
				'paging': true,
				'lengthChange': false,
				'searching': false,
				'ordering': true,
				'info': true,
				'autoWidth': false
			});

			//jquery validations for add material pop up form
			$("#addNewMaterialForm").validate({
				errorClass: "error fail-alert",
				validClass: "valid success-alert",
				rules: {
					material_id: {
						required: true,
					},
					material_opening_balance: {
						digits: true
					}
				}
			});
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

		function addMaterial(id, stationName, outletCode) {
			$("#add_material_modal").modal();
			$("#material-opening-res").html("");
			let stationAndMaterialCode = stationName + " (" + outletCode + ")";
			$('.station_name').val(stationAndMaterialCode);
			$('#station_id').val(id);

		}

		/* attach a submit handler to the form */
		$("#addNewMaterialForm").submit(function(event) {
			//check if form is valid
			if ($('#addNewMaterialForm').valid()) {

				$("#material-opening-res").css("color", "red").html("Please wait!!!");
				/* stop form from submitting normally */
				event.preventDefault();

				/* get the action attribute from the <form action=""> element */
				var frm = $(this);

				$.ajax({
					type: frm.attr('method'),
					url: frm.attr('action'),
					data: frm.serialize(),
					success: function(data) {
						$("#addNewMaterialForm")[0].reset();
						$("#material-opening-res").css("color", "green").html("Saved successfully.")
						setTimeout(() => {
							$("#add_material_modal").modal('hide');
							$("#material-opening-res").html("")
						}, 2000);

					},
					error: function(data) {
						$("#material-opening-res").css("color", "red").html("Something went wrong")
					},
				});
			}

		});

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

		function add(id) {
			//alert(id);
			$.post("post_station.php", {
				id: id
			}, function(x) {
				if (x == 'Success') {
					window.location.href = "add_uc_station.php?station_id=" + id;
				}
			});
		}

		function remove(id) {
			//alert(id);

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

		function Delete() {

			$.each($("input[name='table_checkbox']:checked"), function() {
				value = $(this).val();
				$.post("../db/delete_stations.php", {
					id: value
				}, function(x) {
					location.reload();
				});

			});

		}

		function export_stations() {
			window.location.href = "export_stations.php";
		}

		function import_stations() {
			window.location.href = "import_stations.php";
		}
	</script>
</body>

</html>