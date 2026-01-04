<?php 
require_once(dirname(__FILE__).'/header/header_session.php');
$_SESSION['main_inspections']='main_inspections';
$_SESSION['tank_lorry_inspections']='tank_lorry_inspections';

$role_id = $_SESSION['role_id'];

$db = "//172.16.28.29:1521/ORA11G";

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
    $user_id = $_SESSION['user_id'];
	$role = $_SESSION['role'];
	$issuperadmin = $_SESSION['issuperadmin'];
	$isadmin = $_SESSION['isadmin'];
	
    $sql_id = oci_parse($conn, "select max(id) from logs");			
	$res_id = oci_execute($sql_id);
	$row_id = oci_fetch_row($sql_id);
	$id = $row_id[0]+1;
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'View Tank Lorry Inspections',:user_id,CURRENT_TIMESTAMP,0,'Tank Lorry Inspections')");			
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs);
	
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

$sql = oci_parse($conn, "select * from tank_lorry_inspections where is_deleted=0 and is_blocked=0 and visit_date >= add_months(sysdate, -6)  order by visit_date desc");
$res = oci_execute($sql); 

?>
<!DOCTYPE html>
<html>
<head>
	<?php require_once(dirname(__FILE__).'/includes/datatables_include.php');?>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/js/bootstrap-datepicker.js"></script>
	<!--<script type="text/javascript" src="tablesorter/jquery-latest.js"></script>-->
	<script type="text/javascript" src="tablesorter/jquery.tablesorter.min.js"></script>
	<link rel="stylesheet" href="tablesorter/style.css">
	
<style>
* {
  box-sizing: border-box;
}

#myInput {
  width: 100%;
  font-size: 16px;
  padding: 7px 15px 7px 15px;
  border: 1px solid #ddd;
  margin-bottom: 12px;
}

table, th, td {
    border: 1px solid #ECECEC;
    border-collapse: collapse;
}
th, td {
    padding: 15px;
}
</style>

