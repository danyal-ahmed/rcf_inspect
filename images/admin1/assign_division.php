<?php 
require_once(dirname(__FILE__).'/header/header_session.php');
$_SESSION['main_user']='main_user';

$db = "(DESCRIPTION=(ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = 172.16.4.197)(PORT = 1521)))(CONNECT_DATA=(SID=ORA11G)))" ;

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = OCIError();
	echo "Connection failed" . $err[text];
}

$checkedboxes = array();
$divisions = array();

if(isset($_SESSION['division_id'])){
	$division_id = $_SESSION['division_id'];
}
else{
	$division_id = $_GET['division_id'];
}

$sql = oci_parse($conn, "select id,user_name,full_name,role_id from users where is_deleted=0 and deactivate_status=0 order by id desc");
$res = oci_execute($sql);

$sql_check = oci_parse($conn, "select distinct u.id,u.user_name,u.full_name,u.role_id from users u, user_division ud where u.id=ud.user_id and ud.division_id=$division_id and ud.is_deleted=0 and u.is_deleted=0");
$res_check = oci_execute($sql_check);

$sql1 = oci_parse($conn, "select user_id from user_division where division_id=$division_id and is_deleted=0");
$res1 = oci_execute($sql1);
while($row1 = oci_fetch_row($sql1)){
	$checkedboxes[] = $row1[0];
}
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
        <li><a href="division_user_assign.php">Assign Division Users</a></li>
        <li class="active">Users</li>
      </ol>
    </section>
	<div style="padding-left:12px;padding-top:10px">
		<button class="btn btn-success" onclick="assign_user(<?php echo $division_id; ?>)">Save</button>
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
                  <th>List</th>
                  <th>Name</th>
                  <th>Username</th>
                  <th>Role</th>
                </tr>
                </thead>
                <tbody>
				<?php 
				while($row_check = oci_fetch_row($sql_check)){ 
					$divisions[] = $row_check[0];
					
					$sql2 = oci_parse($conn, "select role from roles where id=$row_check[3] and is_deleted=0");
					$res2 = oci_execute($sql2);
					$row2 = oci_fetch_row($sql2);
				?>	
                <tr>
                  <td><input type="checkbox" class="checkbox-class" value="<?php echo $row_check[0]; ?>" name="user" <?php echo (in_array($row_check[0],$checkedboxes)) ? 'checked' : '';?>></td>
		<td><?php echo $row_check[2]; ?></td>                  
		<td><?php echo $row_check[1]; ?></td>                 
                  <td><?php echo $row2[0]; ?></td>
                </tr>
                <?php } ?>
				<?php 
				while($row = oci_fetch_row($sql)){
				if(in_array($row[0],$divisions)){} else{					
					$sql2 = oci_parse($conn, "select role from roles where id=$row[3] and is_deleted=0");
					$res2 = oci_execute($sql2);
					$row2 = oci_fetch_row($sql2);
				?>	
                <tr>
                  <td><input type="checkbox" class="checkbox-class" value="<?php echo $row[0]; ?>" name="user" <?php echo ''; ?>></td>
                  <td><?php echo $row[1]; ?></td>
                  <td><?php echo $row[2]; ?></td>
                  <td><?php echo $row2[0]; ?></td>
                </tr>
                <?php } } ?>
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
  });
	
var value;
var result="";
function assign_user(id){
	//alert(div_id);

	$.each($("input[name='user']:checked"), function(){
		value = $(this).val();
		$.post("../db/assign_division.php",{id:id,value:value}, function(x){
			result = x;
			//alert(result);
		});
		/*
		if(result=='Success'){
			alert("Success");
		}*/
	});
	$.each($("input[name='user']:not(:checked)"), function(){
		value = $(this).val();
		$.post("../db/unassign_division.php",{id:id,value:value}, function(x){
		});
	});
	window.location.href="division_user_assign.php";
}
 
</script>
</body>
</html>
