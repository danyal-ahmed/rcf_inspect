<?php 
require_once(dirname(__FILE__).'/header/header_session.php');

$db = "//172.16.28.29:1521/ORA11G";

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
	$user_id = $_SESSION['user_id'];
	
    $sql_id = oci_parse($conn, "select max(id) from logs");			
	$res_id = oci_execute($sql_id);
	$row_id = oci_fetch_row($sql_id);
	$id = $row_id[0]+1;
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'View Asset Inspection Report',:user_id,CURRENT_TIMESTAMP,0,'Asset Inspections')");			
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs);
			
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

$inspection_id = $_GET['inspection_id'];
$station = $_GET['station'];
$outlet_code = $_GET['outlet_code'];
$inspected_by = $_GET['inspected_by'];
$date = $_GET['date'];
$time = $_GET['time'];

$_SESSION['asset_inspection_id']=$inspection_id;
$_SESSION['asset_station']=$station;
$_SESSION['asset_outlet_code']=$outlet_code;
$_SESSION['asset_inspected_by']=$inspected_by;
$_SESSION['asset_date']=$date;
$_SESSION['asset_time']=$time;

$main_date = date('d-m-Y', strtotime($date));

$sql1 = oci_parse($conn, "select * from asset_inspections where station_asset_inspection_id=$inspection_id");
$res1 = oci_execute($sql1);

$sql_physical_asset = oci_parse($conn, "select * from asset_physical_verification where station_asset_inspection_id=$inspection_id");
$res_physical_asset = oci_execute($sql_physical_asset);
$row_physical_asset = oci_fetch_array($sql_physical_asset);

$count=0;

?>
<!DOCTYPE html>
<html>
<head>
	<?php require_once(dirname(__FILE__).'/includes/datatables_include.php');?>

<style>
.table-bordered td, .table-bordered th,.table{
    border-color: grey !important;
}
</style>

</head>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <?php require_once(dirname(__FILE__).'/header/header.php');?>	

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	<!-- Content Header (Page header) -->
    <section class="content-header">
      <h1><center>
        Asset Inspection Report</center>
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="asset_inspections.php">Asset Inspections</a></li>
        <li class="active">Inspection</li>
      </ol>
    </section>
	<div style="padding-left:12px;padding-top:10px">
		<button class="btn btn-primary" onclick="pdf('<?php echo $inspection_id; ?>','<?php echo $station; ?>','<?php echo $outlet_code; ?>','<?php echo $inspected_by; ?>','<?php echo $date; ?>','<?php echo $time; ?>')">Export to PDF</button>
		<button class="btn btn-success" onclick="excel()">Export to Excel</button>
		<button class="btn btn-info" onclick="send_mail_modal()">Send Mail</button>		
	</div>
