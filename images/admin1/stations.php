<?php 
require_once(dirname(__FILE__).'/header/header_session.php');

$_SESSION['main_station']='main_station';
$_SESSION['stations']='stations';

$db = "(DESCRIPTION=(ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = 172.16.4.197)(PORT = 1521)))(CONNECT_DATA=(SID=ORA11G)))" ;

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = OCIError();
	echo "Connection failed" . $err[text];
}

$sql = oci_parse($conn, "select * from (select * from stations where is_deleted=0 order by id desc)");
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
        Stations
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#">Stations</a></li>
        <li class="active">Stations</li>
      </ol>
    </section>
	<div style="padding-left:12px;padding-top:10px">
		<button class="btn btn-success" onclick="add_station()"><span class="glyphicon glyphicon-plus"></span> Add Station</button>
		<button class="btn btn-success" onclick="import_stations()">Import Stations</button>
		<button class="btn btn-success" onclick="export_stations()">Export Stations</button>
		<button class="btn btn-danger" onclick="Delete()">Delete Stations</button>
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
                  <th>Station Name</th>
                  <th>Retail Outlet Code</th>
                  <th>Station Type</th>
                  <th>Division</th>
                  <th>Sales Area</th>
                  <th>Latitude</th>
                  <th>Longitude</th>
                  <th>Address</th>
                  <th width="30%">Action</th>
                </tr>
                </thead>
                <tbody>
				<?php 
				while($row = oci_fetch_array($sql)){ 
					$sql1 = oci_parse($conn, "select salesarea_id from salesarea_station where station_id=$row[0] and is_deleted=0");
					$res1 = oci_execute($sql1);
					$salesarea_id = oci_fetch_row($sql1);
					
					if($salesarea_id!=''){
						$sql2 = oci_parse($conn, "select name,division_id from sales_areas where id=$salesarea_id[0] and is_deleted=0");
						$res2 = oci_execute($sql2);
						$row2 = oci_fetch_row($sql2);
						$salesarea = $row2[0];
						$division_id = $row2[1];
						
						if($division_id!=''){
						$sql3 = oci_parse($conn, "select name from divisions where id=$division_id and is_deleted=0");
						$res3 = oci_execute($sql3);
						$row3 = oci_fetch_row($sql3);						
							if($row3[0]!=''){
								$division = $row3[0];
							}
						}
						else{
							$division='';
						}
					}
					else{
						$salesarea = '';
						$division = '';
					} 
						//$salesarea = '';
						//$division = '';
				?>
                <tr>
                  <td><input type="checkbox" name="table_checkbox" value="<?php echo $row[0];?>"></td>
                  <td><?php echo $row[1]; ?></td>
                  <td><?php echo $row[2]; ?></td>
                  <td><?php echo $row[5]; ?></td>
                  <td><?php echo $division; ?></td>
                  <td><?php echo $salesarea; ?></td>
                  <td><?php echo $row[3]; ?></td>
                  <td><?php echo $row[4]; ?></td>
                  <td><?php echo $row[9]; ?></td>
                  <td><button class="btn btn-warning" onclick="edit(<?php echo $row[0];?>)">Edit</button>
                  <button class="btn btn-danger" onclick="remove(<?php echo $row[0];?>)"><span class="glyphicon glyphicon-remove"></span></button>
                  <button class="btn btn-success" onclick="tank(<?php echo $row[0];?>)">Add Tank</button>
                  <button class="btn btn-primary" onclick="tanks(<?php echo $row[0];?>)">Tanks</button>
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
	<div id="add_tank_modal" class="modal fade" role="dialog">
	  <div class="modal-dialog">

		<!-- Modal content-->
		<div class="modal-content">
		  <div class="modal-header">
			<button type="button" class="close" data-dismiss="modal">&times;</button>
			<center><h3 class="modal-title">Add Tank</h3></center>
		  </div>
		  <div class="modal-body">	
			<?php
				$sql1 = oci_parse($conn, "select id,name from (select id,name from products where is_deleted=0 order by id asc)");
				$res1 = oci_execute($sql1);
			?>
			<div class="form-group">
			  <label>Tank Name</label>
			  <input type="text" class="form-control" id="tank_name" placeholder="Enter Tank Name" style="width:50%">
			</div>
			<div class="form-group">
			  <label>Opening Balance</label>
			  <input type="number" class="form-control" id="opening_balance" style="width:30%">
			</div>
			<div class="form-group">
			  <label>Product</label>
			  <select class="form-control" id="tank_product" style="width:30%">
				<option value="0">Select</option>
				<?php 
				while($row1 = oci_fetch_row($sql1)){ ?>
				<option value="<?php echo $row1[0]; ?>"><?php echo $row1[1]; ?></option>
				<?php } ?>
			  </select>
			</div>
			<div class="form-group">
			  <label>Unit</label>
			  <select class="form-control" id="tank_unit" style="width:30%">
				<option value="0">Select</option>
				<option value="ltr">ltr</option>
				<option value="mm">mm</option>
			  </select>
			</div>
			<div class="form-group">
			  <label>Current Reading</label>
			  <input type="number" class="form-control" id="current_reading" style="width:30%">
			</div>				
			<div class="form-group" >
			  <label>Maximum Quantity</label>
			  <input type="number" class="form-control" id="max_quantity" style="width:30%">
			</div>
		  </div>
		  <div class="modal-footer">
			<button class="btn btn-primary" onclick="add_tank()">Submit</button>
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
unset($_SESSION["main_station"]);
unset($_SESSION["stations"]); 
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

  function add_station(){
	window.location.href="add_station.php";
  }
  function tank(id){
	$.post("post_station.php",{id:id}, function(x){
		if(x=='Success'){
			$("#add_tank_modal").modal();
		}
	});	
  }  
 
function add_tank(){
	var tank_name = document.getElementById("tank_name").value;
	var opening_balance = document.getElementById("opening_balance").value;
	var tank_product = document.getElementById("tank_product").value;
	var tank_unit = document.getElementById("tank_unit").value;
	var current_reading = document.getElementById("current_reading").value;
	var max_quantity = document.getElementById("max_quantity").value;
	
	if(tank_name=='' || opening_balance=='' || tank_product=='' || tank_unit=='' || current_reading=='' || max_quantity==''){
		alert("Please fill the empty fields");
	}
	else{
		$.post("../db/add_tank.php",{tank_name:tank_name,opening_balance:opening_balance,tank_product:tank_product,
		tank_unit:tank_unit,current_reading:current_reading,max_quantity:max_quantity}, function(x){
		//alert(x);
			if(x=='Success'){
				//alert("Tank added successfully");
				//location.reload();
				$('#add_tank_modal').modal('toggle');
			}
			else{
				alert("Tank already exists. Please enter again...");
			}
		}); 
	}
}
 
  function edit(id){
	//alert(id);
	$.post("post_station.php",{id:id}, function(x){
		if(x=='Success'){
			window.location.href="edit_station.php?station_id="+id;
		}
	});
  }
  function remove(id){
	//alert(id);
	
	$.post("../db/delete_stations.php",{id:id}, function(x){
		if(x=='Success'){
			//alert("Station deleted successfully");
			location.reload();
		}
	});	
  }
  function tanks(id){
	$.post("post_station.php",{id:id}, function(x){
		if(x=='Success'){
			window.open('tanks.php?station_id='+id, '_blank');
			//window.location = 'tanks.php?station_id='+id;
		}
	});
  }  
  function Delete(){
	
	$.each($("input[name='table_checkbox']:checked"), function(){
		value = $(this).val();
		$.post("../db/delete_stations.php",{id:value}, function(x){
			location.reload();
		});
		
	});
	
 } 
 
 function export_stations(){
	window.location.href="export_stations.php";
 }
 
 function import_stations(){
	window.location.href="import_stations.php";
 }  
	
</script>
</body>
</html>
