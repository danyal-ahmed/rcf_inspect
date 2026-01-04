<?php 
require_once(dirname(__FILE__).'/header/header_session.php');
$_SESSION['main_assignment']='main_assignment';
$_SESSION['userstation_assign']='userstation_assign';

$db = "//172.16.28.29:1521/ORA11G";

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
    $user_id = $_SESSION['user_id'];
    $issuperadmin = $_SESSION['issuperadmin'];
    $isadmin = $_SESSION['isadmin'];
    
    $sql_id = oci_parse($conn, "select max(id) from logs");			
    $res_id = oci_execute($sql_id); 
    $row_id = oci_fetch_row($sql_id); 
    $id = $row_id[0]+1;
    
    $sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'View Assign User Stations',:user_id,CURRENT_TIMESTAMP,0,'Assignment')");			
    oci_bind_by_name($sql_logs, ':id', $id);
    oci_bind_by_name($sql_logs, ':user_id', $user_id);
    $res_logs = oci_execute($sql_logs);
    
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
/* $sqld = oci_parse($conn, "select department_id from departments where is_deleted=0 and department_name = 'HSE'");
$resd = oci_execute($sqld);
$rowd = oci_fetch_row($sqld); */
$department_id = 61;

$sql = oci_parse($conn, "select * from users where is_deleted=0 and deactivate_status=0 and department_id=$department_id order by id asc");
$res = oci_execute($sql);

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
        Assign User Stations
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="users.php">Users</a></li>
        <li class="active">Assign User Stations</li>
      </ol>
    </section>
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
                  <th>Users</th>
                  <th>Action</th>
                </tr>
                </thead>
                <tbody>
				<?php 
				while($row = oci_fetch_array($sql)){
				?>
                <tr>
                  <td><?php echo $row[1]; ?></td>
                  <td><button class="btn btn-primary" onclick="assign(<?php echo $row[0];?>)">Assign Station</button></td>
                </tr>
                <?php } ?>
                </tbody>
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
unset($_SESSION["main_assignment"]);
unset($_SESSION["userstation_assign"]); 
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
	
  function assign(id){
	//alert(id);
	$.post("post_sales_area.php",{id:id}, function(x){
		if(x=='Success'){
			window.location.href='assign_userstation.php?user_id='+id;
		}
	});
  } 
    
</script>
</body>
</html>
