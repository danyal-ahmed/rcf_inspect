<?php 
require_once(dirname(__FILE__).'/header/header_session.php');
//$_SESSION['main_station']='main_station';
$station_id = $_GET['station_id'];

$db = "(DESCRIPTION=(ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = 172.16.4.197)(PORT = 1521)))(CONNECT_DATA=(SID=ORA11G)))" ;

if($conn = oci_connect('Inspection', 'DBadmin54321', $db))
{
        //echo "Successfully connected to Oracle<br>";
}else{
	$err = OCIError();
	echo "Connection failed" . $err[text];
}

$sql = oci_parse($conn, "select * from stations where id=$station_id and is_deleted=0");
$res = oci_execute($sql); 
$row = oci_fetch_array($sql);

$sql1 = oci_parse($conn, "select old_sap_code from (select old_sap_code from historicalsapcode where station_id=$station_id order by id desc) where ROWNUM=1");
$res1 = oci_execute($sql1); 
$row1 = oci_fetch_row($sql1);

?>
<!DOCTYPE html>
<html>
<head>
	<title>Retail Mobile Inspection Portal</title>
	<?php require_once(dirname(__FILE__).'/includes/includes.php');?>
</head>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <?php require_once(dirname(__FILE__).'/header/header.php');?>		  
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Edit Station
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="stations.php">Stations</a></li>
        <li class="active">Edit Station</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="row">
        <!-- left column -->
        <div class="col-md-12">
          <!-- general form elements -->
          <div class="box box-primary">
            <!-- /.box-header -->
            <!-- form start -->
            
            <div class="box-body">
				<div class="col-md-6">						
                <div class="form-group">
                  <label>Station Name</label>
                  <input type="text" class="form-control" id="station_name" value="<?php echo $row['NAME'];?>">
                </div>
				<div class="form-group">
                  <label>Retail Outlet Code</label>
                  <input type="text" class="form-control" id="outlet_code" value="<?php echo $row['OUTLET_CODE'];?>" readonly>
                </div>
				<div class="form-group">
                  <label>Last SAP Code</label>
                  <input type="text" class="form-control" value="<?php echo $row1[0];?>" readonly>
                </div>
				<div class="form-group">
                  <label>Station Type</label>
                  <select class="form-control" id="station_type">
					<option value="<?php echo $row['STATION_TYPE'];?>"><?php echo $row['STATION_TYPE'];?></option>
					<?php if('NVRO'!=$row['STATION_TYPE']){?>
					<option value="NVRO">NVRO</option>
					<option value="OVRO">OVRO</option><?php } else if('OVRO'!=$row['STATION_TYPE']){?>
					<option value="NVRO">NVRO</option>
					<option value="OVRO">OVRO</option>
					<?php } ?>
				  </select>
                </div>
				<div class="form-group">
                  <label>Outlet Category</label>
                  <select class="form-control" id="outlet_category">
					<option value="<?php echo $row['OUTLET_CATEGORY'];?>"><?php echo $row['OUTLET_CATEGORY'];?></option>
					<?php if('DFA'!=$row['OUTLET_CATEGORY']){?>
					<option value="DFA">DFA</option><?php } if('DFB'!=$row['OUTLET_CATEGORY']){?>
					<option value="DFB">DFB</option><?php } if('CF'!=$row['OUTLET_CATEGORY']){?>
					<option value="CF">CF</option><?php } ?>
				  </select>
                </div>
				<form id="VC2643">
				<div class="form-group">
                  <label>Location</label>
                  <input type="text" class="form-control" id="uk4043" placeholder="Type address here to get coordinates" required  value="<?php echo $row['LOCATION'];?>">
                </div>
				</form>

				<div id="latlongmap" style="height:300px;"></div><br>
				<div class="form-group">
                  <label>Latitude</label>
                  <input type="text" class="form-control" name="lat" id="lat" style="width:30%"  value="<?php echo $row['LATITUDE'];?>" onkeypress="return searchKeyPress(event);">
				</div>  
				<div class="form-group">
                  <label>Longitude</label>
                  <input type="text" class="form-control" name="lng" id="lng" style="width:30%"  value="<?php echo $row['LONGITUDE'];?>" onkeypress="return searchKeyPress(event);">
                </div>
				<div class="box-footer">
					<button class="btn btn-warning" onclick="edit_sap_code()">Change SAP Code</button>
					<button class="btn btn-primary" onclick="edit_station()">Submit</button>
				</div>
				</div>
              <!-- /.box-body -->

			</div>
          </div>
          <!-- /.box -->
        </div>

      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <?php require_once(dirname(__FILE__).'/sidebar/sidebar.php'); ?>
  <?php require_once(dirname(__FILE__).'/footer/footer.php');?>

  <!-- Add the sidebar's background. This div must be placed
       immediately after the control sidebar -->
  <div class="control-sidebar-bg"></div>
</div>
<!-- ./wrapper -->

<!-- jQuery 3 -->
<?php require_once(dirname(__FILE__).'/scripts/scripts.php');?>
<script>
  
 function searchKeyPress(e)
 {
	e = e || window.event;
	if (e.keyCode == 13)
	{
		GetAddress();
		return false;
	}
	return true;
 }
 
 function GetAddress() {
            var lat = parseFloat(document.getElementById("lat").value);
            var lng = parseFloat(document.getElementById("lng").value);
            var latlng = new google.maps.LatLng(lat, lng);
            var geocoder = geocoder = new google.maps.Geocoder();
            geocoder.geocode({ 'latLng': latlng }, function (results, status) {
                if (status == google.maps.GeocoderStatus.OK) {
                    if (results[0]) {
                        document.getElementById("uk4043").value=results[0].formatted_address;
                    }
                }
            });
 }
