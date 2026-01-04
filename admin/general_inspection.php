<?php 
require_once(dirname(__FILE__).'/header/header_session.php');

$db = "//172.16.28.29:1521/ORA11G";

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
	$user_id = $_SESSION['user_id'];
			
}else{
	$err = oci_error();
	echo "Connection failed" . $err['text'];
}

$id = $_GET['id'];
$station = $_GET['station'];
$outlet_code = $_GET['outlet_code'];
$division = $_GET['division'];
$sales_area = $_GET['sales_area'];
$date = $_GET['date'];
$time = $_GET['time'];
$station_type = $_GET['station_type'];
$outlet_category = $_GET['outlet_category'];
$inspected_by = $_GET['inspected_by'];

$_SESSION['id']=$id;
$_SESSION['station']=$station;
$_SESSION['outlet_code']=$outlet_code;
$_SESSION['division']=$division;
$_SESSION['sales_area']=$sales_area;
$_SESSION['date']=$date;
$_SESSION['time']=$time;
$_SESSION['station_type']=$station_type;
$_SESSION['outlet_category']=$outlet_category;
$_SESSION['inspected_by']=$inspected_by;

$main_date = date('d-m-Y', strtotime($date));


$hse_questions = '13';
$fc_questions = '14';

$sql_comments = oci_parse($conn, "select purpose,comments,hse_data,forecourt_data from general_inspections where id=$id");
$res_comments = oci_execute($sql_comments);
$row_comments = oci_fetch_row($sql_comments);

$query = oci_parse($conn, "select image_name from inspectionimages where inspection_id = $id and inspection_type=1");
$result = oci_execute($query);


$sqlhsefc = oci_parse($conn, "select hse_data, hse_rating, forecourt_data, forecourt_rating from general_inspections where id = $id");
$resulthsefc = oci_execute($sqlhsefc);
$rowhsefc = oci_fetch_row($sqlhsefc);
$hsedata_id = $rowhsefc[0];
$hse_rating = $rowhsefc[1];
$fcdata_id = $rowhsefc[2];
$fc_rating = $rowhsefc[3];

$sqlhsesurvey = oci_parse($conn, "select survey_result from hsedata where hsedata_id=$hsedata_id");
$reshsesurvey = oci_execute($sqlhsesurvey);
$rowhsesurvey = oci_fetch_row($sqlhsesurvey);

$sqlfcsurvey = oci_parse($conn, "select survey_result from forecourtdata where forecourtdata_id=$fcdata_id");
$resfcsurvey = oci_execute($sqlfcsurvey);
$rowfcsurvey = oci_fetch_row($sqlfcsurvey);

if(is_numeric($inspected_by)){
$fullname = oci_parse($conn, "select full_name from users where id='$inspected_by' and is_deleted=0 and deactivate_status=0");
$resfullname = oci_execute($fullname);
$rowfullname = oci_fetch_row($fullname);
}
else{
$fullname = oci_parse($conn, "select full_name from users where user_name='$inspected_by' and is_deleted=0 and deactivate_status=0");
$resfullname = oci_execute($fullname);
$rowfullname = oci_fetch_row($fullname);
}


////////////////// HSE TABLE /////////////////


$sql1 = oci_parse($conn, "select hse1 from hsedata where hsedata_id=$row_comments[2]");
$res1 = oci_execute($sql1);
$row1 = oci_fetch_row($sql1);

$sql2 = oci_parse($conn, "select hse2 from hsedata where hsedata_id=$row_comments[2]");
$res2 = oci_execute($sql2);
$row2 = oci_fetch_row($sql2);

$sql3 = oci_parse($conn, "select hse3 from hsedata where hsedata_id=$row_comments[2]");
$res3 = oci_execute($sql3);
$row3 = oci_fetch_row($sql3);

$sql4 = oci_parse($conn, "select hse4 from hsedata where hsedata_id=$row_comments[2]");
$res4 = oci_execute($sql4);
$row4 = oci_fetch_row($sql4);

