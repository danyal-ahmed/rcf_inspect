<?php 
require_once(dirname(__FILE__).'/header/header_session.php');
$_SESSION['main_sales_area']='main_sales_area';
$_SESSION['sales_areas']='sales_areas';

$db = "(DESCRIPTION=(ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = 172.16.4.197)(PORT = 1521)))(CONNECT_DATA=(SID=ORA11G)))" ;

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = OCIError();
	echo "Connection failed" . $err[text];
}

$sql = oci_parse($conn, "select * from sales_areas where is_deleted=0 and deactivate_status=0 order by id asc");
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
        Sales Areas
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#">Sales Areas</a></li>
        <li class="active">Sales Areas</li>
      </ol>
    </section>
	<div style="padding-left:12px;padding-top:10px">
		<button class="btn btn-success" onclick="add_sales_area_modal()"><span class="glyphicon glyphicon-plus"></span> Add Sales Area</button>
		<button class="btn btn-success" onclick="import_sales_areas()">Import Sales Areas</button>
		<button class="btn btn-success" onclick="export_sales_areas()">Export Sales Areas</button>
		<button class="btn btn-danger" onclick="Delete()">Delete Sales Areas</button>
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
                  <th>Sales Area Name</th>
                  <th>Division Name</th>
                  <th>Action</th>
                </tr>
                </thead>
                <tbody>
				<?php 
				while($row = oci_fetch_row($sql)){ 
				$sql2 = oci_parse($conn, "select name from divisions where id=$row[2] and is_deleted=0");
				$res2 = oci_execute($sql2);
				$row2 = oci_fetch_row($sql2);
				if($row2[0]!=''){
				?>
                <tr>
                  <td><input type="checkbox" name="table_checkbox" value="<?php echo $row[0];?>"></td>
                  <td><?php echo $row[1]; ?></td>
                  <td><?php echo $row2[0]; ?></td>
                  <td><button class="btn btn-warning" onclick="edit(<?php echo $row[0];?>)"><span class="glyphicon glyphicon-edit"></span></button>
                  <button class="btn btn-danger" onclick="remove(<?php echo $row[0];?>)"><span class="glyphicon glyphicon-remove"></span></button>
				  <button class="btn btn-primary" onclick="deactivate(<?php echo $row[0];?>)">Deactivate</button>
				  </td>
                </tr>
                <?php } } ?>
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
  
	<div id="add_sales_area_modal" class="modal fade" role="dialog">
	  <div class="modal-dialog">

		<!-- Modal content-->
		<div class="modal-content">
		  <div class="modal-header">
			<button type="button" class="close" data-dismiss="modal">&times;</button>
			<center><h3 class="modal-title">Add Sales Area</h3></center>
		  </div>
		  <div class="modal-body">	
		    <?php 
				$sql1 = oci_parse($conn, "select * from divisions where is_deleted=0 order by id asc");
				$res1 = oci_execute($sql1);
			?>
			<div class="form-group">
			  <label>Division</label>
			  <select class="form-control" id="division" style="width:50%">
				<option value="0">Select</option>
				<?php 
				while($row1 = oci_fetch_row($sql1)){ ?>
				<option value="<?php echo $row1[0]; ?>"><?php echo $row1[1]; ?></option>
				<?php } ?>
			  </select>
			</div>
			<div class="form-group">
			  <label>Sales Area</label>
			  <input type="text" class="form-control" id="sales_area" placeholder="Enter Sales Area" style="width:50%">
			</div>
		  </div>
		  <div class="modal-footer">
			<button class="btn btn-primary" onclick="add_sales_area()">Save</button>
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
unset($_SESSION["main_sales_area"]);
unset($_SESSION["sales_areas"]); 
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

  function add_sales_area_modal(){
	$("#add_sales_area_modal").modal();
  }  
 
function add_sales_area(){
	var name = document.getElementById("sales_area").value;
	var division = document.getElementById("division").value;
	//alert(name+","+division);
	if(name=='' || division==0){
		alert("Please fill the empty field");
	}
	else{
		$.post("../db/add_sales_area.php",{name:name,division:division}, function(x){
		//alert(x);
			if(x=='Success'){
				//alert("Sales Area added successfully");
				location.reload();
			}
			else{
				alert("Entered sales_area already exists! Please try again...");
			}
		}); 
	}
}

  function deactivate(id){
	$.post("../db/deactivate_salesareas.php",{id:id}, function(x){
		if(x=='Success'){
			//alert("User deactivated successfully");
			location.reload();
		}
	});	
  } 
  function edit(id){
	//alert(id);
	window.location.href='edit_sales_area.php?sales_area_id='+id;

  }
  function remove(id){
	//alert(id);
	
	$.post("../db/delete_salesareas.php",{id:id}, function(x){
		if(x=='Success'){
			//alert("Sales Area deleted successfully");
			location.reload();
		}
	});	
  } 
    
  function Delete(){
	
	$.each($("input[name='table_checkbox']:checked"), function(){
		value = $(this).val();
		$.post("../db/delete_salesareas.php",{id:value}, function(x){
			location.reload();
		});
		
	});
	
 }
 
 function export_sales_areas(){
	window.location.href="export_salesareas.php";
 }
 
 function import_sales_areas(){
	window.location.href="import_salesareas.php";
 }  
 
</script>
</body>
</html>
