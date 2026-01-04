<?php 
require_once(dirname(__FILE__).'/header/header_session.php');
$_SESSION['main_test']='main_test';
$_SESSION['tests']='tests';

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
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'View Tests',:user_id,CURRENT_TIMESTAMP,0,'Tests')");			
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs);
	
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

$sql = oci_parse($conn, "select * from van_tests where is_deleted=0 order by van_test_id asc");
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
        Tests
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Tests</li>
      </ol>
    </section>
	<div style="padding-left:12px;padding-top:10px">
		<?php 
		if($issuperadmin==1){ ?>
		<button class="btn btn-success" onclick="add_test()"><span class="glyphicon glyphicon-plus"></span> Add Test</button>
		<button class="btn btn-success" onclick="import_tests()">Import Tests</button>
		<button class="btn btn-danger" onclick="Delete()">Delete Tests</button><?php }else if($isadmin==1){ ?>
		<button class="btn btn-success" onclick="add_test()"><span class="glyphicon glyphicon-plus"></span> Add Test</button>
		<button class="btn btn-success" onclick="import_tests()">Import Tests</button><?php } ?>
		
		<button class="btn btn-success" onclick="export_tests()">Export Tests</button>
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
                  <th>Test Name</th>
                  <th>Test Type</th>
                  <th>Test Method</th>
                  <th>Product</th>
                  <th>Benchmark Value1</th>
                  <th>Benchmark Value2</th>
                  <th>Observation</th>
                  <th>Action</th>
                </tr>
                </thead>
                <tbody>
				<?php 
				while($row = oci_fetch_row($sql)){ 
					$sql_product = oci_parse($conn, "select name from products where is_deleted=0 and id=$row[11]");
					$res_product = oci_execute($sql_product);
					$row_product = oci_fetch_row($sql_product);
					
					$sql_test_type = oci_parse($conn, "select test_name from van_test_type where is_deleted=0 and van_test_type_id=$row[10]");
					$res_test_type = oci_execute($sql_test_type);
					$row_test_type = oci_fetch_row($sql_test_type);
				?>
                <tr>
                  <td><input type="checkbox" name="table_checkbox" value="<?php echo $row[0];?>"></td>
                  <td><?php echo $row[1]; ?></td>
                  <td><?php echo $row_test_type[0]; ?></td>
                  <td><?php echo $row[2]; ?></td>
                  <td><?php echo $row_product[0]; ?></td>
                  <td><?php echo $row[3]; ?></td>
                  <td><?php echo $row[4]; ?></td>
                  <td><?php echo $row[6]; ?></td>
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
	<div id="add_test_modal" class="modal fade" role="dialog">
	  <div class="modal-dialog">
		<div class="modal-content">
		  <div class="modal-header">
			<button type="button" class="close" data-dismiss="modal">&times;</button>
			<center><h3 class="modal-title">Add Test</h3></center>
		  </div>
		  <div class="modal-body">						
			<div class="form-group">
			  <label>Test Code</label>
			  <input type="text" class="form-control" id="test_code" placeholder="Enter Test Code" style="width:50%">
			</div>
		  </div>
		  <div class="modal-footer">
			<button class="btn btn-primary" onclick="add_test()">Save</button>
		  </div>
		</div>
	  </div>
	</div>
	
	<div id="edit_test_modal" class="modal fade" role="dialog">	
	  <div class="modal-dialog">
		<div class="modal-content">
		  <div class="modal-header">
			<button type="button" class="close" data-dismiss="modal">&times;</button>
			<center><h3 class="modal-title">Edit Test</h3></center>
		  </div>
		  <div class="modal-body">						
			<div class="form-group">
			  <label>Test Code</label>
			  <input type="text" class="form-control" id="test_code" style="width:50%" value="<?php echo $row1[1]; ?>">
			</div>
		  </div>
		  <div class="modal-footer">
			<button class="btn btn-primary" onclick="edit_test()">Update</button>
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
unset($_SESSION["main_test"]);
unset($_SESSION["tests"]); 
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

  function add_test(){
	window.location.href="add_test.php";
  }  

  function edit(id){
	//alert(id);
	window.location.href='edit_test.php?test_id='+id;
  }
  function remove(id){
	//alert(id);
	var r = confirm("Are you sure you want to delete this test and all data associated with it?");
	if (r == true) {
		$.post("../db/delete_tests.php",{id:id}, function(x){
			if(x=='Success'){
				//alert("Test deleted successfully");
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
		$.post("../db/delete_tests.php",{id:value}, function(x){
			location.reload();
		});
		
	});
	
 } 
 
 function export_tests(){
	window.location.href="export_tests.php";
 }
 
 function import_tests(){
	window.location.href="import_tests.php";
 } 
 /* 
function add_test(){
	var name = document.getElementById("test_code").value;
	//alert(name);
	if(name==''){
		alert("Please fill the empty field");
	}
	else{
		$.post("../db/add_test.php",{name:name}, function(x){
		alert(x);
			if(x=='Success'){
				//alert("Test added successfully");
				location.reload();
			}
			else{
				alert("Entered test already exists! Please try again...");
			}
		}); 
	}
}
*/    
</script>
</body>
</html>
