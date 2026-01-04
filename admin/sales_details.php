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


//$inspec_qry = $_SESSION['inspection_qry'];

$dealer_code = $_GET['dealer_code'];
$created_date = $_GET['date'];
$product = $_GET['product'];

$qry_sql = "select timestamp, invoice_no, product, quantity from purchase_f where dealer_code='$dealer_code' and creation_date='$created_date' and product='$product'";
//$qry_sql = "select timestamp, invoice_no, quantity from purchase_f where dealer_code='$dealer_code' and creation_date='$created_date'";			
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
        Sales Details <?php //echo $qry_sql;?>
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Sales Details </li>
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
                  <th>Date </th>
                  <th>Invoice No.</th>
                  <th>Product</th>
				  <th>Quantity</th>
                </tr>
				</thead>
                <tbody id="123hseSafeSurvey">
				<?php while($row = oci_fetch_row($sql)){  
				$date = date('d-m-Y h-i-s' , strtotime($row[0]));
				?>
					<tr>
											
						<td><?php echo $date; ?></td>
						<td><?php echo $row[1]; ?></td>
						<td><?php echo $row[2]; ?></td>
						<td><?php echo $row[3]; ?></td>
			<?php 
			
			// $sql_prd1 = oci_parse($conn,$qry_prd);
			// $res_prd1 = oci_execute($sql_prd1);
			
			// while($row_prd1 = oci_fetch_row($sql_prd1))
			// {
			// //$qry_prd_val = "select col_result from calculation WHERE product_id=". $row_prd1[1] ." and inspection_id = ".$row[6] ;
		
		// //file_put_contents("a.txt",$qry_prd_val);
			// $sql_prd_val = oci_parse($conn,$qry_prd_val);
			// $res_prd_val = oci_execute($sql_prd_val);
			// $row_prd_val = oci_fetch_row($sql_prd_val);
			?>			
		<!--	<td><span style="color:green"><?php// echo $row_prd_val[0]; ?>&nbsp; Litres</span></td>-->
				<?php  // } ?>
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
    
</script>
</body>
</html>
