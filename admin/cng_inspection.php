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
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'View CNG Inspection Report',:user_id,CURRENT_TIMESTAMP,0,'CNG Inspections')");			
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
$van_reg_num = $_GET['van_reg_num'];
$inspected_by = $_GET['inspected_by'];
$date = $_GET['date'];
$time = $_GET['time'];

$_SESSION['cng_inspection_id']=$inspection_id;
$_SESSION['cng_station']=$station;
$_SESSION['cng_outlet_code']=$outlet_code;
$_SESSION['cng_van_reg_num']=$van_reg_num;
$_SESSION['cng_inspected_by']=$inspected_by;
$_SESSION['cng_date']=$date;
$_SESSION['cng_time']=$time;

$main_date = date('d-m-Y', strtotime($date));

$inspection_type_id = 23;

$sql1 = oci_parse($conn, "select * from cng_inspections where cng_inspection_id=$inspection_id");
$res1 = oci_execute($sql1);
$row1 = oci_fetch_array($sql1);

$sql_answer_pool = oci_parse($conn, "select * from answer_pool where inspection_id=$inspection_id and inspection_type_id=$inspection_type_id");
$res_answer_pool = oci_execute($sql_answer_pool);

$query = oci_parse($conn, "select image_name from inspection_images where inspection_id = $inspection_id and inspection_type=$inspection_type_id");
$result = oci_execute($query);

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
        CNG Inspection Report</center>
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="cng_inspections.php">CNG Inspections</a></li>
        <li class="active">Inspection</li>
      </ol>
    </section>
	<div style="padding-left:12px;padding-top:10px">
		<button class="btn btn-primary" onclick="pdf('<?php echo $inspection_id; ?>','<?php echo $station; ?>','<?php echo $outlet_code; ?>','<?php echo $van_reg_num; ?>','<?php echo $inspected_by; ?>','<?php echo $date; ?>','<?php echo $time; ?>')">Export to Pdf</button>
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
			<div class="col-md-4">
			<b>Van Reg Number:</b> <?php echo $van_reg_num; ?>
			</div>
			<br><br>
			<div class="col-md-4">
			<b>Sales Officer:</b> <?php echo $inspected_by; ?>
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
				<th colspan="9">Safety Concerns</th>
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
			 
			   <!-- //////////////////////////////////////////////////////////////////////////////// -->
			
			<?php 
				$sql_quantity = oci_parse($conn, "select * from cng_quantity_reading where cng_inspection_id=$inspection_id");
				$res_quantity = oci_execute($sql_quantity);
				$row_quantity = oci_fetch_array($sql_quantity);

				$sql_dispenser = oci_parse($conn, "select * from cng_dispenser_readings where cng_quantity_reading_id=$row_quantity[0]");
				$res_dispenser = oci_execute($sql_dispenser);
			?>
			<br><center><h2>CNG QUANTITY TEST</h2></center><br>
				
			<div class="table-responsive">
				&nbsp;<b>Dispensor No:</b>&nbsp;&nbsp;<?php echo $row_quantity['DISPENSER_NUMBER']; ?>
				<br><br>
				
			  <table class="table table-bordered">
                <thead style="background-color:#2296BF; color:white; font-size:16px">
                <tr>
				<th colspan="9">Test Readings</th>
				</tr>
				</thead>
				<thead>
				<tr>
				  <th>Pressure</th>
                  <th>Dispenser Reading</th>
                  <th>Equipment Reading</th>
                </tr>
                </thead>
                <tbody>
				<?php
				while($row_dispenser = oci_fetch_array($sql_dispenser)){ 
					
				?>
                <tr>
                  <td><?php echo $row_dispenser['PRESSURE_BAR']; ?></td>
                  <td><?php echo $row_dispenser['DISPENSER_READING']; ?></td>
                  <td><?php echo $row_dispenser['EQUIPMENT_READING']; ?></td>
                </tr>
                <?php } ?>
                </tbody>
			  </table>
			  
				&nbsp;<b>R2 - R1 (Kg):</b>&nbsp;&nbsp;<?php echo $row_quantity['DIFFERENCE']; ?>
				<br><br>
				&nbsp;<b>Deviation:</b>&nbsp;&nbsp;<?php echo $row_quantity['DEVIATION']; ?>
				<br><br>
				&nbsp;<b>Remarks:</b>&nbsp;&nbsp;<?php echo $row_quantity['REMARKS']; ?>
			</div>
			
			  <!-- //////////////////////////////////////////////////////////////////////////////// -->
			  
			<br><br>
			<div class="table-responsive">  
			  <table class="table table-bordered">
                <thead style="background-color:#2296BF; color:white; width:100%; font-size:16px">
                <tr>
                  <th colspan="2">Remarks</th> 
                </tr>
                </thead>
                <tbody>
				<tr>
				<td><b>Comment</b></td>
				<td><?php echo $row1['COMMENTS']; ?></td>
				</tr>
				<tr>
				<td><b>Attachment</b></td>
				<td><?php while($row = oci_fetch_array($query))
				{	
					$src =  '../../mqtu_files/images/inspection_images/'.$row[0];
					echo "<a href='".$src."' target='_blank'><img style='height:100px; width:100px; border:1px solid #D7D7D7;' src='".$src."' /></a>";
					echo "&nbsp;&nbsp;&nbsp;";
				} ?></td>
				</tr>
                </tbody>
              </table>
			</div>
			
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
	window.location.href="cng_inspection_excel.php"; 
 }
 
 function pdf(id,station,outlet_code,van_reg_num,inspected_by,date,time){
	window.open('cng_inspection_pdf.php?inspection_id='+id+'&station='+station+'&outlet_code='+outlet_code+'&van_reg_num='+van_reg_num+'&inspected_by='+inspected_by+'&date='+date+'&time='+time, '_blank');
 } 
 function mail(){ 
	var email = document.getElementById('email').value;
	window.open('testmail.php?email='+email,'_blank');	
}
	
</script>
</body>
</html>
