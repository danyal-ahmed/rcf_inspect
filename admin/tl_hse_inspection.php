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
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'View TL HSE Inspection Report',:user_id,CURRENT_TIMESTAMP,0,'TL HSE Inspections')");			
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs);
			
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

$inspection_id = $_GET['inspection_id'];
$station_code = $_GET['station_code'];
$loc_code = $_GET['loc_code'];
$inspected_by = $_GET['inspected_by'];
$date = $_GET['date'];
$time = $_GET['time'];

$_SESSION['tl_hse_inspection_id']=$inspection_id;
$_SESSION['tl_hse_station_code']=$station_code;
$_SESSION['tl_hse_loc_code']=$loc_code;
$_SESSION['tl_hse_inspected_by']=$inspected_by;
$_SESSION['tl_hse_date']=$date;
$_SESSION['tl_hse_time']=$time;

$main_date = date('d-m-Y', strtotime($date));
$inspection_type_id = 32;

$sql = oci_parse($conn, "select * from tl_hse where tl_hse_id=$inspection_id");
$res = oci_execute($sql);
$row = oci_fetch_array($sql);

$query = oci_parse($conn, "select image_name from inspection_images where inspection_id = $inspection_id and inspection_type=$inspection_type_id");
$result = oci_execute($query);

$sql_answer_pool = oci_parse($conn, "select * from answer_pool where inspection_id=$inspection_id and inspection_type_id=$inspection_type_id");
$res_answer_pool = oci_execute($sql_answer_pool);

if($station_code!=''){
	$sql1 = oci_parse($conn, "select name from stations where outlet_code='$station_code'");
	$res1 = oci_execute($sql1);
	$row1 = oci_fetch_row($sql1);
}else if($loc_code!=''){
	$sql1 = oci_parse($conn, "select STORAGE_LOCATION_NAME from storage_locations where STORAGE_LOCATION_CODE='$loc_code'");
	$res1 = oci_execute($sql1);
	$row1 = oci_fetch_row($sql1);	
}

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
        TL HSE Report</center>
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="tl_hse_inspections.php">TL HSE</a></li>
        <li class="active">Inspection</li>
      </ol>
    </section>
	<div style="padding-left:12px;padding-top:10px">
		<button class="btn btn-primary" onclick="pdf('<?php echo $inspection_id; ?>','<?php echo $station_code; ?>','<?php echo $loc_code; ?>','<?php echo $inspected_by; ?>','<?php echo $date; ?>','<?php echo $time; ?>')">Export to PDF</button>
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
			<b>Date of Calibration by SGS:</b> <?php echo $row['CALIBRATION_DATE']; ?>
			</div>
			<div class="col-md-4">
			<b>Contractor Name:</b> <?php echo $row['CONTRACTOR_NAME']; ?>
			</div>
			<div class="col-md-4">
			<b>Driver Name:</b> <?php echo $row['DRIVER_NAME']; ?>
			</div>
			<br><br>
			<div class="col-md-4">
			<b>Driver CNIC:</b> <?php echo $row['DRIVER_CNIC']; ?>
			</div>
			<div class="col-md-4">
			<b>Tank Lorry Reg no:</b> <?php echo $row['TL_REG_NUM']; ?>
			</div>
			<div class="col-md-4">
			<b>Location:</b> <?php echo $row1[0]; ?>
			</div>
			<br><br>
			<div class="col-md-4">
			<b>Region:</b> <?php echo $row['REGION']; ?>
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
				<th colspan="9">General Information</th>
				</tr>
				</thead>
				<thead>
				<tr>
				  <th>Question</th>
                  <th>Answer</th>
                </tr>
                </thead>
                <tbody>
				<?php
				while($row_answer_pool = oci_fetch_array($sql_answer_pool)){ 
				
					$sql_answers = oci_parse($conn, "select q.question_name,a.answer_value from general_questions q, answers a where a.general_question_id=q.general_question_id and a.answer_pool_id = $row_answer_pool[ANSWER_POOL_ID]");
					$res_answers = oci_execute($sql_answers);
					while($row_answers = oci_fetch_row($sql_answers)){
				?>
                <tr>
				  <td><?php echo $row_answers[0]; ?></td>
                  <td><?php echo $row_answers[1]; ?></td>
                </tr>
                <?php } } ?>
                </tbody>
			   </table>
			</div>
			  
			<b>Remarks:</b>&nbsp;&nbsp;<?php echo $row1['REMARKS']; ?>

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
				<tr>
				<td><b>Attachment</b></td>
				<td><?php while($row = oci_fetch_array($query))
				{	
					$src =  '../../hse_files/images/inspection_images/'.$row[0];
					echo "<a href='".$src."' target='_blank'><img style='height:100px; width:100px; border:1px solid #D7D7D7;' src='".$src."' /></a>";
					echo "&nbsp;&nbsp;&nbsp;";
				} ?></td>
				</tr>
                </tbody>
              </table>
			</div>

			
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
	window.location.href="tl_hse_inspection_excel.php"; 
 }
 
 function pdf(id,station_code,loc_code,inspected_by,date,time){
	window.open('tl_hse_inspection_pdf.php?inspection_id='+id+'&station_code='+station_code+'&loc_code='+loc_code+'&inspected_by='+inspected_by+'&date='+date+'&time='+time, '_blank');
 } 
 function mail(){ 
	var email = document.getElementById('email').value;
	window.open('testmail.php?email='+email,'_blank');	
}
	
</script>
</body>
</html>
