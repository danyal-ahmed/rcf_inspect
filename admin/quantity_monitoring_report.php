<?php 
require_once(dirname(__FILE__).'/header/header_session.php');

$db = "//172.16.28.29:1521/ORA11G";

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
	$user_id = $_SESSION['user_id'];
	/*
    $sql_id = oci_parse($conn, "select max(id) from logs");			
	$res_id = oci_execute($sql_id);
	$row_id = oci_fetch_row($sql_id);
	$id = $row_id[0]+1;
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'View Inspection Report',:user_id,CURRENT_TIMESTAMP,0,'Inspection')");			
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs); */
			
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

$id = $_GET['id'];
$station = $_GET['station'];
$outlet_code = $_GET['outlet_code'];
$division = $_GET['division'];
$sales_area = $_GET['sales_area'];
$date = $_GET['date'];
$time = $_GET['time'];
$station_type = $_GET['station_type'];
$outlet_category = $_GET['outlet_category'];
$inspected_by = $_GET['inspected_by'];

$_SESSION['id']=$id;
$_SESSION['station']=$station;
$_SESSION['outlet_code']=$outlet_code;
$_SESSION['division']=$division;
$_SESSION['sales_area']=$sales_area;
$_SESSION['date']=$date;
$_SESSION['time']=$time;
$_SESSION['station_type']=$station_type;
$_SESSION['outlet_category']=$outlet_category;
$_SESSION['inspected_by']=$inspected_by;

$main_date = date('d-m-Y', strtotime($date));

$sql_comments = oci_parse($conn, "select purpose,comments from quantity_monitoring where id=$id");
$res_comments = oci_execute($sql_comments);
$row_comments = oci_fetch_row($sql_comments);

$query = oci_parse($conn, "select distinct image_name from inspectionimages where inspection_id = '$id' and inspection_type=3");
$result = oci_execute($query);

$query1 = oci_parse($conn, "select nozzle_id, observed_quantity, actual_quantity, deviation from quantity_monitoring_details where quantity_monitoring_id = '$id'");
$result1 = oci_execute($query1);

