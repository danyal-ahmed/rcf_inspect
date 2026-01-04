<?php 
require_once(dirname(__FILE__).'/header/header_session.php');
$_SESSION['monitoring_report']='monitoring_report';
$_SESSION['areawisereport']='areawisereport';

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
      <h1><center>
        Area Incharge Wise Report</center> 
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#">Area Incharge Wise Report</a></li>
      </ol>
    </section>
	<div style="padding-left:12px">
		<button id="reload" class="btn btn-warning" onclick="reload()">Reset</button>
	</div>
	
	
	
    <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">
          <div class="box">
			<div style="padding:10px; width:40%" >
			  
			  <form id="userForm">
				<label>User Type</label>
				<select id="user_type" name="user_type" class="form-control" onchange="userTypeChange()">
				<option value="">Select</option>
				</select>
				<br>
				
				<label>User</label>
				<select id="user_name" class="form-control">
				<option value="">Select</option>
				</select>
				<br>				
			
				<label>From</label>
				<input type="date" class="form-control" id="fromDate">
				<br>
				
				<label>To</label>
				<input type="date" class="form-control" id="toDate">
				<br>					
			  </form>		
			  
			  <br>
			  <button id="generate" class="btn btn-success" onclick="generate()">Generate Report</button>
			  <br>
			</div>
          <!-- /.box -->
          </div>
        <!-- /.col -->
      </div>
	  </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->
  </div>

	<div id="moniteringmodel" class="modal fade" role="dialog">
		  <div class="modal-dialog" style="width:100%;">
			<!-- Modal content-->
			<div class="modal-content">
			  <div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<img style="float:left" src="logo_pso.jpg">
				<h3 class="modal-title text-center" style="padding-top:15px">Area Incharge Wise Report</h3>
			  </div>
			  <div class="modal-body">

				<div class="col-md-8">
					<button id="excelExport" onclick="getEXCEL()" class="btn btn-success">Export to Excel</button>
					<button id="excelPdf" onclick="getPDF()" class="btn btn-success">Print PDF </button>
					<button class="btn btn-success" onclick="send_mail_modal()">Send Mail</button>
				</div>
				<div class="col-md-4 moniter_email_div" style="display:none;">
				  <!-- <form method="post" >  -->
					<div class="col-md-10">
					<input class="form-control" name="monitering_email" id="monitering_email" type="email" required placeholder="Email">
					</div>
					<div class="col-md-2">
					<button class="btn btn-success send_Email_conf" ><i class="fa fa-paper-plane" aria-hidden="true"></i>
					</button>
					</div>
				 <!--  </form>  -->
				</div>
				<br/><br/>
				
				<table class="table table-bordered" id="reports_table1">
					  <tr><th width="30%">Date</th>
					  <td id="dateCell"></td></tr>
					  <tr><th>User</th>
					  <td id="userCell" class="moniteroutletcode"></td></tr>
					  <tr><th>User Type</th>
					  <td id="userTypeCell"></td></tr>
					  <tr><th>No. of Inspections</th>
					  <td id="inspectionsCell"></td></tr>
					  <tr><th>No. of Outlets</th>
					  <td id="outletsCell"></td></tr>
				</table>
			
				<div class="table-responsive" style="min-height:400px;">
				<table class="table table-bordered" style="overflow:auto;" id="reports_table2">
				<thead> 
				<tr>
					<th class="inputbox" style="width:15%">Date&Time </th>
					<th class="dropd" style="width:15%">Station Name</th>
					<th  class="dropd" style="width:10%">User Name</th>
					<th class="dropd" style="width:15%">User Type</th>
					<th class="dropd" style="width:15%">Station Code</th>
					<th  class="dropd" style="width:15%">Division</th>
					<th  class="dropd" style="width:15%">Sales Area</th>
					<th>Action</th>
				</tr> 
				</thead>
				<tbody class="monetering_filter_body" id="monetering_filter_body">
					  

				</tbody>

				</table>

			  </div>
			 
			</div>

		  </div>
		</div>

		</div>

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
<!-- page script -->
<?php 
unset($_SESSION["monitoring_report"]);
unset($_SESSION["areawisereport"]); 
?>


<script>

var userType = document.getElementById("user_type");

$.post("../db1/getUserTypes.php",{}, function(x){
	var data = JSON.parse(x);
	for(var i=0; i<data.length;i++){
		var option1 = document.createElement("option");
		option1.text = data[i].role;
		option1.value = data[i].id;

		try {
			userType.add(option1, null); //Standard 
		}catch(error) {
			userType.add(option1); // IE only
		}
	}
});

function reload(){
	location.reload();
}  	
///////////////////////////////////////////////////////////////////////////////////////

