<?php
$con = mysqli_connect("172.16.28.154","root","preventive14","inspectionmig");

// Check connection
if (mysqli_connect_errno()){
  echo "Failed to connect to MySQL: " . mysqli_connect_error();
} else{
	echo "Success";
}
?>