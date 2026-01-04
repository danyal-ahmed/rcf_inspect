<?php 
require_once(dirname(__FILE__).'/header/header_session.php');

$db = "//172.16.28.29:1521/ORA11G";

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
	$user_id = $_SESSION['user_id'];

  $sql_id = oci_parse($conn, "select max(id) from logs");			
	$res_id = oci_execute($sql_id);
	$row_id = oci_fetch_row($sql_id);
	$id = $row_id[0]+1;
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'View Station Gain Loss',:user_id,CURRENT_TIMESTAMP,0,'Inspection')");			
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs);
			
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

$station = $_GET['station'];
$outlet_code = $_GET['outlet_code'];
$division = $_GET['division'];
$sales_area = $_GET['sales_area'];
$all_inspections = $_SESSION['inspection_query']; // used in all calculations below

$sql_stations_ids = "select distinct id from stations where outlet_code = '$outlet_code'";
$stations_ids = oci_parse($conn,$sql_stations_ids);
$res_stations_ids = oci_execute($stations_ids);
$row = oci_fetch_row($stations_ids);

// fetch first inspection ids ordered by date
$sql_first_insp = $all_inspections." and i.stationid = $row[0] order by i.inspection_id asc";
$inspections_query_first = oci_parse($conn,$sql_first_insp);
$res_first_insp = oci_execute($inspections_query_first);
$row_first = oci_fetch_row($inspections_query_first);
$first_insp_id = $row_first[0];

// first inspection date
$first_date = oci_parse($conn,"select inspection_date from inspections where inspection_id=$first_insp_id");
$res_first_date = oci_execute($first_date);
$row_first_date = oci_fetch_row($first_date);
$first_insp_date = $row_first_date[0];

// fetch last inspection ids ordered by date
$sql_last_insp = $all_inspections." and i.stationid = $row[0] order by i.inspection_id desc";
$inspections_query_last = oci_parse($conn,$sql_last_insp);
$res_last_insp = oci_execute($inspections_query_last);
$row_last = oci_fetch_row($inspections_query_last);
$last_insp_id = $row_last[0];

// last inspection date
$last_date = oci_parse($conn,"select inspection_date from inspections where inspection_id=$last_insp_id");
$res_last_date = oci_execute($last_date);
$row_last_date = oci_fetch_row($last_date);
$last_insp_date = $row_last_date[0];