if(is_numeric($inspected_by)){
$fullname = oci_parse($conn, "select full_name from users where id='$inspected_by' and is_deleted=0 and deactivate_status=0");
$resfullname = oci_execute($fullname);
$rowfullname = oci_fetch_row($fullname);
}
else{
$fullname = oci_parse($conn, "select full_name from users where user_name='$inspected_by' and is_deleted=0 and deactivate_status=0");
$resfullname = oci_execute($fullname);
$rowfullname = oci_fetch_row($fullname);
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
        Quantity Monitoring Report</center>
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="quantity_monitoring.php">Quantity Monitoring</a></li>
        <li class="active"></li>
      </ol>
    </section>
	<div style="padding-left:12px;padding-top:10px">
		<button class="btn btn-primary" onclick="pdf('<?php echo $id; ?>','<?php echo $station; ?>','<?php echo $outlet_code; ?>','<?php echo $division; ?>','<?php echo $sales_area; ?>','<?php echo $date; ?>','<?php echo $time; ?>','<?php echo $station_type; ?>','<?php echo $outlet_category; ?>','<?php echo $inspected_by; ?>')">Export to Pdf</button>
		<button class="btn btn-success" onclick="excel('<?php echo $id; ?>','<?php echo $station; ?>','<?php echo $outlet_code; ?>','<?php echo $division; ?>','<?php echo $sales_area; ?>','<?php echo $date; ?>','<?php echo $time; ?>','<?php echo $station_type; ?>','<?php echo $outlet_category; ?>','<?php echo $inspected_by; ?>')">Export to Excel</button>
		<button class="btn btn-info" onclick="send_mail_modal()">Send Mail</button>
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
			<b>Date:</b> <?php echo $main_date.' '.$time; ?>
			</div>
			<br><br>
			<div class="col-md-4">
			<b>Sales Officer:</b> <?php echo $rowfullname[0]; ?>
			</div>		
			<div class="col-md-4">
			<b>Division:</b> <?php echo $division; ?>
			</div>
			<div class="col-md-4">
			<b>Sales Area:</b> <?php echo $sales_area; ?>
			</div>
			<br><br>
			<div class="col-md-4">
			<b>Station Type:</b> <?php echo $station_type; ?>
			</div>
			<div class="col-md-4">
			<b>Outlet Category:</b> <?php echo $outlet_category; ?>
			</div>
			<br><br><br>
			<div class="table-responsive">
			  <table class="table table-bordered">
                <thead style="background-color:#2296BF; color:white; width:100%; font-size:16px">
                <tr>
                  <th colspan="2">Comments</th> 
                </tr>
                </thead>
                <tbody>
				<tr>
				<td><b>Purpose</b></td>
				<td><?php echo $row_comments[0]; ?></td>
				</tr>
				<tr>
				<td><b>Comment</b></td>
				<td><?php echo $row_comments[1]; ?></td>
				</tr>
				<tr>
				<td><b>Attachment</b></td>
				<td><?php while($row = oci_fetch_array($query))
				{	
					echo "<a href='".$row['IMAGE_NAME']."' target='_blank'><img style='height:100px; width:100px; border:1px solid #D7D7D7;' src='".$row['IMAGE_NAME']."' /></a>";
					echo "&nbsp;&nbsp;&nbsp;";
					$count++;
					if($count == 5)
					{
						echo "<br><br>";
					}
					//echo $count;
				} ?></td>
				</tr>
				<tr>
				<!--<td><b>Checked various aspects of wow training</b></td>
				<td><?php if($row_bot[0]==1){ ?>
					<input type="checkbox" onclick="return false;" checked> <?php } else{ ?>
					<input type="checkbox" onclick="return false;"> <?php }?></td>-->
				</tr>
                </tbody>
              </table>
			  <br><br>
			  <table class="table table-bordered">
                <thead style="background-color:#2296BF; color:white; font-size:16px">
                <tr>
                  <th>Nozzle Name</th>
                  <th>Quantity Dispensed Out (ML)</th>
                  <th>Observed Quantity (ML)</th>
                  <th>Deviation (%)</th>
                </tr>
                </thead>
                <tbody>
				<?php while($row1 = oci_fetch_row($query1)){ 
				$nozzlenum = oci_parse($conn, "select name from nozzles where id='$row1[0]' and is_deleted=0");
				$resnozzlenum = oci_execute($nozzlenum);
				$rownozzlenum = oci_fetch_row($nozzlenum);
				?>
				<tr>
				<td><?php echo $rownozzlenum[0]; ?></td>
				<td><?php echo $row1[2]; ?></td>
				<td><?php echo $row1[1]; ?></td>
				<td><?php echo $row1[3]; ?></td>
				</tr>
				<?php } ?>
                </tbody>
              </table>
			<br><br>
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
  <?php require_once(dirname(__FILE__).'/sidebar/sidebar.php');?>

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
	window.open('emailquantityreport.php?email='+email,'_blank');
 } 
 function excel(id,station,outlet_code,division,sales_area,date,time,station_type,outlet_category,inspected_by){
	$.post("post_general_inspection.php",{id:id,station:station,outlet_code:outlet_code,division:division,sales_area:sales_area,date:date,time:time,
		station_type:station_type,outlet_category:outlet_category,inspected_by:inspected_by}, function(x){
	
		window.location.href="excel_quantity_monitoring.php"; 
	}); 
 }
 
 function pdf(id,station,outlet_code,division,sales_area,date,time,station_type,outlet_category,inspected_by){
	window.open('pdf_quantity_monitoring.php?id='+id+'&station='+station+'&outlet_code='+outlet_code+'&division='+division+'&sales_area='+sales_area+'&date='+date+'&time='+time+'&station_type='+station_type+'&outlet_category='+outlet_category+'&inspected_by='+inspected_by, '_blank');
 }  
 function mail(id,station,outlet_code,division,sales_area,date){ 
		var email = document.getElementById('email').value;
		window.open('http://www.exdnow.com/accaregistrationportal/email/send_mail.php?inspection_id='+id+'&station='+station+'&outlet_code='+outlet_code+'&division='+division+'&sales_area='+sales_area+'&date='+date+'&email='+email, '_blank');
 }
	
</script>
</body>
</html>
