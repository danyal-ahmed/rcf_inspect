<?php 
require_once(dirname(__FILE__).'/header/header_session.php');
$_SESSION['main_report']='main_report';
//$_SESSION['stations']='stations';

?>
<!DOCTYPE html>
<html>
<head>
	<?php require_once(dirname(__FILE__).'/includes/datatables_include.php');?>
</head>


<script>

// to hide all forms when on page load
window.onload = function() {
  document.getElementById('stationForm').style.display = "none";
	document.getElementById('userForm').style.display = "none";
	document.getElementById('divisionForm').style.display="none";
	document.getElementById('salesAreaForm').style.display="none";
	document.getElementById('retailForm').style.display="none";
	document.getElementById('dateForm').style.display="none";
};

function reload(){
	location.reload();
}  

function categoryChange(){
	var category = document.getElementById('category');
	var category_option = category.options[category.selectedIndex].value;
	
	if(category_option=='byStation'){
		document.getElementById('userForm').style.display="none";
		document.getElementById('retailForm').style.display="none";
		document.getElementById('divisionForm').style.display="none";
		document.getElementById('salesAreaForm').style.display="none";
		document.getElementById('dateForm').style.display="none";
		document.getElementById('stationForm').style.display="block";
		
		var stationName = document.getElementById('station');
		$("#station").find("option:not(:first)").remove();		
		$("#retail_code").find("option:not(:first)").remove();		
		$("#division").find("option:not(:first)").remove();		
		$("#sales_area").find("option:not(:first)").remove();		
		$("#user_name").find("option:not(:first)").remove();
		
		$.post("../db1/getStations.php",{}, function(x){
		var data = JSON.parse(x);
		for(var i=0; i<data.length;i++){

			var option1 = document.createElement("option");
			option1.text = data[i].name;
			option1.value = data[i].id;

			try {
				stationName.add(option1, null); //Standard 
			}catch(error) {
				stationName.add(option1); // IE only
			}
		  }
		});		
		
		
		
	}
	else if(category_option=='byUser'){
		document.getElementById('stationForm').style.display="none";
		document.getElementById('retailForm').style.display="none";
		document.getElementById('divisionForm').style.display="none";
		document.getElementById('salesAreaForm').style.display="none";
		document.getElementById('dateForm').style.display="none";
		document.getElementById('userForm').style.display="block";
		
	}
	else if(category_option=='byRetail'){
		document.getElementById('stationForm').style.display="none";
		document.getElementById('userForm').style.display="none";
		document.getElementById('divisionForm').style.display="none";
		document.getElementById('salesAreaForm').style.display="none";
		document.getElementById('dateForm').style.display="none";
		document.getElementById('retailForm').style.display="block";
		
		var retailCodes = document.getElementById('retail_code2');
		$("#station2").find("option:not(:first)").remove();		
		$("#retail_code2").find("option:not(:first)").remove();		
		$("#division2").find("option:not(:first)").remove();		
		$("#sales_area2").find("option:not(:first)").remove();		
		$("#user_name2").find("option:not(:first)").remove();
		
		$.post("../db1/getRetailCodes.php",{}, function(x){
		var data = JSON.parse(x);
		for(var i=0; i<data.length;i++){

			var option1 = document.createElement("option");
			option1.text = data[i].retail_code;
			option1.value = data[i].retail_code;

			try {
				retailCodes.add(option1, null); //Standard 
			}catch(error) {
				retailCodes.add(option1); // IE only
			}
		  }
		});	
	}
	else if(category_option=='byDivision'){
		document.getElementById('stationForm').style.display="none";
		document.getElementById('userForm').style.display="none";
		document.getElementById('retailForm').style.display="none";
		document.getElementById('salesAreaForm').style.display="none";
		document.getElementById('dateForm').style.display="none";
		document.getElementById('divisionForm').style.display="block";
	}
	else if(category_option=='bySalesArea'){
		document.getElementById('stationForm').style.display="none";
		document.getElementById('userForm').style.display="none";
		document.getElementById('retailForm').style.display="none";
		document.getElementById('divisionForm').style.display="none";
		document.getElementById('dateForm').style.display="none";
		document.getElementById('salesAreaForm').style.display="block";
	}
	else if(category_option=='byDate'){
		document.getElementById('stationForm').style.display="none";
		document.getElementById('userForm').style.display="none";
		document.getElementById('retailForm').style.display="none";
		document.getElementById('divisionForm').style.display="none";
		document.getElementById('salesAreaForm').style.display="none";	
		document.getElementById('dateForm').style.display="block";
	
	}	
}


