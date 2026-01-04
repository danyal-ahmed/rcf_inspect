<?php

require_once(dirname(__FILE__) . '/header/header_session.php');
$_SESSION['business_reports'] = 'business_reports';
$_SESSION['zero_inspection_report_uc'] = 'zero_inspection_report_uc';

?>
<!DOCTYPE html>
<html>

<head>
	<?php
	/*
	<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
	<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
	*/
	?>
	<link href="../bower_components/select2/dist/css/select2.min.css" rel="stylesheet" />
	<script src="../bower_components/select2/dist/js/select2.min.js"></script>

	<?php require_once(dirname(__FILE__) . '/includes/datatables_include.php'); ?>
	<style type="text/css">
		.modal {
			overflow-y: auto !important;
		}
	</style>
</head>


<script>
	var setValue = '';
	// to hide all forms when on page load
	window.onload = function() {
		document.getElementById('stationForm').style.display = "none";
		document.getElementById('userForm').style.display = "none";
		document.getElementById('divisionForm').style.display = "none";
		document.getElementById('salesAreaForm').style.display = "none";
		document.getElementById('retailForm').style.display = "none";
		document.getElementById('dateForm').style.display = "none";

	}


	$.post("../db1/checkDivisions.php", {}, function(x) {
		setValue = x;

		if (setValue == 'Failed') {
			alert("No division is assigned to this user. Please assign a division and try again...");
			location.reload();
		} else {
			document.getElementById('stationForm').style.display = "none";
			document.getElementById('userForm').style.display = "none";
			document.getElementById('retailForm').style.display = "none";
			document.getElementById('salesAreaForm').style.display = "none";
			document.getElementById('dateForm').style.display = "none";
			document.getElementById('divisionForm').style.display = "block";

			var divisions = document.getElementById('division3');
			$("#station3").find("option:not(:first)").remove();
			$("#retail_code3").find("option:not(:first)").remove();
			$("#division3").find("option:not(:first)").remove();
			$("#sales_area3").find("option:not(:first)").remove();
			$("#user_name3").find("option:not(:first)").remove();

			$.post("../db1/getDivisions.php", {}, function(x) {
				var data = JSON.parse(x);
				for (var i = 0; i < data.length; i++) {

					var option1 = document.createElement("option");
					option1.text = data[i].division_name;
					option1.value = data[i].division_id;

					try {
						divisions.add(option1, null); //Standard 
					} catch (error) {
						divisions.add(option1); // IE only
					}
				}
			});
		}
	});


	

	function reload() {
		location.reload();
	}

	function categoryChange() {
		var category = document.getElementById('category');
		var category_option = category.options[category.selectedIndex].value;

		if (category_option == 'byStation') {
			document.getElementById('userForm').style.display = "none";
			document.getElementById('retailForm').style.display = "none";
			document.getElementById('divisionForm').style.display = "none";
			document.getElementById('salesAreaForm').style.display = "none";
			document.getElementById('dateForm').style.display = "none";
			document.getElementById('stationForm').style.display = "block";

			var stationName = document.getElementById('station');
			$("#station").find("option:not(:first)").remove();
			$("#retail_code").find("option:not(:first)").remove();
			$("#division").find("option:not(:first)").remove();
			$("#sales_area").find("option:not(:first)").remove();
			$("#user_name").find("option:not(:first)").remove();

			$.post("../db1/getStationsBusinessReports.php", {
				report_type: 'UC'
			}, function(x) {
				var data = JSON.parse(x);
				for (var i = 0; i < data.length; i++) {

					var option1 = document.createElement("option");
					option1.text = data[i].name;
					option1.value = data[i].id;

					try {
						stationName.add(option1, null); //Standard 
					} catch (error) {
						stationName.add(option1); // IE only
					}
				}
			});
		} else if (category_option == 'byUser') {
			document.getElementById('stationForm').style.display = "none";
			document.getElementById('retailForm').style.display = "none";
			document.getElementById('divisionForm').style.display = "none";
			document.getElementById('salesAreaForm').style.display = "none";
			document.getElementById('dateForm').style.display = "none";
			document.getElementById('userForm').style.display = "block";

			var username = document.getElementById('user_name1');
			$("#station1").find("option:not(:first)").remove();
			$("#retail_code1").find("option:not(:first)").remove();
			$("#division1").find("option:not(:first)").remove();
			$("#sales_area1").find("option:not(:first)").remove();
			$("#user_name1").find("option:not(:first)").remove();

			$.post("../db1/getUsers.php", {}, function(x) {
				var data = JSON.parse(x);
				for (var i = 0; i < data.length; i++) {

					var option1 = document.createElement("option");
					option1.text = data[i].user_name;
					option1.value = data[i].user_id;

					try {
						username.add(option1, null); //Standard 
					} catch (error) {
						username.add(option1); // IE only
					}
				}
			});
		} else if (category_option == 'byRetail') {
			document.getElementById('stationForm').style.display = "none";
			document.getElementById('userForm').style.display = "none";
			document.getElementById('divisionForm').style.display = "none";
			document.getElementById('salesAreaForm').style.display = "none";
			document.getElementById('dateForm').style.display = "none";
			document.getElementById('retailForm').style.display = "block";

			var retailCodes = document.getElementById('retail_code2');
			$("#station2").find("option:not(:first)").remove();
			$("#retail_code2").find("option:not(:first)").remove();
			$("#division2").find("option:not(:first)").remove();
			$("#sales_area2").find("option:not(:first)").remove();
			$("#user_name2").find("option:not(:first)").remove();

			$.post("../db1/getRetailCodes.php", {
				report_type: 'UC'
			}, function(x) {
				var data = JSON.parse(x);
				for (var i = 0; i < data.length; i++) {

					var option1 = document.createElement("option");
					option1.text = data[i].retail_code;
					option1.value = data[i].retail_code;

					try {
						retailCodes.add(option1, null); //Standard 
					} catch (error) {
						retailCodes.add(option1); // IE only
					}
				}
			});
		} else if (category_option == 'byDivision') {

			$.post("../db1/checkDivisions.php", {}, function(x) {
				setValue = x;

				if (setValue == 'Failed') {
					alert("No division is assigned to this user. Please assign a division and try again...");
					location.reload();
				} else {
					document.getElementById('stationForm').style.display = "none";
					document.getElementById('userForm').style.display = "none";
					document.getElementById('retailForm').style.display = "none";
					document.getElementById('salesAreaForm').style.display = "none";
					document.getElementById('dateForm').style.display = "none";
					document.getElementById('divisionForm').style.display = "block";

					var divisions = document.getElementById('division3');
					$("#station3").find("option:not(:first)").remove();
					$("#retail_code3").find("option:not(:first)").remove();
					$("#division3").find("option:not(:first)").remove();
					$("#sales_area3").find("option:not(:first)").remove();
					$("#user_name3").find("option:not(:first)").remove();

					$.post("../db1/getDivisions.php", {}, function(x) {
						var data = JSON.parse(x);
						for (var i = 0; i < data.length; i++) {

							var option1 = document.createElement("option");
							option1.text = data[i].division_name;
							option1.value = data[i].division_id;

							try {
								divisions.add(option1, null); //Standard 
							} catch (error) {
								divisions.add(option1); // IE only
							}
						}
					});
				}
			});
		} else if (category_option == 'bySalesArea') {
			$.post("../db1/checkSalesareas.php", {}, function(x) {
				setValue = x;

				if (setValue == 'Failed') {
					alert("No sales area is assigned to this user. Please assign a sales area and try again...");
					location.reload();
				} else {
					document.getElementById('stationForm').style.display = "none";
					document.getElementById('userForm').style.display = "none";
					document.getElementById('retailForm').style.display = "none";
					document.getElementById('divisionForm').style.display = "none";
					document.getElementById('dateForm').style.display = "none";
					document.getElementById('salesAreaForm').style.display = "block";

					var salesareas = document.getElementById('sales_area4');
					$("#station4").find("option:not(:first)").remove();
					$("#retail_code4").find("option:not(:first)").remove();
					$("#division4").find("option:not(:first)").remove();
					$("#sales_area4").find("option:not(:first)").remove();
					$("#user_name4").find("option:not(:first)").remove();

					$.post("../db1/getSalesareas.php", {}, function(x) {
						var data = JSON.parse(x);
						for (var i = 0; i < data.length; i++) {

							var option1 = document.createElement("option");
							option1.text = data[i].salesarea_name;
							option1.value = data[i].salesarea_id;

							try {
								salesareas.add(option1, null); //Standard 
							} catch (error) {
								salesareas.add(option1); // IE only
							}
						}
					});
				}
			});
		} else if (category_option == 'byDate') {
			document.getElementById('stationForm').style.display = "none";
			document.getElementById('userForm').style.display = "none";
			document.getElementById('retailForm').style.display = "none";
			document.getElementById('divisionForm').style.display = "none";
			document.getElementById('salesAreaForm').style.display = "none";
			document.getElementById('dateForm').style.display = "block";

		}
	}

	////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	// function that updates rest of options based on changed station
	function stationChange() {

		var station = document.getElementById('station');
		var station_option1 = station.options[station.selectedIndex].text;
		var station_option = station.options[station.selectedIndex].value;

		var selected_stations = $('#station').val(); // Get all selected values


		if (station_option1 != 'Select') {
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
			$.post("../db1/getStationRetailCode.php", {
				station_option: selected_stations,
				multiple:1
				
			}, function(x) {
				var data = JSON.parse(x);
				for (var i = 0; i < data.length; i++) {

					var option1 = document.createElement("option");
					option1.text = data[i].sap_code;

					try {
						retail_code.add(option1, null); //Standard 
					} catch (error) {
						retail_code.add(option1); // IE only
					}
				}
			});

			division = document.getElementById('division');
			$("#division").find("option:not(:first)").remove();
			//alert(station_option1);
			$.post("../db1/getStationDivision.php", {
				station_option: selected_stations,
				multiple:1
			}, function(x) {
				var data = JSON.parse(x);
				for (var i = 0; i < data.length; i++) {
					var option1 = document.createElement("option");
					option1.value = data[i].division_id;
					option1.text = data[i].division_name;

					try {
						division.add(option1, null); //Standard 
					} catch (error) {
						division.add(option1); // IE only
					}
				}
			});

			sales_area = document.getElementById('sales_area');
			$("#sales_area").find("option:not(:first)").remove();
			//alert(station_option1);
			$.post("../db1/getStationSalesarea.php", {
				station_option: selected_stations,
				multiple:1
			}, function(x) {
				var data = JSON.parse(x);
				for (var i = 0; i < data.length; i++) {
					var option1 = document.createElement("option");
					option1.value = data[i].salesarea_id;
					option1.text = data[i].salesarea_name;

					try {
						sales_area.add(option1, null); //Standard 
					} catch (error) {
						sales_area.add(option1); // IE only
					}
				}
			});

			user_name = document.getElementById('user_name');
			$("#user_name").find("option:not(:first)").remove();
			//alert(station_option1);
			$.post("../db1/getStationUsers.php", {
				station_option: selected_stations,
				multiple:1
			}, function(x) {
				var data = JSON.parse(x);
				for (var i = 0; i < data.length; i++) {
					var option1 = document.createElement("option");
					option1.value = data[i].user_id;
					option1.text = data[i].user_name;

					try {
						user_name.add(option1, null); //Standard 
					} catch (error) {
						user_name.add(option1); // IE only
					}
				}
			});

		} else {
			$("#retail_code").find("option:not(:first)").remove();
			$("#division").find("option:not(:first)").remove();
			$("#sales_area").find("option:not(:first)").remove();
			$("#user_name").find("option:not(:first)").remove();
		}


	} // end of stationChange function



	function stationRetailDivisionChange() {
		var division = document.getElementById('division');
		var division_option1 = division.options[division.selectedIndex].text;
		var division_option = division.options[division.selectedIndex].value;

		var station = document.getElementById('station');
		var station_option1 = station.options[station.selectedIndex].text;
		var station_option = station.options[station.selectedIndex].value;

		var selected_divisions= $('#division').val(); // Get all selected values
		var selected_stations = $('#station').val(); // Get all selected values


		if (division_option1 != 'Select') {
			var retail_code;
			var retail_code_option;

			sales_area = document.getElementById('sales_area');
			$("#sales_area").find("option:not(:first)").remove();
			//alert(station_option1);
			$.post("../db1/getStationAndDivisionSalesarea.php", {
				division_option: selected_divisions,
				station_option: selected_stations,
				multiple:1
			}, function(x) {
				var data = JSON.parse(x);
				for (var i = 0; i < data.length; i++) {
					var option1 = document.createElement("option");
					option1.value = data[i].salesarea_id;
					option1.text = data[i].salesarea_name;

					try {
						sales_area.add(option1, null); //Standard 
					} catch (error) {
						sales_area.add(option1); // IE only
					}
				}
			});

			user_name = document.getElementById('user_name');
			$("#user_name").find("option:not(:first)").remove();
			//alert(station_option1);
			$.post("../db1/getStationAndDivisionUser.php", {
				division_option: selected_divisions,
				station_option: selected_stations,
				multiple:1
			}, function(x) {
				var data = JSON.parse(x);
				for (var i = 0; i < data.length; i++) {
					var option1 = document.createElement("option");
					option1.value = data[i].user_id;
					option1.text = data[i].user_name;

					try {
						user_name.add(option1, null); //Standard 
					} catch (error) {
						user_name.add(option1); // IE only
					}
				}
			});

		}
	} // end of funtion


	function stationRetailDivisionSalesChange() {
		var sales_area = document.getElementById('sales_area');
		var sales_area_option1 = sales_area.options[sales_area.selectedIndex].text;
		var sales_area_option = sales_area.options[sales_area.selectedIndex].value;

		var station = document.getElementById('station');
		var station_option1 = station.options[station.selectedIndex].text;
		var station_option = station.options[station.selectedIndex].value;

		var selected_sales_areas= $('#sales_area').val(); // Get all selected values
		var selected_stations = $('#station').val(); // Get all selected values


		if (sales_area_option1 != 'Select') {
			var retail_code;
			var retail_code_option;

			user_name = document.getElementById('user_name');
			$("#user_name").find("option:not(:first)").remove();
			//alert(station_option1);
			$.post("../db1/getStationAndSalesareaUser.php", {
				sales_area_option: selected_sales_areas,
				station_option: selected_stations,
				multiple:1
			}, function(x) {
				var data = JSON.parse(x);
				for (var i = 0; i < data.length; i++) {
					var option1 = document.createElement("option");
					option1.value = data[i].user_id;
					option1.text = data[i].user_name;

					try {
						user_name.add(option1, null); //Standard 
					} catch (error) {
						user_name.add(option1); // IE only
					}
				}
			});

		}
	} // end of funtion

	////////////////////////////////////////////////////////////

	// function that updates rest of options based on changed retail code
	function retailChange() {

		var retailCode = document.getElementById('retail_code2');
		var retailcode_option1 = retailCode.options[retailCode.selectedIndex].text;
		// retails code value to be passed to other scripts
		var retailcode_option = retailCode.options[retailCode.selectedIndex].value;

		var selected_retail_codes = $('#retail_code2').val(); // Get all selected values

		if (retailcode_option1 != 'Select') {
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

			$.post("../db1/getRetailCodeStation.php", {
				retailcode_option: selected_retail_codes,
				report_type: 'UC',
				multiple:1
			}, function(x) {

				var data = JSON.parse(x);
				for (var i = 0; i < data.length; i++) {

					var option1 = document.createElement("option");
					option1.value = data[i].station_id;
					option1.text = data[i].station_name;

					try {
						station2.add(option1, null); //Standard 
					} catch (error) {
						station2.add(option1); // IE only
					}
				}
			});

			division2 = document.getElementById('division2');
			$("#division2").find("option:not(:first)").remove();
			$.post("../db1/getRetailCodeDivision.php", {
				retailcode_option: selected_retail_codes,
				multiple:1
			}, function(x) {

				var data = JSON.parse(x);
				for (var i = 0; i < data.length; i++) {

					var option1 = document.createElement("option");
					option1.value = data[i].division_id;
					option1.text = data[i].division_name;

					try {
						division2.add(option1, null); //Standard 
					} catch (error) {
						division2.add(option1); // IE only
					}
				}
			});

			sales_area2 = document.getElementById('sales_area2');
			$("#sales_area2").find("option:not(:first)").remove();
			$.post("../db1/getRetailCodeSalesarea.php", {
				retailcode_option: selected_retail_codes,
				multiple:1
			}, function(x) {

				var data = JSON.parse(x);
				for (var i = 0; i < data.length; i++) {

					var option1 = document.createElement("option");
					option1.value = data[i].salesarea_id;
					option1.text = data[i].salesarea_name;

					try {
						sales_area2.add(option1, null); //Standard 
					} catch (error) {
						sales_area2.add(option1); // IE only
					}
				}
			});

			user_name2 = document.getElementById('user_name2');
			$("#user_name2").find("option:not(:first)").remove();
			$.post("../db1/getRetailCodeUsers.php", {
				retailcode_option: selected_retail_codes,
				multiple:1
			}, function(x) {

				var data = JSON.parse(x);
				for (var i = 0; i < data.length; i++) {

					var option1 = document.createElement("option");
					option1.value = data[i].user_id;
					option1.text = data[i].user_name;

					try {
						user_name2.add(option1, null); //Standard 
					} catch (error) {
						user_name2.add(option1); // IE only
					}
				}
			});

		} else {
			$("#station2").find("option:not(:first)").remove();
			$("#division2").find("option:not(:first)").remove();
			$("#sales_area2").find("option:not(:first)").remove();
			$("#user_name2").find("option:not(:first)").remove();
		}
	} // end of retailChange function


	function retailStationDivisionChange() {
		var division = document.getElementById('division2');
		var division_option1 = division.options[division.selectedIndex].text;
		var division_option = division.options[division.selectedIndex].value;

		var retail_code = document.getElementById('retail_code2');
		var retail_code_option1 = retail_code.options[retail_code.selectedIndex].text;
		var retail_code_option = retail_code.options[retail_code.selectedIndex].value;

		var selected_divisions = $('#division2').val(); // Get all selected values
		var selected_retail_codes = $('#retail_code2').val(); // Get all selected values

		
		if (division_option1 != 'Select') {
			var retail_code;
			var retail_code_option;

			sales_area = document.getElementById('sales_area2');
			$("#sales_area2").find("option:not(:first)").remove();
			//alert(station_option1);
			$.post("../db1/getRetailCodeAndDivisionSalesarea.php", {
				division_option: selected_divisions,
				retail_code_option: selected_retail_codes,
				multiple:1
			}, function(x) {
				var data = JSON.parse(x);
				for (var i = 0; i < data.length; i++) {
					var option1 = document.createElement("option");
					option1.value = data[i].salesarea_id;
					option1.text = data[i].salesarea_name;

					try {
						sales_area.add(option1, null); //Standard 
					} catch (error) {
						sales_area.add(option1); // IE only
					}
				}
			});

			user_name = document.getElementById('user_name2');
			$("#user_name2").find("option:not(:first)").remove();
			//alert(station_option1);
			$.post("../db1/getRetailCodeAndDivisionUser.php", {
				division_option: selected_divisions,
				retail_code_option: selected_retail_codes,
				multiple:1
			}, function(x) {
				var data = JSON.parse(x);
				for (var i = 0; i < data.length; i++) {
					var option1 = document.createElement("option");
					option1.value = data[i].user_id;
					option1.text = data[i].user_name;

					try {
						user_name.add(option1, null); //Standard 
					} catch (error) {
						user_name.add(option1); // IE only
					}
				}
			});

		}
	} // end of funtion

	function retailStationDivisionSalesChange() {
		var sales_area = document.getElementById('sales_area2');
		var sales_area_option1 = sales_area.options[sales_area.selectedIndex].text;
		var sales_area_option = sales_area.options[sales_area.selectedIndex].value;

		var retail_code = document.getElementById('retail_code2');
		var retail_code_option1 = retail_code.options[retail_code.selectedIndex].text;
		var retail_code_option = retail_code.options[retail_code.selectedIndex].value;


		var selected_sales_areas = $('#sales_area2').val(); // Get all selected values
		var selected_retail_codes = $('#retail_code2').val(); // Get all selected values

		
		if (sales_area_option1 != 'Select') {
			var retail_code;

			user_name = document.getElementById('user_name2');
			$("#user_name2").find("option:not(:first)").remove();
			//alert(station_option1);
			$.post("../db1/getRetailCodeAndSalesareaUser.php", {
				sales_area_option: selected_sales_areas,
				retail_code_option: selected_retail_codes,
				multiple:1
			}, function(x) {
				var data = JSON.parse(x);
				for (var i = 0; i < data.length; i++) {
					var option1 = document.createElement("option");
					option1.value = data[i].user_id;
					option1.text = data[i].user_name;

					try {
						user_name.add(option1, null); //Standard 
					} catch (error) {
						user_name.add(option1); // IE only
					}
				}
			});

		}
	} // end of funtion

	///////////////////////////////////////////////////////////////////////////////////////


	// function that updates rest of options based on changed division
	function divisionChange() {

		var division = document.getElementById('division3');
		var division_option1 = division.options[division.selectedIndex].text;
		// retails code value to be passed to other scripts

		var division_option = division.options[division.selectedIndex].value;

		var selected_divisions = $('#division3').val(); // Get all selected values


		if (division_option1 != 'Select') {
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
			$.post("../db1/getDivisionSalesarea.php", {
				division_option: selected_divisions,
				multiple: 1
			}, function(x) {

				var data = JSON.parse(x);
				for (var i = 0; i < data.length; i++) {

					var option1 = document.createElement("option");
					option1.value = data[i].salesarea_id;
					option1.text = data[i].salesarea_name;

					try {
						sales_area3.add(option1, null); //Standard 
					} catch (error) {
						sales_area3.add(option1); // IE only
					}
				}
			});

			station3 = document.getElementById('station3');
			$("#station3").find("option:not(:first)").remove();
			$.post("../db1/getDivisionStation.php", {
				division_option: selected_divisions,
				report_type: 'UC',
				multiple: 1
			}, function(x) {

				var data = JSON.parse(x);
				for (var i = 0; i < data.length; i++) {

					var option1 = document.createElement("option");
					option1.value = data[i].station_id;
					option1.text = data[i].station_name;

					try {
						station3.add(option1, null); //Standard 
					} catch (error) {
						station3.add(option1); // IE only
					}
				}
			});

			retail_code3 = document.getElementById('retail_code3');
			$("#retail_code3").find("option:not(:first)").remove();
			$.post("../db1/getDivisionRetailCode.php", {
				division_option: selected_divisions,
				report_type: 'UC',
				multiple: 1
			}, function(x) {

				var data = JSON.parse(x);
				for (var i = 0; i < data.length; i++) {

					var option1 = document.createElement("option");
					option1.value = data[i].outlet_code;
					option1.text = data[i].outlet_code;

					try {
						retail_code3.add(option1, null); //Standard 
					} catch (error) {
						retail_code3.add(option1); // IE only
					}
				}
			});

			user_name3 = document.getElementById('user_name3');
			$("#user_name3").find("option:not(:first)").remove();
			$.post("../db1/getDivisionUser.php", {
				division_option: selected_divisions,
				multiple: 1
			}, function(x) {

				var data = JSON.parse(x);
				for (var i = 0; i < data.length; i++) {

					var option1 = document.createElement("option");
					option1.value = data[i].user_id;
					option1.text = data[i].user_name;

					try {
						user_name3.add(option1, null); //Standard 
					} catch (error) {
						user_name3.add(option1); // IE only
					}
				}
			});

		} else {
			$("#station3").find("option:not(:first)").remove();
			$("#retail_code3").find("option:not(:first)").remove();
			$("#sales_area3").find("option:not(:first)").remove();
			$("#user_name3").find("option:not(:first)").remove();
		}
	} // end of divisionChange function


	function divisionSalesChange() {
		var division = document.getElementById('division3');
		var division_option1 = division.options[division.selectedIndex].text;
		var division_option = division.options[division.selectedIndex].value;

		var sales_area = document.getElementById('sales_area3');
		var sales_area_option1 = sales_area.options[sales_area.selectedIndex].text;
		var sales_area_option = sales_area.options[sales_area.selectedIndex].value;

		var selected_divisions = $('#division3').val(); // Get all selected values
		var selected_sales_areas = $('#sales_area3').val(); // Get all selected values


		if (sales_area_option1 != 'Select') {

			station = document.getElementById('station3');
			$("#station3").find("option:not(:first)").remove();
			//alert(station_option1);
			$.post("../db1/getDivisionAndSalesareaStation.php", {
				division_option: selected_divisions,
				sales_area_option: selected_sales_areas,
				report_type: 'UC',
				multiple:1
			}, function(x) {
				var data = JSON.parse(x);
				for (var i = 0; i < data.length; i++) {
					var option1 = document.createElement("option");
					option1.value = data[i].station_id;
					option1.text = data[i].station_name;

					try {
						station.add(option1, null); //Standard 
					} catch (error) {
						station.add(option1); // IE only
					}
				}
			});

			retail_code = document.getElementById('retail_code3');
			$("#retail_code3").find("option:not(:first)").remove();
			//alert(station_option1);
			$.post("../db1/getDivisionAndSalesareaRetailCode.php", {
				division_option: selected_divisions,
				sales_area_option: selected_sales_areas,
				report_type: 'UC',
				multiple: 1
			}, function(x) {
				var data = JSON.parse(x);
				for (var i = 0; i < data.length; i++) {
					var option1 = document.createElement("option");
					option1.value = data[i].outlet_code;
					option1.text = data[i].outlet_code;

					try {
						retail_code.add(option1, null); //Standard 
					} catch (error) {
						retail_code.add(option1); // IE only
					}
				}
			});


			user_name = document.getElementById('user_name3');
			$("#user_name3").find("option:not(:first)").remove();
			//alert(station_option1);
			$.post("../db1/getDivisionAndSalesareaUser.php", {
				division_option: selected_divisions,
				sales_area_option: selected_sales_areas,
				multiple: 1
			}, function(x) {
				var data = JSON.parse(x);
				for (var i = 0; i < data.length; i++) {
					var option1 = document.createElement("option");
					option1.value = data[i].user_id;
					option1.text = data[i].user_name;

					try {
						user_name.add(option1, null); //Standard 
					} catch (error) {
						user_name.add(option1); // IE only
					}
				}
			});

		}
	} // end of funtion

	function divisionSalesStationChange() {
		var division = document.getElementById('division3');
		var division_option1 = division.options[division.selectedIndex].text;
		var division_option = division.options[division.selectedIndex].value;

		var station = document.getElementById('station3');
		var station_option1 = station.options[station.selectedIndex].text;
		var station_option = station.options[station.selectedIndex].value;

		var selected_divisions = $('#division3').val(); // Get all selected values
		var selected_sales_areas = $('#sales_area3').val(); // Get all selected values
		var selected_stations = $('#station3').val(); // Get all selected values


		if (station_option1 != 'Select') {

			retail_code = document.getElementById('retail_code3');
			$("#retail_code3").find("option:not(:first)").remove();
			//alert(station_option1);
			$.post("../db1/getDivisionAndStationRetailCode.php", {
				division_option: selected_divisions,
				sales_area_option: selected_sales_areas,
				station_option: selected_stations,
				multiple:1
			}, function(x) {
				var data = JSON.parse(x);
				for (var i = 0; i < data.length; i++) {
					var option1 = document.createElement("option");
					option1.value = data[i].outlet_code;
					option1.text = data[i].outlet_code;

					try {
						retail_code.add(option1, null); //Standard 
					} catch (error) {
						retail_code.add(option1); // IE only
					}
				}
			});


			user_name = document.getElementById('user_name3');
			$("#user_name3").find("option:not(:first)").remove();
			//alert(station_option1);
			$.post("../db1/getDivisionAndStationUser.php", {
				division_option: selected_divisions,
				sales_area_option: selected_sales_areas,
				station_option: selected_stations,
				multiple:1
			}, function(x) {
				var data = JSON.parse(x);
				for (var i = 0; i < data.length; i++) {
					var option1 = document.createElement("option");
					option1.value = data[i].user_id;
					option1.text = data[i].user_name;

					try {
						user_name.add(option1, null); //Standard 
					} catch (error) {
						user_name.add(option1); // IE only
					}
				}
			});

		}
	} // end of funtion


	function divisionSalesStationRetailChange() {
		var division = document.getElementById('division3');
		var division_option1 = division.options[division.selectedIndex].text;
		var division_option = division.options[division.selectedIndex].value;

		var retail_code = document.getElementById('retail_code3');
		var retail_code_option1 = retail_code.options[retail_code.selectedIndex].text;
		var retail_code_option = retail_code.options[retail_code.selectedIndex].value;

		var selected_divisions = $('#division3').val(); // Get all selected values
		var selected_code_options = $('#retail_code3').val(); // Get all selected values

		if (retail_code_option1 != 'Select') {

			user_name = document.getElementById('user_name3');
			$("#user_name3").find("option:not(:first)").remove();
			//alert(station_option1);
			$.post("../db1/getDivisionAndRetailCodeUser.php", {
				division_option: selected_divisions,
				retail_code_option: selected_code_options,
				multiple:1
			}, function(x) {
				var data = JSON.parse(x);
				for (var i = 0; i < data.length; i++) {
					var option1 = document.createElement("option");
					option1.value = data[i].user_id;
					option1.text = data[i].user_name;

					try {
						user_name.add(option1, null); //Standard 
					} catch (error) {
						user_name.add(option1); // IE only
					}
				}
			});

		}
	} // end of funtion


	///////////////////////////////////////////////////////////////////////////////////////


	// function that updates rest of options based on changed sales area
	function salesAreaChange() {

		var salesarea = document.getElementById('sales_area4');
		var salesarea_option1 = salesarea.options[salesarea.selectedIndex].text;
		// retails code value to be passed to other scripts
		var salesarea_option = salesarea.options[salesarea.selectedIndex].value;

		var selected_sales_areas = $('#sales_area4').val(); // Get all selected values


		if (salesarea_option1 != 'Select') {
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
			$.post("../db1/getSalesareaDivision.php", {
				salesarea_option: selected_sales_areas,
				multiple:1
			}, function(x) {

				var data = JSON.parse(x);
				for (var i = 0; i < data.length; i++) {

					var option1 = document.createElement("option");
					option1.value = data[i].division_id;
					option1.text = data[i].division_name;

					try {
						division4.add(option1, null); //Standard 
					} catch (error) {
						division4.add(option1); // IE only
					}
				}
			});

			station4 = document.getElementById('station4');
			$("#station4").find("option:not(:first)").remove();
			$.post("../db1/getSalesareaStation.php", {
				salesarea_option: selected_sales_areas,
				report_type: 'UC',
				multiple:1
			}, function(x) {

				var data = JSON.parse(x);
				for (var i = 0; i < data.length; i++) {

					var option1 = document.createElement("option");
					option1.value = data[i].station_id;
					option1.text = data[i].station_name;

					try {
						station4.add(option1, null); //Standard 
					} catch (error) {
						station4.add(option1); // IE only
					}
				}
			});

			retail_code4 = document.getElementById('retail_code4');
			$("#retail_code4").find("option:not(:first)").remove();
			$.post("../db1/getSalesareaRetailcode.php", {
				salesarea_option: selected_sales_areas,
				report_type: 'UC',
				multiple:1
			}, function(x) {

				var data = JSON.parse(x);
				for (var i = 0; i < data.length; i++) {

					var option1 = document.createElement("option");
					option1.value = data[i].outlet_code;
					option1.text = data[i].outlet_code;

					try {
						retail_code4.add(option1, null); //Standard 
					} catch (error) {
						retail_code4.add(option1); // IE only
					}
				}
			});

			user_name4 = document.getElementById('user_name4');
			$("#user_name4").find("option:not(:first)").remove();
			$.post("../db1/getSalesareaUsers.php", {
				salesarea_option: selected_sales_areas,
				multiple:1
			}, function(x) {

				var data = JSON.parse(x);
				for (var i = 0; i < data.length; i++) {

					var option1 = document.createElement("option");
					option1.value = data[i].user_id;
					option1.text = data[i].user_name;

					try {
						user_name4.add(option1, null); //Standard 
					} catch (error) {
						user_name4.add(option1); // IE only
					}
				}
			});

		} else {
			$("#station4").find("option:not(:first)").remove();
			$("#retail_code4").find("option:not(:first)").remove();
			$("#division4").find("option:not(:first)").remove();
			$("#user_name4").find("option:not(:first)").remove();
		}
	} // end of salesAreaChange function


	function salesDivisionStationChange() {
		var sales_area = document.getElementById('sales_area4');
		var sales_area_option1 = sales_area.options[sales_area.selectedIndex].text;
		var sales_area_option = sales_area.options[sales_area.selectedIndex].value;

		var station = document.getElementById('station4');
		var station_option1 = station.options[station.selectedIndex].text;
		var station_option = station.options[station.selectedIndex].value;

		var selected_sales_areas = $('#sales_area4').val(); // Get all selected values
		var selected_stations = $('#station4').val(); // Get all selected values


		if (station_option1 != 'Select') {

			user_name = document.getElementById('user_name4');
			$("#user_name4").find("option:not(:first)").remove();
			//alert(station_option1);
			$.post("../db1/getSalesareaAndStationUser.php", {
				sales_area_option: selected_sales_areas,
				station_option: selected_stations,
				multiple:1
			}, function(x) {
				var data = JSON.parse(x);
				for (var i = 0; i < data.length; i++) {
					var option1 = document.createElement("option");
					option1.value = data[i].user_id;
					option1.text = data[i].user_name;

					try {
						user_name.add(option1, null); //Standard 
					} catch (error) {
						user_name.add(option1); // IE only
					}
				}
			});

			retail_code = document.getElementById('retail_code4');
			$("#retail_code4").find("option:not(:first)").remove();
			//alert(station_option1);
			$.post("../db1/getSalesareaAndStationRetailCode.php", {
				sales_area_option: selected_sales_areas,
				station_option: selected_stations,
				multiple:1
			}, function(x) {
				var data = JSON.parse(x);
				for (var i = 0; i < data.length; i++) {
					var option1 = document.createElement("option");
					option1.value = data[i].outlet_code;
					option1.text = data[i].outlet_code;

					try {
						retail_code.add(option1, null); //Standard 
					} catch (error) {
						retail_code.add(option1); // IE only
					}
				}
			});

		}
	} // end of funtion

	///////////////////////////////////////////////////////////////////////////////////////


	// function that updates rest of options based on changed user
	function userChange() {

		var user_name1 = document.getElementById('user_name1');
		var user_name1_option1 = user_name1.options[user_name1.selectedIndex].text;
		// retails code value to be passed to other scripts
		var user_name1_option = user_name1.options[user_name1.selectedIndex].value;

		var selected_user_name1 = $('#user_name1').val(); // Get all selected values


		if (user_name1_option1 != 'Select') {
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
			$.post("../db1/getUserDivision.php", {
				user_name1_option: selected_user_name1,
				multiple:1
			}, function(x) {

				var data = JSON.parse(x);
				for (var i = 0; i < data.length; i++) {

					var option1 = document.createElement("option");
					option1.value = data[i].division_id;
					option1.text = data[i].division_name;

					try {
						division1.add(option1, null); //Standard 
					} catch (error) {
						division1.add(option1); // IE only
					}
				}
			});

			sales_area1 = document.getElementById('sales_area1');
			$("#sales_area1").find("option:not(:first)").remove();
			$.post("../db1/getUserSalesarea.php", {
				user_name1_option: selected_user_name1,
				multiple:1
			}, function(x) {

				var data = JSON.parse(x);
				for (var i = 0; i < data.length; i++) {

					var option1 = document.createElement("option");
					option1.value = data[i].salesarea_id;
					option1.text = data[i].salesarea_name;

					try {
						sales_area1.add(option1, null); //Standard 
					} catch (error) {
						sales_area1.add(option1); // IE only
					}
				}
			});

			station1 = document.getElementById('station1');
			$("#station1").find("option:not(:first)").remove();
			$.post("../db1/getUserStation.php", {
				user_name1_option: selected_user_name1,
				report_type: 'UC',
				multiple:1
			}, function(x) {

				var data = JSON.parse(x);
				for (var i = 0; i < data.length; i++) {

					var option1 = document.createElement("option");
					option1.value = data[i].station_id;
					option1.text = data[i].station_name;

					try {
						station1.add(option1, null); //Standard 
					} catch (error) {
						station1.add(option1); // IE only
					}
				}
			});

			retail_code1 = document.getElementById('retail_code1');
			$("#retail_code1").find("option:not(:first)").remove();
			$.post("../db1/getUserRetailCode.php", {
				user_name1_option: selected_user_name1,
				report_type: 'UC',
				multiple:1
			}, function(x) {

				var data = JSON.parse(x);
				for (var i = 0; i < data.length; i++) {

					var option1 = document.createElement("option");
					option1.value = data[i].outlet_code;
					option1.text = data[i].outlet_code;

					try {
						retail_code1.add(option1, null); //Standard 
					} catch (error) {
						retail_code1.add(option1); // IE only
					}
				}
			});

		} else {
			$("#station1").find("option:not(:first)").remove();
			$("#retail_code1").find("option:not(:first)").remove();
			$("#division1").find("option:not(:first)").remove();
			$("#sales_area1").find("option:not(:first)").remove();
		}
	} // end of userChange function


	function userDivisionChange() {
		var division = document.getElementById('division1');
		var division_option1 = division.options[division.selectedIndex].text;
		var division_option = division.options[division.selectedIndex].value;

		var user_name = document.getElementById('user_name1');
		var user_name_option1 = user_name.options[user_name.selectedIndex].text;
		var user_name_option = user_name.options[user_name.selectedIndex].value;
  
		var selected_divisions = $('#division1').val(); // Get all selected values
		var selected_user_name1 = $('#user_name1').val(); // Get all selected values

		if (division_option1 != 'Select') {

			station = document.getElementById('station1');
			$("#station1").find("option:not(:first)").remove();
			//alert(station_option1);
			$.post("../db1/getUserAndDivisionStation.php", {
				division_option: selected_divisions,
				user_name_option: selected_user_name1,
				report_type: 'UC',
				multiple:1
			}, function(x) {
				var data = JSON.parse(x);
				for (var i = 0; i < data.length; i++) {
					var option1 = document.createElement("option");
					option1.value = data[i].station_id;
					option1.text = data[i].station_name;

					try {
						station.add(option1, null); //Standard 
					} catch (error) {
						station.add(option1); // IE only
					}
				}
			});

			retail_code = document.getElementById('retail_code1');
			$("#retail_code1").find("option:not(:first)").remove();
			//alert(station_option1);
			$.post("../db1/getUserAndDivisionRetailCode.php", {
				division_option: selected_divisions,
				user_name_option: selected_user_name1,
				multiple:1
			}, function(x) {
				var data = JSON.parse(x);
				for (var i = 0; i < data.length; i++) {
					var option1 = document.createElement("option");
					option1.value = data[i].outlet_code;
					option1.text = data[i].outlet_code;

					try {
						retail_code.add(option1, null); //Standard 
					} catch (error) {
						retail_code.add(option1); // IE only
					}
				}
			});

			sales_area = document.getElementById('sales_area1');
			$("#sales_area1").find("option:not(:first)").remove();
			//alert(station_option1);
			$.post("../db1/getUserAndDivisionSalesarea.php", {
				division_option: selected_divisions,
				user_name_option: selected_user_name1,
				multiple:1

			}, function(x) {
				var data = JSON.parse(x);
				for (var i = 0; i < data.length; i++) {
					var option1 = document.createElement("option");
					option1.value = data[i].salesarea_id;
					option1.text = data[i].salesarea_name;

					try {
						sales_area.add(option1, null); //Standard 
					} catch (error) {
						sales_area.add(option1); // IE only
					}
				}
			});

		}
	} // end of funtion


	function userDivisionSalesChange() {
		var sales_area = document.getElementById('sales_area1');
		var sales_area_option1 = sales_area.options[sales_area.selectedIndex].text;
		var sales_area_option = sales_area.options[sales_area.selectedIndex].value;

		var user_name = document.getElementById('user_name1');
		var user_name_option1 = user_name.options[user_name.selectedIndex].text;
		var user_name_option = user_name.options[user_name.selectedIndex].value;

		var selected_sales_areas = $('#sales_area1').val(); // Get all selected values
		var selected_user_name1 = $('#user_name1').val(); // Get all selected values
		
		if (sales_area_option1 != 'Select') {

			station = document.getElementById('station1');
			$("#station1").find("option:not(:first)").remove();
			//alert(station_option1);
			$.post("../db1/getUserAndSalesareaStation.php", {

				sales_area_option: selected_sales_areas,
				user_name_option: selected_user_name1,
				report_type: 'UC',
				multiple:1
			}, function(x) {
				var data = JSON.parse(x);
				for (var i = 0; i < data.length; i++) {
					var option1 = document.createElement("option");
					option1.value = data[i].station_id;
					option1.text = data[i].station_name;

					try {
						station.add(option1, null); //Standard 
					} catch (error) {
						station.add(option1); // IE only
					}
				}
			});

			retail_code = document.getElementById('retail_code1');
			$("#retail_code1").find("option:not(:first)").remove();
			//alert(station_option1);
			$.post("../db1/getUserAndSalesareaRetailCode.php", {
				sales_area_option: selected_sales_areas,
				user_name_option: selected_user_name1,
				multiple:1
			}, function(x) {
				var data = JSON.parse(x);
				for (var i = 0; i < data.length; i++) {
					var option1 = document.createElement("option");
					option1.value = data[i].outlet_code;
					option1.text = data[i].outlet_code;

					try {
						retail_code.add(option1, null); //Standard 
					} catch (error) {
						retail_code.add(option1); // IE only
					}
				}
			});
		}
	} // end of funtion


	function userDivisionSalesStationChange() {
		var station = document.getElementById('station1');
		var station_option1 = station.options[station.selectedIndex].text;
		var station_option = station.options[station.selectedIndex].value;

		var user_name = document.getElementById('user_name1');
		var user_name_option1 = user_name.options[user_name.selectedIndex].text;
		var user_name_option = user_name.options[user_name.selectedIndex].value;

		var selected_stations = $('#station1').val(); // Get all selected values
		var selected_user_name1 = $('#user_name1').val(); // Get all selected values


		if (station_option1 != 'Select') {

			retail_code = document.getElementById('retail_code1');
			$("#retail_code1").find("option:not(:first)").remove();
			//alert(station_option1);
			$.post("../db1/getUserAndStationRetailCode.php", {
				station_option: selected_stations,
				user_name_option: selected_user_name1,
				multiple:1
			}, function(x) {
				var data = JSON.parse(x);
				for (var i = 0; i < data.length; i++) {
					var option1 = document.createElement("option");
					option1.value = data[i].outlet_code;
					option1.text = data[i].outlet_code;

					try {
						retail_code.add(option1, null); //Standard 
					} catch (error) {
						retail_code.add(option1); // IE only
					}
				}
			});
		}
	} // end of funtion