<div id="send_mail" class="modal fade" role="dialog">
	  <div class="modal-dialog">

		<!-- Modal content-->
		<div class="modal-content">
		  <div class="modal-header">
			<button type="button" class="close" data-dismiss="modal">&times;</button>
			<center><h3 class="modal-title">Send Mail</h3></center>
		  </div>
		  <div class="modal-body">
			<center>
			<div class="form-group">
			  <label>Email</label>
			  <input type="text" class="form-control" id="email" style="width:50%"></input>
			</div>
			</center>
		  </div>
		  <div class="modal-footer">
			<button class="btn btn-success" onclick="send_mail()" data-dismiss="modal">Send</button>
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
			<div class="col-md-4">
			<b>Outlet Code:</b> <?php echo $outlet_code; ?>
			</div>
			<div class="col-md-4">
			<b>Station Name:</b> <?php echo $station; ?>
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
			  <table class="table table-bordered">
                <thead style="background-color:#2296BF; color:white; font-size:16px">
                <tr>
				<th colspan="9">Asset Verification</th>
				</tr>
				</thead>
				<thead>
				<tr>
				  <th>Asset Name</th>
                  <th>Asset Code</th>
				  <th>Cap Date</th>
                  <th>Aquisition Value</th>
                  <th>Is Present</th>
                  <th>Is Working</th>
                  <th>Master Data Updation</th>
                  <th>Remarks</th>
                </tr>
                </thead>
                <tbody>
				<?php
				while($row1 = oci_fetch_array($sql1)){ 
					$sql4 = oci_parse($conn, "select * from assets where asset_id = $row1[ASSET_ID] and is_deleted=0");
					$res4 = oci_execute($sql4);
					$row4 = oci_fetch_array($sql4);
				?>
                <tr>
				  <td><?php echo $row4['ASSET_NAME']; ?></td>
                  <td><?php echo $row4['ASSET_CODE']; ?></td>
                  <td><?php echo $row4['CAP_DATE']; ?></td>
                  <td><?php echo $row4['AQUISITION_VALUE']; ?></td>
                  <td><?php echo $row1['IS_PRESENT']; ?></td>
                  <td><?php echo $row1['IS_WORKING']; ?></td>
                  <td><?php echo $row1['MASTER_DATA_UPDATION']; ?></td>
                  <td><?php echo $row1['REMARKS']; ?></td>
                </tr>
                <?php } ?>
                </tbody>
				</table>
			  </div>
			  
			  <br><br>
			 
			<?php 
			if($row_physical_asset['ASSET_PHYSICAL_VERIFICATION_ID']!='' || $row_physical_asset['ASSET_PHYSICAL_VERIFICATION_ID']!=null){ ?>
			<div class="table-responsive">
			  <table class="table table-bordered">
                <thead style="background-color:#2296BF; color:white; font-size:16px">
                <tr>
				<th colspan="9">Asset Physical Verification</th>
				</tr>
				</thead>
				<thead>
				<tr>
                  <th>Asset Name</th>
                  <th>Asset Code</th>
				  <th>Asset Type</th>
                  <th>Quantity</th>
                  <th>Asset Location</th>
                  <th>Status</th>
                  <th>Use Status</th>
                </tr>
                </thead>
                <tbody>
				<?php
				$sql_physical_asset = oci_parse($conn, "select * from asset_physical_verification where station_asset_inspection_id=$inspection_id");
				$res_physical_asset = oci_execute($sql_physical_asset);
				while($row_physical_asset = oci_fetch_array($sql_physical_asset)){ 
				?>
                <tr>
				  <td><?php echo $row_physical_asset['ASSET_NAME']; ?></td>
                  <td><?php echo $row_physical_asset['ASSET_CODE']; ?></td>
                  <td><?php echo $row_physical_asset['ASSET_TYPE']; ?></td>
                  <td><?php echo $row_physical_asset['QUANTITY']; ?></td>
                  <td><?php echo $row_physical_asset['ASSET_LOC']; ?></td>
                  <td><?php echo $row_physical_asset['STATUS']; ?></td>
                  <td><?php echo $row_physical_asset['USE_STATUS']; ?></td>
                </tr>
                <?php } ?>
                </tbody>
				</table>
			  </div>
			  <?php } ?>
			  
			  <!--<b>Remarks:</b>&nbsp;&nbsp;<textarea class='form-control' cols="10" style="margin-top:7px"><?php echo $row1['REMARKS']; ?></textarea> -->

			  <!-- //////////////////////////////////////////////////////////////////////////////// -->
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

  function send_mail_modal(){
	$("#send_mail").modal();
 }
 function send_mail(){
	var email = document.getElementById('email').value;
	window.open('emailinspectionreport.php?email='+email,'_blank');
 } 
 function excel(){
	window.location.href="asset_inspection_excel.php"; 
 }
 
 function pdf(id,station,outlet_code,inspected_by,date,time){
	window.open('asset_inspection_pdf.php?inspection_id='+id+'&station='+station+'&outlet_code='+outlet_code+'&inspected_by='+inspected_by+'&date='+date+'&time='+time, '_blank');
 } 
 function mail(){ 
	var email = document.getElementById('email').value;
	window.open('testmail.php?email='+email,'_blank');	
}
	
</script>
</body>
</html>
