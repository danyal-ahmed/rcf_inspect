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
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'View Tank Lorry Inspection Report',:user_id,CURRENT_TIMESTAMP,0,'Tank Lorry Inspections')");			
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs);
			
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

$inspection_id = $_GET['inspection_id'];
$station = $_GET['station'];
$station_outlet_code = $_GET['station_outlet_code'];
$loc = $_GET['loc'];
$loc_code = $_GET['loc_code'];
$van_reg_num = $_GET['van_reg_num'];
$inspected_by = $_GET['inspected_by'];
$date = $_GET['date'];
$time = $_GET['time'];

$_SESSION['tl_inspection_id']=$inspection_id;
$_SESSION['tl_station']=$station;
$_SESSION['tl_station_outlet_code']=$station_outlet_code;
$_SESSION['tl_loc']=$loc;
$_SESSION['tl_loc_code']=$loc_code;
$_SESSION['tl_van_reg_num']=$van_reg_num;
$_SESSION['tl_inspected_by']=$inspected_by;
$_SESSION['tl_date']=$date;
$_SESSION['tl_time']=$time;

$main_date = date('d-m-Y', strtotime($date));

$sql1 = oci_parse($conn, "select * from tank_lorry_inspections where tank_lorry_inspection_id=$inspection_id");
$res1 = oci_execute($sql1);
$row1 = oci_fetch_array($sql1);

$sql_samples = oci_parse($conn, "select * from tank_lorry_samples where tank_lorry_inspection_id=$inspection_id");
$res_samples = oci_execute($sql_samples);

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
        Tank Lorry Inspection Report</center>
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="tank_lorry_inspections.php">Tank Lorry Inspections</a></li>
        <li class="active">Inspection</li>
      </ol>
    </section>
	<div style="padding-left:12px;padding-top:10px">
		<button class="btn btn-primary" onclick="pdf('<?php echo $inspection_id; ?>','<?php echo $station; ?>','<?php echo $station_outlet_code; ?>','<?php echo $loc; ?>','<?php echo $loc_code; ?>','<?php echo $van_reg_num; ?>','<?php echo $inspected_by; ?>','<?php echo $date; ?>','<?php echo $time; ?>')">Export to PDF</button>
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
			<b>Location Type:</b> <?php echo $row1['LOC_TYPE']; ?>
			</div>
			<div class="col-md-4">
			<b>Outlet Code:</b> <?php if($station_outlet_code==null || $station_outlet_code==0){ 
			echo $loc_code; } else{ echo $station_outlet_code; } ?>
			</div>
			<div class="col-md-4">
			<b>Outlet Name:</b> <?php if($station_outlet_code==null || $station_outlet_code==0){ 
			echo $loc; } else{ echo $station; } ?>
			</div>
			<br><br>
			<div class="col-md-4">
			<b>Van Reg Number:</b> <?php echo $van_reg_num; ?>
			</div>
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
				<th colspan="9">Tank Lorry Samples</th>
				</tr>
				</thead>
				<thead>
				<tr>
                  <th>Test Name</th>
                  <th>Method</th>
				  <th>Product</th>
                  <th>Value</th>
                  <th>Status</th>
                  <th>Is Disabled</th>
                </tr>
                </thead>
                <tbody>
				<?php
				while($row_samples = oci_fetch_array($sql_samples)){ 
					$sql_quality = oci_parse($conn, "select * from quality_test_values where tank_lorry_sample_id = $row_samples[TANK_LORRY_SAMPLE_ID]");
					$res_quality = oci_execute($sql_quality);
					$row_quality = oci_fetch_array($sql_quality);
					
					$sql3 = oci_parse($conn, "select * from van_tests where van_test_id = $row_quality[VAN_TEST_ID] and is_deleted=0");
					$res3 = oci_execute($sql3);
					$row3 = oci_fetch_row($sql3);
					
					$sql4 = oci_parse($conn, "select * from products where id = $row_quality[PRODUCT_ID] and is_deleted=0");
					$res4 = oci_execute($sql4);
					$row4 = oci_fetch_row($sql4);
					
					$date1 = date('d-m-Y', strtotime($date));
					
				?>
                <tr>
				  <td><?php echo $row3[1]; ?></td>
                  <td><?php echo $row3[2]; ?></td>
                  <td><?php echo $row4[1]; ?></td>
                  <td><?php echo $row_quality['TEST_VALUE']; ?></td>
                  <td><?php echo $row_quality['TEST_STATUS']; ?></td>
                  <td><?php if($row_quality['IS_DISABLED']==1){ echo 'Yes'; } else{ echo 'No'; } ?></td>
                </tr>
                <?php } ?>
                </tbody>
				</table>
			  </div>
			  <!--
			  <b>Final Decision:</b>&nbsp;&nbsp;<span style="font-size:16px"><?php echo $row1['QUALITY_FINAL_STATUS']; ?></span>
			  <br><br> -->
			  <b>Remarks:</b>&nbsp;&nbsp;<textarea class='form-control' cols="10" style="margin-top:7px"><?php echo $row1['REMARKS']; ?></textarea>
				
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
	window.location.href="tank_lorry_inspection_excel.php"; 
 }
 
 function pdf(id,station,station_outlet_code,loc,loc_code,van_reg_num,inspected_by,date,time){
	window.open('tank_lorry_inspection_pdf.php?inspection_id='+id+'&station='+station+'&station_outlet_code='+station_outlet_code+'&loc='+loc+'&loc_code='+loc_code+'&van_reg_num='+van_reg_num+'&inspected_by='+inspected_by+'&date='+date+'&time='+time, '_blank');
 } 
 function mail(){ 
	var email = document.getElementById('email').value;
	window.open('testmail.php?email='+email,'_blank');	
}
	
</script>
</body>
</html>
