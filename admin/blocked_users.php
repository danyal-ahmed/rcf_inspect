<?php 
require_once(dirname(__FILE__).'/header/header_session.php');
$_SESSION['main_user']='main_user';
$_SESSION['blocked_users']='blocked_users';

$role_id = $_SESSION['role_id'];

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
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'View Blocked Users',:user_id,CURRENT_TIMESTAMP,0,'Users')");			
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs);
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}
$sqld = oci_parse($conn, "select department_id from departments where is_deleted=0 and department_name = 'RCF'");
$resd = oci_execute($sqld);
$rowd = oci_fetch_row($sqld);
$department_id = $rowd[0];
if ($issuperadmin == 1)
{
$sql = oci_parse($conn, "Select id,full_name,user_name,user_mode from users where deactivate_status=1 and is_deleted=0 order by id desc");
}
else
{
  $sql = oci_parse($conn, "Select id,full_name,user_name,user_mode from users where deactivate_status=1 and is_deleted=0 and department_id=$department_id order by id desc");
}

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
        Users
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="users.php">Users</a></li>
        <li class="active">Blocked Users</li>
      </ol>
    </section>
	<div style="padding-left:12px;padding-top:10px">
		<?php 
		if($issuperadmin==1){ ?>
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
            <div class="table-responsive">
            <div class="box-body">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                <tr>
                  <th></th>
                  <th>User Name</th>
                  <th>User ID</th>
                  <th>Action</th>
                </tr>
                </thead>
                <tbody>
				<?php 
				while($row = oci_fetch_row($sql)){
				?>
                <tr>
                  <td><input type="checkbox" name="table_checkbox" value="<?php echo $row[0];?>"></td>
                  <td><?php echo $row[1]; ?></td>
                  <td><?php echo $row[2]; ?></td>
                  <td>
				  <?php if($issuperadmin==1 && $isadmin==0){ ?>
				  <button class="btn btn-danger topBtn" onclick="remove(<?php echo $row[0];?>)"><span class="glyphicon glyphicon-remove"></span></button><?php } ?>
				  <?php if($issuperadmin==1 || $isadmin==1 || $role == 'Zonal Manager'){ ?>
				  <button class="btn btn-success topBtn" onclick="activate('<?php echo $row[0];?>','<?php echo $user_id;?>')">Activate</button>
				  <?php if($row[3]=='Online'){ ?>
					<button class="btn btn-success topBtn" onclick="offline(<?php echo $row[0];?>)">Online</button>
				  <?php
				  } else if($row[3]=='Offline'){ ?>
					<button class="btn btn-info topBtn" onclick="online(<?php echo $row[0];?>)">Offline</button><?php } } ?></td>				  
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
unset($_SESSION["main_user"]);
unset($_SESSION["blocked_users"]);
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

  function activate(id,user_id){
	$.post("../db/activate_user.php",{id:id,user_id:user_id}, function(x){
		if(x=='Success'){
			alert("User activated successfully");
			location.reload();
		}
	});	
  } 
  function remove(id){
	//alert(id);
	$.post("../db/delete_users.php",{id:id}, function(x){
		if(x=='Success'){
			//alert("User deleted successfully");
			location.reload();
		}
	});	
  } 
 function Delete(){
	
	    var listTable = $('#example1').dataTable();  
			var rowcollection =  listTable.$("input[name='table_checkbox']:checked", {"page": "all"});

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