</script>


<body class="hold-transition skin-blue sidebar-mini">
	<div class="wrapper">

		<?php require_once(dirname(__FILE__) . '/header/header.php'); ?>

		<!-- Content Wrapper. Contains page content -->
		<div class="content-wrapper">
			<!-- Content Header (Page header) -->
			<section class="content-header">
				<h1>
					<center>Zero Inspection Report - Under Construction</center>
					<small></small>
				</h1>
				<ol class="breadcrumb">
					<li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
					<li><a href="#">Consolidated Report</a></li>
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
							<div style="padding:10px; width:40%">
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
								<form id="divisionForm" method="POST" action="generate-zero-inspection-report-uc.php">

									<label>Division</label>
									<select name="division[]" id="division3" class="form-control js-select2" multiple onchange="divisionChange()">
										<option value="">Select</option>
									</select>
									<br>
									
									<label>Sales Area</label>
									<select name="sales_area[]" id="sales_area3" class="form-control js-select2" multiple onchange="divisionSalesChange()">
										<option value="">Select</option>
									</select>
										
										
									<div class="row">
										<div class="col-md-12">
											<label>Station</label>
											<select name="station[]" id="station3" class="form-control js-select2" multiple onchange="divisionSalesStationChange()">
												<option value="">Select</option>
											</select>
										</div>
										<div class="col-md-12">
											<label>Retail Outlet Code</label>
											<select name="retail_code[]" id="retail_code3" class="form-control js-select2" multiple onchange="divisionSalesStationRetailChange()">
												<option value="">Select</option>
											</select>
										</div>
									</div>
									<div class="row">
										<div class="col-md-12">
											<label>Username</label>
											<select name="user_name[]" id="user_name3" multiple class="form-control js-select2">
												<option value="">Select</option>
											</select>
										</div>
										<div class="col-md-12">
											<label>From</label>
											<input name="from_date" id="from_date" type="date" class="form-control" id="fromDate3" required>
										</div>
										<div class="col-md-12">
											<label>To</label>
											<input name="to_date" id="to_date" type="date" class="form-control" id="toDate3" required>
										</div>
									</div>
									<br>
									<button type="submit" class="btn btn-success">Generate Report</button>
									<br>
								</form>


								<form id="stationForm" method="POST" action="generate-zero-inspection-report-uc.php">
									<label>Station</label>
									<select name="station[]" id="station" class="station form-control js-select2" multiple onchange="stationChange()">
										<option value="">Select</option>
									</select>
									<br>

									<label>Retail Outlet Code</label>
									<select name="retail_code[]" id="retail_code" class="form-control js-select2" multiple onchange="stationRetailChange()">
										<option value="">Select</option>
									</select>
									<br>

									<label>Division</label>
									<select name="division[]" id="division" class="form-control js-select2" multiple onchange="stationRetailDivisionChange()">
										<option value="">Select</option>
									</select>
									<br>

									<label>Sales Area</label>
									<select name="sales_area[]" id="sales_area" class="form-control js-select2" multiple onchange="stationRetailDivisionSalesChange()">
										<option value="">Select</option>
									</select>
									<br>

									<label>Username</label>
									<select name="user_name[]" id="user_name" class="form-control js-select2" multiple>
										<option value="">Select</option>
									</select>
									<br>

									<label>From</label>
									<input name="from_date" id="from_date" type="date" class="form-control" id="fromDate" required>
									<br>

									<label>To</label>
									<input name="to_date" id="to_date" type="date" class="form-control" id="toDate" required>
									<br>

									<br>
									<button type="submit" class="btn btn-success">Generate Report</button>
									<br>
								</form>

								<form id="userForm" method="POST" action="generate-zero-inspection-report-uc.php">

									<label>Username</label>
									<select name="user_name[]" id="user_name1" class="form-control js-select2" multiple onchange="userChange()">
										<option value="">Select</option>
									</select>
									<br>

									<label>Division</label>
									<select name="division[]" id="division1" class="form-control js-select2" multiple onchange="userDivisionChange()">
										<option value="">Select</option>
									</select>
									<br>

									<label>Sales Area</label>
									<select name="sales_area[]" id="sales_area1" class="form-control js-select2" multiple onchange="userDivisionSalesChange()">
										<option value="">Select</option>
									</select>
									<br>

									<label>Station</label>
									<select name="station[]" id="station1" class="form-control js-select2" multiple onchange="userDivisionSalesStationChange()">
										<option value="">Select</option>
									</select>
									<br>

									<label>Retail Outlet Code</label>
									<select name="retail_code[]" id="retail_code1" class="form-control js-select2" multiple>
										<option value="">Select</option>
									</select>
									<br>

									<label>From</label>
									<input name="from_date" id="from_date" type="date" class="form-control" id="fromDate1" required>
									<br>

									<label>To</label>
									<input name="to_date" id="to_date" type="date" class="form-control" id="toDate1" required>
									<br>

									<br>
									<button type="submit" class="btn btn-success">Generate Report</button>
									<br>
								</form>

								<form id="retailForm" method="POST" action="generate-zero-inspection-report-uc.php">

									<label>Retail Outlet Code</label>
									<select name="retail_code[]" id="retail_code2" class="form-control js-select2" multiple onchange="retailChange()">
										<option value="">Select</option>
									</select>
									<br>

									<label>Station</label>
									<select name="station[]" id="station2" class="form-control js-select2" multiple onchange="retailStationChange()">
										<option value="">Select</option>
									</select>
									<br>

									<label>Division</label>
									<select name="division[]" id="division2" class="form-control js-select2" multiple onchange="retailStationDivisionChange()">
										<option value="">Select</option>
									</select>
									<br>

									<label>Sales Area</label>
									<select name="sales_area[]" id="sales_area2" class="form-control js-select2" multiple onchange="retailStationDivisionSalesChange()">
										<option value="">Select</option>
									</select>
									<br>

									<label>Username</label>
									<select name="user_name[]" id="user_name2" class="form-control js-select2" multiple>
										<option value="">Select</option>
									</select>
									<br>

									<label>From</label>
									<input name="from_date" id="from_date" type="date" class="form-control" id="fromDate2" required>
									<br>

									<label>To</label>
									<input name="to_date" id="to_date" type="date" class="form-control" id="toDate2" required>
									<br>

									<br>
									<button type="submit" class="btn btn-success">Generate Report</button>
									<br>
								</form>

								

								<form id="salesAreaForm" method="POST" action="generate-zero-inspection-report-uc.php">

									<label>Sales Area</label>
									<select name="sales_area[]" id="sales_area4" class="form-control js-select2" multiple onchange="salesAreaChange()">
										<option value="">Select</option>
									</select>
									<br>

									<label>Division</label>
									<select name="division[]" id="division4" class="form-control js-select2" multiple onchange="salesDivisionChange()">
										<option value="">Select</option>
									</select>
									<br>

									<label>Station</label>
									<select name="station[]" id="station4" class="form-control js-select2" multiple onchange="salesDivisionStationChange()">
										<option value="">Select</option>
									</select>
									<br>

									<label>Retail Outlet Code</label>
									<select name="retail_code[]" id="retail_code4" class="form-control js-select2" multiple onchange="salesDivisionStationRetailChange()">
										<option value="">Select</option>
									</select>
									<br>

									<label>Username</label>
									<select name="user_name[]" id="user_name4" class="form-control js-select2" multiple>
										<option value="">Select</option>
									</select>
									<br>

									<label>From</label>
									<input name="from_date" id="from_date" type="date" class="form-control" id="fromDate4" required>
									<br>

									<label>To</label>
									<input name="to_date" id="to_date" type="date" class="form-control" id="toDate4" required>
									<br>

									<br>
									<button type="submit" class="btn btn-success">Generate Report</button>
									<br>
								</form>

								<form id="dateForm" method="POST" action="generate-zero-inspection-report-uc.php">
									<label>Station</label>
									<select name="station[]" id="station5" class="form-control js-select2" multiple>
										<option value="">Select</option>
									</select>
									<br>

									<label>Retail Outlet Code</label>
									<select name="retail_code[]" id="retail_code5" class="form-control js-select2" multiple>
										<option value="">Select</option>
									</select>
									<br>

									<label>Division</label>
									<select name="division[]" id="division5" class="form-control js-select2" multiple>
										<option value="">Select</option>
									</select>
									<br>

									<label>Sales Area</label>
									<select name="sales_area[]" id="sales_area5" class="form-control js-select2" multiple onchange="salesAreaChange()">
										<option value="">Select</option>
									</select>
									<br>

									<label>Username</label>
									<select name="user_name[]" id="user_name5" class="form-control js-select2" multiple>
										<option value="">Select</option>
									</select>
									<br>

									<label>From</label>
									<input name="from_date" id="from_date" type="date" class="form-control" id="fromDate5" required>
									<br>

									<label>To</label>
									<input name="to_date" type="to_date" class="form-control" id="toDate5" required>
									<br>

									<br>
									<button type="submit" class="btn btn-success">Generate Report</button>
									<br>
								</form>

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
			<div class="modal-dialog" style="width:100%;">
				<!-- Modal content-->
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal">&times;</button>
						<img style="float:left" src="logo_pso.jpg">
						<h3 class="modal-title text-center" style="padding-top:15px">Zero Inspection Report - Under Construction</h3>
					</div>
					<div class="modal-body">

						<div class="col-md-8">

							<a target="_blank" href="" id="excelExport" class="btn btn-success">Export to Excel</a>
							<button class="btn btn-success" onclick="send_mail_modal()">Send Mail</button>
						</div>

						<div class="col-md-4 moniter_email_div" style="display:none;">


							<!-- <form method="post" >  -->
							<div class="col-md-10">
								<input class="form-control" name="monitering_email" id="monitering_email" type="email" required placeholder="Email">
							</div>
							<div class="col-md-2">
								<button class="btn btn-success send_Email_conf"><i class="fa fa-paper-plane" aria-hidden="true"></i>
								</button>
							</div>
							<!--  </form>  -->


						</div>


						<br /><br />


						<table class="table table-bordered" id="reports_table1">
						<tr>
								<th>Name of NVRO</th>
								<td id="retailNameCell"></td>
							</tr>
							<tr>
								<th>Outlet Code</th>
								<td id="retailCodeCell" class="moniteroutletcode"></td>
							</tr>
							<tr>
								<th>Division</th>
								<td id="divisionCell"></td>
							</tr>
							<tr>
								<th>Sales Area</th>
								<td id="salesAreaCell"></td>
							</tr>
							<tr>
								<th>Divisional Engineer</th>
								<td id="nameCell"></td>
							</tr>
							<tr>
								<th width="30%">Date</th>
								<td id="dateCell"></td>
							</tr>
							<tr>
								<th>No of Stations</th>
								<td id="inspectionsCell"></td>
							</tr>
						</table>

						<div class="table-responsive" style="min-height:400px;">
							<table class="table table-bordered" style="overflow:auto;" id="reports_table2">
								<thead>
									<tr>
										<th class="dropd">Divisional Engineer</th>
										<th class="dropd">Division</th>
										<th class="dropd">Sales Area</th>
										<th class="dropd">Station</th>
										<th class="dropd">Outlet Code</th>
										<th class="dropd">Outlet Category</th>
										<!-- <th class="dropd">Last Visit Date</th> -->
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
						<center>
							<h3 class="modal-title">Send Mail</h3>
						</center>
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
		<?php require_once(dirname(__FILE__) . '/sidebar/sidebar.php'); ?>
		<?php require_once(dirname(__FILE__) . '/footer/footer.php'); ?>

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
	<?php /*<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>*/ ?>
	<script src="../bower_components/select2/dist/js/select2.min.js"></script>

	<?php
	unset($_SESSION['business_reports']);
	unset($_SESSION['zero_inspection_report_uc']);
	?>
