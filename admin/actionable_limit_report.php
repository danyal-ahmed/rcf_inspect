<?php 
require_once(dirname(__FILE__).'/header/header_session.php');
$_SESSION['monitoring_report']='monitoring_report';
$_SESSION['actionablereport']='actionablereport';

?>
<!DOCTYPE html>
<html>
<head>
	<?php require_once(dirname(__FILE__).'/includes/datatables_include.php');?>
</head>


<script>
var setValue = '';
// to hide all forms when on page load
window.onload = function() {
    document.getElementById('stationForm').style.display = "none";
	document.getElementById('userForm').style.display = "none";
	document.getElementById('divisionForm').style.display="none";
	document.getElementById('salesAreaForm').style.display="none";
	document.getElementById('retailForm').style.display="none";
	document.getElementById('dateForm').style.display="none";
	document.getElementById('actionable_limit').style.display="none";
}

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
		document.getElementById('actionable_limit').style.display="block";
		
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
		document.getElementById('actionable_limit').style.display="block";
		
		var username = document.getElementById('user_name1');
		$("#station1").find("option:not(:first)").remove();		
		$("#retail_code1").find("option:not(:first)").remove();		
		$("#division1").find("option:not(:first)").remove();		
		$("#sales_area1").find("option:not(:first)").remove();		
		$("#user_name1").find("option:not(:first)").remove();
		
		$.post("../db1/getUsers.php",{}, function(x){
		var data = JSON.parse(x);
		for(var i=0; i<data.length;i++){

			var option1 = document.createElement("option");
			option1.text = data[i].user_name;
			option1.value = data[i].user_id;

			try {
				username.add(option1, null); //Standard 
			}catch(error) {
				username.add(option1); // IE only
			}
		  }
		});			
	}
	else if(category_option=='byRetail'){
		document.getElementById('stationForm').style.display="none";
		document.getElementById('userForm').style.display="none";
		document.getElementById('divisionForm').style.display="none";
		document.getElementById('salesAreaForm').style.display="none";
		document.getElementById('dateForm').style.display="none";
		document.getElementById('retailForm').style.display="block";
		document.getElementById('actionable_limit').style.display="block";
		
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
		$.post("../db1/checkDivisions.php",{}, function(x){
			setValue = x;
		
			if(setValue=='Failed'){
				alert("No division is assigned to this user. Please assign a division and try again...");
				location.reload();
			}else{
		document.getElementById('stationForm').style.display="none";
		document.getElementById('userForm').style.display="none";
		document.getElementById('retailForm').style.display="none";
		document.getElementById('salesAreaForm').style.display="none";
		document.getElementById('dateForm').style.display="none";
		document.getElementById('divisionForm').style.display="block";
		document.getElementById('actionable_limit').style.display="block";
		
		var divisions = document.getElementById('division3');
		$("#station3").find("option:not(:first)").remove();		
		$("#retail_code3").find("option:not(:first)").remove();		
		$("#division3").find("option:not(:first)").remove();		
		$("#sales_area3").find("option:not(:first)").remove();		
		$("#user_name3").find("option:not(:first)").remove();
		
		$.post("../db1/getDivisions.php",{}, function(x){
		var data = JSON.parse(x);
		for(var i=0; i<data.length;i++){

			var option1 = document.createElement("option");
			option1.text = data[i].division_name;
			option1.value = data[i].division_id;

			try {
				divisions.add(option1, null); //Standard 
			}catch(error) {
				divisions.add(option1); // IE only
			}
		  }
		});	
	}
	});	
	}
	else if(category_option=='bySalesArea'){
		$.post("../db1/checkSalesareas.php",{}, function(x){
			setValue = x;
		
			if(setValue=='Failed'){
				alert("No sales area is assigned to this user. Please assign a sales area and try again...");
				location.reload();
			}else{
		document.getElementById('stationForm').style.display="none";
		document.getElementById('userForm').style.display="none";
		document.getElementById('retailForm').style.display="none";
		document.getElementById('divisionForm').style.display="none";
		document.getElementById('dateForm').style.display="none";
		document.getElementById('salesAreaForm').style.display="block";
		document.getElementById('actionable_limit').style.display="block";
		
		var salesareas = document.getElementById('sales_area4');
		$("#station4").find("option:not(:first)").remove();		
		$("#retail_code4").find("option:not(:first)").remove();		
		$("#division4").find("option:not(:first)").remove();		
		$("#sales_area4").find("option:not(:first)").remove();		
		$("#user_name4").find("option:not(:first)").remove();
		
		$.post("../db1/getSalesareas.php",{}, function(x){
		var data = JSON.parse(x);
		for(var i=0; i<data.length;i++){

			var option1 = document.createElement("option");
			option1.text = data[i].salesarea_name;
			option1.value = data[i].salesarea_id;

			try {
				salesareas.add(option1, null); //Standard 
			}catch(error) {
				salesareas.add(option1); // IE only
			}
		  }
		});
	}
	});		
	}
	else if(category_option=='byDate'){
		document.getElementById('stationForm').style.display="none";
		document.getElementById('userForm').style.display="none";
		document.getElementById('retailForm').style.display="none";
		document.getElementById('divisionForm').style.display="none";
		document.getElementById('salesAreaForm').style.display="none";	
		document.getElementById('dateForm').style.display="block";
		document.getElementById('actionable_limit').style.display="block";
	
	}	
}

////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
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
} // end of stationChange function

