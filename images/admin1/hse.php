<?php 

require_once(dirname(__FILE__).'/header/header_session.php');

$db = "(DESCRIPTION=(ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = 172.16.4.197)(PORT = 1521)))(CONNECT_DATA=(SID=ORA11G)))" ;

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = OCIError();
	echo "Connection failed" . $err[text];
}

$inspection_id = $_GET['inspection_id'];
$station = $_GET['station'];
$outlet_code = $_GET['outlet_code'];
$division = $_GET['division'];
$sales_area = $_GET['sales_area'];
$date = $_GET['date'];
$time = $_GET['time'];

$username = oci_parse($conn, "select inspectedby from inspections where inspection_id = $inspection_id");
$resusername = oci_execute($username);
$rowusername = oci_fetch_row($username);

if(is_numeric($rowusername[0])){
$fullname = oci_parse($conn, "select full_name from users where id='$rowusername[0]' and is_deleted=0 and deactivate_status=0");
$resfullname = oci_execute($fullname);
$rowfullname = oci_fetch_row($fullname);
}
else{
$fullname = oci_parse($conn, "select full_name from users where user_name='$rowusername[0]' and is_deleted=0 and deactivate_status=0");
$resfullname = oci_execute($fullname);
$rowfullname = oci_fetch_row($fullname);
}

$sql1 = oci_parse($conn, "select hse1 from hsedata where inspection_id=$inspection_id");
$res1 = oci_execute($sql1);
$row1 = oci_fetch_row($sql1);

$sql2 = oci_parse($conn, "select hse2 from hsedata where inspection_id=$inspection_id");
$res2 = oci_execute($sql2);
$row2 = oci_fetch_row($sql2);

$sql3 = oci_parse($conn, "select hse3 from hsedata where inspection_id=$inspection_id");
$res3 = oci_execute($sql3);
$row3 = oci_fetch_row($sql3);

$sql4 = oci_parse($conn, "select hse4 from hsedata where inspection_id=$inspection_id");
$res4 = oci_execute($sql4);
$row4 = oci_fetch_row($sql4);

$sql5 = oci_parse($conn, "select hse5 from hsedata where inspection_id=$inspection_id");
$res5 = oci_execute($sql5);
$row5 = oci_fetch_row($sql5);

$sql6 = oci_parse($conn, "select hse6 from hsedata where inspection_id=$inspection_id");
$res6 = oci_execute($sql6);
$row6 = oci_fetch_row($sql6);

$sql7 = oci_parse($conn, "select hse7 from hsedata where inspection_id=$inspection_id");
$res7 = oci_execute($sql7);
$row7 = oci_fetch_row($sql7);

$sql8 = oci_parse($conn, "select hse8 from hsedata where inspection_id=$inspection_id");
$res8 = oci_execute($sql8);
$row8 = oci_fetch_row($sql8);

$sql9 = oci_parse($conn, "select hse9 from hsedata where inspection_id=$inspection_id");
$res9 = oci_execute($sql9);
$row9 = oci_fetch_row($sql9);

$sql10 = oci_parse($conn, "select hse10 from hsedata where inspection_id=$inspection_id");
$res10 = oci_execute($sql10);
$row10 = oci_fetch_row($sql10);

$sql11 = oci_parse($conn, "select hse11 from hsedata where inspection_id=$inspection_id");
$res11 = oci_execute($sql11);
$row11 = oci_fetch_row($sql11);

$sql12 = oci_parse($conn, "select hse12 from hsedata where inspection_id=$inspection_id");
$res12 = oci_execute($sql12);
$row12 = oci_fetch_row($sql12);

$sql13 = oci_parse($conn, "select hse13 from hsedata where inspection_id=$inspection_id");
$res13 = oci_execute($sql13);
$row13 = oci_fetch_row($sql13);

$sqlcomment = oci_parse($conn, "select hse_comment from hsedata where inspection_id=$inspection_id");
$rescomment = oci_execute($sqlcomment);
$rowcomment = oci_fetch_row($sqlcomment);

