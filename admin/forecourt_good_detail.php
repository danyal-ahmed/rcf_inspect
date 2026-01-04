<?php 
require_once(dirname(__FILE__).'/header/header_session.php');


$role_id = $_SESSION['role_id'];

$inspection_id = $_GET['inspection_id'];
$station       = $_GET['station_name'];
$outlet        = $_GET['outlet_code'];
$division      = $_GET['div_name'];
$sales_area    = $_GET['sales_area'];
$date = $_GET['date'];
$time = $_GET['time'];
$user = $_GET['user'];

//$db = "(DESCRIPTION=(ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = 172.16.4.197)(PORT = 1521)))(CONNECT_DATA=(SID=ORA11G)))" ;
$db = "//172.16.28.29:1521/ORA11G";
if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}


$qry = "Select * from forecourtdata where inspection_id =" . $inspection_id ;
$sql = oci_parse($conn,$qry);
$res = oci_execute($sql);
$row = oci_fetch_row($sql);

?>
<!DOCTYPE html>
<html>
<head>
	<?php require_once(dirname(__FILE__).'/includes/datatables_include.php');?>
</head>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <?php require_once(dirname(__FILE__).'/header/header.php');?>	

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	<!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        FORECOURT SURVEY
	<small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">FORECOURT Survey</li>
      </ol>
    </section>
    <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">
		
          <div class="box">
            <div class="box-body">
			<br>
			<div class="col-md-4">
			<b>Outlet Code:</b> <?php echo $outlet; ?>
			</div>
			<div class="col-md-4">
			<b>Station:</b> <?php echo $station; ?>
			</div>
			<div class="col-md-4">
			<b>Date:</b> <?php echo $date.' '.$time; ?>
			</div>
			<br><br>
			<div class="col-md-4">
			<b>Sales Officer:</b> <?php echo $user; ?>
			</div>
			<div class="col-md-4">
			<b>Division:</b> <?php echo $division; ?>
			</div>
			<div class="col-md-4">
			<b>Sales Area:</b> <?php echo $sales_area; ?>
			</div>
			<br><br>
			<div class="table-responsive">
              <table id="hse_details" class="table table-bordered table-striped">
                <thead>
                <tr>
                  <th>FORECOURT Survey</th>
                  <th>Result</th>
                </tr>
                </thead>
                <tbody id="hseSafeSurvey">
					<tr>
						<td>Forecourt area is clean in all aspects</td>
						<td><?php if ($row[1] == 0) { echo 'No'; } elseif ($row[1] == 1) { echo 'Yes'; } elseif ($row[1] == 2) { echo 'N/A'; } ?></td>
					</tr>
					<tr>
						<td>All the dispensing units are functioning properly</td>
						<td><?php if ($row[2] == 0) { echo 'No'; } elseif ($row[1] == 1) { echo 'Yes'; } elseif ($row[1] == 2) { echo 'N/A'; } ?></td>
					</tr>
					<tr>
						<td>All signage and lighting are in proper order</td>
						<td><?php if ($row[3] == 0) { echo 'No'; } elseif ($row[1] == 1) { echo 'Yes'; } elseif ($row[1] == 2) { echo 'N/A'; } ?></td>
					</tr>
					<tr>
						<td>Lubricants are available and properly displayed on clean lubricant racks</td>
						<td><?php if ($row[4] == 0) { echo 'No'; } elseif ($row[1] == 1) { echo 'Yes'; } elseif ($row[1] == 2) { echo 'N/A'; } ?></td>
					</tr>
					<tr>
						<td>Meter reading is shown to the customers before and after fuel dispensing</td>
						<td><?php if ($row[5] == 0) { echo 'No'; } elseif ($row[1] == 1) { echo 'Yes'; } elseif ($row[1] == 2) { echo 'N/A'; } ?></td>
					</tr>
					<tr>
						<td>Wind screen cleaning service is provided to the customers at all times</td>
						<td><?php if ($row[6] == 0) { echo 'No'; } elseif ($row[1] == 1) { echo 'Yes'; } elseif ($row[1] == 2) { echo 'N/A'; } ?></td>
					</tr>
					<tr>
						<td>Quick oil change canopy is operative</td>
						<td><?php if ($row[7] == 0) { echo 'No'; } elseif ($row[1] == 1) { echo 'Yes'; } elseif ($row[1] == 2) { echo 'N/A'; } ?></td>
					</tr>
					<tr>
						<td>Only PSO lubricant is sold and changed at the station</td>
						<td><?php if ($row[8] == 0) { echo 'No'; } elseif ($row[1] == 1) { echo 'Yes'; } elseif ($row[1] == 2) { echo 'N/A'; } ?></td>
					</tr>
					<tr>
						<td>All the fuel prices on the dispensing units and price signage on monolith are updated and clearly visible to the customers</td>
						<td><?php if ($row[9] == 0) { echo 'No'; } elseif ($row[1] == 1) { echo 'Yes'; } elseif ($row[1] == 2) { echo 'N/A'; } ?></td>
					</tr>
					<tr>
						<td>Dust bins are available and in proper condition</td>
						<td><?php if ($row[10] == 0) { echo 'No'; } elseif ($row[1] == 1) { echo 'Yes'; } elseif ($row[1] == 2) { echo 'N/A'; } ?></td>
					</tr>
					<tr>
						<td>All the attendants and staff members are in clean and proper uniform</td>
						<td><?php if ($row[11] == 0) { echo 'No'; } elseif ($row[1] == 1) { echo 'Yes'; } elseif ($row[1] == 2) { echo 'N/A'; } ?></td>
					</tr>
					<tr>
						<td>Slogans wall is in presentable condition</td>
						<td><?php if ($row[12] == 0) { echo 'No'; } elseif ($row[1] == 1) { echo 'Yes'; } elseif ($row[1] == 2) { echo 'N/A'; } ?></td>
					</tr>
					<tr>
						<td>Clean drinking water is available at the outlet</td>
						<td><?php if ($row[13] == 0) { echo 'No'; } elseif ($row[1] == 1) { echo 'Yes'; } elseif ($row[1] == 2) { echo 'N/A'; } ?></td>
					</tr>
					<tr>
						<td>Copy of explosive license or valid copy of paid challan is available and displayed in the sales room</td>
						<td><?php if ($row[14] == 0) { echo 'No'; } elseif ($row[1] == 1) { echo 'Yes'; } elseif ($row[1] == 2) { echo 'N/A'; } ?></td>
					</tr>
                </tbody>
               
              </table>
			  </div>
			  <div class="col-md-12">
				<b>Forecourt Comment</b>			
				<input type="text" class="form-control" value="<?php echo $row[15]; ?>" readonly>
			  </div>
            </div
			
			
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
  <?php require_once(dirname(__FILE__).'/sidebar/sidebar.php');?>
  
  <?php require_once(dirname(__FILE__).'/footer/footer.php');?>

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
 
?>
<script>
  $(function () {
    $('#example1').DataTable()
    $('#example2').DataTable({
      'paging'      : true,
      'lengthChange': false,
      'searching'   : false,
      'ordering'    : true,
      'info'        : true,
      'autoWidth'   : false
    })
  })
     
    
</script>
</body>
</html>