function stationRetailDivisionChange(){
	var division = document.getElementById('division');
	var division_option1 = division.options[division.selectedIndex].text;
	var division_option = division.options[division.selectedIndex].value;
	
	var station = document.getElementById('station');
	var station_option1 = station.options[station.selectedIndex].text;
	var station_option = station.options[station.selectedIndex].value;

	if(division_option1!='Select'){
		var retail_code;
		var retail_code_option;
		
		sales_area = document.getElementById('sales_area');
		$("#sales_area").find("option:not(:first)").remove();
		//alert(station_option1);
		$.post("../db1/getStationAndDivisionSalesarea.php",{division_option:division_option,station_option:station_option}, function(x){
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
		$.post("../db1/getStationAndDivisionUser.php",{division_option:division_option,station_option:station_option}, function(x){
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
} // end of funtion


function stationRetailDivisionSalesChange(){
	var sales_area = document.getElementById('sales_area');
	var sales_area_option1 = sales_area.options[sales_area.selectedIndex].text;
	var sales_area_option = sales_area.options[sales_area.selectedIndex].value;
	
	var station = document.getElementById('station');
	var station_option1 = station.options[station.selectedIndex].text;
	var station_option = station.options[station.selectedIndex].value;

	if(sales_area_option1!='Select'){
		var retail_code;
		var retail_code_option;

		user_name = document.getElementById('user_name');
		$("#user_name").find("option:not(:first)").remove();
		//alert(station_option1);
		$.post("../db1/getStationAndSalesareaUser.php",{sales_area_option:sales_area_option,station_option:station_option}, function(x){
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
} // end of funtion

////////////////////////////////////////////////////////////

// function that updates rest of options based on changed retail code
function retailChange(){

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
	
	division2 = document.getElementById('division2');
	$("#division2").find("option:not(:first)").remove();
	$.post("../db1/getRetailCodeDivision.php",{retailcode_option:retailcode_option}, function(x){
	
		var data = JSON.parse(x);
		for(var i=0; i<data.length;i++){

			var option1 = document.createElement("option");
			option1.value =  data[i].division_id;
			option1.text =  data[i].division_name;

			try {
				division2.add(option1, null); //Standard 
			}catch(error) {
				division2.add(option1); // IE only
			}
		}
	});
	
	sales_area2 = document.getElementById('sales_area2');
	$("#sales_area2").find("option:not(:first)").remove();
	$.post("../db1/getRetailCodeSalesarea.php",{retailcode_option:retailcode_option}, function(x){
	
		var data = JSON.parse(x);
		for(var i=0; i<data.length;i++){

			var option1 = document.createElement("option");
			option1.value =  data[i].salesarea_id;
			option1.text =  data[i].salesarea_name;

			try {
				sales_area2.add(option1, null); //Standard 
			}catch(error) {
				sales_area2.add(option1); // IE only
			}
		}
	});
	
	user_name2 = document.getElementById('user_name2');
	$("#user_name2").find("option:not(:first)").remove();
	$.post("../db1/getRetailCodeUsers.php",{retailcode_option:retailcode_option}, function(x){
	
		var data = JSON.parse(x);
		for(var i=0; i<data.length;i++){

			var option1 = document.createElement("option");
			option1.value =  data[i].user_id;
			option1.text =  data[i].user_name;

			try {
				user_name2.add(option1, null); //Standard 
			}catch(error) {
				user_name2.add(option1); // IE only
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
} // end of retailChange function


function retailStationDivisionChange(){
	var division = document.getElementById('division2');
	var division_option1 = division.options[division.selectedIndex].text;
	var division_option = division.options[division.selectedIndex].value;
	
	var retail_code = document.getElementById('retail_code2');
	var retail_code_option1 = retail_code.options[retail_code.selectedIndex].text;
	var retail_code_option = retail_code.options[retail_code.selectedIndex].value;

	if(division_option1!='Select'){
		var retail_code;
		var retail_code_option;
		
		sales_area = document.getElementById('sales_area2');
		$("#sales_area2").find("option:not(:first)").remove();
		//alert(station_option1);
		$.post("../db1/getRetailCodeAndDivisionSalesarea.php",{division_option:division_option,retail_code_option:retail_code_option}, function(x){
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

		user_name = document.getElementById('user_name2');
		$("#user_name2").find("option:not(:first)").remove();
		//alert(station_option1);
		$.post("../db1/getRetailCodeAndDivisionUser.php",{division_option:division_option,retail_code_option:retail_code_option}, function(x){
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
} // end of funtion

function retailStationDivisionSalesChange(){
	var sales_area = document.getElementById('sales_area2');
	var sales_area_option1 = sales_area.options[sales_area.selectedIndex].text;
	var sales_area_option = sales_area.options[sales_area.selectedIndex].value;
	
	var retail_code = document.getElementById('retail_code2');
	var retail_code_option1 = retail_code.options[retail_code.selectedIndex].text;
	var retail_code_option = retail_code.options[retail_code.selectedIndex].value;

	if(sales_area_option1!='Select'){
		var retail_code;

		user_name = document.getElementById('user_name2');
		$("#user_name2").find("option:not(:first)").remove();
		//alert(station_option1);
		$.post("../db1/getRetailCodeAndSalesareaUser.php",{sales_area_option:sales_area_option,retail_code_option:retail_code_option}, function(x){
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
} // end of funtion

///////////////////////////////////////////////////////////////////////////////////////


// function that updates rest of options based on changed division
function divisionChange(){

	var division = document.getElementById('division3');
	var division_option1 = division.options[division.selectedIndex].text;
	// retails code value to be passed to other scripts
	var division_option = division.options[division.selectedIndex].value;

	if(division_option1 != 'Select'){
	var station3;
	var station3_option;
	
	var retail_code3;
	var retail_code3_option;
	
	var sales_area3;
	var sales_area3_option;

	var user_name3;
	var username3_option;	
	
	sales_area3 = document.getElementById('sales_area3');
	$("#sales_area3").find("option:not(:first)").remove();
	$.post("../db1/getDivisionSalesarea.php",{division_option:division_option}, function(x){
	
		var data = JSON.parse(x);
		for(var i=0; i<data.length;i++){

			var option1 = document.createElement("option");
			option1.value =  data[i].salesarea_id;
			option1.text =  data[i].salesarea_name;

			try {
				sales_area3.add(option1, null); //Standard 
			}catch(error) {
				sales_area3.add(option1); // IE only
			}
		}
	});
	
	station3 = document.getElementById('station3');
	$("#station3").find("option:not(:first)").remove();
	$.post("../db1/getDivisionStation.php",{division_option:division_option}, function(x){
	
		var data = JSON.parse(x);
		for(var i=0; i<data.length;i++){

			var option1 = document.createElement("option");
			option1.value =  data[i].station_id;
			option1.text =  data[i].station_name;

			try {
				station3.add(option1, null); //Standard 
			}catch(error) {
				station3.add(option1); // IE only
			}
		}
	});

	retail_code3 = document.getElementById('retail_code3');
	$("#retail_code3").find("option:not(:first)").remove();
	$.post("../db1/getDivisionRetailCode.php",{division_option:division_option}, function(x){
	
		var data = JSON.parse(x);
		for(var i=0; i<data.length;i++){

			var option1 = document.createElement("option");
			option1.value =  data[i].outlet_code;
			option1.text =  data[i].outlet_code;

			try {
				retail_code3.add(option1, null); //Standard 
			}catch(error) {
				retail_code3.add(option1); // IE only
			}
		}
	});

	user_name3 = document.getElementById('user_name3');
	$("#user_name3").find("option:not(:first)").remove();
	$.post("../db1/getDivisionUser.php",{division_option:division_option}, function(x){
	
		var data = JSON.parse(x);
		for(var i=0; i<data.length;i++){

			var option1 = document.createElement("option");
			option1.value =  data[i].user_id;
			option1.text =  data[i].user_name;

			try {
				user_name3.add(option1, null); //Standard 
			}catch(error) {
				user_name3.add(option1); // IE only
			}
		}
	});

	}
	else{
		$("#station3").find("option:not(:first)").remove();
		$("#retail_code3").find("option:not(:first)").remove();
		$("#sales_area3").find("option:not(:first)").remove();
		$("#user_name3").find("option:not(:first)").remove();
	}
} // end of divisionChange function


function divisionSalesChange(){
	var division = document.getElementById('division3');
	var division_option1 = division.options[division.selectedIndex].text;
	var division_option = division.options[division.selectedIndex].value;
	
	var sales_area = document.getElementById('sales_area3');
	var sales_area_option1 = sales_area.options[sales_area.selectedIndex].text;
	var sales_area_option = sales_area.options[sales_area.selectedIndex].value;

	if(sales_area_option1!='Select'){
		
		station = document.getElementById('station3');
		$("#station3").find("option:not(:first)").remove();
		//alert(station_option1);
		$.post("../db1/getDivisionAndSalesareaStation.php",{division_option:division_option,sales_area_option:sales_area_option}, function(x){
			var data = JSON.parse(x);
			for(var i=0; i<data.length;i++){
				var option1 = document.createElement("option");
				option1.value =  data[i].station_id;
				option1.text =  data[i].station_name;

				try {
					station.add(option1, null); //Standard 
				}catch(error) {
					station.add(option1); // IE only
				}
			}
		});
		
		retail_code = document.getElementById('retail_code3');
		$("#retail_code3").find("option:not(:first)").remove();
		//alert(station_option1);
		$.post("../db1/getDivisionAndSalesareaRetailCode.php",{division_option:division_option,sales_area_option:sales_area_option}, function(x){
			var data = JSON.parse(x);
			for(var i=0; i<data.length;i++){
				var option1 = document.createElement("option");
				option1.value =  data[i].outlet_code;
				option1.text =  data[i].outlet_code;

				try {
					retail_code.add(option1, null); //Standard 
				}catch(error) {
					retail_code.add(option1); // IE only
				}
			}
		});
		

		user_name = document.getElementById('user_name3');
		$("#user_name3").find("option:not(:first)").remove();
		//alert(station_option1);
		$.post("../db1/getDivisionAndSalesareaUser.php",{division_option:division_option,sales_area_option:sales_area_option}, function(x){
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
} // end of funtion

function divisionSalesStationChange(){
	var division = document.getElementById('division3');
	var division_option1 = division.options[division.selectedIndex].text;
	var division_option = division.options[division.selectedIndex].value;
	
	var station = document.getElementById('station3');
	var station_option1 = station.options[station.selectedIndex].text;
	var station_option = station.options[station.selectedIndex].value;

	if(station_option1!='Select'){
		
		retail_code = document.getElementById('retail_code3');
		$("#retail_code3").find("option:not(:first)").remove();
		//alert(station_option1);
		$.post("../db1/getDivisionAndStationRetailCode.php",{division_option:division_option,station_option:station_option}, function(x){
			var data = JSON.parse(x);
			for(var i=0; i<data.length;i++){
				var option1 = document.createElement("option");
				option1.value =  data[i].outlet_code;
				option1.text =  data[i].outlet_code;

				try {
					retail_code.add(option1, null); //Standard 
				}catch(error) {
					retail_code.add(option1); // IE only
				}
			}
		});
		

		user_name = document.getElementById('user_name3');
		$("#user_name3").find("option:not(:first)").remove();
		//alert(station_option1);
		$.post("../db1/getDivisionAndStationUser.php",{division_option:division_option,station_option:station_option}, function(x){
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
} // end of funtion


function divisionSalesStationRetailChange(){
	var division = document.getElementById('division3');
	var division_option1 = division.options[division.selectedIndex].text;
	var division_option = division.options[division.selectedIndex].value;
	
	var retail_code = document.getElementById('retail_code3');
	var retail_code_option1 = retail_code.options[retail_code.selectedIndex].text;
	var retail_code_option = retail_code.options[retail_code.selectedIndex].value;

	if(retail_code_option1!='Select'){
	
		user_name = document.getElementById('user_name3');
		$("#user_name3").find("option:not(:first)").remove();
		//alert(station_option1);
		$.post("../db1/getDivisionAndRetailCodeUser.php",{division_option:division_option,retail_code_option:retail_code_option}, function(x){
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
} // end of funtion


///////////////////////////////////////////////////////////////////////////////////////


// function that updates rest of options based on changed sales area
function salesAreaChange(){

	var salesarea = document.getElementById('sales_area4');
	var salesarea_option1 = salesarea.options[salesarea.selectedIndex].text;
	// retails code value to be passed to other scripts
	var salesarea_option = salesarea.options[salesarea.selectedIndex].value;

	if(salesarea_option1 != 'Select'){
	var station4;
	var station4_option;
	
	var retail_code4;
	var retail_code4_option;
	
	var division4;
	var division4_option;

	var user_name4;
	var username4_option;	
	
	division4 = document.getElementById('division4');
	$("#division4").find("option:not(:first)").remove();
	$.post("../db1/getSalesareaDivision.php",{salesarea_option:salesarea_option}, function(x){
	
		var data = JSON.parse(x);
		for(var i=0; i<data.length;i++){

			var option1 = document.createElement("option");
			option1.value =  data[i].division_id;
			option1.text =  data[i].division_name;

			try {
				division4.add(option1, null); //Standard 
			}catch(error) {
				division4.add(option1); // IE only
			}
		}
	});
	
	station4 = document.getElementById('station4');
	$("#station4").find("option:not(:first)").remove();
	$.post("../db1/getSalesareaStation.php",{salesarea_option:salesarea_option}, function(x){
	
		var data = JSON.parse(x);
		for(var i=0; i<data.length;i++){

			var option1 = document.createElement("option");
			option1.value =  data[i].station_id;
			option1.text =  data[i].station_name;

			try {
				station4.add(option1, null); //Standard 
			}catch(error) {
				station4.add(option1); // IE only
			}
		}
	});
	
	retail_code4 = document.getElementById('retail_code4');
	$("#retail_code4").find("option:not(:first)").remove();
	$.post("../db1/getSalesareaRetailcode.php",{salesarea_option:salesarea_option}, function(x){
	
		var data = JSON.parse(x);
		for(var i=0; i<data.length;i++){

			var option1 = document.createElement("option");
			option1.value =  data[i].outlet_code;
			option1.text =  data[i].outlet_code;

			try {
				retail_code4.add(option1, null); //Standard 
			}catch(error) {
				retail_code4.add(option1); // IE only
			}
		}
	});
	
	user_name4 = document.getElementById('user_name4');
	$("#user_name4").find("option:not(:first)").remove();
	$.post("../db1/getSalesareaUsers.php",{salesarea_option:salesarea_option}, function(x){
	
		var data = JSON.parse(x);
		for(var i=0; i<data.length;i++){

			var option1 = document.createElement("option");
			option1.value =  data[i].user_id;
			option1.text =  data[i].user_name;

			try {
				user_name4.add(option1, null); //Standard 
			}catch(error) {
				user_name4.add(option1); // IE only
			}
		}
	});
	
	}
	else{
		$("#station4").find("option:not(:first)").remove();
		$("#retail_code4").find("option:not(:first)").remove();
		$("#division4").find("option:not(:first)").remove();
		$("#user_name4").find("option:not(:first)").remove();
	}
} // end of salesAreaChange function


function salesDivisionStationChange(){
	var sales_area = document.getElementById('sales_area4');
	var sales_area_option1 = sales_area.options[sales_area.selectedIndex].text;
	var sales_area_option = sales_area.options[sales_area.selectedIndex].value;
	
	var station = document.getElementById('station4');
	var station_option1 = station.options[station.selectedIndex].text;
	var station_option = station.options[station.selectedIndex].value;

	if(station_option1!='Select'){

		user_name = document.getElementById('user_name4');
		$("#user_name4").find("option:not(:first)").remove();
		//alert(station_option1);
		$.post("../db1/getSalesareaAndStationUser.php",{sales_area_option:sales_area_option,station_option:station_option}, function(x){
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
		
		retail_code = document.getElementById('retail_code4');
		$("#retail_code4").find("option:not(:first)").remove();
		//alert(station_option1);
		$.post("../db1/getSalesareaAndStationRetailCode.php",{sales_area_option:sales_area_option,station_option:station_option}, function(x){
			var data = JSON.parse(x);
			for(var i=0; i<data.length;i++){
				var option1 = document.createElement("option");
				option1.value =  data[i].outlet_code;
				option1.text =  data[i].outlet_code;

				try {
					retail_code.add(option1, null); //Standard 
				}catch(error) {
					retail_code.add(option1); // IE only
				}
			}
		});
			
	}
} // end of funtion

///////////////////////////////////////////////////////////////////////////////////////


// function that updates rest of options based on changed user
function userChange(){

	var user_name1 = document.getElementById('user_name1');
	var user_name1_option1 = user_name1.options[user_name1.selectedIndex].text;
	// retails code value to be passed to other scripts
	var user_name1_option = user_name1.options[user_name1.selectedIndex].value;

	if(user_name1_option1 != 'Select'){
	var station1;
	var station1_option;
	
	var retail_code1;
	var retail_code1_option;
	
	var division1;
	var division1_option;

	var sales_area1;
	var sales_area1_option;	
	
	division1 = document.getElementById('division1');
	$("#division1").find("option:not(:first)").remove();
	$.post("../db1/getUserDivision.php",{user_name1_option:user_name1_option}, function(x){
	
		var data = JSON.parse(x);
		for(var i=0; i<data.length;i++){

			var option1 = document.createElement("option");
			option1.value =  data[i].division_id;
			option1.text =  data[i].division_name;

			try {
				division1.add(option1, null); //Standard 
			}catch(error) {
				division1.add(option1); // IE only
			}
		}
	});
	
	sales_area1 = document.getElementById('sales_area1');
	$("#sales_area1").find("option:not(:first)").remove();
	$.post("../db1/getUserSalesarea.php",{user_name1_option:user_name1_option}, function(x){
	
		var data = JSON.parse(x);
		for(var i=0; i<data.length;i++){

			var option1 = document.createElement("option");
			option1.value =  data[i].salesarea_id;
			option1.text =  data[i].salesarea_name;

			try {
				sales_area1.add(option1, null); //Standard 
			}catch(error) {
				sales_area1.add(option1); // IE only
			}
		}
	});
	
	station1 = document.getElementById('station1');
	$("#station1").find("option:not(:first)").remove();
	$.post("../db1/getUserStation.php",{user_name1_option:user_name1_option}, function(x){
	
		var data = JSON.parse(x);
		for(var i=0; i<data.length;i++){

			var option1 = document.createElement("option");
			option1.value =  data[i].station_id;
			option1.text =  data[i].station_name;

			try {
				station1.add(option1, null); //Standard 
			}catch(error) {
				station1.add(option1); // IE only
			}
		}
	});
	
	retail_code1 = document.getElementById('retail_code1');
	$("#retail_code1").find("option:not(:first)").remove();
	$.post("../db1/getUserRetailCode.php",{user_name1_option:user_name1_option}, function(x){
	
		var data = JSON.parse(x);
		for(var i=0; i<data.length;i++){

			var option1 = document.createElement("option");
			option1.value =  data[i].outlet_code;
			option1.text =  data[i].outlet_code;

			try {
				retail_code1.add(option1, null); //Standard 
			}catch(error) {
				retail_code1.add(option1); // IE only
			}
		}
	});
	
	}
	else{
		$("#station1").find("option:not(:first)").remove();
		$("#retail_code1").find("option:not(:first)").remove();
		$("#division1").find("option:not(:first)").remove();
		$("#sales_area1").find("option:not(:first)").remove();
	}
} // end of userChange function


function userDivisionChange(){
	var division = document.getElementById('division1');
	var division_option1 = division.options[division.selectedIndex].text;
	var division_option = division.options[division.selectedIndex].value;
	
	var user_name = document.getElementById('user_name1');
	var user_name_option1 = user_name.options[user_name.selectedIndex].text;
	var user_name_option = user_name.options[user_name.selectedIndex].value;

	if(division_option1!='Select'){
		
		station = document.getElementById('station1');
		$("#station1").find("option:not(:first)").remove();
		//alert(station_option1);
		$.post("../db1/getUserAndDivisionStation.php",{division_option:division_option,user_name_option:user_name_option}, function(x){
			var data = JSON.parse(x);
			for(var i=0; i<data.length;i++){
				var option1 = document.createElement("option");
				option1.value =  data[i].station_id;
				option1.text =  data[i].station_name;

				try {
					station.add(option1, null); //Standard 
				}catch(error) {
					station.add(option1); // IE only
				}
			}
		});
		
		retail_code = document.getElementById('retail_code1');
		$("#retail_code1").find("option:not(:first)").remove();
		//alert(station_option1);
		$.post("../db1/getUserAndDivisionRetailCode.php",{division_option:division_option,user_name_option:user_name_option}, function(x){
			var data = JSON.parse(x);
			for(var i=0; i<data.length;i++){
				var option1 = document.createElement("option");
				option1.value =  data[i].outlet_code;
				option1.text =  data[i].outlet_code;

				try {
					retail_code.add(option1, null); //Standard 
				}catch(error) {
					retail_code.add(option1); // IE only
				}
			}
		});
		
		sales_area = document.getElementById('sales_area1');
		$("#sales_area1").find("option:not(:first)").remove();
		//alert(station_option1);
		$.post("../db1/getUserAndDivisionSalesarea.php",{division_option:division_option,user_name_option:user_name_option}, function(x){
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
			
	}
} // end of funtion


function userDivisionSalesChange(){
	var sales_area = document.getElementById('sales_area1');
	var sales_area_option1 = sales_area.options[sales_area.selectedIndex].text;
	var sales_area_option = sales_area.options[sales_area.selectedIndex].value;
	
	var user_name = document.getElementById('user_name1');
	var user_name_option1 = user_name.options[user_name.selectedIndex].text;
	var user_name_option = user_name.options[user_name.selectedIndex].value;

	if(sales_area_option1!='Select'){
		
		station = document.getElementById('station1');
		$("#station1").find("option:not(:first)").remove();
		//alert(station_option1);
		$.post("../db1/getUserAndSalesareaStation.php",{sales_area_option:sales_area_option,user_name_option:user_name_option}, function(x){
			var data = JSON.parse(x);
			for(var i=0; i<data.length;i++){
				var option1 = document.createElement("option");
				option1.value =  data[i].station_id;
				option1.text =  data[i].station_name;

				try {
					station.add(option1, null); //Standard 
				}catch(error) {
					station.add(option1); // IE only
				}
			}
		});
		
		retail_code = document.getElementById('retail_code1');
		$("#retail_code1").find("option:not(:first)").remove();
		//alert(station_option1);
		$.post("../db1/getUserAndSalesareaRetailCode.php",{sales_area_option:sales_area_option,user_name_option:user_name_option}, function(x){
			var data = JSON.parse(x);
			for(var i=0; i<data.length;i++){
				var option1 = document.createElement("option");
				option1.value =  data[i].outlet_code;
				option1.text =  data[i].outlet_code;

				try {
					retail_code.add(option1, null); //Standard 
				}catch(error) {
					retail_code.add(option1); // IE only
				}
			}
		});		
	}
} // end of funtion


function userDivisionSalesStationChange(){
	var station = document.getElementById('station1');
	var station_option1 = station.options[station.selectedIndex].text;
	var station_option = station.options[station.selectedIndex].value;
	
	var user_name = document.getElementById('user_name1');
	var user_name_option1 = user_name.options[user_name.selectedIndex].text;
	var user_name_option = user_name.options[user_name.selectedIndex].value;

	if(station_option1!='Select'){
		
		retail_code = document.getElementById('retail_code1');
		$("#retail_code1").find("option:not(:first)").remove();
		//alert(station_option1);
		$.post("../db1/getUserAndStationRetailCode.php",{station_option:station_option,user_name_option:user_name_option}, function(x){
			var data = JSON.parse(x);
			for(var i=0; i<data.length;i++){
				var option1 = document.createElement("option");
				option1.value =  data[i].outlet_code;
				option1.text =  data[i].outlet_code;

				try {
					retail_code.add(option1, null); //Standard 
				}catch(error) {
					retail_code.add(option1); // IE only
				}
			}
		});		
	}
} // end of funtion

///////////////////////////////////////////////////////////////////////////////////////
	var station_option;
	var station_option1;
	
	var retail_code_option;
	var retail_code_option1;
	
	var division_option;
	var division_option1;
	
	var sales_area_option;
	var sales_area_option1;
	
	var username_option;
	var username_option1;
	
	var fromDate;
	var toDate;
	
function generate(){
	
	//document.getElementById("inspectionsCell").innerHTML = "";
	document.getElementById("divisionCell").innerHTML = ""; 
	document.getElementById("salesAreaCell").innerHTML = "";
	document.getElementById("nameCell").innerHTML = "";
	document.getElementById("retailCodeCell").innerHTML = ""; 
	document.getElementById("retailNameCell").innerHTML = ""; 
	document.getElementById("dateCell").innerHTML = ""; 

	$('#moniteringmodel').modal('show');

	
	
	//var table = document.getElementById("table_hse");
	//var rowCount = table.rows.length;
	
	var inspections_count;
	
	var reportDate;
	var retailOutletCode;
	var retailOutletName;
	var retailOutletId;
	var reportDivision;
	var salesArea;
	var userName;
	
	var category = document.getElementById('category');
	var category_option = category.options[category.selectedIndex].value;
	
	var dateCellOption;
	
		if(category_option=='byStation'){
		station = document.getElementById('station');
		station_option = station.options[station.selectedIndex].text;
		station_option1 = station.options[station.selectedIndex].value;
		
		retail_code = document.getElementById('retail_code');
		retail_code_option = retail_code.options[retail_code.selectedIndex].text;
		retail_code_option1 = retail_code.options[retail_code.selectedIndex].value;
		
		division = document.getElementById('division');
		division_option = division.options[division.selectedIndex].text;
		division_option1 = division.options[division.selectedIndex].value;

		sales_area = document.getElementById('sales_area');
		sales_area_option = sales_area.options[sales_area.selectedIndex].text;
		sales_area_option1 = sales_area.options[sales_area.selectedIndex].value;

		username = document.getElementById('user_name');
		username_option = username.options[username.selectedIndex].text;
		username_option1 = username.options[username.selectedIndex].value;
		
		fromDate = document.getElementById('fromDate').value;
		toDate = document.getElementById('toDate').value;

	}
	else if(category_option=='byUser'){
		station = document.getElementById('station1');
		station_option = station.options[station.selectedIndex].text;
		station_option1 = station.options[station.selectedIndex].value;
		
		retail_code = document.getElementById('retail_code1');
		retail_code_option = retail_code.options[retail_code.selectedIndex].text;
		retail_code_option1 = retail_code.options[retail_code.selectedIndex].value;
		
		division = document.getElementById('division1');
		division_option = division.options[division.selectedIndex].text;
		division_option1 = division.options[division.selectedIndex].value;

		sales_area = document.getElementById('sales_area1');
		sales_area_option = sales_area.options[sales_area.selectedIndex].text;
		sales_area_option1 = sales_area.options[sales_area.selectedIndex].value;

		username = document.getElementById('user_name1');
		username_option = username.options[username.selectedIndex].text;
		username_option1 = username.options[username.selectedIndex].value;

		fromDate = document.getElementById('fromDate1').value;
		toDate = document.getElementById('toDate1').value;	
		
	}	
	else if(category_option=='byRetail'){
		station = document.getElementById('station2');
		station_option = station.options[station.selectedIndex].text;
		station_option1 = station.options[station.selectedIndex].value;
		
		retail_code = document.getElementById('retail_code2');
		retail_code_option = retail_code.options[retail_code.selectedIndex].text;
		retail_code_option1 = retail_code.options[retail_code.selectedIndex].value;
		
		division = document.getElementById('division2');
		division_option = division.options[division.selectedIndex].text;
		division_option1 = division.options[division.selectedIndex].value;

		sales_area = document.getElementById('sales_area2');
		sales_area_option = sales_area.options[sales_area.selectedIndex].text;
		sales_area_option1 = sales_area.options[sales_area.selectedIndex].value;

		username = document.getElementById('user_name2');
		username_option = username.options[username.selectedIndex].text;
		username_option1 = username.options[username.selectedIndex].value;

		fromDate = document.getElementById('fromDate2').value;
		toDate = document.getElementById('toDate2').value;		
		
	}
	else if(category_option=='byDivision'){
		station = document.getElementById('station3');
		station_option = station.options[station.selectedIndex].text;
		station_option1 = station.options[station.selectedIndex].value;
		
		retail_code = document.getElementById('retail_code3');
		retail_code_option = retail_code.options[retail_code.selectedIndex].text;
		retail_code_option1 = retail_code.options[retail_code.selectedIndex].value;
		
		division = document.getElementById('division3');
		division_option = division.options[division.selectedIndex].text;
		division_option1 = division.options[division.selectedIndex].value;

		sales_area = document.getElementById('sales_area3');
		sales_area_option = sales_area.options[sales_area.selectedIndex].text;
		sales_area_option1 = sales_area.options[sales_area.selectedIndex].value;

		username = document.getElementById('user_name3');
		username_option = username.options[username.selectedIndex].text;
		username_option1 = username.options[username.selectedIndex].value;

		fromDate = document.getElementById('fromDate3').value;
		toDate = document.getElementById('toDate3').value;		
		
	}
	else if(category_option=='bySalesArea'){
		station = document.getElementById('station4');
		station_option = station.options[station.selectedIndex].text;
		station_option1 = station.options[station.selectedIndex].value;
		
		retail_code = document.getElementById('retail_code4');
		retail_code_option = retail_code.options[retail_code.selectedIndex].text;
		retail_code_option1 = retail_code.options[retail_code.selectedIndex].value;
		
		division = document.getElementById('division4');
		division_option = division.options[division.selectedIndex].text;
		division_option1 = division.options[division.selectedIndex].value;

		sales_area = document.getElementById('sales_area4');
		sales_area_option = sales_area.options[sales_area.selectedIndex].text;
		sales_area_option1 = sales_area.options[sales_area.selectedIndex].value;

		username = document.getElementById('user_name4');
		username_option = username.options[username.selectedIndex].text;
		username_option1 = username.options[username.selectedIndex].value;

		fromDate = document.getElementById('fromDate4').value;
		toDate = document.getElementById('toDate4').value;		
		
	}
	else{
		var category = "no";
		
		$('#moniteringmodel').modal('show');
		retailOutletCode = retail_code_option;
		retailOutletName = station_option;
		retailOutletId = station_option1;
		reportDivision = division_option;
		salesArea = sales_area_option;
		userName = username_option;
		userId = username_option1;	
	}
	
			

	if(fromDate != "" && fromDate != null){
		if(toDate != "" && toDate != null){
			document.getElementById("dateCell").innerHTML = "From "+fromDate+" To "+toDate; 
		}
	}
	
	if(station_option != "" && station_option != null && station_option != "Select"){
		document.getElementById("retailNameCell").innerHTML = station_option; 
	}
	
	if(retail_code_option != "" && retail_code_option != null && retail_code_option != "Select"){
		document.getElementById("retailCodeCell").innerHTML = retail_code_option; 
	}
	
	if(username_option != "" && username_option != null && username_option != "Select"){
		document.getElementById("nameCell").innerHTML = username_option; 
	}
	
	if(sales_area_option != "" && sales_area_option != null && sales_area_option != "Select"){
		document.getElementById("salesAreaCell").innerHTML = sales_area_option; 
	}
	
	if(division_option != "" && division_option != null && division_option != "Select"){
		document.getElementById("divisionCell").innerHTML = division_option; 
	}
	
	var limit_value = document.getElementById("limitValue").value;
	var limit_type = document.getElementById("limit").value;
	document.getElementById("actionableCell").innerHTML = "Actionable limit is "+limit_type+" "+limit_value+"%";
	
	$.post("../db1/getActionableDataConsolidated.php",{username_option1:username_option1,station_option1:station_option1,retail_code_option1:retail_code_option1,division_option1:division_option1,sales_area_option1:sales_area_option1,fromDate:fromDate,toDate:toDate}, function(x){
		var data = JSON.parse(x);
		/*document.getElementById("inspectionsCell").innerHTML = data[0].totalInspections;
		document.getElementById("TotSafeHse").innerHTML = data[0].totalHseSafe;
		document.getElementById("TotuSafeHse").innerHTML = data[0].totalHseuSafe;
		
		document.getElementById("TotfSurvey1").innerHTML = data[0].totalfSurvey1;
		document.getElementById("TotfSurvey2").innerHTML = data[0].totalfSurvey2;
		document.getElementById("TotfSurvey3").innerHTML = data[0].totalfSurvey3; */
		
		document.getElementById("totalgain").innerHTML = data[0].totalgain;
		document.getElementById("totalloss").innerHTML = data[0].totalloss;
		/*
		document.getElementById("totalflush").innerHTML = data[0].totalflush;
		
		document.getElementById("totalprod").innerHTML = data[0].totalprod;
		
		document.getElementById("totalnozz").innerHTML = data[0].totalnozz;
		
		document.getElementById("totaldefect").innerHTML = data[0].totaldefect;
		
		document.getElementById("inpec_totalnozz").innerHTML = data[0].totalnozz;
		
		document.getElementById("totalreset").innerHTML = data[0].totalreset;*/
		
		inspections_count = x;
	});	
	
	
	$.post("../db1/getActionableDetail.php",{username_option1:username_option1,station_option1:station_option1,retail_code_option1:retail_code_option1,division_option1:division_option1,sales_area_option1:sales_area_option1,fromDate:fromDate,toDate:toDate}, function(x){
		
		document.getElementById("st_detail").innerHTML = x;
		
	});	
	
	
}


// Report PDF Export Function
  function getPDF(){
  
	var setSession = "yes";
	
	$.post("actionable_pdf.php",{setSession:setSession,username_option1:username_option1,station_option1:station_option1,retail_code_option1:retail_code_option1,division_option1:division_option1,sales_area_option1:sales_area_option1,fromDate:fromDate,toDate:toDate,
		username_option:username_option,station_option:station_option,retail_code_option:retail_code_option,division_option:division_option,sales_area_option:sales_area_option}, function(x){
	});	
	
	var host = window.location.hostname;
	var port = window.location.port;
	window.open('../../inspection/admin/actionable_pdf.php','_blank');
}

// Report Excel Export Function
  function getEXCEL(){
	
	var setSession = "yes";
	
	$.post("actionable_excel.php",{setSession:setSession,username_option1:username_option1,station_option1:station_option1,retail_code_option1:retail_code_option1,division_option1:division_option1,sales_area_option1:sales_area_option1,fromDate:fromDate,toDate:toDate,
		username_option:username_option,station_option:station_option,retail_code_option:retail_code_option,division_option:division_option,sales_area_option:sales_area_option}, function(x){
	});	
	
	var host = window.location.hostname;
	var port = window.location.port;
	window.open('../../inspection/admin/actionable_excel.php','_blank');
}

 function send_mail_modal(){
	$("#send_mail").modal();
 }
 function send_mail(){
	var email = document.getElementById('email').value;
	window.open('emailactionable.php?email='+email+'&username_option1='+username_option1+'&station_option1='+station_option1+'&retail_code_option1='+retail_code_option1+'&division_option1='+division_option1+'&sales_area_option1='+sales_area_option1+'&fromDate='+fromDate+'&toDate='+toDate+'&username_option='+username_option+'&station_option='+station_option+'&retail_code_option='+retail_code_option+'&division_option='+division_option+'&sales_area_option='+sales_area_option,'_blank');	
 }

// function to view detail of each station gain or loss 
function showStationGainLoss(station,outlet_code,division,sales_area){

window.open('stationGainLoss.php?station='+station+'&outlet_code='+outlet_code+'&division='+division+'&sales_area='+sales_area, '_blank');
 }


// function to view detail of each station gain or loss 
function inspection(id,station,outlet_code,division,sales_area,date,time,station_type,outlet_category){

window.open('inspection.php?inspection_id='+id+'&station='+station+'&outlet_code='+outlet_code+'&division='+division+'&sales_area='+sales_area+'&date='+date+'&time='+time+'&station_type='+station_type+'&outlet_category='+outlet_category, '_blank');
 }
 
function GetSafeDetail(id,station,outlet_code,division,sales_area,date,time,station_type,outlet_category)
{
	window.open('hseSafe.php','_blank');
} 

function GetUnSafeDetail(id,station,outlet_code,division,sales_area,date,time,station_type,outlet_category)
{
	window.open('hseUnsafe.php','_blank');
} 

function fcgood(id,station,outlet_code,division,sales_area,date,time,station_type,outlet_category)
{
	window.open('forecourt_good.php', '_blank');
}

function fcaverage(id,station,outlet_code,division,sales_area,date,time,station_type,outlet_category)
{
	window.open('forecourt_average.php', '_blank');
}

function fcbelowaverage(id,station,outlet_code,division,sales_area,date,time,station_type,outlet_category)
{
	window.open('forecourt_belowaverage.php', '_blank');
}

function stock_gain(id,station,outlet_code,division,sales_area,date,time,station_type,outlet_category)
{
	window.open('actionable_stock_gain.php', '_blank');
}

function stock_loss(id,station,outlet_code,division,sales_area,date,time,station_type,outlet_category)
{
	window.open('actionable_stock_loss.php', '_blank');
}

function stock_flush(id,station,outlet_code,division,sales_area,date,time,station_type,outlet_category)
{
	window.open('stock_flush.php', '_blank');
}

function stock_defected(id,station,outlet_code,division,sales_area,date,time,station_type,outlet_category)
{
	window.open('stock_defected.php', '_blank');
}

function Inspection_reset(id,station,outlet_code,division,sales_area,date,time,station_type,outlet_category)
{
	window.open('Inspection_reset.php', '_blank');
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
        Actionable Limit Report</center> 
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#">Actionable Limit Report</a></li>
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
			
			<div id="actionable_limit">
				<label>Actionable Limit Value (Percentage)</label>
				<input type="text" class="form-control" id="limitValue" value="0.5">
				<br>
				
				<label>Actionable Limit Selection</label>
				<select name="limit" id="limit" class="form-control">
				<option value="above">>=</option>
				<option value="equal to">=</option>
				<option value="below"><=</option>
				</select>
				<br>
			</div>
			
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
		  <div class="modal-dialog" style="width:70%;">
			<!-- Modal content-->
			<div class="modal-content">
			  <div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<img style="float:left; width:10%; height:10%" src="logo_pso.jpg">
				<h3 class="modal-title text-center" style="padding-top:15px">Actionable Limit Report</h3>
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
					  <tr><th>Retail Outlet Code</th>
					  <td id="retailCodeCell" class="moniteroutletcode"></td></tr>
					  <tr><th>Retail Outlet Name</th>
					  <td id="retailNameCell"></td></tr>
					  <tr><th>Sales Area</th>
					  <td id="salesAreaCell"></td></tr>
					  <tr><th>Division</th>
					  <td id="divisionCell"></td></tr>
					  <tr><th>User</th>
					  <td id="nameCell"></td></tr>
					  <tr><th>Actionable Limit</th>
					  <td id="actionableCell"></td></tr>
					  
				</table>
				
			<!--	
			<div class="table-responsive" style="min-height:200px;">
				<table class="table table-bordered" style="overflow:auto;" id="table_hse">
				<thead>
				<tr>
					  <th></th>
					  <th>SAFE</th>
					  <td ><button id="TotSafeHse" class="btn btn-success" type="button" onclick="GetSafeDetail()">0</button></td>
					  <th></th>
					  <th>GOOD</th>
					  <td><button id="TotfSurvey1" class="btn btn-success" type="button" onclick="fcgood()">0</button></td>
			    </tr>
				<tr>
					  <th>HSE SURVEY</th>
					  <th></th>
					  <th></th>
					  <th>FORECOURT SURVEY</th>
					  <th>AVERAGE</th>
					  <td><button id="TotfSurvey2" class="btn btn-warning" type="button" onclick="fcaverage()">0</button></td>
				</tr>
				<tr>
					  <th></th>
					  <th>UNSAFE</th>
					  <td><button id="TotuSafeHse" class="btn btn-danger" type="button" onclick="GetUnSafeDetail()">0</button></td>
					  <th></th>
					  <th>BELOW AVERAGE</th>
					  <td><button id="TotfSurvey3" class="btn btn-danger" type="button" onclick="fcbelowaverage()">0</button></td>
				</tr>
				</thead>
				<tbody class="monetering_filter_body" id="monetering_filter_body">
				
				</tbody>
				</table>

			 </div> -->
			 
			 
			 <div class="table-responsive" style="min-height:150px;">
				<table class="table table-bordered" style="overflow:auto;" id="table_stock">
				<thead>
				<tr>
					  <th>Stock Variation</th>
					  <th>GAIN</th>
					  <td><button id="totalgain" class="btn btn-success" type="button" onclick="stock_gain()">0</button></td>
					  <!--<th>TANK FLUSH</th>
					  <td><button id="totalflush" class="btn btn-success" type="button" onclick="stock_flush()">0</button></td>
					  <th>DEFECTED</th>
					  <td><button id="totaldefect" class="btn btn-success" type="button" onclick="stock_defected()">0</button></td>-->
			    </tr>
				<tr>
					  <th></th>
					  <th>LOSS</th>
					  <td><button id="totalloss" class="btn btn-danger" type="button" onclick="stock_loss()">0</button></td>
					  <!--<th>PRODUCT</th>
					  <td id="totalprod">0</td>
					  <th>NOZZLE</th>
					  <td id="totalnozz">0</td>-->
				</tr>
				</thead>
				<tbody class="monetering_filter_body" id="monetering_filter_body">
				
				</tbody>
				</table>

			 </div>
			 <!--
			 <div class="table-responsive" style="min-height:100px;">
				<table class="table table-bordered" style="overflow:auto;" id="table_inspection">
				<thead>
				<tr>
					  <th>No. of Inspections</th>
					  <td id="inspectionsCell" ></td>
					  <th>RESET</th>
					  <td><button id="totalreset" class="btn btn-success" type="button" onclick="Inspection_reset()">0</button></td>
					  <th>NOZZLE</th>
					  <td id="inpec_totalnozz"></td>
			    </tr>
				</thead>
				<tbody class="monetering_filter_body" id="monetering_filter_body">
					  

				</tbody>
				</table>

			 </div>
			 -->
			
				
			
				<div class="table-responsive" style="min-height:100px;">
				<table class="table table-bordered" style="overflow:auto;" id="table_station">
				<thead> 
				<tr>

					<th class="dropd" style="width:25%">Station Name</th>
					<th  class="dropd" style="width:20%">Station Code</th>
					<th class="dropd" style="width:15%">Division</th>
					<th class="dropd" style="width:15%">Sales Area</th>
					<th>Action</th>
				</tr> 
				</thead>
				<tbody class="monetering_filter_body" id="st_detail">
					  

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
unset($_SESSION["actionablereport"]); 
?>



</body>
</html>
