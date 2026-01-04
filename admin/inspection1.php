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
	
	$sql_logs = oci_parse($conn, "insert into logs(id,description,user_id,date_time,is_deleted,module) values (:id,'View Inspection Report',:user_id,CURRENT_TIMESTAMP,0,'Inspection')");			
	oci_bind_by_name($sql_logs, ':id', $id);
	oci_bind_by_name($sql_logs, ':user_id', $user_id);
	$res_logs = oci_execute($sql_logs);
			
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

$inspection_id = $_GET['inspection_id'];
$station = $_GET['station'];
$outlet_code = $_GET['outlet_code'];
$division = $_GET['division'];
$sales_area = $_GET['sales_area'];
$date = $_GET['date'];
$time = $_GET['time'];
$station_type = $_GET['station_type'];
$outlet_category = $_GET['outlet_category'];

$_SESSION['inspection_id']=$inspection_id;
$_SESSION['station']=$station;
$_SESSION['outlet_code']=$outlet_code;
$_SESSION['division']=$division;
$_SESSION['sales_area']=$sales_area;
$_SESSION['date']=$date;
$_SESSION['time']=$time;
$_SESSION['station_type']=$station_type;
$_SESSION['outlet_category']=$outlet_category;

$main_date = date('d-m-Y', strtotime($date));

$hse_questions = '';
$fc_questions = '';

$sql = oci_parse($conn, "select tank_id,tank_reading,creation_date,flush,remarks,remarks_date,product_id from tanksreadings where inspection_id=$inspection_id");
$res = oci_execute($sql);

$sqln = oci_parse($conn, "select nozzle_id,nozzle_reading,creation_date,defected,reset,special_remarks,special_reading,product_id from nozzlesreadings where inspection_id=$inspection_id");
$resn = oci_execute($sqln);

$sql1 = oci_parse($conn, "select purpose,comments from inspections_v where inspection_id=$inspection_id");
$res1 = oci_execute($sql1);
$row1 = oci_fetch_row($sql1);

$sqlhserating = oci_parse($conn, "select hse_rating,hse_questions from inspections_v where inspection_id=$inspection_id");
$reshserating = oci_execute($sqlhserating);
$rowhserating = oci_fetch_row($sqlhserating);
if($rowhserating[0]==''){
	$rowhserating[0]=0;
}

$hse_questions = $rowhserating[1];

$sqlfcrating = oci_parse($conn, "select forecourt_rating,forecourt_questions from inspections_v where inspection_id=$inspection_id");
$resfcrating = oci_execute($sqlfcrating);
$rowfcrating = oci_fetch_row($sqlfcrating);
if($rowfcrating[0]==''){
	$rowfcrating[0]=0;
}

$fc_questions = $rowfcrating[1];

$sqlhsesurvey = oci_parse($conn, "select survey_result from hsedata where inspection_id=$inspection_id");
$reshsesurvey = oci_execute($sqlhsesurvey);
$rowhsesurvey = oci_fetch_row($sqlhsesurvey);

$sqlfcsurvey = oci_parse($conn, "select survey_result from forecourtdata where inspection_id=$inspection_id");
$resfcsurvey = oci_execute($sqlfcsurvey);
$rowfcsurvey = oci_fetch_row($sqlfcsurvey);

$query = oci_parse($conn, "select distinct image_name from images where inspection_id = '$inspection_id'");
$result = oci_execute($query);

$sqlcalculation = oci_parse($conn, "select * from calculation where inspection_id = '$inspection_id'");
$resultcalculation = oci_execute($sqlcalculation);

$bot_training = oci_parse($conn, "select wow_training from inspections_v where inspection_id = '$inspection_id'");
$result_bot = oci_execute($bot_training);
$row_bot = oci_fetch_row($bot_training);

$username = oci_parse($conn, "select inspectedby from inspections_v where inspection_id = $inspection_id");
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