$sql5 = oci_parse($conn, "select hse5 from hsedata where hsedata_id=$row_comments[2]");
$res5 = oci_execute($sql5);
$row5 = oci_fetch_row($sql5);

$sql6 = oci_parse($conn, "select hse6 from hsedata where hsedata_id=$row_comments[2]");
$res6 = oci_execute($sql6);
$row6 = oci_fetch_row($sql6);

$sql7 = oci_parse($conn, "select hse7 from hsedata where hsedata_id=$row_comments[2]");
$res7 = oci_execute($sql7);
$row7 = oci_fetch_row($sql7);

$sql8 = oci_parse($conn, "select hse8 from hsedata where hsedata_id=$row_comments[2]");
$res8 = oci_execute($sql8);
$row8 = oci_fetch_row($sql8);

$sql9 = oci_parse($conn, "select hse9 from hsedata where hsedata_id=$row_comments[2]");
$res9 = oci_execute($sql9);
$row9 = oci_fetch_row($sql9);

$sql10 = oci_parse($conn, "select hse10 from hsedata where hsedata_id=$row_comments[2]");
$res10 = oci_execute($sql10);
$row10 = oci_fetch_row($sql10);

$sql11 = oci_parse($conn, "select hse11 from hsedata where hsedata_id=$row_comments[2]");
$res11 = oci_execute($sql11);
$row11 = oci_fetch_row($sql11);

$sql12 = oci_parse($conn, "select hse12 from hsedata where hsedata_id=$row_comments[2]");
$res12 = oci_execute($sql12);
$row12 = oci_fetch_row($sql12);

$sql13 = oci_parse($conn, "select hse13 from hsedata where hsedata_id=$row_comments[2]");
$res13 = oci_execute($sql13);
$row13 = oci_fetch_row($sql13);

$sqlcomment = oci_parse($conn, "select hse_comment from hsedata where hsedata_id=$row_comments[2]");
$rescomment = oci_execute($sqlcomment);
$rowcomment = oci_fetch_row($sqlcomment);

