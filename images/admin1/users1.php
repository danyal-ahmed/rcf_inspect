<?php 
require_once(dirname(__FILE__).'/header/header_session.php');
$_SESSION['main_user']='main_user';
$_SESSION['users']='users';

$db = "(DESCRIPTION=(ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = 172.16.4.197)(PORT = 1521)))(CONNECT_DATA=(SID=ORA11G)))" ;

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = OCIError();
	echo "Connection failed" . $err[text];
}

$sql = oci_parse($conn, "Select * from users where is_deleted=0 and deactivate_status=0 order by id asc ";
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
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#">Users</a></li>
        <li class="active">Users</li>
      </ol>
    </section>
	<div style="padding-left:12px;padding-top:10px">
		<button class="btn btn-success" onclick="add_user()"><span class="glyphicon glyphicon-plus"></span> Add User</button>
		<button class="btn btn-success" onclick="import_users()">Import Users</button>
		<button class="btn btn-success" onclick="export_users()">Export Users</button>
		<button class="btn btn-danger" onclick="Delete()">Delete Users</button>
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
                  <th>User Name</th>
                  <th>User ID</th>
                  <th>Last Login Timestamp</th>
                  <th>Contact</th>
                  <th>Role</th>
                  <th>User Mode</th>
                  <th>Action</th>
                </tr>
                </thead>
                <tbody>
				<?php 
				while($row = oci_fetch_array($sql)){ 
					$sql1 = oci_parse($conn, "select role from roles where id=$row[role_id] and is_deleted=0";
					$res1 = oci_execute($sql1);
					$row1 = oci_fetch_row($sql1);
					
					$login_time = (explode(".",$row['login_time']));
				?>
                <tr>
                  <td><input type="checkbox" name="table_checkbox" value="<?php echo $row[0];?>"></td>
                  <td><?php echo $row['full_name']; ?></td>
                  <td><?php echo $row['user_name']; ?></td>
                  <td><?php echo $login_time[0]; ?></td>
                  <td><?php echo $row['contact']; ?></td>
                  <td><?php echo $row1[0]; ?></td>
                  <td><?php echo $row['user_mode']; ?></td>
                  <td><button class="btn btn-warning" onclick="edit(<?php echo $row[0];?>)"><span class="glyphicon glyphicon-edit"></span></button>
                  <button class="btn btn-danger" onclick="remove(<?php echo $row[0];?>)"><span class="glyphicon glyphicon-remove"></span></button>
                  <button class="btn btn-primary" onclick="deactivate(<?php echo $row[0];?>)">Deactivate</button></td>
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
unset($_SESSION["main_user"]);
unset($_SESSION["users"]); 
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

  function add_user(){
	//window.open('add_user.php', '_blank');
	window.location.href="add_user.php";
  }
  
  function edit(id){
	//alert(id);
	$.post("post_user.php",{id:id}, function(x){
		if(x=='Success'){
			window.location.href="edit_user.php?user_id="+id;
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
  function deactivate(id){
	$.post("../db/deactivate_user.php",{id:id}, function(x){
		if(x=='Success'){
			//alert("User deactivated successfully");
			location.reload();
		}
	});	
  }   
  function import_users(){
	window.location.href="import_users.php";
  }
  function export_users(){
	window.location.href="export_users.php";
  } 
  
 function Delete(){
	
	$.each($("input[name='table_checkbox']:checked"), function(){
		value = $(this).val();
		$.post("../db/delete_users.php",{id:value}, function(x){
			location.reload();
		});
		
	});
	
 }   
</script>
</body>
</html>
