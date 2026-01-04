<?php 
require_once(dirname(__FILE__).'/header/header_session.php');
$_SESSION['dashboard']='dashboard';
$_SESSION['dashboard2']='dashboard2';
?>	
<!DOCTYPE html>
<html>
<head>
	<title>Retail Mobile Inspection Portal</title>
	<?php require_once(dirname(__FILE__).'/includes/includes.php');?>
	<script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?sensor=false"></script>

</head>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <?php require_once(dirname(__FILE__).'/header/header.php');?>	
  
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Dashboard 
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Dashboard</li>
      </ol>
    </section>
    <!-- Main content -->
    <section class="content">
      <!-- Info boxes -->
      <div class="row">
        <div onclick="inspectionClick()" class="col-md-3 col-sm-6 col-xs-12">
          <div class="info-box">
            <span class="info-box-icon bg-aqua"></span>

            <div class="info-box-content">
              <br>
			  <span class="info-box-number"><a href="inspections.php">INSPECTIONS</a></span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>
        <!-- /.col -->
        <div onclick="stationClick()" class="col-md-3 col-sm-6 col-xs-12">
          <div class="info-box">
            <span class="info-box-icon bg-red"><!--<i class="fa fa-google-plus"></i>--></span>

            <div class="info-box-content">
              <br>
              <span class="info-box-number"><a href="stations.php">STATIONS</a></span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>
        <!-- /.col -->

        <!-- fix for small devices only -->
        <div class="clearfix visible-sm-block"></div>

        <div onclick="userClick()" class="col-md-3 col-sm-6 col-xs-12">
          <div class="info-box">
            <span class="info-box-icon bg-green"></span>

            <div class="info-box-content">
              <br>
              <span class="info-box-number"><a href="users.php">USERS</a></span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>
        <!-- /.col -->
        <div onclick="onlineClick()" class="col-md-3 col-sm-6 col-xs-12">
          <div class="info-box">
            <span class="info-box-icon bg-yellow"><i class="ion ion-ios-people-outline"></i></span>

            <div class="info-box-content">
              <br>
              <span class="info-box-number">ONLINE USERS</span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->

      <div class="row">
        <!-- Left col -->
        <div class="col-md-12">
          <!-- MAP & BOX PANE -->
          <div id="googleMap" style="width:100%;height:700px;"></div>

			<script>
			function myMap() {
			var mapProp= {
				center:new google.maps.LatLng(30.5546, 72.3571581),
				zoom:6,
			};
			var map=new google.maps.Map(document.getElementById("googleMap"),mapProp);
			}
			</script>

			<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyB_PoF4L98K8R8j2WVbW8gFwb9kTeQLgYg&callback=myMap"></script>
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
  

</div>
<!-- ./wrapper -->

<?php require_once(dirname(__FILE__).'/scripts/scripts.php');?>
<?php 
	unset($_SESSION["dashboard"]);
	unset($_SESSION["main_station"]);
 ?>
<script>
var geocoder;
var map;
var infowindow = new google.maps.InfoWindow();

/* function to initialize the map */
function initialize() {
    geocoder = new google.maps.Geocoder();
    var latlng = new google.maps.LatLng(30.5546, 72.3571581);
    var mapOptions = {
        zoom: 6,
        center: latlng,
        mapTypeId: google.maps.MapTypeId.ROADMAP
    }
    map = new google.maps.Map(document.getElementById('googleMap'), mapOptions);
}

/* Geocoding based on latitude and longitude */
function codeLatLng(latlng, title, imageURL) {
    var latlngStr = latlng.split(',', 2);
    var lat = parseFloat(latlngStr[0]);
    var lng = parseFloat(latlngStr[1]);
    var latlng = new google.maps.LatLng(lat, lng);
    geocoder.geocode({ 'latLng': latlng }, function (results, status) {
        if (status == google.maps.GeocoderStatus.OK) {
            if (results[1]) {
                map.setZoom(6);
                marker = new google.maps.Marker({position: latlng,map: map,icon: imageURL,title: title,content: title});
				
                /* Set onclick popup */
            	var infowindow = new google.maps.InfoWindow({content: title});
				google.maps.event.addListener(marker, 'click', function() {infowindow.open(marker.get('map'), marker);});
				
            } else {
                alert('No results found');
            }
        } else {
            //alert('Geocoder failed due to: ' + status);
        }
    });
}

var iconPath = "";
initialize();

$.post("../db/getmarkers.php",{}, function(x){
	var data = JSON.parse(x);
	for(var i=0; i<data.length;i++){		
		codeLatLng(data[i].lat+','+ data[i].lng, data[i].title, iconPath + "icon2.png");
	}
});
</script>

</body>
</html>
