
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
</head>
<body>
<main>
<div class="row">
<form id="VC2643">
<label for="uk4043">Address</label>
<input id="uk4043" type="text" class="width70" placeholder="Type address here to get lat long" required />
<button title="Find lat long coordinates" class="button">Find</button><br />
</form>
<div class="row">
<label for="lat">Latitude</label>
<input type="text" name="lat" id="lat" placeholder="lat coordinate" readonly/>
<label for="lng">Longitude</label>
<input type="text" name="lng" id="lng" placeholder="long coordinate" readonly/>
</div>

</div>
<div id="latlongmap" style="width: 35%; height:300px;"></div>
</div>

<button onclick="getlatlong()">click me</button>
</main>


<script>!function(e,t){function n(){t.getElementById("navmenu").classList.toggle("list-vertical"),t.getElementsByTagName("header")[0].classList.toggle("open"),t.getElementsByTagName("body")[0].classList.toggle("open")}function s(){o.classList.contains("open")?setTimeout(n,500):n(),o.classList.toggle("open"),t.getElementsByTagName("main")[0].classList.toggle("open")}function i(){o.classList.contains("open")&&s()}var o=t.getElementById("menu"),a="onorientationchange"in e?"orientationchange":"resize";t.getElementById("toggle").addEventListener("click",function(){s()}),e.addEventListener(a,i)}(this,this.document);</script><script type="text/javascript">
function initialize() {
var e = new google.maps.LatLng(1.1, 1.1), t = {zoom: 5, center: e, panControl: !0, scrollwheel: !1, scaleControl: !0, overviewMapControl: !0, overviewMapControlOptions: {opened: !0}, mapTypeId: google.maps.MapTypeId.HYBRID};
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
</body>
</html>