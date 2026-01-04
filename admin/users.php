<?php
require_once(dirname(__FILE__) . '/header/header_session.php');
$_SESSION['main_user'] = 'main_user';
$_SESSION['users'] = 'users';

$role_id = $_SESSION['role_id'];

$db = "//172.16.28.29:1521/ORA11G";

if ($conn = oci_connect('Inspection', 'DBadmin54321', $db)) {
	$user_id = $_SESSION['user_id'];
	$role = $_SESSION['role'];
	$issuperadmin = $_SESSION['issuperadmin'];
	$isadmin = $_SESSION['isadmin'];

	$sql_id = oci_parse($conn, "select max(id) from logs");
	$res_id = oci_execute($sql_id);
	$row_id = oci_fetch_row($sql_id);
	$id = $row_id[0] + 1;

	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'View Users',:user_id,CURRENT_TIMESTAMP,0,'Users')");
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs);
} else {
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

if ($issuperadmin == 1) {
	$sql = oci_parse($conn, "select * from users where is_deleted=0 and deactivate_status=0 order by id desc");
	$res = oci_execute($sql);
} else if ($isadmin == 1) {
	$sql = oci_parse($conn, "select u.* from users u,departments d where u.department_id=d.department_id and 
	d.department_name='RCF' and u.is_deleted=0 and u.deactivate_status=0 order by u.id desc");
	$res = oci_execute($sql);
} else {
	$sql = oci_parse($conn, "select distinct u.* from users u, user_division ud where u.id = ud.user_id and u.is_deleted=0 
	and u.deactivate_status=0 and ud.is_deleted=0 and ud.division_id in (select distinct division_id from user_division 
	where user_id=$user_id and is_deleted=0) order by u.id desc");
	$res = oci_execute($sql);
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
					Users
					<small></small>
				</h1>
				<ol class="breadcrumb">
					<li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
					<li><a href="#">Users</a></li>
					<li class="active">Users</li>
				</ol>
			</section>
			<div style="padding-left:12px;padding-top:10px">
				<?php
				if ($issuperadmin == 1 || $isadmin == 1 || $role == 'Zonal Manager') { ?>
					<button class="btn btn-success topBtn" onclick="add_user()"><span class="glyphicon glyphicon-plus"></span> Add User</button>
					<button class="btn btn-success topBtn" onclick="import_users()">Import Users</button>
					<?php if ($issuperadmin == 1) { ?>
					<button class="btn btn-danger topBtn" onclick="Delete()">Delete Users</button>
					<?php } ?>
					<button class="btn btn-success topBtn" onclick="export_users()">Export Users</button>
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
												<th>User Name</th>
												<th>User ID</th>
												<th>Last Login Timestamp</th>
												<th>Location</th>
												<th>Contact</th>
												<th>Role</th>
												<th width="10%">Sales Area</th>
												<th>Division</th>
												<th width="25%">Action</th>
											</tr>
										</thead>
										<tbody>
											<?php
											while ($row = oci_fetch_array($sql)) {
												if ($row['ROLE_ID'] != '') {
													$sql1 = oci_parse($conn, "select role from roles where id=$row[ROLE_ID] and is_deleted=0");
													$res1 = oci_execute($sql1);
													$row1 = oci_fetch_row($sql1);
													$roleid = $row1[0];
												} else {
													$roleid = '';
												}
												$sql_logs = oci_parse($conn, "select date_time from mobile_logs where user_id=$row[ID] and is_deleted=0");
												$res_logs = oci_execute($sql_logs);
												$row_logs = oci_fetch_row($sql_logs);
												$str = (explode(" ", $row_logs[0]));
												$date = date('Y-m-d', strtotime($str[0]));

												$time = (explode(".", $str[1]));
												if (count($time) > 1) {
													$datetime = $date . " " . $time[0] . ":" . $time[1];
												} else {
													$datetime = $date . " " . $str[1];
												}
												$login_time = $datetime;

												$sql1 = oci_parse($conn, "Select address from userlocation where id=$row[ID]");
												$res1 = oci_execute($sql1);
												$row1 = oci_fetch_row($sql1);

												$sql2 = oci_parse($conn, "select distinct su.salesarea_id,s.name from salesarea_user su, sales_areas s where su.salesarea_id = s.id and su.user_id = $row[ID] and su.is_deleted=0 and s.is_deleted=0 and s.deactivate_status=0");
												$res2 = oci_execute($sql2);

												$sql3 = oci_parse($conn, "select distinct ud.division_id,d.name from user_division ud, divisions d where ud.division_id = d.id and ud.user_id = $row[ID] and ud.is_deleted=0 and d.is_deleted=0");
												$res3 = oci_execute($sql3);

											?>
												<tr>
													<td><input class="userId" type="checkbox" name="table_checkbox" value="<?php echo $row[0]; ?>"></td>
													<td><?php echo $row['FULL_NAME']; ?></td>
													<td><?php echo $row['USER_NAME']; ?></td>
													<td><?php echo $login_time; ?></td>
													<td><?php echo $row1[0]; ?></td>
													<td><?php echo $row['CONTACT']; ?></td>
													<td><?php echo $roleid; ?></td>
													<td><?php while ($row2 = oci_fetch_array($sql2)) {
															echo $row2['NAME'] . "<br>";
														} ?></td>
													<td><?php while ($row3 = oci_fetch_array($sql3)) {
															echo $row3['NAME'] . "<br>";
														} ?></td>
													<!--<td><?php if ($row['DEACTIVATE_STATUS'] == 0) {
																echo "Activated";
															} else if ($row['DEACTIVATE_STATUS'] == 1) {
																echo "Deactivated";
															} ?></td>-->
													<td>
														<?php if ($issuperadmin == 1 || $isadmin == 1 || $role == 'Zonal Manager') { ?>
															<button class="btn btn-warning" onclick="edit(<?php echo $row[0]; ?>)"><span class="glyphicon glyphicon-edit"></span></button>
															<?php if ($row['DEACTIVATE_STATUS'] == 0) { ?>
																<button class="btn btn-warning" onclick="deactivate('<?php echo $row[0]; ?>','<?php echo $user_id; ?>')">Deactivate</button>
															<?php
															} else if ($row['DEACTIVATE_STATUS'] == 1) { ?>
																<button class="btn btn-primary" onclick="activate(<?php echo $row[0]; ?>)">Activate</button><?php } ?>
															<?php if ($row['USER_MODE'] == 'Online') { ?>
																<button class="btn btn-success" onclick="offline('<?php echo $row[0]; ?>','<?php echo $user_id; ?>')">Online</button>
															<?php
															} else if ($row['USER_MODE'] == 'Offline') { ?>
																<button class="btn btn-info" onclick="online('<?php echo $row[0]; ?>','<?php echo $user_id; ?>')">Offline</button><?php }
																																											}
																																											if ($issuperadmin == 1 && $isadmin == 0) { ?>
															<button class="btn btn-danger" onclick="remove(<?php echo $row[0]; ?>)"><span class="glyphicon glyphicon-remove"></span></button><?php } ?>
													</td>

												</tr>
											<?php } ?>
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
	unset($_SESSION["main_user"]);
	unset($_SESSION["users"]);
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
				'autoWidth': false
			})
		})

		function add_user() {
			//window.open('add_user.php', '_blank');
			window.location.href = "add_user.php";
		}

		function edit(id) {
			//alert(id);
			$.post("post_user.php", {
				id: id
			}, function(x) {
				if (x == 'Success') {
					window.location.href = "edit_user.php?user_id=" + id;
				}
			});
		}

		function remove(id) {
			//alert(id);
			$.post("../db/delete_users.php", {
				id: id
			}, function(x) {
				if (x == 'Success') {
					//alert("User deleted successfully");	
					location.reload();
				}
			});
		}

		function deactivate(id, user_id) {
			$.post("../db/deactivate_user.php", {
				id: id,
				user_id: user_id
			}, function(x) {
				if (x == 'Success') {
					//alert("User deactivated successfully");
					location.reload();
				}
			});
		}

		function activate(id) {
			$.post("../db/activate_user.php", {
				id: id
			}, function(x) {
				if (x == 'Success') {
					//alert("User deactivated successfully");
					location.reload();
				}
			});
		}

		function offline(id, user_id) {
			$.post("../db/offline_user.php", {
				id: id,
				user_id: user_id
			}, function(x) {
				if (x == 'Success') {
					location.reload();
				}
			});
		}

		function online(id, user_id) {
			$.post("../db/online_user.php", {
				id: id,
				user_id: user_id
			}, function(x) {
				if (x == 'Success') {
					location.reload();
				}
			});
		}

		function import_users() {
			window.location.href = "import_users.php";
		}

		function export_users() {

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
					window.location.href = "export_users.php?searchWord=" + checklist;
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

					window.location.href = "export_users.php?searchWord=" + searchlist;
				}
			} else if (searchWord == '' && checklist.length > 0) {
				window.location.href = "export_users.php?searchWord=" + checklist;
			} else {
				window.location.href = "export_users.php";
			}

		}

		function Delete() {

			var listTable = $('#example1').dataTable();
			var rowcollection = listTable.$("input[name='table_checkbox']:checked", {
				"page": "all"
			});

			rowcollection.each(function(index, elem) {
				value = $(elem).val();
				$.post("../db/delete_users.php", {
					id: value
				}, function(x) {
					location.reload();
				});

			});

		}
	</script>
</body>

</html>