</body>

</html>
<script type="text/javascript">
	$(document).ready(function() {
		$('.js-select2').select2();
		$('.select2-selection').css({
			'border-color': '#ccc',
			'height': '34px',
			'border-radius': '0px',
			'margin-bottom': '12px'
		});
		$('.select2-container').css({
			'width': '100%'
		});


		$('#division3').on('change', function(e) {
			if($('#division3').val().length === 0) {
				$('#sales_area3').empty();
				$('#station3').empty();
				$('#retail_code3').empty();
				$('#user_name3').empty();
			}
		});

		$('#sales_area3').on('change', function(e) {
			if($('#sales_area3').val().length === 0) {
				divisionChange();
				divisionSalesChange();
			}
		});


		$('#station3').on('change', function(e) {
			if($('#station3').val().length === 0) {

				if($('#sales_area3').val().length === 0) {
					divisionChange()
				}
				else{
					divisionSalesChange();
				}
			}
		});


		$('#retail_code3').on('change', function(e) {
			if($('#retail_code3').val().length === 0) {
				divisionSalesStationChange()
			}
		});


		$('#division3').on('select2:close', function() {
			//divisionChange();
		});


		//adjust height
		$('.js-select2').on('change', function() {
			var container = $(this).next('.select2-container');
			var selection = container.find('.select2-selection__rendered');
			var height = selection.outerHeight();
			container.find('.select2-selection--multiple').css('height', height + 10 + 'px');
		});
	});

	$("form").submit(function(e) {
		e.preventDefault();
		var formData = $(this).serializeArray();
		formDatastring = $(this).serialize();

		var filter_type = $("#category  option:selected").text();
		var temp = {
			'name':'filter_type',
			'value':filter_type
		};
		formData.push(temp);
		

		document.getElementById("retailNameCell").innerHTML = '';
		if(retail_code != 'Select')
		document.getElementById("retailCodeCell").innerHTML = '';
		if(division != 'Select') 
		document.getElementById("divisionCell").innerHTML = '';
		if(sales_area != 'Select')
		document.getElementById("salesAreaCell").innerHTML = '';
		if(user_name != 'Select')
		document.getElementById("nameCell").innerHTML = '';
		if(fromDate != '' && toDate != '')
		document.getElementById("dateCell").innerHTML = '';


		var station = $(this).find('select[name="station[]"] option:selected').text();
		var division = $(this).find('select[name="division[]"] option:selected').text();
		var retail_code = $(this).find('select[name="retail_code[]"] option:selected').text();
		var sales_area = $(this).find('select[name="sales_area[]"] option:selected').text();
		var user_name = $(this).find('select[name="user_name[]"] option:selected').text();
		var fromDate = $(this).find('input[name="from_date"]').val();
		var toDate = $(this).find('input[name="to_date"]').val();


		if (station != 'Select') {
			var selected_stations = $(this).find('select[name="station[]"] option:selected');
			var texts = selected_stations.map(function() {
				return $(this).text();
			}).get();

			var station = texts.join(', ');
			document.getElementById("retailNameCell").innerHTML = station;
		}
		if (retail_code != 'Select') {
			var selected_retail_codes = $(this).find('select[name="retail_code[]"] option:selected');
			var texts = selected_retail_codes.map(function() {
				return $(this).text();
			}).get();

			var retail_code = texts.join(', ');
			document.getElementById("retailCodeCell").innerHTML = retail_code;
		}
		if (division != 'Select') {
			var selected_divisions = $(this).find('select[name="division[]"] option:selected');
			var texts = selected_divisions.map(function() {
				return $(this).text();
			}).get();

			var division = texts.join(', ');
			document.getElementById("divisionCell").innerHTML = division;
		}
		if (sales_area != 'Select') {

			var selected_sales_areas = $(this).find('select[name="sales_area[]"] option:selected');
			var texts = selected_sales_areas.map(function() {
				return $(this).text();
			}).get();

			var sales_area = texts.join(', ');
			document.getElementById("salesAreaCell").innerHTML = sales_area;
		}
		if (user_name != 'Select') {
			var selected_user_names = $(this).find('select[name="user_name[]"] option:selected');
			var texts = selected_user_names.map(function() {
				return $(this).text();
			}).get();

			var user_name = texts.join(', ');
			document.getElementById("nameCell").innerHTML = user_name;
		}
		if (fromDate != '' && toDate != '') {
			document.getElementById("dateCell").innerHTML = fromDate + ' to ' + toDate;
		}


		$('#moniteringmodel').modal('show');
		var host = window.location.host;
		$('#excelExport').prop('href','generate-zero-inspection-report-uc.php?filter_type='+filter_type+'&'+formDatastring+'');
		$('#excelPdf').prop('href','ucnvro-pdf.php?filter_type='+filter_type+'&'+formDatastring+'');

		$.ajax({
			url: "../admin/generate-zero-inspection-report-uc.php",
			type: "POST",
			data: formData, // Use the query string
			dataType: 'json', // lowercase is always preferered though jQuery does it, too.
			success: function(data) {
				document.getElementById("inspectionsCell").innerHTML = data['inspections'];
				$('#reports_table2').DataTable().clear().destroy();
				if(data['rows'] == undefined)
				data['rows'] = '';
				document.getElementById("monetering_filter_body").innerHTML = data['rows'];
				$('#reports_table2').DataTable({
					'paginate': false
				});
			}
		}); 

	});
	function send_mail_modal(){
		$("#send_mail").modal();
	 }
	function send_mail(){
		var email = document.getElementById('email').value;
		window.open('generate-zero-inspection-report-uc.php?email='+email+'&'+formDatastring+'','blank');	
	}
</script>

<style>
.select2-container--default .select2-selection--multiple {
    min-height: 38px;
    overflow-y: auto;
    max-height: 150px; /* You can adjust this */
}
</style>