// function that updates rest of options based on changed user
function userTypeChange(){
	
	var user_type = document.getElementById('user_type');
	var user_type_option1 = user_type.options[user_type.selectedIndex].text;
	var user_type_option = user_type.options[user_type.selectedIndex].value;

	if(user_type_option1 != 'Select'){

		var user_name;
		var user_name_option;	
		
		user_name = document.getElementById('user_name');
		$("#user_name").find("option:not(:first)").remove();
		$.post("../db1/getUsersAreaIchargeReport.php",{user_type_option:user_type_option}, function(x){
		
			var data = JSON.parse(x);
			for(var i=0; i<data.length;i++){

				var option1 = document.createElement("option");
				option1.value =  data[i].user_id;
				option1.text =  data[i].user_name;

				try {
					user_name.add(option1, null); //Standard 
				}catch(error) {
					user_name.add(option1); // IE only
				}
			}
		});	
	}
} // end of userChange function

///////////////////////////////////////////////////////////////////////////////////////
	
	var user_type_option;
	var user_type_option1;
	
	var username_option;
	var username_option1;
	
	var fromDate;
	var toDate;
	
	var host = window.location.hostname;
	var port = window.location.port;

function generate(){
	
	
	
	document.getElementById("dateCell").innerHTML = "";
	document.getElementById("userCell").innerHTML = ""; 
	document.getElementById("userTypeCell").innerHTML = "";
	document.getElementById("inspectionsCell").innerHTML = "";
	document.getElementById("outletsCell").innerHTML = ""; 

	$('#moniteringmodel').modal('show');
	
	var table = document.getElementById("reports_table2");
	var rowCount = table.rows.length;
	
	var inspections_count;
	
	var reportDate;
	var retailOutletCode;
	var retailOutletName;
	var retailOutletId;
	var reportDivision;
	var salesArea;
	var userName;
	
	var dateCellOption;

	user_type = document.getElementById('user_type');
	user_type_option = user_type.options[user_type.selectedIndex].text;
	user_type_option1 = user_type.options[user_type.selectedIndex].value;

	username = document.getElementById('user_name');
	user_name_option = username.options[username.selectedIndex].text;
	user_name_option1 = username.options[username.selectedIndex].value;

	fromDate = document.getElementById('fromDate').value;
	toDate = document.getElementById('toDate').value;		

	if(fromDate != "" && fromDate != null){
		if(toDate != "" && toDate != null){
			document.getElementById("dateCell").innerHTML = "From "+fromDate+" To "+toDate; 
		}
	}
	if(user_name_option != "" && user_name_option != null && user_name_option != "Select"){
		document.getElementById("userCell").innerHTML = user_name_option; 
	}
	
	if(user_type_option != "" && user_type_option != null && user_type_option != "Select"){
		document.getElementById("userTypeCell").innerHTML = user_type_option; 
	}
	
	$.post("../db1/getInspectionsAearInchargeReport.php",{user_name_option1:user_name_option1,user_type_option1:user_type_option1,fromDate:fromDate,toDate:toDate}, function(x){
		var data = JSON.parse(x);
		document.getElementById("inspectionsCell").innerHTML = data[0].totalInspections;
		document.getElementById("outletsCell").innerHTML = data[0].totalOutlets;
		inspections_count = x;
	});	
	
	 //fetching single inspection details for inspections table in modal
	$.post("../db1/getInspectionsDetailsAreaIncharge.php",{user_name_option1:user_name_option1,user_type_option1:user_type_option1,fromDate:fromDate,toDate:toDate}, function(x){
		document.getElementById("monetering_filter_body").innerHTML = x;
	});		
}

// Report PDF Export Function
  function getPDF(){
  
	var setSession = "yes";
	
	$.post("pdfAreaInchargeReport.php",{setSession:setSession,user_name_option1:user_name_option1,user_type_option1:user_type_option1,fromDate:fromDate,toDate:toDate}, function(x){
	});	
	
	var host = window.location.hostname;
	var port = window.location.port;
	window.open('../../inspection/admin/pdfAreaInchargeReport.php','_blank');
}

// Report Excel Export Function
  function getEXCEL(){
  
	var setSession = "yes";
	
	$.post("excelAreaInchargeReport.php",{setSession:setSession,user_name_option1:user_name_option1,user_type_option1:user_type_option1,fromDate:fromDate,toDate:toDate}, function(x){
	});	
	
	var host = window.location.hostname;
	var port = window.location.port;
	window.open('../../inspection/admin/excelAreaInchargeReport.php','_blank');
}

 function send_mail_modal(){
	$("#send_mail").modal();
 }
 function send_mail(){
	var email = document.getElementById('email').value;
	window.open('emailareaincharge.php?email='+email+'&user_name_option1='+user_name_option1+'&user_type_option1='+user_type_option1+'&fromDate='+fromDate+'&toDate='+toDate,'_blank');	
 }


// function to view a single inspection
function inspection(id,station,outlet_code,division,sales_area,date,time,station_type,outlet_category){

window.open('inspection.php?inspection_id='+id+'&station='+station+'&outlet_code='+outlet_code+'&division='+division+'&sales_area='+sales_area+'&date='+date+'&time='+time+'&station_type='+station_type+'&outlet_category='+outlet_category, '_blank');
 }





</script>

</body>
</html>