/*
$station = $_SESSION['station'];
$outlet_code = $_SESSION['outlet_code'];
$division = $_SESSION['division'];
$sales_area = $_SESSION['sales_area'];
*/
$result=0;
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
        HSE SURVEY
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="inspections.php">Inspections</a></li>
        <li class="active">HSE Survey</li>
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
			<br>
			<div class="col-md-4">
			<b>Outlet Code:</b> <?php echo $outlet_code; ?>
			</div>
			<div class="col-md-4">
			<b>Station:</b> <?php echo $station; ?>
			</div>
			<div class="col-md-4">
			<b>Date:</b> <?php echo $date.' '.$time; ?>
			</div>
			<br><br>
			<div class="col-md-4">
			<b>Sales Officer:</b> <?php echo $rowfullname[0]; ?>
			</div>
			<div class="col-md-4">
			<b>Division:</b> <?php echo $division; ?>
			</div>
			<div class="col-md-4">
			<b>Sales Area:</b> <?php echo $sales_area; ?>
			</div>
			<br><br>
              <table  class="table table-bordered table-striped">
                <thead>
                <tr>
                  <th>HSE Survey</th>
                  <th>Result</th>
                </tr>
                </thead>
                <tbody>
				<tr>
				<td>3kg CO2. fire extinguisher with valid expiry is available for electrical room/ Diesel Generator Set</td>
				<td><?php if($row1[0]=='1'){ $result='Yes';} else if($row1[0]=='0'){ $result='No'; } else if($row1[0]=='2') { $result='NA'; } echo $result; ?></td>
               </tr>
			   <tr>
				<td>50kg DCP trolley with valid expiry is properly placed in tank area</td>
				<td><?php if($row2[0]=='1'){ $result='Yes';} else if($row2[0]=='0'){ $result='No'; } else if($row2[0]=='2') { $result='NA'; } echo $result; ?></td>
               </tr>
			   <tr>
				<td>6kg DCP fire extinguisher with valid expiry is available and properly pressurized</td>
				<td><?php if($row3[0]=='1'){ $result='Yes';} else if($row3[0]=='0'){ $result='No'; } else if($row3[0]=='2') { $result='NA'; } echo $result; ?></td>
               </tr>
			   <tr>
				<td>Earthing is properly done to all necessary equipments</td>
				<td><?php if($row4[0]=='1'){ $result='Yes';} else if($row4[0]=='0'){ $result='No'; } else if($row4[0]=='2') { $result='NA'; } echo $result; ?></td>
               </tr>
			   <tr>
				<td>All wiring is properly covered and there are no loose or open wires</td>
				<td><?php if($row5[0]=='1'){ $result='Yes';} else if($row5[0]=='0'){ $result='No'; } else if($row5[0]=='2') { $result='NA'; } echo $result; ?></td>
               </tr>
			   <tr>
				<td>Gas leakage detection system at CNG section is available and working</td>
				<td><?php if($row6[0]=='1'){ $result='Yes';} else if($row6[0]=='0'){ $result='No'; } else if($row6[0]=='2') { $result='NA'; } echo $result; ?></td>
               </tr>
			   <tr>
				<td>The following signs are clearly visible and properly placed at island or canopy columns, No smoking, Swith- Off Engine, Switch- Off Mobile</td>
				<td><?php if($row7[0]=='1'){ $result='Yes';} else if($row7[0]=='0'){ $result='No'; } else if($row7[0]=='2') { $result='NA'; } echo $result; ?></td>
               </tr>
			   <tr>
				<td>Compressors duly covered with protective guards</td>
				<td><?php if($row8[0]=='1'){ $result='Yes';} else if($row8[0]=='0'){ $result='No'; } else if($row8[0]=='2') { $result='NA'; } echo $result; ?></td>
               </tr>
			   <tr>
				<td>Bonding cable is properly intact and working</td>
				<td><?php if($row9[0]=='1'){ $result='Yes';} else if($row9[0]=='0'){ $result='No'; } else if($row9[0]=='2') { $result='NA'; } echo $result; ?></td>
               </tr>
			   <tr>
				<td>Sufficent sand buckets are available filled with clean and dry sand</td>
				<td><?php if($row10[0]=='1'){ $result='Yes';} else if($row10[0]=='0'){ $result='No'; } else if($row10[0]=='2') { $result='NA'; } echo $result; ?></td>
               </tr>
			   <tr>
				<td>Toilets are clean and properly maintained</td>
				<td><?php if($row11[0]=='1'){ $result='Yes';} else if($row11[0]=='0'){ $result='No'; } else if($row11[0]=='2') { $result='NA'; } echo $result; ?></td>
               </tr>
			   <tr>
				<td>The Shop Stop sell any explosive items like lighters, match box</td>
				<td><?php if($row12[0]=='1'){ $result='Yes';} else if($row12[0]=='0'){ $result='No'; } else if($row12[0]=='2') { $result='NA'; } echo $result; ?></td>
               </tr>
			   <tr>
				<td>The CNG compressor room is free of any hazardous or unnecessary materials</td>
				<td><?php if($row13[0]=='1'){ $result='Yes';} else if($row13[0]=='0'){ $result='No'; } else if($row13[0]=='2') { $result='NA'; } echo $result; ?></td>
               </tr>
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
			<br><br>
			<div class="col-md-12">
				<b>HSE Comment</b>			
				<input type="text" class="form-control" value="<?php echo $rowcomment[0]; ?>" readonly>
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
