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

$station = $_GET['station'];
$outlet_code = $_GET['outlet_code'];
$division = $_GET['division'];
$sales_area = $_GET['sales_area'];
$stationid = $_GET['stationid'];
$from = $_GET['from'];
$to = $_GET['to'];
$fromDate = date('d-M-Y', strtotime($from));
$toDate = date('d-M-Y', strtotime($to));
$qry_sql="";

if($from == null || $from == ''){	   
$qry_sql = "select distinct inspections.inspection_id, inspections.inspection_date, users.full_name
 FROM inspections, users where inspections.inspectedby = users.id and inspections.stationid = $stationid";		
}else{
$qry_sql = "select distinct inspections.inspection_id, inspections.inspection_date, users.full_name
 FROM inspections, users where inspections.inspectedby = users.id and inspections.stationid = $stationid and 
 inspections.inspection_date between '$fromDate' and '$toDate'";		
}
$qry_sql = $qry_sql." order by inspections.inspection_date desc";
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
        Data <?php //echo $qry_sql;?>
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Data </li>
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
				  <!--<tr>
                  <th colspan="9"><center><span style="font-size:24px; font-weight:500">Nozzle Sale</span></center></th>
				  </tr>-->
				  <tr>
                  <th width="10%">Date </th>
                  <th width="20%">Name (TM/BM)</th>
                  <th width="20%">Station Name</th>
                  <th width="10%">Station Code</th>
                  <th width="10%">Division</th>
                  <th width="10%">Sales Area</th>
				  <?php  				  
					$qry_prd = "select name, id from products where id IN(select distinct product_id from calculation WHERE 

station_id=$stationid)";
					$sql_prd = oci_parse($conn,$qry_prd);
					$res_prd = oci_execute($sql_prd);
				  while($row_prdt = oci_fetch_row($sql_prd)){  ?>
                  <th width="10%"><?php echo $row_prdt[0]; ?></th>
				  
				  <?php  } ?>
                </tr>
				</thead>
                <tbody id="123hseSafeSurvey">
				<?php while($row = oci_fetch_row($sql)){  
				$date = date('Y-m-d', strtotime($row[1]));
				?>
					<tr>
											
						<td><?php echo $date; ?></td>
						<td><?php echo $row[2]; ?></td>
						<td><?php echo $station; ?></td>
						<td><?php echo $outlet_code; ?></td>
						<td><?php echo $division; ?></td>
						<td><?php echo $sales_area; ?></td>
			<?php 
			
			$sql_prd1 = oci_parse($conn,$qry_prd);
			$res_prd1 = oci_execute($sql_prd1);
			
			while($row_prd1 = oci_fetch_row($sql_prd1))
			{
			$qry_prd_val = "select col_d from calculation WHERE product_id=". $row_prd1[1] ." and inspection_id = ".$row[0];
			$sql_prd_val = oci_parse($conn,$qry_prd_val);
			$res_prd_val = oci_execute($sql_prd_val);
			$row_prd_val = oci_fetch_row($sql_prd_val);
			?>			
			<td><span style="color:green"><button class="btn btn-success" onclick="nozzle_detail('<?php echo $date; ?>','<?php echo 

$station; ?>','<?php echo $outlet_code; ?>','<?php echo $division; ?>','<?php echo $sales_area; ?>','<?php echo $stationid; ?>','<?php echo 

$row_prd1[1]; ?>','<?php echo $row[0]; ?>')"><?php echo $row_prd_val[0]; ?></button></span></td>
				<?php   }  ?>
			</tr>
			<?php   
				} 
			?>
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
	<script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
	<script src="https://cdn.datatables.net/buttons/1.5.2/js/dataTables.buttons.min.js"></script>
	<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.flash.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
	<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.html5.min.js"></script>
	<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.print.min.js"></script>
<script>

$(document).ready(function() {
    $('#example1').DataTable( {
		'paging': false,
		dom: 'Bfrtip',
        buttons: [
            'pdf', 'excel'
        ]
    } );
});
 
function nozzle_detail(date,station_name,station_code,division,salesarea,station_id, product_id, inspection_id){
	window.open('nozzle_detail.php?station_id='+station_id+'&product_id='+product_id+'&date='+date+'&station_name='+station_name

+'&station_code='+station_code+'&division='+division+'&salesarea='+salesarea+'&inspection_id='+inspection_id,'_blank');
}    
</script>
</body>
</html>
