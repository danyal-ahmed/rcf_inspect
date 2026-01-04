<?php 
require_once(dirname(__FILE__).'/header/header_session.php');


$role_id = $_SESSION['role_id'];

$inspection_id = $_REQUEST['inspection_id'];
$station       = $_REQUEST['station_name'];
$outlet        = $_REQUEST['outlet_code'];
$division      = $_REQUEST['div_name'];
$sales_area    = $_REQUEST['sales_area'];
$date    = $_GET['date'];
$time    = $_GET['time'];
$user    = $_GET['user'];

$db = "//172.16.28.29:1521/ORA11G";
if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}


$qry = "Select * from hsedata where inspection_id =" . $inspection_id ;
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
        HSE SURVEY 
	<small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">HSE Survey</li>
      </ol>
    </section>
    <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">
		
          <div class="box">
		    <!--<br>
		    <div class="row" style="color:#000;font-weight:bold; padding-left:10px;">
				<div class="col-md-3">Outlet Code :  <?php echo $outlet; ?></div>
				<div class="col-md-3"> Station Name : <?php echo $station; ?> </div>
				<div class="col-md-3"> Division : <?php echo $division;?> </div>
				<div class="col-md-3"> Sales Area : <?php echo $sales_area; ?> </div>
		    </div>-->
            <!-- /.box-header -->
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
                  <th>HSE Survey</th>
                  <th>Result</th>
                </tr>
                </thead>
                <tbody id=="hseSafeSurvey">
					<tr>
						<td>3kg CO2. fire extinguisher with valid expiry is available for electrical room/ Diesel Generator Set</td>
						<td><?php if ($row[1] == 0) { echo 'No'; } elseif ($row[1] == 1) { echo 'Yes'; } elseif ($row[1] == 2) { echo 'N/A'; } ?></td>
					</tr>
					<tr>
						<td>50kg DCP trolley with valid expiry is properly placed in tank area</td>
						<td><?php if ($row[2] == 0) { echo 'No'; } elseif ($row[1] == 1) { echo 'Yes'; } elseif ($row[1] == 2) { echo 'N/A'; } ?></td>
					</tr>
					<tr>
						<td>6kg DCP fire extinguisher with valid expiry is available and properly pressurized</td>
						<td><?php if ($row[3] == 0) { echo 'No'; } elseif ($row[1] == 1) { echo 'Yes'; } elseif ($row[1] == 2) { echo 'N/A'; } ?></td>
					</tr>
					<tr>
						<td>Earthing is properly done to all necessary equipments</td>
						<td><?php if ($row[4] == 0) { echo 'No'; } elseif ($row[1] == 1) { echo 'Yes'; } elseif ($row[1] == 2) { echo 'N/A'; } ?></td>
					</tr>
					<tr>
						<td>All wiring is properly covered and there are no loose or open wires</td>
						<td><?php if ($row[5] == 0) { echo 'No'; } elseif ($row[1] == 1) { echo 'Yes'; } elseif ($row[1] == 2) { echo 'N/A'; } ?></td>
					</tr>
					<tr>
						<td>Gas leakage detection system at CNG section is available and working</td>
						<td><?php if ($row[6] == 0) { echo 'No'; } elseif ($row[1] == 1) { echo 'Yes'; } elseif ($row[1] == 2) { echo 'N/A'; } ?></td>
					</tr>
					<tr>
						<td>The following signs are clearly visible and properly placed at island or canopy columns, No smoking, Swith- Off Engine, Switch- Off Mobile</td>
						<td><?php if ($row[7] == 0) { echo 'No'; } elseif ($row[1] == 1) { echo 'Yes'; } elseif ($row[1] == 2) { echo 'N/A'; } ?></td>
					</tr>
					<tr>
						<td>Compressors duly covered with protective guards</td>
						<td><?php if ($row[8] == 0) { echo 'No'; } elseif ($row[1] == 1) { echo 'Yes'; } elseif ($row[1] == 2) { echo 'N/A'; } ?></td>
					</tr>
					<tr>
						<td>Bonding cable is properly intact and working</td>
						<td><?php if ($row[9] == 0) { echo 'No'; } elseif ($row[1] == 1) { echo 'Yes'; } elseif ($row[1] == 2) { echo 'N/A'; } ?></td>
					</tr>
					<tr>
						<td>Sufficent sand buckets are available filled with clean and dry sand</td>
						<td><?php if ($row[10] == 0) { echo 'No'; } elseif ($row[1] == 1) { echo 'Yes'; } elseif ($row[1] == 2) { echo 'N/A'; } ?></td>
					</tr>
					<tr>
						<td>Toilets are clean and properly maintained</td>
						<td><?php if ($row[11] == 0) { echo 'No'; } elseif ($row[1] == 1) { echo 'Yes'; } elseif ($row[1] == 2) { echo 'N/A'; } ?></td>
					</tr>
					<tr>
						<td>The Shop Stop sell any explosive items like lighters, match box</td>
						<td><?php if ($row[12] == 0) { echo 'No'; } elseif ($row[1] == 1) { echo 'Yes'; } elseif ($row[1] == 2) { echo 'N/A'; } ?></td>
					</tr>
					<tr>
						<td>The CNG compressor room is free of any hazardous or unnecessary materials</td>
						<td><?php if ($row[13] == 0) { echo 'No'; } elseif ($row[1] == 1) { echo 'Yes'; } elseif ($row[1] == 2) { echo 'N/A'; } ?></td>
					</tr>
                </tbody>
               
              </table>
			  </div>
			  <div class="col-md-12">
				<b>HSE Comment</b>			
				<input type="text" class="form-control" value="<?php echo $row[14]; ?>" readonly>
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
