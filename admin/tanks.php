<?php 
require_once(dirname(__FILE__).'/header/header_session.php');
//$_SESSION['main_station']='main_station';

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
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'View Tanks',:user_id,CURRENT_TIMESTAMP,0,'Tanks')");			
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs);
	
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

if(isset($_SESSION['stationId'])){
	$station_id = $_SESSION['stationId'];
}
else{
	$station_id = $_GET['station_id'];
}

$sql_station = oci_parse($conn, "select send_to_qa from stations where is_deleted=0 and is_blocked=0 and id = $station_id ");
$res_station = oci_execute($sql_station);
$row_station = oci_fetch_array($sql_station);
$send_to_qa = $row_station['SEND_TO_QA'];



$sql = oci_parse($conn, "select * from (select * from tanks where station_id=$station_id and is_deleted=0 order by id desc)");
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
        Tanks
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="stations.php">Stations</a></li>
        <li class="active">Tanks</li>
      </ol>
    </section>
	<div style="padding-left:12px;padding-top:10px">
		<?php 
		$check_role = oci_parse($conn, "select role from roles where id=$role_id");
		$res_check_role = oci_execute($check_role);
		$row_check_role = oci_fetch_array($check_role);
		$role = strtoupper($row_check_role[0]);
		if($role=='ADMIN'){ ?>
		<button class="btn btn-danger" onclick="Delete()">Delete Tanks</button>  <?php } ?>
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
			<div class="table-responsive">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                <tr>
                  <th></th>
                  <th>Tank Name</th>
                  <th>Product</th>
                  <th>Unit</th>
				  <th>Opening Balance</th>
                  <th>Current Reading</th>
                  <th>Max Quantity</th>
                  <th>Action</th>
                </tr>
                </thead>
                <tbody>
				<?php 
				while($row = oci_fetch_array($sql)){ 
					$sql1 = oci_parse($conn, "select id,name from products where id=$row[PRODUCT_ID] and is_deleted=0");
					$res1 = oci_execute($sql1);
					$row1 = oci_fetch_array($sql1);
					$productId = $row1['ID'];
					$product = $row1['NAME'];
					
					$sql2 = oci_parse($conn, "select tank_reading from tanksreadings where tank_id=$row[ID] order by inspection_id desc");
					$res2 = oci_execute($sql2);
					$row2 = oci_fetch_array($sql2);
					
					$_SESSION['productId']=$productId;
					$_SESSION['product']=$product;
					?>
                <tr>
                  <td><input type="checkbox" name="table_checkbox" value="<?php echo $row[0];?>"></td>
                  <td><?php echo $row['NAME']; ?></td>
                  <td><?php echo $row1['NAME']; ?></td>
                  <td><?php echo $row['UNIT']; ?></td>
                  <td><?php echo $row['OPENING_BALANCE']; ?></td>
                  <td><?php echo $row2['TANK_READING']; ?></td>
                  <td><?php echo $row['MAX_QUANTITY']; ?></td>
                  <td>
				  <?php if($issuperadmin==1){ ?>
					<?php
					if($send_to_qa == 0) { ?>
						<button class="btn btn-warning" onclick="edit(<?php echo $row[0];?>)"><span class="glyphicon glyphicon-edit"></span></button>
						<button class="btn btn-danger" onclick="remove(<?php echo $row[0];?>)"><span class="glyphicon glyphicon-remove"></span></button>
						<button class="btn btn-success" onclick="nozzle(<?php echo $row[0];?>)">Add Nozzle</button> <?php } ?>
					<?php } ?>
                  <button class="btn btn-primary" onclick="nozzles(<?php echo $row[0];?>)">Nozzles</button>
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
 
	<div id="add_nozzle_modal" class="modal fade" role="dialog">
	  <div class="modal-dialog">

		<!-- Modal content-->
		<div class="modal-content">
		  <div class="modal-header">
		  <div class="modal-header">
			<button type="button" class="close" data-dismiss="modal">&times;</button>
			<center><h3 class="modal-title">Add Nozzle</h3></center>
		  </div>
		  <div class="modal-body">	
			<?php
				$sql1 = oci_parse($conn, "select id,name from (select id,name from products where is_deleted=0 order by id asc)");
				$res1 = oci_execute($sql1);
				
				$productId = $_SESSION['productId'];
				$product = $_SESSION['product']; 
			?>
			<div class="form-group">
			  <label>Nozzle Name</label>
			  <input type="text" class="form-control" id="nozzle_name" placeholder="Enter Nozzle Name" style="width:50%">
			</div>
			<div class="form-group">
			  <label>Nozzle Number</label>
			  <input type="text" class="form-control" id="nozzle_number" style="width:30%">
			</div>
			<div class="form-group">
			  <label>Opening Balance</label>
			  <input type="number" class="form-control" id="opening_balance" style="width:30%">
			</div>
			<div class="form-group">
			  <label>Product</label>
			  <select class="form-control" id="nozzle_product" style="width:30%" disabled="true">
				<option value="<?php echo $productId;?>"><?php echo $product;?></option>
			  </select>
			</div>
			<div class="form-group">
			  <label>Unit</label>
			  <select class="form-control" id="nozzle_unit" style="width:30%">
				<option value="0">Select</option>
				<option value="ltr">ltr</option>
				<option value="mm">mm</option>
			  </select>
			</div>
			<div class="form-group">
			  <label>Current Volume</label>
			  <input type="number" class="form-control" id="current_reading" style="width:30%">
			</div>	
			<div class="form-group" >
			  <label>Maximum Quantity</label>
			  <input type="number" class="form-control" id="max_quantity" style="width:30%">
			</div>
		  </div>
		  <div class="modal-footer">
			<button class="btn btn-primary" onclick="add_nozzle('<?php echo $station_id; ?>')">Submit</button>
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

  function nozzle(id){
	$.post("post_tank.php",{id:id}, function(x){
		if(x=='Success'){
			$("#add_nozzle_modal").modal();
		}
	});	
  }  
  
  function edit(id){
	//alert(id);
	$.post("post_tank.php",{id:id}, function(x){
		if(x=='Success'){
			window.location.href="edit_tank.php?tank_id="+id;
			//$("#edit_tank_modal").modal();
		}
	});
  }
function add_nozzle(station_id){
	var nozzle_name = document.getElementById("nozzle_name").value;
	var nozzle_number = document.getElementById("nozzle_number").value;
	var opening_balance = document.getElementById("opening_balance").value;
	var nozzle_product = document.getElementById("nozzle_product").value;
	var nozzle_unit = document.getElementById("nozzle_unit").value;
	var current_reading = document.getElementById("current_reading").value;
	var max_quantity = document.getElementById("max_quantity").value;
	
	if(nozzle_name=='' || opening_balance=='' || nozzle_product=='' || nozzle_unit=='' || current_reading=='' || max_quantity==''){
		alert("Please fill the empty fields");
	}
	else{
		$.post("../db/add_nozzle.php",{nozzle_name:nozzle_name,nozzle_number:nozzle_number,opening_balance:opening_balance,nozzle_product:nozzle_product,
		nozzle_unit:nozzle_unit,current_reading:current_reading,max_quantity:max_quantity,station_id:station_id}, function(x){
		//alert(x);
			if(x=='Success'){
				//alert("Nozzle added successfully");
				location.reload();
			}
			else{
				alert("Nozzle already exists. Please enter again...");
			}
		}); 
	}
} 
  function remove(id){
	//alert(id);
	
	$.post("../db/delete_tank.php",{id:id}, function(x){
		if(x=='Success'){
			//alert("Tank deleted successfully");
			location.reload();
		}
	});	
  } 
  function nozzles(id){
	//alert(id);
	$.post("post_tank.php",{id:id}, function(x){
		if(x=='Success'){
			window.open('nozzles.php?tank_id='+id, '_blank');
		}
	});
  }  
  function Delete(){
	
	$.each($("input[name='table_checkbox']:checked"), function(){
		value = $(this).val();
		$.post("../db/delete_tank.php",{id:value}, function(x){
			location.reload();
		});
		
	});
	
 } 
    
</script>
</body>
</html>