</head>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <?php require_once(dirname(__FILE__).'/header/header.php');?>	

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	<!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Tank Lorry Inspections
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Tank Lorry Inspections</li>
      </ol>
    </section>
	<div style="padding-left:12px;padding-top:10px">
		<button class="btn btn-success" onclick="export_inspections()">Export Inspections</button>
		<?php 
		if($issuperadmin==1){ ?>
		<button class="btn btn-danger" onclick="Delete()">Delete</button>
		<!--<button class="btn btn-warning" onclick="Deactivate()">Deactivate</button>-->
		<?php } ?>
	</div>
	
    <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">
    
          <div class="box">
			<br>
			<div class="col col-lg-4">
				</div>
				<div class="col col-lg-5">
				</div>
				<div class="col col-sm-3">
				<input type="text" id="myInput" placeholder="Search" title="Type in a name">
				</div>	
			<center>
            <div class="form-group" style="width:50%">		
				<div class="input-group input-daterange">
					<input type="text" id="min" class="form-control" value="" placeholder="Start Date">		
					<span class="input-group-addon">to</span>					
					<input type="text" id="max" class="form-control" value="" placeholder="End Date">
				</div>			
				<br>
				<center>
				<button class="btn btn-primary" onclick="fromto()">Submit</button>
				<button class="btn btn-danger" onclick="removeFilter()">Remove Filter</button>
				</center>
			</div>
			</center>
            <div class="box-body">
			<div class="table-responsive">
              <table id="example1"  class="table table-bordered table-striped tablesorter">
                <thead>
                <tr>
                  <th></th>
                  <th width="17%">Station Name</th>
                  <th width="17%">Storage Location</th>
                  <th>Outlet Code</th>
                  <th>Van Reg No.</th>
                  <th>Date</th>
                  <th>Time</th>
                  <th width="20%">Action</th>
                </tr>
                </thead>
                <tbody>
				<?php 
				while($row = oci_fetch_array($sql)){ 
					if($row['STATION_ID'] == 0 || $row['STATION_ID'] == null){
						$station = '';
						$station_outlet_code = '';
					}else{
						$sql1 = oci_parse($conn, "select name,outlet_code from stations where id=$row[STATION_ID] and is_deleted=0");
						$res1 = oci_execute($sql1);
						$row1 = oci_fetch_row($sql1);
						$station = $row1[0];
						$station_outlet_code = $row1[1]; 
					}
					
					if($row['LOC_ID'] == 0 || $row['LOC_ID'] == null){
						$loc = '';
						$loc_code = '';
					}else{
						$sql1 = oci_parse($conn, "select storage_location_name,storage_location_code from storage_locations where storage_location_id=$row[LOC_ID] and is_deleted=0");
						$res1 = oci_execute($sql1);
						$row1 = oci_fetch_row($sql1);
						$loc = $row1[0];
						$loc_code = $row1[1]; 
					}
					
					$inspected_by="";
					$inspection_user = oci_parse($conn, "select user_name from users where id=$row[USER_ID]");
					$resuser = oci_execute($inspection_user);
					$rowuser = oci_fetch_row($inspection_user);
					$inspected_by = $rowuser[0];
					
					$van_reg_num="";
					$sql_van = oci_parse($conn, "select van_reg_num from vans where van_id=$row[VAN_ID]");
					$resvan = oci_execute($sql_van);
					$rowvan = oci_fetch_row($sql_van);
					$van_reg_num = $rowvan[0];
					
					$visit_date = date('Y-m-d', strtotime($row['VISIT_DATE']));
					
					
				?>
                <tr>
                  <td><input type="checkbox" name="table_checkbox" value="<?php echo $row['TANK_LORRY_INSPECTION_ID'];?>"></td>
                  <td><?php echo $station; ?></td>
                  <td><?php echo $loc; ?></td>
                  <td><?php if($row['LOC_ID'] == 0 || $row['LOC_ID'] == null){ echo $station_outlet_code; } else{ echo $loc_code; } ?></td>
                  <td><?php echo $van_reg_num; ?></td>
                  <td><?php echo $visit_date; ?></td>
                  <td><?php echo $row['VISIT_TIME']; ?></td>
				  <td>
                  <button class="btn btn-primary" onclick="inspection('<?php echo $row['TANK_LORRY_INSPECTION_ID'];?>','<?php echo $station; ?>','<?php echo $station_outlet_code; ?>','<?php echo $loc; ?>','<?php echo $loc_code; ?>','<?php echo $van_reg_num; ?>','<?php echo $inspected_by; ?>','<?php echo $visit_date; ?>','<?php echo $row['VISIT_TIME']; ?>')">View Inspection</button>
                  <?php if($issuperadmin==1){ ?>
				  <button class="btn btn-danger" onclick="remove(<?php echo $row['TANK_LORRY_INSPECTION_ID'];?>)"><span class="glyphicon glyphicon-remove"></span></button>
                  <?php } ?>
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
			  <table id="example2"  class="table table-bordered table-striped tablesorter">
                <thead>
                <tr>
                  <th></th>
                  <th width="17%">Station Name</th>
                  <th width="17%">Storage Location</th>
                  <th width="10%">Outlet Code</th>
                  <th width="16%">Van Reg No.</th>
                  <th width="10%">Date</th>
                  <th width="10%">Time</th>
                  <th width="20%">Action</th>
                </tr>
                </thead>
                <tbody>
				</tbody>
			   </table>
			  <br>
			  <label id="table_label" style="font-weight:normal"></label>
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
	
  <?php require_once(dirname(__FILE__).'/footer/footer.php');?>

</div>
<!-- ./wrapper -->

<!-- jQuery 3 
<script src="../bower_components/jquery/dist/jquery.min.js"></script>-->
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
unset($_SESSION["main_inspections"]);
unset($_SESSION["tank_lorry_inspections"]); 
?>

<script type="text/javascript">

document.getElementById("example2").style.display = "none";

var count = document.getElementById("example1").rows.length;
count = count - 1;
document.getElementById('table_label').innerHTML = "Showing "+count+" entries";

$("#myInput").keyup(function () {
    var value = this.value.toLowerCase().trim();

    $("table tr").each(function (index) {
        if (!index) return;
        $(this).find("td").each(function () {
            var id = $(this).text().toLowerCase().trim();
            var not_found = (id.indexOf(value) == -1);
            $(this).closest('tr').toggle(!not_found);
            return not_found;
        });
	});
	var count = document.getElementById("example1").rows.length;
	count = count - 1;
	document.getElementById('table_label').innerHTML = "Showing "+count+" entries";

});

$(document).ready(function(){
    $('.input-daterange').datepicker({
	});
	$("#example1").tablesorter(); 	
}); 
	
	/*
  $(function () {
    $('#example1').DataTable({
      'paging'      : true,
      'lengthChange': true,
      'searching'   : true,
      'ordering'    : true,
      'info'        : false,
      'autoWidth'   : true
    })
  })*/
  
  
  function fromto(){
	
	var fromDate = document.getElementById('min').value;  
	var toDate = document.getElementById('max').value;  
	
	//alert(fromDate+" - "+toDate);
	if(fromDate=='' || toDate==''){
		alert("Please select a valid date");
	}
	else{
		document.getElementById("example1").style.display = "none";
		document.getElementById("example2").style.display = "block";
		$.post("../db/get_tl_inspections.php",{fromDate:fromDate,toDate:toDate}, function(x){
			var table = document.getElementById("example2");
			var rowCount = table.rows.length;

			for(var j=rowCount-1;j>0;j--){
				table.deleteRow(j);
			}
			var data = JSON.parse(x);
			for(var i=0; i<data.length;i++){
				//alert(data[i].hseresult);
				if(data[i].inspected_by == 'admin'){
					$('#example2').append('<tr><td><input type="checkbox" name="table_checkbox" value="'+data[i].inspection_id+'"></td><td>'+data[i].station+'</td><td>'+data[i].loc+'</td><td>'+data[i].outlet_code+'</td><td>'+data[i].van_reg_num+'</td><td>'+data[i].inspection_date+'</td><td>'+data[i].time+'</td><td><button class="btn btn-primary" onclick="inspection(\''+data[i].inspection_id+'\',\''+data[i].station+'\',\''+data[i].station_outlet_code+'\',\''+data[i].loc+'\',\''+data[i].loc_code+'\',\''+data[i].van_reg_num+'\',\''+data[i].inspected_by+'\',\''+data[i].inspection_date+'\',\''+data[i].time+'\')" type="button">View Inspection</button>&nbsp;<button class="btn btn-danger" onclick="remove(\''+data[i].inspection_id+'\')" type="button"><span class="glyphicon glyphicon-remove"></span></button></td>'+'</tr>');
				}else{
					$('#example2').append('<tr><td><input type="checkbox" name="table_checkbox" value="'+data[i].inspection_id+'"></td><td>'+data[i].station+'</td><td>'+data[i].loc+'</td><td>'+data[i].outlet_code+'</td><td>'+data[i].van_reg_num+'</td><td>'+data[i].inspection_date+'</td><td>'+data[i].time+'</td><td><button class="btn btn-primary" onclick="inspection(\''+data[i].inspection_id+'\',\''+data[i].station+'\',\''+data[i].station_outlet_code+'\',\''+data[i].loc+'\',\''+data[i].loc_code+'\',\''+data[i].van_reg_num+'\',\''+data[i].inspected_by+'\',\''+data[i].inspection_date+'\',\''+data[i].time+'\')" type="button">View Inspection</button></td>'+'</tr>');
				}
			}
			$("#example2").tablesorter(); 
			var count = document.getElementById("example2").rows.length;
			count = count - 1;
			document.getElementById('table_label').innerHTML = "Showing "+count+" entries";
			
		});
	}
  }
  
  function remove(id){
	$.post("../db/delete_tank_lorry_inspections.php",{id:id}, function(x){
		if(x=='Success'){
			location.reload();
		}
	});	
  }
  
  function removeFilter(){
	location.reload();
  }
 
  function Delete(){	
	$.each($("input[name='table_checkbox']:checked"), function(){
		value = $(this).val();
		$.post("../db/delete_tank_lorry_inspections.php",{id:value}, function(x){
			location.reload();
		});
		
	});	
 } 
 
   function Deactivate(){	
	$.each($("input[name='table_checkbox']:checked"), function(){
		value = $(this).val();
		$.post("../db/deactivate_inspections.php",{id:value}, function(x){
			location.reload();
		});
		
	});	
 } 
 
 function inspection(id,station,station_outlet_code,loc,loc_code,van_reg_num,inspected_by,date,time){
	window.open('tank_lorry_inspection.php?inspection_id='+id+'&station='+station+'&station_outlet_code='+station_outlet_code+'&loc='+loc+'&loc_code='+loc_code+'&van_reg_num='+van_reg_num+'&inspected_by='+inspected_by+'&date='+date+'&time='+time, '_blank');
 }

 function export_inspections(){
	window.location.href="export_tank_lorry_inspections.php";
 }
 
 function import_inspections(){
	window.location.href="import_tank_lorry_inspections.php";
 }  
	
	
$.fn.dataTableExt.afnFiltering.push(
    function(oSettings, aData, iDataIndex){
        var dateStart = $("#min").val();
		var dateEnd = $("#max").val();
		//alert(dateStart+','+dateEnd);
		// aData represents the table structure as an array of columns, so the script access the date value 
        // in the first column of the table via aData[0]
        var evalDate= aData[6];
		
		if(dateStart){
		    if(dateEnd){
			    if (evalDate >= dateStart && evalDate <= dateEnd) {
					return true;
				}
				else {
					return false;
				}
			}else{
		    return true;
			}
			
		}else{
		    return true;
		}  
});
/*		
var oTable = $('#example1').dataTable({
    'paging'      : true,
      'lengthChange': true,
      'searching'   : true,
      'ordering'    : true,
      'info'        : true,
      'autoWidth'   : true
});
*/
$('#min,#max').datepicker({
    format: "dd-mm-yyyy",
    weekStart: 1,
    daysOfWeekHighlighted: "0",
    autoclose: true,
    todayHighlight: true
});


</script>
</body>
</html>