</script>
<script>!function(e,t){function n(){t.getElementById("navmenu").classList.toggle("list-vertical"),t.getElementsByTagName("header")[0].classList.toggle("open"),t.getElementsByTagName("body")[0].classList.toggle("open")}function s(){o.classList.contains("open")?setTimeout(n,500):n(),o.classList.toggle("open"),t.getElementsByTagName("main")[0].classList.toggle("open")}function i(){o.classList.contains("open")&&s()}var o=t.getElementById("menu"),a="onorientationchange"in e?"orientationchange":"resize";t.getElementById("toggle").addEventListener("click",function(){s()}),e.addEventListener(a,i)}(this,this.document);</script><script type="text/javascript">
$( document ).ready(function() {
	codeAddress();
});
function initialize() {
var e = new google.maps.LatLng(30.5546, 72.3571581), t = {zoom: 5, center: e, panControl: !0, scrollwheel: !1, scaleControl: !0, overviewMapControl: !0, overviewMapControlOptions: {opened: !0}, mapTypeId: google.maps.MapTypeId.ROADMAP};
map = new google.maps.Map(document.getElementById("latlongmap"), t), geocoder = new google.maps.Geocoder, marker = new google.maps.Marker({position: e, map: map}), map.streetViewControl = !1, infowindow = new google.maps.InfoWindow({content: "(1.10, 1.10)"}), google.maps.event.addListener(map, "click", function (e) {
marker.setPosition(e.latLng);
var t = e.latLng, o = "(" + t.lat().toFixed(6) + ", " + t.lng().toFixed(6) + ")";
infowindow.setContent(o), document.getElementById("lat").value = t.lat().toFixed(6), document.getElementById("lng").value = t.lng().toFixed(6), dec2dms()
}), google.maps.event.addListener(map, "mousemove", function (e) {
var t = e.latLng;
document.getElementById("mlat").innerHTML = "(" + t.lat().toFixed(6) + ", " + t.lng().toFixed(6) + ")"
})
}
function codeAddress(e) {
e.preventDefault && e.preventDefault();
var t = document.getElementById("uk4043").value;
return"" === t ? void alert("Address can not be empty!") : void geocoder.geocode({address: t}, function (e, t) {
if (t === google.maps.GeocoderStatus.OK) {
map.setCenter(e[0].geometry.location), document.getElementById("lat").value = e[0].geometry.location.lat().toFixed(6), document.getElementById("lng").value = e[0].geometry.location.lng().toFixed(6);
var o = "(" + e[0].geometry.location.lat().toFixed(6) + ", " + +e[0].geometry.location.lng().toFixed(6) + ")";
marker.setPosition(e[0].geometry.location), map.setZoom(16), infowindow.setContent(o), infowindow && infowindow.close(), google.maps.event.addListener(marker, "click", function () {
infowindow.open(map, marker)
}), infowindow.open(map, marker), dec2dms()
} else
alert("Lat and long cannot be found.")
})
}
var latlongform = document.getElementById("VC2643");
latlongform.attachEvent ? latlongform.attachEvent("submit", codeAddress) : latlongform.addEventListener("submit", codeAddress);
var map, geocoder, marker, infowindow;
function dec2dms() {
var e = document.getElementById("lat").value, t = document.getElementById("lng").value;
document.getElementById("dms-lat").innerHTML = getdms(e, !0), document.getElementById("dms-lng").innerHTML = getdms(t, !1)
}
function getdms(e, t) {
var n = 0, m = 0, l = 0, a = "X";
return a = t && 0 > e ? "S" : !t && 0 > e ? "W" : t ? "N" : "E", d = Math.abs(e), n = Math.floor(d), l = 3600 * (d - n), m = Math.floor(l / 60), l = Math.round(1e4 * (l - 60 * m)) / 1e4, n + "&deg; " + m + "' " + l + "'' " + a
}
function getlatlong(){
var lat = document.getElementById("lat").value;
var lng = document.getElementById("lng").value;
alert(lat+","+lng);
}
</script>
<script src="https://maps.googleapis.com/maps/api/js?callback=initialize&amp;key=AIzaSyB_PoF4L98K8R8j2WVbW8gFwb9kTeQLgYg" async defer></script>

<script>

function edit_station(){
	var station_name = document.getElementById("station_name").value;
	var outlet_code = document.getElementById("outlet_code").value;
	var station_type = document.getElementById("station_type").value;
	var outlet_category = document.getElementById("outlet_category").value;
	var latitude = document.getElementById("lat").value;
	var longitude = document.getElementById("lng").value;
	var location = document.getElementById("uk4043").value;

	if(station_name=='' || outlet_code=='' || station_type==0 || outlet_category==0 || latitude=='' || longitude==''){
		alert("Please fill the empty fields");
	}
	else{
		$.post("../db/edit_station.php",{station_name:station_name,outlet_code:outlet_code,station_type:station_type,outlet_category:outlet_category,latitude:latitude,longitude:longitude,location:location}, function(x){
		//alert(x);
			if(x=='Success'){
				//alert("Station updated successfully");
				window.location.href="stations.php";
			}
			else{
				alert(x);
			}
		}); 
	}
}

function edit_sap_code(){
	window.location.href="edit_sap_code.php";
}
</script>

</body>
</html>