$count=0;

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
        Inspection Report</center>
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="inspections.php">Inspections</a></li>
        <li class="active">Inspection</li>
      </ol>
    </section>
	<div style="padding-left:12px;padding-top:10px">
		<button class="btn btn-primary" onclick="pdf('<?php echo $inspection_id; ?>','<?php echo $station; ?>','<?php echo $outlet_code; ?>','<?php echo $division; ?>','<?php echo $sales_area; ?>','<?php echo $date; ?>','<?php echo $time; ?>','<?php echo $station_type; ?>','<?php echo $outlet_category; ?>')">Export to Pdf</button>
		<button class="btn btn-success" onclick="excel()">Export to Excel</button>
		<button class="btn btn-info" onclick="send_mail()">Send Mail</button>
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
			<br>
			<div class="col-md-4">
			<b>Outlet Code:</b> <?php echo $outlet_code; ?>
			</div>
			<div class="col-md-4">
			<b>Station Name:</b> <?php echo $station; ?>
			</div>
			<div class="col-md-4">
			<b>Date:</b> <?php echo $main_date.' '.$time; ?>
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
			<div class="col-md-4">
			<b>Station Type:</b> <?php echo $station_type; ?>
			</div>
			<div class="col-md-4">
			<b>Outlet Category:</b> <?php echo $outlet_category; ?>
			</div>
			<br><br><br>
			<div class="table-responsive">
              <table class="table table-bordered">
                <thead style="background-color:#2296BF; color:white; font-size:16px">
                <tr>
                  <th>Survey Name</th>
                  <th>Maximum</th>
                  <th>Score</th>
                  <th>%</th>
                  <th>Survey Rating</th>
                </tr>
                </thead>
                <tbody>
				<tr>
				<td>HSE Survey</td>
				<td>13</td>
				<td><?php echo $rowhserating[0]; ?>/<?php echo $hse_questions; ?></td>
				<td><?php echo number_format(($rowhserating[0]/$hse_questions)*(100), 2, '.', ','); ?>%</td>
				<td><?php echo $rowhsesurvey[0]; ?></td>
				</tr>
				<tr>
				<td>Forecourt Survey</td>
				<td>14</td>
				<td><?php echo $rowfcrating[0]; ?>/<?php echo $fc_questions; ?></td>
				<td><?php echo number_format(($rowfcrating[0]/$fc_questions)*(100), 2, '.', ','); ?>%</td>
				<td><?php echo $rowfcsurvey[0]; ?></td>
				</tr>
                </tbody>
              </table>
			  <br><br>
			  <table class="table table-bordered">
                <thead style="background-color:#2296BF; color:white; width:100%; font-size:16px">
                <tr>
                  <th colspan="2">Comments</th> 
                </tr>
                </thead>
                <tbody>
				<tr>
				<td><b>Purpose</b></td>
				<td><?php echo $row1[0]; ?></td>
				</tr>
				<tr>
				<td><b>Comment</b></td>
				<td><?php echo $row1[1]; ?></td>
				</tr>
				<tr>
				<td><b>Attachment</b></td>
				<td><?php while($row = oci_fetch_array($query))
				{	
					echo "<a href='".$row['IMAGE_NAME']."' target='_blank'><img style='height:100px; width:100px; border:1px solid #D7D7D7;' src='".$row['IMAGE_NAME']."' /></a>";
					echo "&nbsp;&nbsp;&nbsp;";
					$count++;
					if($count == 5)
					{
						echo "<br><br>";
					}
					//echo $count;
				} ?></td>
				</tr>
				<tr>
				<td><b>Checked various aspects of wow training</b></td>
				<td><?php if($row_bot[0]==1){ ?>
					<input type="checkbox" onclick="return false;" checked> <?php } else{ ?>
					<input type="checkbox" onclick="return false;"> <?php }?></td>
				</tr>
                </tbody>
              </table>
			  <br><br>
			  <table class="table table-bordered">
                <thead style="background-color:#2296BF; color:white; font-size:16px">
                <tr>
				<th colspan="9">Tank Reading</th>
				</tr>
				</thead>
				<thead>
				<tr>
                  <th>Date</th>
				  <th>Product</th>
				  <th>Tank Name</th>
                  <th>Current Reading</th>
                  <th>Previous Reading</th>
                  <th>Opening Balance</th>
                  <th>Tank Maximum Reading</th>
                  <th>Tank Flush</th>
                  <th>Flush Comment</th>
                </tr>
                </thead>
                <tbody>
				<?php
				while($row = oci_fetch_row($sql)){ 
					$sql2 = oci_parse($conn, "select * from tanks where id = $row[0]");
					$res2 = oci_execute($sql2);
					$row2 = oci_fetch_row($sql2);
					
					$sql3 = oci_parse($conn, "select name from products where id = $row[6]");
					$res3 = oci_execute($sql3);
					$row3 = oci_fetch_row($sql3);
					
					$sqltankprevious = oci_parse($conn, "select tank_reading from (select tank_reading from tanksreadings where inspection_id<$inspection_id and tank_id=$row[0] order by id desc) where ROWNUM=1");
					$restankprevious = oci_execute($sqltankprevious);
					$rowtankprevious = oci_fetch_row($sqltankprevious);
					
					$token = strtok($row[2], " ");
					$date = $token;
					$date1 = date('d-m-Y', strtotime($date));
					$flushdate = date('m-d-Y', strtotime($row[5]));
					
				?>
                <tr>
                  <td><?php echo $date1; ?></td>
				  <td><?php echo $row3[0]; ?></td>
                  <td><?php echo $row2[1]; ?></td>
                  <td><?php echo $row[1]; ?></td>
                  <td><?php echo $rowtankprevious[0]; ?></td>
                  <td><?php echo $row2[4]; ?></td>
                  <td><?php echo $row2[5]; ?></td>
                  <td><?php if($row[3]==1){ echo 'Yes ('.$flushdate.')'; } else{ echo ''; } ?></td>
                  <td><?php echo $row[4]; ?></td>
                </tr>
                <?php } ?>
                </tbody>
              </table>
			  <br><br>
			  <table class="table table-bordered">
                <thead style="background-color:#2296BF; color:white; font-size:16px">
                <tr>
				<th colspan="12">Nozzle Reading</th>
				</tr>
				</thead>
				<thead>
				<tr>
                  <th>Date</th>
				  <th>Nozzle Number</th>
				  <th>Nozzle Product</th>
				  <th>Tank Name</th>
				  <th>Nozzle Name</th>
                  <th>Nozzle Current Reading</th>
                  <th>Nozzle Previous Reading</th>
                  <th>Opening Balance</th>
                  <th>Nozzle Maximum Reading</th>               
                  <th>Nozzle Defected</th>
                  <th>Special Reading Reset</th>
                  <th>Comments Reset</th>
                </tr>
                </thead>
                <tbody>
				<?php
				while($rown = oci_fetch_row($sqln)){ 
					$sql2n = oci_parse($conn, "select * from nozzles where id = $rown[0]");
					$res2n = oci_execute($sql2n);
					$row2n = oci_fetch_row($sql2n);
					
					$sql3n = oci_parse($conn, "select name from products where id = $rown[7]");
					$res3n = oci_execute($sql3n);
					$row3n = oci_fetch_row($sql3n);
					
					$sql4n = oci_parse($conn, "select name from tanks where id = $row2n[2]");
					$res4n = oci_execute($sql4n);
					$row4n = oci_fetch_row($sql4n);
					
					$sqlnozzleprevious = oci_parse($conn, "select nozzle_reading from (select nozzle_reading from nozzlesreadings where inspection_id<$inspection_id and nozzle_id=$rown[0] order by id desc) where ROWNUM=1");
					$resnozzleprevious = oci_execute($sqlnozzleprevious);
					$rownozzleprevious = oci_fetch_row($sqlnozzleprevious);
					
					$token = strtok($rown[2], " ");
					$date = $token;
					$date1 = date('d-m-Y', strtotime($date));
				?>
                <tr>
                  <td><?php echo $date1; ?></td>
				  <td><?php echo $row2n[12]; ?></td>
				  <td><?php echo $row3n[0]; ?></td>
                  <td><?php echo $row4n[0]; ?></td>
                  <td><?php echo $row2n[1]; ?></td>
                  <td><?php echo $rown[1]; ?></td>
                  <td><?php echo $rownozzleprevious[0]; ?></td>
                  <td><?php echo $row2n[4]; ?></td>
                  <td><?php echo $row2n[5]; ?></td>                 
                  <td><?php if($rown[3]=='1'){ echo 'Defected'; } else { echo ''; } ?></td>
                  <td><?php if($rown[4]==1){ echo $rown[6]; } else{ echo '0'; } ?></td>
                  <td><?php echo $rown[5]; ?></td>
                </tr>
                <?php } ?>
                </tbody>
              </table>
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
				
				while($rowcalculation = oci_fetch_row($sqlcalculation)){ 
					
					$sql_products = oci_parse($conn, "select name from products where id = $rowcalculation[2]");
					$res_products = oci_execute($sql_products);
				    while($row_products = oci_fetch_row($sql_products)){
						echo '<th>'.$row_products[0].'</th>';
					}
				}
				?>
                </tr>
                </thead>
                <tbody>
				<?php	/*
				while($rowcalculation = oci_fetch_row($sqlcalculation)){ 
					$col_a = "select col_a from calculation where product_id = $rowcalculation[2]";
					$res_col_a = oci_execute($col_a) or die ($col_a);
					$row_col_a = oci_fetch_row($sql_col_a);
					
					$col_b = "select col_b from calculation where product_id = $rowcalculation[2]";
					$res_col_b = oci_execute($col_b) or die ($col_b);
					$row_col_b = oci_fetch_row($sql_col_b);
					
					$col_c = "select col_c from calculation where product_id = $rowcalculation[2]";
					$res_col_c = oci_execute($col_c) or die ($col_c);
					$row_col_c = oci_fetch_row($sql_col_c);
					
					$col_d = "select col_d from calculation where product_id = $rowcalculation[2]";
					$res_col_d = oci_execute($col_d) or die ($col_d);
					$row_col_d = oci_fetch_row($sql_col_d);
					
					$col_e = "select col_e from calculation where product_id = $rowcalculation[2]";
					$res_col_e = oci_execute($col_e) or die ($col_e);
					$row_col_e = oci_fetch_row($sql_col_e);
					
					$col_f = "select col_f from calculation where product_id = $rowcalculation[2]";
					$res_col_f = oci_execute($col_f) or die ($col_f);
					$row_col_f = oci_fetch_row($sql_col_f);
					
					$col_result = "select col_result from calculation where product_id = $rowcalculation[2]";
					$res_col_result = oci_execute($col_result) or die ($col_result);
					$row_col_result = oci_fetch_row($sql_col_result);
				}*/
				?>
                <tr>
                  <td>A</td><td>Previous Physical Stock (Total of all tanks)</td>
				<?php
				$sql_products = oci_parse($conn, "select product_id from calculation where inspection_id = '$inspection_id'");
				$result_products = oci_execute($sql_products);

				  while($rowproducts = oci_fetch_row($sql_products)){ 
					$col_a = oci_parse($conn, "select col_a from calculation where product_id = $rowproducts[0] and inspection_id=$inspection_id");
					$res_col_a = oci_execute($col_a);
					$row_col_a = oci_fetch_row($col_a);  
					echo '<td>'.$row_col_a[0].'</td>'; 
				} ?>
                </tr>
				<tr>
                  <td>B</td><td>Purchase as per PSO Invoice (SAP) between two inspections</td>
				<?php
				$sql_products = oci_parse($conn, "select product_id from calculation where inspection_id = '$inspection_id'");
				$result_products = oci_execute($sql_products);

				  while($rowproducts = oci_fetch_row($sql_products)){ 
					$col_b = oci_parse($conn, "select col_b from calculation where product_id = $rowproducts[0] and inspection_id=$inspection_id");
					$res_col_b = oci_execute($col_b);
					$row_col_b = oci_fetch_row($col_b);  
					echo '<td>'.$row_col_b[0].'</td>'; 
				} ?>
                </tr>
				<tr>
                  <td>C=A+B</td><td>A+B Available for Sale</td>
				<?php
				$sql_products = oci_parse($conn, "select product_id from calculation where inspection_id = '$inspection_id'");
				$result_products = oci_execute($sql_products);

				  while($rowproducts = oci_fetch_row($sql_products)){ 
					$col_c = oci_parse($conn, "select col_c from calculation where product_id = $rowproducts[0] and inspection_id=$inspection_id");
					$res_col_c = oci_execute($col_c);
					$row_col_c = oci_fetch_row($col_c);  
					echo '<td>'.$row_col_c[0].'</td>'; 
				} ?>
                </tr>
				<tr>
                  <td>D</td><td>Sales as per meter reading (Nozzle sales)</td>
				<?php
				$sql_products = oci_parse($conn, "select product_id from calculation where inspection_id = '$inspection_id'");
				$result_products = oci_execute($sql_products);

				  while($rowproducts = oci_fetch_row($sql_products)){ 
					$col_d = oci_parse($conn, "select col_d from calculation where product_id = $rowproducts[0] and inspection_id=$inspection_id");
					$res_col_d = oci_execute($col_d);
					$row_col_d = oci_fetch_row($col_d);  
					echo '<td>'.$row_col_d[0].'</td>'; 
				} ?>
                </tr>
				<tr>
                  <td>E=C-D</td><td>C-D Book Stock</td>
				<?php
				$sql_products = oci_parse($conn, "select product_id from calculation where inspection_id = '$inspection_id'");
				$result_products = oci_execute($sql_products);

				  while($rowproducts = oci_fetch_row($sql_products)){ 
					$col_e = oci_parse($conn, "select col_e from calculation where product_id = $rowproducts[0] and inspection_id=$inspection_id");
					$res_col_e = oci_execute($col_e);
					$row_col_e = oci_fetch_row($col_e);  
					echo '<td>'.$row_col_e[0].'</td>'; 
				} ?>
                </tr>
				<tr>
                  <td>F</td><td>Current Physical Stock (Total of all tanks)</td>
				<?php
				$sql_products = oci_parse($conn, "select product_id from calculation where inspection_id = '$inspection_id'");
				$result_products = oci_execute($sql_products);

				  while($rowproducts = oci_fetch_row($sql_products)){ 
					$col_f = oci_parse($conn, "select col_f from calculation where product_id = $rowproducts[0] and inspection_id=$inspection_id");
					$res_col_f = oci_execute($col_f);
					$row_col_f = oci_fetch_row($col_f);  
					echo '<td>'.$row_col_f[0].'</td>'; 
				} ?>
                </tr>
				<tr>
                  <td>F-E</td><td>F-E Gain / Loss</td>
				<?php
				$sql_products = oci_parse($conn, "select product_id from calculation where inspection_id = '$inspection_id'");
				$result_products = oci_execute($sql_products);

				  while($rowproducts = oci_fetch_row($sql_products)){ 
					$col_result = oci_parse($conn, "select col_result from calculation where product_id = $rowproducts[0] and inspection_id=$inspection_id");
					$res_col_result = oci_execute($col_result);
					$row_col_result = oci_fetch_row($col_result); 
					if($row_col_result[0]>=0){	
					echo '<td style="background-color:green; color:white">'.$row_col_result[0].'</td>'; } else{
					echo '<td style="background-color:red; color:white">'.$row_col_result[0].'</td>'; }
				} ?>
                </tr>
                </tbody>
              </table>
			  <!--
			  <br><br>
			  <table class="table table-bordered">
                <thead style="background-color:#2296BF; color:white; font-size:16px">
                <tr>
				<th colspan="9">Stock Variation</th>
				</tr>
				</thead>
				<thead>
				<tr>
                  <th>Inspection ID</th>
				  <th>Product</th>
                  <th>A</th>
                  <th>B</th>
                  <th>C=A+B</th>
                  <th>D</th>
                  <th>E=C-D</th>
                  <th>F</th>
                  <th>Result=F-E</th>
                </tr>
                </thead>
                <tbody>
				<?php
				while($rowcalculation = oci_fetch_row($sqlcalculation)){ 
					
					$sql = oci_parse($conn, "select name from products where id = $rowcalculation[2]");
					$res = oci_execute($sql);
					$row = oci_fetch_row($sql);
					//$c=($rowcalculation[3])+($rowcalculation[4]);
				?>
                <tr>
                  <td><?php echo $rowcalculation[1]; ?></td>
                  <td><?php echo $row[0]; ?></td>
                  <td><?php echo $rowcalculation[5]; ?></td>
                  <td><?php echo $rowcalculation[6]; ?></td>
                  <td><?php echo $rowcalculation[7]; ?></td>
                  <td><?php echo $rowcalculation[8]; ?></td>
                  <td><?php echo $rowcalculation[9]; ?></td>
                  <td><?php echo $rowcalculation[10]; ?></td>
                  <td><?php echo $rowcalculation[11]; ?></td>
                </tr>
                <?php } ?>
                </tbody>
              </table>-->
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

 function send_mail(){
	$("#send_mail").modal();
 } 
 function excel(){
	window.location.href="export_inspection_excel.php"; 
 }
 
 function pdf(id,station,outlet_code,division,sales_area,date,time,station_type,outlet_category){
	window.open('export_inspection_pdf.php?inspection_id='+id+'&station='+station+'&outlet_code='+outlet_code+'&division='+division+'&sales_area='+sales_area+'&date='+date+'&time='+time+'&station_type='+station_type+'&outlet_category='+outlet_category, '_blank');
 }  
 function mail(id,station,outlet_code,division,sales_area,date){ 
		var email = document.getElementById('email').value;
		window.open('http://www.exdnow.com/accaregistrationportal/email/send_mail.php?inspection_id='+id+'&station='+station+'&outlet_code='+outlet_code+'&division='+division+'&sales_area='+sales_area+'&date='+date+'&email='+email, '_blank');
 }
	
</script>
</body>
</html>
