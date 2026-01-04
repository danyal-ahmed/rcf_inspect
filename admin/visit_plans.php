<?php 
require_once(dirname(__FILE__).'/header/header_session.php');
$_SESSION['main_visit_plan']='main_visit_plan';
$_SESSION['visit_plans']='visit_plans';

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
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'View Visit Plans',:user_id,CURRENT_TIMESTAMP,0,'Visit Plans')");			
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs);
	
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

$sql = oci_parse($conn, "select * from visit_plans where is_deleted=0 order by visit_plan_id desc");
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
        Visit Plans
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Visit Plans</li>
      </ol>
    </section>
	<div style="padding-left:12px;padding-top:10px">
		<?php 
		if($issuperadmin==1){ ?>
		<button class="btn btn-primary" onclick="add_visit_plans()">Add Visit Plans</button>
		<button class="btn btn-success" onclick="import_visit_plans()">Import Visit Plans</button>
		<button class="btn btn-danger" onclick="Delete()">Delete Visit Plans</button><?php }if($isadmin==1){ ?>
		<button class="btn btn-primary" onclick="add_visit_plans()">Add Visit Plans</button>
		<button class="btn btn-success" onclick="import_visit_plans()">Import Visit Plans</button>
		<?php } ?>
		<button class="btn btn-success" onclick="export_visit_plans()">Export Visit Plans</button>
		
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
                  <th>Username</th>
                  <th>Location Code</th>
                  <th>Location Type</th>
                  <th>Visit Date</th>
                  <th>Visit Time</th>
                  <th>Action</th>
                </tr>
                </thead>
                <tbody>
				<?php 
				while($row = oci_fetch_row($sql)){
					$sql1 = oci_parse($conn, "select * from users where is_deleted=0 and id=$row[1]");
					$res1 = oci_execute($sql1);
					$row1 = oci_fetch_row($sql1);
					if($row1[0]!=''){
						$username = $row1[1];
					}else{
						$username = '';
					}
					$loc_type = '';
					$loc_code = '';

					if($row[2]!=0){
						$loc_type = 'Station';
						$sql2 = oci_parse($conn, "select * from stations where is_deleted=0 and id=$row[2]");
						$res2 = oci_execute($sql2);
						$row2 = oci_fetch_row($sql2);
						$loc_code = $row2[2];
					}
					else if($row[3]!=0){
						$loc_type = 'Storage';
						$sql2 = oci_parse($conn, "select * from storage_locations where is_deleted=0 and storage_location_id=$row[3]");
						$res2 = oci_execute($sql2);
						$row2 = oci_fetch_row($sql2);
						$loc_code = $row2[2];
					}
				
				?>
                <tr>
                  <td><input type="checkbox" name="table_checkbox" value="<?php echo $row[0];?>"></td>
                  <td><?php echo $username; ?></td>
                  <td><?php echo $loc_code; ?></td>
                  <td><?php echo $loc_type; ?></td>
                  <td><?php echo $row[4]; ?></td>
                  <td><?php echo $row[5]; ?></td>
                  <td>
				  <?php if($issuperadmin==1){ ?>
				  <!--<button class="btn btn-warning" onclick="edit(<?php echo $row[0];?>)"><span class="glyphicon glyphicon-edit"></span></button> -->
                  <button class="btn btn-danger" onclick="remove(<?php echo $row[0];?>)"><span class="glyphicon glyphicon-remove"></span></button><?php } ?>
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
  
  <div id="add_visit_modal" class="modal fade" role="dialog">
	  <div class="modal-dialog">

		<!-- Modal content-->
		<div class="modal-content">
		  <div class="modal-header">
			<button type="button" class="close" data-dismiss="modal">&times;</button>
			<center><h3 class="modal-title">Add Visit Plan</h3></center>
		  </div>
		  <div class="modal-body">	
		    <?php 
				$sqld = oci_parse($conn, "select department_id from departments where is_deleted=0 and department_name = 'HSE'");
				$resd = oci_execute($sqld);
				$rowd = oci_fetch_row($sqld);
				
				$sql1 = oci_parse($conn, "select * from users where is_deleted=0 and deactivate_status=0 and department_id=$rowd[0] order by user_name asc");
				$res1 = oci_execute($sql1);
			?>
			<div class="form-group"style="width:70%">
			  <label>Username</label>
			  <select class="form-control" id="userid">
				<option value="0">Select</option>
				<?php 
				while($row1 = oci_fetch_row($sql1)){ ?>
				<option value="<?php echo $row1[0]; ?>"><?php echo $row1[1]; ?></option>
				<?php } ?>
			  </select>
			  <br>
			  <label>Location/Station Code</label>
			  <input type="text" class="form-control" id="loc_code" placeholder="123456">
			  <br>
			  <label>Location Type</label>
			  <select class="form-control" id="loc_type">
				<option value="station">Station</option>
				<option value="storage">Storage</option>
			  </select>
			  <br>
			  <label>Visit Date</label>
			  <input type="date" class="form-control" id="visit_date">
			  <br>
			  <label>Visit Time</label>
			  <input type="time" class="form-control" id="visit_time">
			</div>
		  </div>
		  <div class="modal-footer">
			<button class="btn btn-success" onclick="add_visit_plan()">Add</button>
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
<?php 
unset($_SESSION["main_visit_plan"]);
unset($_SESSION["visit_plans"]); 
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

  function edit(id){
	//alert(id);
	window.location.href='edit_visit_plan.php?visit_plan_id='+id;
  }
  function remove(id){
	//alert(id);
	var r = confirm("Are you sure you want to delete this visit plan and all data associated with it?");
	if (r == true) {
		$.post("../db/delete_visit_plans.php",{id:id}, function(x){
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
		$.post("../db/delete_visit_plans.php",{id:value}, function(x){
			location.reload();
		});
		
	});
	
 } 
 
 function add_visit_plans(){
	$("#add_visit_modal").modal();
 } 
  
 function export_visit_plans(){
	window.location.href="export_visit_plans.php";
 }
 
 function import_visit_plans(){
	window.location.href="import_visit_plans.php";
 } 
  
function add_visit_plan(){
	var userid = document.getElementById("userid").value;
	var loc_code = document.getElementById("loc_code").value;
	var loc_type = document.getElementById("loc_type").value;
	var visit_date = document.getElementById("visit_date").value;
	var visit_time = document.getElementById("visit_time").value;
	//alert(visit_date+','+visit_time);
	if(userid=='' || loc_code=='' || loc_type=='' || visit_date=='' || visit_time==''){
		alert("Please fill the empty field");
	}
	else{
		$.post("../db/add_visit_plan.php",{userid:userid,loc_code:loc_code,loc_type:loc_type,visit_date:visit_date,visit_time:visit_time}, function(x){
		alert(x);
			if(x=='Success'){
				//alert("Test added successfully");
				location.reload();
			}
			else{
				alert("Visit Plan already exists! Please try again...");
			}
		}); 
	}
}
   
</script>
</body>
</html>
