<?php 
require_once(dirname(__FILE__).'/header/header_session.php');
$_SESSION['main_van']='main_van';
$_SESSION['vans']='vans';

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
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'View Vans',:user_id,CURRENT_TIMESTAMP,0,'Vans')");			
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs);
	
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

$sql = oci_parse($conn, "select * from vans where is_deleted=0");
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
        Vans
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Vans</li>
      </ol>
    </section>
	<div style="padding-left:12px;padding-top:10px">
		<?php 
		if($issuperadmin==1){ ?>
		<button class="btn btn-success" onclick="add_van()"><span class="glyphicon glyphicon-plus"></span> Add Van</button>
		<button class="btn btn-success" onclick="import_vans()">Import Vans</button>
		<button class="btn btn-danger" onclick="Delete()">Delete Vans</button><?php }else if($isadmin==1){ ?>
		<button class="btn btn-success" onclick="add_van()"><span class="glyphicon glyphicon-plus"></span> Add Van</button>
		<button class="btn btn-success" onclick="import_vans()">Import Vans</button>
		<?php } ?>
		<button class="btn btn-success" onclick="export_vans()">Export Vans</button>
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
                  <th>Van Registration Number</th>
                  <th>Action</th>
                </tr>
                </thead>
                <tbody>
				<?php 
				while($row = oci_fetch_row($sql)){ ?>
                <tr>
                  <td><input type="checkbox" name="table_checkbox" value="<?php echo $row[0];?>"></td>
                  <td><?php echo $row[1]; ?></td>
                  <td>
				  <?php if($issuperadmin==1){ ?>
				  <button class="btn btn-warning" onclick="edit(<?php echo $row[0];?>)"><span class="glyphicon glyphicon-edit"></span></button>
                  <button class="btn btn-danger" onclick="remove(<?php echo $row[0];?>)"><span class="glyphicon glyphicon-remove"></span></button><?php }else if($isadmin==1){ ?>
				  <button class="btn btn-warning" onclick="edit(<?php echo $row[0];?>)"><span class="glyphicon glyphicon-edit"></span></button><?php } ?>
				  </td>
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
	<!--
	<div id="add_van_modal" class="modal fade" role="dialog">
	  <div class="modal-dialog">
		<div class="modal-content">
		  <div class="modal-header">
			<button type="button" class="close" data-dismiss="modal">&times;</button>
			<center><h3 class="modal-title">Add Department</h3></center>
		  </div>
		  <div class="modal-body">						
			<div class="form-group">
			  <label>Department Code</label>
			  <input type="text" class="form-control" id="van_code" placeholder="Enter Department Code" style="width:50%">
			</div>
		  </div>
		  <div class="modal-footer">
			<button class="btn btn-primary" onclick="add_van()">Save</button>
		  </div>
		</div>
	  </div>
	</div>
	
	<div id="edit_van_modal" class="modal fade" role="dialog">	
	  <div class="modal-dialog">
		<div class="modal-content">
		  <div class="modal-header">
			<button type="button" class="close" data-dismiss="modal">&times;</button>
			<center><h3 class="modal-title">Edit Department</h3></center>
		  </div>
		  <div class="modal-body">						
			<div class="form-group">
			  <label>Department Code</label>
			  <input type="text" class="form-control" id="van_code" style="width:50%" value="<?php echo $row1[1]; ?>">
			</div>
		  </div>
		  <div class="modal-footer">
			<button class="btn btn-primary" onclick="edit_van()">Update</button>
		  </div>
		</div>

	  </div>
	</div>	
	-->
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
unset($_SESSION["main_van"]);
unset($_SESSION["vans"]); 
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

  function add_van_modal(){
	$("#add_van_modal").modal();
  }  
 
function add_van(){
	window.location.href="add_van.php";
}
 
  function edit(id){
	//alert(id);
	window.location.href='edit_van.php?van_id='+id;
  }
  function remove(id){
	//alert(id);
	var r = confirm("Are you sure you want to delete this van and all data associated with it?");
	if (r == true) {
		$.post("../db/delete_vans.php",{id:id}, function(x){
			if(x=='Success'){
				location.reload();
			}
		});	
	}
	else{
		//location.reload();
	}
  } 
  
  function Delete(){
	
	$.each($("input[name='table_checkbox']:checked"), function(){
		value = $(this).val();
		$.post("../db/delete_vans.php",{id:value}, function(x){
			location.reload();
		});
		
	});
	
 } 
 
 function export_vans(){
	window.location.href="export_vans.php";
 }
 
 function import_vans(){
	window.location.href="import_vans.php";
 } 
    
</script>
</body>
</html>
