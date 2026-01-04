<?php 
require_once(dirname(__FILE__).'/header/header_session.php');

$role_id = $_SESSION['role_id'];
$db = "//172.16.28.29:1521/ORA11G";
if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}


//$inspec_qry = $_SESSION['inspection_qry'];

$station = $_GET['station'];
$outlet_code = $_GET['outlet_code'];
$division = $_GET['division'];
$sales_area = $_GET['sales_area'];
$from = $_GET['from'];
$to = $_GET['to'];
$fromDate = date('d-M-Y',strtotime($from));
$toDate = date('d-M-Y',strtotime($to));
$qry_sql="";

if($from == null || $from == ''){
$qry_sql = "select distinct creation_date from purchase_f where dealer_code='$outlet_code' order by creation_date desc"; 
} else{
//$qry_sql = "select distinct creation_date from purchase_f where dealer_code='$outlet_code'"; }
$qry_sql = "select distinct creation_date from purchase_f where dealer_code='$outlet_code' and creation_date between '$fromDate' and '$toDate' order by creation_date desc"; 
}
			
$sql = oci_parse($conn,$qry_sql);
$res = oci_execute($sql);

//unset($_SESSION['inspection_qry']);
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
				  <tr>
                  <th width="20%">Date </th>
                  <th width="20%">Station Name</th>
                  <th width="10%">Station Code</th>
                  <th width="10%">Division</th>
                  <th width="10%">Sales Area</th>
				  <?php  
				  $qry_product = "select distinct product from purchase_f where dealer_code='$outlet_code'";			
$sql_product = oci_parse($conn,$qry_product);
$res_product = oci_execute($sql_product);
while($row_prdt = oci_fetch_row($sql_product)){  ?>
				  <th width="10%"><?php echo $row_prdt[0];?></th>
				  <?php } ?>
				  <!--<th width="10%">Quantity</th> -->
                </tr>
				</thead>
                <tbody id="123hseSafeSurvey">
				<?php while($row = oci_fetch_row($sql)){  
				$date = date('Y-m-d' , strtotime($row[0]));
				$date1 = date('d-M-Y' , strtotime($row[0]));
				?>
					<tr>
						<td><?php echo $date; ?></td>
						<td><?php echo $station; ?></td>
						<td><?php echo $outlet_code; ?></td>
						<td><?php echo $division; ?></td>
						<td><?php echo $sales_area; ?></td>
						<?php 
						$sql_product1 = oci_parse($conn,$qry_product);
						$res_product1 = oci_execute($sql_product1);
						while($row_prd = oci_fetch_row($sql_product1)){  
						 $qry_qty_sum = "select sum(quantity) from purchase_f where dealer_code='$outlet_code' and 
product='$row_prd[0]' and creation_date='$date1'";			
						 $sql_qty_sum = oci_parse($conn,$qry_qty_sum);
						 $res_qty_sum = oci_execute($sql_qty_sum);
						 $row_qty_sum = oci_fetch_row($sql_qty_sum);
						 if($row_qty_sum[0] == '' || $row_qty_sum[0] == null || $row_qty_sum[0] == 0){
							$row_qty_sum[0] = 0;
						 }
						?>
						<td><button class="btn btn-success" onclick="sap_details('<?php echo $outlet_code;?>','<?php echo 

$date1;?>','<?php echo $row_prd[0];?>')"><?php echo $row_qty_sum[0]; ?></button></td>
						<?php  }  ?>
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
} );
  
function sap_details(dealer_code,date,product){
//alert("yo");
	window.open('sales_details.php?dealer_code='+dealer_code+'&date='+date+'&product='+product,'_blank');
}  
    
</script>
</body>
</html>
