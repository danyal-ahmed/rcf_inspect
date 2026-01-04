<?php 
require_once(dirname(__FILE__).'/header/header_session.php');
$_SESSION['main_inspections']='main_inspections';
$_SESSION['blocked_inspections']='blocked_inspections';

$role_id = $_SESSION['role_id'];

$db = "//172.16.28.29:1521/ORA11G";

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
    $user_id = $_SESSION['user_id'];
	$role = $_SESSION['role'];
	
    $sql_id = oci_parse($conn, "select max(id) from logs");			
	$res_id = oci_execute($sql_id);
	$row_id = oci_fetch_row($sql_id);
	$id = $row_id[0]+1;
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'View Blocked Inspections',:user_id,CURRENT_TIMESTAMP,0,'Inspections')");			
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs);
	
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
if($role == 'Admin'){
$sql = oci_parse($conn, "select * from inspections where is_deleted=0 and deactivate_status=1 and stationid in (select distinct station_id from user_station where is_deleted=0) order by inspection_id desc");
$res = oci_execute($sql); } else{
$sql = oci_parse($conn, "select * from inspections where is_deleted=0 and deactivate_status=1 and stationid in (select distinct station_id from user_station where user_id=$user_id and is_deleted=0) order by inspection_id desc");
$res = oci_execute($sql); }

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
        Blocked Inspections
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="inspections.php">Inspections</a></li>
        <li class="active">Blocked Inspections</li>
      </ol>
    </section>
	<div style="padding-left:12px;padding-top:10px">
		<?php 
		$check_role = oci_parse($conn, "select role from roles where id=$role_id");
		$res_check_role = oci_execute($check_role);
		$row_check_role = oci_fetch_array($check_role);
		$role = strtoupper($row_check_role[0]);
		if($role=='ADMIN'){ ?>
		<button class="btn btn-danger" onclick="Delete()">Delete</button><?php } ?>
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
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                <tr>
                  <th></th>
                  <th>Station Name</th>
                  <th>Retail Outlet Code</th>
                  <th>Division</th>
                  <th>Sales Area</th>
                  <th>User ID</th>
                  <th>Date</th>
                  <th>Time</th>
                  <th>Action</th>
                </tr>
                </thead>
                <tbody>
				<?php 
				while($row = oci_fetch_array($sql)){ 
					$sql1 = oci_parse($conn, "select name,outlet_code from stations where id=$row[STATIONID] and is_deleted=0");
					$res1 = oci_execute($sql1);
					$row1 = oci_fetch_row($sql1);
					$station = $row1[0];
					$outlet_code = $row1[1];
					
					$sql2 = oci_parse($conn, "select ss.salesarea_id, s.name from salesarea_station ss, sales_areas s where ss.salesarea_id=s.id and ss.station_id=$row[STATIONID] and ss.is_deleted=0");
					$res2 = oci_execute($sql2);
					$row2 = oci_fetch_row($sql2);
					$salesarea_id = $row2[0]; 
					$salesarea = $row2[1]; 
					
					if($salesarea_id!=''){
						$sql3 = oci_parse($conn, "select d.name from divisions d, sales_areas s where s.division_id=d.id and s.id=$salesarea_id and s.is_deleted=0 and d.is_deleted=0");
						$res3 = oci_execute($sql3);
						$row3 = oci_fetch_row($sql3);						
						$division = $row3[0];
					}
					else{
						$division='';
					}
					
					$inspected_by="";

					if(is_numeric($row['INSPECTEDBY'])){
						$inspection_user = oci_parse($conn, "select user_name from users where id=$row[INSPECTEDBY]");
						$resuser = oci_execute($inspection_user);
						$rowuser = oci_fetch_row($inspection_user);
						$inspected_by = $rowuser[0];
					} else{
						$inspected_by = $row['INSPECTEDBY'];
					}
					
					$inspection_date = date('Y-m-d', strtotime($row['INSPECTION_DATE']));
				?>
                <tr>
                  <td><input type="checkbox" name="table_checkbox" value="<?php echo $row['INSPECTION_ID'];?>"></td>
                  <td><?php echo $station; ?></td>
                  <td><?php echo $outlet_code; ?></td>
                  <td><?php echo $division; ?></td>
                  <td><?php echo $salesarea; ?></td>
                  <td><?php echo $inspected_by; ?></td>
                  <td><?php echo $inspection_date; ?></td>
                  <td><?php echo $row['INSPECTIONTIME']; ?></td>
				  <td>
				  <?php if($role=='ADMIN'){ ?>
                  <button class="btn btn-success" onclick="activate(<?php echo $row['INSPECTION_ID'];?>)">Activate</button>
				  <button class="btn btn-danger" onclick="remove(<?php echo $row['INSPECTION_ID'];?>)"><span class="glyphicon glyphicon-remove"></span></button>
                  <?php } ?>
				  </td>
                </tr>
                <?php } ?>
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
unset($_SESSION["main_inspections"]);
unset($_SESSION["blocked_inspections"]); 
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

  function activate(id){
	$.post("../db/activate_inspections.php",{id:id}, function(x){
		if(x=='Success'){
			location.reload();
		}
	});	
  }
  
  function remove(id){
	
	$.post("../db/delete_inspections.php",{id:id}, function(x){
		if(x=='Success'){
			location.reload();
		}
	});	
  } 
    
  function Delete(){
	
	$.each($("input[name='table_checkbox']:checked"), function(){
		value = $(this).val();
		$.post("../db/delete_inspections.php",{id:value}, function(x){
			location.reload();
		});
		
	});
	
 } 
 
</script>
</body>
</html>
