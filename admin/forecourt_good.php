<?php 
require_once(dirname(__FILE__).'/header/header_session.php');
//session_start();
$role_id = $_SESSION['role_id'];
$db = "//172.16.28.29:1521/ORA11G";
if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}



$inspec_qry = $_SESSION['inspection_query'];

$qry_sql = "select inspections.inspection_date, users.full_name, stations.name,stations.outlet_code, divisions.name, sales_areas.name,inspections.inspection_id,inspections.inspectiontime 
 FROM inspections 
 inner join forecourtdata ON inspections.inspection_id = forecourtdata.inspection_id
 inner join stations ON inspections.stationid = stations.id
 inner join users ON inspections.inspectedby = users.id
 inner join salesarea_station ON stations.id = salesarea_station.station_id
 inner join sales_areas ON salesarea_station.salesarea_id = sales_areas.id
 inner join divisions ON divisions.id = sales_areas.division_id
       WHERE forecourtdata.survey_result='GOOD' and inspections.inspection_id IN(".$inspec_qry.")";
				
					
$sql = oci_parse($conn,$qry_sql);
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
        FORECOURT SURVEY GOOD RETAIL OUTLETS 
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">FORECOURT SURVEY GOOD</li>
      </ol>
    </section>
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
                  <th width="20%">Date </th>
                  <th width="20%">Name (TM/BM)</th>
                  <th width="20%">Station Name</th>
                  <th width="10%">Station Code</th>
                  <th width="10%">Division</th>
                  <th width="10%">Sales Area</th>
                  <th width="10%">Details</th>
                </tr>
				</thead>
                <tbody id="123hseSafeSurvey">
				<?php  
				$query1 = oci_parse($conn, $inspec_qry);
				$res_inspection = oci_execute($query1);

				while($row_inspection = oci_fetch_row($query1)){
				$qry_sql = "select inspections.inspection_date, users.full_name, stations.name,stations.outlet_code, divisions.name, sales_areas.name,inspections.inspection_id,inspections.inspectiontime 
				 FROM inspections 
				 inner join forecourtdata ON inspections.inspection_id = forecourtdata.inspection_id
				 inner join stations ON inspections.stationid = stations.id
				 inner join users ON inspections.inspectedby = users.id
				 inner join salesarea_station ON stations.id = salesarea_station.station_id
				 inner join sales_areas ON salesarea_station.salesarea_id = sales_areas.id
				 inner join divisions ON divisions.id = sales_areas.division_id
			     WHERE forecourtdata.survey_result='GOOD' and inspections.inspection_id = $row_inspection[0]";
													
				$sql = oci_parse($conn,$qry_sql);
				$res = oci_execute($sql);
				
				while($row = oci_fetch_row($sql)){ 
				$date = date('d-m-Y', strtotime($row[0]));
				?>
					<tr>
					
						<td><?php echo $date; ?></td>
						<td><?php echo $row[1]; ?></td>
						<td><?php echo $row[2]; ?></td>
						<td><?php echo $row[3]; ?></td>
						<td><?php echo $row[4]; ?></td>
						<td><?php echo $row[5]; ?></td>
						<td><button class="btn btn-success" name="HSE_button" onclick="good_detail('<?php echo $row[3]; ?>','<?php echo $row[2]; ?>','<?php echo $row[4]; ?>','<?php echo $row[5]; ?>','<?php echo $row[6]; ?>','<?php echo $date; ?>','<?php echo $row[7]; ?>','<?php echo $row[1]; ?>')" type="button">FORECOURT</button></td>
					
					</tr>
					<?php  } } ?>
                </tbody>
               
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
   
function good_detail(outlet_code,station_name,div_name,sales_area,inspection_id,date,time,user)
{			
	window.open('forecourt_good_detail.php?inspection_id='+inspection_id+'&station_name='+station_name+'&outlet_code='+outlet_code+'&div_name='+div_name+'&sales_area='+sales_area+'&date='+date+'&time='+time+'&user='+user , '_blank');
}   
</script>
</body>
</html>
