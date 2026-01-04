<?php 
require_once(dirname(__FILE__).'/header/header_session.php');
$_SESSION['main_inspections']='main_inspections';
$_SESSION['inspections']='inspections';

$role_id = $_SESSION['role_id'];

$db = "//172.16.28.29:1521/ORA11G";

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
    $user_id = $_SESSION['user_id'];
	$role = $_SESSION['role'];
	
    $sql_id = oci_parse($conn, "select max(id) from logs");			
	$res_id = oci_execute($sql_id);
	$row_id = oci_fetch_row($sql_id);
	$id = $row_id[0]+1;
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'View Stations',:user_id,CURRENT_TIMESTAMP,0,'Stations')");			
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs);
	
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

$gainlossdeviation = oci_parse($conn, "select value from gainlossdeviation where id=1");
$resgainlossdeviation = oci_execute($gainlossdeviation);
$rowgainlossdeviation = oci_fetch_row($gainlossdeviation);

if($role == 'Admin'){
$sql = oci_parse($conn, "select * from inspections where is_deleted=0 and deactivate_status=0 and inspection_date >= add_months(sysdate, -6)  order by inspection_date desc");
//$sql = oci_parse($conn, "select * from inspections where is_deleted=0 and deactivate_status=0 and inspection_date >= add_months(sysdate, -6) order by inspection_date desc");
$res = oci_execute($sql); } else{
$sql = oci_parse($conn, "select * from inspections where is_deleted=0 and deactivate_status=0 and inspection_date >= add_months(sysdate, -6) and stationid in (select distinct station_id from user_station where user_id=$user_id and is_deleted=0) order by inspection_date desc");
$res = oci_execute($sql); }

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
        Inspections
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Inspections</li>
      </ol>
    </section>
	<div style="padding-left:12px;padding-top:10px">
		<button class="btn btn-success" onclick="export_inspections()">Export Inspections</button>
		<?php 
		$check_role = oci_parse($conn, "select role from roles where id=$role_id");
		$res_check_role = oci_execute($check_role);
		$row_check_role = oci_fetch_array($check_role);
		$role = strtoupper($row_check_role[0]);
		if($role=='ADMIN'){ ?>
		<button class="btn btn-danger" onclick="Delete()">Delete</button>
		<button class="btn btn-warning" onclick="Deactivate()">Deactivate</button>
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
                  <th width="10%">Outlet Code</th>
                  <th width="10%">Division</th>
                  <th width="10%">Sales Area</th>
                  <th>User ID</th>
                  <th width="10%">Date</th>
                  <th width="8%">Time</th>
                  <th width="35%">Action</th>
                </tr>
                </thead>
                <tbody>
				<?php 
				while($row = oci_fetch_array($sql)){ 
					$sqlgainloss = "select col_result from calculation where inspection_id=$row[inspection_id]";
					$resgainloss = oci_execute($sqlgainloss);
					$rowgainloss = oci_fetch_row($sqlgainloss);
					
					$sql1 = oci_parse($conn, "select name,outlet_code,station_type,outlet_category from stations where id=$row[STATIONID] and is_deleted=0");
					$res1 = oci_execute($sql1);
					$row1 = oci_fetch_row($sql1);
					$station = $row1[0];
					$outlet_code = $row1[1];
					$station_type = $row1[2];
					$outlet_category = $row1[3];
					
					$sql2 = oci_parse($conn, "select ss.salesarea_id, s.name from salesarea_station ss, sales_areas s where ss.salesarea_id=s.id and ss.station_id=$row[STATIONID] and ss.is_deleted=0");
					$res2 = oci_execute($sql2);
					$row2 = oci_fetch_row($sql2);
					$salesarea_id = $row2[0]; 
					$salesarea = $row2[1]; 
					
					if($salesarea_id!=''){
						$sql3 = oci_parse($conn, "select d.name from divisions d, sales_areas s where s.division_id=d.id and s.id=$salesarea_id and s.is_deleted=0 and d.is_deleted=0");
						$res3 = oci_execute($sql3);
						$row3 = oci_fetch_row($sql3);						
						$division = $row3[0];
					}
					else{
						$division='';
					}
					
					$sqlhsesurvey = oci_parse($conn, "select survey_result from hsedata where inspection_id=$row[INSPECTION_ID]");
					$reshsesurvey = oci_execute($sqlhsesurvey);
					$rowhsesurvey = oci_fetch_row($sqlhsesurvey);
					
					$sqlfcsurvey = oci_parse($conn, "select survey_result from forecourtdata where inspection_id=$row[INSPECTION_ID]");
					$resfcsurvey = oci_execute($sqlfcsurvey);
					$rowfcsurvey = oci_fetch_row($sqlfcsurvey);

					$inspected_by="";

					if(is_numeric($row['INSPECTEDBY'])){
						$inspection_user = oci_parse($conn, "select user_name from users where id=$row[INSPECTEDBY]");
						$resuser = oci_execute($inspection_user);
						$rowuser = oci_fetch_row($inspection_user);
						$inspected_by = $rowuser[0];
					} else{
						$inspected_by = $row['INSPECTEDBY'];
					}
					
						
					$calculation = oci_parse($conn, "select * from calculation where inspection_id=$row[INSPECTION_ID]");
					$rescalculation = oci_execute($calculation);
					
					while($rowcalculation = oci_fetch_array($calculation)){
						if($rowcalculation['COL_RESULT'] < 0){
							$gainlossresult = "success";
						}else{
							$b = $rowcalculation['COL_B'];
							$b_result = ($b) * ($rowgainlossdeviation[0]);
							if($rowcalculation['COL_RESULT'] > $b_result){
								$gainlossresult = "danger";
								break;
							}else{
								$gainlossresult = "success";
							}
						
						}
					}
					
					//$inspection_date = date_format($row['INSPECTIONDATE'],"Y/m/d H:i:s");
					$inspection_date = date('d-M-Y', strtotime($row['INSPECTION_DATE']));
					
				?>
                <tr>
                  <td><input type="checkbox" name="table_checkbox" value="<?php echo $row['INSPECTION_ID'];?>"></td>
                  <td><?php echo $station; ?></td>
                  <td><?php echo $outlet_code; ?></td>
                  <td><?php echo $division; ?></td>
                  <td><?php echo $salesarea; ?></td>
                  <td><?php echo $inspected_by; ?></td>
                  <td><?php echo $inspection_date; ?></td>
                  <td><?php echo $row['INSPECTIONTIME']; ?></td>
				  <td>
				 <?php if($gainlossresult == 'success'){ ?>
                  <button class="btn btn-success" onclick="inspection('<?php echo $row['INSPECTION_ID'];?>','<?php echo $station; ?>','<?php echo $outlet_code; ?>','<?php echo $division; ?>','<?php echo $salesarea; ?>','<?php echo $inspection_date; ?>','<?php echo $row['INSPECTIONTIME']; ?>','<?php echo $station_type; ?>','<?php echo $outlet_category; ?>')">Inspection</button><?php }else{ ?>
                  <button class="btn btn-danger" onclick="inspection('<?php echo $row['INSPECTION_ID'];?>','<?php echo $station; ?>','<?php echo $outlet_code; ?>','<?php echo $division; ?>','<?php echo $salesarea; ?>','<?php echo $inspection_date; ?>','<?php echo $row['INSPECTIONTIME']; ?>','<?php echo $station_type; ?>','<?php echo $outlet_category; ?>')">Inspection</button><?php } ?>
				  <?php if($rowhsesurvey[0]=='SAFE'){ ?>
                  <button class="btn btn-success" onclick="hse('<?php echo $row['INSPECTION_ID'];?>','<?php echo $station; ?>','<?php echo $outlet_code; ?>','<?php echo $division; ?>','<?php echo $salesarea; ?>','<?php echo $inspection_date; ?>','<?php echo $row['INSPECTIONTIME']; ?>')">HSE</button><?php }else{ ?>
                  <button class="btn btn-danger" onclick="hse('<?php echo $row['INSPECTION_ID'];?>','<?php echo $station; ?>','<?php echo $outlet_code; ?>','<?php echo $division; ?>','<?php echo $salesarea; ?>','<?php echo $inspection_date; ?>','<?php echo $row['INSPECTIONTIME']; ?>')">HSE</button><?php } ?>
                  <?php if($rowfcsurvey[0]=='GOOD'){ ?>
				  <button class="btn btn-success" onclick="forecourt('<?php echo $row['INSPECTION_ID'];?>','<?php echo $station; ?>','<?php echo $outlet_code; ?>','<?php echo $division; ?>','<?php echo $salesarea; ?>','<?php echo $inspection_date; ?>','<?php echo $row['INSPECTIONTIME']; ?>')">FORECOURT</button><?php }else if($rowfcsurvey[0]=='AVERAGE'){ ?>
				  <button class="btn btn-warning" onclick="forecourt('<?php echo $row['INSPECTION_ID'];?>','<?php echo $station; ?>','<?php echo $outlet_code; ?>','<?php echo $division; ?>','<?php echo $salesarea; ?>','<?php echo $inspection_date; ?>','<?php echo $row['INSPECTIONTIME']; ?>')">FORECOURT</button><?php }else{ ?>
				  <button class="btn btn-danger" onclick="forecourt('<?php echo $row['INSPECTION_ID'];?>','<?php echo $station; ?>','<?php echo $outlet_code; ?>','<?php echo $division; ?>','<?php echo $salesarea; ?>','<?php echo $inspection_date; ?>','<?php echo $row['INSPECTIONTIME']; ?>')">FORECOURT</button><?php }?>
				  <?php if($role=='ADMIN'){ ?>
				  <button class="btn btn-danger" onclick="remove(<?php echo $row['INSPECTION_ID'];?>)"><span class="glyphicon glyphicon-remove"></span></button>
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
                  <th width="10%">Outlet Code</th>
                  <th width="10%">Division</th>
                  <th width="10%">Sales Area</th>
                  <th>User ID</th>
                  <th width="10%">Date</th>
                  <th width="8%">Time</th>
                  <th width="35%">Action</th>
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
unset($_SESSION["inspections"]); 
?>

<script type="text/javascript">

document.getElementById("example2").style.display = "none";
//$("#example1").tablesorter();
/*
$(document).ready(function(){
	$('.input-daterange').datepicker({
	});
	
	$(function(){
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
	
	$.post("../db/get_inspections.php",{}, function(x){

	   var data = JSON.parse(x);
	   for(var i=0; i<data.length;i++){
			$('#example1').append('<tr><td></td><td>'+data[i].station+'</td><td>'+data[i].outlet_code+'</td><td>'+data[i].division+'</td><td>'+data[i].salesarea+'</td><td>'+data[i].inspectedby+'</td><td>'+data[i].date+'</td><td>'+data[i].time+'</td><td><button class="btn btn-primary" onclick="inspection(\'' + data[i].inspection_id + '\',\'' + data[i].station + '\',\'' + data[i].outlet_code + '\',\'' + data[i].division + '\',\'' + data[i].salesarea + '\',\'' + data[i].date + '\',\'' + data[i].time + '\',\'' + data[i].station_type + '\',\'' + data[i].outlet_category + '\')" type="button">Inspection</button></td>'+'</tr>');
			//,'+data[i].station+','+data[i].outlet_code+','+data[i].division+','+data[i].salesarea+','+data[i].date+','+data[i].time+','+data[i].station_type+','+data[i].outlet_category+
		}
	});
	
});
*/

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
		$.post("../db/get_inspections.php",{fromDate:fromDate,toDate:toDate}, function(x){
			var table = document.getElementById("example2");
			var rowCount = table.rows.length;

			for(var j=rowCount-1;j>0;j--){
				table.deleteRow(j);
			}
			var data = JSON.parse(x);
			for(var i=0; i<data.length;i++){
				//alert(data[i].hseresult);
				if(data[i].role == 'Admin'){
					$('#example2').append('<tr><td><input type="checkbox" name="table_checkbox" value="'+data[i].inspection_id+'"></td><td>'+data[i].station+'</td><td>'+data[i].outlet_code+'</td><td>'+data[i].division+'</td><td>'+data[i].salesarea+'</td><td>'+data[i].inspectedby+'</td><td>'+data[i].date+'</td><td>'+data[i].time+'</td><td><button class="'+data[i].gainlossresult+'" onclick="inspection(\''+data[i].inspection_id+'\',\''+data[i].station+'\',\''+data[i].outlet_code+'\',\''+data[i].division+'\',\''+data[i].salesarea+'\',\''+data[i].date+'\',\''+data[i].time+'\',\''+data[i].station_type+'\',\''+data[i].outlet_category+'\')" type="button">Inspection</button>&nbsp;<button class="'+data[i].hseresult+'" onclick="hse(\''+data[i].inspection_id+'\',\''+data[i].station+'\',\''+data[i].outlet_code+'\',\''+data[i].division+'\',\''+data[i].salesarea+'\',\''+data[i].date+'\',\''+data[i].time+'\')" type="button">HSE</button>&nbsp;<button class="'+data[i].fcresult+'" onclick="forecourt(\''+data[i].inspection_id+'\',\''+data[i].station+'\',\''+data[i].outlet_code+'\',\''+data[i].division+'\',\''+data[i].salesarea+'\',\''+data[i].date+'\',\''+data[i].time+'\')" type="button">FORECOURT</button>&nbsp;<button class="btn btn-danger" onclick="remove(\''+data[i].inspection_id+'\')" type="button"><span class="glyphicon glyphicon-remove"></span></button></td>'+'</tr>');
				}else{
					$('#example2').append('<tr><td><input type="checkbox" name="table_checkbox" value="'+data[i].inspection_id+'"></td><td>'+data[i].station+'</td><td>'+data[i].outlet_code+'</td><td>'+data[i].division+'</td><td>'+data[i].salesarea+'</td><td>'+data[i].inspectedby+'</td><td>'+data[i].date+'</td><td>'+data[i].time+'</td><td><button class="'+data[i].gainlossresult+'" onclick="inspection(\''+data[i].inspection_id+'\',\''+data[i].station+'\',\''+data[i].outlet_code+'\',\''+data[i].division+'\',\''+data[i].salesarea+'\',\''+data[i].date+'\',\''+data[i].time+'\',\''+data[i].station_type+'\',\''+data[i].outlet_category+'\')" type="button">Inspection</button>&nbsp;<button class="'+data[i].hseresult+'" onclick="hse(\''+data[i].inspection_id+'\',\''+data[i].station+'\',\''+data[i].outlet_code+'\',\''+data[i].division+'\',\''+data[i].salesarea+'\',\''+data[i].date+'\',\''+data[i].time+'\')" type="button">HSE</button>&nbsp;<button class="'+data[i].fcresult+'" onclick="forecourt(\''+data[i].inspection_id+'\',\''+data[i].station+'\',\''+data[i].outlet_code+'\',\''+data[i].division+'\',\''+data[i].salesarea+'\',\''+data[i].date+'\',\''+data[i].time+'\')" type="button">FORECOURT</button></td>'+'</tr>');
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
	$.post("../db/delete_inspections.php",{id:id}, function(x){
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
		$.post("../db/delete_inspections.php",{id:value}, function(x){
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
 
 function inspection(id,station,outlet_code,division,sales_area,date,time,station_type,outlet_category){
	//alert(station+','+outlet_code+','+division+','+sales_area); 

	window.open('inspection.php?inspection_id='+id+'&station='+station+'&outlet_code='+outlet_code+'&division='+division+'&sales_area='+sales_area+'&date='+date+'&time='+time+'&station_type='+station_type+'&outlet_category='+outlet_category, '_blank');
 }
 
 function hse(id,station,outlet_code,division,sales_area,date,time){
	//alert(station+','+outlet_code+','+division+','+sales_area); 

	window.open('hse.php?inspection_id='+id+'&station='+station+'&outlet_code='+outlet_code+'&division='+division+'&sales_area='+sales_area+'&date='+date+'&time='+time, '_blank');
 }
 
 function forecourt(id,station,outlet_code,division,sales_area,date,time){
	//alert(station+','+outlet_code+','+division+','+sales_area); 

	window.open('forecourt.php?inspection_id='+id+'&station='+station+'&outlet_code='+outlet_code+'&division='+division+'&sales_area='+sales_area+'&date='+date+'&time='+time, '_blank');
 } 
 
 function export_inspections(){
	window.location.href="export_inspections.php";
 }
 
 function import_inspections(){
	window.location.href="import_inspections.php";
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