$sqlf1 = oci_parse($conn, "select fc1 from forecourtdata where forecourtdata_id=$row_comments[3]");
$resf1 = oci_execute($sqlf1);
$rowf1 = oci_fetch_row($sqlf1);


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
        General Inspection Report</center>
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="general_inspections.php">General Inspections</a></li>
        <li class="active"></li>
      </ol>
    </section>
	<div style="padding-left:12px;padding-top:10px">
		<button class="btn btn-primary" onclick="pdf('<?php echo $id; ?>','<?php echo $station; ?>','<?php echo $outlet_code; ?>','<?php echo $division; ?>','<?php echo $sales_area; ?>','<?php echo $date; ?>','<?php echo $time; ?>','<?php echo $station_type; ?>','<?php echo $outlet_category; ?>','<?php echo $inspected_by; ?>')">Export to Pdf</button>
		<button class="btn btn-success" onclick="excel('<?php echo $id; ?>','<?php echo $station; ?>','<?php echo $outlet_code; ?>','<?php echo $division; ?>','<?php echo $sales_area; ?>','<?php echo $date; ?>','<?php echo $time; ?>','<?php echo $station_type; ?>','<?php echo $outlet_category; ?>','<?php echo $inspected_by; ?>')">Export to Excel</button>
		<button class="btn btn-info" onclick="send_mail_modal()">Send Mail</button>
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
				<?php if($row1[0] != ''){ ?>
				<td>HSE Survey</td>
				<td>13</td>
				<td><?php echo $hse_rating; ?>/<?php echo $hse_questions; ?></td>
				<td><?php echo number_format(($hse_rating/$hse_questions)*(100), 2, '.', ','); ?>%</td>
				<td><?php echo $rowhsesurvey[0]; ?></td>
				</tr>
				<?php } if($rowf1[0] != ''){ ?>
				<tr>
				<td>Forecourt Survey</td>
				<td>14</td>
				<td><?php echo $fc_rating; ?>/<?php echo $fc_questions; ?></td>
				<td><?php echo number_format(($fc_rating/$fc_questions)*(100), 2, '.', ','); ?>%</td>
				<td><?php echo $rowfcsurvey[0]; ?></td>
				</tr>
				<?php } ?>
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
				<td><?php echo $row_comments[0]; ?></td>
				</tr>
				<tr>
				<td><b>Comment</b></td>
				<td><?php echo $row_comments[1]; ?></td>
				</tr>
				<tr>
				<td><b>Attachment</b></td>
				<td><?php while($row = oci_fetch_array($query))
				{	
					echo "<a href='".$row[0]."' target='_blank'><img style='height:100px; width:100px; border:1px solid #D7D7D7;' src='".$row[0]."' /></a>";
					echo "&nbsp;&nbsp;&nbsp;";
					/*$count++;
					if($count == 8)
					{
						echo "<br><br>";
					}*/
					//echo $count;
				} ?></td>
				</tr>
				<tr>
				<!--<td><b>Checked various aspects of wow training</b></td>
				<td><?php if($row_bot[0]==1){ ?>
					<input type="checkbox" onclick="return false;" checked> <?php } else{ ?>
					<input type="checkbox" onclick="return false;"> <?php }?></td>-->
				</tr>
                </tbody>
              </table>
			  
			  <?php if($row1[0] != ''){ ?>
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
                </tbody>
              </table>
			 
			  <div class="col-md-12">
				<b>HSE Comment</b>			
				<input type="text" class="form-control" value="<?php echo $rowcomment[0]; ?>" readonly>
            </div>
			  <?php } ?>
			  
			  <?php 
			  
				$sql1 = oci_parse($conn, "select fc1 from forecourtdata where forecourtdata_id=$row_comments[3]");
				$res1 = oci_execute($sql1);
				$row1 = oci_fetch_row($sql1);

				$sql2 = oci_parse($conn, "select fc2 from forecourtdata where forecourtdata_id=$row_comments[3]");
				$res2 = oci_execute($sql2);
				$row2 = oci_fetch_row($sql2);

				$sql3 = oci_parse($conn, "select fc3 from forecourtdata where forecourtdata_id=$row_comments[3]");
				$res3 = oci_execute($sql3);
				$row3 = oci_fetch_row($sql3);

				$sql4 = oci_parse($conn, "select fc4 from forecourtdata where forecourtdata_id=$row_comments[3]");
				$res4 = oci_execute($sql4);
				$row4 = oci_fetch_row($sql4);

				$sql5 = oci_parse($conn, "select fc5 from forecourtdata where forecourtdata_id=$row_comments[3]");
				$res5 = oci_execute($sql5);
				$row5 = oci_fetch_row($sql5);

				$sql6 = oci_parse($conn, "select fc6 from forecourtdata where forecourtdata_id=$row_comments[3]");
				$res6 = oci_execute($sql6);
				$row6 = oci_fetch_row($sql6);

				$sql7 = oci_parse($conn, "select fc7 from forecourtdata where forecourtdata_id=$row_comments[3]");
				$res7 = oci_execute($sql7);
				$row7 = oci_fetch_row($sql7);

				$sql8 = oci_parse($conn, "select fc8 from forecourtdata where forecourtdata_id=$row_comments[3]");
				$res8 = oci_execute($sql8);
				$row8 = oci_fetch_row($sql8);

				$sql9 = oci_parse($conn, "select fc9 from forecourtdata where forecourtdata_id=$row_comments[3]");
				$res9 = oci_execute($sql9);
				$row9 = oci_fetch_row($sql9);

				$sql10 = oci_parse($conn, "select fc10 from forecourtdata where forecourtdata_id=$row_comments[3]");
				$res10 = oci_execute($sql10);
				$row10 = oci_fetch_row($sql10);

				$sql11 = oci_parse($conn, "select fc11 from forecourtdata where forecourtdata_id=$row_comments[3]");
				$res11 = oci_execute($sql11);
				$row11 = oci_fetch_row($sql11);

				$sql12 = oci_parse($conn, "select fc12 from forecourtdata where forecourtdata_id=$row_comments[3]");
				$res12 = oci_execute($sql12);
				$row12 = oci_fetch_row($sql12);

				$sql13 = oci_parse($conn, "select fc13 from forecourtdata where forecourtdata_id=$row_comments[3]");
				$res13 = oci_execute($sql13);
				$row13 = oci_fetch_row($sql13);

				$sql14 = oci_parse($conn, "select fc14 from forecourtdata where forecourtdata_id=$row_comments[3]");
				$res14 = oci_execute($sql14);
				$row14 = oci_fetch_row($sql14);

				$sqlcomment = oci_parse($conn, "select fc_comment from forecourtdata where forecourtdata_id=$row_comments[3]");
				$rescomment = oci_execute($sqlcomment);
				$rowcomment = oci_fetch_row($sqlcomment);
				
				
				if($row1[0] != ''){
			  
			  ?><br><br><br><br> <hr> <br><br>
			  <table  class="table table-bordered table-striped">
                <thead>
                <tr>
                  <th>Forecourt Survey</th>
                  <th>Result</th>
                </tr>
                </thead>
                <tbody>
				<tr>
				<td>Forecourt area is clean in all aspects</td>
				<td><?php if($row1[0]=='1'){ $result='Yes';} else if($row1[0]=='0'){ $result='No'; } else if($row1[0]=='2') { $result='NA'; } echo $result; ?></td>
               </tr>
			   <tr>
				<td>All the dispensing units are functioning properly</td>
				<td><?php if($row2[0]=='1'){ $result='Yes';} else if($row2[0]=='0'){ $result='No'; } else if($row2[0]=='2') { $result='NA'; } echo $result; ?></td>
               </tr>
			   <tr>
				<td>All signage and lighting are in proper order</td>
				<td><?php if($row3[0]=='1'){ $result='Yes';} else if($row3[0]=='0'){ $result='No'; } else if($row3[0]=='2') { $result='NA'; } echo $result; ?></td>
               </tr>
			   <tr>
				<td>Lubricants are available and properly displayed on clean lubricant racks</td>
				<td><?php if($row4[0]=='1'){ $result='Yes';} else if($row4[0]=='0'){ $result='No'; } else if($row4[0]=='2') { $result='NA'; } echo $result; ?></td>
               </tr>
			   <tr>
				<td>Meter reading is shown to the customers before and after fuel dispensing</td>
				<td><?php if($row5[0]=='1'){ $result='Yes';} else if($row5[0]=='0'){ $result='No'; } else if($row5[0]=='2') { $result='NA'; } echo $result; ?></td>
               </tr>
			   <tr>
				<td>Wind screen cleaning service is provided to the customers at all times</td>
				<td><?php if($row6[0]==1){ $result='Yes';} else if($row6[0]=='0'){ $result='No'; } else if($row6[0]=='2') { $result='NA'; } echo $result; ?></td>
               </tr>
			   <tr>
				<td>Quick oil change canopy is operative</td>
				<td><?php if($row7[0]=='1'){ $result='Yes';} else if($row7[0]=='0'){ $result='No'; } else if($row7[0]=='2') { $result='NA'; } echo $result; ?></td>
               </tr>
			   <tr>
				<td>Only PSO lubricant is sold and changed at the station</td>
				<td><?php if($row8[0]=='1'){ $result='Yes';} else if($row8[0]=='0'){ $result='No'; } else if($row8[0]=='2') { $result='NA'; } echo $result; ?></td>
               </tr>
			   <tr>
				<td>All the fuel prices on the dispensing units and price signage on monolith are updated and clearly visible to the customers</td>
				<td><?php if($row9[0]=='1'){ $result='Yes';} else if($row9[0]=='0'){ $result='No'; } else if($row9[0]=='2') { $result='NA'; } echo $result; ?></td>
               </tr>
			   <tr>
				<td>Dust bins are available and in proper condition</td>
				<td><?php if($row10[0]=='1'){ $result='Yes';} else if($row10[0]=='0'){ $result='No'; } else if($row10[0]=='2') { $result='NA'; } echo $result; ?></td>
               </tr>
			   <tr>
				<td>All the attendants and staff members are in clean and proper uniform</td>
				<td><?php if($row11[0]=='1'){ $result='Yes';} else if($row11[0]=='0'){ $result='No'; } else if($row11[0]=='2') { $result='NA'; } echo $result; ?></td>
               </tr>
			   <tr>
				<td>Slogans wall is in presentable condition</td>
				<td><?php if($row12[0]=='1'){ $result='Yes';} else if($row12[0]=='0'){ $result='No'; } else if($row12[0]=='2') { $result='NA'; } echo $result; ?></td>
               </tr>
			   <tr>
				<td>Clean drinking water is available at the outlet</td>
				<td><?php if($row13[0]=='1'){ $result='Yes';} else if($row13[0]=='0'){ $result='No'; } else if($row13[0]=='2') { $result='NA'; } echo $result; ?></td>
               </tr>
			   <tr>
				<td>Copy of explosive license or valid copy of paid challan is available and displayed in the sales room</td>
				<td><?php if($row14[0]=='1'){ $result='Yes';} else if($row14[0]=='0'){ $result='No'; } else if($row14[0]=='2') { $result='NA'; } echo $result; ?></td>
               </tr>
                </tbody>
              </table>
			  
			<div class="col-md-12">
				<b>Forecourt Comment</b>			
				<input type="text" class="form-control" value="<?php echo $rowcomment[0]; ?>" readonly>
            </div>
			<?php } ?>
			<br><br><br><br>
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
			<center>
			<div class="form-group">
			  <label>Email</label>
			  <input type="text" class="form-control" id="email" style="width:50%"></input>
			</div>
			</center>
		  </div>
		  <div class="modal-footer">
			<button class="btn btn-success" onclick="send_mail()" data-dismiss="modal">Send</button>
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

 function send_mail_modal(){
	$("#send_mail").modal();
 }
 function send_mail(){
	var email = document.getElementById('email').value;
	window.open('emailgeneralinspectionreport.php?email='+email,'_blank');
 }  
 function excel(id,station,outlet_code,division,sales_area,date,time,station_type,outlet_category,inspected_by){

	$.post("post_general_inspection.php",{id:id,station:station,outlet_code:outlet_code,division:division,sales_area:sales_area,date:date,time:time,
		station_type:station_type,outlet_category:outlet_category,inspected_by:inspected_by}, function(x){
	
		window.location.href="excel_general_inspection.php";
	});
	
 }
 
 function pdf(id,station,outlet_code,division,sales_area,date,time,station_type,outlet_category,inspected_by){
	window.open('pdf_general_inspection.php?id='+id+'&station='+station+'&outlet_code='+outlet_code+'&division='+division+'&sales_area='+sales_area+'&date='+date+'&time='+time+'&station_type='+station_type+'&outlet_category='+outlet_category+'&inspected_by='+inspected_by, '_blank');
 }  
 function mail(id,station,outlet_code,division,sales_area,date){ 
		var email = document.getElementById('email').value;
		window.open('http://www.exdnow.com/accaregistrationportal/email/send_mail.php?inspection_id='+id+'&station='+station+'&outlet_code='+outlet_code+'&division='+division+'&sales_area='+sales_area+'&date='+date+'&email='+email, '_blank');
 }
	
</script>
</body>
</html>
