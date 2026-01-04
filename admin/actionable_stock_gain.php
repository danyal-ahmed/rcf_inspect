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


$gainlossdeviation = oci_parse($conn, "select value from gainlossdeviation where id=1");
$resgainlossdeviation = oci_execute($gainlossdeviation);
$rowgainlossdeviation = oci_fetch_row($gainlossdeviation);

$inspec_qry = $_SESSION['inspection_qry'];

$qry_prd = "select name, id from products where id IN(select distinct product_id from calculation WHERE col_result >= 0 and inspection_id IN(".$inspec_qry.")) order by id";
$sql_prd = oci_parse($conn,$qry_prd);
$res_prd = oci_execute($sql_prd);

$qry_sql = "select distinct inspections.inspection_date, users.full_name, stations.name,stations.outlet_code, divisions.name, sales_areas.name,inspections.inspection_id
 FROM inspections 
 inner join calculation ON inspections.inspection_id = calculation.inspection_id
 inner join stations ON inspections.stationid = stations.id
 inner join users ON inspections.inspectedby = users.id
 inner join salesarea_station ON stations.id = salesarea_station.station_id
 inner join sales_areas ON salesarea_station.salesarea_id = sales_areas.id
 inner join divisions ON divisions.id = sales_areas.division_id
       WHERE calculation.col_result >= 0 and inspections.inspection_id IN(".$inspec_qry.")";
				
					
$sql = oci_parse($conn,$qry_sql);
$res = oci_execute($sql);

$arrayInspections = array();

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
	INVENTORY GAIN  <?php //echo $qry_sql;?>
	<small></small>
  </h1>
  <ol class="breadcrumb">
	<li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
	<li class="active">INVENTORY GAIN</li>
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
			  <?php  while($row_prd = oci_fetch_row($sql_prd)){  ?>
			  <th width="10%"><?php echo $row_prd[0]; ?></th>
			  
			  <?php  } ?>
			</tr>
			</thead>
			<tbody id="123hseSafeSurvey">
			<?php  while($row = oci_fetch_row($sql)){ 
				$inspection_id = $row[6];
				$arrayInspections[] = $inspection_id;
				//if (!in_array($arrayInspections, $inspection_id)){
				$date = date('d-m-Y', strtotime($row[0]));
				
				$calculation = oci_parse($conn, "select * from calculation where inspection_id=$inspection_id");
				$rescalculation = oci_execute($calculation);
				
				while($rowcalculation = oci_fetch_array($calculation)){
				
					$b = $rowcalculation['COL_B'];
					$b_result = ($b) * ($rowgainlossdeviation[0]);
					if($rowcalculation['COL_RESULT'] > $b_result){ ?>
							<tr>			
								<td><?php echo $date; ?></td>
								<td><?php echo $row[1]; ?></td>
								<td><?php echo $row[2]; ?></td>
								<td><?php echo $row[3]; ?></td>
								<td><?php echo $row[4]; ?></td>
								<td><?php echo $row[5]; ?></td>
								<?php 
								
								$sql_prd1 = oci_parse($conn,$qry_prd);
								$res_prd1 = oci_execute($sql_prd1);
								
								while($row_prd1 = oci_fetch_row($sql_prd1))
								{
								$qry_prd_val = "select col_result from calculation WHERE col_result >= 0 and product_id=". $row_prd1[1] ." and inspection_id = ".$row[6] ;
								$sql_prd_val = oci_parse($conn,$qry_prd_val);
								$res_prd_val = oci_execute($sql_prd_val);
								$row_prd_val = oci_fetch_row($sql_prd_val);
								?>			
								<td><span style="color:green"><?php echo $row_prd_val[0]; ?></span></td>
								<?php   }  ?>
							</tr>
					<?php }else{
						// no action
						}
					
						
					} 
					//}					
				} ?>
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
   
    
</script>
</body>
</html>