?>
<!DOCTYPE html>
<html>
<head>
	<?php require_once(dirname(__FILE__).'/includes/datatables_include.php');?>
	<style>
	.table-bordered td, .table-bordered th,.table{
			border-color: grey !important;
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
      <h1><center>
        Station Gain / Loss</center>
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="inspections.php">Inspections</a></li>
        <li class="active">Inspection</li>
      </ol>
    </section>
	
	  <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">
    
          <div class="box">
					<!-- /.box-header -->
					<div class="box-body">
					<br>
					<div class="col-md-6">
					<b>Station Name:</b> <?php echo $station; ?>
					</div>
					<div class="col-md-6">
					<b>Outlet Code:</b> <?php echo $outlet_code; ?>
					</div>
					<br><br>	
					<div class="col-md-6">
					<b>Division:</b> <?php echo $division; ?>
					</div>
					<div class="col-md-6">
					<b>Sales Area:</b> <?php echo $sales_area; ?>
					</div>
					<br><br>

			  <table class="table table-bordered">
              <thead style="background-color:#2296BF; color:white; font-size:16px">
								<tr>
									<th colspan="7">Stock Variation</th>
								</tr>
							</thead>
							<thead>
								<tr>
										<th></th>
										<th>Item Description</th>
											<?php
												$sql_products = oci_parse($conn, "select name from products where id IN (select distinct product_id from calculation WHERE station_id = ".$row[0]." and inspection_id IN (".$all_inspections.") )");
												$res_products = oci_execute($sql_products);
													while($row_products = oci_fetch_row($sql_products)){
													echo '<th>'.$row_products[0].'</th>';
												}
											?>
                </tr>
              </thead>
              <tbody>
                <tr>
                	<td>A</td><td>Previous Physical Stock (Total of all tanks)</td>
									<?php
									$sql_products = oci_parse($conn, "select distinct product_id from calculation where station_id = ".$row[0]." and inspection_id IN (".$all_inspections.")");
									$result_products = oci_execute($sql_products);

										while($rowproducts = oci_fetch_row($sql_products)){
										$col_a = oci_parse($conn, "select col_a from calculation where product_id = $rowproducts[0] and station_id= $row[0] and inspection_id = $first_insp_id ");
										$res_col_a = oci_execute($col_a);
										$row_col_a = oci_fetch_row($col_a);  
										echo '<td>'.$row_col_a[0].'</td>'; 
									} ?>
								</tr>
								<tr>
									<td>B</td><td>Purchase as per PSO Invoice (SAP) between two inspections</td>
									<?php
									$sql_products = oci_parse($conn, "select distinct product_id from calculation where station_id = ".$row[0]." and inspection_id IN (".$all_inspections.")");
									$result_products = oci_execute($sql_products);

										while($rowproducts = oci_fetch_row($sql_products)){ 

											$sql_product_name = oci_parse($conn, "SELECT * FROM products WHERE id=$rowproducts[0]");
											$res_product_name = oci_execute($sql_product_name);
											$rowproduct_name = oci_fetch_row($sql_product_name); 

										//$col_b = oci_parse($conn, "select sum(col_b) from calculation where product_id = $rowproducts[0] and station_id= $row[0] and inspection_id IN (".$all_inspections.")");
										$col_b;
										if($first_insp_date == $last_insp_date){
											$col_b = oci_parse($conn, "SELECT sum(quantity) FROM purchase_f WHERE dealer_code='$outlet_code' AND created_date = TO_DATE('$first_insp_date','dd-MM-YY') AND product='$rowproduct_name[1]' AND is_used=1");
											file_put_contents("colBQuery.txt","SELECT sum(quantity) FROM purchase_f WHERE dealer_code='$outlet_code' AND created_date = TO_DATE('$first_insp_date','dd-MM-YY') AND product='$rowproduct_name[1]' AND is_used=1");
										}else{
											$col_b = oci_parse($conn, "SELECT sum(quantity) FROM purchase_f WHERE dealer_code='$outlet_code' AND created_date BETWEEN TO_DATE('$first_insp_date','dd-MM-YY') AND TO_DATE('$last_insp_date','dd-MM-YY') AND product='$rowproduct_name[1]' AND is_used=1");
											file_put_contents("colBQuery.txt","SELECT sum(quantity) FROM purchase_f WHERE dealer_code='$outlet_code' AND created_date BETWEEN TO_DATE('$first_insp_date','dd-MM-YY') AND TO_DATE('$last_insp_date','dd-MM-YY') AND product='$rowproduct_name[1]' AND is_used=1");
										}
										$res_col_b = oci_execute($col_b);
										$row_col_b = oci_fetch_row($col_b);  
										echo '<td>'.$row_col_b[0].'</td>'; 
									} ?>
								</tr>
								<tr>
									<td>C=A+B</td><td>A+B Available for Sale</td>
									<?php
									$sql_products = oci_parse($conn, "select distinct product_id from calculation where station_id = ".$row[0]." and inspection_id IN (".$all_inspections.")");
									$result_products = oci_execute($sql_products);

										while($rowproducts = oci_fetch_row($sql_products)){ 
										$col_c = oci_parse($conn, "select sum(col_c) from calculation where product_id = $rowproducts[0] and station_id= $row[0] and inspection_id IN (".$all_inspections.")");
										$res_col_c = oci_execute($col_c);
										$row_col_c = oci_fetch_row($col_c);  
										echo '<td>'.$row_col_c[0].'</td>'; 
									} ?>
								</tr>
								<tr>
									<td>D</td><td>Sales as per meter reading (Nozzle sales)</td>
									<?php
									$sql_products = oci_parse($conn, "select distinct product_id from calculation where station_id = ".$row[0]." and inspection_id IN (".$all_inspections.")");
									$result_products = oci_execute($sql_products);

										while($rowproducts = oci_fetch_row($sql_products)){ 
										$col_d = oci_parse($conn, "select sum(col_d) from calculation where product_id = $rowproducts[0] and station_id= $row[0] and inspection_id IN (".$all_inspections.")");
										$res_col_d = oci_execute($col_d);
										$row_col_d = oci_fetch_row($col_d);  
										echo '<td>'.$row_col_d[0].'</td>'; 
									} ?>
								</tr>
								<tr>
									<td>E=C-D</td><td>C-D Book Stock</td>
									<?php
									$sql_products = oci_parse($conn, "select distinct product_id from calculation where station_id = ".$row[0]." and inspection_id IN (".$all_inspections.")");
									$result_products = oci_execute($sql_products);

										while($rowproducts = oci_fetch_row($sql_products)){ 
										$col_e = oci_parse($conn, "select sum(col_e) from calculation where product_id = $rowproducts[0] and station_id= $row[0] and inspection_id IN (".$all_inspections.")");
										$res_col_e = oci_execute($col_e);
										$row_col_e = oci_fetch_row($col_e);  
										echo '<td>'.$row_col_e[0].'</td>'; 
									} ?>
								</tr>
								<tr>
									<td>F</td><td>Current Physical Stock (Total of all tanks)</td>
									<?php
									$sql_products = oci_parse($conn, "select distinct product_id from calculation where station_id = ".$row[0]." and inspection_id IN (".$all_inspections.")");
									$result_products = oci_execute($sql_products);

										while($rowproducts = oci_fetch_row($sql_products)){ 
										$col_f = oci_parse($conn, "select sum(col_f) from calculation where product_id = $rowproducts[0] and station_id= $row[0] and inspection_id = $last_insp_id ");
										$res_col_f = oci_execute($col_f);
										$row_col_f = oci_fetch_row($col_f);  
										echo '<td>'.$row_col_f[0].'</td>'; 
									} ?>
								</tr>
								<tr>
									<td>F-E</td><td>F-E Gain / Loss</td>
									<?php
									$sql_products = oci_parse($conn, "select distinct product_id from calculation where station_id = ".$row[0]." and inspection_id IN (".$all_inspections.")");
									$result_products = oci_execute($sql_products);

										while($rowproducts = oci_fetch_row($sql_products)){ 
										$col_result = oci_parse($conn, "select sum(col_result) from calculation where product_id = $rowproducts[0] and station_id= $row[0] and inspection_id IN (".$all_inspections.")");
										$res_col_result = oci_execute($col_result);
										$row_col_result = oci_fetch_row($col_result); 
										if($row_col_result[0]>=0){	
										echo '<td style="background-color:green; color:white">'.$row_col_result[0].'</td>'; } else{
										echo '<td style="background-color:red; color:white">'.$row_col_result[0].'</td>'; }
									} ?>
                </tr>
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

<div id="send_mail" class="modal fade" role="dialog">
	  <div class="modal-dialog">

		<!-- Modal content-->
		<div class="modal-content">
		  <div class="modal-header">
			<button type="button" class="close" data-dismiss="modal">&times;</button>
			<center><h3 class="modal-title">Send Mail</h3></center>
		  </div>
		  <div class="modal-body">
			<div class="form-group">
			  <label>Email</label>
			  <input type="text" class="form-control" id="email" style="width:50%"></input>
			</div>
		  </div>
		  <div class="modal-footer">
			<button class="btn btn-success" data-dismiss="modal" onclick="mail('<?php echo $inspection_id; ?>','<?php echo $station; ?>','<?php echo $outlet_code; ?>','<?php echo $division; ?>','<?php echo $sales_area; ?>','<?php echo $date; ?>')">Send</button>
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

	
</script>
</body>
</html>