// function that updates rest of options based on changed station
function stationChange(){

	var station = document.getElementById('station');
	var station_option1 = station.options[station.selectedIndex].text;
	var station_option = station.options[station.selectedIndex].value;

	if(station_option1!='Select'){
	var retail_code;
	var retail_code_option;
	
	var division;
	var division_option;
	
	var sales_area;
	var sales_area_option;

	var user_name;
	var username_option;	
	
	retail_code = document.getElementById('retail_code');
	$("#retail_code").find("option:not(:first)").remove();
	//alert(station_option1);
	$.post("../db1/getStationRetailCode.php",{station_option:station_option}, function(x){
		var data = JSON.parse(x);
		for(var i=0; i<data.length;i++){

			var option1 = document.createElement("option");
			option1.text =  data[i].sap_code;

			try {
				retail_code.add(option1, null); //Standard 
			}catch(error) {
				retail_code.add(option1); // IE only
			}
		}
	});
	
	division = document.getElementById('division');
	$("#division").find("option:not(:first)").remove();
	//alert(station_option1);
	$.post("../db1/getStationDivision.php",{station_option:station_option}, function(x){
		var data = JSON.parse(x);
		for(var i=0; i<data.length;i++){
			var option1 = document.createElement("option");
			option1.value =  data[i].division_id;
			option1.text =  data[i].division_name;

			try {
				division.add(option1, null); //Standard 
			}catch(error) {
				division.add(option1); // IE only
			}
		}
	});
	
	sales_area = document.getElementById('sales_area');
	$("#sales_area").find("option:not(:first)").remove();
	//alert(station_option1);
	$.post("../db1/getStationSalesarea.php",{station_option:station_option}, function(x){
		var data = JSON.parse(x);
		for(var i=0; i<data.length;i++){
			var option1 = document.createElement("option");
			option1.value =  data[i].salesarea_id;
			option1.text =  data[i].salesarea_name;

			try {
				sales_area.add(option1, null); //Standard 
			}catch(error) {
				sales_area.add(option1); // IE only
			}
		}
	});

	user_name = document.getElementById('user_name');
	$("#user_name").find("option:not(:first)").remove();
	//alert(station_option1);
	$.post("../db1/getStationUsers.php",{station_option:station_option}, function(x){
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
	else{
		$("#retail_code").find("option:not(:first)").remove();
		$("#division").find("option:not(:first)").remove();
		$("#sales_area").find("option:not(:first)").remove();
		$("#user_name").find("option:not(:first)").remove();
	}
		
	
} 

////////////////////////////////////////////////////////////

// function that updates rest of options based on changed station
function stationChange(){

	var retailCode = document.getElementById('retail_code2');
	var retailcode_option1 = retailCode.options[retailCode.selectedIndex].text;
	// retails code value to be passed to other scripts
	var retailcode_option = retailCode.options[retailCode.selectedIndex].value;

	if(retailcode_option1 != 'Select'){
	var station2;
	var station2_option;
	
	var division2;
	var division2_option;
	
	var sales_area2;
	var sales_area2_option;

	var user_name2;
	var username2_option;	
	
	station2 = document.getElementById('station2');
	$("#station2").find("option:not(:first)").remove();
	//alert(station_option1);
	$.post("../db1/getRetailCodeStation.php",{retailcode_option:retailcode_option}, function(x){
		var data = JSON.parse(x);
		for(var i=0; i<data.length;i++){

			var option1 = document.createElement("option");
			option1.value =  data[i].station_id;
			option1.text =  data[i].station_name;

			try {
				station2.add(option1, null); //Standard 
			}catch(error) {
				station2.add(option1); // IE only
			}
		}
	});
	
	
	
	}
	else{
		$("#station2").find("option:not(:first)").remove();
		$("#division2").find("option:not(:first)").remove();
		$("#sales_area2").find("option:not(:first)").remove();
		$("#user_name2").find("option:not(:first)").remove();
	}
		
	
} 



function generate(){
	$('#moniteringmodel').modal('show');
}



</script>


<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <?php require_once(dirname(__FILE__).'/header/header.php');?>	

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	<!-- Content Header (Page header) -->
    <section class="content-header">
      <h1><center>
        Sales Officer Monitoring Report</center> 
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#">Sales Officer Monitoring Report</a></li>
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
			<label>Filter Type</label>
			<select name="category" id="category" class="form-control" onchange="categoryChange()">
				<option value="">Select</option>
				<option value="byStation">By Station</option>
				<option value="byRetail">By Retail Outlet Code</option>
				<option value="byDivision">By Division</option>
				<option value="bySalesArea">By Sales Area</option>
				<option value="byUser">By User</option>
			</select>
			<br>
				
			
			<form id="stationForm" >
				<label>Station</label>
				<select name="station" id="station" class="form-control" onchange="stationChange()">
				<option value="">Select</option>
				</select>
				<br>
				
				<label>Retail Outlet Code</label>
				<select name="retail_code" id="retail_code" class="form-control" onchange="stationRetailChange()">
				<option value="">Select</option>
				</select>
				<br>			
				
				<label>Division</label>
				<select name="division" id="division" class="form-control" onchange="stationRetailDivisionChange()">
				<option value="">Select</option>
				</select>
				<br>
				
				<label>Sales Area</label>
				<select name="sales_area" id="sales_area" class="form-control" onchange="stationRetailDivisionSalesChange()">
				<option value="">Select</option>
				</select>
				<br>				
				
				<label>Username</label>
				<select name="user_name" id="user_name" class="form-control">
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
			
			<form id="userForm">
			
				<label>Username</label>
				<select id="user_name1" class="form-control" onchange="userChange()">
				<option value="">Select</option>
				</select>
				<br>

				<label>Division</label>
				<select id="division1" class="form-control" onchange="userDivisionChange()">
				<option value="">Select</option>
				</select>
				<br>
				
				<label>Sales Area</label>
				<select id="sales_area1" class="form-control" onchange="userDivisionSalesChange()">
				<option value="">Select</option>
				</select>
				<br>
				
				<label>Station</label>
				<select id="station1" class="form-control" onchange="userDivisionSalesStationChange()">
				<option value="">Select</option>
				</select>
				<br>
				
				<label>Retail Outlet Code</label>
				<select id="retail_code1" class="form-control">
				<option value="">Select</option>
				</select>
				<br>			
			
				<label>From</label>
				<input type="date" class="form-control" id="fromDate1">
				<br>
				
				<label>To</label>
				<input type="date" class="form-control" id="toDate1">
				<br>					
			</form>	
			
			<form id="retailForm">
				
				<label>Retail Outlet Code</label>
				<select id="retail_code2" class="form-control" onchange="retailChange()">
				<option value="">Select</option>
				</select>
				<br>

				<label>Station</label>
				<select id="station2" class="form-control" onchange="retailStationChange()">
				<option value="">Select</option>
				</select>
				<br>		
				
				<label>Division</label>
				<select id="division2" class="form-control" onchange="retailStationDivisionChange()">
				<option value="">Select</option>
				</select>
				<br>
				
				<label>Sales Area</label>
				<select id="sales_area2" class="form-control" onchange="retailStationDivisionSalesChange()">
				<option value="">Select</option>
				</select>
				<br>				
				
				<label>Username</label>
				<select id="user_name2" class="form-control">
				<option value="">Select</option>
				</select>
				<br>
				
				<label>From</label>
				<input type="date" class="form-control" id="fromDate2">
				<br>
				
				<label>To</label>
				<input type="date" class="form-control" id="toDate2">
				<br>				
			</form>

			<form id="divisionForm">
			
				<label>Division</label>
				<select id="division3" class="form-control" onchange="divisionChange()">
				<option value="">Select</option>
				</select>
				<br>
				
				<label>Sales Area</label>
				<select id="sales_area3" class="form-control" onchange="divisionSalesChange()">
				<option value="">Select</option>
				</select>
				<br>
				
				<label>Station</label>
				<select id="station3" class="form-control" onchange="divisionSalesStationChange()">
				<option value="">Select</option>
				</select>
				<br>
				
				<label>Retail Outlet Code</label>
				<select id="retail_code3" class="form-control" onchange="divisionSalesStationRetailChange()">
				<option value="">Select</option>
				</select>
				<br>							
				
				<label>Username</label>
				<select id="user_name3" class="form-control">
				<option value="">Select</option>
				</select>
				<br>
				
				<label>From</label>
				<input type="date" class="form-control" id="fromDate3">
				<br>
				
				<label>To</label>
				<input type="date" class="form-control" id="toDate3">
				<br>		
			</form>

			<form id="salesAreaForm">
			
				<label>Sales Area</label>
				<select id="sales_area4" class="form-control" onchange="salesAreaChange()">
				<option value="">Select</option>
				</select>
				<br>

				<label>Division</label>
				<select id="division4" class="form-control" onchange="salesDivisionChange()">
				<option value="">Select</option>
				</select>
				<br>
				
				<label>Station</label>
				<select id="station4" class="form-control" onchange="salesDivisionStationChange()">
				<option value="">Select</option>
				</select>
				<br>
				
				<label>Retail Outlet Code</label>
				<select id="retail_code4" class="form-control" onchange="salesDivisionStationRetailChange()">
				<option value="">Select</option>
				</select>
				<br>			
			
				<label>Username</label>
				<select id="user_name4" class="form-control">
				<option value="">Select</option>
				</select>
				<br>
				
				<label>From</label>
				<input type="date" class="form-control" id="fromDate4">
				<br>
				
				<label>To</label>
				<input type="date" class="form-control" id="toDate4">
				<br>
							
			</form>	
			
			<form id="dateForm">
				<label>Station</label>
				<select id="station5" class="form-control">
				<option value="">Select</option>
				</select>
				<br>
				
				<label>Retail Outlet Code</label>
				<select id="retail_code5" class="form-control">
				<option value="">Select</option>
				</select>
				<br>			
				
				<label>Division</label>
				<select id="division5" class="form-control">
				<option value="">Select</option>
				</select>
				<br>
				
				<label>Sales Area</label>
				<select id="sales_area5" class="form-control" onchange="salesAreaChange()">
				<option value="">Select</option>
				</select>
				<br>				
				
				<label>Username</label>
				<select id="user_name5" class="form-control">
				<option value="">Select</option>
				</select>
				<br>
				
				<label>From</label>
				<input type="date" class="form-control" id="fromDate5">
				<br>
				
				<label>To</label>
				<input type="date" class="form-control" id="toDate5">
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
      <!-- /.row -->
    </section>
    <!-- /.content -->
  </div>
  
	<div id="moniteringmodel" class="modal fade" role="dialog">
		  <div class="modal-dialog">
			<!-- Modal content-->
			<div class="modal-content">
			  <div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<img style="float:left" src="http://203.215.173.200/inspection/application/controllers/logo_pso.jpg">
				<h3 class="modal-title text-center" style="padding-top:15px">Visit Summaries Report</h3>
			  </div>
			  <div class="modal-body">

						<div class="col-md-5">
						
						<button id="excelExport" class="btn btn-success">Export to Excel</button>
						<button id="excelPdf" onclick="getPDF()" class="btn btn-success">Print PDF </button>
						

						<a class="btn btn-success send_email" href="javascript:" >Send Email </a>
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
					  <tr><th>Retail Outlet Code</th>
					  <td id="retailCodeCell" class="moniteroutletcode"></td></tr>
					  <tr><th>Retail Outlet Name</th>
					  <td id="retailNameCell"></td></tr>
					  <tr><th>Division</th>
					  <td id="divisionCell"></td></tr>
					  <tr><th>Sales Area</th>
					  <td id="salesAreaCell"></td></tr>
					  <tr><th>Name</th>
					  <td id="nameCell"></td></tr>
					  <tr><th>No of Inspections</th>
					  <td id="inspectionsCell"></td></tr>
				</table>
			
				<div class="table-responsive" style="min-height:400px;">
				<table class="table table-bordered" style="overflow:auto;" id="reports_table2">
				<thead> 
				<tr>

					<th class="dropd" style="width:15%">Station</th>
					<th  class="dropd" style="width:10%">Retail Outlet Code</th>
					<th class="dropd" style="width:15%">Division</th>
					<th class="dropd" style="width:15%">Sales Area</th>
					<th  class="dropd" style="width:15%">User Name</th>
					<th class="inputbox" style="width:15%">Date&Time</th>
					<th>Action</th>
				</tr> 
				</thead>
				<tbody class="monetering_filter_body">
					  

				</tbody>

				</table>

			  </div>
			 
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
unset($_SESSION["main_report"]);
//unset($_SESSION["stations"]); 
?>



</body>
</html>
